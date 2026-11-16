<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginEmailTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_sign_in_with_the_email_in_different_case(): void
    {
        User::factory()->create(['email' => 'propietario@example.com']);

        $this->post('/login', ['email' => 'Propietario@Example.com', 'password' => 'password'])->assertRedirect(route('dashboard', absolute: false));

        $this->assertAuthenticated();
    }

    public function test_email_with_surrounding_spaces_is_accepted(): void
    {
        User::factory()->create(['email' => 'propietario@example.com']);

        $this->post('/login', ['email' => '  propietario@example.com ', 'password' => 'password'])->assertRedirect(route('dashboard', absolute: false));

        $this->assertAuthenticated();
    }

    public function test_account_stored_with_capital_letters_still_signs_in(): void
    {
        User::factory()->create(['email' => 'Admin@Example.com']);

        $this->post('/login', ['email' => 'admin@example.com', 'password' => 'password'])->assertRedirect(route('dashboard', absolute: false));
        $this->assertAuthenticated();

        $this->post('/logout');

        $this->post('/login', ['email' => 'ADMIN@EXAMPLE.COM', 'password' => 'password'])->assertRedirect(route('dashboard', absolute: false));
        $this->assertAuthenticated();
    }

    public function test_wrong_password_is_still_rejected(): void
    {
        User::factory()->create(['email' => 'propietario@example.com']);

        $this->post('/login', ['email' => 'Propietario@Example.com', 'password' => 'incorrecta'])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_registration_stores_the_email_in_lowercase(): void
    {
        $this->post('/register', [
            'name' => 'Nuevo',
            'email' => '  Nuevo.Propietario@Example.com ',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertRedirect();

        $this->assertDatabaseHas('users', ['email' => 'nuevo.propietario@example.com']);

        $this->post('/logout');
        $this->post('/login', ['email' => 'Nuevo.Propietario@Example.com', 'password' => 'password'])->assertRedirect(route('dashboard', absolute: false));
        $this->assertAuthenticated();
    }
}
