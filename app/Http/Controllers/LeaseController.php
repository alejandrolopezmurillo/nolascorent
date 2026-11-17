<?php

namespace App\Http\Controllers;

use App\Models\Lease;
use App\Models\Property;
use App\Models\Tenant;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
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
        $tenants = Tenant::ownedBy($request->user())->orderBy('first_name')->get();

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
            'late_fee_type' => ['nullable', 'in:none,fixed,percentage,daily'],
            'late_fee_amount' => ['nullable', 'numeric', 'min:0'],
            'grace_period_days' => ['nullable', 'integer', 'min:0'],
            'late_fee_rules' => ['nullable', 'array'],
            'late_fee_rules.*.type' => ['nullable', 'in:none,fixed,percentage,daily'],
            'late_fee_rules.*.amount' => ['nullable', 'numeric', 'min:0'],
            'late_fee_rules.*.grace_period_days' => ['nullable', 'integer', 'min:0'],
            'due_day' => ['nullable', 'integer', 'min:1', 'max:31'],
            'next_due_date' => ['nullable', 'date'],
        ];

        if ($tenantMode === 'new') {
            $rules['new_first_name'] = ['required', 'string', 'max:100'];
            $rules['new_last_name'] = ['required', 'string', 'max:100'];
            $rules['new_email'] = ['required', 'email', 'max:255', Rule::unique('tenants', 'email')->where('user_id', $request->user()->id)];
            $rules['new_phone'] = ['nullable', 'string', 'max:50'];
            $rules['new_portal_code'] = ['nullable', 'string', 'max:50', 'unique:tenants,portal_code'];
        } else {
            $rules['tenant_id'] = ['required', Rule::exists('tenants', 'id')->where('user_id', $request->user()->id)];
        }

        $validated = $request->validate($rules);

        $property = Property::findOrFail($validated['property_id']);
        if ($property->user_id !== $request->user()->id) {
            abort(403);
        }

        if ($tenantMode === 'new') {
            $tenant = new Tenant([
                'first_name' => $validated['new_first_name'],
                'last_name' => $validated['new_last_name'],
                'email' => $validated['new_email'],
                'phone' => $validated['new_phone'] ?? null,
                'portal_code' => ! empty($validated['new_portal_code']) ? $validated['new_portal_code'] : null,
            ]);
            $tenant->user_id = $request->user()->id;
            $tenant->save();
            $validated['tenant_id'] = $tenant->id;
            unset($validated['new_first_name'], $validated['new_last_name'], $validated['new_email'], $validated['new_phone'], $validated['new_portal_code']);
        }

        $this->processLateFeeRules($validated, $request);

        $validated['due_day'] = (int) ($validated['due_day'] ?? 5);
        $validated['security_deposit'] ??= 0;

        if (empty($validated['next_due_date'])) {
            $validated['next_due_date'] = Lease::nextDueDateFrom(Carbon::today(), $validated['due_day'])->format('Y-m-d');
        }

        Lease::create($validated);

        if ($request->input('redirect_to') === 'property') {
            return redirect()->route('properties.show', $property)->with('success', 'Contrato e inquilino asignados a la propiedad. / Lease and tenant assigned to the property.');
        }

        return redirect()->route('leases.index')->with('success', 'Contrato creado. / Lease created.');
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
        $tenants = Tenant::ownedBy($request->user())->orderBy('first_name')->get();

        return view('leases.edit', compact('lease', 'properties', 'tenants'));
    }

    public function update(Request $request, Lease $lease): RedirectResponse
    {
        $this->authorizeLease($request, $lease);

        $validated = $request->validate([
            'property_id' => ['required', 'exists:properties,id'],
            'tenant_id' => ['required', Rule::exists('tenants', 'id')->where('user_id', $request->user()->id)],
            'unit_number' => ['nullable', 'string', 'max:100'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'monthly_rent' => ['required', 'numeric', 'min:0'],
            'security_deposit' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', 'in:draft,active,expired,terminated'],
            'late_fee_type' => ['nullable', 'in:none,fixed,percentage,daily'],
            'late_fee_amount' => ['nullable', 'numeric', 'min:0'],
            'grace_period_days' => ['nullable', 'integer', 'min:0'],
            'late_fee_rules' => ['nullable', 'array'],
            'late_fee_rules.*.type' => ['nullable', 'in:none,fixed,percentage,daily'],
            'late_fee_rules.*.amount' => ['nullable', 'numeric', 'min:0'],
            'late_fee_rules.*.grace_period_days' => ['nullable', 'integer', 'min:0'],
            'due_day' => ['nullable', 'integer', 'min:1', 'max:31'],
            'next_due_date' => ['nullable', 'date'],
        ]);

        $property = Property::findOrFail($validated['property_id']);
        if ($property->user_id !== $request->user()->id) {
            abort(403);
        }

        $this->processLateFeeRules($validated, $request);

        if (array_key_exists('security_deposit', $validated)) {
            $validated['security_deposit'] ??= 0;
        }
        if (($validated['due_day'] ?? null) === null) {
            unset($validated['due_day']);
        }

        $lease->update($validated);

        return redirect()->route('leases.index')->with('success', 'Contrato actualizado. / Lease updated.');
    }

    public function destroy(Request $request, Lease $lease): RedirectResponse
    {
        $this->authorizeLease($request, $lease);
        $lease->delete();

        return redirect()->route('leases.index')->with('success', 'Contrato eliminado. / Lease deleted.');
    }

    private function processLateFeeRules(array &$validated, Request $request): void
    {
        $rawRules = $request->input('late_fee_rules');

        if (! empty($rawRules) && is_array($rawRules)) {
            $normalized = [];
            foreach ($rawRules as $rule) {
                if (! is_array($rule)) {
                    continue;
                }
                $type = in_array($rule['type'] ?? '', ['none', 'fixed', 'percentage', 'daily'], true)
                    ? $rule['type']
                    : 'none';

                $amount = ($type === 'none') ? null : (isset($rule['amount']) && is_numeric($rule['amount']) ? (float) $rule['amount'] : 0.0);
                $grace = isset($rule['grace_period_days']) && is_numeric($rule['grace_period_days']) ? max(0, (int) $rule['grace_period_days']) : 0;

                $normalized[] = [
                    'type' => $type,
                    'amount' => $amount,
                    'grace_period_days' => $grace,
                ];
            }

            if (! empty($normalized)) {
                $validated['late_fee_rules'] = $normalized;
                $validated['late_fee_type'] = $normalized[0]['type'];
                $validated['late_fee_amount'] = $normalized[0]['amount'];
                $validated['grace_period_days'] = $normalized[0]['grace_period_days'];

                return;
            }
        }

        $type = $validated['late_fee_type'] ?? 'none';
        $amount = ($type === 'none') ? null : (float) ($validated['late_fee_amount'] ?? 0);
        $grace = (int) ($validated['grace_period_days'] ?? 0);

        $validated['late_fee_rules'] = [
            [
                'type' => $type,
                'amount' => $amount,
                'grace_period_days' => $grace,
            ],
        ];
        $validated['late_fee_type'] = $type;
        $validated['late_fee_amount'] = $amount;
        $validated['grace_period_days'] = $grace;
    }

    private function authorizeLease(Request $request, Lease $lease): void
    {
        if ($lease->property->user_id !== $request->user()->id) {
            abort(403);
        }
    }
}
