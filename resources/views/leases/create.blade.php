<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl">New Lease</h2></x-slot>
    <div class="py-6 max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow sm:rounded-lg p-6">
            <form method="POST" action="{{ route('leases.store') }}">@csrf
                <div class="grid md:grid-cols-2 gap-4">
                    <div><label class="block text-sm font-medium">Property</label><select name="property_id" class="w-full border rounded p-2 mt-1" required><option value="">Select</option>@foreach($properties as $p)<option value="{{ $p->id }}">{{ $p->name }} - {{ $p->address }}</option>@endforeach</select></div>
                    <div><label class="block text-sm font-medium">Tenant</label><select name="tenant_id" class="w-full border rounded p-2 mt-1" required><option value="">Select</option>@foreach($tenants as $t)<option value="{{ $t->id }}">{{ $t->full_name }} ({{ $t->email }})</option>@endforeach</select></div>
                    <div><label class="block text-sm font-medium">Start Date</label><input type="date" name="start_date" value="{{ old('start_date') }}" class="w-full border rounded p-2 mt-1" required></div>
                    <div><label class="block text-sm font-medium">End Date</label><input type="date" name="end_date" value="{{ old('end_date') }}" class="w-full border rounded p-2 mt-1" required></div>
                    <div><label class="block text-sm font-medium">Monthly Rent</label><input type="number" step="0.01" name="monthly_rent" value="{{ old('monthly_rent') }}" class="w-full border rounded p-2 mt-1" required></div>
                    <div><label class="block text-sm font-medium">Security Deposit</label><input type="number" step="0.01" name="security_deposit" value="{{ old('security_deposit',0) }}" class="w-full border rounded p-2 mt-1"></div>
                    <div><label class="block text-sm font-medium">Status</label><select name="status" class="w-full border rounded p-2 mt-1"><option value="active">Active</option><option value="draft">Draft</option><option value="expired">Expired</option><option value="terminated">Terminated</option></select></div>
                    <div><label class="block text-sm font-medium">Next Due Date</label><input type="date" name="next_due_date" value="{{ old('next_due_date') }}" class="w-full border rounded p-2 mt-1"></div>
                    <div><label class="block text-sm font-medium">Late Fee Type</label><select name="late_fee_type" class="w-full border rounded p-2 mt-1"><option value="none">None</option><option value="fixed">Fixed</option><option value="percentage">Percentage</option></select></div>
                    <div><label class="block text-sm font-medium">Late Fee Amount</label><input type="number" step="0.01" name="late_fee_amount" value="{{ old('late_fee_amount') }}" class="w-full border rounded p-2 mt-1" placeholder="e.g. 50 or 5"></div>
                    <div><label class="block text-sm font-medium">Grace Period (days)</label><input type="number" name="grace_period_days" value="{{ old('grace_period_days',3) }}" class="w-full border rounded p-2 mt-1" required></div>
                </div>
                <div class="flex justify-end gap-2 mt-6"><a href="{{ route('leases.index') }}" class="px-4 py-2 border rounded">Cancel</a><button class="bg-blue-600 text-white px-4 py-2 rounded">Create</button></div>
            </form>
        </div>
    </div>
</x-app-layout>
