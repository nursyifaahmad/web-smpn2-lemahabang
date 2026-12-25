<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolProfile extends Model
{
    protected $fillable = [
        'school_name',
        'npsn',
        'accreditation',
        'hero_image',
        'hero_badge_1_title',
        'hero_badge_1_subtitle',
        'hero_badge_2_title',
        'hero_badge_2_subtitle',
        'welcome_title',
        'welcome_message',
        'headmaster_name',
        'headmaster_photo',
        'headmaster_bio',
        'vision',
        'mission',
        'phone',
        'email',
        'address',
        'maps_embed',
        'facebook_url',
        'instagram_url',
        'youtube_url',
        'teacher_admin_url',
    ];

    /**
     * Resolve external URL for the navbar Administrasi Guru button.
     */
    public function getTeacherAdminLinkAttribute(): ?string
    {
        $url = trim((string) $this->teacher_admin_url);
        if ($url === '') {
            return null;
        }

        if (str_starts_with($url, 'http://') || str_starts_with($url, 'https://') || str_starts_with($url, '/')) {
            return $url;
        }

        return 'https://' . $url;
    }

    public function getHeroImageUrlAttribute(): string
    {
        if ($this->hero_image) {
            if (str_starts_with($this->hero_image, 'http') || str_starts_with($this->hero_image, 'assets/')) {
                return asset($this->hero_image);
            }
            return asset('storage/' . $this->hero_image);
        }

        return asset('assets/img/carousel-1.jpg');
    }

    public function getHeadmasterPhotoUrlAttribute(): string
    {
        if ($this->headmaster_photo) {
            if (str_starts_with($this->headmaster_photo, 'http') || str_starts_with($this->headmaster_photo, 'assets/')) {
                return asset($this->headmaster_photo);
            }
            return asset('storage/' . $this->headmaster_photo);
        }

        return asset('assets/img/avatar-1.png');
    }
}
