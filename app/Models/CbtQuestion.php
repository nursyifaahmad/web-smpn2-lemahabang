<?php

namespace App\Models;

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

    public function questionBank(): BelongsTo
    {
        return $this->belongsTo(CbtQuestionBank::class, 'question_bank_id');
    }

    public function options(): HasMany
    {
        return $this->hasMany(CbtQuestionOption::class, 'question_id');
    }

    public function answers(): HasMany
    {
        return $this->hasMany(CbtStudentAnswer::class, 'question_id');
    }
}
