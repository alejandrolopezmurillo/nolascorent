<?php

namespace App\Services;

use App\Models\Document;
use App\Models\Payment;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;

class ReceiptService
{
    /**
     * Compila y almacena el recibo oficial bilingüe en PDF con código QR.
     */
    public function generate(Payment $payment, bool $force = false): string
    {
        $payment->loadMissing(['lease.property.user', 'lease.tenant']);
        $payment->load('installments');

        $filename = sprintf('receipt_%d.pdf', $payment->id);
        $relativePath = 'documents/receipts/'.$filename;

        // Si ya existe y no se fuerza regeneración, retornar ruta existente
        if (! $force && $payment->receipt_path && Storage::disk('local')->exists($payment->receipt_path)) {
            return $payment->receipt_path;
        }

        $verificationUrl = QrCodeService::verificationUrl($payment);
        $qrDataUri = QrCodeService::dataUri($verificationUrl, 160, 1);

        $html = view('documents.receipt', [
            'payment' => $payment,
            'qrBase64' => $qrDataUri,
            'verificationUrl' => $verificationUrl,
            'generated_at' => now(),
        ])->render();

        $pdf = Pdf::loadHTML($html)->setPaper('a4', 'portrait');

        Storage::disk('local')->put($relativePath, $pdf->output());

        $payment->receipt_path = $relativePath;
        $payment->saveQuietly();

        // Registrar o sincronizar en el catálogo general de documentos
        Document::updateOrCreate(
            [
                'lease_id' => $payment->lease_id,
                'file_path' => $relativePath,
            ],
            [
                'type' => 'receipt',
                'data' => [
                    'payment_id' => $payment->id,
                    'reference' => $payment->receiptReference(),
                    'amount' => $payment->totalAmount(),
                    'status' => $payment->status,
                    'hash' => $payment->verificationHash(),
                    'paid' => $payment->amountPaid(),
                    'installments' => $payment->installments->count(),
                ],
            ]
        );

        return $relativePath;
    }

    /**
     * Indica si el PDF almacenado ya no refleja el estado actual del pago
     * (por ejemplo, cuando la mora se actualizó después de emitirlo).
     */
    private function isOutdated(Payment $payment, string $path): bool
    {
        $snapshot = Document::where('lease_id', $payment->lease_id)
            ->where('file_path', $path)
            ->value('data');

        if (! is_array($snapshot)) {
            return true;
        }

        return round((float) ($snapshot['amount'] ?? -1), 2) !== round($payment->totalAmount(), 2)
            || ($snapshot['status'] ?? null) !== $payment->status
            || ($snapshot['hash'] ?? null) !== $payment->verificationHash()
            || round((float) ($snapshot['paid'] ?? -1), 2) !== round($payment->amountPaid(), 2)
            || (int) ($snapshot['installments'] ?? -1) !== $payment->installments->count();
    }

    /**
     * Descarga o visualiza en línea el comprobante PDF del pago.
     */
    public function download(Payment $payment, bool $inline = true): BinaryFileResponse|Response
    {
        $path = $payment->receipt_path;
        $payment->load('installments');

        if (! $path || ! Storage::disk('local')->exists($path) || $this->isOutdated($payment, $path)) {
            $path = $this->generate($payment, true);
        }

        $fullPath = Storage::disk('local')->path($path);
        $disposition = $inline ? 'inline' : 'attachment';
        $filename = 'recibo_'.$payment->receiptReference().'.pdf';

        return response()->file($fullPath, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => sprintf('%s; filename="%s"', $disposition, $filename),
        ]);
    }
}
