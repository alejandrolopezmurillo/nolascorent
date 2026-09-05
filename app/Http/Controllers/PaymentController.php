<?php

namespace App\Http\Controllers;

use App\Models\Lease;
use App\Models\Payment;
use App\Services\LateFeeService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $payments = Payment::with(['lease.property', 'lease.tenant'])
            ->whereHas('lease.property', fn ($q) => $q->where('user_id', $request->user()->id))
            ->latest()
            ->paginate(20);

        $totalCollected = Payment::whereHas('lease.property', fn ($q) => $q->where('user_id', $request->user()->id))
            ->where('status', 'paid')
            ->sum('amount');

        $totalPending = Payment::whereHas('lease.property', fn ($q) => $q->where('user_id', $request->user()->id))
            ->whereIn('status', ['pending', 'overdue'])
            ->sum('amount');

        $totalLateFees = Payment::whereHas('lease.property', fn ($q) => $q->where('user_id', $request->user()->id))
            ->sum('late_fee_applied');

        return view('payments.index', compact('payments', 'totalCollected', 'totalPending', 'totalLateFees'));
    }

    public function create(Request $request): View
    {
        $leases = Lease::with(['property', 'tenant'])
            ->whereHas('property', fn ($q) => $q->where('user_id', $request->user()->id))
            ->get();

        return view('payments.create', compact('leases'));
    }

    public function store(Request $request, LateFeeService $lateFeeService): RedirectResponse
    {
        $validated = $request->validate([
            'lease_id' => ['required', 'exists:leases,id'],
            'amount' => ['required', 'numeric', 'min:0'],
            'due_date' => ['required', 'date'],
            'payment_date' => ['nullable', 'date'],
            'status' => ['required', 'in:pending,paid,partial,overdue'],
            'method' => ['nullable', 'string', 'max:50'],
            'notes' => ['nullable', 'string'],
        ]);

        $lease = Lease::with('property')->findOrFail($validated['lease_id']);
        if ($lease->property->user_id !== $request->user()->id) {
            abort(403);
        }

        $payment = Payment::create($validated);

        // Auto calculate late fee if payment is paid and late
        if ($validated['status'] === 'paid' && ! empty($validated['payment_date'])) {
            $lateFee = $lateFeeService->calculate($lease, Carbon::parse($validated['due_date']), Carbon::parse($validated['payment_date']));
            if ($lateFee > 0) {
                $payment->late_fee_applied = $lateFee;
                $payment->save();
            }
        } elseif ($validated['status'] === 'pending' && Carbon::parse($validated['due_date'])->isPast()) {
            $lateFee = $lateFeeService->calculate($lease, Carbon::parse($validated['due_date']), now());
            $payment->late_fee_applied = $lateFee;
            if ($lateFee > 0) {
                $payment->status = 'overdue';
            }
            $payment->save();
        }

        return redirect()->route('payments.index')->with('success', 'Payment recorded.');
    }

    public function show(Request $request, Payment $payment): View
    {
        if ($payment->lease->property->user_id !== $request->user()->id) {
            abort(403);
        }

        return view('payments.show', compact('payment'));
    }

    public function edit(Request $request, Payment $payment): View
    {
        if ($payment->lease->property->user_id !== $request->user()->id) {
            abort(403);
        }
        $leases = Lease::with(['property', 'tenant'])
            ->whereHas('property', fn ($q) => $q->where('user_id', $request->user()->id))
            ->get();

        return view('payments.edit', compact('payment', 'leases'));
    }

    public function update(Request $request, Payment $payment, LateFeeService $lateFeeService): RedirectResponse
    {
        if ($payment->lease->property->user_id !== $request->user()->id) {
            abort(403);
        }

        $validated = $request->validate([
            'lease_id' => ['required', 'exists:leases,id'],
            'amount' => ['required', 'numeric', 'min:0'],
            'due_date' => ['required', 'date'],
            'payment_date' => ['nullable', 'date'],
            'status' => ['required', 'in:pending,paid,partial,overdue'],
            'method' => ['nullable', 'string', 'max:50'],
            'notes' => ['nullable', 'string'],
        ]);

        $payment->update($validated);

        // Recalculate late fee
        $lease = $payment->lease;
        if ($payment->payment_date) {
            $fee = $lateFeeService->calculate($lease, Carbon::parse($payment->due_date), Carbon::parse($payment->payment_date));
            $payment->late_fee_applied = $fee;
            $payment->save();
        }

        return redirect()->route('payments.index')->with('success', 'Payment updated.');
    }

    public function destroy(Request $request, Payment $payment): RedirectResponse
    {
        if ($payment->lease->property->user_id !== $request->user()->id) {
            abort(403);
        }

        $payment->delete();

        return redirect()->route('payments.index')->with('success', 'Payment deleted.');
    }

    public function generateMonthlyCharges(Request $request, LateFeeService $lateFeeService): RedirectResponse
    {
        $year = (int) $request->input('year', Carbon::now()->year);
        $month = (int) $request->input('month', Carbon::now()->month);
        $dueDay = (int) $request->input('due_day', 5);

        $dueDate = Carbon::create($year, $month, $dueDay)->startOfDay();
        $today = Carbon::today();

        $leases = Lease::with(['property', 'tenant'])
            ->whereHas('property', fn ($q) => $q->where('user_id', $request->user()->id))
            ->where('status', 'active')
            ->get();

        $generated = 0;
        foreach ($leases as $lease) {
            $exists = Payment::where('lease_id', $lease->id)
                ->whereYear('due_date', $year)
                ->whereMonth('due_date', $month)
                ->exists();

            if ($exists) {
                continue;
            }

            $payment = Payment::create([
                'lease_id' => $lease->id,
                'amount' => $lease->monthly_rent,
                'due_date' => $dueDate->format('Y-m-d'),
                'status' => 'pending',
                'late_fee_applied' => 0.00,
                'notes' => 'Cobro mensual automático - Mes '.$dueDate->translatedFormat('F Y'),
            ]);

            if ($today->greaterThan($dueDate)) {
                $fee = $lateFeeService->calculate($lease, $dueDate, $today);
                if ($fee > 0) {
                    $payment->late_fee_applied = $fee;
                    $payment->status = 'overdue';
                    $payment->save();
                }
            }

            $lease->next_due_date = $dueDate->copy()->addMonth()->day($dueDay)->format('Y-m-d');
            $lease->save();

            $generated++;
        }

        return redirect()->back()->with('success', "Se generaron exitosamente {$generated} cobros de renta para este mes con vencimiento el día {$dueDay}.");
    }
}
