<?php

namespace Tests\Feature;

use App\Models\Document;
use App\Models\Lease;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Tenant;
use App\Models\User;
use App\Services\QrCodeService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PaymentReceiptWithQrTest extends TestCase
{
    use RefreshDatabase;

    public function test_payment_creation_generates_bilingual_receipt_pdf_with_qr(): void
    {
        Storage::fake('local');

        $landlord = User::factory()->create();
        $property = Property::factory()->create(['user_id' => $landlord->id, 'name' => 'Condominio Bella Vista']);
        $tenant = Tenant::factory()->create(['first_name' => 'Laura', 'last_name' => 'Sanchez']);

        $lease = Lease::factory()->create([
            'property_id' => $property->id,
            'tenant_id' => $tenant->id,
            'monthly_rent' => 800.00,
            'status' => 'active',
        ]);

        $response = $this->actingAs($landlord)->post(route('payments.store'), [
            'lease_id' => $lease->id,
            'amount' => 800.00,
            'due_date' => now()->format('Y-m-d'),
            'payment_date' => now()->format('Y-m-d'),
            'status' => 'paid',
            'method' => 'Zelle',
            'notes' => 'Pago puntual del mes',
        ]);

        $response->assertRedirect(route('payments.index'));

        $payment = Payment::where('lease_id', $lease->id)->first();
        $this->assertNotNull($payment);
        $this->assertNotNull($payment->receipt_path);

        Storage::disk('local')->assertExists($payment->receipt_path);

        // Document record created in documents table
        $this->assertDatabaseHas('documents', [
            'lease_id' => $lease->id,
            'type' => 'receipt',
            'file_path' => $payment->receipt_path,
        ]);
    }

    public function test_monthly_charges_generation_creates_receipts_for_leases(): void
    {
        Storage::fake('local');

        $landlord = User::factory()->create();
        $property = Property::factory()->create(['user_id' => $landlord->id]);
        $tenant = Tenant::factory()->create();

        $lease = Lease::factory()->create([
            'property_id' => $property->id,
            'tenant_id' => $tenant->id,
            'monthly_rent' => 650.00,
            'due_day' => 5,
            'status' => 'active',
        ]);

        $response = $this->actingAs($landlord)->post(route('payments.generateMonthly'), [
            'year' => now()->year,
            'month' => now()->month,
            'due_day' => 5,
        ]);

        $response->assertRedirect();

        $payment = Payment::where('lease_id', $lease->id)->first();
        $this->assertNotNull($payment);
        $this->assertNotNull($payment->receipt_path);
        Storage::disk('local')->assertExists($payment->receipt_path);
    }

    public function test_qr_code_service_generates_valid_svg_and_data_uri(): void
    {
        $url = 'https://nolascorent.test/receipts/verify/123?sig=abcdef123456';

        $svg = QrCodeService::svg($url, 180, 2);
        $this->assertStringContainsString('<svg', $svg);
        $this->assertStringContainsString('viewBox="0 0 180 180"', $svg);
        $this->assertStringContainsString('<path', $svg);

        $dataUri = QrCodeService::dataUri($url, 180, 2);
        $this->assertStringStartsWith('data:image/', $dataUri);
        $this->assertStringContainsString('base64,', $dataUri);
    }

    public function test_public_qr_verification_endpoint_renders_bilingual_receipt_details(): void
    {
        $landlord = User::factory()->create();
        $property = Property::factory()->create(['user_id' => $landlord->id, 'name' => 'Villa Real']);
        $tenant = Tenant::factory()->create(['first_name' => 'Roberto', 'last_name' => 'Mendoza']);

        $lease = Lease::factory()->create([
            'property_id' => $property->id,
            'tenant_id' => $tenant->id,
            'monthly_rent' => 1200.00,
        ]);

        $payment = Payment::factory()->create([
            'lease_id' => $lease->id,
            'amount' => 1200.00,
            'late_fee_applied' => 50.00,
            'status' => 'paid',
            'due_date' => now()->format('Y-m-d'),
            'payment_date' => now()->format('Y-m-d'),
        ]);

        $this->get(route('payments.receipt.verify', $payment))->assertForbidden();

        $response = $this->get(route('payments.receipt.verify', ['payment' => $payment, 'sig' => $payment->verificationHash()]));

        $response->assertStatus(200);
        $response->assertSee('Recibo Auténtico y Verificado');
        $response->assertSee('Villa Real');
        $response->assertSee('Roberto Mendoza');
        $response->assertSee('1,250.00');
        $response->assertSee($payment->receiptReference());
    }

    public function test_landlord_and_signed_guest_can_download_receipt_pdf(): void
    {
        Storage::fake('local');

        $landlord = User::factory()->create();
        $stranger = User::factory()->create();
        $property = Property::factory()->create(['user_id' => $landlord->id]);
        $tenant = Tenant::factory()->create();

        $lease = Lease::factory()->create([
            'property_id' => $property->id,
            'tenant_id' => $tenant->id,
            'monthly_rent' => 900.00,
        ]);

        $payment = Payment::factory()->create([
            'lease_id' => $lease->id,
            'amount' => 900.00,
            'status' => 'paid',
            'due_date' => now()->format('Y-m-d'),
        ]);

        // 1. Authenticated landlord downloads
        $response1 = $this->actingAs($landlord)->get(route('payments.receipt', $payment));
        $response1->assertStatus(200);
        $response1->assertHeader('Content-Type', 'application/pdf');

        // 2. Stranger without signature is rejected
        $response2 = $this->actingAs($stranger)->get(route('payments.receipt', $payment));
        $response2->assertStatus(403);

        // 3. Guest with valid signature hash downloads successfully
        $sig = $payment->verificationHash();
        $response3 = $this->get(route('payments.receipt', ['payment' => $payment->id, 'sig' => $sig]));
        $response3->assertStatus(200);
        $response3->assertHeader('Content-Type', 'application/pdf');
    }
}
