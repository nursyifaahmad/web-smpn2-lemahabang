<?php

namespace App\Filament\Resources\CbtQuestionBanks\Pages\Concerns;

use App\Filament\Resources\CbtQuestionBanks\CbtQuestionBankResource;
use App\Models\CbtQuestion;
use App\Models\CbtQuestionBank;
use App\Models\CbtQuestionOption;
use App\Models\CbtSubject;
use App\Models\CbtTeacherClassroom;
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
        $this->validateStep1();
        $this->validateStep2();

        $desiredSlots = $this->buildDesiredSlots();
        $trimmedCount = 0;
        $preservedFilledCount = 0;

        $bank = DB::transaction(function () use ($desiredSlots, &$trimmedCount, &$preservedFilledCount): CbtQuestionBank {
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
                        $trimmedCount++;
                    } else {
                        $preservedFilledCount++;
                    }
                }
            }

            $this->renumberBankQuestions($bank);

            return $bank;
        });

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
