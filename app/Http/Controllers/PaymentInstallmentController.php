<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\PaymentInstallment;
use App\Services\ReceiptService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Amounts received toward one monthly charge: add as many as needed (check, transfer, cash...), or remove a wrong one.
 */
class PaymentInstallmentController extends Controller
{
    public function store(Request $request, Payment $payment): RedirectResponse
    {
        $this->authorizePayment($request, $payment);

        $validated = $request->validate([
            ...PaymentController::installmentRules(),
            'amount' => ['required', 'numeric', 'min:0.01', 'max:1000000'],
        ]);

        $amount = round((float) $validated['amount'], 2);

        $payment->addInstallment($amount, $validated['paid_on'] ?? null, $validated['method'] ?? null, $validated['reference'] ?? null);
        app(ReceiptService::class)->generate($payment, true);

        $message = 'Abono de $'.number_format($amount, 2).' registrado. / $'.number_format($amount, 2).' payment recorded.';

        return redirect()->route('payments.show', $payment)->with('success', app(PaymentController::class)->receiptAfterInstallment($request->user(), $payment, $message, $amount));
    }

    public function destroy(Request $request, Payment $payment, PaymentInstallment $installment): RedirectResponse
    {
        $this->authorizePayment($request, $payment);
        abort_unless($installment->payment_id === $payment->id, 404);

        $installment->delete();
        $payment->syncStatusWithInstallments();
        app(ReceiptService::class)->generate($payment, true);

        return redirect()->route('payments.show', $payment)->with('success', 'Abono eliminado. / Payment removed.');
    }

    private function authorizePayment(Request $request, Payment $payment): void
    {
        abort_if($payment->lease->property->user_id !== $request->user()->id, 403);
    }
}
