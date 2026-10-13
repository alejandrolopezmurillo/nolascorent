<?php

namespace Tests\Feature;

use App\Models\Lease;
use App\Models\MaintenanceRequest;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardViewTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_view_corporate_dashboard(): void
    {
        $user = User::factory()->create();
        $property = Property::factory()->create([
            'user_id' => $user->id,
            'name' => 'Residencias Platinum 500',
            'status' => 'occupied',
        ]);
        $tenant = Tenant::factory()->create(['first_name' => 'Valeria', 'last_name' => 'Santos']);
        $lease = Lease::factory()->create([
            'property_id' => $property->id,
            'tenant_id' => $tenant->id,
            'status' => 'active',
            'monthly_rent' => 3200.00,
        ]);
        Payment::factory()->create([
            'lease_id' => $lease->id,
            'amount' => 3200.00,
            'status' => 'paid',
        ]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertViewIs('dashboard');
        $response->assertSee('Resumen de tu portafolio inmobiliario');
        $response->assertSee('Residencias Platinum 500');
        $response->assertSee('Valeria Santos');
        $response->assertSee('3,200.00');
        $response->assertSee('lang-toggle-btn');
        $response->assertSee('dashboardApp()');
    }

    public function test_dashboard_has_responsive_sidebar_header_and_main_content(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertStatus(200);
        // Sidebar assertions
        $response->assertSee('aside class="hidden lg:fixed', false);
        $response->assertSee('sidebarOpen', false);
        // Header assertions
        $response->assertSee('header class="sticky top-0', false);
        $response->assertSee('fa-bars', false);
        // Main content assertion
        $response->assertSee('lg:pl-64 flex flex-col min-h-screen', false);
    }

    public function test_dashboard_displays_enhanced_metrics_and_maintenance_overview(): void
    {
        $user = User::factory()->create();
        $property = Property::factory()->create(['user_id' => $user->id, 'name' => 'Torre Diamante 101']);
        $tenant = Tenant::factory()->create(['first_name' => 'Carlos', 'last_name' => 'Herrera']);
        $lease = Lease::factory()->create([
            'property_id' => $property->id,
            'tenant_id' => $tenant->id,
            'status' => 'active',
            'monthly_rent' => 2500.00,
        ]);
        MaintenanceRequest::factory()->create([
            'property_id' => $property->id,
            'tenant_id' => $tenant->id,
            'lease_id' => $lease->id,
            'title' => 'Fuga de agua en lavamanos',
            'status' => 'open',
            'priority' => 'high',
        ]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Fuga de agua en lavamanos');
        $response->assertSee(route('reports.index'));
        $response->assertSee(route('maintenance.index'));
        $response->assertSee('data-bs-target="#sendEmailModal"', false);
        $response->assertSee('dash-apply');
    }

    public function test_dashboard_quick_action_buttons_redirect_to_indices(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertSee(route('properties.index'));
        $response->assertSee(route('tenants.index'));
        $response->assertSee(route('leases.index'));
        $response->assertSee(route('payments.index'));
        $response->assertSee(route('reports.index'));
        $response->assertSee(route('documents.index'));
        $response->assertSee(route('maintenance.index'));
    }

    public function test_unauthenticated_user_is_redirected_to_login(): void
    {
        $response = $this->get('/dashboard');

        $response->assertRedirect('/login');
    }
}
