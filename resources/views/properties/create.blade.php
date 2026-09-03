<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl">New Property</h2></x-slot>
    <div class="py-6 max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow sm:rounded-lg p-6">
            <form method="POST" action="{{ route('properties.store') }}">@csrf
                <div class="grid md:grid-cols-2 gap-4">
                    <div><label class="block text-sm font-medium">Name</label><input name="name" value="{{ old('name') }}" class="w-full border rounded p-2 mt-1" required>@error('name')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror</div>
                    <div><label class="block text-sm font-medium">Property Type</label><select name="property_type" class="w-full border rounded p-2 mt-1"><option value="apartment">Apartment</option><option value="house">House</option><option value="condo">Condo</option><option value="commercial">Commercial</option><option value="other">Other</option></select></div>
                    <div class="md:col-span-2"><label class="block text-sm font-medium">Address</label><input name="address" value="{{ old('address') }}" class="w-full border rounded p-2 mt-1" required></div>
                    <div><label class="block text-sm font-medium">City</label><input name="city" value="{{ old('city') }}" class="w-full border rounded p-2 mt-1" required></div>
                    <div><label class="block text-sm font-medium">State</label><input name="state" value="{{ old('state') }}" class="w-full border rounded p-2 mt-1" required></div>
                    <div><label class="block text-sm font-medium">Zip</label><input name="zip" value="{{ old('zip') }}" class="w-full border rounded p-2 mt-1" required></div>
                    <div><label class="block text-sm font-medium">Monthly Rent</label><input type="number" step="0.01" name="monthly_rent" value="{{ old('monthly_rent') }}" class="w-full border rounded p-2 mt-1" required></div>
                    <div><label class="block text-sm font-medium">Bedrooms</label><input type="number" name="bedrooms" value="{{ old('bedrooms') }}" class="w-full border rounded p-2 mt-1"></div>
                    <div><label class="block text-sm font-medium">Bathrooms</label><input type="number" name="bathrooms" value="{{ old('bathrooms') }}" class="w-full border rounded p-2 mt-1"></div>
                    <div><label class="block text-sm font-medium">Status</label><select name="status" class="w-full border rounded p-2 mt-1"><option value="available">Available</option><option value="occupied">Occupied</option><option value="maintenance">Maintenance</option></select></div>
                    <div class="md:col-span-2"><label class="block text-sm font-medium">Description</label><textarea name="description" rows="3" class="w-full border rounded p-2 mt-1">{{ old('description') }}</textarea></div>
                </div>
                <div class="flex justify-end gap-2 mt-6"><a href="{{ route('properties.index') }}" class="px-4 py-2 border rounded">Cancel</a><button class="bg-blue-600 text-white px-4 py-2 rounded">Create</button></div>
            </form>
        </div>
    </div>
</x-app-layout>
