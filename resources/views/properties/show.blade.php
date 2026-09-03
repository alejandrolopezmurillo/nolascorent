<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl">{{ $property->name }} — {{ $property->address }}</h2></x-slot>
    <div class="py-6 max-w-5xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow sm:rounded-lg p-6 mb-6">
            <p><strong>Type:</strong> {{ $property->property_type }} | <strong>Bed/Bath:</strong> {{ $property->bedrooms }}/{{ $property->bathrooms }} | <strong>Rent:</strong> ${{ number_format($property->monthly_rent,2) }} | <strong>Status:</strong> {{ $property->status }}</p>
            <p class="mt-2">{{ $property->description }}</p>
            <p class="text-sm text-gray-500 mt-2">{{ $property->address }}, {{ $property->city }}, {{ $property->state }} {{ $property->zip }}</p>
            <div class="flex gap-2 mt-4"><a href="{{ route('properties.edit', $property) }}" class="bg-blue-600 text-white px-4 py-2 rounded">Edit</a><a href="{{ route('properties.index') }}" class="border px-4 py-2 rounded">Back</a></div>
        </div>
        <div class="grid md:grid-cols-2 gap-6">
            <div class="bg-white shadow sm:rounded-lg p-6">
                <h3 class="font-semibold mb-3">Leases</h3>
                @forelse($property->leases as $lease)
                    <div class="border p-3 rounded mb-2"><p><strong>Tenant:</strong> {{ $lease->tenant->full_name }} — {{ $lease->status }}</p><p class="text-sm">Rent: ${{ number_format($lease->monthly_rent,2) }} | {{ $lease->start_date->format('m/d/Y') }} → {{ $lease->end_date->format('m/d/Y') }}</p><a href="{{ route('leases.show', $lease) }}" class="text-blue-600 text-sm">View Lease</a></div>
                @empty
                    <p class="text-gray-500 text-sm">No leases.</p>
                @endforelse
            </div>
            <div class="bg-white shadow sm:rounded-lg p-6">
                <h3 class="font-semibold mb-3">Maintenance</h3>
                @forelse($property->maintenanceRequests as $req)
                    <div class="border p-3 rounded mb-2"><p><strong>{{ $req->title }}</strong> — {{ $req->status }} ({{ $req->priority }})</p><p class="text-sm">{{ $req->description }}</p></div>
                @empty
                    <p class="text-gray-500 text-sm">No requests.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
