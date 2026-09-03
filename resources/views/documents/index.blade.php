<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Documents</h2>
            <a href="{{ route('documents.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Generate Document</a>
        </div>
    </x-slot>
    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if(session('success')) <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div> @endif
        <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg overflow-hidden">
            <div class="p-6">
                <table class="w-full text-sm">
                    <thead><tr class="border-b"><th class="text-left py-2">Type</th><th class="text-left">Lease</th><th class="text-left">Property</th><th class="text-left">Tenant</th><th class="text-left">Date</th><th></th></tr></thead>
                    <tbody>
                    @forelse($documents as $doc)
                        <tr class="border-b hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="py-2 capitalize">{{ $doc->type }}</td>
                            <td>#{{ $doc->lease_id }}</td>
                            <td>{{ $doc->lease->property->name ?? '-' }}</td>
                            <td>{{ $doc->lease->tenant->full_name ?? '-' }}</td>
                            <td>{{ $doc->created_at->format('m/d/Y') }}</td>
                            <td class="flex gap-2 py-2">
                                <a href="{{ route('documents.download', $doc) }}" class="text-blue-600 hover:underline">Download</a>
                                <form method="POST" action="{{ route('documents.destroy', $doc) }}" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="text-red-600">Delete</button></form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-4 text-center text-gray-500">No documents yet.</td></tr>
                    @endforelse
                    </tbody>
                </table>
                <div class="mt-4">{{ $documents->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
