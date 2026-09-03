<x-app-layout>
    <x-slot name="header"><div class="flex justify-between items-center"><h2 class="font-semibold text-xl">Tenants</h2><a href="{{ route('tenants.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">New Tenant</a></div></x-slot>
    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if(session('success')) <div class="bg-green-100 border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div> @endif
        <div class="bg-white shadow sm:rounded-lg p-6">
            <table class="w-full text-sm"><thead><tr class="border-b"><th class="text-left py-2">Name</th><th class="text-left">Email</th><th class="text-left">Phone</th><th class="text-left">Portal</th><th></th></tr></thead><tbody>
            @forelse($tenants as $t)<tr class="border-b"><td class="py-2">{{ $t->full_name }}</td><td>{{ $t->email }}</td><td>{{ $t->phone }}</td><td><a href="{{ url('/tenant/'.$t->access_token) }}" class="text-blue-600 text-xs break-all">{{ url('/tenant/'.$t->access_token) }}</a></td><td class="flex gap-2 py-2"><a href="{{ route('tenants.show', $t) }}" class="text-blue-600">View</a><a href="{{ route('tenants.edit', $t) }}" class="text-gray-600">Edit</a><form method="POST" action="{{ route('tenants.destroy', $t) }}" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="text-red-600">Delete</button></form></td></tr>@empty<tr><td colspan="5" class="py-4 text-center text-gray-500">No tenants.</td></tr>@endforelse
            </tbody></table><div class="mt-4">{{ $tenants->links() }}</div>
        </div>
    </div>
</x-app-layout>
