<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CbtStudent extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'cbt_students';

    protected $fillable = [
        'nisn',
        'name',
        'grade',
        'classroom',
        'exam_room',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function attempts(): HasMany
    {
        return $this->hasMany(CbtStudentAttempt::class, 'student_id');
    }
}
