<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl">Edit Tenant — {{ $tenant->full_name }}</h2></x-slot>
    <div class="py-6 max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow sm:rounded-lg p-6">
            <form method="POST" action="{{ route('tenants.update', $tenant) }}">@csrf @method('PUT')
                <div class="grid md:grid-cols-2 gap-4">
                    <div><label class="block text-sm font-medium">First Name</label><input name="first_name" value="{{ old('first_name', $tenant->first_name) }}" class="w-full border rounded p-2 mt-1" required></div>
                    <div><label class="block text-sm font-medium">Last Name</label><input name="last_name" value="{{ old('last_name', $tenant->last_name) }}" class="w-full border rounded p-2 mt-1" required></div>
                    <div><label class="block text-sm font-medium">Email</label><input type="email" name="email" value="{{ old('email', $tenant->email) }}" class="w-full border rounded p-2 mt-1" required></div>
                    <div><label class="block text-sm font-medium">Phone</label><input name="phone" value="{{ old('phone', $tenant->phone) }}" class="w-full border rounded p-2 mt-1"></div>
                </div>
                <div class="flex justify-end gap-2 mt-6"><a href="{{ route('tenants.index') }}" class="px-4 py-2 border rounded">Cancel</a><button class="bg-blue-600 text-white px-4 py-2 rounded">Update</button></div>
            </form>
        </div>
    </div>
</x-app-layout>
