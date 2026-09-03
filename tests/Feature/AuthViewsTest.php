<?php

namespace Tests\Feature;

use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthViewsTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_renders_with_corporate_bilingual_layout(): void
    {
        Property::factory()->create(['name' => 'Edificio Central 101']);

        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSee('Nolasco');
        $response->assertSee('rent');
        $response->assertSee('lang-toggle-btn');
        $response->assertSee('authApp()');
        $response->assertSee('Iniciar Sesión');
        $response->assertSee('admin@nolascorent.com');
        $response->assertSee('██╗  ██╗ █████╗', false);
    }

    public function test_register_screen_renders_with_corporate_bilingual_layout(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
        $response->assertSee('Crear Cuenta de Propietario');
        $response->assertSee('lang-toggle-btn');
        $response->assertSee('password_confirmation');
    }

    public function test_forgot_password_screen_renders_with_corporate_bilingual_layout(): void
    {
        $response = $this->get('/forgot-password');

        $response->assertStatus(200);
        $response->assertSee('Recuperar Contraseña');
        $response->assertSee('lang-toggle-btn');
        $response->assertSee('propietario@empresa.com');
    }

    public function test_confirm_password_screen_renders_for_authenticated_users(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/confirm-password');

        $response->assertStatus(200);
        $response->assertSee('Confirmar Contraseña');
        $response->assertSee('lang-toggle-btn');
    }
}
