<x-app-layout>
    <x-slot name="header"><div class="flex justify-between items-center"><h2 class="font-semibold text-xl">Leases</h2><a href="{{ route('leases.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">New Lease</a></div></x-slot>
    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if(session('success')) <div class="bg-green-100 border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div> @endif
        <div class="bg-white shadow sm:rounded-lg p-6">
            <table class="w-full text-sm"><thead><tr class="border-b"><th class="text-left py-2">Property</th><th class="text-left">Tenant</th><th class="text-left">Rent</th><th class="text-left">Period</th><th class="text-left">Late Fee</th><th class="text-left">Status</th><th></th></tr></thead><tbody>
            @forelse($leases as $l)<tr class="border-b"><td class="py-2">{{ $l->property->name ?? '-' }}</td><td>{{ $l->tenant->full_name ?? '-' }}</td><td>${{ number_format($l->monthly_rent,2) }}</td><td>{{ $l->start_date->format('m/d/Y') }} → {{ $l->end_date->format('m/d/Y') }}</td><td>@if($l->late_fee_type==='none') None @elseif($l->late_fee_type==='fixed') ${{ $l->late_fee_amount }} @else {{ $l->late_fee_amount }}% @endif</td><td>{{ $l->status }}</td><td class="flex gap-2 py-2"><a href="{{ route('leases.show', $l) }}" class="text-blue-600">View</a><a href="{{ route('leases.edit', $l) }}" class="text-gray-600">Edit</a><form method="POST" action="{{ route('leases.destroy', $l) }}" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="text-red-600">Delete</button></form></td></tr>@empty<tr><td colspan="7" class="py-4 text-center text-gray-500">No leases.</td></tr>@endforelse
            </tbody></table><div class="mt-4">{{ $leases->links() }}</div>
        </div>
    </div>
</x-app-layout>
