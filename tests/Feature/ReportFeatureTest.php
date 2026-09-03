<?php

namespace Tests\Feature;

use App\Models\Lease;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Report;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ReportFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected User $landlord;

    protected Property $property;

    protected Tenant $tenant;

    protected Lease $lease;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');

        $this->landlord = User::factory()->create();
        $this->property = Property::factory()->create([
            'user_id' => $this->landlord->id,
            'name' => 'Condominio Executive 501',
            'city' => 'Metropolis',
        ]);
        $this->tenant = Tenant::factory()->create([
            'first_name' => 'Roberto',
            'last_name' => 'Gomez',
        ]);
        $this->lease = Lease::factory()->create([
            'property_id' => $this->property->id,
            'tenant_id' => $this->tenant->id,
            'monthly_rent' => 2500.00,
            'status' => 'active',
            'start_date' => now()->startOfYear(),
            'end_date' => now()->endOfYear(),
        ]);

        Payment::factory()->create([
            'lease_id' => $this->lease->id,
            'amount' => 2500.00,
            'due_date' => now()->startOfMonth()->addDays(5),
            'payment_date' => now()->startOfMonth()->addDays(6),
            'status' => 'paid',
            'late_fee_applied' => 0.00,
        ]);
    }

    public function test_landlord_can_access_reports_dashboard(): void
    {
        $this->actingAs($this->landlord);

        $response = $this->get(route('reports.index'));

        $response->assertStatus(200);
        $response->assertSee('reports_title');
        $response->assertSee('reports_config_title');
        $response->assertSee('reports_btn_pdf');
        $response->assertSee('reports_btn_excel');
    }

    public function test_landlord_can_generate_monthly_pdf_report_in_spanish(): void
    {
        $this->actingAs($this->landlord);

        $response = $this->post(route('reports.generate'), [
            'period_type' => 'monthly',
            'month' => (int) now()->format('m'),
            'year' => (int) now()->format('Y'),
            'format' => 'pdf',
            'language' => 'es',
        ]);

        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/pdf');

        $this->assertDatabaseHas('reports', [
            'user_id' => $this->landlord->id,
            'period_type' => 'monthly',
            'format' => 'pdf',
            'language' => 'es',
        ]);
    }

    public function test_landlord_can_generate_monthly_pdf_report_in_english(): void
    {
        $this->actingAs($this->landlord);

        $response = $this->post(route('reports.generate'), [
            'period_type' => 'monthly',
            'month' => (int) now()->format('m'),
            'year' => (int) now()->format('Y'),
            'format' => 'pdf',
            'language' => 'en',
        ]);

        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/pdf');

        $this->assertDatabaseHas('reports', [
            'user_id' => $this->landlord->id,
            'period_type' => 'monthly',
            'format' => 'pdf',
            'language' => 'en',
        ]);
    }

    public function test_landlord_can_generate_yearly_excel_report(): void
    {
        $this->actingAs($this->landlord);

        $response = $this->post(route('reports.generate'), [
            'period_type' => 'yearly',
            'year' => (int) now()->format('Y'),
            'format' => 'excel',
            'language' => 'es',
        ]);

        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/vnd.ms-excel; charset=utf-8');
        $content = $response->getContent();
        $this->assertStringContainsString('<?xml version="1.0" encoding="UTF-8"?>', $content);
        $this->assertStringContainsString('urn:schemas-microsoft-com:office:spreadsheet', $content);
        $this->assertStringContainsString('Condominio Executive 501', $content);

        $this->assertDatabaseHas('reports', [
            'user_id' => $this->landlord->id,
            'period_type' => 'yearly',
            'format' => 'excel',
        ]);
    }

    public function test_landlord_can_generate_custom_date_range_report(): void
    {
        $this->actingAs($this->landlord);

        $response = $this->post(route('reports.generate'), [
            'period_type' => 'custom',
            'start_date' => now()->subDays(10)->format('Y-m-d'),
            'end_date' => now()->addDays(10)->format('Y-m-d'),
            'format' => 'pdf',
            'language' => 'es',
        ]);

        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/pdf');

        $this->assertDatabaseHas('reports', [
            'user_id' => $this->landlord->id,
            'period_type' => 'custom',
            'format' => 'pdf',
        ]);
    }

    public function test_landlord_can_download_and_delete_archived_report(): void
    {
        $this->actingAs($this->landlord);

        // Generate a report first
        $this->post(route('reports.generate'), [
            'period_type' => 'monthly',
            'month' => (int) now()->format('m'),
            'year' => (int) now()->format('Y'),
            'format' => 'pdf',
            'language' => 'es',
        ]);

        $report = Report::where('user_id', $this->landlord->id)->firstOrFail();

        // Download
        $downloadRes = $this->get(route('reports.download', $report));
        $downloadRes->assertStatus(200);

        // Delete
        $deleteRes = $this->delete(route('reports.destroy', $report));
        $deleteRes->assertRedirect(route('reports.index'));
        $this->assertDatabaseMissing('reports', ['id' => $report->id]);
    }

    public function test_landlord_cannot_access_other_landlords_report(): void
    {
        $otherLandlord = User::factory()->create();
        $this->actingAs($otherLandlord);

        $this->post(route('reports.generate'), [
            'period_type' => 'monthly',
            'month' => (int) now()->format('m'),
            'year' => (int) now()->format('Y'),
            'format' => 'pdf',
            'language' => 'es',
        ]);

        $report = Report::where('user_id', $otherLandlord->id)->firstOrFail();

        // Switch to original landlord
        $this->actingAs($this->landlord);

        $downloadRes = $this->get(route('reports.download', $report));
        $downloadRes->assertStatus(403);

        $deleteRes = $this->delete(route('reports.destroy', $report));
        $deleteRes->assertStatus(403);
    }
}
