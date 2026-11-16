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
        $response->assertViewHas('featuredLease', fn ($featured) => $featured?->id === $lease->id);
        $response->assertViewHas('stats', fn (array $stats) => $stats['total_properties'] === 1 && $stats['occupied_properties'] === 1 && $stats['active_leases'] === 1);
    }

    public function test_landing_page_does_not_list_occupied_or_rented_properties(): void
    {
        $user = User::factory()->create();
        $available = Property::factory()->create(['user_id' => $user->id, 'name' => 'Casa Libre Norte', 'status' => 'available']);
        $occupied = Property::factory()->occupied()->create(['user_id' => $user->id, 'name' => 'Condominio Bella Vista', 'city' => 'Medellin']);
        $rentedButMarkedAvailable = Property::factory()->create(['user_id' => $user->id, 'name' => 'Apartamento Rentado Centro', 'status' => 'available']);
        $inMaintenance = Property::factory()->create(['user_id' => $user->id, 'name' => 'Local En Reparacion', 'status' => 'maintenance']);

        $tenant = Tenant::factory()->create(['first_name' => 'Carlos', 'last_name' => 'Gomez']);
        Lease::factory()->create(['property_id' => $occupied->id, 'tenant_id' => $tenant->id, 'status' => 'active']);
        Lease::factory()->create(['property_id' => $rentedButMarkedAvailable->id, 'tenant_id' => Tenant::factory()->create()->id, 'status' => 'active']);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Casa Libre Norte');
        $response->assertDontSee('Condominio Bella Vista');
        $response->assertDontSee('Apartamento Rentado Centro');
        $response->assertDontSee('Local En Reparacion');
        $response->assertDontSee('Carlos');
        $response->assertDontSee('Medellin');
        $response->assertViewHas('properties', fn ($properties) => $properties->pluck('id')->all() === [$available->id]);
    }

    public function test_landing_page_with_only_occupied_properties_shows_an_empty_catalog(): void
    {
        $user = User::factory()->create();
        Property::factory()->occupied()->create(['user_id' => $user->id, 'name' => 'Torre Ocupada']);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertDontSee('Torre Ocupada');
        $response->assertViewHas('properties', fn ($properties) => $properties->isEmpty());
        $response->assertSee('no_properties_found', false);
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
        $response->assertDontSee('Enterprise Suite');
        $response->assertDontSee('REC-000492');
    }

    public function test_landing_page_footer_displays_powered_by_hamster_software_and_ascii_comment(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Powered by');
        $response->assertSee('Hamster Software');
        $response->assertSee('https://www.hamstersoftware.com/');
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

    public function test_landing_page_has_conditional_contact_form_sections_for_available_and_occupied_properties(): void
    {
        $user = User::factory()->create();

        // 1. Available property
        $availableProp = Property::factory()->create([
            'user_id' => $user->id,
            'name' => 'Casa Disponible Norte',
            'status' => 'available',
        ]);

        // 2. Occupied / Rented property
        $occupiedProp = Property::factory()->create([
            'user_id' => $user->id,
            'name' => 'Apartamento Rentado Centro',
            'status' => 'occupied',
        ]);
        $tenant = Tenant::factory()->create();
        Lease::factory()->create([
            'property_id' => $occupiedProp->id,
            'tenant_id' => $tenant->id,
            'status' => 'active',
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);

        // Verification of property modal dynamic sections
        $response->assertSee('id="modal-prop-contact-section"', false);
        $response->assertSee('id="modal-prop-occupied-section"', false);
        $response->assertSee('id="property-inquiry-form"', false);
        $response->assertSee('id="modal-prop-inquire-btn"', false);

        // Verification of contact modal property selector and occupied notice
        $response->assertSee('id="contact-prop-selector"', false);
        $response->assertSee('id="contact-occupied-notice"', false);
        $response->assertSee('id="contact-form-fields"', false);

        // Only the available property is offered; the occupied one is not listed
        $response->assertSee('Casa Disponible Norte');
        $response->assertDontSee('Apartamento Rentado Centro');
        $response->assertSee('Contacto Habilitado');
    }

    public function test_landing_page_has_the_whatsapp_assistant_pointing_to_the_bot_number(): void
    {
        config(['services.kapso.assistant_number' => '+1 (203) 660-2538']);

        $this->get('/')
            ->assertOk()
            ->assertSee('¡Hola! Soy tu asistente')
            ->assertSee('Código de acceso al portal')
            ->assertSee("whatsAppAssistant('12036602538')", false);
    }
}
