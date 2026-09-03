<x-app-layout>
    <x-slot name="header"><div class="flex justify-between items-center"><h2 class="font-semibold text-xl">Payments</h2><a href="{{ route('payments.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">New Payment</a></div></x-slot>
    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if(session('success')) <div class="bg-green-100 border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div> @endif
        <div class="bg-white shadow sm:rounded-lg p-6">
            <table class="w-full text-sm"><thead><tr class="border-b"><th class="text-left py-2">Lease</th><th class="text-left">Amount</th><th class="text-left">Due</th><th class="text-left">Paid</th><th class="text-left">Late Fee</th><th class="text-left">Status</th><th></th></tr></thead><tbody>
            @forelse($payments as $p)<tr class="border-b"><td class="py-2">#{{ $p->lease_id }} {{ $p->lease->property->name ?? '' }}</td><td>${{ number_format($p->amount,2) }}</td><td>{{ $p->due_date->format('m/d/Y') }}</td><td>{{ $p->payment_date?->format('m/d/Y') ?? '-' }}</td><td>${{ number_format($p->late_fee_applied,2) }}</td><td><span class="px-2 py-1 rounded text-xs {{ $p->status==='paid'?'bg-green-100':($p->status==='overdue'?'bg-red-100':'bg-yellow-100') }}">{{ $p->status }}</span></td><td class="flex gap-2 py-2"><a href="{{ route('payments.show', $p) }}" class="text-blue-600">View</a><a href="{{ route('payments.edit', $p) }}" class="text-gray-600">Edit</a><form method="POST" action="{{ route('payments.destroy', $p) }}" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="text-red-600">Delete</button></form></td></tr>@empty<tr><td colspan="7" class="py-4 text-center text-gray-500">No payments.</td></tr>@endforelse
            </tbody></table><div class="mt-4">{{ $payments->links() }}</div>
        </div>
    </div>
</x-app-layout>
