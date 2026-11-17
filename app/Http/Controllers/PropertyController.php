<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\Tenant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PropertyController extends Controller
{
    public function index(Request $request): View
    {
        $properties = Property::where('user_id', $request->user()->id)
            ->with(['leases' => fn ($query) => $query->whereIn('status', ['active', 'draft'])->with('tenant')->orderBy('unit_number')])
            ->latest()
            ->paginate(15);

        return view('properties.index', compact('properties'));
    }

    public function create(): View
    {
        return view('properties.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'state' => ['required', 'string', 'max:255'],
            'zip' => ['required', 'string', 'max:20'],
            'property_type' => ['required', 'in:apartment,house,condo,commercial,multifamily,other'],
            'bedrooms' => ['nullable', 'integer', 'min:0'],
            'bathrooms' => ['nullable', 'integer', 'min:0'],
            'monthly_rent' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'status' => ['required', 'in:available,occupied,maintenance'],
        ]);

        $validated['user_id'] = $request->user()->id;

        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')->store('properties', 'public');
        }
        unset($validated['image']);

        Property::create($validated);

        return redirect()->route('properties.index')->with('success', 'Propiedad creada. / Property created.');
    }

    public function show(Request $request, Property $property): View
    {
        $this->authorizeProperty($request, $property);

        $property->load([
            'leases.tenant',
            'leases.payments',
            'maintenanceRequests',
            'expenses' => fn ($q) => $q->orderBy('expense_date', 'desc')->orderBy('id', 'desc'),
        ]);
        $tenants = Tenant::ownedBy($request->user())->orderBy('first_name')->get();

        return view('properties.show', compact('property', 'tenants'));
    }

    public function edit(Request $request, Property $property): View
    {
        $this->authorizeProperty($request, $property);

        return view('properties.edit', compact('property'));
    }

    public function update(Request $request, Property $property): RedirectResponse
    {
        $this->authorizeProperty($request, $property);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'state' => ['required', 'string', 'max:255'],
            'zip' => ['required', 'string', 'max:20'],
            'property_type' => ['required', 'in:apartment,house,condo,commercial,multifamily,other'],
            'bedrooms' => ['nullable', 'integer', 'min:0'],
            'bathrooms' => ['nullable', 'integer', 'min:0'],
            'monthly_rent' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'remove_image' => ['nullable', 'boolean'],
            'status' => ['required', 'in:available,occupied,maintenance'],
        ]);

        if ($request->boolean('remove_image')) {
            if ($property->image_path && Storage::disk('public')->exists($property->image_path)) {
                Storage::disk('public')->delete($property->image_path);
            }
            $validated['image_path'] = null;
        } elseif ($request->hasFile('image')) {
            if ($property->image_path && Storage::disk('public')->exists($property->image_path)) {
                Storage::disk('public')->delete($property->image_path);
            }
            $validated['image_path'] = $request->file('image')->store('properties', 'public');
        }

        unset($validated['image'], $validated['remove_image']);

        $property->update($validated);

        return redirect()->route('properties.index')->with('success', 'Propiedad actualizada. / Property updated.');
    }

    public function destroy(Request $request, Property $property): RedirectResponse
    {
        $this->authorizeProperty($request, $property);

        if ($property->image_path && Storage::disk('public')->exists($property->image_path)) {
            Storage::disk('public')->delete($property->image_path);
        }

        $property->delete();

        return redirect()->route('properties.index')->with('success', 'Propiedad eliminada. / Property deleted.');
    }

    private function authorizeProperty(Request $request, Property $property): void
    {
        if ($property->user_id !== $request->user()->id) {
            abort(403);
        }
    }
}
