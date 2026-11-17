<?php

namespace Tests\Feature;

use App\Models\Lease;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Tenant;
use App\Models\User;
use App\Notifications\PastDueNotification;
use App\Notifications\PaymentReceivedNotification;
use App\Notifications\RentDueNotification;
use App\Services\ReportService;
use App\Services\TenantAccountSummary;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class OwnerCompanyNameTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;

    private Tenant $tenant;

    private Lease $lease;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
        $this->travelTo('2026-11-17 10:00:00');

        $this->owner = User::factory()->create(['company_name' => 'Rivera Rentals LLC']);
        $property = Property::factory()->create(['user_id' => $this->owner->id, 'name' => 'Casa Azul']);
        $this->tenant = Tenant::factory()->create(['user_id' => $this->owner->id, 'first_name' => 'Ana']);
        $this->lease = Lease::factory()->withoutLateFee()->create([
            'property_id' => $property->id,
            'tenant_id' => $this->tenant->id,
            'status' => 'active',
            'monthly_rent' => 900,
            'next_due_date' => '2026-12-05',
        ]);
    }

    public function test_owner_can_set_the_company_name_in_their_profile(): void
    {
        $this->actingAs($this->owner)->patch(route('profile.update'), [
            'name' => $this->owner->name,
            'company_name' => 'Casas del Sol Inc.',
            'email' => $this->owner->email,
        ])->assertSessionHasNoErrors();

        $this->assertSame('Casas del Sol Inc.', $this->owner->fresh()->company_name);
    }

    public function test_admin_can_set_an_owners_company_name(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)->put(route('admin.owners.update', $this->owner), [
            'company_name' => 'Nueva Empresa SAS',
            'email' => $this->owner->email,
        ])->assertSessionHasNoErrors();

        $this->assertSame('Nueva Empresa SAS', $this->owner->fresh()->company_name);
        $this->actingAs($admin)->get(route('admin.owners.index'))->assertSee('Nueva Empresa SAS');
    }

    public function test_new_owners_can_enter_their_company_when_registering(): void
    {
        $this->post(route('register'), [
            'name' => 'Luis Rivera',
            'company_name' => 'Rivera Homes',
            'email' => 'luis@example.com',
            'password' => 'New-Password-2026!',
            'password_confirmation' => 'New-Password-2026!',
        ]);

        $this->assertSame('Rivera Homes', User::where('email', 'luis@example.com')->value('company_name'));
    }

    public function test_emails_are_sent_and_signed_by_the_owners_company(): void
    {
        $payment = Payment::factory()->create(['lease_id' => $this->lease->id, 'amount' => 900, 'status' => 'overdue', 'due_date' => '2026-11-05']);

        foreach ([new RentDueNotification($this->lease), new PastDueNotification($this->lease, $payment)] as $notification) {
            $mail = $notification->toMail($this->tenant);

            $this->assertStringContainsString('Rivera Rentals LLC', $mail->subject);
            $this->assertStringNotContainsString('Nolasco Rent', $mail->subject);
            $this->assertSame('Rivera Rentals LLC', $mail->from[1]);
            $this->assertSame('Rivera Rentals LLC', $mail->salutation);
        }
    }

    public function test_whatsapp_messages_are_signed_by_the_owners_company(): void
    {
        $payment = Payment::factory()->create(['lease_id' => $this->lease->id, 'amount' => 900, 'status' => 'paid', 'due_date' => '2026-11-05']);

        $this->assertStringEndsWith('— Rivera Rentals LLC', (new RentDueNotification($this->lease))->toWhatsApp($this->tenant)->text);
        $this->assertStringContainsString('— Rivera Rentals LLC', (new PaymentReceivedNotification($this->lease, $payment, 0))->toWhatsApp($this->tenant)->text);
        $this->assertStringEndsWith('— Rivera Rentals LLC', app(TenantAccountSummary::class)->replyFor($this->tenant));
    }

    public function test_receipt_and_payment_page_show_the_company(): void
    {
        $payment = Payment::factory()->create(['lease_id' => $this->lease->id, 'amount' => 900, 'status' => 'paid', 'due_date' => '2026-11-05', 'payment_date' => '2026-11-05']);

        $this->actingAs($this->owner)->get(route('payments.show', $payment))->assertSee('RIVERA RENTALS LLC');

        $html = view('documents.receipt', [
            'payment' => $payment->load('lease.property.user', 'lease.tenant', 'installments'),
            'qrBase64' => '',
            'verificationUrl' => 'https://example.com',
            'generated_at' => now(),
        ])->render();

        $this->assertStringContainsString('Rivera Rentals LLC', $html);
    }

    public function test_reports_carry_the_company_name(): void
    {
        $data = app(ReportService::class)->gatherData($this->owner, 'monthly', '11', 2026);

        $this->assertStringContainsString('RIVERA RENTALS LLC', app(ReportService::class)->generateExcel($data));
        $this->assertStringContainsString('RIVERA RENTALS LLC', view('reports.pdf', $data)->render());
    }

    public function test_tenant_portal_shows_the_managing_company(): void
    {
        $this->get('/tenant/'.$this->tenant->access_token)->assertOk()->assertSee('Rivera Rentals LLC');
    }

    public function test_without_a_company_the_platform_name_is_used(): void
    {
        $this->owner->update(['company_name' => null]);

        $mail = (new RentDueNotification($this->lease->fresh()))->toMail($this->tenant);

        $this->assertStringContainsString('Nolasco Rent', $mail->subject);
    }
}
