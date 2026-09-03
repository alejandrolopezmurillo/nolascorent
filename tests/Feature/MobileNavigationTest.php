<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MobileNavigationTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_renders_mobile_fixed_bottom_dock(): void
    {
        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('Navegación Móvil Landing');
        $response->assertSee('#hero');
        $response->assertSee('#portfolio');
        $response->assertSee('#platform');
        $response->assertSee('#portal');
        $response->assertSee(route('login'));
    }

    public function test_auth_pages_render_mobile_fixed_bottom_dock(): void
    {
        // Login
        $resLogin = $this->get(route('login'));
        $resLogin->assertStatus(200);
        $resLogin->assertSee('Navegación Móvil Autenticación');
        $resLogin->assertSee(route('home'));
        $resLogin->assertSee(route('register'));

        // Register
        $resRegister = $this->get(route('register'));
        $resRegister->assertStatus(200);
        $resRegister->assertSee('Navegación Móvil Autenticación');
        $resRegister->assertSee(route('login'));
    }

    public function test_backoffice_dashboard_and_crud_render_mobile_fixed_bottom_dock(): void
    {
        $landlord = User::factory()->create();
        $this->actingAs($landlord);

        // Dashboard
        $resDash = $this->get(route('dashboard'));
        $resDash->assertStatus(200);
        $resDash->assertSee('Navegación Móvil');
        $resDash->assertSee(route('properties.index'));
        $resDash->assertSee(route('leases.index'));
        $resDash->assertSee(route('payments.index'));

        // Properties CRUD
        $resProps = $this->get(route('properties.index'));
        $resProps->assertStatus(200);
        $resProps->assertSee('Navegación Móvil');

        // Leases CRUD
        $resLeases = $this->get(route('leases.index'));
        $resLeases->assertStatus(200);
        $resLeases->assertSee('Navegación Móvil');

        // Payments CRUD
        $resPayments = $this->get(route('payments.index'));
        $resPayments->assertStatus(200);
        $resPayments->assertSee('Navegación Móvil');

        // Reports
        $resReports = $this->get(route('reports.index'));
        $resReports->assertStatus(200);
        $resReports->assertSee('Navegación Móvil');
    }
}
