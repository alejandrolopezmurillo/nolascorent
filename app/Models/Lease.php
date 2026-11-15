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
     * Whether the lease term overlaps the given calendar month.
     */
    public function coversMonth(int $year, int $month): bool
    {
        $monthStart = Carbon::create($year, $month, 1)->startOfDay();
        $monthEnd = $monthStart->copy()->endOfMonth();

        return $this->start_date->lessThanOrEqualTo($monthEnd)
            && $this->end_date->greaterThanOrEqualTo($monthStart);
    }

    /**
     * Next due date on or after the given day for a monthly due day.
     */
    public static function nextDueDateFrom(Carbon $from, int $dueDay): Carbon
    {
        $from = $from->copy()->startOfDay();
        $candidate = static::dueDateFor($from->year, $from->month, $dueDay);

        if ($candidate->lessThan($from)) {
            $nextMonth = $from->copy()->startOfMonth()->addMonth();
            $candidate = static::dueDateFor($nextMonth->year, $nextMonth->month, $dueDay);
        }

        return $candidate;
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
