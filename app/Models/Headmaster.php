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
        'birth_place_date',
        'address',
        'religion',
        'rank_group',
        'education',
        'period_start',
        'period_end',
        'period_label',
        'photo',
        'is_current',
        'order_number',
        'bio',
        'quote',
        'achievements',
    ];

    public function hasBiodata(): bool
    {
        return !empty($this->nip)
            || !empty($this->birth_place_date)
            || !empty($this->address)
            || !empty($this->religion)
            || !empty($this->rank_group)
            || !empty($this->education);
    }

    public function getEducationListAttribute(): array
    {
        if (empty($this->education)) {
            return [];
        }

        $lines = preg_split('/\r\n|\r|\n/', trim($this->education));
        $items = [];

        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '') {
                continue;
            }

            // If a single line contains multiple hyphen-separated entries (e.g. "- SD - SMP - SMA")
            if (str_contains($trimmed, ' - ')) {
                $subParts = explode(' - ', $trimmed);
                foreach ($subParts as $part) {
                    $cleanedPart = trim(ltrim(trim($part), "-*• \t"));
                    if ($cleanedPart !== '') {
                        $items[] = $cleanedPart;
                    }
                }
            } else {
                $cleaned = trim(ltrim($trimmed, "-*• \t"));
                if ($cleaned !== '') {
                    $items[] = $cleaned;
                }
            }
        }

        return $items;
    }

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

    public function getFormattedNipAttribute(): string
    {
        if (empty($this->nip)) {
            return '-';
        }
        $digits = preg_replace('/\D/', '', $this->nip);
        if (strlen($digits) === 18) {
            return substr($digits, 0, 8) . ' ' . substr($digits, 8, 6) . ' ' . substr($digits, 14, 1) . ' ' . substr($digits, 15, 3);
        }
        return $this->nip;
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
