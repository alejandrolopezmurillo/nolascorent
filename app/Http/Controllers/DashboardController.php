<?php

namespace App\Http\Controllers;

use App\Mail\DashboardEmailNotification;
use App\Models\Document;
use App\Models\Expense;
use App\Models\Lease;
use App\Models\MaintenanceRequest;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Report;
use App\Models\Tenant;
use App\Services\BalanceCalculator;
use App\Services\LateFeeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request, BalanceCalculator $calculator, LateFeeService $lateFeeService): View
    {
        $user = $request->user();
        $lateFeeService->syncDuePayments($user->id);

        $properties = Property::where('user_id', $user->id);
        $totalProperties = (clone $properties)->count();
        $occupied = (clone $properties)->where('status', 'occupied')->count();
        $available = (clone $properties)->where('status', 'available')->count();

        $leases = Lease::whereHas('property', fn ($q) => $q->where('user_id', $user->id));
        $activeLeases = (clone $leases)->where('status', 'active')->count();

        $tenants = Tenant::whereHas('leases.property', fn ($q) => $q->where('user_id', $user->id))->count();
        $tenantsList = Tenant::whereHas('leases.property', fn ($q) => $q->where('user_id', $user->id))
            ->with(['leases' => fn ($q) => $q->where('status', 'active')->with('property')])
            ->orderBy('first_name')
            ->get();

        $payments = Payment::whereHas('lease.property', fn ($q) => $q->where('user_id', $user->id));
        $overduePayments = (clone $payments)->where('status', 'overdue')->count();
        $pendingPayments = (clone $payments)->where('status', 'pending')->count();
        $totalCollected = (float) (clone $payments)->where('status', 'paid')->sum('amount');

        $recentPayments = (clone $payments)->with(['lease.property', 'lease.tenant'])->latest()->take(6)->get();
        $recentLeases = (clone $leases)->with(['property', 'tenant'])->latest()->take(5)->get();

        $maintenance = MaintenanceRequest::whereHas('property', fn ($q) => $q->where('user_id', $user->id));
        $openMaintenance = (clone $maintenance)->whereIn('status', ['open', 'in_progress'])->count();
        $recentMaintenance = (clone $maintenance)->with(['property', 'tenant'])->latest()->take(4)->get();

        // Calculate total balance across active leases
        $activeLeaseModels = (clone $leases)->with('payments')->where('status', 'active')->get();
        $totalBalance = (float) $activeLeaseModels->sum(fn ($lease) => $calculator->balance($lease));
        $totalDue = (float) $activeLeaseModels->sum(fn ($lease) => $calculator->totalDue($lease));
        $monthlyRevenueExpected = (float) $activeLeaseModels->sum('monthly_rent');

        $expenses = Expense::whereHas('property', fn ($q) => $q->where('user_id', $user->id));
        $totalExpenses = (float) (clone $expenses)->sum('amount');
        $expensesCount = (clone $expenses)->count();

        $documents = Document::whereHas('lease.property', fn ($q) => $q->where('user_id', $user->id));
        $documentsCount = (clone $documents)->count();

        $reportsCount = Report::where('user_id', $user->id)->count();

        return view('dashboard', compact(
            'totalProperties',
            'occupied',
            'available',
            'activeLeases',
            'tenants',
            'tenantsList',
            'overduePayments',
            'pendingPayments',
            'totalCollected',
            'recentPayments',
            'recentLeases',
            'openMaintenance',
            'recentMaintenance',
            'totalBalance',
            'totalDue',
            'monthlyRevenueExpected',
            'totalExpenses',
            'expensesCount',
            'documentsCount',
            'reportsCount'
        ));
    }

    public function sendEmail(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'recipient_email' => ['required', 'email', 'max:255'],
            'recipient_name' => ['nullable', 'string', 'max:150'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
            'template_type' => ['nullable', 'string', 'in:reminder,overdue,past_due,lease,maintenance,general'],
        ]);

        $user = $request->user();

        $emailData = [
            'recipient_name' => $validated['recipient_name'] ?: 'Estimado(a) Arrendatario(a)',
            'recipient_email' => $validated['recipient_email'],
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'sender_name' => $user->name,
            'sender_email' => $user->email,
            'template_type' => $validated['template_type'] ?? 'general',
        ];

        Mail::to($validated['recipient_email'])->send(new DashboardEmailNotification($emailData));

        return redirect()->route('dashboard')->with('success', 'Correo electrónico enviado exitosamente a '.$validated['recipient_email'].'.');
    }
}
