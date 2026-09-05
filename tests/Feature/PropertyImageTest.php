<?php

namespace Tests\Feature;

use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PropertyImageTest extends TestCase
{
    use RefreshDatabase;

    public function test_landlord_can_create_property_with_real_image(): void
    {
        Storage::fake('public');

        $landlord = User::factory()->create();
        $this->actingAs($landlord);

        $image = UploadedFile::fake()->image('building.jpg', 1200, 800);

        $response = $this->post(route('properties.store'), [
            'name' => 'Torre Diamante Real',
            'address' => 'Av. Principal 456',
            'city' => 'Metropolis',
            'state' => 'NY',
            'zip' => '10001',
            'property_type' => 'apartment',
            'bedrooms' => 3,
            'bathrooms' => 2,
            'monthly_rent' => 2800,
            'description' => 'Unidad premium con acabados de mármol',
            'status' => 'available',
            'image' => $image,
        ]);

        $response->assertRedirect(route('properties.index'));

        $this->assertDatabaseHas('properties', [
            'name' => 'Torre Diamante Real',
            'user_id' => $landlord->id,
        ]);

        $property = Property::where('name', 'Torre Diamante Real')->first();
        $this->assertNotNull($property->image_path);
        $this->assertStringStartsWith('properties/', $property->image_path);
        $this->assertNotNull($property->image_url);

        Storage::disk('public')->assertExists($property->image_path);
    }

    public function test_landlord_can_create_property_without_image(): void
    {
        $landlord = User::factory()->create();
        $this->actingAs($landlord);

        $response = $this->post(route('properties.store'), [
            'name' => 'Casa Sin Foto',
            'address' => 'Calle Los Cedros 12',
            'city' => 'Valencia',
            'state' => 'CA',
            'zip' => '91355',
            'property_type' => 'house',
            'monthly_rent' => 1900,
            'status' => 'available',
        ]);

        $response->assertRedirect(route('properties.index'));

        $property = Property::where('name', 'Casa Sin Foto')->first();
        $this->assertNull($property->image_path);
        $this->assertNull($property->image_url);
    }

    public function test_property_image_validation_rejects_invalid_file_types(): void
    {
        Storage::fake('public');

        $landlord = User::factory()->create();
        $this->actingAs($landlord);

        $invalidFile = UploadedFile::fake()->create('contract.pdf', 100, 'application/pdf');

        $response = $this->from(route('properties.create'))->post(route('properties.store'), [
            'name' => 'Propiedad Inválida',
            'address' => 'Calle 1',
            'city' => 'Ciudad',
            'state' => 'ST',
            'zip' => '12345',
            'property_type' => 'apartment',
            'monthly_rent' => 1000,
            'status' => 'available',
            'image' => $invalidFile,
        ]);

        $response->assertRedirect(route('properties.create'));
        $response->assertSessionHasErrors('image');
    }

    public function test_landlord_can_replace_property_image(): void
    {
        Storage::fake('public');

        $landlord = User::factory()->create();
        $this->actingAs($landlord);

        $initialImage = UploadedFile::fake()->image('initial.png');
        $property = Property::factory()->create([
            'user_id' => $landlord->id,
            'image_path' => $initialImage->store('properties', 'public'),
        ]);
        $oldPath = $property->image_path;
        Storage::disk('public')->assertExists($oldPath);

        $newImage = UploadedFile::fake()->image('updated.webp');

        $response = $this->put(route('properties.update', $property), [
            'name' => $property->name,
            'address' => $property->address,
            'city' => $property->city,
            'state' => $property->state,
            'zip' => $property->zip,
            'property_type' => $property->property_type,
            'monthly_rent' => $property->monthly_rent,
            'status' => $property->status,
            'image' => $newImage,
        ]);

        $response->assertRedirect(route('properties.index'));

        $property->refresh();
        $this->assertNotEquals($oldPath, $property->image_path);
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($property->image_path);
    }

    public function test_landlord_can_remove_property_image(): void
    {
        Storage::fake('public');

        $landlord = User::factory()->create();
        $this->actingAs($landlord);

        $image = UploadedFile::fake()->image('photo.jpg');
        $property = Property::factory()->create([
            'user_id' => $landlord->id,
            'image_path' => $image->store('properties', 'public'),
        ]);
        $path = $property->image_path;
        Storage::disk('public')->assertExists($path);

        $response = $this->put(route('properties.update', $property), [
            'name' => $property->name,
            'address' => $property->address,
            'city' => $property->city,
            'state' => $property->state,
            'zip' => $property->zip,
            'property_type' => $property->property_type,
            'monthly_rent' => $property->monthly_rent,
            'status' => $property->status,
            'remove_image' => 1,
        ]);

        $response->assertRedirect(route('properties.index'));

        $property->refresh();
        $this->assertNull($property->image_path);
        Storage::disk('public')->assertMissing($path);
    }

    public function test_deleting_property_cleans_up_stored_image(): void
    {
        Storage::fake('public');

        $landlord = User::factory()->create();
        $this->actingAs($landlord);

        $image = UploadedFile::fake()->image('todelete.jpg');
        $property = Property::factory()->create([
            'user_id' => $landlord->id,
            'image_path' => $image->store('properties', 'public'),
        ]);
        $path = $property->image_path;
        Storage::disk('public')->assertExists($path);

        $response = $this->delete(route('properties.destroy', $property));
        $response->assertRedirect(route('properties.index'));

        $this->assertDatabaseMissing('properties', ['id' => $property->id]);
        Storage::disk('public')->assertMissing($path);
    }

    public function test_welcome_page_does_not_use_unsplash_demo_images(): void
    {
        $property = Property::factory()->create([
            'name' => 'Condo Real Horizon',
            'status' => 'available',
            'image_path' => null,
        ]);

        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Condo Real Horizon');
        $response->assertDontSee('images.unsplash.com');
    }

    public function test_properties_views_include_english_translation_support(): void
    {
        $landlord = User::factory()->create();
        $this->actingAs($landlord);

        $property = Property::factory()->create(['user_id' => $landlord->id]);

        $response = $this->get(route('properties.index'));
        $response->assertStatus(200);
        $response->assertSee('props_title');
        $response->assertSee('props_tbl_photo');
        $response->assertSee('props_btn_new');
        $response->assertSee('Authentic Property Photography (No demo stock)');
    }

    public function test_landlord_can_create_and_update_multifamily_property(): void
    {
        $landlord = User::factory()->create();
        $this->actingAs($landlord);

        $response = $this->post(route('properties.store'), [
            'name' => 'Complejo Multifamiliar Los Sauces',
            'address' => 'Calle 10 # 20-30',
            'city' => 'Bogota',
            'state' => 'CUN',
            'zip' => '110111',
            'property_type' => 'multifamily',
            'bedrooms' => 8,
            'bathrooms' => 6,
            'monthly_rent' => 6500,
            'description' => 'Inmueble multifamiliar de 4 unidades independientes',
            'status' => 'available',
        ]);

        $response->assertRedirect(route('properties.index'));
        $this->assertDatabaseHas('properties', [
            'name' => 'Complejo Multifamiliar Los Sauces',
            'property_type' => 'multifamily',
        ]);

        $property = Property::where('name', 'Complejo Multifamiliar Los Sauces')->first();

        $editResponse = $this->get(route('properties.edit', $property));
        $editResponse->assertStatus(200);
        $editResponse->assertSee('value="multifamily"', false);
        $editResponse->assertSee('Multifamiliar');

        $updateResponse = $this->put(route('properties.update', $property), [
            'name' => 'Complejo Multifamiliar Los Sauces Actualizado',
            'address' => 'Calle 10 # 20-30',
            'city' => 'Bogota',
            'state' => 'CUN',
            'zip' => '110111',
            'property_type' => 'multifamily',
            'bedrooms' => 10,
            'bathrooms' => 8,
            'monthly_rent' => 7500,
            'status' => 'available',
        ]);

        $updateResponse->assertRedirect(route('properties.index'));
        $this->assertDatabaseHas('properties', [
            'id' => $property->id,
            'name' => 'Complejo Multifamiliar Los Sauces Actualizado',
            'property_type' => 'multifamily',
        ]);
    }
}
