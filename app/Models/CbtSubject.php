<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CbtSubject extends Model
{
    use HasFactory;

    protected $table = 'cbt_subjects';

    protected $fillable = [
        'idp_subject_id',
        'name',
        'code',
    ];

    public function questionBanks(): HasMany
    {
        return $this->hasMany(CbtQuestionBank::class, 'subject_id');
    }

    public function exams(): HasMany
    {
        return $this->hasMany(CbtExam::class, 'subject_id');
    }
}
