<?php

namespace App\Models;

use Database\Factories\PropertyFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Property extends Model
{
    /** @use HasFactory<PropertyFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'address',
        'city',
        'state',
        'zip',
        'property_type',
        'bedrooms',
        'bathrooms',
        'monthly_rent',
        'description',
        'image_path',
        'status',
    ];

    protected $appends = [
        'image_url',
    ];

    /**
     * Get the publicly accessible image URL.
     */
    public function getImageUrlAttribute(): ?string
    {
        if ($this->image_path) {
            return asset('storage/'.$this->image_path);
        }

        return null;
    }

    protected function casts(): array
    {
        return [
            'monthly_rent' => 'decimal:2',
            'bedrooms' => 'integer',
            'bathrooms' => 'integer',
        ];
    }

    /**
     * Whether the property is occupied or has an active lease with a tenant.
     * Reads the loaded `leases` relation, so load it (active leases with their tenant) before calling this in a loop.
     */
    public function isOccupiedOrRented(): bool
    {
        return $this->status === 'occupied'
            || $this->leases->contains(fn (Lease $lease): bool => $lease->status === 'active' && $lease->tenant !== null);
    }

    /**
     * Whether the public landing page may offer this property: it must be available and not rented.
     */
    public function isListedPublicly(): bool
    {
        return $this->status === 'available' && ! $this->isOccupiedOrRented();
    }

    /**
     * @return BelongsTo<User, Property>
     */
    public function landlord(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * @return BelongsTo<User, Property>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * @return HasMany<Lease, Property>
     */
    public function leases(): HasMany
    {
        return $this->hasMany(Lease::class);
    }

    /**
     * @return HasMany<MaintenanceRequest, Property>
     */
    public function maintenanceRequests(): HasMany
    {
        return $this->hasMany(MaintenanceRequest::class);
    }

    /**
     * @return HasMany<Expense, Property>
     */
    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class)->orderBy('expense_date', 'desc');
    }
}
