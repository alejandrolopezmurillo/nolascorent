<?php

namespace App\Console\Commands;

use App\Models\Lease;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Tenant;
use App\Models\User;
use App\Services\LateFeeService;
use Carbon\Carbon;
use Illuminate\Console\Command;

class SyncPreregisteredData extends Command
{
    protected $signature = 'rent:sync-data';

    protected $description = 'Sincronizar datos pre-registrados con la regla de cobro día 5, mora diaria de $5 tras 10 días de gracia y renta de $125';

    public function handle(LateFeeService $lateFeeService): int
    {
        $this->info('Iniciando sincronización de datos pre-registrados...');

        $today = Carbon::today();

        // 1. Sincronizar todos los contratos existentes
        $leases = Lease::all();
        $this->info("Sincronizando {$leases->count()} contratos existentes...");

        foreach ($leases as $lease) {
            $lease->due_day = 5;
            $lease->late_fee_type = 'daily';
            $lease->late_fee_amount = 5.00;
            $lease->grace_period_days = 0;

            // Calcular próximo vencimiento en día 5
            $nextDueDate = $today->day <= 5
                ? Carbon::create($today->year, $today->month, 5)
                : Carbon::create($today->year, $today->month, 5)->addMonth();

            $lease->next_due_date = $nextDueDate->format('Y-m-d');
            $lease->save();
        }

        // 2. Sincronizar todos los pagos existentes al día 5 y recalcular mora
        $payments = Payment::with('lease')->get();
        $this->info("Sincronizando {$payments->count()} pagos existentes...");

        foreach ($payments as $payment) {
            $currentDue = Carbon::parse($payment->due_date);
            // Ajustar al día 5 del mismo mes y año
            $newDue = Carbon::create($currentDue->year, $currentDue->month, 5)->startOfDay();
            $payment->due_date = $newDue->format('Y-m-d');

            // Recalcular recargo por mora según la fórmula
            $lease = $payment->lease;
            if ($lease) {
                $evalDate = $payment->payment_date ? Carbon::parse($payment->payment_date) : $today;
                $fee = $lateFeeService->calculate($lease, $newDue, $evalDate);
                $payment->late_fee_applied = $fee;

                if ($fee > 0 && $payment->status === 'pending') {
                    $payment->status = 'overdue';
                }
            }

            $payment->save();
        }

        // 3. Asegurar propiedad multifamiliar pre-registrada con inquilinos a $125/mes
        $landlord = User::where('email', 'test@example.com')->first() ?? User::first();
        if ($landlord) {
            $multifamily = Property::where('name', 'Residencial Multifamiliar Las Palmas')->first();

            if (! $multifamily) {
                $this->info('Creando propiedad multifamiliar pre-registrada a $125/mes...');
                $multifamily = Property::create([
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
                ]);

                // Generar 3 inquilinos con contratos independientes
                $units = ['Apto 101', 'Apto 102', 'Apto 103'];
                $tenantNames = [
                    ['Carlos', 'Ramírez', 'carlos.ramirez@ejemplo.com', '+1 555-0101', 'PORTAL-101'],
                    ['María', 'Fernández', 'maria.fernandez@ejemplo.com', '+1 555-0102', 'PORTAL-102'],
                    ['Andrés', 'Gómez', 'andres.gomez@ejemplo.com', '+1 555-0103', 'PORTAL-103'],
                ];

                foreach ($units as $i => $unitNumber) {
                    $tData = $tenantNames[$i];
                    $tenant = Tenant::firstOrCreate(
                        ['user_id' => $landlord->id, 'email' => $tData[2]],
                        [
                            'first_name' => $tData[0],
                            'last_name' => $tData[1],
                            'phone' => $tData[3],
                            'portal_code' => $tData[4],
                        ]
                    );

                    $lease = Lease::create([
                        'property_id' => $multifamily->id,
                        'tenant_id' => $tenant->id,
                        'unit_number' => $unitNumber,
                        'monthly_rent' => 125.00,
                        'security_deposit' => 125.00,
                        'due_day' => 5,
                        'status' => 'active',
                        'start_date' => $today->copy()->subMonths(3)->startOfMonth()->format('Y-m-d'),
                        'end_date' => $today->copy()->addMonths(9)->endOfMonth()->format('Y-m-d'),
                        'late_fee_type' => 'daily',
                        'late_fee_amount' => 5.00,
                        'grace_period_days' => 0,
                        'next_due_date' => $today->day <= 5
                            ? Carbon::create($today->year, $today->month, 5)->format('Y-m-d')
                            : Carbon::create($today->year, $today->month, 5)->addMonth()->format('Y-m-d'),
                    ]);

                    // Pago hace 2 meses (pagado a tiempo)
                    Payment::create([
                        'lease_id' => $lease->id,
                        'amount' => 125.00,
                        'status' => 'paid',
                        'due_date' => $today->copy()->subMonths(2)->day(5)->format('Y-m-d'),
                        'payment_date' => $today->copy()->subMonths(2)->day(5)->format('Y-m-d'),
                        'late_fee_applied' => 0.00,
                        'method' => 'Transferencia ACH',
                        'notes' => "Cuota {$unitNumber} cancelada a tiempo sin mora.",
                    ]);

                    // Pago hace 1 mes (pagado a tiempo)
                    Payment::create([
                        'lease_id' => $lease->id,
                        'amount' => 125.00,
                        'status' => 'paid',
                        'due_date' => $today->copy()->subMonth()->day(5)->format('Y-m-d'),
                        'payment_date' => $today->copy()->subMonth()->day(6)->format('Y-m-d'),
                        'late_fee_applied' => 0.00,
                        'method' => 'Efectivo',
                        'notes' => "Cuota {$unitNumber} cancelada dentro del periodo de gracia.",
                    ]);

                    // Pago mes actual con vencimiento el día 5
                    $currentDue = Carbon::create($today->year, $today->month, 5)->startOfDay();
                    $currentPayment = Payment::create([
                        'lease_id' => $lease->id,
                        'amount' => 125.00,
                        'status' => 'pending',
                        'due_date' => $currentDue->format('Y-m-d'),
                        'payment_date' => null,
                        'late_fee_applied' => 0.00,
                        'notes' => "Cuota mensual {$unitNumber} - Vence el día 5.",
                    ]);

                    $fee = $lateFeeService->calculate($lease, $currentDue, $today);
                    if ($fee > 0) {
                        $currentPayment->late_fee_applied = $fee;
                        $currentPayment->status = 'overdue';
                        $currentPayment->save();
                    }
                }
            }
        }

        $this->info('¡Sincronización de datos pre-registrados completada con éxito!');

        return self::SUCCESS;
    }
}
