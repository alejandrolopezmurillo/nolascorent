<x-guest-layout>
    <div class="max-w-3xl mx-auto py-8 px-4">
        <h1 class="text-2xl font-bold mb-4">New Maintenance Request</h1>
        <form method="POST" action="{{ route('tenant.maintenance.store', $tenant->access_token) }}" class="bg-white shadow rounded p-6">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium">Property</label>
                <select name="property_id" class="w-full border rounded p-2 mt-1" required>
                    <option value="">Select property</option>
                    @foreach($leases as $lease)
                        <option value="{{ $lease->property->id }}">{{ $lease->property->name }} - {{ $lease->property->address }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium">Title</label>
                <input type="text" name="title" class="w-full border rounded p-2 mt-1" required>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium">Description</label>
                <textarea name="description" rows="4" class="w-full border rounded p-2 mt-1" required></textarea>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium">Priority</label>
                <select name="priority" class="w-full border rounded p-2 mt-1" required>
                    <option value="low">Low</option>
                    <option value="medium" selected>Medium</option>
                    <option value="high">High</option>
                    <option value="emergency">Emergency</option>
                </select>
            </div>
            <button class="bg-blue-600 text-white px-4 py-2 rounded">Submit</button>
            <a href="{{ route('tenant.maintenance.index', $tenant->access_token) }}" class="ml-2 border px-4 py-2 rounded">Cancel</a>
        </form>
    </div>
</x-guest-layout>
