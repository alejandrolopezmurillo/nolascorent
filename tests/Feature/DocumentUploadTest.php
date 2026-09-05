<?php

namespace Tests\Feature;

use App\Models\Document;
use App\Models\Lease;
use App\Models\Property;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DocumentUploadTest extends TestCase
{
    use RefreshDatabase;

    protected User $landlord;

    protected Property $property;

    protected Tenant $tenant;

    protected Lease $lease;

    protected function setUp(): void
    {
        parent::setUp();

        $this->landlord = User::factory()->create();
        $this->property = Property::factory()->create([
            'user_id' => $this->landlord->id,
            'name' => 'Torre San Jerónimo 301',
        ]);
        $this->tenant = Tenant::factory()->create([
            'first_name' => 'Mauricio',
            'last_name' => 'Gómez',
        ]);
        $this->lease = Lease::factory()->create([
            'property_id' => $this->property->id,
            'tenant_id' => $this->tenant->id,
            'status' => 'active',
        ]);
    }

    public function test_documents_index_renders_upload_contract_button_and_modal_with_leases(): void
    {
        $this->actingAs($this->landlord);

        $response = $this->get(route('documents.index'));

        $response->assertStatus(200);
        $response->assertSee('Subir o Tomar Foto al Contrato');
        $response->assertSee('id="uploadContractModal"', false);
        $response->assertSee('Torre San Jerónimo 301');
        $response->assertSee('Contrato #'.$this->lease->id);
    }

    public function test_landlord_can_upload_contract_pdf_file_related_to_lease(): void
    {
        Storage::fake('local');
        $this->actingAs($this->landlord);

        $file = UploadedFile::fake()->create('contrato_firmado_san_jeronimo.pdf', 1024, 'application/pdf');

        $response = $this->post(route('documents.upload'), [
            'lease_id' => $this->lease->id,
            'type' => 'lease',
            'file' => $file,
            'notes' => 'Contrato firmado con firmas autenticadas',
        ]);

        $response->assertRedirect(route('documents.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('documents', [
            'lease_id' => $this->lease->id,
            'type' => 'lease',
        ]);

        $document = Document::where('lease_id', $this->lease->id)->first();
        $this->assertNotNull($document);
        $this->assertEquals('file_upload', $document->data['source']);
        $this->assertEquals('contrato_firmado_san_jeronimo.pdf', $document->data['original_name']);
        $this->assertEquals('Contrato firmado con firmas autenticadas', $document->data['notes']);

        Storage::disk('local')->assertExists($document->file_path);
    }

    public function test_landlord_can_save_contract_camera_photo_related_to_lease(): void
    {
        Storage::fake('local');
        $this->actingAs($this->landlord);

        // 1x1 transparent png base64
        $base64Image = 'data:image/jpeg;base64,'.base64_encode(imagecreatetruecolor(10, 10) ? "\xFF\xD8\xFF\xE0\x00\x10JFIF" : 'test');

        $response = $this->post(route('documents.upload'), [
            'lease_id' => $this->lease->id,
            'type' => 'lease',
            'camera_photo' => $base64Image,
            'notes' => 'Fotografía tomada del contrato original en papel',
        ]);

        $response->assertRedirect(route('documents.index'));
        $response->assertSessionHas('success');

        $document = Document::where('lease_id', $this->lease->id)->first();
        $this->assertNotNull($document);
        $this->assertEquals('camera_photo', $document->data['source']);
        $this->assertEquals('Fotografía tomada del contrato original en papel', $document->data['notes']);

        Storage::disk('local')->assertExists($document->file_path);
    }

    public function test_landlord_cannot_upload_contract_to_another_users_lease(): void
    {
        $otherUser = User::factory()->create();
        $otherProperty = Property::factory()->create(['user_id' => $otherUser->id]);
        $otherLease = Lease::factory()->create(['property_id' => $otherProperty->id]);

        $this->actingAs($this->landlord);

        $file = UploadedFile::fake()->create('hacked_lease.pdf', 500, 'application/pdf');

        $response = $this->post(route('documents.upload'), [
            'lease_id' => $otherLease->id,
            'type' => 'lease',
            'file' => $file,
        ]);

        $response->assertStatus(403);
    }

    public function test_landlord_can_preview_and_download_stored_document(): void
    {
        Storage::fake('local');
        $this->actingAs($this->landlord);

        $file = UploadedFile::fake()->create('sample_contract.pdf', 500, 'application/pdf');

        $this->post(route('documents.upload'), [
            'lease_id' => $this->lease->id,
            'type' => 'lease',
            'file' => $file,
        ]);

        $document = Document::where('lease_id', $this->lease->id)->first();

        // Preview
        $resPreview = $this->get(route('documents.preview', $document));
        $resPreview->assertStatus(200);

        // Download
        $resDownload = $this->get(route('documents.download', $document));
        $resDownload->assertStatus(200);

        // Show page
        $resShow = $this->get(route('documents.show', $document));
        $resShow->assertStatus(200);
        $resShow->assertSee('sample_contract.pdf');
    }
}
