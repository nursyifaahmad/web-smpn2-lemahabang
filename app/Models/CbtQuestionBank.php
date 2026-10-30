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

    protected $fillable = [
        'subject_id',
        'user_id',
        'title',
        'grade',
        'description',
        'total_questions',
    ];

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
        return $this->hasMany(CbtQuestion::class, 'question_bank_id');
    }

    public function exams(): HasMany
    {
        return $this->hasMany(CbtExam::class, 'question_bank_id');
    }
}
