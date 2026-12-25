<?php

namespace App\Services;

use App\Models\CbtStudent;
use App\Models\CbtSubject;
use App\Models\CbtTeacherClassroom;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class CbtRosterSyncService
{
    public function __construct(
        private readonly SsoSignatureService $signatures
    ) {}

    public function isReady(): bool
    {
        return (bool) config('sso.enabled')
            && trim((string) config('sso.idp_url')) !== ''
            && trim((string) config('sso.shared_secret')) !== ''
            && trim((string) config('sso.client_id')) !== '';
    }

    /**
     * Sinkronkan kelas ajar, mata pelajaran, dan daftar murid aktif milik guru dari Web Administrasi Guru (IdP).
     *
     * @return array{
     *     academic_year: string,
     *     subjects_synced: int,
     *     classrooms_synced: int,
     *     students_synced: int,
     *     students_deactivated: int,
     *     skipped_without_nisn: int
     * }
     */
    public function syncForTeacher(User $teacher): array
    {
        if (! $teacher->isGuru()) {
            throw new RuntimeException('Sinkronisasi roster CBT hanya berlaku untuk akun Guru.');
        }

        if (! $teacher->isSsoLinked()) {
            throw new RuntimeException('Akun Guru Anda belum tertaut SSO dengan Web Administrasi Guru.');
        }

        if (! $this->isReady()) {
            throw new RuntimeException('Integrasi SSO Web Administrasi Guru belum aktif atau belum lengkap.');
        }

        $payload = [
            'client_id' => (string) config('sso.client_id'),
            'sso_user_id' => (int) $teacher->sso_user_id,
        ];

        $rawBody = json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
        $timestamp = time();
        $signature = $this->signatures->sign($rawBody, $timestamp, (string) config('sso.shared_secret'));

        try {
            $response = Http::timeout((int) config('sso.timeout', 10))
                ->withOptions(['verify' => (bool) config('sso.verify_ssl', true)])
                ->withHeaders([
                    'Accept' => 'application/json',
                    'X-SSO-Timestamp' => (string) $timestamp,
                    'X-SSO-Signature' => $signature,
                ])
                ->withBody($rawBody, 'application/json')
                ->post(rtrim((string) config('sso.idp_url'), '/') . '/sso/teacher-roster');
        } catch (Throwable $e) {
            report($e);

            throw new RuntimeException('Gagal terhubung ke server Web Administrasi Guru. Silakan coba beberapa saat lagi.');
        }

        if (! $response->successful()) {
            $error = (string) ($response->json('error') ?? '');
            $message = match ($error) {
                'invalid_signature', 'invalid_client' => 'Konfigurasi kunci SSO antar server tidak cocok. Hubungi Administrator.',
                'user_inactive' => 'Akun Anda sedang dinonaktifkan di Web Administrasi Guru.',
                'role_not_allowed' => 'Sinkronisasi roster hanya berlaku untuk akun Guru.',
                default => 'Server Web Administrasi Guru menolak permintaan sinkronisasi roster (HTTP ' . $response->status() . ').',
            };

            throw new RuntimeException($message);
        }

        $data = $response->json();
        if (! is_array($data)) {
            throw new RuntimeException('Respons data roster dari Web Administrasi Guru tidak valid.');
        }

        return $this->applyRosterPayload($teacher, $data);
    }

    /**
     * Sinkronisasi otomatis yang aman saat login SSO (tidak menghalangi login bila server IdP lambat/offline).
     *
     * @return array<string, mixed>|null
     */
    public function syncForTeacherSafely(User $teacher): ?array
    {
        if (! $teacher->isGuru() || ! $teacher->isSsoLinked() || ! $this->isReady()) {
            return null;
        }

        try {
            return $this->syncForTeacher($teacher);
        } catch (Throwable $e) {
            report($e);

            return null;
        }
    }

    /**
     * Terapkan payload roster dari IdP ke tabel cbt_subjects, cbt_teacher_classrooms, dan cbt_students.
     *
     * @param  array<string, mixed>  $data
     * @return array{
     *     academic_year: string,
     *     subjects_synced: int,
     *     classrooms_synced: int,
     *     students_synced: int,
     *     students_deactivated: int,
     *     skipped_without_nisn: int
     * }
     */
    public function applyRosterPayload(User $teacher, array $data): array
    {
        $now = now();
        $academicYearLabel = trim((string) data_get($data, 'academic_year.label', ''));
        $subjectsPayload = is_array($data['subjects'] ?? null) ? $data['subjects'] : [];
        $classroomsPayload = is_array($data['classrooms'] ?? null) ? $data['classrooms'] : [];
        $studentsPayload = is_array($data['students'] ?? null) ? $data['students'] : [];

        return DB::transaction(function () use (
            $teacher,
            $now,
            $academicYearLabel,
            $subjectsPayload,
            $classroomsPayload,
            $studentsPayload
        ): array {
            // 1. Upsert Mata Pelajaran CBT
            $subjectsSynced = 0;
            foreach ($subjectsPayload as $row) {
                if (! is_array($row)) {
                    continue;
                }

                $idpSubjectId = isset($row['idp_subject_id']) && is_numeric($row['idp_subject_id'])
                    ? (int) $row['idp_subject_id']
                    : null;
                $name = trim((string) ($row['name'] ?? ''));
                $code = strtoupper(trim((string) ($row['code'] ?? '')));

                if ($name === '') {
                    continue;
                }

                $subject = null;
                if ($idpSubjectId !== null) {
                    $subject = CbtSubject::query()->where('idp_subject_id', $idpSubjectId)->first();
                }
                if (! $subject && $code !== '') {
                    $subject = CbtSubject::query()->where('code', $code)->first();
                }
                if (! $subject) {
                    $subject = CbtSubject::query()->whereRaw('LOWER(name) = ?', [mb_strtolower($name)])->first();
                }

                if ($subject) {
                    $updates = ['name' => $name];
                    if ($idpSubjectId !== null && $subject->idp_subject_id === null) {
                        $updates['idp_subject_id'] = $idpSubjectId;
                    }
                    $subject->update($updates);
                } else {
                    $resolvedCode = $this->resolveUniqueSubjectCode($code, $name, $idpSubjectId);
                    CbtSubject::query()->create([
                        'idp_subject_id' => $idpSubjectId,
                        'name' => $name,
                        'code' => $resolvedCode,
                    ]);
                }

                $subjectsSynced++;
            }

            // 2. Refresh Peta Kelas Ajar Guru
            CbtTeacherClassroom::query()->where('user_id', $teacher->id)->delete();

            $syncedSchoolClassIds = [];
            $classroomsSynced = 0;
            foreach ($classroomsPayload as $row) {
                if (! is_array($row)) {
                    continue;
                }

                $schoolClassId = isset($row['idp_school_class_id']) && is_numeric($row['idp_school_class_id'])
                    ? (int) $row['idp_school_class_id']
                    : 0;
                $classroomName = trim((string) ($row['classroom'] ?? ''));
                $grade = $this->normalizeGrade((string) ($row['grade'] ?? ''), $classroomName);

                if ($schoolClassId <= 0 || $classroomName === '') {
                    continue;
                }

                $syncedSchoolClassIds[$schoolClassId] = $schoolClassId;

                CbtTeacherClassroom::query()->create([
                    'user_id' => $teacher->id,
                    'idp_school_class_id' => $schoolClassId,
                    'grade' => $grade,
                    'classroom' => $classroomName,
                    'idp_subject_id' => isset($row['idp_subject_id']) && is_numeric($row['idp_subject_id'])
                        ? (int) $row['idp_subject_id']
                        : null,
                    'subject_name' => isset($row['subject_name']) ? trim((string) $row['subject_name']) : null,
                    'academic_year_label' => $academicYearLabel !== '' ? $academicYearLabel : null,
                    'synced_at' => $now,
                ]);
                $classroomsSynced++;
            }

            // 3. Upsert Data Siswa Aktif dari Rombel yang Diajar Guru
            $studentsSynced = 0;
            $skippedWithoutNisn = 0;
            $activeIdpStudentIdsByClass = [];

            foreach ($studentsPayload as $row) {
                if (! is_array($row)) {
                    continue;
                }

                $idpStudentId = isset($row['idp_student_id']) && is_numeric($row['idp_student_id'])
                    ? (int) $row['idp_student_id']
                    : 0;
                $schoolClassId = isset($row['idp_school_class_id']) && is_numeric($row['idp_school_class_id'])
                    ? (int) $row['idp_school_class_id']
                    : 0;
                $fullName = trim((string) ($row['full_name'] ?? ''));
                $rawNisNisn = isset($row['nis_nisn']) ? trim((string) $row['nis_nisn']) : '';
                $classroomName = trim((string) ($row['classroom'] ?? ''));
                $grade = $this->normalizeGrade((string) ($row['grade'] ?? ''), $classroomName);

                if ($idpStudentId <= 0 || $fullName === '') {
                    continue;
                }

                $primaryNis = CbtStudent::extractPrimaryNis($rawNisNisn);
                if ($primaryNis === null) {
                    $skippedWithoutNisn++;

                    continue;
                }

                if ($schoolClassId > 0) {
                    $activeIdpStudentIdsByClass[$schoolClassId][] = $idpStudentId;
                }

                $student = CbtStudent::query()->where('idp_student_id', $idpStudentId)->first();
                if (! $student) {
                    $student = CbtStudent::query()
                        ->whereNull('idp_student_id')
                        ->where('nisn', $primaryNis)
                        ->first();
                }

                // Hindari bentrok unique constraint nisn jika ada siswa lain yang sudah memakai NISN sama
                $nisConflict = CbtStudent::query()
                    ->where('nisn', $primaryNis)
                    ->when($student, fn ($q) => $q->where('id', '!=', $student->id))
                    ->exists();

                $safeNisn = $nisConflict ? mb_substr($primaryNis . '-' . $idpStudentId, 0, 40) : $primaryNis;

                if ($student) {
                    $student->update([
                        'idp_student_id' => $idpStudentId,
                        'idp_school_class_id' => $schoolClassId > 0 ? $schoolClassId : $student->idp_school_class_id,
                        'nisn' => $safeNisn,
                        'raw_nis_nisn' => $rawNisNisn !== '' ? mb_substr($rawNisNisn, 0, 60) : null,
                        'name' => $fullName,
                        'grade' => $grade,
                        'classroom' => $classroomName !== '' ? $classroomName : $student->classroom,
                        'is_active' => true,
                        'synced_at' => $now,
                    ]);
                } else {
                    CbtStudent::query()->create([
                        'idp_student_id' => $idpStudentId,
                        'idp_school_class_id' => $schoolClassId > 0 ? $schoolClassId : null,
                        'nisn' => $safeNisn,
                        'raw_nis_nisn' => $rawNisNisn !== '' ? mb_substr($rawNisNisn, 0, 60) : null,
                        'name' => $fullName,
                        'grade' => $grade,
                        'classroom' => $classroomName !== '' ? $classroomName : $grade,
                        'exam_room' => $classroomName !== '' ? 'Kelas ' . $classroomName : 'Ruang Kelas',
                        'is_active' => true,
                        'synced_at' => $now,
                        'password' => Hash::make(Str::random(32)),
                    ]);
                }

                $studentsSynced++;
            }

            // 4. Nonaktifkan siswa hasil sinkron pada rombel tersebut yang sudah tidak aktif/pindah di JurnalGuru
            $studentsDeactivated = 0;
            foreach (array_values($syncedSchoolClassIds) as $classId) {
                $activeIds = $activeIdpStudentIdsByClass[$classId] ?? [];
                $query = CbtStudent::query()
                    ->whereNotNull('idp_student_id')
                    ->where('idp_school_class_id', $classId)
                    ->where('is_active', true);

                if ($activeIds !== []) {
                    $query->whereNotIn('idp_student_id', $activeIds);
                }

                $studentsDeactivated += $query->update([
                    'is_active' => false,
                    'synced_at' => $now,
                ]);
            }

            return [
                'academic_year' => $academicYearLabel,
                'subjects_synced' => $subjectsSynced,
                'classrooms_synced' => $classroomsSynced,
                'students_synced' => $studentsSynced,
                'students_deactivated' => $studentsDeactivated,
                'skipped_without_nisn' => $skippedWithoutNisn,
            ];
        });
    }

    private function normalizeGrade(string $rawGrade, string $classroom = ''): string
    {
        $g = strtoupper(trim($rawGrade));
        if (in_array($g, ['VII', 'VIII', 'IX'], true)) {
            return $g;
        }
        if ($g === '7' || str_starts_with(strtoupper(trim($classroom)), 'VII') || str_starts_with(trim($classroom), '7')) {
            return str_starts_with(strtoupper(trim($classroom)), 'VIII') ? 'VIII' : 'VII';
        }
        if ($g === '8' || str_starts_with(strtoupper(trim($classroom)), 'VIII') || str_starts_with(trim($classroom), '8')) {
            return 'VIII';
        }
        if ($g === '9' || str_starts_with(strtoupper(trim($classroom)), 'IX') || str_starts_with(trim($classroom), '9')) {
            return 'IX';
        }

        return 'VII';
    }

    private function resolveUniqueSubjectCode(string $rawCode, string $name, ?int $idpSubjectId): string
    {
        $base = strtoupper((string) preg_replace('/[^A-Za-z0-9\-_]+/', '', $rawCode));
        if ($base === '') {
            $base = strtoupper(Str::substr((string) preg_replace('/[^A-Za-z0-9]+/', '', $name), 0, 10));
        }
        if ($base === '') {
            $base = 'MAPEL';
        }
        $base = mb_substr($base, 0, 15);

        $candidate = $base;
        $suffix = 1;
        while (CbtSubject::query()->where('code', $candidate)->exists()) {
            $tag = $idpSubjectId !== null && $suffix === 1 ? (string) $idpSubjectId : (string) $suffix;
            $candidate = mb_substr($base, 0, 20 - strlen($tag) - 1) . '-' . $tag;
            $suffix++;
        }

        return $candidate;
    }
}
