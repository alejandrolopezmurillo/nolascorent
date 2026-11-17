<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TenantController extends Controller
{
    public function index(Request $request): View
    {
        $owner = $request->user();

        $tenants = Tenant::ownedBy($owner)->with(['leases.property'])->latest()->paginate(15);
        $totalTenants = Tenant::ownedBy($owner)->count();
        $activeTenantsCount = Tenant::ownedBy($owner)->whereHas('leases', fn ($q) => $q->where('status', 'active'))->count();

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
            'email' => ['required', 'email', Rule::unique('tenants', 'email')->where('user_id', $request->user()->id)],
            'phone' => ['nullable', 'string', 'max:50'],
            'whatsapp_username' => ['nullable', 'string', 'max:100', 'regex:/^@?[A-Za-z0-9._]+$/'],
            'portal_code' => ['nullable', 'string', 'max:50', 'unique:tenants,portal_code'],
        ]);

        $tenant = new Tenant($validated);
        $tenant->user_id = $request->user()->id;
        $tenant->save();

        $code = $tenant->portal_code ?? $tenant->id;

        return redirect()->route('tenants.show', $tenant)->with('success', 'Inquilino registrado. Código de acceso al portal: '.$code.' — El inquilino ingresa con ese código como usuario y contraseña.');
    }

    public function show(Request $request, Tenant $tenant): View
    {
        $this->authorizeTenant($request, $tenant);
        $tenant->load(['leases.property', 'leases.payments', 'maintenanceRequests']);

        return view('tenants.show', compact('tenant'));
    }

    public function edit(Request $request, Tenant $tenant): View
    {
        $this->authorizeTenant($request, $tenant);

        return view('tenants.edit', compact('tenant'));
    }

    public function update(Request $request, Tenant $tenant): RedirectResponse
    {
        $this->authorizeTenant($request, $tenant);

        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', Rule::unique('tenants', 'email')->where('user_id', $request->user()->id)->ignore($tenant->id)],
            'phone' => ['nullable', 'string', 'max:50'],
            'whatsapp_username' => ['nullable', 'string', 'max:100', 'regex:/^@?[A-Za-z0-9._]+$/'],
            'portal_code' => ['nullable', 'string', 'max:50', 'unique:tenants,portal_code,'.$tenant->id],
        ]);

        $tenant->update($validated);

        return redirect()->route('tenants.show', $tenant)->with('success', 'Inquilino actualizado. Código de portal: '.($tenant->portal_code ?? $tenant->id));
    }

    public function destroy(Request $request, Tenant $tenant): RedirectResponse
    {
        $this->authorizeTenant($request, $tenant);

        $tenant->delete();

        return redirect()->route('tenants.index')->with('success', 'Inquilino eliminado. / Tenant deleted.');
    }

    public function regenerateLink(Request $request, Tenant $tenant): RedirectResponse
    {
        $this->authorizeTenant($request, $tenant);

        $tenant->regenerateAccessToken();

        return back()->with('success', 'Portal link regenerated: '.url('/tenant/'.$tenant->access_token));
    }

    private function authorizeTenant(Request $request, Tenant $tenant): void
    {
        abort_unless($tenant->isOwnedBy($request->user()), 403);
    }
}
