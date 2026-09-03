<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl">New Payment</h2></x-slot>
    <div class="py-6 max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow sm:rounded-lg p-6">
            <form method="POST" action="{{ route('payments.store') }}">@csrf
                <div class="grid md:grid-cols-2 gap-4">
                    <div><label class="block text-sm font-medium">Lease</label><select name="lease_id" class="w-full border rounded p-2 mt-1" required><option value="">Select</option>@foreach($leases as $l)<option value="{{ $l->id }}">{{ $l->property->name }} - {{ $l->tenant->full_name }} (#{{ $l->id }})</option>@endforeach</select></div>
                    <div><label class="block text-sm font-medium">Amount</label><input type="number" step="0.01" name="amount" value="{{ old('amount') }}" class="w-full border rounded p-2 mt-1" required></div>
                    <div><label class="block text-sm font-medium">Due Date</label><input type="date" name="due_date" value="{{ old('due_date') }}" class="w-full border rounded p-2 mt-1" required></div>
                    <div><label class="block text-sm font-medium">Payment Date</label><input type="date" name="payment_date" value="{{ old('payment_date') }}" class="w-full border rounded p-2 mt-1"></div>
                    <div><label class="block text-sm font-medium">Status</label><select name="status" class="w-full border rounded p-2 mt-1"><option value="pending">Pending</option><option value="paid">Paid</option><option value="partial">Partial</option><option value="overdue">Overdue</option></select></div>
                    <div><label class="block text-sm font-medium">Method</label><input name="method" value="{{ old('method') }}" placeholder="cash, transfer..." class="w-full border rounded p-2 mt-1"></div>
                    <div class="md:col-span-2"><label class="block text-sm font-medium">Notes</label><textarea name="notes" rows="3" class="w-full border rounded p-2 mt-1">{{ old('notes') }}</textarea></div>
                </div>
                <p class="text-xs text-gray-500 mt-2">Late fee will be calculated automatically per lease configuration.</p>
                <div class="flex justify-end gap-2 mt-6"><a href="{{ route('payments.index') }}" class="px-4 py-2 border rounded">Cancel</a><button class="bg-blue-600 text-white px-4 py-2 rounded">Create</button></div>
            </form>
        </div>
    </div>
</x-app-layout>
