<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'company_name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_ADMIN = 'admin';

    public const ROLE_OWNER = 'owner';

    public const RECEIPT_DELIVERY_AUTOMATIC = 'automatic';

    public const RECEIPT_DELIVERY_MANUAL = 'manual';

    /**
     * New accounts are active owners unless said otherwise.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'role' => self::ROLE_OWNER,
        'is_active' => true,
        'receipt_delivery' => self::RECEIPT_DELIVERY_AUTOMATIC,
    ];

    /**
     * @return HasMany<Property, User>
     */
    public function properties(): HasMany
    {
        return $this->hasMany(Property::class);
    }

    /**
     * @return HasMany<Tenant, User>
     */
    public function tenants(): HasMany
    {
        return $this->hasMany(Tenant::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'password_changed_at' => 'datetime',
        ];
    }

    /**
     * Stamp the date whenever the password changes, unless the caller sets it explicitly.
     */
    protected static function booted(): void
    {
        static::saving(function (User $user): void {
            if ($user->isDirty('password') && ! $user->isDirty('password_changed_at')) {
                $user->password_changed_at = now();
            }
        });
    }

    /**
     * The name tenants see on receipts, emails and messages: the owner's company, or the given default when none is set.
     */
    public function brandName(string $default = 'Nolasco Rent'): string
    {
        $company = trim((string) $this->company_name);

        return $company !== '' ? $company : $default;
    }

    /**
     * Whether receipts go to the tenant as soon as a payment is recorded as paid.
     */
    public function sendsReceiptsAutomatically(): bool
    {
        return $this->receipt_delivery !== self::RECEIPT_DELIVERY_MANUAL;
    }

    /**
     * Whether the user should be reminded to change their password: never changed it here, or it is older than the allowed age.
     */
    public function shouldChangePassword(): bool
    {
        $maxAgeDays = (int) config('auth.password_max_age_days', 90);

        return $this->password_changed_at === null
            || $this->password_changed_at->lte(now()->subDays($maxAgeDays));
    }
}
