<?php

namespace App\Http\Controllers;

use App\Models\Lease;
use App\Models\Payment;
use App\Models\PaymentInstallment;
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
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;

class PaymentController extends Controller
{
    public function index(Request $request, LateFeeService $lateFeeService): View
    {
        $lateFeeService->syncDuePayments($request->user()->id);

        $payments = Payment::with(['lease.property', 'lease.tenant', 'installments'])
            ->whereHas('lease.property', fn ($q) => $q->where('user_id', $request->user()->id))
            ->latest()
            ->paginate(20);

        $allPayments = Payment::with('installments')
            ->whereHas('lease.property', fn ($q) => $q->where('user_id', $request->user()->id))
            ->get(['id', 'amount', 'late_fee_applied', 'status']);

        $totalCollected = round($allPayments->sum(fn (Payment $payment): float => $payment->amountPaid()), 2);
        $totalPending = round($allPayments->whereIn('status', ['pending', 'overdue', 'partial'])->sum(fn (Payment $payment): float => $payment->balanceDue()), 2);

        $totalLateFees = (float) (Payment::whereHas('lease.property', fn ($q) => $q->where('user_id', $request->user()->id))
            ->sum('late_fee_applied') ?? 0);

        $overduePaymentsCount = Payment::whereHas('lease.property', fn ($q) => $q->where('user_id', $request->user()->id))
            ->where('status', 'overdue')
            ->count();

        return view('payments.index', compact('payments', 'totalCollected', 'totalPending', 'totalLateFees', 'overduePaymentsCount'));
    }

    public function create(Request $request, LateFeeService $lateFeeService): View
    {
        $lateFeeService->syncDuePayments($request->user()->id);

        $leases = Lease::with(['property', 'tenant'])
            ->whereHas('property', fn ($q) => $q->where('user_id', $request->user()->id))
            ->orderByRaw("CASE WHEN status = 'active' THEN 0 ELSE 1 END")
            ->get();

        $openCharges = Payment::with('installments')
            ->whereIn('lease_id', $leases->pluck('id'))
            ->whereIn('status', ['pending', 'partial', 'overdue'])
            ->orderBy('due_date')
            ->get()
            ->groupBy('lease_id');

        $selectedLeaseId = (int) $request->query('lease_id', 0);

        return view('payments.create', compact('leases', 'openCharges', 'selectedLeaseId'));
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
            ...$this->installmentRules('installments.*.'),
            'installments' => ['nullable', 'array', 'max:50'],
        ]);

        $installments = $this->filledInstallments($validated['installments'] ?? []);
        unset($validated['installments']);

        $lease = Lease::with('property')->findOrFail($validated['lease_id']);
        if ($lease->property->user_id !== $request->user()->id) {
            abort(403);
        }

        // Paying an existing charge: only the money received is recorded.
        if ($request->filled('payment_id')) {
            $charge = Payment::where('lease_id', $lease->id)->findOrFail((int) $request->input('payment_id'));

            if ($installments->isEmpty()) {
                return back()->withInput()->withErrors(['installments' => 'Agregue al menos un pago con su monto. / Add at least one payment with its amount.']);
            }

            return $this->addMoneyToCharge($request->user(), $charge, $installments, ['status' => 'partial', 'notes' => $validated['notes'] ?? null]);
        }

        if (empty($validated['due_date'])) {
            $year = (int) ($validated['due_year'] ?? Carbon::now()->year);
            $month = (int) ($validated['due_month'] ?? Carbon::now()->month);
            $dueDay = (int) ($validated['due_day'] ?? $lease->due_day ?? 5);
            $validated['due_date'] = Lease::dueDateFor($year, $month, $dueDay)->format('Y-m-d');
        }
        unset($validated['due_day'], $validated['due_month'], $validated['due_year']);

        // Payments always count toward the lease's own due date for that month (e.g. the 6th), never a typed day.
        if ($installments->isNotEmpty() && $lease->due_day) {
            $month = Carbon::parse($validated['due_date']);
            $validated['due_date'] = Lease::dueDateFor($month->year, $month->month, (int) $lease->due_day)->format('Y-m-d');
        }

        $validated['late_fee_applied'] ??= 0;
        $isFullyPaid = $validated['status'] === 'paid';

        if ($isFullyPaid && empty($validated['payment_date'])) {
            $validated['payment_date'] = Carbon::today()->format('Y-m-d');
        }

        // Money for a month that already has a charge goes onto that charge, so it adds up instead of duplicating it.
        if ($installments->isNotEmpty() || $isFullyPaid) {
            $dueDate = Carbon::parse($validated['due_date']);
            $existing = Payment::where('lease_id', $lease->id)
                ->whereYear('due_date', $dueDate->year)
                ->whereMonth('due_date', $dueDate->month)
                ->oldest('id')
                ->first();

            if ($existing) {
                return $this->addMoneyToCharge($request->user(), $existing, $installments, $validated);
            }
        }

        if ($installments->isNotEmpty()) {
            $validated['status'] = 'pending';
            $validated['payment_date'] = null;
        }

        $payment = Payment::create($validated);

        // Auto calculate late fee if payment is paid, overdue, or due_date has arrived/passed
        $effectivePaymentDate = match (true) {
            $installments->isNotEmpty() => Carbon::parse($installments->max('paid_on')),
            $isFullyPaid && ! empty($validated['payment_date']) => Carbon::parse($validated['payment_date']),
            default => Carbon::now(),
        };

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

        $received = $this->recordMoney($payment, $installments, $isFullyPaid, $validated);

        // Generate bilingual receipt PDF with QR code
        app(ReceiptService::class)->generate($payment, true);

        if ($received > 0) {
            return redirect()->route('payments.index')->with('success', $this->receiptOnPaid($request->user(), $payment, 'Pago registrado. / Payment recorded.', $received));
        }

        return redirect()->route('payments.index')->with('success', 'Pago registrado. / Payment recorded.');
    }

    public function show(Request $request, Payment $payment): View
    {
        if ($payment->lease->property->user_id !== $request->user()->id) {
            abort(403);
        }

        $payment->loadMissing(['lease.property.user', 'lease.tenant', 'installments']);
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

        $received = 0.0;
        $payment->load('installments');

        if ($payment->installments->isNotEmpty()) {
            $payment->syncStatusWithInstallments();
        } elseif (! $wasAlreadyPaid && $payment->status === 'paid') {
            $received = $this->recordMoney($payment, collect(), true, $validated);
        }

        // Regenerate bilingual receipt with QR
        app(ReceiptService::class)->generate($payment, true);

        if ($received > 0) {
            return redirect()->route('payments.index')->with('success', $this->receiptOnPaid($request->user(), $payment, 'Pago actualizado. / Payment updated.', $received));
        }

        return redirect()->route('payments.index')->with('success', 'Pago actualizado. / Payment updated.');
    }

    /**
     * Validation rules for one installment, under the given key prefix.
     *
     * @return array<string, list<mixed>>
     */
    public static function installmentRules(string $prefix = ''): array
    {
        return [
            $prefix.'amount' => ['nullable', 'numeric', 'min:0.01', 'max:1000000'],
            $prefix.'paid_on' => ['nullable', 'date'],
            $prefix.'method' => ['nullable', Rule::in(array_keys(PaymentInstallment::METHODS))],
            $prefix.'reference' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * The installment rows the landlord actually filled in.
     *
     * @param  array<int, array<string, mixed>>  $rows
     * @return Collection<int, array{amount: float, paid_on: string, method: ?string, reference: ?string}>
     */
    private function filledInstallments(array $rows): Collection
    {
        return collect($rows)
            ->filter(fn ($row): bool => is_array($row) && (float) ($row['amount'] ?? 0) > 0)
            ->map(fn (array $row): array => [
                'amount' => round((float) $row['amount'], 2),
                'paid_on' => filled($row['paid_on'] ?? null) ? (string) $row['paid_on'] : Carbon::today()->format('Y-m-d'),
                'method' => $row['method'] ?? null,
                'reference' => filled($row['reference'] ?? null) ? (string) $row['reference'] : null,
            ])
            ->values();
    }

    /**
     * Record the money received for a charge: each installment given, or the whole balance when it was just marked paid.
     *
     * @param  Collection<int, array{amount: float, paid_on: string, method: ?string, reference: ?string}>  $installments
     * @param  array<string, mixed>  $validated
     * @return float the amount recorded
     */
    private function recordMoney(Payment $payment, Collection $installments, bool $markedPaid, array $validated): float
    {
        if ($installments->isNotEmpty()) {
            foreach ($installments as $installment) {
                $payment->addInstallment($installment['amount'], $installment['paid_on'], $installment['method'], $installment['reference']);
            }

            return round((float) $installments->sum('amount'), 2);
        }

        if (! $markedPaid) {
            return 0.0;
        }

        $remaining = $payment->balanceDue();

        if ($remaining <= 0) {
            $payment->load('installments');
            $remaining = $payment->installments->isEmpty() ? $payment->totalAmount() : 0.0;
        }

        if ($remaining > 0) {
            $payment->addInstallment(
                $remaining,
                $validated['payment_date'] ?? Carbon::today(),
                $this->methodKey($validated['method'] ?? null),
                null,
            );
        }

        return $remaining;
    }

    /**
     * Map a free-text method from older forms onto a known method, keeping the text when it does not match.
     */
    private function methodKey(?string $method): ?string
    {
        if (blank($method)) {
            return null;
        }

        if (array_key_exists($method, PaymentInstallment::METHODS)) {
            return $method;
        }

        $text = Str::lower($method);

        return match (true) {
            str_contains($text, 'cheque') || str_contains($text, 'check') => 'check',
            str_contains($text, 'efectivo') || str_contains($text, 'cash') => 'cash',
            str_contains($text, 'zelle') => 'zelle',
            str_contains($text, 'tarjeta') || str_contains($text, 'card') => 'card',
            str_contains($text, 'transfer') || str_contains($text, 'ach') || str_contains($text, 'banc') || str_contains($text, 'bank') => 'bank_transfer',
            default => Str::limit($method, 30, ''),
        };
    }

    /**
     * Add money to a charge that already exists for the month, then send the receipt if the landlord uses automatic mode.
     *
     * @param  Collection<int, array{amount: float, paid_on: string, method: ?string, reference: ?string}>  $installments
     * @param  array<string, mixed>  $validated
     */
    private function addMoneyToCharge(User $landlord, Payment $payment, Collection $installments, array $validated): RedirectResponse
    {
        if (filled($validated['notes'] ?? null)) {
            $payment->notes = trim(($payment->notes ? $payment->notes."\n" : '').$validated['notes']);
            $payment->save();
        }

        // A payment that arrives after the due date (plus grace) owes the lease's late fee.
        if ($installments->isNotEmpty()) {
            $payment->loadMissing('lease');
            $fee = app(LateFeeService::class)->calculate($payment->lease, $payment->due_date->copy(), Carbon::parse($installments->max('paid_on')));

            if ($fee > (float) $payment->late_fee_applied) {
                $payment->late_fee_applied = $fee;
                $payment->save();
            }
        }

        $alreadySettled = $installments->isEmpty() && $payment->balanceDue() <= 0;
        $received = $alreadySettled ? 0.0 : $this->recordMoney($payment, $installments, $validated['status'] === 'paid', $validated);
        app(ReceiptService::class)->generate($payment, true);

        $prefix = $received > 0
            ? 'Se sumó $'.number_format($received, 2).' al cobro de '.$payment->due_date->format('m/Y').'. / $'.number_format($received, 2).' was added to the '.$payment->due_date->format('m/Y').' charge.'
            : 'Este cobro ya estaba pagado. / This charge was already paid.';

        return redirect()->route('payments.show', $payment)->with('success', $received > 0
            ? $this->receiptOnPaid($landlord, $payment, $prefix, $received)
            : $prefix);
    }

    /**
     * After an installment is added from the payment page: send the receipt in automatic mode and say what happened.
     */
    public function receiptAfterInstallment(User $landlord, Payment $payment, string $prefix, float $amountReceived): string
    {
        return $this->receiptOnPaid($landlord, $payment, $prefix, $amountReceived);
    }

    /**
     * First due date that gets automatic receipts; older charges (catch-up of past months) are never sent automatically.
     */
    public static function receiptsAutomaticFrom(): ?Carbon
    {
        $date = config('services.kapso.receipts_automatic_from');

        return filled($date) ? Carbon::parse($date)->startOfDay() : null;
    }

    /**
     * Send the receipt by email and WhatsApp when the landlord uses automatic delivery, and say what happened.
     */
    private function receiptOnPaid(User $landlord, Payment $payment, string $prefix, ?float $amountReceived = null): string
    {
        if (! $landlord->sendsReceiptsAutomatically()) {
            return $prefix.' Modo manual: la factura no se envió; use "Enviar factura". / Manual mode: the receipt was not sent; use "Send receipt".';
        }

        $automaticFrom = self::receiptsAutomaticFrom();

        if ($automaticFrom && $payment->due_date->lt($automaticFrom)) {
            return $prefix.' La factura no se envió automáticamente porque el cobro vence antes del '.$automaticFrom->format('m/d/Y').'; use "Enviar factura" si quiere enviarla. / The receipt was not sent automatically because the charge is due before '.$automaticFrom->format('m/d/Y').'; use "Send receipt" if you want to send it.';
        }

        $channels = $this->sendReceipt($payment, $amountReceived);

        return $channels === []
            ? $prefix.' No se envió la factura: el inquilino no tiene correo ni WhatsApp. / The receipt was not sent: the tenant has no email or WhatsApp.'
            : $prefix.' Factura enviada por / Receipt sent by '.implode(' + ', $channels).'.';
    }

    /**
     * Send the tenant the receipt for this payment and whether anything is still owed.
     *
     * @return list<string> the channels it went out on, as shown to the landlord
     */
    private function sendReceipt(Payment $payment, ?float $amountReceived = null): array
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
            $amountReceived,
        );
        $channels = $notification->via($tenant);

        $tenant->notify($notification);

        return array_values(array_filter([
            in_array('mail', $channels, true) ? 'correo/email ('.$tenant->email.')' : null,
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

        if (! in_array($payment->status, ['paid', 'partial'], true)) {
            return back()->with('error', 'Solo se puede enviar la factura de un pago con dinero recibido. / A receipt can only be sent once money was received.');
        }

        app(ReceiptService::class)->generate($payment, true);
        $channels = $this->sendReceipt($payment);

        return $channels === []
            ? back()->with('error', 'No se envió la factura: el inquilino no tiene correo ni WhatsApp. / The receipt was not sent: the tenant has no email or WhatsApp.')
            : back()->with('success', 'Factura enviada por / Receipt sent by '.implode(' + ', $channels).'.');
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
            ? 'Modo automático activado: la factura se enviará por correo y WhatsApp al registrar cada pago. / Automatic mode on: the receipt goes out by email and WhatsApp every time a payment is recorded.'
            : 'Modo manual activado: envíe cada factura con el botón "Enviar factura". / Manual mode on: send each receipt with the "Send receipt" button.');
    }

    public function destroy(Request $request, Payment $payment): RedirectResponse
    {
        if ($payment->lease->property->user_id !== $request->user()->id) {
            abort(403);
        }

        $payment->delete();

        return redirect()->route('payments.index')->with('success', 'Pago eliminado. / Payment deleted.');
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

        return redirect()->back()->with('success', 'Recordatorios de renta enviados. / Rent reminders sent.');
    }

    public function sendPaymentReminder(Request $request, Payment $payment): RedirectResponse
    {
        if ($payment->lease->property->user_id !== $request->user()->id) {
            abort(403, 'No autorizado.');
        }

        $tenant = $payment->lease->tenant;
        if (! $tenant) {
            return redirect()->back()->with('error', 'El contrato no tiene inquilino registrado. / The lease has no tenant.');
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
