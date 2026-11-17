<?php

namespace App\Http\Controllers;

use App\Models\Lease;
use App\Models\Payment;
use App\Models\User;
use App\Notifications\Channels\WhatsAppChannel;
use App\Notifications\PastDueNotification;
use App\Notifications\PaymentReceivedNotification;
use App\Notifications\RentDueNotification;
use App\Services\LateFeeService;
use App\Services\QrCodeService;
use App\Services\ReceiptService;
use App\Services\TenantAccountSummary;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Notification;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;

class PaymentController extends Controller
{
    public function index(Request $request, LateFeeService $lateFeeService): View
    {
        $lateFeeService->syncDuePayments($request->user()->id);

        $payments = Payment::with(['lease.property', 'lease.tenant'])
            ->whereHas('lease.property', fn ($q) => $q->where('user_id', $request->user()->id))
            ->latest()
            ->paginate(20);

        $totalCollected = (float) (Payment::whereHas('lease.property', fn ($q) => $q->where('user_id', $request->user()->id))
            ->where('status', 'paid')
            ->selectRaw('SUM(amount + COALESCE(late_fee_applied, 0)) as total')
            ->value('total') ?? 0);

        $totalPending = (float) (Payment::whereHas('lease.property', fn ($q) => $q->where('user_id', $request->user()->id))
            ->whereIn('status', ['pending', 'overdue'])
            ->selectRaw('SUM(amount + COALESCE(late_fee_applied, 0)) as total')
            ->value('total') ?? 0);

        $totalLateFees = (float) (Payment::whereHas('lease.property', fn ($q) => $q->where('user_id', $request->user()->id))
            ->sum('late_fee_applied') ?? 0);

        $overduePaymentsCount = Payment::whereHas('lease.property', fn ($q) => $q->where('user_id', $request->user()->id))
            ->where('status', 'overdue')
            ->count();

        return view('payments.index', compact('payments', 'totalCollected', 'totalPending', 'totalLateFees', 'overduePaymentsCount'));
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
            'due_date' => ['nullable', 'date'],
            'due_day' => ['nullable', 'integer', 'min:1', 'max:31'],
            'due_month' => ['nullable', 'integer', 'min:1', 'max:12'],
            'due_year' => ['nullable', 'integer', 'min:2020', 'max:2050'],
            'payment_date' => ['nullable', 'date'],
            'status' => ['required', 'in:pending,paid,partial,overdue'],
            'method' => ['nullable', 'string', 'max:50'],
            'notes' => ['nullable', 'string'],
            'late_fee_applied' => ['nullable', 'numeric', 'min:0'],
        ]);

        $lease = Lease::with('property')->findOrFail($validated['lease_id']);
        if ($lease->property->user_id !== $request->user()->id) {
            abort(403);
        }

        if (empty($validated['due_date'])) {
            $year = (int) ($validated['due_year'] ?? Carbon::now()->year);
            $month = (int) ($validated['due_month'] ?? Carbon::now()->month);
            $dueDay = (int) ($validated['due_day'] ?? $lease->due_day ?? 5);
            $validated['due_date'] = Lease::dueDateFor($year, $month, $dueDay)->format('Y-m-d');
        }
        unset($validated['due_day'], $validated['due_month'], $validated['due_year']);

        $validated['late_fee_applied'] ??= 0;
        if ($validated['status'] === 'paid' && empty($validated['payment_date'])) {
            $validated['payment_date'] = Carbon::today()->format('Y-m-d');
        }

        $payment = Payment::create($validated);

        // Auto calculate late fee if payment is paid, overdue, or due_date has arrived/passed
        $effectivePaymentDate = ($validated['status'] === 'paid' && ! empty($validated['payment_date']))
            ? Carbon::parse($validated['payment_date'])
            : Carbon::now();

        $providedLateFee = (float) $validated['late_fee_applied'];

        $lateFee = $providedLateFee > 0
            ? $providedLateFee
            : $lateFeeService->calculate($lease, Carbon::parse($validated['due_date']), $effectivePaymentDate);

        if ($lateFee > 0) {
            $payment->late_fee_applied = $lateFee;
            if ($validated['status'] === 'pending') {
                $payment->status = 'overdue';
            }
            $payment->save();
        }

        // Generate bilingual receipt PDF with QR code
        app(ReceiptService::class)->generate($payment, true);

        if ($payment->status === 'paid') {
            return redirect()->route('payments.index')->with('success', $this->receiptOnPaid($request->user(), $payment, 'Pago registrado.'));
        }

        return redirect()->route('payments.index')->with('success', 'Payment recorded.');
    }

    public function show(Request $request, Payment $payment): View
    {
        if ($payment->lease->property->user_id !== $request->user()->id) {
            abort(403);
        }

        $payment->loadMissing(['lease.property.user', 'lease.tenant']);
        $verificationUrl = QrCodeService::verificationUrl($payment);
        $qrDataUri = QrCodeService::dataUri($verificationUrl, 160, 1);

        return view('payments.show', compact('payment', 'verificationUrl', 'qrDataUri'));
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

        $newLease = Lease::with('property')->findOrFail($validated['lease_id']);
        if ($newLease->property->user_id !== $request->user()->id) {
            abort(403);
        }

        $wasAlreadyPaid = $payment->status === 'paid';

        if ($validated['status'] === 'paid' && empty($validated['payment_date'])) {
            $validated['payment_date'] = Carbon::today()->format('Y-m-d');
        }

        $payment->update($validated);
        $payment->load('lease');

        // Recalculate late fee
        $lease = $payment->lease;
        $effectiveDate = ! empty($payment->payment_date) ? Carbon::parse($payment->payment_date) : Carbon::now();
        $fee = $lateFeeService->calculate($lease, Carbon::parse($payment->due_date), $effectiveDate);
        $payment->late_fee_applied = $fee;
        if ($fee > 0 && $payment->status === 'pending') {
            $payment->status = 'overdue';
        }
        $payment->save();

        // Regenerate bilingual receipt with QR
        app(ReceiptService::class)->generate($payment, true);

        if (! $wasAlreadyPaid && $payment->status === 'paid') {
            return redirect()->route('payments.index')->with('success', $this->receiptOnPaid($request->user(), $payment, 'Pago actualizado.'));
        }

        return redirect()->route('payments.index')->with('success', 'Payment updated.');
    }

    /**
     * Send the receipt by email and WhatsApp when the landlord uses automatic delivery, and say what happened.
     */
    private function receiptOnPaid(User $landlord, Payment $payment, string $prefix): string
    {
        if (! $landlord->sendsReceiptsAutomatically()) {
            return $prefix.' Modo manual: la factura no se envió. Use "Enviar factura" cuando quiera enviarla al inquilino.';
        }

        $channels = $this->sendReceipt($payment);

        return $channels === []
            ? $prefix.' No se envió la factura: el inquilino no tiene correo ni WhatsApp registrados.'
            : $prefix.' Factura enviada automáticamente por '.implode(' y ', $channels).'.';
    }

    /**
     * Send the tenant the receipt for this payment and whether anything is still owed.
     *
     * @return list<string> the channels it went out on, as shown to the landlord
     */
    private function sendReceipt(Payment $payment): array
    {
        $lease = Lease::with(['property', 'tenant', 'payments'])->find($payment->lease_id);
        $tenant = $lease?->tenant;

        if (! $tenant) {
            return [];
        }

        $notification = new PaymentReceivedNotification(
            $lease,
            $payment,
            app(TenantAccountSummary::class)->outstandingBalance($lease),
        );
        $channels = $notification->via($tenant);

        $tenant->notify($notification);

        return array_values(array_filter([
            in_array('mail', $channels, true) ? 'correo ('.$tenant->email.')' : null,
            in_array(WhatsAppChannel::class, $channels, true) && $tenant->routeNotificationForWhatsapp() ? 'WhatsApp' : null,
        ]));
    }

    /**
     * Send (or resend) the receipt of a paid payment on demand. This is how receipts go out in manual mode.
     */
    public function sendReceiptNow(Request $request, Payment $payment): RedirectResponse
    {
        if ($payment->lease->property->user_id !== $request->user()->id) {
            abort(403);
        }

        if ($payment->status !== 'paid') {
            return back()->with('error', 'Solo se puede enviar la factura de un pago marcado como pagado.');
        }

        app(ReceiptService::class)->generate($payment, true);
        $channels = $this->sendReceipt($payment);

        return $channels === []
            ? back()->with('error', 'No se envió la factura: el inquilino no tiene correo ni WhatsApp registrados.')
            : back()->with('success', 'Factura enviada por '.implode(' y ', $channels).'.');
    }

    /**
     * Choose whether receipts go out automatically when a payment is recorded as paid, or only with the send button.
     */
    public function updateReceiptDelivery(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'receipt_delivery' => ['required', 'in:'.User::RECEIPT_DELIVERY_AUTOMATIC.','.User::RECEIPT_DELIVERY_MANUAL],
        ]);

        $request->user()->forceFill(['receipt_delivery' => $validated['receipt_delivery']])->save();

        return back()->with('success', $validated['receipt_delivery'] === User::RECEIPT_DELIVERY_AUTOMATIC
            ? 'Modo automático activado: la factura se enviará por correo y WhatsApp al registrar cada pago.'
            : 'Modo manual activado: envíe cada factura con el botón "Enviar factura".');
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
        $validated = $request->validate([
            'year' => ['nullable', 'integer', 'between:2020,2050'],
            'month' => ['nullable', 'integer', 'between:1,12'],
            'due_day' => ['nullable', 'integer', 'between:1,31'],
        ]);

        $year = (int) ($validated['year'] ?? Carbon::now()->year);
        $month = (int) ($validated['month'] ?? Carbon::now()->month);
        $dueDay = (int) ($validated['due_day'] ?? 5);

        $today = Carbon::today();

        $leases = Lease::with(['property', 'tenant'])
            ->whereHas('property', fn ($q) => $q->where('user_id', $request->user()->id))
            ->where('status', 'active')
            ->get();

        $generated = 0;
        foreach ($leases as $lease) {
            if (! $lease->coversMonth($year, $month)) {
                continue;
            }

            $leaseDueDay = (int) ($request->filled('due_day') ? $dueDay : ($lease->due_day ?: $dueDay));
            $leaseDueDate = Lease::dueDateFor($year, $month, $leaseDueDay);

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
                'due_date' => $leaseDueDate->format('Y-m-d'),
                'status' => 'pending',
                'late_fee_applied' => 0.00,
                'notes' => 'Cobro mensual automático - Mes '.$leaseDueDate->translatedFormat('F Y'),
            ]);

            if ($today->greaterThanOrEqualTo($leaseDueDate)) {
                $fee = $lateFeeService->calculate($lease, $leaseDueDate, $today);
                if ($fee > 0) {
                    $payment->late_fee_applied = $fee;
                    $payment->status = 'overdue';
                    $payment->save();
                }
            }

            $nextMonth = $leaseDueDate->copy()->addMonthNoOverflow();
            $lease->next_due_date = Lease::dueDateFor($nextMonth->year, $nextMonth->month, $leaseDueDay)->format('Y-m-d');
            $lease->save();

            // Generate receipt with QR for newly created payment
            app(ReceiptService::class)->generate($payment, true);

            $generated++;
        }

        return redirect()->back()->with('success', "Se generaron exitosamente {$generated} cobros de renta para este mes.");
    }

    public function downloadReceipt(Request $request, Payment $payment, ReceiptService $receiptService): BinaryFileResponse|Response
    {
        $isLandlord = $request->user() && $payment->lease->property->user_id === $request->user()->id;
        $hasValidSig = hash_equals($payment->verificationHash(), (string) $request->query('sig'));

        if (! $isLandlord && ! $hasValidSig) {
            abort(403, 'No tienes autorización para acceder a este recibo.');
        }

        return $receiptService->download($payment, true);
    }

    public function verifyReceipt(Request $request, Payment $payment): View
    {
        if (! hash_equals($payment->verificationHash(), (string) $request->query('sig'))) {
            abort(403, 'Firma de verificación inválida.');
        }

        $payment->loadMissing(['lease.property.user', 'lease.tenant']);

        return view('payments.verify', compact('payment'));
    }

    public function sendReminders(Request $request): RedirectResponse
    {
        Artisan::call('rent:send-reminders', ['--days' => 7, '--user' => $request->user()->id]);

        return redirect()->back()->with('success', 'Recordatorios automáticos de renta Nolasco Rent procesados y enviados exitosamente (Notificaciones de "Se aproxima el pago" y "No ha pagado").');
    }

    public function sendPaymentReminder(Request $request, Payment $payment): RedirectResponse
    {
        if ($payment->lease->property->user_id !== $request->user()->id) {
            abort(403, 'No autorizado.');
        }

        $tenant = $payment->lease->tenant;
        if (! $tenant) {
            return redirect()->back()->with('error', 'El contrato asociado no posee inquilino registrado.');
        }

        $today = Carbon::today();
        $isOverdue = ($payment->status === 'overdue' || ($payment->status === 'pending' && $payment->due_date < $today));

        $adminEmail = config('mail.admin_address', 'Adelanolasco30@gmail.com');
        $landlord = $payment->lease->property?->landlord;

        if ($isOverdue) {
            $tenant->notify(new PastDueNotification($payment->lease, $payment));
            if ($landlord) {
                try {
                    $landlord->notify(new PastDueNotification($payment->lease, $payment));
                } catch (\Throwable $e) {
                    // Safe fallback if landlord mail throws
                }
            }
            if ($adminEmail && (! $landlord || strcasecmp((string) $landlord->email, (string) $adminEmail) !== 0)) {
                try {
                    $masterAdmin = User::where('email', $adminEmail)->first();
                    if ($masterAdmin) {
                        $masterAdmin->notify(new PastDueNotification($payment->lease, $payment));
                    } else {
                        Notification::route('mail', $adminEmail)
                            ->notify(new PastDueNotification($payment->lease, $payment));
                    }
                } catch (\Throwable $e) {
                    // Safe fallback
                }
            }
            $msg = "Aviso de 'No ha pagado' (Vencido) enviado exitosamente a {$tenant->full_name} ({$tenant->email}).";
        } else {
            $tenant->notify(new RentDueNotification($payment->lease));
            if ($landlord) {
                try {
                    $landlord->notify(new RentDueNotification($payment->lease));
                } catch (\Throwable $e) {
                    // Safe fallback if landlord mail throws
                }
            }
            if ($adminEmail && (! $landlord || strcasecmp((string) $landlord->email, (string) $adminEmail) !== 0)) {
                try {
                    $masterAdmin = User::where('email', $adminEmail)->first();
                    if ($masterAdmin) {
                        $masterAdmin->notify(new RentDueNotification($payment->lease));
                    } else {
                        Notification::route('mail', $adminEmail)
                            ->notify(new RentDueNotification($payment->lease));
                    }
                } catch (\Throwable $e) {
                    // Safe fallback
                }
            }
            $msg = "Recordatorio de 'Se aproxima el pago' enviado exitosamente a {$tenant->full_name} ({$tenant->email}).";
        }

        return redirect()->back()->with('success', $msg);
    }
}
