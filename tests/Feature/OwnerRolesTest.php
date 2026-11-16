<?php

namespace Tests\Feature;

use App\Models\Lease;
use App\Models\Property;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OwnerRolesTest extends TestCase
{
    use RefreshDatabase;

    protected User $ana;

    protected User $luis;

    protected Property $anaProperty;

    protected Property $luisProperty;

    protected Tenant $anaTenant;

    protected Tenant $luisTenant;

    protected function setUp(): void
    {
        parent::setUp();

        $this->ana = User::factory()->create(['name' => 'Ana Propietaria']);
        $this->luis = User::factory()->create(['name' => 'Luis Propietario']);

        $this->anaProperty = Property::factory()->create(['user_id' => $this->ana->id, 'name' => 'Casa de Ana']);
        $this->luisProperty = Property::factory()->create(['user_id' => $this->luis->id, 'name' => 'Casa de Luis']);

        $this->anaTenant = Tenant::factory()->create(['user_id' => $this->ana->id, 'first_name' => 'Inquilina', 'last_name' => 'DeAna']);
        $this->luisTenant = Tenant::factory()->create(['user_id' => $this->luis->id, 'first_name' => 'Inquilino', 'last_name' => 'DeLuis']);
    }

    public function test_owner_only_sees_their_own_properties_and_tenants_in_lists(): void
    {
        $this->actingAs($this->ana);

        $this->get(route('properties.index'))->assertOk()->assertSee('Casa de Ana')->assertDontSee('Casa de Luis');
        $this->get(route('tenants.index'))->assertOk()->assertSee('DeAna')->assertDontSee('DeLuis');
    }

    public function test_owner_cannot_open_edit_or_delete_another_owners_tenant(): void
    {
        $this->actingAs($this->ana);

        $this->get(route('tenants.show', $this->luisTenant))->assertForbidden();
        $this->get(route('tenants.edit', $this->luisTenant))->assertForbidden();
        $this->put(route('tenants.update', $this->luisTenant), ['first_name' => 'X', 'last_name' => 'Y', 'email' => 'x@example.com'])->assertForbidden();
        $this->delete(route('tenants.destroy', $this->luisTenant))->assertForbidden();
        $this->post(route('tenants.regenerate', $this->luisTenant))->assertForbidden();

        $this->assertModelExists($this->luisTenant);
    }

    public function test_owner_cannot_open_or_delete_another_owners_property(): void
    {
        $this->actingAs($this->ana);

        $this->get(route('properties.show', $this->luisProperty))->assertForbidden();
        $this->delete(route('properties.destroy', $this->luisProperty))->assertForbidden();

        $this->assertModelExists($this->luisProperty);
    }

    public function test_new_tenant_belongs_to_the_owner_who_creates_it(): void
    {
        $this->actingAs($this->ana)
            ->post(route('tenants.store'), ['first_name' => 'Nuevo', 'last_name' => 'Inquilino', 'email' => 'nuevo@example.com'])
            ->assertRedirect();

        $this->assertSame($this->ana->id, Tenant::where('email', 'nuevo@example.com')->sole()->user_id);
    }

    public function test_two_owners_can_register_a_tenant_with_the_same_email(): void
    {
        $this->actingAs($this->ana)
            ->post(route('tenants.store'), ['first_name' => 'Mismo', 'last_name' => 'Correo', 'email' => 'compartido@example.com'])
            ->assertSessionHasNoErrors();
        $this->actingAs($this->luis)
            ->post(route('tenants.store'), ['first_name' => 'Mismo', 'last_name' => 'Correo', 'email' => 'compartido@example.com'])
            ->assertSessionHasNoErrors();

        $this->assertSame(2, Tenant::where('email', 'compartido@example.com')->count());

        $this->actingAs($this->ana)
            ->post(route('tenants.store'), ['first_name' => 'Repetido', 'last_name' => 'Correo', 'email' => 'compartido@example.com'])
            ->assertSessionHasErrors('email');
    }

    public function test_lease_cannot_use_another_owners_tenant(): void
    {
        $this->actingAs($this->ana)
            ->post(route('leases.store'), [
                'property_id' => $this->anaProperty->id,
                'tenant_id' => $this->luisTenant->id,
                'start_date' => '2026-11-01',
                'end_date' => '2027-10-31',
                'monthly_rent' => 500,
                'status' => 'active',
            ])
            ->assertSessionHasErrors('tenant_id');

        $this->assertDatabaseCount('leases', 0);
    }

    public function test_lease_forms_only_offer_the_owners_own_tenants_and_properties(): void
    {
        $this->actingAs($this->ana);

        $this->get(route('leases.create'))
            ->assertOk()
            ->assertSee('DeAna')
            ->assertDontSee('DeLuis')
            ->assertDontSee('Casa de Luis');
    }

    public function test_property_page_only_offers_the_owners_own_tenants(): void
    {
        $this->actingAs($this->ana)
            ->get(route('properties.show', $this->anaProperty))
            ->assertOk()
            ->assertDontSee('DeLuis');
    }

    public function test_dashboard_counts_only_the_owners_own_data(): void
    {
        Lease::factory()->create(['property_id' => $this->luisProperty->id, 'tenant_id' => $this->luisTenant->id]);

        $this->actingAs($this->ana)->get(route('dashboard'))->assertOk()->assertDontSee('Casa de Luis');
    }

    public function test_owner_cannot_reach_the_admin_pages(): void
    {
        $this->actingAs($this->ana)->get(route('admin.owners.index'))->assertForbidden();
        $this->actingAs($this->ana)->patch(route('admin.owners.status', $this->luis))->assertForbidden();
    }

    public function test_admin_sees_every_account_with_counts_but_not_their_data(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'name' => 'Administradora']);

        $this->actingAs($admin)
            ->get(route('admin.owners.index'))
            ->assertOk()
            ->assertSee('Ana Propietaria')
            ->assertSee('Luis Propietario')
            ->assertDontSee('Casa de Ana');
    }

    public function test_admin_can_suspend_and_reactivate_an_owner(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->patch(route('admin.owners.status', $this->luis))->assertRedirect();
        $this->assertFalse($this->luis->fresh()->is_active);

        $this->actingAs($admin)->patch(route('admin.owners.status', $this->luis))->assertRedirect();
        $this->assertTrue($this->luis->fresh()->is_active);
    }

    public function test_admin_cannot_suspend_an_admin_or_themselves(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $other = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->patch(route('admin.owners.status', $admin))->assertSessionHas('error');
        $this->actingAs($admin)->patch(route('admin.owners.status', $other))->assertSessionHas('error');

        $this->assertTrue($admin->fresh()->is_active);
        $this->assertTrue($other->fresh()->is_active);
    }

    public function test_admin_can_change_an_owners_email_and_password(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.owners.edit', $this->luis))
            ->assertOk()
            ->assertSee($this->luis->email);

        $this->actingAs($admin)
            ->put(route('admin.owners.update', $this->luis), [
                'email' => '  Nuevo.Correo@Example.com ',
                'password' => 'ClaveNueva2026',
                'password_confirmation' => 'ClaveNueva2026',
            ])
            ->assertRedirect(route('admin.owners.index'))
            ->assertSessionHas('success');

        $this->assertSame('nuevo.correo@example.com', $this->luis->fresh()->email);

        $this->post('/logout');
        $this->post('/login', ['email' => 'nuevo.correo@example.com', 'password' => 'ClaveNueva2026'])->assertRedirect(route('dashboard', absolute: false));
        $this->assertAuthenticatedAs($this->luis->fresh());
    }

    public function test_leaving_the_password_empty_keeps_the_current_one(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $hash = $this->luis->password;

        $this->actingAs($admin)
            ->put(route('admin.owners.update', $this->luis), ['email' => 'solo.correo@example.com', 'password' => '', 'password_confirmation' => ''])
            ->assertSessionHasNoErrors();

        $this->assertSame('solo.correo@example.com', $this->luis->fresh()->email);
        $this->assertSame($hash, $this->luis->fresh()->password);
    }

    public function test_email_must_be_valid_and_not_used_by_another_account(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->put(route('admin.owners.update', $this->luis), ['email' => $this->ana->email])
            ->assertSessionHasErrors('email');
        $this->actingAs($admin)
            ->put(route('admin.owners.update', $this->luis), ['email' => 'no-es-un-correo'])
            ->assertSessionHasErrors('email');

        $this->actingAs($admin)
            ->put(route('admin.owners.update', $this->luis), ['email' => $this->luis->email])
            ->assertSessionHasNoErrors();
    }

    public function test_new_password_must_be_confirmed_and_strong_enough(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->put(route('admin.owners.update', $this->luis), ['email' => $this->luis->email, 'password' => 'ClaveNueva2026', 'password_confirmation' => 'otra'])
            ->assertSessionHasErrors('password');
        $this->actingAs($admin)
            ->put(route('admin.owners.update', $this->luis), ['email' => $this->luis->email, 'password' => '123', 'password_confirmation' => '123'])
            ->assertSessionHasErrors('password');
    }

    public function test_owners_cannot_edit_accounts_and_admin_accounts_are_not_editable(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $otherAdmin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($this->ana)->get(route('admin.owners.edit', $this->luis))->assertForbidden();
        $this->actingAs($this->ana)->put(route('admin.owners.update', $this->luis), ['email' => 'x@example.com'])->assertForbidden();

        $this->actingAs($admin)->get(route('admin.owners.edit', $otherAdmin))->assertForbidden();
        $this->actingAs($admin)->put(route('admin.owners.update', $otherAdmin), ['email' => 'x@example.com'])->assertForbidden();
    }

    public function test_suspended_owner_cannot_sign_in(): void
    {
        $this->luis->forceFill(['is_active' => false])->save();

        $this->post('/login', ['email' => $this->luis->email, 'password' => 'password'])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_suspended_owner_with_an_open_session_is_signed_out(): void
    {
        $this->luis->forceFill(['is_active' => false])->save();

        $this->actingAs($this->luis->fresh())->get(route('properties.index'))->assertRedirect(route('login'));

        $this->assertGuest();
    }
}
