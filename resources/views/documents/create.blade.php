<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Generate Document</h2>
    </x-slot>
    <div class="py-6 max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">
            <form method="POST" action="{{ route('documents.store') }}">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium">Lease</label>
                    <select name="lease_id" class="w-full border rounded p-2 mt-1" required>
                        <option value="">Select lease</option>
                        @foreach($leases as $lease)
                            <option value="{{ $lease->id }}">{{ $lease->property->name }} - {{ $lease->tenant->full_name }} (#{{ $lease->id }})</option>
                        @endforeach
                    </select>
                    @error('lease_id') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium">Type</label>
                    <select name="type" class="w-full border rounded p-2 mt-1" required>
                        <option value="lease">Lease</option>
                        <option value="addendum">Addendum</option>
                        <option value="notice">Notice</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium">Notes / Content (optional)</label>
                    <textarea name="data[notes]" rows="4" class="w-full border rounded p-2 mt-1" placeholder="Additional terms or message"></textarea>
                </div>
                <div class="flex justify-end gap-2">
                    <a href="{{ route('documents.index') }}" class="px-4 py-2 border rounded">Cancel</a>
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Generate PDF</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
