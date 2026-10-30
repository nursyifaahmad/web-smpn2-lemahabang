<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Headmaster extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'nip',
        'period_start',
        'period_end',
        'period_label',
        'photo',
        'is_current',
        'order_number',
        'bio',
        'achievements',
    ];

    protected function casts(): array
    {
        return [
            'is_current' => 'boolean',
            'order_number' => 'integer',
        ];
    }

    public function scopeCurrent($query)
    {
        return $query->where('is_current', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order_number', 'asc');
    }

    public function scopeHistorical($query)
    {
        return $query->where('is_current', false)->orderBy('order_number', 'asc');
    }

    public function getOrderLabelAttribute(): string
    {
        if ($this->order_number === 1) {
            return 'Kepala Sekolah Ke-1 (Perintis)';
        }

        return "Kepala Sekolah Ke-{$this->order_number}";
    }

    public function getPhotoUrlAttribute(): string
    {
        if ($this->photo) {
            if (str_starts_with($this->photo, 'http') || str_starts_with($this->photo, 'assets/')) {
                return asset($this->photo);
            }
            return asset('storage/' . $this->photo);
        }

        return asset('assets/img/avatar-1.png');
    }
}
