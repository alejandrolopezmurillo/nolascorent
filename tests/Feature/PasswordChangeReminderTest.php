<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PasswordChangeReminderTest extends TestCase
{
    use RefreshDatabase;

    private function existingUser(): User
    {
        $user = User::factory()->create(['password' => Hash::make('old-password-123')]);
        $user->forceFill(['password_changed_at' => null])->saveQuietly();

        return $user->fresh();
    }

    public function test_existing_users_are_asked_to_change_their_password(): void
    {
        $this->actingAs($this->existingUser())->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Por su seguridad, cambie su contraseña.')
            ->assertSee(route('profile.edit').'#password', false);
    }

    public function test_the_notice_goes_away_after_changing_the_password(): void
    {
        $user = $this->existingUser();

        $this->actingAs($user)->from(route('profile.edit'))->put(route('password.update'), [
            'current_password' => 'old-password-123',
            'password' => 'New-Password-2026!',
            'password_confirmation' => 'New-Password-2026!',
        ])->assertSessionHasNoErrors();

        $this->assertNotNull($user->fresh()->password_changed_at);

        $this->actingAs($user->fresh())->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee('Por su seguridad, cambie su contraseña.');
    }

    public function test_the_notice_returns_when_the_password_is_older_than_the_allowed_age(): void
    {
        config(['auth.password_max_age_days' => 90]);
        $user = User::factory()->create();
        $user->forceFill(['password_changed_at' => now()->subDays(89)])->saveQuietly();

        $this->assertFalse($user->fresh()->shouldChangePassword());

        $this->travel(2)->days();

        $this->actingAs($user->fresh())->get(route('dashboard'))
            ->assertSee('Por su seguridad, cambie su contraseña.')
            ->assertSee('más de 90 días');
    }

    public function test_new_accounts_are_not_asked_right_away(): void
    {
        $this->post(route('register'), [
            'name' => 'Nueva Propietaria',
            'email' => 'nueva@example.com',
            'password' => 'New-Password-2026!',
            'password_confirmation' => 'New-Password-2026!',
        ]);

        $user = User::where('email', 'nueva@example.com')->firstOrFail();

        $this->assertFalse($user->shouldChangePassword());
    }

    public function test_owner_is_asked_again_after_the_admin_sets_their_password(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $owner = User::factory()->create();

        $this->actingAs($admin)->put(route('admin.owners.update', $owner), [
            'email' => $owner->email,
            'password' => 'Temporal-2026!',
            'password_confirmation' => 'Temporal-2026!',
        ])->assertSessionHasNoErrors();

        $this->assertTrue($owner->fresh()->shouldChangePassword());
    }
}
