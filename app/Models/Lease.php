<?php

namespace App\Models;

use Carbon\Carbon;
use Database\Factories\LeaseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lease extends Model
{
    /** @use HasFactory<LeaseFactory> */
    use HasFactory;

    protected $fillable = [
        'property_id',
        'tenant_id',
        'unit_number',
        'start_date',
        'end_date',
        'monthly_rent',
        'security_deposit',
        'status',
        'late_fee_type',
        'late_fee_amount',
        'grace_period_days',
        'late_fee_rules',
        'due_day',
        'next_due_date',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'next_due_date' => 'date',
            'monthly_rent' => 'decimal:2',
            'security_deposit' => 'decimal:2',
            'late_fee_amount' => 'decimal:2',
            'grace_period_days' => 'integer',
            'late_fee_rules' => 'array',
            'due_day' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Property, Lease>
     */
    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    /**
     * @return BelongsTo<Tenant, Lease>
     */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    /**
     * @return HasMany<Payment, Lease>
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * @return HasMany<Document, Lease>
     */
    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }

    /**
     * @return HasMany<MaintenanceRequest, Lease>
     */
    public function maintenanceRequests(): HasMany
    {
        return $this->hasMany(MaintenanceRequest::class);
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Build a due date for the given month, clamping the day to the month's last day.
     */
    public static function dueDateFor(int $year, int $month, int $dueDay): Carbon
    {
        $firstOfMonth = Carbon::create($year, $month, 1)->startOfDay();

        return $firstOfMonth->day(min(max($dueDay, 1), $firstOfMonth->daysInMonth));
    }
}
