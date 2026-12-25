<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class CbtStudent extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'cbt_students';

    protected $fillable = [
        'idp_student_id',
        'idp_school_class_id',
        'nisn',
        'raw_nis_nisn',
        'name',
        'grade',
        'classroom',
        'exam_room',
        'is_active',
        'synced_at',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'idp_student_id' => 'integer',
            'idp_school_class_id' => 'integer',
            'is_active' => 'boolean',
            'synced_at' => 'datetime',
        ];
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(CbtStudentAttempt::class, 'student_id');
    }

    /**
     * Normalisasi input NIS/NISN agar toleran terhadap spasi, titik, dan tanda hubung.
     */
    public static function normalizeNisToken(string $value): string
    {
        return strtoupper((string) preg_replace('/[\s\.\-\_]+/', '', trim($value)));
    }

    /**
     * Pecah format gabungan NIS / NISN (mis. "262707001 / 0091234567") menjadi daftar token kandidat.
     *
     * @return list<string>
     */
    public static function extractCandidateTokens(?string $stored): array
    {
        $raw = trim((string) $stored);
        if ($raw === '') {
            return [];
        }

        $tokens = [];
        $fullNormalized = self::normalizeNisToken($raw);
        if ($fullNormalized !== '') {
            $tokens[] = $fullNormalized;
        }

        $parts = preg_split('/[\/|,]+/', $raw) ?: [];
        foreach ($parts as $part) {
            $normalizedPart = self::normalizeNisToken($part);
            if ($normalizedPart !== '' && mb_strlen($normalizedPart) >= 4) {
                $tokens[] = $normalizedPart;
            }
        }

        return array_values(array_unique($tokens));
    }

    /**
     * Ambil token NISN/NIS utama dari format JurnalGuru (prioritaskan NISN 10 digit bila ada).
     */
    public static function extractPrimaryNis(?string $raw): ?string
    {
        $trimmed = trim((string) $raw);
        if ($trimmed === '') {
            return null;
        }

        $parts = preg_split('/[\/|,]+/', $trimmed) ?: [];
        $cleanParts = [];
        foreach ($parts as $part) {
            $normalized = self::normalizeNisToken($part);
            if ($normalized !== '') {
                $cleanParts[] = $normalized;
            }
        }

        if ($cleanParts === []) {
            return null;
        }

        // Prioritaskan token 10 digit numerik (format standar NISN nasional)
        foreach (array_reverse($cleanParts) as $part) {
            if (preg_match('/^\d{10}$/', $part)) {
                return $part;
            }
        }

        // Fallback: ambil token terakhir yang paling panjang (maks. 40 karakter)
        usort($cleanParts, fn (string $a, string $b): int => strlen($b) <=> strlen($a));

        return mb_substr($cleanParts[0], 0, 40);
    }

    /**
     * Normalisasi label rombel agar "VII-A", "7A", "7-A", dan "vii a" cocok secara konsisten.
     */
    public static function normalizeClassroomKey(?string $value): string
    {
        $raw = strtoupper(trim((string) $value));
        if ($raw === '') {
            return '';
        }

        $raw = preg_replace('/^KELAS\s+/u', '', $raw) ?? $raw;
        $raw = preg_replace('/^VIII(?=\s*[-_\s]*[A-Z0-9])/u', '8', $raw) ?? $raw;
        $raw = preg_replace('/^VII(?=\s*[-_\s]*[A-Z0-9])/u', '7', $raw) ?? $raw;
        $raw = preg_replace('/^IX(?=\s*[-_\s]*[A-Z0-9])/u', '9', $raw) ?? $raw;

        return (string) preg_replace('/[\s\-\_]+/', '', $raw);
    }

    public function matchesNisInput(string $rawInput): bool
    {
        $trimmed = trim($rawInput);
        $normalized = self::normalizeNisToken($trimmed);
        if ($trimmed === '' || $normalized === '') {
            return false;
        }

        if (strcasecmp(trim((string) $this->nisn), $trimmed) === 0) {
            return true;
        }

        if (mb_strlen($normalized) < 4) {
            return false;
        }

        $candidates = array_values(array_unique(array_merge(
            self::extractCandidateTokens($this->nisn),
            self::extractCandidateTokens($this->raw_nis_nisn),
        )));

        return in_array($normalized, $candidates, true);
    }

    /**
     * Cari siswa aktif berdasarkan NIS atau NISN (mendukung format gabungan dari JurnalGuru).
     *
     * @return array{status: 'matched'|'not_found'|'ambiguous', student: self|null}
     */
    public static function findActiveByNisInput(string $rawInput): array
    {
        $trimmed = trim($rawInput);
        $normalized = self::normalizeNisToken($trimmed);

        if ($trimmed === '' || $normalized === '') {
            return ['status' => 'not_found', 'student' => null];
        }

        // Fast path: kecocokan persis kolom nisn
        $exact = self::query()
            ->where('is_active', true)
            ->where(function ($q) use ($trimmed, $normalized): void {
                $q->where('nisn', $trimmed);
                if ($normalized !== $trimmed) {
                    $q->orWhere('nisn', $normalized);
                }
            })
            ->get();

        if ($exact->count() === 1) {
            return ['status' => 'matched', 'student' => $exact->first()];
        }

        if ($exact->count() > 1) {
            return ['status' => 'ambiguous', 'student' => null];
        }

        if (mb_strlen($normalized) < 4) {
            return ['status' => 'not_found', 'student' => null];
        }

        // Fallback: cari pada raw_nis_nisn / pecahan NIS & NISN
        $candidates = self::query()
            ->where('is_active', true)
            ->where(function ($q) use ($normalized, $trimmed): void {
                $q->where('nisn', 'like', '%' . $normalized . '%')
                    ->orWhere('raw_nis_nisn', 'like', '%' . $normalized . '%')
                    ->orWhere('raw_nis_nisn', 'like', '%' . $trimmed . '%');
            })
            ->get()
            ->filter(fn (self $student): bool => $student->matchesNisInput($trimmed))
            ->values();

        if ($candidates->count() === 1) {
            return ['status' => 'matched', 'student' => $candidates->first()];
        }

        if ($candidates->count() > 1) {
            return ['status' => 'ambiguous', 'student' => null];
        }

        return ['status' => 'not_found', 'student' => null];
    }
}
