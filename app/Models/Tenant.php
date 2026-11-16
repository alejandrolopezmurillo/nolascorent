<?php

namespace App\Models;

use App\Services\WhatsAppService;
use Database\Factories\TenantFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class Tenant extends Model
{
    /** @use HasFactory<TenantFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'user_id',
        'first_name',
        'last_name',
        'email',
        'phone',
        'whatsapp_username',
        'portal_code',
        'access_token',
    ];

    protected $hidden = [
        'access_token',
    ];

    protected function casts(): array
    {
        return [];
    }

    protected static function booted(): void
    {
        static::creating(function (Tenant $tenant): void {
            if (empty($tenant->access_token)) {
                $tenant->access_token = Str::random(64);
            }
        });

        static::created(function (Tenant $tenant): void {
            if (empty($tenant->portal_code)) {
                $tenant->portal_code = (string) $tenant->id;
                $tenant->saveQuietly();
            }
        });
    }

    /**
     * Tenants that belong to the given owner. Every screen of the owner's panel reads tenants through this.
     *
     * @param  Builder<Tenant>  $query
     * @return Builder<Tenant>
     */
    public function scopeOwnedBy(Builder $query, User $owner): Builder
    {
        return $query->where('user_id', $owner->id);
    }

    public function isOwnedBy(User $user): bool
    {
        return $this->user_id !== null && $this->user_id === $user->id;
    }

    /**
     * @return BelongsTo<User, Tenant>
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public static function findByAccessKey(string|int $key): ?self
    {
        $clean = trim((string) $key);
        if ($clean === '') {
            return null;
        }

        return self::where('portal_code', $clean)
            ->orWhere('access_token', $clean)
            ->orWhere('id', is_numeric($clean) ? (int) $clean : 0)
            ->first();
    }

    /**
     * Find the tenant who owns a WhatsApp number given as international digits.
     */
    public static function findByWhatsAppNumber(string $digits): ?self
    {
        $whatsApp = app(WhatsAppService::class);

        return self::whereNotNull('phone')
            ->lazy()
            ->first(fn (self $tenant): bool => $whatsApp->normalizePhone($tenant->phone) === $digits);
    }

    /**
     * Find the tenant who wrote on WhatsApp. WhatsApp may hide the phone number of users who
     * chose a username; those are matched by their business-scoped user ID or their username.
     * The user ID is remembered so later messages match even if the username changes.
     */
    public static function findForWhatsAppSender(?string $phoneDigits, ?string $userId, ?string $username): ?self
    {
        $tenant = filled($userId) ? self::where('whatsapp_user_id', $userId)->first() : null;

        if (! $tenant && filled($phoneDigits)) {
            $tenant = self::findByWhatsAppNumber($phoneDigits);
        }

        $username = self::normalizeWhatsAppUsername($username);

        if (! $tenant && $username !== null) {
            $tenant = self::whereRaw('LOWER(whatsapp_username) = ?', [$username])->first();
        }

        if ($tenant && filled($userId) && $tenant->whatsapp_user_id !== $userId && ! self::where('whatsapp_user_id', $userId)->exists()) {
            $tenant->forceFill(['whatsapp_user_id' => $userId])->saveQuietly();
        }

        return $tenant;
    }

    /**
     * A WhatsApp username as stored for matching: lowercase, without the leading @.
     */
    public static function normalizeWhatsAppUsername(?string $username): ?string
    {
        $clean = strtolower(ltrim(trim((string) $username), '@'));

        return $clean === '' ? null : $clean;
    }

    /**
     * WhatsApp destination for notifications: the phone as international digits or, when there is
     * no usable phone, the business-scoped user ID WhatsApp gave us.
     */
    public function routeNotificationForWhatsapp(): ?string
    {
        return app(WhatsAppService::class)->normalizePhone($this->phone) ?? $this->whatsapp_user_id;
    }

    protected function whatsappUsername(): Attribute
    {
        return Attribute::make(set: fn (?string $value): ?string => self::normalizeWhatsAppUsername($value));
    }

    /**
     * The tenant whose portal access code (ignoring case) or private access token is the given text.
     * The ID only counts for a tenant that has no portal code of its own.
     */
    public static function findByPortalCode(string $code): ?self
    {
        $code = trim($code);

        if ($code === '') {
            return null;
        }

        return self::whereRaw('LOWER(portal_code) = ?', [mb_strtolower($code)])->first()
            ?? self::where('access_token', $code)->first()
            ?? (ctype_digit($code) ? self::whereKey((int) $code)->where(fn ($query) => $query->whereNull('portal_code')->orWhere('portal_code', ''))->first() : null);
    }

    public function getFullNameAttribute(): string
    {
        return trim($this->first_name.' '.$this->last_name);
    }

    /**
     * @return HasMany<Lease, Tenant>
     */
    public function leases(): HasMany
    {
        return $this->hasMany(Lease::class);
    }

    /**
     * @return HasMany<MaintenanceRequest, Tenant>
     */
    public function maintenanceRequests(): HasMany
    {
        return $this->hasMany(MaintenanceRequest::class);
    }

    public function regenerateAccessToken(): string
    {
        $this->access_token = Str::random(64);
        $this->save();

        return $this->access_token;
    }
}
