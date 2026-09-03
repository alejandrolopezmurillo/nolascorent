<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Maintenance Requests</h2>
    </x-slot>
    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if(session('success')) <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div> @endif
        <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">
            <table class="w-full text-sm">
                <thead><tr class="border-b"><th class="text-left py-2">Title</th><th>Property</th><th>Tenant</th><th>Priority</th><th>Status</th><th>Date</th><th></th></tr></thead>
                <tbody>
                @forelse($requests as $req)
                    <tr class="border-b">
                        <td class="py-2">{{ $req->title }}</td>
                        <td>{{ $req->property->name ?? '-' }}</td>
                        <td>{{ $req->tenant->full_name ?? '-' }}</td>
                        <td><span class="px-2 py-1 rounded text-xs bg-gray-100">{{ $req->priority }}</span></td>
                        <td>{{ $req->status }}</td>
                        <td>{{ $req->created_at->format('m/d/Y') }}</td>
                        <td class="flex gap-2">
                            <a href="{{ route('maintenance.show', $req) }}" class="text-blue-600">View</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="py-4 text-center text-gray-500">No requests.</td></tr>
                @endforelse
                </tbody>
            </table>
            <div class="mt-4">{{ $requests->links() }}</div>
        </div>
    </div>
</x-app-layout>
