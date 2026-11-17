<?php

namespace Tests\Feature;

use App\Models\Lease;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Tenant;
use App\Models\User;
use App\Notifications\Channels\WhatsAppChannel;
use App\Notifications\PaymentReceivedNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ReceiptDeliveryModeTest extends TestCase
{
    use RefreshDatabase;

    private User $landlord;

    private Tenant $tenant;

    private Lease $lease;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
        $this->travelTo('2026-11-17 10:00:00');

        $this->landlord = User::factory()->create();
        $property = Property::factory()->create(['user_id' => $this->landlord->id, 'name' => 'Torre Diamante 4B']);
        $this->tenant = Tenant::factory()->create([
            'user_id' => $this->landlord->id,
            'first_name' => 'Elena',
            'email' => 'elena@example.com',
            'phone' => '(504) 555-9876',
        ]);
        $this->lease = Lease::factory()->withoutLateFee()->create([
            'property_id' => $property->id,
            'tenant_id' => $this->tenant->id,
            'monthly_rent' => 1000,
            'status' => 'active',
        ]);

        config(['services.kapso' => array_merge(config('services.kapso'), [
            'api_key' => 'test-key',
            'phone_number_id' => '123456789',
            'templates' => ['payment_received' => ['es' => null, 'en' => null]],
        ])]);
    }

    private function recordPaidPayment(): void
    {
        $this->actingAs($this->landlord)->post(route('payments.store'), [
            'lease_id' => $this->lease->id,
            'amount' => 1000,
            'due_date' => '2026-11-20',
            'payment_date' => '2026-11-17',
            'status' => 'paid',
        ])->assertRedirect(route('payments.index'));
    }

    public function test_automatic_mode_sends_the_receipt_by_email_and_whatsapp_when_a_payment_is_recorded(): void
    {
        Notification::fake();

        $this->recordPaidPayment();

        Notification::assertSentTo($this->tenant, PaymentReceivedNotification::class,
            fn (PaymentReceivedNotification $notification, array $channels): bool => in_array('mail', $channels, true)
                && in_array(WhatsAppChannel::class, $channels, true));
        $this->assertStringContainsString('Factura enviada por / Receipt sent by correo/email (elena@example.com) + WhatsApp', session('success'));
    }

    public function test_manual_mode_does_not_send_anything_when_a_payment_is_recorded(): void
    {
        Notification::fake();
        $this->landlord->forceFill(['receipt_delivery' => User::RECEIPT_DELIVERY_MANUAL])->save();

        $this->recordPaidPayment();

        Notification::assertNothingSent();
        $this->assertStringContainsString('Modo manual', session('success'));
    }

    public function test_send_button_delivers_the_receipt_in_manual_mode(): void
    {
        Notification::fake();
        $this->landlord->forceFill(['receipt_delivery' => User::RECEIPT_DELIVERY_MANUAL])->save();
        $payment = Payment::factory()->create(['lease_id' => $this->lease->id, 'amount' => 1000, 'status' => 'paid', 'due_date' => '2026-11-05', 'payment_date' => '2026-11-05']);

        $this->actingAs($this->landlord)->from(route('payments.show', $payment))
            ->post(route('payments.sendReceipt', $payment))
            ->assertRedirect(route('payments.show', $payment))
            ->assertSessionHas('success', 'Factura enviada por / Receipt sent by correo/email (elena@example.com) + WhatsApp.');

        Notification::assertSentToTimes($this->tenant, PaymentReceivedNotification::class, 1);
    }

    public function test_receipt_email_has_the_pdf_attached_and_whatsapp_has_the_link(): void
    {
        Http::fake(['api.kapso.ai/*' => Http::response(['messages' => [['id' => 'wamid.1']]])]);
        $payment = Payment::factory()->create(['lease_id' => $this->lease->id, 'amount' => 1000, 'status' => 'paid', 'due_date' => '2026-11-05', 'payment_date' => '2026-11-05']);
        $notification = new PaymentReceivedNotification($this->lease, $payment, 0);

        $mail = $notification->toMail($this->tenant);

        $this->assertStringContainsString($payment->receiptReference(), $mail->subject);
        $this->assertSame('recibo_'.$payment->receiptReference().'.pdf', $mail->attachments[0]['options']['as']);
        $this->assertFileExists($mail->attachments[0]['file']);

        $this->tenant->notify($notification);

        Http::assertSent(fn (Request $request): bool => $request['type'] === 'document'
            && $request['document']['link'] === $notification->receiptUrl()
            && $request['document']['filename'] === 'recibo_'.$payment->receiptReference().'.pdf'
            && str_contains($request['document']['caption'], 'recibimos su pago de $1,000.00'));
        $this->get($notification->receiptUrl())->assertOk()->assertHeader('Content-Type', 'application/pdf');
    }

    public function test_receipt_cannot_be_sent_for_an_unpaid_payment(): void
    {
        Notification::fake();
        $payment = Payment::factory()->create(['lease_id' => $this->lease->id, 'status' => 'pending', 'due_date' => '2026-11-20']);

        $this->actingAs($this->landlord)->post(route('payments.sendReceipt', $payment))->assertSessionHas('error');

        Notification::assertNothingSent();
    }

    public function test_another_landlord_cannot_send_the_receipt(): void
    {
        $payment = Payment::factory()->create(['lease_id' => $this->lease->id, 'status' => 'paid', 'due_date' => '2026-11-05']);

        $this->actingAs(User::factory()->create())->post(route('payments.sendReceipt', $payment))->assertForbidden();
    }

    public function test_landlord_can_switch_between_automatic_and_manual(): void
    {
        $this->actingAs($this->landlord)->patch(route('payments.receiptDelivery'), ['receipt_delivery' => 'manual'])->assertSessionHasNoErrors();
        $this->assertFalse($this->landlord->fresh()->sendsReceiptsAutomatically());

        $this->actingAs($this->landlord)->get(route('payments.index'))->assertOk()->assertSee('Manual: la factura solo se envía');

        $this->actingAs($this->landlord)->patch(route('payments.receiptDelivery'), ['receipt_delivery' => 'automatic']);
        $this->assertTrue($this->landlord->fresh()->sendsReceiptsAutomatically());

        $this->actingAs($this->landlord)->patch(route('payments.receiptDelivery'), ['receipt_delivery' => 'sometimes'])->assertSessionHasErrors('receipt_delivery');
    }

    public function test_receipt_template_carries_the_pdf_in_the_spanish_header_only(): void
    {
        Http::fake(['api.kapso.ai/*' => Http::response(['messages' => [['id' => 'wamid.1']]])]);
        config([
            'services.kapso.templates.payment_received' => ['es' => 'pago_recibido_es', 'en' => 'pago_recibido_en'],
            'services.kapso.template_languages' => ['es' => 'es', 'en' => 'en_US'],
            'services.kapso.template_documents.payment_received' => ['es' => true, 'en' => false],
        ]);
        $payment = Payment::factory()->create(['lease_id' => $this->lease->id, 'amount' => 1000, 'status' => 'paid', 'due_date' => '2026-11-05', 'payment_date' => '2026-11-05']);
        $notification = new PaymentReceivedNotification($this->lease, $payment, 0, 1000);

        $this->tenant->notify($notification);

        Http::assertSent(fn (Request $request): bool => $request['template']['name'] === 'pago_recibido_es'
            && $request['template']['components'][0]['type'] === 'header'
            && $request['template']['components'][0]['parameters'][0]['document']['link'] === $notification->receiptUrl()
            && $request['template']['components'][1]['type'] === 'body');
        Http::assertSent(fn (Request $request): bool => $request['template']['name'] === 'pago_recibido_en'
            && $request['template']['components'][0]['type'] === 'body');
        Http::assertSentCount(2);
    }

    public function test_templates_get_the_company_as_their_last_variable_when_enabled(): void
    {
        Http::fake(['api.kapso.ai/*' => Http::response(['messages' => [['id' => 'wamid.1']]])]);
        $this->landlord->update(['company_name' => 'Rivera Rentals LLC']);
        config([
            'services.kapso.template_company' => true,
            'services.kapso.templates.payment_received' => ['es' => 'pago_recibido_es', 'en' => 'pago_recibido_en'],
            'services.kapso.template_languages' => ['es' => 'es', 'en' => 'en_US'],
            'services.kapso.template_documents.payment_received' => ['es' => false, 'en' => false],
        ]);
        $payment = Payment::factory()->create(['lease_id' => $this->lease->id, 'amount' => 1000, 'status' => 'paid', 'due_date' => '2026-11-05', 'payment_date' => '2026-11-05']);

        $this->tenant->notify(new PaymentReceivedNotification($this->lease->fresh(), $payment, 0, 1000));

        Http::assertSent(function (Request $request): bool {
            $values = array_column($request['template']['components'][0]['parameters'], 'text');

            return count($values) === 5 && end($values) === 'Rivera Rentals LLC';
        });
    }

    public function test_automatic_mode_skips_charges_due_before_the_start_date(): void
    {
        Notification::fake();
        config(['services.kapso.receipts_automatic_from' => '2026-12-01']);

        $this->recordPaidPayment();

        Notification::assertNothingSent();
        $this->assertStringContainsString('no se envió automáticamente', session('success'));
    }

    public function test_automatic_mode_sends_for_charges_due_from_the_start_date(): void
    {
        Notification::fake();
        config(['services.kapso.receipts_automatic_from' => '2026-12-01']);

        $this->actingAs($this->landlord)->post(route('payments.store'), [
            'lease_id' => $this->lease->id,
            'amount' => 1000,
            'due_date' => '2026-12-05',
            'status' => 'partial',
            'installments' => [['amount' => 1000, 'paid_on' => '2026-11-17', 'method' => 'zelle']],
        ]);

        Notification::assertSentTo($this->tenant, PaymentReceivedNotification::class);
    }

    public function test_manual_send_still_works_for_older_charges(): void
    {
        Notification::fake();
        config(['services.kapso.receipts_automatic_from' => '2026-12-01']);
        $payment = Payment::factory()->create(['lease_id' => $this->lease->id, 'amount' => 1000, 'status' => 'paid', 'due_date' => '2026-03-05', 'payment_date' => '2026-03-05']);

        $this->actingAs($this->landlord)->post(route('payments.sendReceipt', $payment))->assertSessionHas('success');

        Notification::assertSentTo($this->tenant, PaymentReceivedNotification::class);
    }
}
