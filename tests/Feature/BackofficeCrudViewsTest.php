<?php

namespace Tests\Feature;

use App\Models\Document;
use App\Models\Lease;
use App\Models\MaintenanceRequest;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BackofficeCrudViewsTest extends TestCase
{
    use RefreshDatabase;

    protected User $landlord;

    protected Property $property;

    protected Tenant $tenant;

    protected Lease $lease;

    protected function setUp(): void
    {
        parent::setUp();

        $this->landlord = User::factory()->create();
        $this->property = Property::factory()->create([
            'user_id' => $this->landlord->id,
            'name' => 'Condominio Mirage 402',
            'city' => 'Metropolis',
        ]);
        $this->tenant = Tenant::factory()->create([
            'user_id' => $this->landlord->id,
            'first_name' => 'Alejandro',
            'last_name' => 'Vargas',
            'email' => 'alejandro@example.com',
        ]);
        $this->lease = Lease::factory()->create([
            'property_id' => $this->property->id,
            'tenant_id' => $this->tenant->id,
            'monthly_rent' => 2100.00,
            'status' => 'active',
        ]);
    }

    public function test_landlord_can_view_tenants_crud_views(): void
    {
        $this->actingAs($this->landlord);

        // Create
        $resCreate = $this->get(route('tenants.create'));
        $resCreate->assertStatus(200);
        $resCreate->assertSee(route('tenants.store'));

        // Edit
        $resEdit = $this->get(route('tenants.edit', $this->tenant));
        $resEdit->assertStatus(200);
        $resEdit->assertSee('Alejandro');
        $resEdit->assertSee('alejandro@example.com');

        // Show
        $resShow = $this->get(route('tenants.show', $this->tenant));
        $resShow->assertStatus(200);
        $resShow->assertSee('Alejandro Vargas');
        $resShow->assertSee($this->tenant->portal_code);
    }

    public function test_landlord_can_view_leases_crud_views(): void
    {
        $this->actingAs($this->landlord);

        // Index
        $resIndex = $this->get(route('leases.index'));
        $resIndex->assertStatus(200);
        $resIndex->assertSee('Condominio Mirage 402');
        $resIndex->assertSee('Alejandro Vargas');
        $resIndex->assertSee('leases_tbl_property');

        // Create
        $resCreate = $this->get(route('leases.create'));
        $resCreate->assertStatus(200);
        $resCreate->assertSee('Condominio Mirage 402');

        // Edit
        $resEdit = $this->get(route('leases.edit', $this->lease));
        $resEdit->assertStatus(200);
        $resEdit->assertSee('2100.00');

        // Show
        $resShow = $this->get(route('leases.show', $this->lease));
        $resShow->assertStatus(200);
        $resShow->assertSee('Condominio Mirage 402');
        $resShow->assertSee('Alejandro Vargas');
    }

    public function test_landlord_can_view_payments_crud_views(): void
    {
        $this->actingAs($this->landlord);

        $payment = Payment::factory()->create([
            'lease_id' => $this->lease->id,
            'amount' => 2100.00,
            'status' => 'paid',
        ]);

        // Index
        $resIndex = $this->get(route('payments.index'));
        $resIndex->assertStatus(200);
        $resIndex->assertSee('payments_stat_collected');
        $resIndex->assertSee('2,100.00');

        // Create
        $resCreate = $this->get(route('payments.create'));
        $resCreate->assertStatus(200);
        $resCreate->assertSee('Condominio Mirage 402');

        // Edit
        $resEdit = $this->get(route('payments.edit', $payment));
        $resEdit->assertStatus(200);
        $resEdit->assertSee('2100');

        // Show
        $resShow = $this->get(route('payments.show', $payment));
        $resShow->assertStatus(200);
        $resShow->assertSee('NOLASCORENT ENTERPRISE');
        $resShow->assertSee('2,100.00');
    }

    public function test_landlord_can_view_documents_crud_views(): void
    {
        $this->actingAs($this->landlord);

        $document = Document::create([
            'lease_id' => $this->lease->id,
            'type' => 'lease',
            'file_path' => 'documents/test_lease.pdf',
            'data' => ['notes' => 'Test agreement note'],
        ]);

        // Index
        $resIndex = $this->get(route('documents.index'));
        $resIndex->assertStatus(200);
        $resIndex->assertSee('docs_tbl_type');
        $resIndex->assertSee('Contrato de Arrendamiento');

        // Create
        $resCreate = $this->get(route('documents.create'));
        $resCreate->assertStatus(200);
        $resCreate->assertSee('Condominio Mirage 402');

        // Show
        $resShow = $this->get(route('documents.show', $document));
        $resShow->assertStatus(200);
        $resShow->assertSee('Contrato de Arrendamiento');
        $resShow->assertSee('Condominio Mirage 402');
    }

    public function test_landlord_can_view_maintenance_crud_views(): void
    {
        $this->actingAs($this->landlord);

        $req = MaintenanceRequest::factory()->create([
            'property_id' => $this->property->id,
            'tenant_id' => $this->tenant->id,
            'lease_id' => $this->lease->id,
            'title' => 'Fuga en cañería principal',
            'status' => 'open',
            'priority' => 'high',
        ]);

        // Index
        $resIndex = $this->get(route('maintenance.index'));
        $resIndex->assertStatus(200);
        $resIndex->assertSee('Fuga en cañería principal');
        $resIndex->assertSee('maint_stat_total');

        // Show
        $resShow = $this->get(route('maintenance.show', $req));
        $resShow->assertStatus(200);
        $resShow->assertSee('Fuga en cañería principal');
        $resShow->assertSee('Condominio Mirage 402');
    }
}
