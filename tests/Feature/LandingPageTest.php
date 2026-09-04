<?php

namespace Tests\Feature;

use App\Models\Lease;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_renders_successfully_with_required_view_data(): void
    {
        $user = User::factory()->create();
        $property = Property::factory()->create([
            'user_id' => $user->id,
            'name' => 'Torre Ejecutiva Residencial',
            'city' => 'Bogota',
            'status' => 'available',
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertViewIs('welcome');
        $response->assertViewHasAll([
            'properties',
            'stats',
            'cities',
            'propertyTypes',
            'featuredLease',
        ]);
        $response->assertSee('Torre Ejecutiva Residencial');
        $response->assertSee('Bogota');
    }

    public function test_landing_page_displays_real_database_metrics_and_featured_lease(): void
    {
        $user = User::factory()->create();
        $property = Property::factory()->occupied()->create([
            'user_id' => $user->id,
            'name' => 'Condominio Bella Vista',
            'monthly_rent' => 2500.00,
            'city' => 'Medellin',
        ]);
        $tenant = Tenant::factory()->create([
            'first_name' => 'Carlos',
            'last_name' => 'Gomez',
        ]);
        $lease = Lease::factory()->create([
            'property_id' => $property->id,
            'tenant_id' => $tenant->id,
            'status' => 'active',
            'monthly_rent' => 2500.00,
            'late_fee_type' => 'percentage',
            'late_fee_amount' => 5.00,
            'grace_period_days' => 4,
        ]);
        Payment::factory()->create([
            'lease_id' => $lease->id,
            'amount' => 2500.00,
            'status' => 'paid',
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Condominio Bella Vista');
        $response->assertSee('Carlos');
        $response->assertSee('Medellin');
        $response->assertSee('$2,500.00');
    }

    public function test_landing_page_does_not_display_removed_demo_or_tech_blocks(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertDontSee('Legal & Tech');
        $response->assertDontSee('Estado Operativo');
        $response->assertDontSee('Sistemas Operativos');
        $response->assertDontSee('Agendar Demostración');
        $response->assertDontSee('Resumen del Portafolio');
        $response->assertDontSee('Simular Pago en Línea');
        $response->assertDontSee('DomPDF v3');
        $response->assertDontSee('Propiedades Gestionadas');
        $response->assertDontSee('USD Cobrados');
        $response->assertDontSee('con Enlace Único de 64 Caracteres');
        $response->assertDontSee('Enlace Único de 64 Caracteres');
        $response->assertDontSee('TESTIMONIOS');
        $response->assertDontSee('La confianza de administradores inmobiliarios');
        $response->assertDontSee('María Álvarez');
        $response->assertDontSee('James Campbell');
        $response->assertDontSee('Lucía Restrepo');
        $response->assertDontSee('SISTEMA EN VIVO · BASE DE DATOS REAL');
    }

    public function test_landing_page_does_not_display_removed_footer_text(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertDontSee('Powered by');
        $response->assertDontSee('Hamster Software');
        $response->assertDontSee('Infraestructura de arrendamiento');
        $response->assertDontSee('Portal & Servicios');
        $response->assertSee('██╗  ██╗ █████╗', false);
    }

    public function test_landing_page_renders_tenant_token_button_and_modal(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Ingresar al Portal con tu ID');
        $response->assertSee('data-bs-target="#tenantAccessModal"', false);
        $response->assertSee('id="tenantAccessModal"', false);
        $response->assertSee('nav_tenant_token_btn:', false);
    }

    public function test_landing_page_renders_apartment_interior_background(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('/images/apartment_interior_bg.jpg');
        $this->assertFileExists(public_path('images/apartment_interior_bg.jpg'));
    }
}
