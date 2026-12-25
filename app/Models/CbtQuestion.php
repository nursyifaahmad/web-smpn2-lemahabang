<?php

namespace App\Models;

use App\Support\RichTextSanitizer;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CbtQuestion extends Model
{
    use HasFactory;

    protected $table = 'cbt_questions';

    protected $fillable = [
        'question_bank_id',
        'question_text',
        'question_image',
        'type',
        'score_weight',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'score_weight' => 'float',
            'sort_order' => 'integer',
        ];
    }

    public function questionBank(): BelongsTo
    {
        return $this->belongsTo(CbtQuestionBank::class, 'question_bank_id');
    }

    public function options(): HasMany
    {
        return $this->hasMany(CbtQuestionOption::class, 'question_id')->orderBy('id');
    }

    public function answers(): HasMany
    {
        return $this->hasMany(CbtStudentAnswer::class, 'question_id');
    }

    /**
     * Status kelengkapan butir soal: 'complete' | 'partial' | 'empty'
     */
    public function completionStatus(): string
    {
        $hasText = RichTextSanitizer::hasMeaningfulContent($this->question_text)
            || trim((string) $this->question_image) !== '';

        if ($this->type === 'uraian') {
            return $hasText ? 'complete' : 'empty';
        }

        $options = $this->relationLoaded('options')
            ? $this->options
            : $this->options()->get();

        $filledOptions = $options->filter(fn (CbtQuestionOption $opt): bool => (
            RichTextSanitizer::hasMeaningfulContent($opt->option_text)
            || trim((string) $opt->option_image) !== ''
        ));
        $hasCorrect = $filledOptions->contains(fn (CbtQuestionOption $opt): bool => (bool) $opt->is_correct);

        if ($hasText && $filledOptions->count() >= 2 && $hasCorrect) {
            return 'complete';
        }

        if ($hasText || $filledOptions->isNotEmpty()) {
            return 'partial';
        }

        return 'empty';
    }

    public function isComplete(): bool
    {
        return $this->completionStatus() === 'complete';
    }
}
