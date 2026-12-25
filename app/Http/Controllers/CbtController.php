<?php

namespace App\Http\Controllers;

use App\Models\CbtExam;
use App\Models\CbtExamSession;
use App\Models\CbtQuestion;
use App\Models\CbtQuestionOption;
use App\Models\CbtStudent;
use App\Models\CbtStudentAnswer;
use App\Models\CbtStudentAttempt;
use App\Models\CbtViolationLog;
use App\Support\RichTextSanitizer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class CbtController extends Controller
{
    /**
     * Halaman Login Portal CBT Siswa
     */
    public function login(): View|RedirectResponse
    {
        if (session()->has('cbt_student_id')) {
            return redirect()->route('cbt.dashboard');
        }

        return view('cbt.login');
    }

    /**
     * Proses Login Siswa (Cukup NIS atau NISN — akses soal dilindungi Token Ujian Guru)
     */
    public function authenticate(Request $request): RedirectResponse
    {
        $request->validate([
            'nisn' => 'required|string|max:40',
        ], [
            'nisn.required' => 'Masukkan NIS atau NISN Anda terlebih dahulu.',
        ]);

        $lookup = CbtStudent::findActiveByNisInput((string) $request->input('nisn'));

        if ($lookup['status'] === 'ambiguous') {
            return back()->withInput()->with('error', 'Data NIS/NISN terdeteksi ganda. Silakan hubungi Guru pengampu untuk merapikan data siswa di Web Administrasi Guru.');
        }

        $student = $lookup['student'];
        if ($lookup['status'] !== 'matched' || ! $student) {
            return back()->withInput()->with('error', 'NIS atau NISN tidak ditemukan pada daftar siswa aktif. Periksa kembali angka Anda atau hubungi Guru pengampu.');
        }

        session([
            'cbt_student_id' => $student->id,
            'cbt_student_name' => $student->name,
            'cbt_student_nisn' => $student->nisn,
            'cbt_student_grade' => $student->grade,
            'cbt_student_classroom' => $student->classroom,
            'cbt_student_room' => $student->exam_room,
        ]);

        return redirect()->route('cbt.dashboard');
    }

    /**
     * Dashboard Siswa: Menampilkan Daftar Ujian yang Tersedia Sesuai Tingkat & Rombel
     */
    public function dashboard(): View|RedirectResponse
    {
        $student = $this->getAuthenticatedStudent();
        if (! $student) {
            return redirect()->route('cbt.login');
        }

        // Ambil ujian aktif untuk jenjang kelas siswa atau Semua Kelas
        $now = now();
        $studentClassKey = CbtStudent::normalizeClassroomKey($student->classroom);

        $exams = CbtExam::with([
            'subject',
            'questionBank',
            'sessions' => fn ($q) => $q->where('is_active', true),
        ])
            ->where('is_active', true)
            ->where(function ($q) use ($student) {
                $q->where('grade', $student->grade)
                  ->orWhere('grade', 'Semua Kelas');
            })
            ->where('start_time', '<=', $now)
            ->where('end_time', '>=', $now)
            ->get()
            ->filter(function (CbtExam $exam) use ($studentClassKey): bool {
                $activeSessions = $exam->sessions;
                if ($activeSessions->isEmpty()) {
                    return true;
                }

                // Jika semua sesi kosong classroom-nya, terbuka untuk semua kelas di tingkat tersebut.
                // Jika ada sesi dengan filter classroom, siswa wajib cocok dengan minimal 1 sesi terbuka / kelasnya.
                return $activeSessions->contains(function (CbtExamSession $session) use ($studentClassKey): bool {
                    $sessionClassKey = CbtStudent::normalizeClassroomKey($session->classroom);

                    return $sessionClassKey === '' || $sessionClassKey === $studentClassKey;
                });
            })
            ->values();

        // Ambil riwayat attempt siswa
        $attempts = CbtStudentAttempt::where('student_id', $student->id)
            ->get()
            ->keyBy('exam_id');

        return view('cbt.dashboard', compact('student', 'exams', 'attempts'));
    }

    /**
     * Verifikasi Token Ujian Sebelum Masuk Ruang Ujian
     */
    public function verifyToken(Request $request, CbtExam $exam): JsonResponse
    {
        $student = $this->getAuthenticatedStudent();
        if (! $student) {
            return response()->json(['success' => false, 'message' => 'Sesi login telah berakhir.'], 401);
        }

        $request->validate([
            'token' => 'required|string',
        ]);

        $inputToken = strtoupper(trim($request->token));

        // Cari sesi yang aktif dengan token ini
        $matchingSessions = CbtExamSession::where('exam_id', $exam->id)
            ->where('is_active', true)
            ->where('token', $inputToken)
            ->get();

        if ($matchingSessions->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Token ujian tidak valid atau belum dirilis oleh guru pengampu!',
            ], 422);
        }

        $studentClassKey = CbtStudent::normalizeClassroomKey($student->classroom);
        $session = $matchingSessions->first(function (CbtExamSession $item) use ($studentClassKey): bool {
            $sessionClassKey = CbtStudent::normalizeClassroomKey($item->classroom);

            return $sessionClassKey === '' || $sessionClassKey === $studentClassKey;
        });

        if (! $session) {
            $allowedClasses = $matchingSessions->pluck('classroom')->filter()->unique()->implode(', ');

            return response()->json([
                'success' => false,
                'message' => "Token ujian ini khusus untuk kelas {$allowedClasses}, bukan kelas Anda ({$student->classroom}).",
            ], 403);
        }

        // Cari atau buat Student Attempt
        $attempt = CbtStudentAttempt::firstOrCreate(
            [
                'exam_id' => $exam->id,
                'student_id' => $student->id,
            ],
            [
                'session_id' => $session->id,
                'started_at' => now(),
                'remaining_seconds' => $exam->duration_minutes * 60,
                'status' => 'in_progress',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]
        );

        if ($attempt->status === 'submitted') {
            return response()->json([
                'success' => false,
                'message' => 'Anda sudah menyelesaikan ujian ini sebelumnya.',
            ], 403);
        }

        return response()->json([
            'success' => true,
            'redirect' => route('cbt.room', $exam->id),
        ]);
    }

    /**
     * Lembar Ujian Utama (Single-Page CBT Engine)
     */
    public function room(CbtExam $exam): View|RedirectResponse
    {
        $student = $this->getAuthenticatedStudent();
        if (! $student) {
            return redirect()->route('cbt.login');
        }

        $attempt = CbtStudentAttempt::where('exam_id', $exam->id)
            ->where('student_id', $student->id)
            ->first();

        if (! $attempt) {
            return redirect()->route('cbt.dashboard')->with('error', 'Silakan masukkan token ujian terlebih dahulu.');
        }

        if ($attempt->status === 'submitted') {
            return redirect()->route('cbt.result', $exam->id);
        }

        // Hitung sisa waktu aktual
        $elapsedSeconds = now()->diffInSeconds($attempt->started_at);
        $totalAllowedSeconds = $exam->duration_minutes * 60;
        $remainingSeconds = max(0, $totalAllowedSeconds - $elapsedSeconds);

        if ($remainingSeconds <= 0 && $attempt->status !== 'submitted') {
            $this->finalizeAttempt($attempt);
            return redirect()->route('cbt.result', $exam->id);
        }

        // Ambil bank soal yang sudah terisi bermakna (abaikan slot draft kosong termasuk <p><br></p>)
        $questions = CbtQuestion::with('options')
            ->where('question_bank_id', $exam->question_bank_id)
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'asc')
            ->get()
            ->filter(fn (CbtQuestion $q): bool => (
                RichTextSanitizer::hasMeaningfulContent($q->question_text)
                || trim((string) $q->question_image) !== ''
            ))
            ->values();

        // Acak soal secara deterministik per siswa jika diatur randomize
        if ($exam->randomize_questions) {
            // Gunakan seed ID siswa agar urutan konsisten saat refresh
            $seed = (int) ($student->id * 1000 + $exam->id);
            $questionsArray = $questions->all();
            mt_srand($seed);
            shuffle($questionsArray);
            $questions = collect($questionsArray);
        }

        // Format data payload soal ringkas untuk Single-Page App (hemat bandwidth < 50KB)
        $payloadQuestions = $questions->values()->map(function ($q, $index) use ($exam, $student) {
            $options = $q->options;
            if ($exam->randomize_options) {
                $optSeed = (int) ($student->id * 500 + $q->id);
                $optArray = $options->all();
                mt_srand($optSeed);
                shuffle($optArray);
                $options = collect($optArray);
            }

            return [
                'number' => $index + 1,
                'id' => $q->id,
                'text' => RichTextSanitizer::clean($q->question_text),
                'image' => $this->normalizePublicStorageUrl($q->question_image),
                'type' => $q->type,
                'options' => $options->values()->map(function ($opt) {
                    return [
                        'id' => $opt->id,
                        'label' => $opt->option_label,
                        'text' => RichTextSanitizer::clean($opt->option_text),
                        'image' => $this->normalizePublicStorageUrl($opt->option_image),
                    ];
                }),
            ];
        });

        // Ambil jawaban tersimpan sebelumnya
        $savedAnswers = CbtStudentAnswer::where('attempt_id', $attempt->id)
            ->get()
            ->keyBy('question_id')
            ->map(function ($ans) {
                return [
                    'selected_option_id' => $ans->selected_option_id,
                    'is_doubtful' => (bool) $ans->is_doubtful,
                ];
            });

        return view('cbt.room', [
            'student' => $student,
            'exam' => $exam,
            'attempt' => $attempt,
            'questionsJson' => $payloadQuestions->toJson(),
            'savedAnswersJson' => $savedAnswers->toJson(),
            'remainingSeconds' => $remainingSeconds,
            'maxViolations' => $exam->max_violations,
        ]);
    }

    /**
     * API: Simpan Jawaban Siswa (Atomic Fast Upsert < 3ms)
     */
    public function saveAnswer(Request $request, CbtExam $exam): JsonResponse
    {
        $student = $this->getAuthenticatedStudent();
        if (! $student) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $attempt = CbtStudentAttempt::where('exam_id', $exam->id)
            ->where('student_id', $student->id)
            ->first();

        if (! $attempt || $attempt->status === 'submitted') {
            return response()->json(['success' => false, 'message' => 'Ujian telah berakhir.'], 403);
        }

        if ($attempt->is_locked) {
            return response()->json(['success' => false, 'message' => 'Ujian terkunci karena pelanggaran.'], 403);
        }

        $validated = $request->validate([
            'question_id' => 'required|integer|exists:cbt_questions,id',
            'selected_option_id' => 'nullable|integer|exists:cbt_question_options,id',
            'is_doubtful' => 'nullable|boolean',
        ]);

        // Cek kunci jawaban untuk auto-scoring
        $isCorrect = false;
        $score = 0;
        if (! empty($validated['selected_option_id'])) {
            $option = CbtQuestionOption::find($validated['selected_option_id']);
            if ($option && $option->is_correct) {
                $isCorrect = true;
                $question = CbtQuestion::find($validated['question_id']);
                $score = $question ? round((float) $question->score_weight, 2) : 1.0;
            }
        }

        // Fast Atomic Upsert
        CbtStudentAnswer::updateOrCreate(
            [
                'attempt_id' => $attempt->id,
                'question_id' => $validated['question_id'],
            ],
            [
                'selected_option_id' => $validated['selected_option_id'] ?? null,
                'is_doubtful' => $validated['is_doubtful'] ?? false,
                'is_correct' => $isCorrect,
                'score' => $score,
            ]
        );

        return response()->json(['success' => true]);
    }

    /**
     * API: Catat Pelanggaran Anti-Cheat (Ganti Tab / Blur / Keluar Fullscreen)
     */
    public function recordViolation(Request $request, CbtExam $exam): JsonResponse
    {
        $student = $this->getAuthenticatedStudent();
        if (! $student) {
            return response()->json(['success' => false], 401);
        }

        $attempt = CbtStudentAttempt::where('exam_id', $exam->id)
            ->where('student_id', $student->id)
            ->first();

        if (! $attempt || $attempt->status === 'submitted') {
            return response()->json(['success' => false]);
        }

        $type = $request->input('type', 'tab_switch');
        $desc = $request->input('description', 'Meninggalkan halaman ujian');

        // Catat ke log
        CbtViolationLog::create([
            'attempt_id' => $attempt->id,
            'violation_type' => $type,
            'description' => $desc,
            'created_at' => now(),
        ]);

        $attempt->increment('violation_count');
        $attempt->refresh();

        $isLocked = false;
        if ($attempt->violation_count >= $exam->max_violations) {
            $attempt->update([
                'is_locked' => true,
                'lock_reason' => "Terkunci otomatis: mencapai {$attempt->violation_count} kali pelanggaran ({$desc}).",
            ]);
            $isLocked = true;
        }

        return response()->json([
            'success' => true,
            'violation_count' => $attempt->violation_count,
            'max_violations' => $exam->max_violations,
            'is_locked' => $isLocked,
        ]);
    }

    /**
     * API: Buka Kunci Layar Siswa Menggunakan PIN Pengawas Ruang
     */
    public function unlockAttempt(Request $request, CbtExam $exam): JsonResponse
    {
        $student = $this->getAuthenticatedStudent();
        if (! $student) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $attempt = CbtStudentAttempt::where('exam_id', $exam->id)
            ->where('student_id', $student->id)
            ->first();

        if (! $attempt) {
            return response()->json(['success' => false, 'message' => 'Attempt not found'], 404);
        }

        $request->validate([
            'supervisor_pin' => 'required|string',
        ]);

        $inputPin = trim($request->supervisor_pin);

        // Ambil sesi ujian untuk mencocokkan PIN Pengawas
        $session = $attempt->session;
        if (! $session) {
            $session = CbtExamSession::where('exam_id', $exam->id)->first();
        }

        if (! $session || $session->supervisor_pin !== $inputPin) {
            return response()->json([
                'success' => false,
                'message' => 'PIN Pengawas salah! Harap panggil Pengawas Ruang.',
            ], 422);
        }

        // Buka kunci dan berikan kesempatan tambahan (reset hitungan pelanggaran ke 2 agar 1x lagi langsung terkunci jika berulah)
        $attempt->update([
            'is_locked' => false,
            'lock_reason' => null,
            'violation_count' => max(0, $exam->max_violations - 1),
        ]);

        // Catat di log bahwa pengawas membuka kunci
        CbtViolationLog::create([
            'attempt_id' => $attempt->id,
            'violation_type' => 'supervisor_unlocked',
            'description' => 'Ujian dibuka kembali oleh Pengawas Ruang menggunakan PIN resmi.',
            'created_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Ujian berhasil dibuka kembali. Silakan lanjutkan pengerjaan dengan tertib!',
        ]);
    }

    /**
     * Selesaikan Ujian & Hitung Nilai Akhir
     */
    public function finish(Request $request, CbtExam $exam): JsonResponse|RedirectResponse
    {
        $student = $this->getAuthenticatedStudent();
        if (! $student) {
            return redirect()->route('cbt.login');
        }

        $attempt = CbtStudentAttempt::where('exam_id', $exam->id)
            ->where('student_id', $student->id)
            ->first();

        if ($attempt && $attempt->status !== 'submitted') {
            $this->finalizeAttempt($attempt);
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'redirect' => route('cbt.result', $exam->id),
            ]);
        }

        return redirect()->route('cbt.result', $exam->id);
    }

    /**
     * Halaman Hasil Ujian
     */
    public function result(CbtExam $exam): View|RedirectResponse
    {
        $student = $this->getAuthenticatedStudent();
        if (! $student) {
            return redirect()->route('cbt.login');
        }

        $attempt = CbtStudentAttempt::where('exam_id', $exam->id)
            ->where('student_id', $student->id)
            ->firstOrFail();

        $totalQuestions = CbtQuestion::where('question_bank_id', $exam->question_bank_id)
            ->get(['id', 'question_text', 'question_image'])
            ->filter(fn (CbtQuestion $q): bool => (
                RichTextSanitizer::hasMeaningfulContent($q->question_text)
                || trim((string) $q->question_image) !== ''
            ))
            ->count();
        $answeredQuestions = CbtStudentAnswer::where('attempt_id', $attempt->id)
            ->whereNotNull('selected_option_id')
            ->count();

        return view('cbt.result', compact('student', 'exam', 'attempt', 'totalQuestions', 'answeredQuestions'));
    }

    /**
     * Logout Siswa
     */
    public function logout(): RedirectResponse
    {
        session()->forget([
            'cbt_student_id',
            'cbt_student_name',
            'cbt_student_nisn',
            'cbt_student_grade',
            'cbt_student_classroom',
            'cbt_student_room',
        ]);

        return redirect()->route('cbt.login');
    }

    /**
     * Helper: Normalisasi path gambar lampiran soal/opsi ke root-relative "/storage/..."
     */
    private function normalizePublicStorageUrl(?string $path): ?string
    {
        $trimmed = trim((string) $path);
        if ($trimmed === '') {
            return null;
        }

        if (preg_match('/^https?:\/\//i', $trimmed) === 1 || str_starts_with($trimmed, '/')) {
            return $trimmed;
        }

        if (str_starts_with($trimmed, 'storage/')) {
            return '/' . $trimmed;
        }

        return '/storage/' . ltrim($trimmed, '/');
    }

    /**
     * Helper: Ambil data siswa yang sedang login
     */
    private function getAuthenticatedStudent(): ?CbtStudent
    {
        $studentId = session('cbt_student_id');
        if (! $studentId) {
            return null;
        }

        return CbtStudent::query()
            ->where('id', $studentId)
            ->where('is_active', true)
            ->first();
    }

    /**
     * Helper: Finalisasi perhitungan nilai ujian
     */
    private function finalizeAttempt(CbtStudentAttempt $attempt): void
    {
        $exam = $attempt->exam;
        $totalWeight = (float) CbtQuestion::where('question_bank_id', $exam->question_bank_id)
            ->get(['id', 'question_text', 'question_image', 'score_weight'])
            ->filter(fn (CbtQuestion $q): bool => (
                RichTextSanitizer::hasMeaningfulContent($q->question_text)
                || trim((string) $q->question_image) !== ''
            ))
            ->sum('score_weight');
        $earnedScore = (float) CbtStudentAnswer::where('attempt_id', $attempt->id)->sum('score');

        // Normalisasi ke skala 100
        $finalScore = 0;
        if ($totalWeight > 0) {
            $finalScore = round(($earnedScore / $totalWeight) * 100, 2);
        }

        $attempt->update([
            'submitted_at' => now(),
            'score' => $finalScore,
            'status' => 'submitted',
            'remaining_seconds' => 0,
            'is_locked' => false,
        ]);
    }
}
