<?php

namespace Tests\Feature;

use App\Models\Document;
use App\Models\Expense;
use App\Models\Lease;
use App\Models\MaintenanceRequest;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HyperlinkedDashboardAndTablesTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_tables_hyperlink_directly_to_edit_views(): void
    {
        $landlord = User::factory()->create();
        $this->actingAs($landlord);

        $property = Property::factory()->create([
            'user_id' => $landlord->id,
            'name' => 'Sunset Villa 101',
        ]);

        $tenant = Tenant::factory()->create([
            'user_id' => $landlord->id,
            'first_name' => 'Roberto',
            'last_name' => 'Gomez',
        ]);

        $lease = Lease::factory()->create([
            'property_id' => $property->id,
            'tenant_id' => $tenant->id,
            'status' => 'active',
            'monthly_rent' => 2100,
        ]);

        $payment = Payment::factory()->create([
            'lease_id' => $lease->id,
            'amount' => 2100,
            'status' => 'pending',
            'due_date' => now()->addDays(5),
        ]);

        $maintenance = MaintenanceRequest::factory()->create([
            'property_id' => $property->id,
            'tenant_id' => $tenant->id,
            'lease_id' => $lease->id,
            'title' => 'Fuga de agua en tubería principal',
            'status' => 'open',
            'priority' => 'high',
        ]);

        $response = $this->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee(route('payments.edit', $payment));
        $response->assertSee(route('maintenance.edit', $maintenance));
        $response->assertSee(route('leases.edit', $lease));
        $response->assertSee('clickable-row');
    }

    public function test_properties_table_rows_hyperlink_to_edit(): void
    {
        $landlord = User::factory()->create();
        $this->actingAs($landlord);

        $property = Property::factory()->create([
            'user_id' => $landlord->id,
            'name' => 'Modern Condominium 4B',
        ]);

        $response = $this->get(route('properties.index'));

        $response->assertOk();
        $response->assertSee(route('properties.edit', $property));
        $response->assertSee('clickable-row');
        $response->assertSee("window.location='".route('properties.edit', $property)."'", false);
    }

    public function test_tenants_table_rows_hyperlink_to_edit(): void
    {
        $landlord = User::factory()->create();
        $this->actingAs($landlord);

        $tenant = Tenant::factory()->create([
            'user_id' => $landlord->id,
            'first_name' => 'Maria',
            'last_name' => 'Rodriguez',
        ]);

        $response = $this->get(route('tenants.index'));

        $response->assertOk();
        $response->assertSee(route('tenants.edit', $tenant));
        $response->assertSee('clickable-row');
        $response->assertSee("window.location='".route('tenants.edit', $tenant)."'", false);
    }

    public function test_leases_table_rows_hyperlink_to_edit(): void
    {
        $landlord = User::factory()->create();
        $this->actingAs($landlord);

        $property = Property::factory()->create(['user_id' => $landlord->id]);
        $tenant = Tenant::factory()->create(['user_id' => $landlord->id]);
        $lease = Lease::factory()->create([
            'property_id' => $property->id,
            'tenant_id' => $tenant->id,
        ]);

        $response = $this->get(route('leases.index'));

        $response->assertOk();
        $response->assertSee(route('leases.edit', $lease));
        $response->assertSee('clickable-row');
        $response->assertSee("window.location='".route('leases.edit', $lease)."'", false);
    }

    public function test_payments_table_rows_hyperlink_to_edit(): void
    {
        $landlord = User::factory()->create();
        $this->actingAs($landlord);

        $property = Property::factory()->create(['user_id' => $landlord->id]);
        $tenant = Tenant::factory()->create(['user_id' => $landlord->id]);
        $lease = Lease::factory()->create([
            'property_id' => $property->id,
            'tenant_id' => $tenant->id,
        ]);
        $payment = Payment::factory()->create([
            'lease_id' => $lease->id,
        ]);

        $response = $this->get(route('payments.index'));

        $response->assertOk();
        $response->assertSee(route('payments.edit', $payment));
        $response->assertSee('clickable-row');
        $response->assertSee("window.location='".route('payments.edit', $payment)."'", false);
    }

    public function test_expenses_table_hyperlinks_and_edit_update_flow(): void
    {
        $landlord = User::factory()->create();
        $this->actingAs($landlord);

        $property = Property::factory()->create(['user_id' => $landlord->id]);
        $expense = Expense::create([
            'property_id' => $property->id,
            'category' => 'repairs',
            'amount' => 350.00,
            'expense_date' => now()->format('Y-m-d'),
            'description' => 'Reparación de cerradura',
            'vendor' => 'Cerrajería Central',
        ]);

        // 1. Index contains edit hyperlink and clickable row
        $indexResponse = $this->get(route('expenses.index'));
        $indexResponse->assertOk();
        $indexResponse->assertSee(route('expenses.edit', $expense));
        $indexResponse->assertSee('clickable-row');

        // 2. Can view edit page
        $editResponse = $this->get(route('expenses.edit', $expense));
        $editResponse->assertOk();
        $editResponse->assertSee('Editar Gasto Operativo');
        $editResponse->assertSee('Cerrajería Central');

        // 3. Can update expense
        $updateResponse = $this->put(route('expenses.update', $expense), [
            'property_id' => $property->id,
            'category' => 'maintenance',
            'amount' => 420.50,
            'expense_date' => now()->format('Y-m-d'),
            'description' => 'Mantenimiento y cerrajería reforzada',
            'vendor' => 'Cerrajería Central PRO',
        ]);

        $updateResponse->assertRedirect(route('expenses.index'));
        $this->assertDatabaseHas('expenses', [
            'id' => $expense->id,
            'category' => 'maintenance',
            'amount' => 420.50,
            'vendor' => 'Cerrajería Central PRO',
        ]);
    }

    public function test_documents_table_hyperlinks_and_edit_update_flow(): void
    {
        $landlord = User::factory()->create();
        $this->actingAs($landlord);

        $property = Property::factory()->create(['user_id' => $landlord->id]);
        $tenant = Tenant::factory()->create(['user_id' => $landlord->id]);
        $lease = Lease::factory()->create([
            'property_id' => $property->id,
            'tenant_id' => $tenant->id,
        ]);

        $doc = Document::create([
            'lease_id' => $lease->id,
            'type' => 'lease',
            'file_path' => 'documents/test_contract.pdf',
            'data' => [
                'original_name' => 'Contrato Original 2026.pdf',
                'notes' => 'Primer borrador',
            ],
        ]);

        // 1. Index contains edit hyperlink and clickable row
        $indexResponse = $this->get(route('documents.index'));
        $indexResponse->assertOk();
        $indexResponse->assertSee(route('documents.edit', $doc));
        $indexResponse->assertSee('clickable-row');

        // 2. Can view edit page
        $editResponse = $this->get(route('documents.edit', $doc));
        $editResponse->assertOk();
        $editResponse->assertSee('Editar Metadatos de Documento');
        $editResponse->assertSee('Contrato Original 2026.pdf');

        // 3. Can update document metadata
        $updateResponse = $this->put(route('documents.update', $doc), [
            'lease_id' => $lease->id,
            'title' => 'Contrato Firmado y Notariado 2026.pdf',
            'notes' => 'Firmas de ambas partes registradas',
        ]);

        $updateResponse->assertRedirect(route('documents.index'));
        $doc->refresh();
        $this->assertSame('Contrato Firmado y Notariado 2026.pdf', $doc->data['original_name']);
        $this->assertSame('Firmas de ambas partes registradas', $doc->data['notes']);
    }

    public function test_maintenance_table_hyperlinks_and_edit_update_flow(): void
    {
        $landlord = User::factory()->create();
        $this->actingAs($landlord);

        $property = Property::factory()->create(['user_id' => $landlord->id]);
        $tenant = Tenant::factory()->create(['user_id' => $landlord->id]);
        $lease = Lease::factory()->create([
            'property_id' => $property->id,
            'tenant_id' => $tenant->id,
        ]);

        $req = MaintenanceRequest::factory()->create([
            'property_id' => $property->id,
            'tenant_id' => $tenant->id,
            'lease_id' => $lease->id,
            'title' => 'Aire acondicionado sin gas refrigerante',
            'status' => 'open',
            'priority' => 'medium',
        ]);

        // 1. Index contains edit hyperlink and clickable row
        $indexResponse = $this->get(route('maintenance.index'));
        $indexResponse->assertOk();
        $indexResponse->assertSee(route('maintenance.edit', $req));
        $indexResponse->assertSee('clickable-row');

        // 2. Can view edit page
        $editResponse = $this->get(route('maintenance.edit', $req));
        $editResponse->assertOk();
        $editResponse->assertSee('Editar Incidencia Técnica');
        $editResponse->assertSee('Aire acondicionado sin gas refrigerante');

        // 3. Can update maintenance request
        $updateResponse = $this->patch(route('maintenance.update', $req), [
            'title' => 'Aire acondicionado reparado y recargado',
            'description' => 'Se aplicó vacío y carga de gas R410A con éxito.',
            'status' => 'completed',
            'priority' => 'low',
        ]);

        $updateResponse->assertRedirect(route('maintenance.index'));
        $this->assertDatabaseHas('maintenance_requests', [
            'id' => $req->id,
            'title' => 'Aire acondicionado reparado y recargado',
            'status' => 'completed',
            'priority' => 'low',
        ]);
    }

    public function test_dashboard_renders_eight_module_cards_with_matching_colored_buttons(): void
    {
        $landlord = User::factory()->create();
        $this->actingAs($landlord);

        $response = $this->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee(route('properties.index'));
        $response->assertSee(route('tenants.index'));
        $response->assertSee(route('leases.index'));
        $response->assertSee(route('payments.index'));
        $response->assertSee(route('expenses.index'));
        $response->assertSee(route('documents.index'));
        $response->assertSee(route('maintenance.index'));
        $response->assertSee(route('reports.index'));

        // Verify color identity bindings for cards and buttons
        $response->assertSee('#4f46e5'); // Propiedades
        $response->assertSee('#06b6d4'); // Inquilinos
        $response->assertSee('#10b981'); // Contratos
        $response->assertSee('#f59e0b'); // Pagos
        $response->assertSee('#e11d48'); // Gastos
        $response->assertSee('#0284c7'); // Documentos
        $response->assertSee('#ea580c'); // Mantenimiento
        $response->assertSee('#8b5cf6'); // Reportes
    }
}
