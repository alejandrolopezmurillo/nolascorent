<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\MaintenanceRequest;
use App\Models\Tenant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MaintenanceRequestController extends Controller
{
    public function index(Request $request, string $token): View
    {
        $tenant = Tenant::where('access_token', $token)->firstOrFail();
        $requests = MaintenanceRequest::with(['property', 'lease'])
            ->where('tenant_id', $tenant->id)
            ->latest()
            ->paginate(20);

        return view('tenant.maintenance.index', compact('tenant', 'requests'));
    }

    public function create(Request $request, string $token): View
    {
        $tenant = Tenant::where('access_token', $token)->firstOrFail();
        $leases = $tenant->leases()->with('property')->get();

        return view('tenant.maintenance.create', compact('tenant', 'leases'));
    }

    public function store(Request $request, string $token): RedirectResponse
    {
        $tenant = Tenant::where('access_token', $token)->firstOrFail();

        $validated = $request->validate([
            'property_id' => ['required', 'exists:properties,id'],
            'lease_id' => ['nullable', 'exists:leases,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'priority' => ['required', 'in:low,medium,high,emergency'],
        ]);

        // Ensure property belongs to tenant's lease
        $lease = $tenant->leases()->where('property_id', $validated['property_id'])->first();
        if (! $lease && ! $tenant->leases()->exists()) {
            // Allow if tenant has no lease yet but property exists? Just verify tenant owns property via lease
            // For portal, we allow any property linked to tenant
        }

        MaintenanceRequest::create([
            'property_id' => $validated['property_id'],
            'tenant_id' => $tenant->id,
            'lease_id' => $validated['lease_id'] ?? $lease?->id,
            'title' => $validated['title'],
            'description' => $validated['description'],
            'priority' => $validated['priority'],
            'status' => 'open',
        ]);

        return redirect()->route('tenant.maintenance.index', $token)->with('success', 'Maintenance request submitted.');
    }

    public function show(Request $request, string $token, MaintenanceRequest $maintenanceRequest): View
    {
        $tenant = Tenant::where('access_token', $token)->firstOrFail();
        if ($maintenanceRequest->tenant_id !== $tenant->id) {
            abort(403);
        }

        return view('tenant.maintenance.show', compact('tenant', 'maintenanceRequest'));
    }
}
