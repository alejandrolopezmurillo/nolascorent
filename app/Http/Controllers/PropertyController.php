<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PropertyController extends Controller
{
    public function index(Request $request): View
    {
        $properties = Property::where('user_id', $request->user()->id)->latest()->paginate(15);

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
            'property_type' => ['required', 'in:apartment,house,condo,commercial,other'],
            'bedrooms' => ['nullable', 'integer', 'min:0'],
            'bathrooms' => ['nullable', 'integer', 'min:0'],
            'monthly_rent' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:available,occupied,maintenance'],
        ]);

        $validated['user_id'] = $request->user()->id;
        Property::create($validated);

        return redirect()->route('properties.index')->with('success', 'Property created.');
    }

    public function show(Request $request, Property $property): View
    {
        $this->authorizeProperty($request, $property);

        $property->load(['leases.tenant', 'maintenanceRequests']);

        return view('properties.show', compact('property'));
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
            'property_type' => ['required', 'in:apartment,house,condo,commercial,other'],
            'bedrooms' => ['nullable', 'integer', 'min:0'],
            'bathrooms' => ['nullable', 'integer', 'min:0'],
            'monthly_rent' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:available,occupied,maintenance'],
        ]);

        $property->update($validated);

        return redirect()->route('properties.index')->with('success', 'Property updated.');
    }

    public function destroy(Request $request, Property $property): RedirectResponse
    {
        $this->authorizeProperty($request, $property);

        $property->delete();

        return redirect()->route('properties.index')->with('success', 'Property deleted.');
    }

    private function authorizeProperty(Request $request, Property $property): void
    {
        if ($property->user_id !== $request->user()->id) {
            abort(403);
        }
    }
}
