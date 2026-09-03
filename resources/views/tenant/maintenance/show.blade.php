<x-guest-layout>
    <div class="max-w-3xl mx-auto py-8 px-4">
        <h1 class="text-2xl font-bold mb-4">{{ $maintenanceRequest->title }}</h1>
        <div class="bg-white shadow rounded p-6">
            <p><strong>Property:</strong> {{ $maintenanceRequest->property->name }}</p>
            <p><strong>Priority:</strong> {{ $maintenanceRequest->priority }}</p>
            <p><strong>Status:</strong> {{ $maintenanceRequest->status }}</p>
            <p class="mt-4">{{ $maintenanceRequest->description }}</p>
            <p class="text-sm text-gray-500 mt-4">Created: {{ $maintenanceRequest->created_at->format('m/d/Y H:i') }}</p>
            <a href="{{ route('tenant.maintenance.index', $tenant->access_token) }}" class="text-blue-600 mt-4 inline-block">← Back</a>
        </div>
    </div>
</x-guest-layout>
