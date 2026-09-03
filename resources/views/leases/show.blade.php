<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl">Lease #{{ $lease->id }} — {{ $lease->property->name ?? '' }}</h2></x-slot>
    <div class="py-6 max-w-5xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow sm:rounded-lg p-6 mb-6">
            <p><strong>Property:</strong> {{ $lease->property->name }} — {{ $lease->property->address }}</p>
            <p><strong>Tenant:</strong> {{ $lease->tenant->full_name }} ({{ $lease->tenant->email }}) — Portal: <a href="{{ url('/tenant/'.$lease->tenant->access_token) }}" class="text-blue-600 text-xs">{{ url('/tenant/'.$lease->tenant->access_token) }}</a></p>
            <p><strong>Period:</strong> {{ $lease->start_date->format('m/d/Y') }} → {{ $lease->end_date->format('m/d/Y') }} | <strong>Rent:</strong> ${{ number_format($lease->monthly_rent,2) }} | <strong>Deposit:</strong> ${{ number_format($lease->security_deposit,2) }}</p>
            <p><strong>Late Fee:</strong> @if($lease->late_fee_type==='none') None @elseif($lease->late_fee_type==='fixed') ${{ $lease->late_fee_amount }} after {{ $lease->grace_period_days }}d @else {{ $lease->late_fee_amount }}% after {{ $lease->grace_period_days }}d @endif | <strong>Status:</strong> {{ $lease->status }}</p>
            <div class="flex gap-2 mt-4"><a href="{{ route('leases.edit', $lease) }}" class="bg-blue-600 text-white px-4 py-2 rounded">Edit</a><a href="{{ route('leases.index') }}" class="border px-4 py-2 rounded">Back</a></div>
        </div>
        <div class="grid md:grid-cols-3 gap-6">
            <div class="bg-white shadow sm:rounded-lg p-6"><h3 class="font-semibold mb-3">Payments</h3>@forelse($lease->payments as $p)<div class="border p-2 rounded mb-2 text-sm"><p>${{ number_format($p->amount,2) }} — {{ $p->status }} — Due {{ $p->due_date->format('m/d/Y') }}</p></div>@empty<p class="text-gray-500 text-sm">No payments.</p>@endforelse<a href="{{ route('payments.create') }}" class="text-blue-600 text-sm">+ Payment</a></div>
            <div class="bg-white shadow sm:rounded-lg p-6"><h3 class="font-semibold mb-3">Documents</h3>@forelse($lease->documents as $d)<div class="border p-2 rounded mb-2 text-sm"><p>{{ ucfirst($d->type) }} — {{ $d->created_at->format('m/d/Y') }}</p></div>@empty<p class="text-gray-500 text-sm">No docs.</p>@endforelse<a href="{{ route('documents.create') }}" class="text-blue-600 text-sm">Generate</a></div>
            <div class="bg-white shadow sm:rounded-lg p-6"><h3 class="font-semibold mb-3">Maintenance</h3>@forelse($lease->maintenanceRequests as $r)<div class="border p-2 rounded mb-2 text-sm"><p>{{ $r->title }} — {{ $r->status }}</p></div>@empty<p class="text-gray-500 text-sm">No requests.</p>@endforelse</div>
        </div>
    </div>
</x-app-layout>
