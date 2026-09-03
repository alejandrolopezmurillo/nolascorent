<?php

namespace Tests\Feature;

use App\Models\Tenant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TenantIdAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_tenant_can_access_portal_using_id_directly(): void
    {
        $tenant = Tenant::factory()->create();

        $response = $this->get('/tenant/'.$tenant->id);

        $response->assertOk();
        $response->assertSee($tenant->full_name);
    }

    public function test_tenant_can_access_maintenance_routes_using_id_directly(): void
    {
        $tenant = Tenant::factory()->create();

        $response = $this->get('/tenant/'.$tenant->id.'/maintenance');
        $response->assertOk();

        $responseCreate = $this->get('/tenant/'.$tenant->id.'/maintenance/create');
        $responseCreate->assertOk();
    }

    public function test_landing_page_does_not_contain_demo_token_buttons(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertDontSee('Usar Token Demo');
        $response->assertDontSee('Demostración:');
    }
}
