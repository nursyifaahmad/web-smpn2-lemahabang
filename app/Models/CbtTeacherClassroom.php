<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CbtTeacherClassroom extends Model
{
    protected $table = 'cbt_teacher_classrooms';

    protected $fillable = [
        'user_id',
        'idp_school_class_id',
        'grade',
        'classroom',
        'idp_subject_id',
        'subject_name',
        'academic_year_label',
        'synced_at',
    ];

    protected function casts(): array
    {
        return [
            'idp_school_class_id' => 'integer',
            'idp_subject_id' => 'integer',
            'synced_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
