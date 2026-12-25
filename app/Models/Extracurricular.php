<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Extracurricular extends Model
{
    protected $fillable = [
        'name',
        'description',
        'logo',
        'photo',
    ];

    public function getLogoUrlAttribute(): string
    {
        if ($this->logo) {
            if (str_starts_with($this->logo, 'http') || str_starts_with($this->logo, 'assets/')) {
                return asset($this->logo);
            }
            return asset('storage/' . $this->logo);
        }

        return asset('assets/img/logopramuka.png');
    }

    public function getPhotoUrlAttribute(): string
    {
        if ($this->photo) {
            if (str_starts_with($this->photo, 'http') || str_starts_with($this->photo, 'assets/')) {
                return asset($this->photo);
            }
            return asset('storage/' . $this->photo);
        }

        return asset('assets/img/service-2.jpg');
    }
}
