<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CbtExam extends Model
{
    use HasFactory;

    protected $table = 'cbt_exams';

    protected $fillable = [
        'subject_id',
        'question_bank_id',
        'title',
        'exam_type',
        'grade',
        'duration_minutes',
        'start_time',
        'end_time',
        'randomize_questions',
        'randomize_options',
        'max_violations',
        'is_active',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'randomize_questions' => 'boolean',
        'randomize_options' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function subject(): BelongsTo
    {
        return $this->belongsTo(CbtSubject::class, 'subject_id');
    }

    public function questionBank(): BelongsTo
    {
        return $this->belongsTo(CbtQuestionBank::class, 'question_bank_id');
    }

    public function sessions(): HasMany
    {
        return $this->hasMany(CbtExamSession::class, 'exam_id');
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(CbtStudentAttempt::class, 'exam_id');
    }
}
