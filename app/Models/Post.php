<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Post extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'category',
        'content',
        'thumbnail',
        'is_published',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    protected static function booted()
    {
        static::creating(function ($post) {
            if (empty($post->slug)) {
                $post->slug = Str::slug($post->title) . '-' . Str::random(5);
            }
            if ($post->is_published && empty($post->published_at)) {
                $post->published_at = now();
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true)->orderBy('published_at', 'desc');
    }

    public function getExcerpt(int $limit = 120): string
    {
        return \App\Support\TextHelper::excerpt($this->content, $limit);
    }

    public function getExcerptAttribute(): string
    {
        return $this->getExcerpt(120);
    }

    public function getIsNewAttribute(): bool
    {
        $date = $this->published_at ?? $this->created_at;
        return $date && $date->greaterThanOrEqualTo(now()->subDays(3));
    }

    public function getFormattedPublishedAtAttribute(): string
    {
        $date = $this->published_at ?? $this->created_at;
        if (!$date) {
            return '';
        }
        return 'Published on : ' . $date->copy()->timezone('Asia/Jakarta')->locale('id')->translatedFormat('H.i \W\I\B, l, d F Y');
    }
}
