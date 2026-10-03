<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolProfile extends Model
{
    protected $fillable = [
        'school_name',
        'npsn',
        'accreditation',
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
    ];
}
