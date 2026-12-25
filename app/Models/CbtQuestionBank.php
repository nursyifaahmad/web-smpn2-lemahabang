<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CbtQuestionBank extends Model
{
    use HasFactory;

    protected $table = 'cbt_question_banks';

    public const MODE_PILIHAN_GANDA = 'pilihan_ganda';

    public const MODE_URAIAN = 'uraian';

    public const MODE_KOMBINASI = 'kombinasi';

    protected $fillable = [
        'subject_id',
        'user_id',
        'title',
        'grade',
        'question_mode',
        'description',
        'total_questions',
    ];

    protected function casts(): array
    {
        return [
            'total_questions' => 'integer',
        ];
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(CbtSubject::class, 'subject_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function questions(): HasMany
    {
        return $this->hasMany(CbtQuestion::class, 'question_bank_id')
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function exams(): HasMany
    {
        return $this->hasMany(CbtExam::class, 'question_bank_id');
    }

    public function getQuestionModeLabelAttribute(): string
    {
        return match ($this->question_mode) {
            self::MODE_URAIAN => 'Esai / Uraian',
            self::MODE_KOMBINASI => 'Kombinasi (PG + Esai)',
            default => 'Pilihan Ganda',
        };
    }

    public function getFilledQuestionsCountAttribute(): int
    {
        $questions = $this->relationLoaded('questions')
            ? $this->questions
            : $this->questions()->with('options')->get();

        return $questions->filter(fn (CbtQuestion $q): bool => $q->isComplete())->count();
    }

    public function getTotalWeightAttribute(): float
    {
        $questions = $this->relationLoaded('questions')
            ? $this->questions
            : $this->questions()->get(['id', 'score_weight']);

        return round((float) $questions->sum('score_weight'), 2);
    }
}
