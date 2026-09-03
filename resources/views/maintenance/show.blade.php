<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">{{ $maintenanceRequest->title }}</h2>
    </x-slot>
    <div class="py-6 max-w-4xl mx-auto sm:px-6 lg:px-8">
        @if(session('success')) <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div> @endif
        <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">
            <p><strong>Property:</strong> {{ $maintenanceRequest->property->name }} - {{ $maintenanceRequest->property->address }}</p>
            <p><strong>Tenant:</strong> {{ $maintenanceRequest->tenant->full_name }} ({{ $maintenanceRequest->tenant->email }})</p>
            <p><strong>Priority:</strong> {{ $maintenanceRequest->priority }}</p>
            <p><strong>Status:</strong> {{ $maintenanceRequest->status }}</p>
            <p class="mt-4">{{ $maintenanceRequest->description }}</p>

            <form method="POST" action="{{ route('maintenance.update', $maintenanceRequest) }}" class="mt-6">
                @csrf @method('PATCH')
                <label class="block text-sm font-medium">Update Status</label>
                <select name="status" class="border rounded p-2 mt-1">
                    @foreach(['open','in_progress','completed','closed'] as $s)
                        <option value="{{ $s }}" @selected($maintenanceRequest->status === $s)>{{ ucfirst(str_replace('_',' ',$s)) }}</option>
                    @endforeach
                </select>
                <button class="bg-blue-600 text-white px-4 py-2 rounded ml-2">Update</button>
            </form>
            <form method="POST" action="{{ route('maintenance.destroy', $maintenanceRequest) }}" class="mt-4" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="text-red-600">Delete Request</button></form>
        </div>
    </div>
</x-app-layout>
