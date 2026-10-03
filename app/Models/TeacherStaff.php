<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeacherStaff extends Model
{
    protected $table = 'teachers_and_staff';

    protected $fillable = [
        'name',
        'nip_nuptk',
        'type',
        'role_title',
        'subject',
        'photo',
        'facebook',
        'instagram',
        'whatsapp',
        'tiktok',
        'sort_order',
    ];

    public function scopeGuru($query)
    {
        return $query->where('type', 'guru')->orderBy('sort_order', 'asc');
    }

    public function scopeStafTu($query)
    {
        return $query->where('type', 'staf_tu')->orderBy('sort_order', 'asc');
    }
}
