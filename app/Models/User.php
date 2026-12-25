<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements FilamentUser
{
    use HasFactory, Notifiable;

    public const MAX_ADMIN_ACCOUNTS = 3;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'sso_user_id',
        'name',
        'email',
        'password',
        'role',
        'nip',
        'subject',
        'phone',
        'avatar',
        'sso_synced_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'sso_synced_at' => 'datetime',
        ];
    }

    public function isSsoLinked(): bool
    {
        return $this->sso_user_id !== null;
    }

    public static function adminCount(): int
    {
        return static::query()->where('role', 'admin')->count();
    }

    public static function canCreateMoreAdmins(): bool
    {
        return static::adminCount() < self::MAX_ADMIN_ACCOUNTS;
    }

    public static function remainingAdminSlots(): int
    {
        return max(0, self::MAX_ADMIN_ACCOUNTS - static::adminCount());
    }

    public function canAccessPanel(Panel $panel): bool
    {
        if ($panel->getId() === 'admin') {
            return $this->role === 'admin';
        }

        if ($panel->getId() === 'guru') {
            return in_array($this->role, ['guru', 'admin']);
        }

        return false;
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isGuru(): bool
    {
        return $this->role === 'guru';
    }

    public function academicMaterials(): HasMany
    {
        return $this->hasMany(AcademicMaterial::class);
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function cbtQuestionBanks(): HasMany
    {
        return $this->hasMany(CbtQuestionBank::class, 'user_id');
    }

    public function cbtTeacherClassrooms(): HasMany
    {
        return $this->hasMany(CbtTeacherClassroom::class, 'user_id');
    }
}

