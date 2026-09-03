<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl">Payment #{{ $payment->id }}</h2></x-slot>
    <div class="py-6 max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow sm:rounded-lg p-6">
            <p><strong>Lease:</strong> #{{ $payment->lease_id }} — {{ $payment->lease->property->name ?? '' }} / {{ $payment->lease->tenant->full_name ?? '' }}</p>
            <p><strong>Amount:</strong> ${{ number_format($payment->amount,2) }} | <strong>Status:</strong> {{ $payment->status }} | <strong>Late Fee:</strong> ${{ number_format($payment->late_fee_applied,2) }}</p>
            <p><strong>Due:</strong> {{ $payment->due_date->format('m/d/Y') }} | <strong>Paid:</strong> {{ $payment->payment_date?->format('m/d/Y') ?? '-' }}</p>
            <p><strong>Method:</strong> {{ $payment->method }}</p>
            <p class="mt-2">{{ $payment->notes }}</p>
            <div class="flex gap-2 mt-4"><a href="{{ route('payments.edit', $payment) }}" class="bg-blue-600 text-white px-4 py-2 rounded">Edit</a><a href="{{ route('payments.index') }}" class="border px-4 py-2 rounded">Back</a></div>
        </div>
    </div>
</x-app-layout>
