<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CbtViolationLog extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'cbt_violations_log';

    protected $fillable = [
        'attempt_id',
        'violation_type',
        'description',
        'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function attempt(): BelongsTo
    {
        return $this->belongsTo(CbtStudentAttempt::class, 'attempt_id');
    }
}
