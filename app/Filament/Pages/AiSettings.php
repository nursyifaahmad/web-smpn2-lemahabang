<?php

namespace App\Filament\Pages;

use App\Models\AiSetting;
use App\Models\CbtAiGenerationLog;
use App\Services\CbtAiQuestionGeneratorService;
use BackedEnum;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Collection;
use UnitEnum;

class AiSettings extends Page
{
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-sparkles';

    protected static string|UnitEnum|null $navigationGroup = 'Pengaturan Sistem';

    protected static ?string $navigationLabel = 'Pengaturan AI (CBT)';

    protected static ?string $title = 'Pengaturan AI Generator Soal CBT';

    protected static ?int $navigationSort = 98;

    protected string $view = 'filament.pages.ai-settings';

    public bool $isEnabled = false;

    public string $provider = AiSetting::PROVIDER_GEMINI;

    public string $model = 'gemini-2.5-flash';

    public string $apiKeyInput = '';

    public string $baseUrl = '';

    public int $dailyQuotaPerTeacher = 15;

    public int $maxQuestionsPerRequest = 40;

    public int $timeoutSeconds = 90;

    public bool $hasSavedDbKey = false;

    public string $maskedApiKey = '';

    public string $apiKeySource = 'none';

    /**
     * @var array{ok: bool, message: string, duration_ms: int}|null
     */
    public ?array $lastTestResult = null;

    public static function canAccess(): bool
    {
        return auth()->check() && auth()->user()->role === 'admin';
    }

    public function mount(): void
    {
        abort_unless(static::canAccess(), 403);
        $this->loadFromResolvedConfig();
    }

    protected function loadFromResolvedConfig(): void
    {
        $resolved = AiSetting::resolvedConfig();
        $record = AiSetting::currentRecord();

        $this->isEnabled = (bool) $resolved['enabled'];
        $this->provider = (string) $resolved['provider'];
        $this->model = (string) $resolved['model'];
        $this->baseUrl = (string) $resolved['base_url'];
        $this->dailyQuotaPerTeacher = (int) $resolved['daily_quota_per_teacher'];
        $this->maxQuestionsPerRequest = (int) $resolved['max_questions_per_request'];
        $this->timeoutSeconds = (int) $resolved['timeout_seconds'];

        $this->hasSavedDbKey = $record !== null && $record->safeDecryptedApiKey() !== '';
        $this->maskedApiKey = (string) $resolved['masked_api_key'];
        $this->apiKeySource = (string) $resolved['api_key_source'];
        $this->apiKeyInput = '';
    }

    public function updatedProvider(string $value): void
    {
        $knownDefaults = [
            'gemini-2.5-flash',
            'gemini-2.5-pro',
            'gemini-2.0-flash',
            'gpt-4o-mini',
            'gpt-4.1-mini',
            'llama-3.3-70b-versatile',
            '',
        ];

        if (in_array(trim($this->model), $knownDefaults, true)) {
            $this->model = AiSetting::defaultModelForProvider($value);
        }

        if ($value === AiSetting::PROVIDER_OPENAI_COMPATIBLE && trim($this->baseUrl) === '') {
            $this->baseUrl = 'https://api.groq.com/openai/v1';
        }
    }

    public function applyModelPreset(string $presetModel): void
    {
        $this->model = trim($presetModel);
    }

    public function saveSettings(): void
    {
        abort_unless(static::canAccess(), 403);

        $rules = [
            'isEnabled' => ['boolean'],
            'provider' => ['required', 'in:gemini,openai,openai_compatible'],
            'model' => ['required', 'string', 'max:100'],
            'apiKeyInput' => ['nullable', 'string', 'max:500'],
            'baseUrl' => ['nullable', 'string', 'max:255'],
            'dailyQuotaPerTeacher' => ['required', 'integer', 'min:1', 'max:200'],
            'maxQuestionsPerRequest' => ['required', 'integer', 'min:1', 'max:100'],
            'timeoutSeconds' => ['required', 'integer', 'min:15', 'max:300'],
        ];

        if ($this->provider === AiSetting::PROVIDER_OPENAI_COMPATIBLE) {
            $rules['baseUrl'] = ['required', 'url', 'max:255'];
        }

        $this->validate($rules, [
            'model.required' => 'Nama model AI wajib diisi.',
            'baseUrl.required' => 'Base URL wajib diisi untuk provider OpenAI-Compatible.',
            'baseUrl.url' => 'Base URL harus berupa tautan valid (diawali https://).',
            'dailyQuotaPerTeacher.min' => 'Kuota harian per guru minimal 1.',
            'maxQuestionsPerRequest.min' => 'Maksimal soal per generate minimal 1.',
        ]);

        $record = AiSetting::currentRecord() ?? new AiSetting();

        $record->is_enabled = $this->isEnabled;
        $record->provider = $this->provider;
        $record->model = trim($this->model);
        $record->base_url = trim($this->baseUrl) !== '' ? trim($this->baseUrl) : null;
        $record->daily_quota_per_teacher = $this->dailyQuotaPerTeacher;
        $record->max_questions_per_request = $this->maxQuestionsPerRequest;
        $record->timeout_seconds = $this->timeoutSeconds;
        $record->updated_by = auth()->id();

        $newKey = trim($this->apiKeyInput);
        if ($newKey !== '') {
            $record->api_key = $newKey;
        }

        $record->save();
        $this->loadFromResolvedConfig();

        Notification::make()
            ->title('Pengaturan AI Berhasil Disimpan')
            ->body($this->isEnabled && $this->maskedApiKey !== ''
                ? 'Fitur Generate Soal AI kini siap digunakan oleh seluruh Guru di menu CBT → Bank & Butir Soal.'
                : 'Konfigurasi tersimpan. Pastikan API Key terisi dan toggle Aktif menyala agar Guru dapat menggunakannya.')
            ->success()
            ->send();
    }

    public function clearSavedApiKey(): void
    {
        abort_unless(static::canAccess(), 403);

        $record = AiSetting::currentRecord();
        if ($record) {
            $record->api_key = null;
            $record->updated_by = auth()->id();
            $record->save();
        }

        $this->lastTestResult = null;
        $this->loadFromResolvedConfig();

        Notification::make()
            ->title('API Key Tersimpan Dihapus')
            ->body('API Key di database telah dikosongkan.')
            ->warning()
            ->send();
    }

    public function testConnection(): void
    {
        abort_unless(static::canAccess(), 403);

        /** @var CbtAiQuestionGeneratorService $service */
        $service = app(CbtAiQuestionGeneratorService::class);
        $result = $service->testConnection([
            'provider' => $this->provider,
            'model' => trim($this->model),
            'api_key' => trim($this->apiKeyInput),
            'base_url' => trim($this->baseUrl),
            'timeout_seconds' => min(45, $this->timeoutSeconds),
        ]);

        $this->lastTestResult = [
            'ok' => $result['ok'],
            'message' => $result['message'],
            'duration_ms' => $result['duration_ms'],
        ];

        $notification = Notification::make()
            ->title($result['ok'] ? 'Koneksi AI Berhasil' : 'Uji Koneksi AI Gagal')
            ->body($result['message']);

        if ($result['ok']) {
            $notification->success()->send();
        } else {
            $notification->danger()->send();
        }
    }

    /**
     * @return array{today_requests: int, today_questions: int, week_requests: int, week_questions: int}
     */
    public function getUsageSummary(): array
    {
        try {
            [$todayStart, $todayEnd] = CbtAiGenerationLog::todayWindowInAppTimezone();
            $weekStart = $todayStart->copy()->subDays(6);

            $todayQuery = CbtAiGenerationLog::query()
                ->where('status', CbtAiGenerationLog::STATUS_SUCCESS)
                ->whereBetween('created_at', [$todayStart, $todayEnd]);

            $weekQuery = CbtAiGenerationLog::query()
                ->where('status', CbtAiGenerationLog::STATUS_SUCCESS)
                ->whereBetween('created_at', [$weekStart, $todayEnd]);

            return [
                'today_requests' => (int) (clone $todayQuery)->count(),
                'today_questions' => (int) (clone $todayQuery)->sum('generated_count'),
                'week_requests' => (int) (clone $weekQuery)->count(),
                'week_questions' => (int) (clone $weekQuery)->sum('generated_count'),
            ];
        } catch (\Throwable) {
            return [
                'today_requests' => 0,
                'today_questions' => 0,
                'week_requests' => 0,
                'week_questions' => 0,
            ];
        }
    }

    /**
     * @return Collection<int, CbtAiGenerationLog>
     */
    public function getRecentLogs(): Collection
    {
        try {
            return CbtAiGenerationLog::query()
                ->with(['user:id,name', 'questionBank:id,title'])
                ->latest('id')
                ->limit(10)
                ->get();
        } catch (\Throwable) {
            return collect();
        }
    }

    /**
     * @return list<string>
     */
    public function getModelPresetsForActiveProvider(): array
    {
        return match ($this->provider) {
            AiSetting::PROVIDER_OPENAI => ['gpt-4o-mini', 'gpt-4.1-mini', 'gpt-4o'],
            AiSetting::PROVIDER_OPENAI_COMPATIBLE => ['llama-3.3-70b-versatile', 'qwen/qwen-2.5-72b-instruct', 'deepseek-chat'],
            default => ['gemini-2.5-flash', 'gemini-2.5-pro', 'gemini-2.0-flash'],
        };
    }
}
