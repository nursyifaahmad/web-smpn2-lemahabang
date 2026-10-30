<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CbtStudentAttempt extends Model
{
    use HasFactory;

    protected $table = 'cbt_student_attempts';

    protected $fillable = [
        'exam_id',
        'student_id',
        'session_id',
        'started_at',
        'submitted_at',
        'remaining_seconds',
        'violation_count',
        'is_locked',
        'lock_reason',
        'score',
        'status',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'submitted_at' => 'datetime',
        'is_locked' => 'boolean',
        'score' => 'decimal:2',
    ];

    public function exam(): BelongsTo
    {
        return $this->belongsTo(CbtExam::class, 'exam_id');
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(CbtStudent::class, 'student_id');
    }

    public function session(): BelongsTo
    {
        return $this->belongsTo(CbtExamSession::class, 'session_id');
    }

    public function answers(): HasMany
    {
        return $this->hasMany(CbtStudentAnswer::class, 'attempt_id');
    }

    public function violations(): HasMany
    {
        return $this->hasMany(CbtViolationLog::class, 'attempt_id');
    }
}
