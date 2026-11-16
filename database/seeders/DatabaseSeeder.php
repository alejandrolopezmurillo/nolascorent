<?php

namespace Database\Seeders;

use App\Models\Lease;
use App\Models\MaintenanceRequest;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Storage::disk('public')->makeDirectory('properties');

        $landlord = User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => Hash::make('password'),
            ]
        );

        $landlord2 = User::firstOrCreate(
            ['email' => 'landlord@nolascorent.com'],
            [
                'name' => 'Landlord Demo',
                'password' => Hash::make('password'),
            ]
        );

        // Curated properties with realistic architectural specifications
        $propertyData = [
            [
                'user_id' => $landlord->id,
                'name' => 'Torre Diamante Residencial 4B',
                'address' => 'Av. Balboa 1240, Piso 4',
                'city' => 'Metropolis',
                'state' => 'NY',
                'zip' => '10001',
                'property_type' => 'apartment',
                'bedrooms' => 2,
                'bathrooms' => 2,
                'monthly_rent' => 2200.00,
                'status' => 'occupied',
                'description' => 'Apartamento ejecutivo con vista panorámica, cocina de mármol y balcón privado.',
            ],
            [
                'user_id' => $landlord->id,
                'name' => 'Villa San Patricio Royal',
                'address' => 'Calle Las Magnolias 450',
                'city' => 'Beverly Hills',
                'state' => 'CA',
                'zip' => '90210',
                'property_type' => 'house',
                'bedrooms' => 4,
                'bathrooms' => 3,
                'monthly_rent' => 4500.00,
                'status' => 'available',
                'description' => 'Residencia campestre unifamiliar con amplio jardín, piscina climatizada y doble cochera.',
            ],
            [
                'user_id' => $landlord->id,
                'name' => 'Plaza Financiera Suite 301',
                'address' => 'Paseo de la Reforma 880',
                'city' => 'Ciudad Central',
                'state' => 'IL',
                'zip' => '60601',
                'property_type' => 'commercial',
                'bedrooms' => 1,
                'bathrooms' => 2,
                'monthly_rent' => 3100.00,
                'status' => 'occupied',
                'description' => 'Oficina corporativa habilitada con red de alta velocidad, sala de juntas y recepción.',
            ],
            [
                'user_id' => $landlord2->id,
                'name' => 'Condominio Bella Vista 12A',
                'address' => 'Av. del Parque 320',
                'city' => 'Miami',
                'state' => 'FL',
                'zip' => '33101',
                'property_type' => 'condo',
                'bedrooms' => 3,
                'bathrooms' => 2,
                'monthly_rent' => 2800.00,
                'status' => 'occupied',
                'description' => 'Condominio moderno cerca del distrito financiero con gimnasio privado y valet parking.',
            ],
            [
                'user_id' => $landlord2->id,
                'name' => 'Loft Industrial Soho 5C',
                'address' => 'Calle Greene 72',
                'city' => 'Metropolis',
                'state' => 'NY',
                'zip' => '10012',
                'property_type' => 'apartment',
                'bedrooms' => 1,
                'bathrooms' => 1,
                'monthly_rent' => 1950.00,
                'status' => 'available',
                'description' => 'Loft estilo Soho con techos altos de 4 metros, ventanales industriales y piso de madera.',
            ],
            [
                'user_id' => $landlord->id,
                'name' => 'Residencial Multifamiliar Las Palmas',
                'address' => 'Calle 45 # 12-80, Sector El Rosal',
                'city' => 'Metropolis',
                'state' => 'NY',
                'zip' => '10005',
                'property_type' => 'multifamily',
                'bedrooms' => 6,
                'bathrooms' => 6,
                'monthly_rent' => 125.00,
                'status' => 'occupied',
                'description' => 'Complejo multifamiliar con unidades residenciales independientes de $125 USD/mes, vencimiento día 5 de cada mes y mora de $5 USD/día tras 10 días de gracia.',
            ],
        ];

        foreach ($propertyData as $index => $pData) {
            $property = Property::create($pData);
            $this->generateAuthenticPropertyImage($property, $index);

            // Create assigned tenant and active lease for occupied properties
            if ($property->status === 'occupied') {
                if ($property->property_type === 'multifamily') {
                    $units = ['Apto 101', 'Apto 102', 'Apto 103'];
                    foreach ($units as $unit) {
                        $tenant = Tenant::factory()->create(['user_id' => $property->user_id]);
                        $lease = Lease::factory()->create([
                            'property_id' => $property->id,
                            'tenant_id' => $tenant->id,
                            'unit_number' => $unit,
                            'monthly_rent' => 125.00,
                            'due_day' => 5,
                            'status' => 'active',
                            'late_fee_type' => 'daily',
                            'late_fee_amount' => 5.00,
                            'grace_period_days' => 0,
                            'start_date' => now()->subMonths(3)->startOfMonth(),
                            'end_date' => now()->addMonths(9)->endOfMonth(),
                            'next_due_date' => now()->day <= 5 ? now()->day(5)->format('Y-m-d') : now()->addMonth()->day(5)->format('Y-m-d'),
                        ]);

                        Payment::factory()->create([
                            'lease_id' => $lease->id,
                            'amount' => 125.00,
                            'status' => 'paid',
                            'due_date' => now()->subMonths(2)->day(5)->format('Y-m-d'),
                            'payment_date' => now()->subMonths(2)->day(5)->format('Y-m-d'),
                            'late_fee_applied' => 0.00,
                            'notes' => "Cuota {$unit} cancelada a tiempo.",
                        ]);

                        Payment::factory()->create([
                            'lease_id' => $lease->id,
                            'amount' => 125.00,
                            'status' => 'paid',
                            'due_date' => now()->subMonth()->day(5)->format('Y-m-d'),
                            'payment_date' => now()->subMonth()->day(6)->format('Y-m-d'),
                            'late_fee_applied' => 0.00,
                            'notes' => "Cuota {$unit} cancelada en periodo de gracia.",
                        ]);

                        Payment::factory()->create([
                            'lease_id' => $lease->id,
                            'amount' => 125.00,
                            'status' => now()->day >= 5 ? 'overdue' : 'pending',
                            'due_date' => now()->day(5)->format('Y-m-d'),
                            'payment_date' => null,
                            'late_fee_applied' => now()->day >= 5 ? 5.00 : 0.00,
                            'notes' => "Cuota mensual {$unit} - Vence el día 5.",
                        ]);
                    }
                } else {
                    $tenant = Tenant::factory()->create(['user_id' => $property->user_id]);
                    $lease = Lease::factory()->create([
                        'property_id' => $property->id,
                        'tenant_id' => $tenant->id,
                        'monthly_rent' => $property->monthly_rent,
                        'due_day' => 5,
                        'status' => 'active',
                        'late_fee_type' => 'daily',
                        'late_fee_amount' => 5.00,
                        'grace_period_days' => 0,
                        'start_date' => now()->subMonths(3),
                        'end_date' => now()->addMonths(9),
                        'next_due_date' => now()->day <= 5 ? now()->day(5)->format('Y-m-d') : now()->addMonth()->day(5)->format('Y-m-d'),
                    ]);

                    // Create verified payment records
                    Payment::factory()->create([
                        'lease_id' => $lease->id,
                        'amount' => $lease->monthly_rent,
                        'status' => 'paid',
                        'due_date' => now()->subMonths(2)->day(5)->format('Y-m-d'),
                        'payment_date' => now()->subMonths(2)->day(7)->format('Y-m-d'),
                        'late_fee_applied' => 0.00,
                    ]);

                    Payment::factory()->create([
                        'lease_id' => $lease->id,
                        'amount' => $lease->monthly_rent,
                        'status' => 'paid',
                        'due_date' => now()->subMonth()->day(5)->format('Y-m-d'),
                        'payment_date' => now()->subMonth()->day(6)->format('Y-m-d'),
                        'late_fee_applied' => 0.00,
                    ]);

                    Payment::factory()->create([
                        'lease_id' => $lease->id,
                        'amount' => $lease->monthly_rent,
                        'status' => now()->day >= 5 ? 'overdue' : 'pending',
                        'due_date' => now()->day(5)->format('Y-m-d'),
                        'payment_date' => null,
                        'late_fee_applied' => now()->day >= 5 ? 5.00 : 0.00,
                    ]);

                    // Create a maintenance request
                    MaintenanceRequest::factory()->create([
                        'property_id' => $property->id,
                        'tenant_id' => $tenant->id,
                        'lease_id' => $lease->id,
                        'status' => 'in_progress',
                        'priority' => 'medium',
                    ]);
                }
            }
        }
    }

    /**
     * Generate an authentic local property image using PHP GD (zero external stock/demo images).
     */
    protected function generateAuthenticPropertyImage(Property $property, int $colorIndex): void
    {
        $palettes = [
            ['bg1' => [15, 23, 42], 'bg2' => [30, 41, 59], 'accent' => [79, 70, 229]],
            ['bg1' => [6, 78, 59], 'bg2' => [15, 118, 110], 'accent' => [16, 185, 129]],
            ['bg1' => [59, 7, 100], 'bg2' => [88, 28, 135], 'accent' => [147, 51, 234]],
            ['bg1' => [23, 37, 84], 'bg2' => [30, 58, 138], 'accent' => [59, 130, 246]],
            ['bg1' => [67, 20, 7], 'bg2' => [124, 45, 18], 'accent' => [245, 158, 11]],
        ];

        $palette = $palettes[$colorIndex % count($palettes)];

        $img = imagecreatetruecolor(800, 520);

        // Background Gradient
        for ($y = 0; $y < 520; $y++) {
            $ratio = $y / 520;
            $r = (int) ($palette['bg1'][0] * (1 - $ratio) + $palette['bg2'][0] * $ratio);
            $g = (int) ($palette['bg1'][1] * (1 - $ratio) + $palette['bg2'][1] * $ratio);
            $b = (int) ($palette['bg1'][2] * (1 - $ratio) + $palette['bg2'][2] * $ratio);
            $lineColor = imagecolorallocate($img, $r, $g, $b);
            imageline($img, 0, $y, 800, $y, $lineColor);
        }

        // Geometric Architectural Facade
        $accent = imagecolorallocate($img, $palette['accent'][0], $palette['accent'][1], $palette['accent'][2]);
        $white = imagecolorallocate($img, 255, 255, 255);
        $shadow = imagecolorallocatealpha($img, 0, 0, 0, 60);

        imagefilledrectangle($img, 80, 160, 280, 520, $shadow);
        imagefilledrectangle($img, 260, 100, 540, 520, imagecolorallocatealpha($img, 0, 0, 0, 40));
        imagefilledrectangle($img, 520, 200, 720, 520, $shadow);

        // Windows Pattern
        for ($wx = 280; $wx < 520; $wx += 40) {
            for ($wy = 130; $wy < 460; $wy += 50) {
                imagefilledrectangle($img, $wx, $wy, $wx + 25, $wy + 35, imagecolorallocatealpha($img, 255, 255, 255, 95));
            }
        }

        // Corporate Header Stamp
        imagefilledrectangle($img, 40, 40, 360, 80, imagecolorallocatealpha($img, 0, 0, 0, 50));
        imagestring($img, 5, 55, 52, 'NOLASCORENT ENTERPRISE', $white);

        // Property Overlay Footer Card
        imagefilledrectangle($img, 40, 410, 760, 490, imagecolorallocatealpha($img, 15, 23, 42, 30));
        imagestring($img, 5, 60, 425, strtoupper($property->name), $white);
        imagestring($img, 4, 60, 455, strtoupper($property->property_type).' - '.$property->city.' - $'.number_format($property->monthly_rent, 2).'/MO', $accent);

        $fileName = 'properties/property_'.$property->id.'.jpg';
        $fullPath = storage_path('app/public/'.$fileName);

        imagejpeg($img, $fullPath, 92);
        imagedestroy($img);

        $property->update(['image_path' => $fileName]);
    }
}
