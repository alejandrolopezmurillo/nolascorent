<x-guest-layout>
    <div class="max-w-5xl mx-auto py-8 px-4">
        <div class="bg-white shadow rounded p-6 mb-6">
            <h1 class="text-3xl font-bold">Welcome, {{ $tenant->full_name }}</h1>
            <p class="text-gray-600">{{ $tenant->email }} · {{ $tenant->phone }}</p>
            <p class="text-sm text-gray-500 mt-2">Secure portal link — do not share. Bookmarks: {{ url('/tenant/'.$tenant->access_token) }}</p>
        </div>

        @foreach($leasesWithBalance as $lease)
            <div class="bg-white shadow rounded p-6 mb-6">
                <h2 class="text-xl font-semibold mb-2">{{ $lease->property->name }} — {{ $lease->property->address }}, {{ $lease->property->city }}</h2>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm mb-4">
                    <div><span class="font-semibold">Rent:</span> ${{ number_format($lease->monthly_rent,2) }}/mo</div>
                    <div><span class="font-semibold">Period:</span> {{ $lease->start_date->format('m/d/Y') }} → {{ $lease->end_date->format('m/d/Y') }}</div>
                    <div><span class="font-semibold">Status:</span> <span class="px-2 py-1 bg-green-100 rounded">{{ $lease->status }}</span></div>
                    <div><span class="font-semibold">Late Fee:</span>
                        @if($lease->late_fee_type === 'none') None
                        @elseif($lease->late_fee_type === 'fixed') ${{ $lease->late_fee_amount }} after {{ $lease->grace_period_days }}d
                        @else {{ $lease->late_fee_amount }}% after {{ $lease->grace_period_days }}d
                        @endif
                    </div>
                </div>
                <div class="grid grid-cols-3 gap-4 text-center bg-gray-50 p-4 rounded mb-4">
                    <div><p class="text-sm text-gray-600">Total Due</p><p class="text-lg font-bold">${{ number_format($lease->totalDue,2) }}</p></div>
                    <div><p class="text-sm text-gray-600">Total Paid</p><p class="text-lg font-bold text-green-600">${{ number_format($lease->totalPaid,2) }}</p></div>
                    <div><p class="text-sm text-gray-600">Balance</p><p class="text-lg font-bold {{ $lease->balance > 0 ? 'text-red-600' : 'text-green-600' }}">${{ number_format($lease->balance,2) }}</p></div>
                </div>

                <h3 class="font-semibold mt-4">Payments</h3>
                <table class="w-full text-sm mt-2">
                    <thead><tr class="border-b"><th class="text-left py-1">Due Date</th><th class="text-left">Amount</th><th class="text-left">Status</th><th class="text-left">Late Fee</th></tr></thead>
                    <tbody>
                    @forelse($lease->payments as $pay)
                        <tr class="border-b"><td class="py-1">{{ $pay->due_date->format('m/d/Y') }}</td><td>${{ number_format($pay->amount,2) }}</td><td>{{ $pay->status }}</td><td>${{ number_format($pay->late_fee_applied,2) }}</td></tr>
                    @empty
                        <tr><td colspan="4" class="py-2 text-center text-gray-500">No payments recorded.</td></tr>
                    @endforelse
                    </tbody>
                </table>

                <h3 class="font-semibold mt-4">Documents</h3>
                <ul class="list-disc list-inside text-sm">
                    @forelse($lease->documents as $doc)
                        <li>{{ ucfirst($doc->type) }} — {{ $doc->created_at->format('m/d/Y') }} — {{ $doc->file_path }}</li>
                    @empty
                        <li class="text-gray-500">No documents.</li>
                    @endforelse
                </ul>
            </div>
        @endforeach

        <div class="bg-white shadow rounded p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-semibold">Recent Maintenance Requests</h3>
                <a href="{{ route('tenant.maintenance.index', $tenant->access_token) }}" class="text-blue-600 text-sm">View all →</a>
            </div>
            <table class="w-full text-sm">
                <thead><tr class="border-b"><th class="text-left py-1">Title</th><th>Property</th><th>Status</th><th>Date</th></tr></thead>
                <tbody>
                @forelse($maintenanceRequests as $req)
                    <tr class="border-b"><td class="py-1">{{ $req->title }}</td><td>{{ $req->property->name }}</td><td>{{ $req->status }}</td><td>{{ $req->created_at->format('m/d/Y') }}</td></tr>
                @empty
                    <tr><td colspan="4" class="py-2 text-center text-gray-500">No requests.</td></tr>
                @endforelse
                </tbody>
            </table>
            <a href="{{ route('tenant.maintenance.create', $tenant->access_token) }}" class="bg-blue-600 text-white px-4 py-2 rounded mt-4 inline-block">Request Maintenance</a>
        </div>
    </div>
</x-guest-layout>
