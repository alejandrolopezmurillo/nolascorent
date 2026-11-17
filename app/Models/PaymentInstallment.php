<?php

namespace App\Models;

use Database\Factories\PaymentInstallmentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * One amount received toward a monthly charge (a check, a bank transfer, cash...).
 */
class PaymentInstallment extends Model
{
    /** @use HasFactory<PaymentInstallmentFactory> */
    use HasFactory;

    /**
     * Payment methods offered in the forms, with their Spanish and English names.
     *
     * @var array<string, array{es: string, en: string}>
     */
    public const METHODS = [
        'check' => ['es' => 'Cheque', 'en' => 'Check'],
        'bank_transfer' => ['es' => 'Transferencia bancaria', 'en' => 'Bank transfer'],
        'cash' => ['es' => 'Efectivo', 'en' => 'Cash'],
        'zelle' => ['es' => 'Zelle', 'en' => 'Zelle'],
        'card' => ['es' => 'Tarjeta', 'en' => 'Card'],
        'money_order' => ['es' => 'Giro postal', 'en' => 'Money order'],
        'other' => ['es' => 'Otro', 'en' => 'Other'],
    ];

    protected $fillable = [
        'payment_id',
        'amount',
        'paid_on',
        'method',
        'reference',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'paid_on' => 'date',
        ];
    }

    /**
     * @return BelongsTo<Payment, $this>
     */
    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }

    /**
     * The method's name in both languages, e.g. "Cheque / Check".
     */
    public function methodLabel(): string
    {
        $labels = self::METHODS[$this->method] ?? null;

        if (! $labels) {
            return $this->method ?: '—';
        }

        return $labels['es'] === $labels['en'] ? $labels['es'] : $labels['es'].' / '.$labels['en'];
    }
}
