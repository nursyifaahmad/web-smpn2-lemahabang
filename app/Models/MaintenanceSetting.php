<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class MaintenanceSetting extends Model
{
    protected $table = 'maintenance_settings';

    public const CACHE_KEY = 'site_maintenance_setting_v1';

    public const SCOPE_ALL = 'all';

    public const SCOPE_PORTAL_ONLY = 'portal_only';

    public const DEFAULT_TITLE = 'Website Sedang dalam Pemeliharaan (Maintenance)';

    public const DEFAULT_MESSAGE = 'Mohon maaf atas ketidaknyamanannya. Sistem SMP Negeri 2 Lemahabang sedang menjalani pembaruan dan pemeliharaan rutin untuk meningkatkan kualitas layanan. Silakan akses kembali beberapa saat lagi.';

    protected $fillable = [
        'is_enabled',
        'scope',
        'title',
        'message',
        'estimated_end_at',
        'activated_at',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'is_enabled' => 'boolean',
            'estimated_end_at' => 'datetime',
            'activated_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saved(fn () => self::clearCache());
        static::deleted(fn () => self::clearCache());
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public static function clearCache(): void
    {
        try {
            Cache::forget(self::CACHE_KEY);
        } catch (\Throwable) {
            // Abaikan bila driver cache sementara tidak tersedia
        }
    }

    public static function currentRecord(): ?self
    {
        try {
            if (! Schema::hasTable('maintenance_settings')) {
                return null;
            }

            return self::query()->first();
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * @return array<string, string>
     */
    public static function scopeOptions(): array
    {
        return [
            self::SCOPE_ALL => 'Kunci Seluruh Website (Publik, Murid CBT/PINTAR & Portal Guru)',
            self::SCOPE_PORTAL_ONLY => 'Kunci Khusus Portal Guru, CBT Murid & PINTAR (Beranda/Berita Publik Tetap Terbuka)',
        ];
    }

    /**
     * @return array{
     *   is_enabled: bool,
     *   scope: string,
     *   title: string,
     *   message: string,
     *   estimated_end_at: ?Carbon,
     *   activated_at: ?Carbon
     * }
     */
    public static function resolvedState(): array
    {
        $default = [
            'is_enabled' => false,
            'scope' => self::SCOPE_ALL,
            'title' => self::DEFAULT_TITLE,
            'message' => self::DEFAULT_MESSAGE,
            'estimated_end_at' => null,
            'activated_at' => null,
        ];

        try {
            return Cache::remember(self::CACHE_KEY, 60, function () use ($default): array {
                $record = self::currentRecord();
                if (! $record) {
                    return $default;
                }

                $scope = in_array($record->scope, [self::SCOPE_ALL, self::SCOPE_PORTAL_ONLY], true)
                    ? $record->scope
                    : self::SCOPE_ALL;

                return [
                    'is_enabled' => (bool) $record->is_enabled,
                    'scope' => $scope,
                    'title' => trim((string) $record->title) !== '' ? trim((string) $record->title) : self::DEFAULT_TITLE,
                    'message' => trim((string) $record->message) !== '' ? trim((string) $record->message) : self::DEFAULT_MESSAGE,
                    'estimated_end_at' => $record->estimated_end_at,
                    'activated_at' => $record->activated_at,
                ];
            });
        } catch (\Throwable) {
            return $default;
        }
    }

    public static function isActive(): bool
    {
        return (bool) (self::resolvedState()['is_enabled'] ?? false);
    }
}
