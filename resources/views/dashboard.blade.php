<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Dashboard — Nolascorent
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- KPIs -->
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4 mb-6">
                <div class="bg-white dark:bg-gray-800 p-4 rounded shadow">
                    <p class="text-sm text-gray-500">Properties</p>
                    <p class="text-2xl font-bold">{{ $totalProperties }}</p>
                    <p class="text-xs text-gray-400">{{ $occupied }} occupied · {{ $available }} available</p>
                </div>
                <div class="bg-white dark:bg-gray-800 p-4 rounded shadow">
                    <p class="text-sm text-gray-500">Active Leases</p>
                    <p class="text-2xl font-bold">{{ $activeLeases }}</p>
                </div>
                <div class="bg-white dark:bg-gray-800 p-4 rounded shadow">
                    <p class="text-sm text-gray-500">Tenants</p>
                    <p class="text-2xl font-bold">{{ $tenants }}</p>
                </div>
                <div class="bg-white dark:bg-gray-800 p-4 rounded shadow">
                    <p class="text-sm text-gray-500">Overdue</p>
                    <p class="text-2xl font-bold text-red-600">{{ $overduePayments }}</p>
                </div>
                <div class="bg-white dark:bg-gray-800 p-4 rounded shadow">
                    <p class="text-sm text-gray-500">Pending</p>
                    <p class="text-2xl font-bold text-yellow-600">{{ $pendingPayments }}</p>
                </div>
                <div class="bg-white dark:bg-gray-800 p-4 rounded shadow">
                    <p class="text-sm text-gray-500">Total Balance</p>
                    <p class="text-2xl font-bold {{ $totalBalance>0 ? 'text-red-600':'text-green-600' }}">${{ number_format($totalBalance,2) }}</p>
                    <p class="text-xs text-gray-400">Due: ${{ number_format($totalDue,2) }}</p>
                </div>
            </div>

            <!-- Quick actions -->
            <div class="flex flex-wrap gap-2 mb-6">
                <a href="{{ route('properties.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">+ Property</a>
                <a href="{{ route('tenants.create') }}" class="bg-green-600 text-white px-4 py-2 rounded">+ Tenant</a>
                <a href="{{ route('leases.create') }}" class="bg-purple-600 text-white px-4 py-2 rounded">+ Lease</a>
                <a href="{{ route('payments.create') }}" class="bg-orange-600 text-white px-4 py-2 rounded">+ Payment</a>
                <a href="{{ route('documents.create') }}" class="bg-gray-800 text-white px-4 py-2 rounded">Generate Doc</a>
            </div>

            <div class="grid md:grid-cols-2 gap-6">
                <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg p-6">
                    <h3 class="font-semibold mb-3">Recent Payments</h3>
                    <table class="w-full text-sm">
                        <thead><tr class="border-b"><th class="text-left py-1">Lease</th><th class="text-left">Amount</th><th class="text-left">Status</th><th class="text-left">Due</th></tr></thead>
                        <tbody>
                        @forelse($recentPayments as $p)
                            <tr class="border-b"><td class="py-1">#{{ $p->lease_id }} {{ $p->lease->property->name ?? '' }}</td><td>${{ number_format($p->amount,2) }}</td><td><span class="px-2 py-1 rounded text-xs {{ $p->status==='paid'?'bg-green-100':'bg-yellow-100' }}">{{ $p->status }}</span></td><td>{{ $p->due_date->format('m/d/Y') }}</td></tr>
                        @empty
                            <tr><td colspan="4" class="py-2 text-center text-gray-500">No payments.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg p-6">
                    <h3 class="font-semibold mb-3">Recent Leases</h3>
                    <table class="w-full text-sm">
                        <thead><tr class="border-b"><th class="text-left py-1">Property</th><th class="text-left">Tenant</th><th class="text-left">Rent</th><th class="text-left">Status</th></tr></thead>
                        <tbody>
                        @forelse($recentLeases as $l)
                            <tr class="border-b"><td class="py-1">{{ $l->property->name ?? '-' }}</td><td>{{ $l->tenant->full_name ?? '-' }}</td><td>${{ number_format($l->monthly_rent,2) }}</td><td>{{ $l->status }}</td></tr>
                        @empty
                            <tr><td colspan="4" class="py-2 text-center text-gray-500">No leases.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
