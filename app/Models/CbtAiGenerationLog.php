<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;

class CbtAiGenerationLog extends Model
{
    protected $table = 'cbt_ai_generation_logs';

    public const STATUS_SUCCESS = 'success';

    public const STATUS_FAILED = 'failed';

    public const SOURCE_TOPIC = 'topic';

    public const SOURCE_PINTAR = 'pintar_material';

    public const SOURCE_UPLOAD = 'uploaded_file';

    public const MODE_GENERATE_BANK = 'generate_bank';

    public const MODE_FILL_EMPTY = 'fill_empty';

    public const MODE_REGENERATE_SINGLE = 'regenerate_single';

    protected $fillable = [
        'user_id',
        'question_bank_id',
        'provider',
        'model',
        'source_type',
        'mode',
        'requested_count',
        'generated_count',
        'status',
        'error_message',
        'duration_ms',
    ];

    protected function casts(): array
    {
        return [
            'requested_count' => 'integer',
            'generated_count' => 'integer',
            'duration_ms' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function questionBank(): BelongsTo
    {
        return $this->belongsTo(CbtQuestionBank::class, 'question_bank_id');
    }

    /**
     * Hitung jumlah request generate AI sukses oleh guru pada hari ini (WIB).
     */
    public static function usedTodayByUser(int $userId): int
    {
        try {
            if (! Schema::hasTable('cbt_ai_generation_logs')) {
                return 0;
            }
        } catch (\Throwable) {
            return 0;
        }

        [$start, $end] = self::todayWindowInAppTimezone();

        return self::query()
            ->where('user_id', $userId)
            ->where('status', self::STATUS_SUCCESS)
            ->whereBetween('created_at', [$start, $end])
            ->count();
    }

    /**
     * @return array{0: Carbon, 1: Carbon}
     */
    public static function todayWindowInAppTimezone(): array
    {
        $appTz = (string) config('app.timezone', 'UTC');
        $nowWib = Carbon::now('Asia/Jakarta');

        return [
            $nowWib->copy()->startOfDay()->setTimezone($appTz),
            $nowWib->copy()->endOfDay()->setTimezone($appTz),
        ];
    }

    public function getModeLabelAttribute(): string
    {
        return match ($this->mode) {
            self::MODE_FILL_EMPTY => 'Isi Slot Kosong',
            self::MODE_REGENERATE_SINGLE => 'Buat Ulang 1 Soal',
            default => 'Generate Paket Soal',
        };
    }

    public function getSourceLabelAttribute(): string
    {
        return match ($this->source_type) {
            self::SOURCE_PINTAR => 'Modul PINTAR',
            self::SOURCE_UPLOAD => 'Upload File',
            default => 'Topik / Teks',
        };
    }
}
