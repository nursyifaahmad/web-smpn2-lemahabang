<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class AcademicMaterial extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'subject',
        'grade',
        'description',
        'pdf_file',
        'download_count',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'download_count' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    protected static function booted()
    {
        static::creating(function ($material) {
            if (empty($material->slug)) {
                $material->slug = Str::slug($material->title) . '-' . Str::random(5);
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true)->latest();
    }

    public function getGradeBadgeClassAttribute(): string
    {
        return match ($this->grade) {
            'VII' => 'badge-grade-vii',
            'VIII' => 'badge-grade-viii',
            'IX' => 'badge-grade-ix',
            default => 'badge-grade-all',
        };
    }
}
