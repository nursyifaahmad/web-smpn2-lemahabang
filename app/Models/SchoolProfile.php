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
        'page_banner_image',
        'hero_badge_1_title',
        'hero_badge_1_subtitle',
        'hero_badge_2_title',
        'hero_badge_2_subtitle',
        'stat_1_title',
        'stat_1_subtitle',
        'stat_2_title',
        'stat_2_subtitle',
        'stat_3_title',
        'stat_3_subtitle',
        'stat_4_title',
        'stat_4_subtitle',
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

    public function getPageBannerImageUrlAttribute(): string
    {
        $path = trim((string) $this->page_banner_image);
        if ($path !== '') {
            if (str_starts_with($path, 'http') || str_starts_with($path, 'assets/')) {
                return asset($path);
            }

            return asset('storage/' . $path);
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

    public function resolveStat1Title(): string
    {
        $custom = trim((string) $this->stat_1_title);
        if ($custom !== '') {
            return $custom;
        }

        $accreditation = trim((string) $this->accreditation);

        return 'Akreditasi ' . ($accreditation !== '' ? $accreditation : 'A');
    }

    public function resolveStat1Subtitle(): string
    {
        $custom = trim((string) $this->stat_1_subtitle);

        return $custom !== '' ? $custom : 'BAN-S/M Unggul';
    }

    public function resolveStat2Title(int $guruCount): string
    {
        $custom = trim((string) $this->stat_2_title);
        if ($custom === '') {
            return $guruCount . ' Guru';
        }

        return str_replace(['{guru}', '{total}'], (string) $guruCount, $custom);
    }

    public function resolveStat2Subtitle(): string
    {
        $custom = trim((string) $this->stat_2_subtitle);

        return $custom !== '' ? $custom : 'Tenaga Pendidik';
    }

    public function resolveStat3Title(): string
    {
        $custom = trim((string) $this->stat_3_title);

        return $custom !== '' ? $custom : 'Adiwiyata';
    }

    public function resolveStat3Subtitle(): string
    {
        $custom = trim((string) $this->stat_3_subtitle);

        return $custom !== '' ? $custom : 'Sekolah Asri & Hijau';
    }

    public function resolveStat4Title(int $staffCount): string
    {
        $custom = trim((string) $this->stat_4_title);
        if ($custom === '') {
            return $staffCount . ' Staf TU';
        }

        return str_replace(['{staf}', '{staff}', '{total}'], (string) $staffCount, $custom);
    }

    public function resolveStat4Subtitle(): string
    {
        $custom = trim((string) $this->stat_4_subtitle);

        return $custom !== '' ? $custom : 'Tenaga Kependidikan';
    }
}
