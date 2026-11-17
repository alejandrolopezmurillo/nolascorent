<?php

namespace Tests\Feature;

use App\Models\Document;
use App\Models\Lease;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Tenant;
use App\Models\User;
use App\Notifications\PaymentReceivedNotification;
use App\Services\ReceiptService;
use App\Services\TenantAccountSummary;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PaymentInstallmentsTest extends TestCase
{
    use RefreshDatabase;

    private User $landlord;

    private Tenant $tenant;

    private Lease $lease;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
        Notification::fake();
        $this->travelTo('2026-11-17 10:00:00');

        $this->landlord = User::factory()->create();
        $property = Property::factory()->create(['user_id' => $this->landlord->id, 'name' => 'Edificio 101']);
        $this->tenant = Tenant::factory()->create(['user_id' => $this->landlord->id, 'email' => 'ana@example.com']);
        $this->lease = Lease::factory()->withoutLateFee()->create([
            'property_id' => $property->id,
            'tenant_id' => $this->tenant->id,
            'monthly_rent' => 1200,
            'status' => 'active',
        ]);
    }

    private function charge(string $status = 'pending'): Payment
    {
        return Payment::factory()->create([
            'lease_id' => $this->lease->id,
            'amount' => 1200,
            'late_fee_applied' => 0,
            'due_date' => '2026-11-20',
            'payment_date' => null,
            'status' => $status,
        ]);
    }

    public function test_several_payments_can_be_recorded_at_once_and_add_up(): void
    {
        $this->actingAs($this->landlord)->post(route('payments.store'), [
            'lease_id' => $this->lease->id,
            'amount' => 1200,
            'due_date' => '2026-11-20',
            'status' => 'partial',
            'installments' => [
                ['amount' => 500, 'paid_on' => '2026-11-10', 'method' => 'check', 'reference' => 'CHK-1001'],
                ['amount' => 400, 'paid_on' => '2026-11-12', 'method' => 'bank_transfer', 'reference' => 'ACH-55'],
                ['amount' => 300, 'paid_on' => '2026-11-15', 'method' => 'cash'],
            ],
        ])->assertRedirect(route('payments.index'));

        $payment = Payment::sole();

        $this->assertSame(3, $payment->installments()->count());
        $this->assertSame(1200.0, $payment->amountPaid());
        $this->assertSame('paid', $payment->status);
        $this->assertSame('2026-11-15', $payment->payment_date->format('Y-m-d'));
        $this->assertSame('cash', $payment->method);
    }

    public function test_payments_below_the_rent_leave_it_partial_with_the_balance_due(): void
    {
        $this->actingAs($this->landlord)->post(route('payments.store'), [
            'lease_id' => $this->lease->id,
            'amount' => 1200,
            'due_date' => '2026-11-20',
            'status' => 'partial',
            'installments' => [['amount' => 500, 'paid_on' => '2026-11-10', 'method' => 'check']],
        ]);

        $payment = Payment::sole();

        $this->assertSame('partial', $payment->status);
        $this->assertSame(700.0, $payment->balanceDue());
    }

    public function test_recording_again_for_the_same_month_adds_to_the_existing_charge(): void
    {
        $payment = $this->charge();

        foreach ([['check', 500], ['bank_transfer', 400], ['cash', 300]] as [$method, $amount]) {
            $this->actingAs($this->landlord)->post(route('payments.store'), [
                'lease_id' => $this->lease->id,
                'amount' => 1200,
                'due_date' => '2026-11-20',
                'status' => 'partial',
                'installments' => [['amount' => $amount, 'paid_on' => '2026-11-17', 'method' => $method]],
            ])->assertRedirect(route('payments.show', $payment));
        }

        $this->assertSame(1, Payment::count());
        $this->assertSame(['check', 'bank_transfer', 'cash'], $payment->installments()->pluck('method')->all());
        $this->assertSame('paid', $payment->fresh()->status);
    }

    public function test_payments_can_be_added_one_by_one_from_the_payment_page(): void
    {
        $payment = $this->charge();

        $this->actingAs($this->landlord)->post(route('payments.installments.store', $payment), [
            'amount' => 600, 'paid_on' => '2026-11-10', 'method' => 'check', 'reference' => 'CHK-77',
        ])->assertRedirect(route('payments.show', $payment))->assertSessionHas('success');

        $this->assertSame('partial', $payment->fresh()->status);

        $this->actingAs($this->landlord)->post(route('payments.installments.store', $payment), [
            'amount' => 600, 'paid_on' => '2026-11-16', 'method' => 'zelle',
        ]);

        $this->assertSame('paid', $payment->fresh()->status);

        $this->actingAs($this->landlord)->get(route('payments.show', $payment))
            ->assertOk()
            ->assertSee('Pagos recibidos')
            ->assertSee('CHK-77')
            ->assertSee('Cheque')
            ->assertSee('$1,200.00');
    }

    public function test_there_is_no_limit_on_how_many_payments_a_charge_takes(): void
    {
        $payment = $this->charge();

        foreach (range(1, 12) as $day) {
            $this->actingAs($this->landlord)->post(route('payments.installments.store', $payment), [
                'amount' => 100, 'paid_on' => sprintf('2026-11-%02d', $day), 'method' => 'cash',
            ]);
        }

        $this->assertSame(12, $payment->installments()->count());
        $this->assertSame('paid', $payment->fresh()->status);
    }

    public function test_removing_a_payment_reopens_the_balance(): void
    {
        $payment = $this->charge();
        $payment->addInstallment(1200, '2026-11-10', 'check');
        $installment = $payment->installments()->sole();

        $this->actingAs($this->landlord)->delete(route('payments.installments.destroy', [$payment, $installment]))
            ->assertRedirect(route('payments.show', $payment));

        $payment->refresh();
        $this->assertSame('pending', $payment->status);
        $this->assertNull($payment->payment_date);
        $this->assertSame(1200.0, $payment->balanceDue());
    }

    public function test_each_payment_sends_its_own_receipt_in_automatic_mode(): void
    {
        $payment = $this->charge();

        $this->actingAs($this->landlord)->post(route('payments.installments.store', $payment), ['amount' => 500, 'method' => 'check']);
        $this->actingAs($this->landlord)->post(route('payments.installments.store', $payment), ['amount' => 700, 'method' => 'cash']);

        Notification::assertSentToTimes($this->tenant, PaymentReceivedNotification::class, 2);
        Notification::assertSentTo($this->tenant, PaymentReceivedNotification::class,
            fn (PaymentReceivedNotification $notification): bool => $notification->amountReceived === 500.0);
    }

    public function test_tenant_balance_counts_partial_payments(): void
    {
        $this->travelTo('2026-11-25 10:00:00');
        $payment = $this->charge('overdue');
        $payment->addInstallment(500, '2026-11-21', 'check');

        $lease = $this->lease->fresh(['payments']);

        $this->assertSame(700.0, app(TenantAccountSummary::class)->outstandingBalance($lease));
    }

    public function test_another_landlord_cannot_add_or_remove_payments(): void
    {
        $payment = $this->charge();
        $payment->addInstallment(100, '2026-11-10', 'cash');
        $stranger = User::factory()->create();

        $this->actingAs($stranger)->post(route('payments.installments.store', $payment), ['amount' => 50])->assertForbidden();
        $this->actingAs($stranger)->delete(route('payments.installments.destroy', [$payment, $payment->installments()->sole()]))->assertForbidden();
    }

    public function test_invalid_payment_rows_are_rejected(): void
    {
        $payment = $this->charge();

        $this->actingAs($this->landlord)->post(route('payments.installments.store', $payment), ['amount' => 0, 'method' => 'bitcoin'])
            ->assertSessionHasErrors(['amount', 'method']);

        $this->assertSame(0, $payment->installments()->count());
    }

    public function test_marking_paid_without_listing_payments_records_the_full_amount(): void
    {
        $payment = $this->charge();

        $this->actingAs($this->landlord)->put(route('payments.update', $payment), [
            'lease_id' => $this->lease->id,
            'amount' => 1200,
            'due_date' => '2026-11-20',
            'payment_date' => '2026-11-17',
            'status' => 'paid',
            'method' => 'Cheque 123',
        ]);

        $installment = $payment->installments()->sole();
        $this->assertSame('1200.00', $installment->amount);
        $this->assertSame('check', $installment->method);
    }

    public function test_record_payment_form_lists_the_clients_open_months(): void
    {
        $payment = $this->charge('overdue');
        $payment->addInstallment(200, '2026-11-10', 'cash');

        $this->actingAs($this->landlord)->get(route('payments.create', ['lease_id' => $this->lease->id]))
            ->assertOk()
            ->assertSee('Registrar pago')
            ->assertSee('Vencimiento (según el contrato)')
            ->assertSee('Pagos recibidos')
            ->assertSee('Agregar otro pago')
            ->assertDontSee('Día del mes')
            ->assertViewHas('openCharges', fn ($charges) => $charges[$this->lease->id]->first()->balanceDue() === 1000.0)
            ->assertViewHas('selectedLeaseId', $this->lease->id);
    }

    public function test_paying_an_open_month_only_adds_the_payment(): void
    {
        $payment = $this->charge('overdue');

        $this->actingAs($this->landlord)->post(route('payments.store'), [
            'lease_id' => $this->lease->id,
            'payment_id' => $payment->id,
            'amount' => 1200,
            'status' => 'partial',
            'installments' => [['amount' => 700, 'paid_on' => '2026-11-17', 'method' => 'check', 'reference' => 'CHK-9']],
        ])->assertRedirect(route('payments.show', $payment));

        $payment->refresh();
        $this->assertSame(1, Payment::count());
        $this->assertSame('1200.00', $payment->amount);
        $this->assertSame('partial', $payment->status);
        $this->assertSame(500.0, $payment->balanceDue());
    }

    public function test_paying_another_landlords_charge_is_not_allowed(): void
    {
        $payment = $this->charge();
        $otherLease = Lease::factory()->create(['property_id' => Property::factory()->create(['user_id' => $this->landlord->id])->id]);

        $this->actingAs($this->landlord)->post(route('payments.store'), [
            'lease_id' => $otherLease->id,
            'payment_id' => $payment->id,
            'amount' => 1200,
            'status' => 'partial',
            'installments' => [['amount' => 100, 'method' => 'cash']],
        ])->assertNotFound();
    }

    public function test_paying_without_an_amount_is_rejected(): void
    {
        $payment = $this->charge();

        $this->actingAs($this->landlord)->post(route('payments.store'), [
            'lease_id' => $this->lease->id,
            'payment_id' => $payment->id,
            'amount' => 1200,
            'status' => 'partial',
        ])->assertSessionHasErrors('installments');

        $this->assertSame(0, $payment->installments()->count());
    }

    public function test_simple_form_adds_the_payment_to_the_month_that_is_due(): void
    {
        $payment = $this->charge('overdue');

        $this->actingAs($this->landlord)->post(route('payments.store'), [
            'lease_id' => $this->lease->id,
            'amount' => 1200,
            'status' => 'partial',
            'due_date' => '2026-11-20',
            'installments' => [['amount' => 2000, 'paid_on' => '2026-11-01', 'method' => 'zelle']],
            'notes' => 'Pago por Zelle',
        ])->assertRedirect(route('payments.show', $payment));

        $payment->refresh();
        $this->assertSame(1, Payment::count());
        $this->assertSame('paid', $payment->status);
        $this->assertSame('zelle', $payment->installments()->sole()->method);
    }

    public function test_date_fields_are_shown_in_us_format(): void
    {
        $this->actingAs($this->landlord)->get(route('payments.create'))
            ->assertOk()
            ->assertSee('window.nrUsDateInputs', false)
            ->assertSee('mm/dd/yyyy');
    }

    public function test_due_date_always_follows_the_lease_due_day(): void
    {
        $this->lease->update(['due_day' => 6]);

        $this->actingAs($this->landlord)->post(route('payments.store'), [
            'lease_id' => $this->lease->id,
            'amount' => 1200,
            'status' => 'partial',
            'due_date' => '2026-12-20',
            'installments' => [['amount' => 500, 'paid_on' => '2026-12-02', 'method' => 'cash']],
        ]);

        $this->assertSame('2026-12-06', Payment::sole()->due_date->format('Y-m-d'));
    }

    public function test_paying_after_the_lease_due_day_adds_the_late_fee(): void
    {
        $this->lease->update(['due_day' => 6, 'late_fee_type' => 'fixed', 'late_fee_amount' => 35, 'grace_period_days' => 0, 'late_fee_rules' => [['type' => 'fixed', 'amount' => 35, 'grace_period_days' => 0]]]);
        $charge = Payment::factory()->create(['lease_id' => $this->lease->id, 'amount' => 1200, 'late_fee_applied' => 0, 'due_date' => '2026-12-06', 'status' => 'pending', 'payment_date' => null]);

        $this->actingAs($this->landlord)->post(route('payments.store'), [
            'lease_id' => $this->lease->id,
            'amount' => 1200,
            'status' => 'partial',
            'due_date' => '2026-12-06',
            'installments' => [
                ['amount' => 600, 'paid_on' => '2026-12-04', 'method' => 'check'],
                ['amount' => 635, 'paid_on' => '2026-12-09', 'method' => 'cash'],
            ],
        ]);

        $charge->refresh();
        $this->assertSame('35.00', $charge->late_fee_applied);
        $this->assertSame(2, $charge->installments()->count());
        $this->assertSame('paid', $charge->status);
    }

    public function test_paying_on_time_adds_no_late_fee(): void
    {
        $this->lease->update(['due_day' => 6, 'late_fee_rules' => [['type' => 'fixed', 'amount' => 35, 'grace_period_days' => 0]]]);
        $charge = Payment::factory()->create(['lease_id' => $this->lease->id, 'amount' => 1200, 'late_fee_applied' => 0, 'due_date' => '2026-12-06', 'status' => 'pending', 'payment_date' => null]);

        $this->actingAs($this->landlord)->post(route('payments.store'), [
            'lease_id' => $this->lease->id,
            'amount' => 1200,
            'status' => 'partial',
            'due_date' => '2026-12-06',
            'installments' => [['amount' => 1200, 'paid_on' => '2026-12-05', 'method' => 'zelle']],
        ]);

        $this->assertSame('0.00', $charge->fresh()->late_fee_applied);
        $this->assertSame('paid', $charge->fresh()->status);
    }

    public function test_receipt_lists_each_payment_like_the_form(): void
    {
        $payment = $this->charge();
        $payment->addInstallment(700, '2026-11-10', 'bank_transfer', 'ACH-88231');
        $payment->addInstallment(500, '2026-11-12', 'zelle', 'ZL-5521');

        $html = view('documents.receipt', [
            'payment' => $payment->fresh()->load('lease.property.user', 'lease.tenant', 'installments'),
            'qrBase64' => '',
            'verificationUrl' => 'https://example.com',
            'generated_at' => now(),
        ])->render();

        $this->assertStringContainsString('Pagos recibidos / Payments received (2)', $html);
        $this->assertStringContainsString('Transferencia bancaria / Bank transfer + Zelle', $html);
        $this->assertStringContainsString('ACH-88231', $html);
        $this->assertStringContainsString('ZL-5521', $html);
        $this->assertStringContainsString('$700.00', $html);
        $this->assertStringContainsString('$500.00', $html);
    }

    public function test_receipt_is_rebuilt_when_another_payment_is_added(): void
    {
        $payment = $this->charge();
        $payment->addInstallment(300, '2026-11-10', 'cash');
        app(ReceiptService::class)->generate($payment->fresh(), true);

        $payment->addInstallment(200, '2026-11-12', 'zelle');

        $this->actingAs($this->landlord)->get(route('payments.receipt', $payment))->assertOk();

        $snapshot = Document::where('lease_id', $this->lease->id)->where('type', 'receipt')->value('data');
        $this->assertSame(2, $snapshot['installments']);
        $this->assertEquals(500, $snapshot['paid']);
    }
}
