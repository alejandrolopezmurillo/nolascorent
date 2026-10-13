<?php

namespace Tests\Feature;

use App\Models\Document;
use App\Models\Expense;
use App\Models\Lease;
use App\Models\MaintenanceRequest;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PagesRenderTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_pages_render_without_server_errors(): void
    {
        $this->withoutVite();
        $u = User::factory()->create();
        $prop = Property::factory()->create(['user_id' => $u->id]);
        $emptyProp = Property::factory()->create(['user_id' => $u->id]);
        $lease = Lease::factory()->create(['property_id' => $prop->id]);
        $t = $lease->tenant;
        $loneTenant = Tenant::factory()->create();
        $pay = Payment::factory()->create(['lease_id' => $lease->id, 'status' => 'overdue', 'late_fee_applied' => 25]);
        Payment::factory()->create(['lease_id' => $lease->id, 'status' => 'paid', 'payment_date' => now(), 'method' => null, 'notes' => null]);
        $doc = Document::factory()->create(['lease_id' => $lease->id]);
        $mr = MaintenanceRequest::factory()->create(['property_id' => $prop->id, 'tenant_id' => $t->id, 'lease_id' => null]);
        Expense::create(['property_id' => $prop->id, 'category' => 'repairs', 'amount' => 50, 'expense_date' => now(), 'description' => 'x']);
        $errors = [];
        $urls = ['/', '/dashboard', '/properties', '/properties/create', "/properties/{$prop->id}", "/properties/{$emptyProp->id}", "/properties/{$prop->id}/edit", "/properties/{$emptyProp->id}/edit",
            '/tenants', '/tenants/create', "/tenants/{$t->id}", "/tenants/{$loneTenant->id}", "/tenants/{$t->id}/edit", '/leases', '/leases/create', "/leases/{$lease->id}", "/leases/{$lease->id}/edit",
            '/payments', '/payments/create', "/payments/{$pay->id}", "/payments/{$pay->id}/edit", '/expenses', '/documents', '/documents/create', "/documents/{$doc->id}", "/documents/{$doc->id}/edit",
            '/maintenance', "/maintenance/{$mr->id}", "/maintenance/{$mr->id}/edit", '/reports', '/profile'];
        foreach ($urls as $url) {
            $r = $this->actingAs($u)->get($url);
            if ($r->status() >= 500) {
                $errors[] = "$url ".$r->status().' '.($r->exception?->getMessage());
            }
        }
        $this->app['auth']->forgetGuards();
        $key = $t->access_token ?? $t->portal_code;
        foreach (["/tenant/$key", "/tenant/$key/maintenance", "/tenant/$key/maintenance/create", "/tenant/$key/maintenance/{$mr->id}", "/receipts/verify/{$pay->id}?sig=".$pay->verificationHash(), '/login', '/register', '/forgot-password', '/nonexistent'] as $url) {
            $r = $this->get($url);
            if ($r->status() >= 500) {
                $errors[] = "$url ".$r->status().' '.($r->exception?->getMessage());
            }
        }
        // new user, empty data
        $n = User::factory()->create();
        foreach (['/dashboard', '/properties', '/tenants', '/leases', '/payments', '/expenses', '/documents', '/maintenance', '/reports', '/payments/create', '/leases/create', '/documents/create'] as $url) {
            $r = $this->actingAs($n)->get($url);
            if ($r->status() >= 500) {
                $errors[] = "EMPTY $url ".$r->status().' '.($r->exception?->getMessage());
            }
        }
        $this->assertSame([], $errors, implode("\n", $errors));
    }
}
