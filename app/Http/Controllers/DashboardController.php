<?php

namespace App\Http\Controllers;

use App\Models\Lease;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Tenant;
use App\Services\BalanceCalculator;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request, BalanceCalculator $calculator): View
    {
        $user = $request->user();

        $properties = Property::where('user_id', $user->id);
        $totalProperties = (clone $properties)->count();
        $occupied = (clone $properties)->where('status', 'occupied')->count();
        $available = (clone $properties)->where('status', 'available')->count();

        $leases = Lease::whereHas('property', fn ($q) => $q->where('user_id', $user->id));
        $activeLeases = (clone $leases)->where('status', 'active')->count();

        $tenants = Tenant::whereHas('leases.property', fn ($q) => $q->where('user_id', $user->id))->count();

        $payments = Payment::whereHas('lease.property', fn ($q) => $q->where('user_id', $user->id));
        $overduePayments = (clone $payments)->where('status', 'overdue')->count();
        $pendingPayments = (clone $payments)->where('status', 'pending')->count();

        $recentPayments = (clone $payments)->with(['lease.property', 'lease.tenant'])->latest()->take(5)->get();
        $recentLeases = (clone $leases)->with(['property', 'tenant'])->latest()->take(5)->get();

        // Calculate total balance across active leases
        $activeLeaseModels = (clone $leases)->with('payments')->where('status', 'active')->get();
        $totalBalance = $activeLeaseModels->sum(fn ($lease) => $calculator->balance($lease));
        $totalDue = $activeLeaseModels->sum(fn ($lease) => $calculator->totalDue($lease));

        return view('dashboard', compact(
            'totalProperties',
            'occupied',
            'available',
            'activeLeases',
            'tenants',
            'overduePayments',
            'pendingPayments',
            'recentPayments',
            'recentLeases',
            'totalBalance',
            'totalDue'
        ));
    }
}
