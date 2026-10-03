<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SpmbInfo extends Model
{
    protected $fillable = [
        'academic_year',
        'title',
        'requirements',
        'schedule_timeline',
        'registration_flow',
        'brochure_file',
        'contact_person',
        'external_registration_url',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }
}
