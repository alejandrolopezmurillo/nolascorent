<?php

namespace Tests\Feature;

use App\Mail\DashboardEmailNotification;
use App\Models\Document;
use App\Models\Lease;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Tenant;
use App\Models\User;
use App\Notifications\LateFeeAppliedNotification;
use App\Notifications\PastDueNotification;
use App\Notifications\RentDueNotification;
use App\Services\ReceiptService;
use App\Services\ReportService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ReviewRegressionTest extends TestCase
{
    use RefreshDatabase;

    protected User $landlord;

    protected Property $property;

    protected Tenant $tenant;

    protected Lease $lease;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');

        $this->travelTo('2026-11-10 12:00:00');

        $this->landlord = User::factory()->create();
        $this->property = Property::factory()->create(['user_id' => $this->landlord->id]);
        $this->tenant = Tenant::factory()->create(['user_id' => $this->landlord->id]);
        $this->lease = Lease::factory()->withoutLateFee()->create([
            'property_id' => $this->property->id,
            'tenant_id' => $this->tenant->id,
            'monthly_rent' => 1000,
            'status' => 'active',
            'start_date' => '2026-01-01',
            'end_date' => '2026-12-31',
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function leasePayload(array $overrides = []): array
    {
        return array_merge([
            'property_id' => $this->property->id,
            'tenant_id' => $this->tenant->id,
            'start_date' => '2026-11-01',
            'end_date' => '2027-10-31',
            'monthly_rent' => 1000,
            'security_deposit' => 500,
            'status' => 'active',
            'late_fee_type' => 'none',
            'due_day' => 5,
        ], $overrides);
    }

    public function test_report_includes_payment_due_on_last_day_of_period(): void
    {
        Payment::factory()->create([
            'lease_id' => $this->lease->id,
            'amount' => 1000,
            'due_date' => '2026-11-30',
            'status' => 'pending',
        ]);

        $data = app(ReportService::class)->gatherData($this->landlord, 'monthly', '11', 2026);

        $this->assertCount(1, $data['payments']);
        $this->assertEquals(1000.0, (float) $data['finances']['totalDue']);
    }

    public function test_new_lease_next_due_date_is_clamped_in_short_month(): void
    {
        $this->actingAs($this->landlord)
            ->post(route('leases.store'), $this->leasePayload(['due_day' => 31]))
            ->assertRedirect(route('leases.index'));

        $lease = Lease::latest('id')->first();

        $this->assertSame('2026-11-30', $lease->next_due_date->format('Y-m-d'));
    }

    public function test_new_lease_next_due_date_rolls_to_next_month_when_due_day_passed(): void
    {
        $this->actingAs($this->landlord)
            ->post(route('leases.store'), $this->leasePayload(['due_day' => 5]))
            ->assertRedirect(route('leases.index'));

        $this->assertSame('2026-12-05', Lease::latest('id')->first()->next_due_date->format('Y-m-d'));
    }

    public function test_lease_can_be_created_without_security_deposit(): void
    {
        $this->actingAs($this->landlord)
            ->post(route('leases.store'), $this->leasePayload(['security_deposit' => '']))
            ->assertRedirect(route('leases.index'));

        $this->assertEquals(0.0, (float) Lease::latest('id')->first()->security_deposit);
    }

    public function test_lease_update_with_blank_optional_fields_keeps_defaults(): void
    {
        $this->lease->update(['due_day' => 12, 'security_deposit' => 300]);

        $this->actingAs($this->landlord)
            ->put(route('leases.update', $this->lease), $this->leasePayload(['due_day' => '', 'security_deposit' => '']))
            ->assertRedirect(route('leases.index'));

        $lease = $this->lease->fresh();
        $this->assertSame(12, $lease->due_day);
        $this->assertEquals(0.0, (float) $lease->security_deposit);
    }

    public function test_admin_copy_for_unregistered_admin_address_does_not_expose_tenant_portal_link(): void
    {
        $payment = Payment::factory()->create(['lease_id' => $this->lease->id, 'due_date' => '2026-11-05', 'status' => 'overdue']);
        $admin = (new AnonymousNotifiable)->route('mail', 'admin@example.com');
        $portalUrl = url('/tenant/'.$this->tenant->access_token);

        $mails = [
            (new RentDueNotification($this->lease))->toMail($admin),
            (new PastDueNotification($this->lease, $payment))->toMail($admin),
            (new LateFeeAppliedNotification($this->lease, $payment, 25.0))->toMail($admin),
        ];

        foreach ($mails as $mail) {
            $this->assertNotSame($portalUrl, $mail->actionUrl);
            $this->assertStringContainsString('[Copia Administración]', $mail->subject);
        }
    }

    public function test_tenant_notification_still_links_to_tenant_portal(): void
    {
        $mail = (new RentDueNotification($this->lease))->toMail($this->tenant);

        $this->assertSame(url('/tenant/'.$this->tenant->access_token), $mail->actionUrl);
    }

    public function test_apply_late_fees_command_honours_secondary_rules(): void
    {
        Notification::fake();

        $this->lease->update([
            'late_fee_type' => 'fixed',
            'late_fee_amount' => 50,
            'grace_period_days' => 10,
            'late_fee_rules' => [
                ['type' => 'fixed', 'amount' => 50, 'grace_period_days' => 10],
                ['type' => 'daily', 'amount' => 5, 'grace_period_days' => 0],
            ],
        ]);
        $payment = Payment::factory()->pending()->create(['lease_id' => $this->lease->id, 'due_date' => '2026-11-07']);

        $this->artisan('rent:apply-late-fees')->assertExitCode(0);

        $payment->refresh();
        $this->assertEquals(20.0, (float) $payment->late_fee_applied);
        $this->assertSame('overdue', $payment->status);
    }

    public function test_apply_late_fees_command_applies_rules_when_first_rule_is_none(): void
    {
        Notification::fake();

        $this->lease->update([
            'late_fee_type' => 'none',
            'late_fee_amount' => null,
            'grace_period_days' => 0,
            'late_fee_rules' => [
                ['type' => 'none', 'amount' => null, 'grace_period_days' => 0],
                ['type' => 'fixed', 'amount' => 40, 'grace_period_days' => 1],
            ],
        ]);
        $payment = Payment::factory()->pending()->create(['lease_id' => $this->lease->id, 'due_date' => '2026-11-05']);

        $this->artisan('rent:apply-late-fees')->assertExitCode(0);

        $this->assertEquals(40.0, (float) $payment->fresh()->late_fee_applied);
    }

    public function test_tenant_can_download_own_document_from_portal(): void
    {
        $document = Document::factory()->create(['lease_id' => $this->lease->id, 'file_path' => 'documents/contract.pdf']);
        Storage::disk('local')->put('documents/contract.pdf', '%PDF-1.4 test');

        $this->get(route('tenant.portal', $this->tenant->access_token))
            ->assertOk()
            ->assertSee(route('tenant.documents.download', [$this->tenant->access_token, $document]), false)
            ->assertDontSee(route('documents.download', $document), false);

        $this->get(route('tenant.documents.download', [$this->tenant->access_token, $document]))
            ->assertOk()
            ->assertDownload();
    }

    public function test_tenant_cannot_download_another_tenants_document(): void
    {
        $otherTenant = Tenant::factory()->create();
        $document = Document::factory()->create(['lease_id' => $this->lease->id, 'file_path' => 'documents/contract.pdf']);
        Storage::disk('local')->put('documents/contract.pdf', '%PDF-1.4 test');

        $this->get(route('tenant.documents.download', [$otherTenant->access_token, $document]))->assertForbidden();
    }

    public function test_malformed_camera_photo_is_rejected_with_validation_error(): void
    {
        foreach (['data:image/jpeg;base64', 'data:image/jpeg;base64,', 'data:image/jpeg;base64,@@not-base64@@'] as $photo) {
            $this->actingAs($this->landlord)
                ->post(route('documents.upload'), [
                    'lease_id' => $this->lease->id,
                    'type' => 'lease',
                    'camera_photo' => $photo,
                ])
                ->assertSessionHasErrors('camera_photo');
        }

        $this->assertDatabaseCount('documents', 0);
    }

    public function test_monthly_charge_generation_rejects_invalid_month(): void
    {
        $this->actingAs($this->landlord)
            ->post(route('payments.generateMonthly'), ['year' => 2026, 'month' => 13])
            ->assertSessionHasErrors('month');

        $this->assertDatabaseCount('payments', 0);
    }

    public function test_monthly_charge_generation_skips_leases_outside_their_term(): void
    {
        $this->lease->update(['start_date' => '2027-01-01', 'end_date' => '2027-12-31']);

        $this->actingAs($this->landlord)
            ->post(route('payments.generateMonthly'), ['year' => 2026, 'month' => 11])
            ->assertRedirect();
        $this->artisan('rent:generate-monthly', ['--year' => 2026, '--month' => 11])->assertExitCode(0);

        $this->assertDatabaseCount('payments', 0);
    }

    public function test_receipt_is_regenerated_after_late_fee_changes(): void
    {
        $payment = Payment::factory()->pending()->create([
            'lease_id' => $this->lease->id,
            'amount' => 1000,
            'due_date' => '2026-11-05',
            'late_fee_applied' => 0,
        ]);
        app(ReceiptService::class)->generate($payment);

        $payment->update(['late_fee_applied' => 25, 'status' => 'overdue']);

        $this->get(route('payments.receipt', ['payment' => $payment->id, 'sig' => $payment->verificationHash()]))->assertOk();

        $snapshot = Document::where('lease_id', $this->lease->id)->where('type', 'receipt')->sole()->data;
        $this->assertEquals(1025.0, (float) $snapshot['amount']);
        $this->assertSame('overdue', $snapshot['status']);
    }

    public function test_unchanged_receipt_is_served_from_storage_without_regenerating(): void
    {
        $payment = Payment::factory()->pending()->create(['lease_id' => $this->lease->id, 'due_date' => '2026-11-20']);
        $path = app(ReceiptService::class)->generate($payment);
        Storage::disk('local')->put($path, 'stored receipt');

        $this->get(route('payments.receipt', ['payment' => $payment->id, 'sig' => $payment->verificationHash()]))->assertOk();

        $this->assertSame('stored receipt', Storage::disk('local')->get($path));
    }

    public function test_dashboard_email_is_sent_from_system_address_with_landlord_as_reply_to(): void
    {
        config(['mail.from.address' => 'noreply@nolascorent.test']);
        $mailable = new DashboardEmailNotification([
            'subject' => 'Aviso',
            'message' => 'Hola',
            'sender_name' => 'Don Carlos',
            'sender_email' => 'carlos@gmail.test',
        ]);

        $mailable->assertFrom('noreply@nolascorent.test');
        $mailable->assertHasReplyTo('carlos@gmail.test');
    }

    public function test_payment_can_be_recorded_with_blank_late_fee(): void
    {
        $this->actingAs($this->landlord)
            ->post(route('payments.store'), [
                'lease_id' => $this->lease->id,
                'amount' => 1000,
                'due_date' => '2026-11-20',
                'status' => 'pending',
                'late_fee_applied' => '',
            ])
            ->assertRedirect(route('payments.index'));

        $this->assertEquals(0.0, (float) Payment::sole()->late_fee_applied);
    }

    public function test_paid_payment_without_payment_date_defaults_to_today(): void
    {
        $this->actingAs($this->landlord)
            ->post(route('payments.store'), [
                'lease_id' => $this->lease->id,
                'amount' => 1000,
                'due_date' => '2026-11-20',
                'status' => 'paid',
            ])
            ->assertRedirect(route('payments.index'));

        $this->assertSame('2026-11-10', Payment::sole()->payment_date?->format('Y-m-d'));
    }
}
