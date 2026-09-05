<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
