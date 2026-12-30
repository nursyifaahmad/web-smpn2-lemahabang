<?php

namespace App\Filament\Resources\CbtQuestionBanks\Pages\Concerns;

use App\Filament\Resources\CbtQuestionBanks\CbtQuestionBankResource;
use App\Models\AcademicMaterial;
use App\Models\CbtAiGenerationLog;
use App\Models\CbtQuestion;
use App\Models\CbtQuestionBank;
use App\Models\CbtQuestionOption;
use App\Models\CbtSubject;
use App\Models\CbtTeacherClassroom;
use App\Services\CbtAiQuestionGeneratorService;
use App\Support\RichTextSanitizer;
use Filament\Notifications\Notification;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Livewire\WithFileUploads;

trait InteractsWithQuestionBankWizard
{
    use WithFileUploads;

    public ?int $bankId = null;

    public int $currentStep = 1;

    // Langkah 1: Identitas & Informasi Bank Soal
    public string $bankTitle = '';

    public ?int $subjectId = null;

    public string $grade = 'VII';

    public string $description = '';

    // Langkah 2: Struktur Jumlah, Jenis & Bobot Soal
    public string $questionMode = CbtQuestionBank::MODE_PILIHAN_GANDA;

    public int $pgCount = 20;

    public float|string $pgWeight = 5;

    public int $essayCount = 5;

    public float|string $essayWeight = 10;

    // Langkah 3: Editor 1 Soal Aktif & Peta Nomor Soal
    public int $activeQuestionIndex = 0;

    /**
     * @var array<int, array{id: int, number: int, type: string, score_weight: float, status: string}>
     */
    public array $questionMap = [];

    public ?int $activeQuestionId = null;

    public string $activeQuestionType = 'pilihan_ganda';

    public float|string $activeScoreWeight = 2;

    public string $activeQuestionText = '';

    public ?string $activeQuestionImage = null;

    public mixed $newQuestionImage = null;

    /**
     * @var array<int, array{id: int|null, label: string, text: string, is_correct: bool}>
     */
    public array $activeOptions = [];

    // Dialog peringatan jika masih ada nomor soal yang belum lengkap saat klik Selesai
    public bool $showIncompleteWarning = false;

    /**
     * @var array<int, int>
     */
    public array $incompleteNumbers = [];

    // Counter revisi editor TinyMCE agar otomatis remount setelah regenerate 1 soal dengan AI
    public int $editorRevision = 0;

    // State Modal Generator Soal Otomatis dengan AI
    public bool $showAiModal = false;

    public string $aiActionMode = CbtAiGenerationLog::MODE_GENERATE_BANK;

    public string $aiSourceType = CbtAiGenerationLog::SOURCE_TOPIC;

    public string $aiTopicPrompt = '';

    public ?int $aiPintarMaterialId = null;

    public mixed $aiUploadedFile = null;

    public string $aiDifficulty = 'campuran';

    public int $aiOptionCount = 4;

    public string $aiExtraInstruction = '';

    public ?string $aiErrorMessage = null;

    protected function initWizardForNewBank(): void
    {
        $subjects = $this->getAvailableSubjects();
        if ($subjects->count() === 1) {
            $this->subjectId = (int) $subjects->first()->id;
        }

        $this->currentStep = 1;
        $this->questionMode = CbtQuestionBank::MODE_PILIHAN_GANDA;
        $this->pgCount = 20;
        $this->pgWeight = 5;
        $this->essayCount = 5;
        $this->essayWeight = 10;
    }

    protected function initWizardForExistingBank(CbtQuestionBank $bank): void
    {
        $this->bankId = (int) $bank->id;
        $this->bankTitle = (string) $bank->title;
        $this->subjectId = $bank->subject_id ? (int) $bank->subject_id : null;
        $this->grade = (string) ($bank->grade ?: 'VII');
        $this->description = (string) ($bank->description ?? '');

        $questions = $bank->questions()->with('options')->get();

        $pgQuestions = $questions->where('type', 'pilihan_ganda');
        $essayQuestions = $questions->where('type', 'uraian');

        if ($bank->question_mode && in_array($bank->question_mode, [
            CbtQuestionBank::MODE_PILIHAN_GANDA,
            CbtQuestionBank::MODE_URAIAN,
            CbtQuestionBank::MODE_KOMBINASI,
        ], true)) {
            $this->questionMode = $bank->question_mode;
        } elseif ($pgQuestions->isNotEmpty() && $essayQuestions->isNotEmpty()) {
            $this->questionMode = CbtQuestionBank::MODE_KOMBINASI;
        } elseif ($essayQuestions->isNotEmpty() && $pgQuestions->isEmpty()) {
            $this->questionMode = CbtQuestionBank::MODE_URAIAN;
        } else {
            $this->questionMode = CbtQuestionBank::MODE_PILIHAN_GANDA;
        }

        if ($pgQuestions->isNotEmpty()) {
            $this->pgCount = $pgQuestions->count();
            $this->pgWeight = (float) ($pgQuestions->first()->score_weight ?? 2);
        }

        if ($essayQuestions->isNotEmpty()) {
            $this->essayCount = $essayQuestions->count();
            $this->essayWeight = (float) ($essayQuestions->first()->score_weight ?? 10);
        }

        $this->refreshQuestionMap();

        if ($this->questionMap !== []) {
            $this->currentStep = 3;
            // Buka otomatis nomor pertama yang belum lengkap, atau No. 1 jika semua sudah lengkap
            $firstUnfinished = collect($this->questionMap)->search(fn (array $item): bool => $item['status'] !== 'complete');
            $this->loadQuestionAtIndex($firstUnfinished !== false ? (int) $firstUnfinished : 0);
        } else {
            $this->currentStep = 1;
        }
    }

    /**
     * @return Collection<int, CbtSubject>
     */
    public function getAvailableSubjects(): Collection
    {
        $user = auth()->user();

        if ($user && $user->isGuru()) {
            $idpSubjectIds = CbtTeacherClassroom::query()
                ->where('user_id', $user->id)
                ->whereNotNull('idp_subject_id')
                ->pluck('idp_subject_id')
                ->unique()
                ->values()
                ->all();

            if ($idpSubjectIds !== []) {
                $teacherSubjects = CbtSubject::query()
                    ->whereIn('idp_subject_id', $idpSubjectIds)
                    ->orderBy('name')
                    ->get();

                if ($teacherSubjects->isNotEmpty()) {
                    if ($this->subjectId && ! $teacherSubjects->contains('id', $this->subjectId)) {
                        $current = CbtSubject::find($this->subjectId);
                        if ($current) {
                            $teacherSubjects->push($current);
                        }
                    }

                    return $teacherSubjects;
                }
            }
        }

        return CbtSubject::query()->orderBy('name')->get();
    }

    public function setQuestionMode(string $mode): void
    {
        if (! in_array($mode, [
            CbtQuestionBank::MODE_PILIHAN_GANDA,
            CbtQuestionBank::MODE_URAIAN,
            CbtQuestionBank::MODE_KOMBINASI,
        ], true)) {
            return;
        }

        $this->questionMode = $mode;

        if ($mode === CbtQuestionBank::MODE_URAIAN && $this->essayCount <= 0) {
            $this->essayCount = 5;
            $this->essayWeight = 20;
        } elseif ($mode === CbtQuestionBank::MODE_PILIHAN_GANDA && $this->pgCount <= 0) {
            $this->pgCount = 20;
            $this->pgWeight = 5;
        } elseif ($mode === CbtQuestionBank::MODE_KOMBINASI) {
            if ($this->pgCount <= 0) {
                $this->pgCount = 20;
            }
            if ($this->essayCount <= 0) {
                $this->essayCount = 5;
            }
        }
    }

    public function applyPresetCount(int $count): void
    {
        $count = max(1, min(100, $count));

        if ($this->questionMode === CbtQuestionBank::MODE_URAIAN) {
            $this->essayCount = $count;
            $this->essayWeight = round(100 / $count, 2);

            return;
        }

        $this->pgCount = $count;
        if ($this->questionMode === CbtQuestionBank::MODE_PILIHAN_GANDA) {
            $this->pgWeight = round(100 / $count, 2);
        }
    }

    public function autoBalanceWeightTo100(): void
    {
        if ($this->questionMode === CbtQuestionBank::MODE_PILIHAN_GANDA) {
            $n = max(1, (int) $this->pgCount);
            $this->pgWeight = round(100 / $n, 2);

            return;
        }

        if ($this->questionMode === CbtQuestionBank::MODE_URAIAN) {
            $n = max(1, (int) $this->essayCount);
            $this->essayWeight = round(100 / $n, 2);

            return;
        }

        // Kombinasi: default 70 poin untuk PG dan 30 poin untuk Esai (bisa diubah manual kapan saja)
        $pg = max(1, (int) $this->pgCount);
        $essay = max(1, (int) $this->essayCount);
        $this->pgWeight = round(70 / $pg, 2);
        $this->essayWeight = round(30 / $essay, 2);
    }

    public function goToStep(int $targetStep): void
    {
        if ($targetStep === $this->currentStep) {
            return;
        }

        if ($this->currentStep === 3 && $this->activeQuestionId) {
            $this->persistActiveQuestion(silent: true);
        }

        if ($targetStep === 1) {
            $this->currentStep = 1;

            return;
        }

        if ($targetStep === 2) {
            $this->goToStep2();

            return;
        }

        if ($targetStep === 3) {
            if ($this->bankId && $this->questionMap !== []) {
                $this->validateStep1();
                $bank = $this->resolveOwnedBank();
                if ($bank) {
                    $bank->update([
                        'title' => trim($this->bankTitle),
                        'subject_id' => $this->subjectId,
                        'grade' => $this->grade,
                        'description' => trim($this->description) !== '' ? trim($this->description) : null,
                    ]);
                }
                $this->currentStep = 3;
                if (! $this->activeQuestionId) {
                    $this->loadQuestionAtIndex(0);
                }

                return;
            }

            $this->initializeQuestionsAndGoToStep3();
        }
    }

    public function goToStep2(): void
    {
        $this->validateStep1();

        if ($this->bankId) {
            $bank = $this->resolveOwnedBank();
            if ($bank) {
                $bank->update([
                    'title' => trim($this->bankTitle),
                    'subject_id' => $this->subjectId,
                    'grade' => $this->grade,
                    'description' => trim($this->description) !== '' ? trim($this->description) : null,
                ]);
            }
        }

        $this->currentStep = 2;
    }

    public function initializeQuestionsAndGoToStep3(): void
    {
        [$bank, $preservedFilledCount] = $this->ensureBankAndSlotsInitialized();

        $this->refreshQuestionMap();
        $this->currentStep = 3;

        $targetIndex = min($this->activeQuestionIndex, max(0, count($this->questionMap) - 1));
        $this->loadQuestionAtIndex($targetIndex);

        $message = "Siap menyusun {$bank->total_questions} butir soal. Klik tombol angka soal atau tekan Simpan & Lanjut untuk berpindah nomor.";
        if ($preservedFilledCount > 0) {
            $message .= " ({$preservedFilledCount} soal terakhir yang sudah berisi tetap dipertahankan agar tidak hilang.)";
        }

        Notification::make()
            ->title('Struktur Bank Soal Siap')
            ->body($message)
            ->success()
            ->send();
    }

    /**
     * @return array{0: CbtQuestionBank, 1: int}
     */
    protected function ensureBankAndSlotsInitialized(): array
    {
        $this->validateStep1();
        $this->validateStep2();

        $desiredSlots = $this->buildDesiredSlots();
        $preservedFilledCount = 0;

        $bank = DB::transaction(function () use ($desiredSlots, &$preservedFilledCount): CbtQuestionBank {
            if ($this->bankId) {
                $bank = $this->resolveOwnedBank();
                abort_unless($bank !== null, 403);

                $bank->update([
                    'title' => trim($this->bankTitle),
                    'subject_id' => $this->subjectId,
                    'grade' => $this->grade,
                    'question_mode' => $this->questionMode,
                    'description' => trim($this->description) !== '' ? trim($this->description) : null,
                ]);
            } else {
                $bank = CbtQuestionBank::query()->create([
                    'user_id' => auth()->id(),
                    'subject_id' => $this->subjectId,
                    'title' => trim($this->bankTitle),
                    'grade' => $this->grade,
                    'question_mode' => $this->questionMode,
                    'description' => trim($this->description) !== '' ? trim($this->description) : null,
                    'total_questions' => count($desiredSlots),
                ]);
                $this->bankId = (int) $bank->id;
            }

            $existing = $bank->questions()->with('options')->get()->values();
            $existingCount = $existing->count();
            $desiredCount = count($desiredSlots);

            if ($existingCount === 0) {
                foreach ($desiredSlots as $idx => $slot) {
                    $this->createBlankQuestionSlot($bank, $idx + 1, $slot['type'], $slot['weight']);
                }
            } elseif ($desiredCount > $existingCount) {
                for ($i = $existingCount; $i < $desiredCount; $i++) {
                    $slot = $desiredSlots[$i];
                    $this->createBlankQuestionSlot($bank, $i + 1, $slot['type'], $slot['weight']);
                }
            } elseif ($desiredCount < $existingCount) {
                // Pangkas hanya slot kosong dari belakang agar soal yang sudah diketik tidak pernah hilang tak sengaja
                for ($i = $existingCount - 1; $i >= $desiredCount; $i--) {
                    /** @var CbtQuestion $candidate */
                    $candidate = $existing[$i];
                    if ($candidate->completionStatus() === 'empty') {
                        $candidate->delete();
                    } else {
                        $preservedFilledCount++;
                    }
                }
            }

            $this->renumberBankQuestions($bank);

            return $bank;
        });

        return [$bank, $preservedFilledCount];
    }

    /**
     * @return array{
     *   enabled: bool,
     *   ready: bool,
     *   provider: string,
     *   provider_label: string,
     *   model: string,
     *   supports_pdf: bool,
     *   daily_limit: int,
     *   used_today: int,
     *   remaining_today: int,
     *   max_questions_per_request: int
     * }
     */
    public function getAiQuotaStatus(): array
    {
        return app(CbtAiQuestionGeneratorService::class)->getTeacherQuotaStatus(auth()->user());
    }

    public function getEmptySlotCount(): int
    {
        return collect($this->questionMap)
            ->where('status', 'empty')
            ->count();
    }

    /**
     * Daftar Modul Ajar PINTAR yang bisa dipilih sebagai sumber bahan soal AI.
     *
     * @return Collection<int, AcademicMaterial>
     */
    public function getAvailablePintarMaterials(): Collection
    {
        $userId = (int) auth()->id();

        return AcademicMaterial::query()
            ->where(function ($query) use ($userId): void {
                $query->where('user_id', $userId)
                    ->orWhere('is_published', true);
            })
            ->orderByRaw('CASE WHEN user_id = ? THEN 0 ELSE 1 END', [$userId])
            ->latest('id')
            ->limit(50)
            ->get(['id', 'user_id', 'title', 'subject', 'grade', 'pdf_file']);
    }

    public function openAiModal(string $mode = CbtAiGenerationLog::MODE_GENERATE_BANK): void
    {
        if (! in_array($mode, [
            CbtAiGenerationLog::MODE_GENERATE_BANK,
            CbtAiGenerationLog::MODE_FILL_EMPTY,
            CbtAiGenerationLog::MODE_REGENERATE_SINGLE,
        ], true)) {
            $mode = CbtAiGenerationLog::MODE_GENERATE_BANK;
        }

        if ($this->currentStep === 3 && $this->activeQuestionId) {
            $this->persistActiveQuestion(silent: true);
        }

        if ($mode === CbtAiGenerationLog::MODE_GENERATE_BANK) {
            $this->validateStep1();
            $this->validateStep2();
        }

        $quota = $this->getAiQuotaStatus();
        if (! $quota['ready']) {
            Notification::make()
                ->title('Fitur AI Belum Diaktifkan')
                ->body('Admin Sekolah belum mengaktifkan atau mengisi API Key AI. Hubungi Admin untuk mengaturnya di menu Pengaturan Sistem → Pengaturan AI (CBT).')
                ->warning()
                ->send();

            return;
        }

        if ($quota['remaining_today'] <= 0) {
            Notification::make()
                ->title('Kuota Harian AI Tercapai')
                ->body("Kuota generate AI Anda hari ini sudah terpakai penuh ({$quota['used_today']}/{$quota['daily_limit']}). Anda tetap dapat menyusun soal secara manual atau coba lagi besok.")
                ->warning()
                ->send();

            return;
        }

        if ($mode === CbtAiGenerationLog::MODE_FILL_EMPTY && $this->getEmptySlotCount() === 0) {
            Notification::make()
                ->title('Semua Nomor Soal Sudah Terisi')
                ->body('Tidak ada slot nomor soal kosong. Anda bisa menambah nomor baru atau gunakan tombol "Buat Ulang No. Ini" pada nomor tertentu.')
                ->info()
                ->send();

            return;
        }

        if ($mode === CbtAiGenerationLog::MODE_REGENERATE_SINGLE && ! $this->activeQuestionId) {
            return;
        }

        $this->aiActionMode = $mode;
        $this->aiErrorMessage = null;
        $this->aiUploadedFile = null;

        if (trim($this->aiTopicPrompt) === '') {
            $prefill = [];
            if (trim($this->bankTitle) !== '') {
                $prefill[] = trim($this->bankTitle);
            }
            if (trim($this->description) !== '') {
                $prefill[] = trim($this->description);
            }
            $this->aiTopicPrompt = implode("\n", $prefill);
        }

        $this->showAiModal = true;
    }

    public function closeAiModal(): void
    {
        $this->showAiModal = false;
        $this->aiErrorMessage = null;
        $this->aiUploadedFile = null;
        $this->resetErrorBag([
            'aiSourceType',
            'aiTopicPrompt',
            'aiPintarMaterialId',
            'aiUploadedFile',
            'aiDifficulty',
            'aiOptionCount',
            'aiExtraInstruction',
        ]);
    }

    public function setAiSourceType(string $sourceType): void
    {
        if (! in_array($sourceType, [
            CbtAiGenerationLog::SOURCE_TOPIC,
            CbtAiGenerationLog::SOURCE_PINTAR,
            CbtAiGenerationLog::SOURCE_UPLOAD,
        ], true)) {
            return;
        }

        $this->aiSourceType = $sourceType;
        $this->aiErrorMessage = null;
    }

    public function runAiGeneration(): void
    {
        $this->aiErrorMessage = null;

        $rules = [
            'aiSourceType' => ['required', 'in:topic,pintar_material,uploaded_file'],
            'aiDifficulty' => ['required', 'in:campuran,mudah,sedang,sulit_hots'],
            'aiOptionCount' => ['required', 'integer', 'in:4,5'],
            'aiExtraInstruction' => ['nullable', 'string', 'max:1000'],
        ];

        if ($this->aiSourceType === CbtAiGenerationLog::SOURCE_TOPIC) {
            $rules['aiTopicPrompt'] = ['required', 'string', 'min:5', 'max:40000'];
        } elseif ($this->aiSourceType === CbtAiGenerationLog::SOURCE_PINTAR) {
            $rules['aiPintarMaterialId'] = ['required', 'integer', 'exists:academic_materials,id'];
            $rules['aiTopicPrompt'] = ['nullable', 'string', 'max:5000'];
        } else {
            $rules['aiUploadedFile'] = ['required', 'file', 'mimes:pdf,txt', 'max:10240'];
            $rules['aiTopicPrompt'] = ['nullable', 'string', 'max:5000'];
        }

        $this->validate($rules, [
            'aiTopicPrompt.required' => 'Tuliskan topik, kisi-kisi, atau ringkasan materi terlebih dahulu.',
            'aiTopicPrompt.min' => 'Tuliskan topik/materi minimal 5 karakter agar AI memahami konteks soal.',
            'aiPintarMaterialId.required' => 'Pilih salah satu Modul Ajar dari PINTAR terlebih dahulu.',
            'aiUploadedFile.required' => 'Unggah berkas materi berformat PDF atau TXT terlebih dahulu.',
            'aiUploadedFile.mimes' => 'Berkas materi harus berformat .PDF atau .TXT.',
            'aiUploadedFile.max' => 'Ukuran berkas materi maksimal 10 MB.',
        ]);

        if ($this->aiActionMode === CbtAiGenerationLog::MODE_GENERATE_BANK) {
            [$bank] = $this->ensureBankAndSlotsInitialized();
            $this->refreshQuestionMap();
        } else {
            $bank = $this->resolveOwnedBank();
            abort_unless($bank !== null, 403);
        }

        $allQuestions = $bank->questions()->with('options')->get()->values();
        $quota = $this->getAiQuotaStatus();
        $maxPerRequest = (int) $quota['max_questions_per_request'];

        /** @var Collection<int, CbtQuestion> $targetQuestions */
        $targetQuestions = collect();
        $remainingEmptyAfterBatch = 0;

        if ($this->aiActionMode === CbtAiGenerationLog::MODE_REGENERATE_SINGLE) {
            $activeQ = $allQuestions->firstWhere('id', $this->activeQuestionId);
            if (! $activeQ) {
                $this->aiErrorMessage = 'Soal aktif yang akan dibuat ulang tidak ditemukan.';

                return;
            }
            $desiredType = in_array($this->activeQuestionType, ['pilihan_ganda', 'uraian'], true)
                ? $this->activeQuestionType
                : (string) $activeQ->type;
            $activeQ->type = $desiredType;
            $targetQuestions = collect([$activeQ]);
        } else {
            $emptyQuestions = $allQuestions
                ->filter(fn (CbtQuestion $q): bool => $q->completionStatus() === 'empty')
                ->values();

            if ($emptyQuestions->isEmpty()) {
                $this->aiErrorMessage = 'Semua slot nomor soal pada paket ini sudah berisi. Gunakan tombol "Buat Ulang No. X" di Langkah 3 jika ingin mengganti soal tertentu, atau tambah slot nomor baru.';

                return;
            }

            if ($emptyQuestions->count() > $maxPerRequest) {
                $remainingEmptyAfterBatch = $emptyQuestions->count() - $maxPerRequest;
                $targetQuestions = $emptyQuestions->take($maxPerRequest)->values();
            } else {
                $targetQuestions = $emptyQuestions;
            }
        }

        $targetIds = $targetQuestions->pluck('id')->all();
        $existingQuestions = $allQuestions
            ->reject(fn (CbtQuestion $q): bool => in_array($q->id, $targetIds, true))
            ->filter(fn (CbtQuestion $q): bool => RichTextSanitizer::hasMeaningfulContent($q->question_text))
            ->pluck('question_text')
            ->values()
            ->all();

        $slots = $targetQuestions
            ->map(fn (CbtQuestion $q): array => ['type' => $q->type === 'uraian' ? 'uraian' : 'pilihan_ganda'])
            ->values()
            ->all();

        $subjectName = CbtSubject::query()->where('id', $bank->subject_id)->value('name') ?? 'Umum';

        try {
            /** @var CbtAiQuestionGeneratorService $service */
            $service = app(CbtAiQuestionGeneratorService::class);
            $result = $service->generateQuestions(auth()->user(), [
                'question_bank_id' => $bank->id,
                'mode' => $this->aiActionMode,
                'bank_title' => $bank->title,
                'subject_name' => (string) $subjectName,
                'grade' => (string) ($bank->grade ?: 'VII'),
                'description' => (string) ($bank->description ?? ''),
                'source_type' => $this->aiSourceType,
                'topic_prompt' => $this->aiTopicPrompt,
                'pintar_material_id' => $this->aiPintarMaterialId,
                'uploaded_file' => $this->aiUploadedFile,
                'difficulty' => $this->aiDifficulty,
                'option_count' => $this->aiOptionCount,
                'extra_instruction' => $this->aiExtraInstruction,
                'slots' => $slots,
                'existing_questions' => $existingQuestions,
            ]);
        } catch (\Throwable $e) {
            $this->aiErrorMessage = $e->getMessage();

            Notification::make()
                ->title('Generate Soal AI Gagal')
                ->body($e->getMessage())
                ->danger()
                ->send();

            return;
        }

        $generatedList = $result['questions'];
        $filledCount = 0;
        $firstFilledQuestionId = null;

        DB::transaction(function () use ($targetQuestions, $generatedList, $bank, &$filledCount, &$firstFilledQuestionId): void {
            foreach ($targetQuestions as $idx => $questionModel) {
                if (! isset($generatedList[$idx])) {
                    break;
                }

                $item = $generatedList[$idx];
                $type = $item['type'] === 'uraian' ? 'uraian' : 'pilihan_ganda';

                $questionModel->update([
                    'type' => $type,
                    'question_text' => $item['question_text'],
                ]);

                $questionModel->options()->delete();

                if ($type === 'pilihan_ganda') {
                    foreach ($item['options'] as $opt) {
                        CbtQuestionOption::query()->create([
                            'question_id' => $questionModel->id,
                            'option_label' => $opt['label'],
                            'option_text' => $opt['text'],
                            'is_correct' => (bool) $opt['is_correct'],
                        ]);
                    }
                }

                if ($firstFilledQuestionId === null) {
                    $firstFilledQuestionId = (int) $questionModel->id;
                }
                $filledCount++;
            }

            $this->renumberBankQuestions($bank);
        });

        $this->aiUploadedFile = null;
        $this->showAiModal = false;
        $this->aiErrorMessage = null;
        $this->editorRevision++;
        $this->refreshQuestionMap();
        $this->currentStep = 3;

        if ($this->aiActionMode === CbtAiGenerationLog::MODE_REGENERATE_SINGLE) {
            $this->loadQuestionAtIndex(min($this->activeQuestionIndex, max(0, count($this->questionMap) - 1)));
        } else {
            $targetIdx = 0;
            if ($firstFilledQuestionId !== null) {
                $found = collect($this->questionMap)->search(fn (array $row): bool => (int) $row['id'] === $firstFilledQuestionId);
                if ($found !== false) {
                    $targetIdx = (int) $found;
                }
            }
            $this->loadQuestionAtIndex($targetIdx);
        }

        $body = "Berhasil menyusun {$filledCount} butir soal dengan AI. Harap tinjau kembali redaksi pertanyaan dan kunci jawaban setiap nomor sebelum digunakan ujian.";
        if ($remainingEmptyAfterBatch > 0) {
            $body .= " Masih tersisa {$remainingEmptyAfterBatch} slot kosong — klik tombol 'Isi Slot Kosong (AI)' di Peta Nomor untuk melanjutkan.";
        }
        if (! empty($result['warnings'])) {
            $body .= ' Catatan: ' . implode(' ', $result['warnings']);
        }

        Notification::make()
            ->title("✨ {$filledCount} Soal Berhasil Dibuat oleh AI")
            ->body($body)
            ->success()
            ->send();
    }

    public function updatedActiveQuestionType(string $value): void
    {
        if ($value === 'pilihan_ganda' && $this->activeOptions === []) {
            $this->activeOptions = $this->defaultBlankOptions();
        }
    }

    public function selectQuestion(int $index): void
    {
        if ($index < 0 || $index >= count($this->questionMap)) {
            return;
        }

        if ($this->activeQuestionId) {
            $this->persistActiveQuestion(silent: true);
        }

        $this->loadQuestionAtIndex($index);
    }

    public function saveCurrentQuestion(): void
    {
        $this->persistActiveQuestion(silent: false);
    }

    public function saveAndNextQuestion(): void
    {
        if (! $this->persistActiveQuestion(silent: true)) {
            return;
        }

        if ($this->activeQuestionIndex + 1 < count($this->questionMap)) {
            $this->loadQuestionAtIndex($this->activeQuestionIndex + 1);
        } else {
            Notification::make()
                ->title('Soal Nomor Terakhir Tersimpan')
                ->body('Anda sudah berada di nomor terakhir. Klik "Simpan & Selesai" bila semua soal sudah siap.')
                ->success()
                ->send();
        }
    }

    public function saveAndPrevQuestion(): void
    {
        if (! $this->persistActiveQuestion(silent: true)) {
            return;
        }

        if ($this->activeQuestionIndex > 0) {
            $this->loadQuestionAtIndex($this->activeQuestionIndex - 1);
        }
    }

    public function setCorrectOption(int $optionIndex): void
    {
        foreach ($this->activeOptions as $idx => $opt) {
            $this->activeOptions[$idx]['is_correct'] = ($idx === $optionIndex);
        }
    }

    public function addOption(): void
    {
        if (count($this->activeOptions) >= 5) {
            return;
        }

        $labels = ['A', 'B', 'C', 'D', 'E'];
        $nextLabel = $labels[count($this->activeOptions)] ?? chr(65 + count($this->activeOptions));

        $this->activeOptions[] = [
            'id' => null,
            'label' => $nextLabel,
            'text' => '',
            'is_correct' => false,
        ];
    }

    public function removeOption(int $optionIndex): void
    {
        if (count($this->activeOptions) <= 2 || ! isset($this->activeOptions[$optionIndex])) {
            return;
        }

        unset($this->activeOptions[$optionIndex]);
        $this->activeOptions = array_values($this->activeOptions);

        $labels = ['A', 'B', 'C', 'D', 'E'];
        foreach ($this->activeOptions as $idx => $opt) {
            $this->activeOptions[$idx]['label'] = $labels[$idx] ?? chr(65 + $idx);
        }
    }

    public function removeQuestionImage(): void
    {
        $this->newQuestionImage = null;

        if ($this->activeQuestionImage) {
            if (Storage::disk('public')->exists($this->activeQuestionImage)) {
                Storage::disk('public')->delete($this->activeQuestionImage);
            }
            $this->activeQuestionImage = null;

            if ($this->activeQuestionId) {
                CbtQuestion::query()
                    ->where('id', $this->activeQuestionId)
                    ->where('question_bank_id', $this->bankId)
                    ->update(['question_image' => null]);
            }
        }
    }

    public function addQuestionSlot(): void
    {
        $bank = $this->resolveOwnedBank();
        if (! $bank) {
            return;
        }

        if (count($this->questionMap) >= 100) {
            Notification::make()
                ->title('Batas Maksimal Tercapai')
                ->body('Maksimal 100 butir soal dalam satu paket Bank Soal.')
                ->warning()
                ->send();

            return;
        }

        if ($this->activeQuestionId) {
            $this->persistActiveQuestion(silent: true);
        }

        $defaultType = $this->questionMode === CbtQuestionBank::MODE_URAIAN ? 'uraian' : 'pilihan_ganda';
        $defaultWeight = $defaultType === 'uraian'
            ? max(0.5, (float) $this->essayWeight)
            : max(0.5, (float) $this->pgWeight);

        $this->createBlankQuestionSlot($bank, count($this->questionMap) + 1, $defaultType, $defaultWeight);
        $this->renumberBankQuestions($bank);
        $this->refreshQuestionMap();
        $this->loadQuestionAtIndex(count($this->questionMap) - 1);

        Notification::make()
            ->title('Nomor Soal Ditambahkan')
            ->body('Slot soal nomor ' . count($this->questionMap) . ' siap diisi.')
            ->success()
            ->send();
    }

    public function deleteCurrentQuestion(): void
    {
        $bank = $this->resolveOwnedBank();
        if (! $bank || ! $this->activeQuestionId) {
            return;
        }

        if (count($this->questionMap) <= 1) {
            Notification::make()
                ->title('Minimal 1 Soal Diperlukan')
                ->body('Bank soal minimal harus memiliki 1 nomor soal.')
                ->warning()
                ->send();

            return;
        }

        $question = CbtQuestion::query()
            ->where('id', $this->activeQuestionId)
            ->where('question_bank_id', $bank->id)
            ->first();

        if ($question) {
            if ($question->question_image && Storage::disk('public')->exists($question->question_image)) {
                Storage::disk('public')->delete($question->question_image);
            }
            $question->delete();
        }

        $this->renumberBankQuestions($bank);
        $this->refreshQuestionMap();

        $nextIndex = min($this->activeQuestionIndex, max(0, count($this->questionMap) - 1));
        $this->loadQuestionAtIndex($nextIndex);

        Notification::make()
            ->title('Nomor Soal Dihapus')
            ->body('Urutan nomor soal otomatis dirapikan kembali.')
            ->success()
            ->send();
    }

    public function attemptFinishWizard(): void
    {
        if ($this->activeQuestionId && ! $this->persistActiveQuestion(silent: true)) {
            return;
        }

        $this->refreshQuestionMap();

        $incomplete = collect($this->questionMap)
            ->filter(fn (array $item): bool => $item['status'] !== 'complete')
            ->pluck('number')
            ->values()
            ->all();

        if ($incomplete !== []) {
            $this->incompleteNumbers = $incomplete;
            $this->showIncompleteWarning = true;

            return;
        }

        $this->completeAndRedirect();
    }

    public function confirmSaveDraftAndExit(): void
    {
        $this->showIncompleteWarning = false;
        $this->completeAndRedirect(isDraft: true);
    }

    public function dismissIncompleteWarning(): void
    {
        $this->showIncompleteWarning = false;

        if ($this->incompleteNumbers !== []) {
            $firstIncompleteNum = $this->incompleteNumbers[0];
            $idx = collect($this->questionMap)->search(fn (array $item): bool => $item['number'] === $firstIncompleteNum);
            if ($idx !== false) {
                $this->loadQuestionAtIndex((int) $idx);
            }
        }
    }

    protected function completeAndRedirect(bool $isDraft = false): void
    {
        $bank = $this->resolveOwnedBank();
        if ($bank) {
            $this->renumberBankQuestions($bank);
        }

        Notification::make()
            ->title($isDraft ? 'Bank Soal Disimpan sebagai Draft' : 'Bank Soal Selesai Disimpan')
            ->body($isDraft
                ? 'Soal yang sudah diisi telah tersimpan aman. Anda dapat melanjutkannya kapan saja dari menu Bank & Butir Soal.'
                : 'Seluruh butir soal sudah lengkap dan siap digunakan pada Jadwal & Sesi Ujian.')
            ->success()
            ->send();

        $this->redirect(CbtQuestionBankResource::getUrl('index'));
    }

    protected function persistActiveQuestion(bool $silent = true): bool
    {
        $bank = $this->resolveOwnedBank();
        if (! $bank || ! $this->activeQuestionId) {
            return false;
        }

        $question = CbtQuestion::query()
            ->where('id', $this->activeQuestionId)
            ->where('question_bank_id', $bank->id)
            ->first();

        if (! $question) {
            return false;
        }

        $weight = is_numeric($this->activeScoreWeight) ? (float) $this->activeScoreWeight : 1.0;
        if ($weight <= 0 || $weight > 1000) {
            $this->addError('activeScoreWeight', 'Bobot poin soal harus antara 0,1 sampai 1000.');

            return false;
        }

        $imagePath = $this->activeQuestionImage;
        if ($this->newQuestionImage) {
            $this->validate([
                'newQuestionImage' => ['image', 'max:4096'],
            ], [
                'newQuestionImage.image' => 'Berkas harus berupa gambar (JPG, PNG, WebP).',
                'newQuestionImage.max' => 'Ukuran gambar soal maksimal 4 MB.',
            ]);

            if ($imagePath && Storage::disk('public')->exists($imagePath)) {
                Storage::disk('public')->delete($imagePath);
            }

            $imagePath = $this->newQuestionImage->store('cbt-soal', 'public');
            $this->activeQuestionImage = $imagePath;
            $this->newQuestionImage = null;
        }

        $type = in_array($this->activeQuestionType, ['pilihan_ganda', 'uraian'], true)
            ? $this->activeQuestionType
            : 'pilihan_ganda';

        $cleanQuestionHtml = RichTextSanitizer::clean($this->activeQuestionText);
        $this->activeQuestionText = $cleanQuestionHtml;

        DB::transaction(function () use ($question, $type, $weight, $imagePath, $cleanQuestionHtml): void {
            $question->update([
                'type' => $type,
                'score_weight' => round($weight, 2),
                'question_text' => $cleanQuestionHtml,
                'question_image' => $imagePath,
            ]);

            if ($type === 'pilihan_ganda') {
                $labels = ['A', 'B', 'C', 'D', 'E'];
                $keptIds = [];
                $correctAssigned = false;

                foreach (array_values($this->activeOptions) as $idx => $opt) {
                    $label = $labels[$idx] ?? chr(65 + $idx);
                    $cleanOptionHtml = RichTextSanitizer::clean((string) ($opt['text'] ?? ''));
                    $isCorrect = ! empty($opt['is_correct']) && ! $correctAssigned;
                    if ($isCorrect) {
                        $correctAssigned = true;
                    }

                    $optModel = ! empty($opt['id'])
                        ? CbtQuestionOption::query()
                            ->where('id', (int) $opt['id'])
                            ->where('question_id', $question->id)
                            ->first()
                        : null;

                    if ($optModel) {
                        $optModel->update([
                            'option_label' => $label,
                            'option_text' => $cleanOptionHtml,
                            'is_correct' => $isCorrect,
                        ]);
                        $keptIds[] = $optModel->id;
                    } else {
                        $created = CbtQuestionOption::query()->create([
                            'question_id' => $question->id,
                            'option_label' => $label,
                            'option_text' => $cleanOptionHtml,
                            'is_correct' => $isCorrect,
                        ]);
                        $keptIds[] = $created->id;
                        $this->activeOptions[$idx]['id'] = $created->id;
                    }
                    $this->activeOptions[$idx]['label'] = $label;
                    $this->activeOptions[$idx]['text'] = $cleanOptionHtml;
                    $this->activeOptions[$idx]['is_correct'] = $isCorrect;
                }

                $question->options()->whereNotIn('id', $keptIds)->delete();
            }
        });

        $this->refreshQuestionMap();

        if (! $silent) {
            Notification::make()
                ->title('Soal No. ' . ($this->activeQuestionIndex + 1) . ' Tersimpan')
                ->success()
                ->send();
        }

        return true;
    }

    protected function loadQuestionAtIndex(int $index): void
    {
        $bank = $this->resolveOwnedBank();
        if (! $bank || ! isset($this->questionMap[$index])) {
            return;
        }

        $questionId = $this->questionMap[$index]['id'];
        $question = CbtQuestion::query()
            ->with('options')
            ->where('id', $questionId)
            ->where('question_bank_id', $bank->id)
            ->first();

        if (! $question) {
            return;
        }

        $this->activeQuestionIndex = $index;
        $this->activeQuestionId = (int) $question->id;
        $this->activeQuestionType = (string) ($question->type ?: 'pilihan_ganda');
        $this->activeScoreWeight = $this->formatNumberClean((float) $question->score_weight);
        $this->activeQuestionText = (string) $question->question_text;
        $this->activeQuestionImage = $question->question_image;
        $this->newQuestionImage = null;

        if ($this->activeQuestionType === 'pilihan_ganda') {
            $opts = $question->options->values();
            if ($opts->isEmpty()) {
                $this->activeOptions = $this->defaultBlankOptions();
            } else {
                $labels = ['A', 'B', 'C', 'D', 'E'];
                $this->activeOptions = $opts->map(fn (CbtQuestionOption $opt, int $i): array => [
                    'id' => (int) $opt->id,
                    'label' => $opt->option_label ?: ($labels[$i] ?? chr(65 + $i)),
                    'text' => (string) $opt->option_text,
                    'is_correct' => (bool) $opt->is_correct,
                ])->all();
            }
        } else {
            $this->activeOptions = $this->defaultBlankOptions();
        }

        $this->resetErrorBag();
    }

    protected function refreshQuestionMap(): void
    {
        $bank = $this->resolveOwnedBank();
        if (! $bank) {
            $this->questionMap = [];

            return;
        }

        $questions = $bank->questions()->with('options')->get()->values();

        $this->questionMap = $questions->map(fn (CbtQuestion $q, int $idx): array => [
            'id' => (int) $q->id,
            'number' => $idx + 1,
            'type' => (string) $q->type,
            'score_weight' => (float) $q->score_weight,
            'status' => $q->completionStatus(),
        ])->all();
    }

    protected function resolveOwnedBank(): ?CbtQuestionBank
    {
        if (! $this->bankId) {
            return null;
        }

        return CbtQuestionBank::query()
            ->where('id', $this->bankId)
            ->where('user_id', auth()->id())
            ->first();
    }

    protected function validateStep1(): void
    {
        $this->validate([
            'bankTitle' => ['required', 'string', 'max:255'],
            'subjectId' => ['required', 'integer', 'exists:cbt_subjects,id'],
            'grade' => ['required', 'in:Semua Kelas,VII,VIII,IX'],
            'description' => ['nullable', 'string', 'max:2000'],
        ], [
            'bankTitle.required' => 'Judul Bank Soal wajib diisi.',
            'subjectId.required' => 'Pilih Mata Pelajaran terlebih dahulu.',
            'grade.required' => 'Pilih Tingkat Kelas terlebih dahulu.',
        ]);
    }

    protected function validateStep2(): void
    {
        $rules = [
            'questionMode' => ['required', 'in:pilihan_ganda,uraian,kombinasi'],
        ];

        if (in_array($this->questionMode, [CbtQuestionBank::MODE_PILIHAN_GANDA, CbtQuestionBank::MODE_KOMBINASI], true)) {
            $rules['pgCount'] = ['required', 'integer', 'min:1', 'max:100'];
            $rules['pgWeight'] = ['required', 'numeric', 'min:0.1', 'max:1000'];
        }

        if (in_array($this->questionMode, [CbtQuestionBank::MODE_URAIAN, CbtQuestionBank::MODE_KOMBINASI], true)) {
            $rules['essayCount'] = ['required', 'integer', 'min:1', 'max:100'];
            $rules['essayWeight'] = ['required', 'numeric', 'min:0.1', 'max:1000'];
        }

        $this->validate($rules, [
            'pgCount.min' => 'Jumlah soal Pilihan Ganda minimal 1.',
            'pgCount.max' => 'Jumlah soal Pilihan Ganda maksimal 100.',
            'pgWeight.min' => 'Bobot nilai Pilihan Ganda minimal 0,1.',
            'essayCount.min' => 'Jumlah soal Esai minimal 1.',
            'essayCount.max' => 'Jumlah soal Esai maksimal 100.',
            'essayWeight.min' => 'Bobot nilai Esai minimal 0,1.',
        ]);

        $total = count($this->buildDesiredSlots());
        if ($total < 1 || $total > 100) {
            $this->addError('pgCount', 'Total gabungan jumlah soal harus antara 1 sampai 100 butir.');

            throw \Illuminate\Validation\ValidationException::withMessages([
                'pgCount' => 'Total gabungan jumlah soal harus antara 1 sampai 100 butir.',
            ]);
        }
    }

    /**
     * @return array<int, array{type: string, weight: float}>
     */
    protected function buildDesiredSlots(): array
    {
        $slots = [];

        if (in_array($this->questionMode, [CbtQuestionBank::MODE_PILIHAN_GANDA, CbtQuestionBank::MODE_KOMBINASI], true)) {
            $count = max(0, (int) $this->pgCount);
            $weight = round((float) $this->pgWeight, 2);
            for ($i = 0; $i < $count; $i++) {
                $slots[] = ['type' => 'pilihan_ganda', 'weight' => $weight];
            }
        }

        if (in_array($this->questionMode, [CbtQuestionBank::MODE_URAIAN, CbtQuestionBank::MODE_KOMBINASI], true)) {
            $count = max(0, (int) $this->essayCount);
            $weight = round((float) $this->essayWeight, 2);
            for ($i = 0; $i < $count; $i++) {
                $slots[] = ['type' => 'uraian', 'weight' => $weight];
            }
        }

        return $slots;
    }

    protected function createBlankQuestionSlot(CbtQuestionBank $bank, int $sortOrder, string $type, float $weight): CbtQuestion
    {
        $question = CbtQuestion::query()->create([
            'question_bank_id' => $bank->id,
            'question_text' => '',
            'type' => $type,
            'score_weight' => round($weight, 2),
            'sort_order' => $sortOrder,
        ]);

        if ($type === 'pilihan_ganda') {
            foreach (['A', 'B', 'C', 'D'] as $label) {
                CbtQuestionOption::query()->create([
                    'question_id' => $question->id,
                    'option_label' => $label,
                    'option_text' => '',
                    'is_correct' => false,
                ]);
            }
        }

        return $question;
    }

    protected function renumberBankQuestions(CbtQuestionBank $bank): void
    {
        $questions = $bank->questions()->get()->values();
        foreach ($questions as $idx => $q) {
            if ((int) $q->sort_order !== $idx + 1) {
                $q->update(['sort_order' => $idx + 1]);
            }
        }

        $bank->update(['total_questions' => $questions->count()]);
    }

    /**
     * @return array<int, array{id: null, label: string, text: string, is_correct: bool}>
     */
    protected function defaultBlankOptions(): array
    {
        return [
            ['id' => null, 'label' => 'A', 'text' => '', 'is_correct' => false],
            ['id' => null, 'label' => 'B', 'text' => '', 'is_correct' => false],
            ['id' => null, 'label' => 'C', 'text' => '', 'is_correct' => false],
            ['id' => null, 'label' => 'D', 'text' => '', 'is_correct' => false],
        ];
    }

    protected function formatNumberClean(float $value): string
    {
        $formatted = number_format($value, 2, '.', '');

        return rtrim(rtrim($formatted, '0'), '.');
    }

    public function getStep2PlannedTotalQuestions(): int
    {
        return match ($this->questionMode) {
            CbtQuestionBank::MODE_URAIAN => max(0, (int) $this->essayCount),
            CbtQuestionBank::MODE_KOMBINASI => max(0, (int) $this->pgCount) + max(0, (int) $this->essayCount),
            default => max(0, (int) $this->pgCount),
        };
    }

    public function getStep2PlannedTotalWeight(): float
    {
        $pgTotal = in_array($this->questionMode, [CbtQuestionBank::MODE_PILIHAN_GANDA, CbtQuestionBank::MODE_KOMBINASI], true)
            ? max(0, (int) $this->pgCount) * max(0, (float) $this->pgWeight)
            : 0.0;

        $essayTotal = in_array($this->questionMode, [CbtQuestionBank::MODE_URAIAN, CbtQuestionBank::MODE_KOMBINASI], true)
            ? max(0, (int) $this->essayCount) * max(0, (float) $this->essayWeight)
            : 0.0;

        return round($pgTotal + $essayTotal, 2);
    }

    public function getCompletedQuestionsCount(): int
    {
        return collect($this->questionMap)
            ->where('status', 'complete')
            ->count();
    }

    public function getCurrentBankTotalWeight(): float
    {
        $total = 0.0;
        foreach ($this->questionMap as $idx => $item) {
            if ($idx === $this->activeQuestionIndex && is_numeric($this->activeScoreWeight)) {
                $total += (float) $this->activeScoreWeight;
            } else {
                $total += (float) $item['score_weight'];
            }
        }

        return round($total, 2);
    }
}
