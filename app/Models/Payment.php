<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'lease_id',
        'amount',
        'due_date',
        'payment_date',
        'late_fee_applied',
        'status',
        'method',
        'notes',
        'receipt_path',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'late_fee_applied' => 'decimal:2',
            'due_date' => 'date',
            'payment_date' => 'date',
        ];
    }

    /**
     * @return BelongsTo<Lease, Payment>
     */
    public function lease(): BelongsTo
    {
        return $this->belongsTo(Lease::class);
    }

    /**
     * Amounts received toward this charge, oldest first.
     *
     * @return HasMany<PaymentInstallment, $this>
     */
    public function installments(): HasMany
    {
        return $this->hasMany(PaymentInstallment::class)->orderBy('paid_on')->orderBy('id');
    }

    /**
     * What has been received so far. A charge marked paid before installments existed counts as fully paid.
     */
    public function amountPaid(): float
    {
        if ($this->installments->isNotEmpty()) {
            return round((float) $this->installments->sum('amount'), 2);
        }

        return $this->status === 'paid' ? $this->totalAmount() : 0.0;
    }

    /**
     * What is still owed on this charge (rent plus late fee, minus what was received).
     */
    public function balanceDue(): float
    {
        return max(0.0, round($this->totalAmount() - $this->amountPaid(), 2));
    }

    /**
     * Record an amount received and update the status: paid once the total is covered, partial before that.
     */
    public function addInstallment(float $amount, Carbon|string|null $paidOn = null, ?string $method = null, ?string $reference = null): PaymentInstallment
    {
        $installment = $this->installments()->create([
            'amount' => round($amount, 2),
            'paid_on' => $paidOn ?? Carbon::today(),
            'method' => $method,
            'reference' => $reference,
        ]);

        $this->unsetRelation('installments');
        $this->syncStatusWithInstallments();

        return $installment;
    }

    /**
     * Status and payment date follow the installments: paid when they cover the total, partial when they do not,
     * and back to pending/overdue when the last one is removed.
     */
    public function syncStatusWithInstallments(): void
    {
        $this->load('installments');

        if ($this->installments->isEmpty()) {
            if (in_array($this->status, ['paid', 'partial'], true)) {
                $this->status = $this->due_date->lt(Carbon::today()) ? 'overdue' : 'pending';
                $this->payment_date = null;
                $this->save();
            }

            return;
        }

        $this->status = $this->amountPaid() + 0.004 >= $this->totalAmount() ? 'paid' : 'partial';
        $this->payment_date = $this->installments->max('paid_on');
        $this->method = $this->installments->last()->method ?? $this->method;
        $this->save();
    }

    public function totalAmount(): float
    {
        return (float) ($this->amount + ($this->late_fee_applied ?? 0));
    }

    public function receiptReference(): string
    {
        return 'REC-'.str_pad((string) $this->id, 6, '0', STR_PAD_LEFT);
    }

    public function verificationHash(): string
    {
        return substr(hash_hmac('sha256', "payment:{$this->id}:{$this->amount}:{$this->due_date}", (string) config('app.key', 'nolascorent_secret')), 0, 16);
    }
}
