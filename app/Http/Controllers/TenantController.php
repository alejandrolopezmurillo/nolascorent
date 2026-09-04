<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TenantController extends Controller
{
    public function index(Request $request): View
    {
        $tenants = Tenant::whereHas('leases.property', fn ($q) => $q->where('user_id', $request->user()->id))
            ->orWhereDoesntHave('leases')
            ->with(['leases.property'])
            ->latest()
            ->paginate(15);

        $tenants = Tenant::with(['leases.property'])->latest()->paginate(15);
        $totalTenants = Tenant::count();
        $activeTenantsCount = Tenant::whereHas('leases', fn ($q) => $q->where('status', 'active'))->count();

        return view('tenants.index', compact('tenants', 'totalTenants', 'activeTenantsCount'));
    }

    public function create(): View
    {
        return view('tenants.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:tenants,email'],
            'phone' => ['nullable', 'string', 'max:50'],
        ]);

        $tenant = Tenant::create($validated);

        return redirect()->route('tenants.show', $tenant)->with('success', 'Inquilino registrado. ID de acceso al portal: #'.$tenant->id.' — El inquilino ingresa con su ID como usuario y contraseña.');
    }

    public function show(Request $request, Tenant $tenant): View
    {
        $tenant->load(['leases.property', 'leases.payments', 'maintenanceRequests']);

        return view('tenants.show', compact('tenant'));
    }

    public function edit(Tenant $tenant): View
    {
        return view('tenants.edit', compact('tenant'));
    }

    public function update(Request $request, Tenant $tenant): RedirectResponse
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:tenants,email,'.$tenant->id],
            'phone' => ['nullable', 'string', 'max:50'],
        ]);

        $tenant->update($validated);

        return redirect()->route('tenants.index')->with('success', 'Tenant updated.');
    }

    public function destroy(Tenant $tenant): RedirectResponse
    {
        $tenant->delete();

        return redirect()->route('tenants.index')->with('success', 'Tenant deleted.');
    }

    public function regenerateLink(Tenant $tenant): RedirectResponse
    {
        $tenant->regenerateAccessToken();

        return back()->with('success', 'Portal link regenerated: '.url('/tenant/'.$tenant->access_token));
    }
}
