<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CbtExamSession extends Model
{
    use HasFactory;

    protected $table = 'cbt_exam_sessions';

    protected $fillable = [
        'exam_id',
        'session_name',
        'classroom',
        'exam_room',
        'token',
        'supervisor_pin',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function exam(): BelongsTo
    {
        return $this->belongsTo(CbtExam::class, 'exam_id');
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(CbtStudentAttempt::class, 'session_id');
    }
}
