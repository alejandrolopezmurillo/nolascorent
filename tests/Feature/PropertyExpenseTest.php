<?php

namespace Tests\Feature;

use App\Models\Expense;
use App\Models\Lease;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PropertyExpenseTest extends TestCase
{
    use RefreshDatabase;

    public function test_landlord_can_view_expenses_index_page(): void
    {
        $landlord = User::factory()->create();
        $property = Property::factory()->create(['user_id' => $landlord->id, 'name' => 'Casa Condado']);

        Expense::create([
            'property_id' => $property->id,
            'category' => 'maintenance',
            'amount' => 150.50,
            'expense_date' => now()->format('Y-m-d'),
            'description' => 'Reparación de cerradura principal',
            'vendor' => 'Cerrajería Express',
        ]);

        $response = $this->actingAs($landlord)->get(route('expenses.index'));

        $response->assertStatus(200);
        $response->assertSee('Casa Condado');
        $response->assertSee('Reparación de cerradura principal');
        $response->assertSee('150.50');
    }

    public function test_landlord_can_register_expense_with_receipt_and_redirect_to_property(): void
    {
        Storage::fake('local');

        $landlord = User::factory()->create();
        $property = Property::factory()->create(['user_id' => $landlord->id]);

        $receiptFile = UploadedFile::fake()->create('factura_reparacion.pdf', 500, 'application/pdf');

        $response = $this->actingAs($landlord)->post(route('expenses.store'), [
            'property_id' => $property->id,
            'category' => 'repairs',
            'amount' => 85.00,
            'expense_date' => now()->format('Y-m-d'),
            'description' => 'Cambio de llave de paso en cocina',
            'vendor' => 'Plomería Rodríguez',
            'receipt' => $receiptFile,
            'redirect_to' => 'property',
        ]);

        $response->assertRedirect(route('properties.show', $property));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('expenses', [
            'property_id' => $property->id,
            'category' => 'repairs',
            'amount' => 85.00,
            'vendor' => 'Plomería Rodríguez',
        ]);

        $expense = Expense::where('property_id', $property->id)->first();
        $this->assertNotNull($expense->receipt_path);
        Storage::disk('local')->assertExists($expense->receipt_path);
    }

    public function test_landlord_cannot_register_expense_for_another_users_property(): void
    {
        $landlord1 = User::factory()->create();
        $landlord2 = User::factory()->create();
        $propertyOther = Property::factory()->create(['user_id' => $landlord2->id]);

        $response = $this->actingAs($landlord1)->post(route('expenses.store'), [
            'property_id' => $propertyOther->id,
            'category' => 'repairs',
            'amount' => 200.00,
            'expense_date' => now()->format('Y-m-d'),
        ]);

        $response->assertStatus(403);
    }

    public function test_landlord_can_view_and_download_receipt(): void
    {
        Storage::fake('local');

        $landlord = User::factory()->create();
        $property = Property::factory()->create(['user_id' => $landlord->id]);

        $file = UploadedFile::fake()->create('recibo_impuesto.pdf', 300, 'application/pdf');
        $storedPath = $file->store('expenses/receipts', 'local');

        $expense = Expense::create([
            'property_id' => $property->id,
            'category' => 'taxes',
            'amount' => 450.00,
            'expense_date' => now()->format('Y-m-d'),
            'receipt_path' => $storedPath,
        ]);

        $response = $this->actingAs($landlord)->get(route('expenses.receipt', $expense));

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/pdf');
    }

    public function test_landlord_can_delete_expense_and_file_is_removed(): void
    {
        Storage::fake('local');

        $landlord = User::factory()->create();
        $property = Property::factory()->create(['user_id' => $landlord->id]);

        $file = UploadedFile::fake()->create('comprobante.png', 100, 'image/png');
        $storedPath = $file->store('expenses/receipts', 'local');

        $expense = Expense::create([
            'property_id' => $property->id,
            'category' => 'utilities',
            'amount' => 75.00,
            'expense_date' => now()->format('Y-m-d'),
            'receipt_path' => $storedPath,
        ]);

        $this->assertDatabaseHas('expenses', ['id' => $expense->id]);
        Storage::disk('local')->assertExists($storedPath);

        $response = $this->actingAs($landlord)->delete(route('expenses.destroy', $expense), [
            'redirect_to' => 'property',
        ]);

        $response->assertRedirect(route('properties.show', $property));
        $this->assertDatabaseMissing('expenses', ['id' => $expense->id]);
        Storage::disk('local')->assertMissing($storedPath);
    }

    public function test_property_show_calculates_financial_summary_with_revenues_and_expenses(): void
    {
        $landlord = User::factory()->create();
        $property = Property::factory()->create(['user_id' => $landlord->id, 'name' => 'Torre Diamante']);
        $tenant = Tenant::factory()->create();

        $lease = Lease::factory()->create([
            'property_id' => $property->id,
            'tenant_id' => $tenant->id,
            'monthly_rent' => 1000.00,
            'status' => 'active',
        ]);

        // Revenue paid: $1000
        Payment::factory()->create([
            'lease_id' => $lease->id,
            'amount' => 1000.00,
            'status' => 'paid',
            'payment_date' => now()->format('Y-m-d'),
        ]);

        // Expenses: $250
        Expense::create([
            'property_id' => $property->id,
            'category' => 'repairs',
            'amount' => 250.00,
            'expense_date' => now()->format('Y-m-d'),
            'description' => 'Pintura exterior y sellador',
        ]);

        $response = $this->actingAs($landlord)->get(route('properties.show', $property));

        $response->assertStatus(200);
        $response->assertSee('Ingresos Cobrados');
        $response->assertSee('1,000.00');
        $response->assertSee('Gastos Operativos');
        $response->assertSee('250.00');
        $response->assertSee('Flujo Operativo Neto');
        $response->assertSee('750.00');
        $response->assertSee('Pintura exterior y sellador');
    }
}
