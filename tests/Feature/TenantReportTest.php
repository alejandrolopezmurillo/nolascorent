<?php

namespace Tests\Feature;

use App\Models\Lease;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Tenant;
use App\Models\User;
use App\Services\ReportService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TenantReportTest extends TestCase
{
    use RefreshDatabase;

    private User $landlord;

    private Tenant $ana;

    private Tenant $luis;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
        $this->travelTo('2026-11-16 10:00:00');

        $this->landlord = User::factory()->create();
        $property = Property::factory()->create(['user_id' => $this->landlord->id, 'name' => 'Edificio 101']);

        $this->ana = Tenant::factory()->create(['user_id' => $this->landlord->id, 'first_name' => 'Ana', 'last_name' => 'Perez']);
        $this->luis = Tenant::factory()->create(['user_id' => $this->landlord->id, 'first_name' => 'Luis', 'last_name' => 'Gomez']);

        foreach ([[$this->ana, 1000, 'Apto 1'], [$this->luis, 700, 'Apto 2']] as [$tenant, $rent, $unit]) {
            $lease = Lease::factory()->create([
                'property_id' => $property->id,
                'tenant_id' => $tenant->id,
                'unit_number' => $unit,
                'monthly_rent' => $rent,
                'start_date' => '2026-01-01',
                'end_date' => '2026-12-31',
            ]);
            Payment::factory()->create(['lease_id' => $lease->id, 'amount' => $rent, 'due_date' => '2026-11-05', 'status' => 'paid', 'late_fee_applied' => 0]);
        }
    }

    public function test_report_data_can_be_limited_to_one_tenant(): void
    {
        $data = app(ReportService::class)->gatherData($this->landlord, 'monthly', '11', 2026, null, null, 'es', $this->ana);

        $this->assertSame($this->ana->id, $data['tenant']->id);
        $this->assertStringContainsString('Ana Perez', $data['title']);
        $this->assertSame(1, $data['leases']['activeCount']);
        $this->assertEquals(1000, $data['finances']['totalCollected']);
        $this->assertSame([$this->ana->id], $data['payments']->pluck('lease.tenant_id')->unique()->values()->all());
    }

    public function test_general_report_still_covers_every_tenant(): void
    {
        $data = app(ReportService::class)->gatherData($this->landlord, 'monthly', '11', 2026);

        $this->assertNull($data['tenant']);
        $this->assertSame(2, $data['leases']['activeCount']);
        $this->assertEquals(1700, $data['finances']['totalCollected']);
    }

    public function test_landlord_can_download_a_tenant_report(): void
    {
        $response = $this->actingAs($this->landlord)->post(route('reports.generate'), [
            'period_type' => 'monthly',
            'month' => 11,
            'year' => 2026,
            'format' => 'excel',
            'language' => 'es',
            'tenant_id' => $this->ana->id,
        ]);

        $response->assertOk();
        $this->assertStringContainsString('reporte_inquilino_'.$this->ana->id.'_', $response->headers->get('Content-Disposition'));
        $this->assertStringContainsString('Inquilino: Ana Perez', $response->getContent());
        $this->assertStringNotContainsString('Luis Gomez', $response->getContent());
        $this->assertDatabaseHas('reports', ['user_id' => $this->landlord->id, 'title' => 'Estado de Cuenta del Inquilino — Ana Perez — Noviembre 2026']);
    }

    public function test_tenant_pdf_report_is_generated(): void
    {
        $this->actingAs($this->landlord)->post(route('reports.generate'), [
            'period_type' => 'yearly',
            'year' => 2026,
            'format' => 'pdf',
            'language' => 'en',
            'tenant_id' => $this->luis->id,
        ])->assertOk()->assertHeader('Content-Type', 'application/pdf');
    }

    public function test_another_landlords_tenant_cannot_be_reported(): void
    {
        $stranger = Tenant::factory()->create(['user_id' => User::factory()->create()->id]);

        $this->actingAs($this->landlord)->post(route('reports.generate'), [
            'period_type' => 'monthly',
            'month' => 11,
            'year' => 2026,
            'format' => 'excel',
            'tenant_id' => $stranger->id,
        ])->assertSessionHasErrors('tenant_id');
    }

    public function test_report_page_lists_tenants_and_preselects_the_one_from_the_tenant_page(): void
    {
        $this->actingAs($this->landlord)->get(route('tenants.show', $this->ana))
            ->assertSee(route('reports.index', ['tenant_id' => $this->ana->id]), false);

        $this->actingAs($this->landlord)->get(route('reports.index', ['tenant_id' => $this->ana->id]))
            ->assertOk()
            ->assertSee('Todos los inquilinos (reporte general)')
            ->assertSee('<option value="'.$this->ana->id.'" selected>Ana Perez</option>', false)
            ->assertSee('Luis Gomez');
    }

    public function test_general_report_lists_every_tenant_with_their_totals(): void
    {
        $data = app(ReportService::class)->gatherData($this->landlord, 'monthly', '11', 2026);

        $this->assertSame(['Ana Perez', 'Luis Gomez'], $data['byTenant']->pluck('tenant')->all());
        $this->assertEquals(1000, $data['byTenant'][0]['paid']);
        $this->assertEquals(0, $data['byTenant'][0]['owed']);

        $this->assertStringContainsString('Resumen por Inquilino', view('reports.pdf', $data)->render());
        $this->assertStringContainsString('Por Inquilino', app(ReportService::class)->generateExcel($data));
    }

    public function test_reports_page_lists_each_tenant_with_download_buttons(): void
    {
        $this->actingAs($this->landlord)->get(route('reports.index'))
            ->assertOk()
            ->assertSee('Reportes por inquilino')
            ->assertSee('Ana Perez')
            ->assertSee('Luis Gomez')
            ->assertSee('name="tenant_id" value="'.$this->ana->id.'"', false);
    }
}
