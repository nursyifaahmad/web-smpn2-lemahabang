<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Facility extends Model
{
    protected $fillable = [
        'name',
        'description',
        'photo',
        'sort_order',
    ];

    public function getPhotoUrlAttribute(): string
    {
        if ($this->photo) {
            if (str_starts_with($this->photo, 'http') || str_starts_with($this->photo, 'assets/')) {
                return asset($this->photo);
            }
            return asset('storage/' . $this->photo);
        }

        return asset('assets/img/service-1.jpg');
    }
}
