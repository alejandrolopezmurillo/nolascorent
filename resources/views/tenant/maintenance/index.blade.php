<x-guest-layout>
    <div class="max-w-4xl mx-auto py-8 px-4">
        <h1 class="text-2xl font-bold mb-2">Maintenance — {{ $tenant->full_name }}</h1>
        <p class="text-gray-600 mb-4">Portal: {{ url('/tenant/'.$tenant->access_token) }}</p>
        @if(session('success')) <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div> @endif
        <a href="{{ route('tenant.maintenance.create', $tenant->access_token) }}" class="bg-blue-600 text-white px-4 py-2 rounded mb-4 inline-block">New Request</a>
        <div class="bg-white shadow rounded p-4">
            <table class="w-full text-sm">
                <thead><tr class="border-b"><th class="text-left py-2">Title</th><th>Property</th><th>Priority</th><th>Status</th><th></th></tr></thead>
                <tbody>
                @forelse($requests as $req)
                    <tr class="border-b">
                        <td class="py-2">{{ $req->title }}</td>
                        <td>{{ $req->property->name ?? '-' }}</td>
                        <td>{{ $req->priority }}</td>
                        <td>{{ $req->status }}</td>
                        <td><a href="{{ route('tenant.maintenance.show', [$tenant->access_token, $req]) }}" class="text-blue-600">View</a></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-4 text-center text-gray-500">No requests.</td></tr>
                @endforelse
                </tbody>
            </table>
            <div class="mt-4">{{ $requests->links() }}</div>
        </div>
        <a href="{{ route('tenant.portal', $tenant->access_token) }}" class="text-blue-600 mt-4 inline-block">← Back to Portal</a>
    </div>
</x-guest-layout>
