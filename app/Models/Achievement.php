<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Achievement extends Model
{
    protected $fillable = [
        'title',
        'winner_name',
        'level',
        'year',
        'photo',
        'description',
    ];
}
