<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use App\Services\BalanceCalculator;
use App\Services\LateFeeService;
use Illuminate\View\View;

class TenantPortalController extends Controller
{
    public function show(string $token): View
    {
        $tenant = Tenant::where('access_token', $token)->firstOrFail();

        $leases = $tenant->leases()->with(['property', 'payments', 'documents', 'maintenanceRequests'])->get();

        $calculator = new BalanceCalculator(new LateFeeService);

        $leasesWithBalance = $leases->map(function ($lease) use ($calculator) {
            $lease->balance = $calculator->balance($lease);
            $lease->totalDue = $calculator->totalDue($lease);
            $lease->totalPaid = $calculator->totalPaid($lease);

            return $lease;
        });

        $maintenanceRequests = $tenant->maintenanceRequests()->with('property')->latest()->take(5)->get();

        return view('tenant.portal', compact('tenant', 'leases', 'leasesWithBalance', 'maintenanceRequests'));
    }
}
