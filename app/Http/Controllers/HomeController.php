<?php

namespace App\Http\Controllers;

use App\Models\Lease;
use App\Models\MaintenanceRequest;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request): View
    {
        $hasProperties = Schema::hasTable('properties');
        $hasLeases = Schema::hasTable('leases');
        $hasTenants = Schema::hasTable('tenants');
        $hasPayments = Schema::hasTable('payments');
        $hasMaintenance = Schema::hasTable('maintenance_requests');

        $allProperties = $hasProperties
            ? Property::with([
                'leases' => fn ($query) => $query->where('status', 'active')->with('tenant'),
                'landlord',
            ])->get()
            : collect();

        // The catalog only offers what can be rented; occupied or rented properties are never shown publicly.
        $properties = $allProperties->filter(fn (Property $property): bool => $property->isListedPublicly())->values();

        $totalProperties = $allProperties->count();
        $occupiedProperties = $allProperties->where('status', 'occupied')->count();
        $availableProperties = $properties->count();
        $occupancyRate = $totalProperties > 0 ? (int) round(($occupiedProperties / $totalProperties) * 100) : 0;

        $activeLeases = $hasLeases ? Lease::where('status', 'active')->count() : 0;
        $totalTenants = $hasTenants ? Tenant::count() : 0;
        $totalRevenue = $hasPayments ? (float) Payment::where('status', 'paid')->sum('amount') : 0.0;
        $avgRent = $totalProperties > 0 ? (float) ($allProperties->avg('monthly_rent') ?? 0) : 0.0;
        $totalMaintenance = $hasMaintenance ? MaintenanceRequest::count() : 0;

        $cities = $properties->pluck('city')->filter()->unique()->values()->sort()->values();
        $propertyTypes = $properties->pluck('property_type')->filter()->unique()->values();

        $featuredLease = $hasLeases
            ? Lease::with(['tenant', 'property'])
                ->where('status', 'active')
                ->latest('start_date')
                ->first()
            : null;

        $stats = [
            'total_properties' => $totalProperties,
            'occupied_properties' => $occupiedProperties,
            'available_properties' => $availableProperties,
            'occupancy_rate' => $occupancyRate,
            'active_leases' => $activeLeases,
            'total_tenants' => $totalTenants,
            'total_revenue' => $totalRevenue,
            'avg_rent' => $avgRent,
            'total_maintenance' => $totalMaintenance,
        ];

        return view('welcome', compact(
            'properties',
            'stats',
            'cities',
            'propertyTypes',
            'featuredLease'
        ));
    }
}
