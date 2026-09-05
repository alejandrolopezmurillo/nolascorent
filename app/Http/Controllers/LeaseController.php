<?php

namespace App\Http\Controllers;

use App\Models\Lease;
use App\Models\Property;
use App\Models\Tenant;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LeaseController extends Controller
{
    public function index(Request $request): View
    {
        $leases = Lease::with(['property', 'tenant'])
            ->whereHas('property', fn ($q) => $q->where('user_id', $request->user()->id))
            ->latest()
            ->paginate(15);

        $totalLeasesCount = Lease::whereHas('property', fn ($q) => $q->where('user_id', $request->user()->id))->count();
        $activeLeasesCount = Lease::whereHas('property', fn ($q) => $q->where('user_id', $request->user()->id))->where('status', 'active')->count();

        return view('leases.index', compact('leases', 'totalLeasesCount', 'activeLeasesCount'));
    }

    public function create(Request $request): View
    {
        $properties = Property::where('user_id', $request->user()->id)->get();
        $tenants = Tenant::all();

        return view('leases.create', compact('properties', 'tenants'));
    }

    public function store(Request $request): RedirectResponse
    {
        $tenantMode = $request->input('tenant_mode', 'existing');

        $rules = [
            'property_id' => ['required', 'exists:properties,id'],
            'unit_number' => ['nullable', 'string', 'max:100'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'monthly_rent' => ['required', 'numeric', 'min:0'],
            'security_deposit' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', 'in:draft,active,expired,terminated'],
            'late_fee_type' => ['required', 'in:none,fixed,percentage,daily'],
            'late_fee_amount' => ['nullable', 'numeric', 'min:0'],
            'grace_period_days' => ['required', 'integer', 'min:0'],
            'due_day' => ['nullable', 'integer', 'min:1', 'max:31'],
            'next_due_date' => ['nullable', 'date'],
        ];

        if ($tenantMode === 'new') {
            $rules['new_first_name'] = ['required', 'string', 'max:100'];
            $rules['new_last_name'] = ['required', 'string', 'max:100'];
            $rules['new_email'] = ['required', 'email', 'max:255', 'unique:tenants,email'];
            $rules['new_phone'] = ['nullable', 'string', 'max:50'];
            $rules['new_portal_code'] = ['nullable', 'string', 'max:50', 'unique:tenants,portal_code'];
        } else {
            $rules['tenant_id'] = ['required', 'exists:tenants,id'];
        }

        $validated = $request->validate($rules);

        $property = Property::findOrFail($validated['property_id']);
        if ($property->user_id !== $request->user()->id) {
            abort(403);
        }

        if ($tenantMode === 'new') {
            $tenant = Tenant::create([
                'first_name' => $validated['new_first_name'],
                'last_name' => $validated['new_last_name'],
                'email' => $validated['new_email'],
                'phone' => $validated['new_phone'] ?? null,
                'portal_code' => ! empty($validated['new_portal_code']) ? $validated['new_portal_code'] : null,
            ]);
            $validated['tenant_id'] = $tenant->id;
            unset($validated['new_first_name'], $validated['new_last_name'], $validated['new_email'], $validated['new_phone'], $validated['new_portal_code']);
        }

        if ($validated['late_fee_type'] === 'none') {
            $validated['late_fee_amount'] = null;
        }

        $validated['due_day'] = (int) ($validated['due_day'] ?? 5);

        if (empty($validated['next_due_date'])) {
            $now = Carbon::now();
            $dueDay = $validated['due_day'];
            $validated['next_due_date'] = $now->day <= $dueDay
                ? Carbon::create($now->year, $now->month, $dueDay)->format('Y-m-d')
                : Carbon::create($now->year, $now->month, $dueDay)->addMonth()->format('Y-m-d');
        }

        Lease::create($validated);

        if ($request->input('redirect_to') === 'property') {
            return redirect()->route('properties.show', $property)->with('success', 'Contrato e inquilino asignados exitosamente a la propiedad.');
        }

        return redirect()->route('leases.index')->with('success', 'Lease created.');
    }

    public function show(Request $request, Lease $lease): View
    {
        $this->authorizeLease($request, $lease);
        $lease->load(['property', 'tenant', 'payments', 'documents', 'maintenanceRequests']);

        return view('leases.show', compact('lease'));
    }

    public function edit(Request $request, Lease $lease): View
    {
        $this->authorizeLease($request, $lease);
        $properties = Property::where('user_id', $request->user()->id)->get();
        $tenants = Tenant::all();

        return view('leases.edit', compact('lease', 'properties', 'tenants'));
    }

    public function update(Request $request, Lease $lease): RedirectResponse
    {
        $this->authorizeLease($request, $lease);

        $validated = $request->validate([
            'property_id' => ['required', 'exists:properties,id'],
            'tenant_id' => ['required', 'exists:tenants,id'],
            'unit_number' => ['nullable', 'string', 'max:100'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'monthly_rent' => ['required', 'numeric', 'min:0'],
            'security_deposit' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', 'in:draft,active,expired,terminated'],
            'late_fee_type' => ['required', 'in:none,fixed,percentage,daily'],
            'late_fee_amount' => ['nullable', 'numeric', 'min:0'],
            'grace_period_days' => ['required', 'integer', 'min:0'],
            'due_day' => ['nullable', 'integer', 'min:1', 'max:31'],
            'next_due_date' => ['nullable', 'date'],
        ]);

        if ($validated['late_fee_type'] === 'none') {
            $validated['late_fee_amount'] = null;
        }

        $lease->update($validated);

        return redirect()->route('leases.index')->with('success', 'Lease updated.');
    }

    public function destroy(Request $request, Lease $lease): RedirectResponse
    {
        $this->authorizeLease($request, $lease);
        $lease->delete();

        return redirect()->route('leases.index')->with('success', 'Lease deleted.');
    }

    private function authorizeLease(Request $request, Lease $lease): void
    {
        if ($lease->property->user_id !== $request->user()->id) {
            abort(403);
        }
    }
}
