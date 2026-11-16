<?php

namespace Tests\Feature;

use App\Models\Lease;
use App\Models\Property;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TenantViewTest extends TestCase
{
    use RefreshDatabase;

    public function test_landlord_can_view_modern_tenants_index(): void
    {
        $landlord = User::factory()->create();
        $this->actingAs($landlord);

        $property = Property::factory()->create([
            'user_id' => $landlord->id,
            'name' => 'Royal Palms 204',
        ]);

        $tenant = Tenant::factory()->create([
            'user_id' => $landlord->id,
            'first_name' => 'Carlos',
            'last_name' => 'Santana',
            'email' => 'carlos@example.com',
            'phone' => '+1 504 555 9876',
        ]);

        Lease::factory()->create([
            'property_id' => $property->id,
            'tenant_id' => $tenant->id,
            'status' => 'active',
            'monthly_rent' => 1850,
        ]);

        $response = $this->get(route('tenants.index'));

        $response->assertStatus(200);
        $response->assertSee('Carlos Santana');
        $response->assertSee('carlos@example.com');
        $response->assertSee('+1 504 555 9876');
        $response->assertSee('Royal Palms 204');
        $response->assertSee($tenant->access_token);
        $response->assertSee('tenants_title');
        $response->assertSee('tenants_open_portal');
        $response->assertSee('tenants_copy_link');
    }

    public function test_tenants_index_shows_empty_state_when_no_tenants(): void
    {
        $landlord = User::factory()->create();
        $this->actingAs($landlord);

        $response = $this->get(route('tenants.index'));

        $response->assertStatus(200);
        $response->assertSee('tenants_empty_title');
        $response->assertSee('tenants_empty_btn');
    }

    public function test_corporate_tenant_portal_renders_with_full_width_layout(): void
    {
        $landlord = User::factory()->create();
        $property = Property::factory()->create(['user_id' => $landlord->id, 'name' => 'Torre Diamante 8B']);
        $tenant = Tenant::factory()->create(['first_name' => 'Elena', 'last_name' => 'Rios']);
        Lease::factory()->create([
            'property_id' => $property->id,
            'tenant_id' => $tenant->id,
            'status' => 'active',
            'monthly_rent' => 2400,
        ]);

        $response = $this->get('/tenant/'.$tenant->access_token);

        $response->assertStatus(200);
        $response->assertSee('Portal Corporativo');
        $response->assertSee('Elena Rios');
        $response->assertSee('Torre Diamante 8B');
        $response->assertSee('tp_badge_live');
        $response->assertSee('tp_my_leases');
        $response->assertSee('tp_payments_title');
        $response->assertDontSee('images.unsplash.com');
        $response->assertDontSee('Slick: payments below');
        $response->assertDontSee('Masonry: next section');
    }
}
