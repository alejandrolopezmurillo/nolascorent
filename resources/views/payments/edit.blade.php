<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl">Edit Payment #{{ $payment->id }}</h2></x-slot>
    <div class="py-6 max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow sm:rounded-lg p-6">
            <form method="POST" action="{{ route('payments.update', $payment) }}">@csrf @method('PUT')
                <div class="grid md:grid-cols-2 gap-4">
                    <div><label class="block text-sm font-medium">Lease</label><select name="lease_id" class="w-full border rounded p-2 mt-1" required>@foreach($leases as $l)<option value="{{ $l->id }}" @selected($payment->lease_id==$l->id)>{{ $l->property->name }} - {{ $l->tenant->full_name }}</option>@endforeach</select></div>
                    <div><label class="block text-sm font-medium">Amount</label><input type="number" step="0.01" name="amount" value="{{ old('amount', $payment->amount) }}" class="w-full border rounded p-2 mt-1" required></div>
                    <div><label class="block text-sm font-medium">Due Date</label><input type="date" name="due_date" value="{{ old('due_date', $payment->due_date->format('Y-m-d')) }}" class="w-full border rounded p-2 mt-1" required></div>
                    <div><label class="block text-sm font-medium">Payment Date</label><input type="date" name="payment_date" value="{{ old('payment_date', $payment->payment_date?->format('Y-m-d')) }}" class="w-full border rounded p-2 mt-1"></div>
                    <div><label class="block text-sm font-medium">Status</label><select name="status" class="w-full border rounded p-2 mt-1"><option value="pending" @selected($payment->status==='pending')>Pending</option><option value="paid" @selected($payment->status==='paid')>Paid</option><option value="partial" @selected($payment->status==='partial')>Partial</option><option value="overdue" @selected($payment->status==='overdue')>Overdue</option></select></div>
                    <div><label class="block text-sm font-medium">Method</label><input name="method" value="{{ old('method', $payment->method) }}" class="w-full border rounded p-2 mt-1"></div>
                    <div class="md:col-span-2"><label class="block text-sm font-medium">Notes</label><textarea name="notes" rows="3" class="w-full border rounded p-2 mt-1">{{ old('notes', $payment->notes) }}</textarea></div>
                </div>
                <div class="flex justify-end gap-2 mt-6"><a href="{{ route('payments.index') }}" class="px-4 py-2 border rounded">Cancel</a><button class="bg-blue-600 text-white px-4 py-2 rounded">Update</button></div>
            </form>
        </div>
    </div>
</x-app-layout>
