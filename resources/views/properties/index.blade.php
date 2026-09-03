<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl">Properties</h2>
            <a href="{{ route('properties.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">New Property</a>
        </div>
    </x-slot>
    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if(session('success')) <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div> @endif
        <div class="bg-white shadow sm:rounded-lg p-6">
            <table class="w-full text-sm">
                <thead><tr class="border-b"><th class="text-left py-2">Name</th><th class="text-left">Address</th><th class="text-left">Type</th><th class="text-left">Rent</th><th class="text-left">Status</th><th></th></tr></thead>
                <tbody>
                @forelse($properties as $p)
                    <tr class="border-b">
                        <td class="py-2">{{ $p->name }}</td>
                        <td>{{ $p->address }}, {{ $p->city }}</td>
                        <td>{{ $p->property_type }}</td>
                        <td>${{ number_format($p->monthly_rent,2) }}</td>
                        <td>{{ $p->status }}</td>
                        <td class="flex gap-2 py-2"><a href="{{ route('properties.show', $p) }}" class="text-blue-600">View</a><a href="{{ route('properties.edit', $p) }}" class="text-gray-600">Edit</a>
                            <form method="POST" action="{{ route('properties.destroy', $p) }}" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="text-red-600">Delete</button></form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-4 text-center text-gray-500">No properties.</td></tr>
                @endforelse
                </tbody>
            </table>
            <div class="mt-4">{{ $properties->links() }}</div>
        </div>
    </div>
</x-app-layout>
