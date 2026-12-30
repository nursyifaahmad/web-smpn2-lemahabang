<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Schema;

class AiSetting extends Model
{
    protected $table = 'ai_settings';

    public const PROVIDER_GEMINI = 'gemini';

    public const PROVIDER_OPENAI = 'openai';

    public const PROVIDER_OPENAI_COMPATIBLE = 'openai_compatible';

    protected $fillable = [
        'is_enabled',
        'provider',
        'model',
        'api_key',
        'base_url',
        'daily_quota_per_teacher',
        'max_questions_per_request',
        'timeout_seconds',
        'updated_by',
    ];

    protected $hidden = [
        'api_key',
    ];

    protected function casts(): array
    {
        return [
            'is_enabled' => 'boolean',
            'api_key' => 'encrypted',
            'daily_quota_per_teacher' => 'integer',
            'max_questions_per_request' => 'integer',
            'timeout_seconds' => 'integer',
        ];
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * @return array<string, string>
     */
    public static function providerOptions(): array
    {
        return [
            self::PROVIDER_GEMINI => 'Google Gemini API (Direkomendasikan — Kuota Gratis & Baca PDF)',
            self::PROVIDER_OPENAI => 'OpenAI (ChatGPT)',
            self::PROVIDER_OPENAI_COMPATIBLE => 'OpenAI-Compatible (Groq / OpenRouter / DeepSeek / Lokal)',
        ];
    }

    public static function providerLabel(string $provider): string
    {
        return match ($provider) {
            self::PROVIDER_OPENAI => 'OpenAI (ChatGPT)',
            self::PROVIDER_OPENAI_COMPATIBLE => 'OpenAI-Compatible',
            default => 'Google Gemini API',
        };
    }

    public static function defaultModelForProvider(string $provider): string
    {
        return match ($provider) {
            self::PROVIDER_OPENAI => 'gpt-4o-mini',
            self::PROVIDER_OPENAI_COMPATIBLE => 'llama-3.3-70b-versatile',
            default => 'gemini-2.5-flash',
        };
    }

    public static function currentRecord(): ?self
    {
        try {
            if (! Schema::hasTable('ai_settings')) {
                return null;
            }

            return self::query()->first();
        } catch (\Throwable) {
            return null;
        }
    }

    public function safeDecryptedApiKey(): string
    {
        $raw = $this->getRawOriginal('api_key');
        if (! is_string($raw) || trim($raw) === '') {
            return '';
        }

        try {
            return trim((string) Crypt::decryptString($raw));
        } catch (\Throwable) {
            // Coba fallback decrypt biasa (serialized) bila tersimpan melalui cast encrypted standar
            try {
                return trim((string) Crypt::decrypt($raw));
            } catch (\Throwable) {
                return '';
            }
        }
    }

    /**
     * Gabungkan konfigurasi database Portal Admin dengan fallback dari config/ai.php (.env).
     *
     * @return array{
     *   enabled: bool,
     *   ready: bool,
     *   provider: string,
     *   provider_label: string,
     *   model: string,
     *   api_key: string,
     *   api_key_source: string,
     *   masked_api_key: string,
     *   base_url: string,
     *   daily_quota_per_teacher: int,
     *   max_questions_per_request: int,
     *   timeout_seconds: int,
     *   verify_ssl: bool,
     *   batch_size: int,
     *   supports_pdf: bool
     * }
     */
    public static function resolvedConfig(): array
    {
        $record = self::currentRecord();
        $envKey = trim((string) config('ai.api_key', ''));

        if ($record) {
            $dbKey = $record->safeDecryptedApiKey();
            $apiKey = $dbKey !== '' ? $dbKey : $envKey;
            $apiKeySource = $dbKey !== '' ? 'database' : ($envKey !== '' ? 'env' : 'none');

            $provider = in_array($record->provider, [
                self::PROVIDER_GEMINI,
                self::PROVIDER_OPENAI,
                self::PROVIDER_OPENAI_COMPATIBLE,
            ], true) ? $record->provider : self::PROVIDER_GEMINI;

            $model = trim((string) $record->model);
            if ($model === '') {
                $model = self::defaultModelForProvider($provider);
            }

            $enabled = (bool) $record->is_enabled;
            $baseUrl = trim((string) ($record->base_url ?: config('ai.base_url', '')));
            $dailyQuota = max(1, (int) ($record->daily_quota_per_teacher ?: config('ai.daily_quota_per_teacher', 15)));
            $maxPerRequest = max(1, min(100, (int) ($record->max_questions_per_request ?: config('ai.max_questions_per_request', 40))));
            $timeout = max(15, min(300, (int) ($record->timeout_seconds ?: config('ai.timeout_seconds', 90))));
        } else {
            $provider = (string) config('ai.provider', self::PROVIDER_GEMINI);
            if (! in_array($provider, [
                self::PROVIDER_GEMINI,
                self::PROVIDER_OPENAI,
                self::PROVIDER_OPENAI_COMPATIBLE,
            ], true)) {
                $provider = self::PROVIDER_GEMINI;
            }

            $model = trim((string) config('ai.model', '')) ?: self::defaultModelForProvider($provider);
            $apiKey = $envKey;
            $apiKeySource = $envKey !== '' ? 'env' : 'none';
            $enabled = (bool) config('ai.enabled', false);
            $baseUrl = trim((string) config('ai.base_url', ''));
            $dailyQuota = max(1, (int) config('ai.daily_quota_per_teacher', 15));
            $maxPerRequest = max(1, min(100, (int) config('ai.max_questions_per_request', 40)));
            $timeout = max(15, min(300, (int) config('ai.timeout_seconds', 90)));
        }

        $ready = $enabled && $apiKey !== ''
            && ($provider !== self::PROVIDER_OPENAI_COMPATIBLE || $baseUrl !== '');

        return [
            'enabled' => $enabled,
            'ready' => $ready,
            'provider' => $provider,
            'provider_label' => self::providerLabel($provider),
            'model' => $model,
            'api_key' => $apiKey,
            'api_key_source' => $apiKeySource,
            'masked_api_key' => self::maskKey($apiKey),
            'base_url' => $baseUrl,
            'daily_quota_per_teacher' => $dailyQuota,
            'max_questions_per_request' => $maxPerRequest,
            'timeout_seconds' => $timeout,
            'verify_ssl' => (bool) config('ai.verify_ssl', true),
            'batch_size' => max(1, min(20, (int) config('ai.batch_size', 15))),
            'supports_pdf' => $provider === self::PROVIDER_GEMINI,
        ];
    }

    public static function maskKey(string $key): string
    {
        $trimmed = trim($key);
        if ($trimmed === '') {
            return '';
        }

        $len = strlen($trimmed);
        if ($len <= 8) {
            return str_repeat('•', $len);
        }

        return substr($trimmed, 0, 4) . str_repeat('•', min(12, $len - 8)) . substr($trimmed, -4);
    }
}
