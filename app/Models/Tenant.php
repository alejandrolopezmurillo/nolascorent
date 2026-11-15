<?php

namespace App\Models;

use App\Services\WhatsAppService;
use Database\Factories\TenantFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class Tenant extends Model
{
    /** @use HasFactory<TenantFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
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
     * WhatsApp destination for notifications: the tenant's phone as international digits.
     */
    public function routeNotificationForWhatsapp(): ?string
    {
        return app(WhatsAppService::class)->normalizePhone($this->phone);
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
