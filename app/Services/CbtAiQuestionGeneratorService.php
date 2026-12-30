<?php

namespace App\Services;

use App\Models\AcademicMaterial;
use App\Models\AiSetting;
use App\Models\CbtAiGenerationLog;
use App\Models\User;
use App\Support\RichTextSanitizer;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class CbtAiQuestionGeneratorService
{
    public const MAX_PDF_BYTES = 10_485_760; // 10 MB

    public const MAX_TEXT_CHARS = 40_000;

    /**
     * Ringkasan status ketersediaan AI dan sisa kuota harian untuk guru.
     *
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
    public function getTeacherQuotaStatus(?User $user = null): array
    {
        $config = AiSetting::resolvedConfig();
        $usedToday = $user ? CbtAiGenerationLog::usedTodayByUser((int) $user->id) : 0;
        $dailyLimit = (int) $config['daily_quota_per_teacher'];

        return [
            'enabled' => $config['enabled'],
            'ready' => $config['ready'],
            'provider' => $config['provider'],
            'provider_label' => $config['provider_label'],
            'model' => $config['model'],
            'supports_pdf' => $config['supports_pdf'],
            'daily_limit' => $dailyLimit,
            'used_today' => $usedToday,
            'remaining_today' => max(0, $dailyLimit - $usedToday),
            'max_questions_per_request' => (int) $config['max_questions_per_request'],
        ];
    }

    /**
     * Uji konektivitas & validitas API Key dari Portal Admin.
     *
     * @param  array<string, mixed>|null  $overrideConfig
     * @return array{ok: bool, message: string, provider: string, model: string, duration_ms: int}
     */
    public function testConnection(?array $overrideConfig = null): array
    {
        $config = AiSetting::resolvedConfig();
        if (is_array($overrideConfig)) {
            $provider = (string) ($overrideConfig['provider'] ?? $config['provider']);
            $model = trim((string) ($overrideConfig['model'] ?? '')) ?: AiSetting::defaultModelForProvider($provider);
            $apiKey = trim((string) ($overrideConfig['api_key'] ?? ''));
            if ($apiKey === '') {
                $apiKey = $config['api_key'];
            }
            $baseUrl = trim((string) ($overrideConfig['base_url'] ?? $config['base_url']));
            $timeout = max(10, min(60, (int) ($overrideConfig['timeout_seconds'] ?? 30)));

            $config['provider'] = $provider;
            $config['provider_label'] = AiSetting::providerLabel($provider);
            $config['model'] = $model;
            $config['api_key'] = $apiKey;
            $config['base_url'] = $baseUrl;
            $config['timeout_seconds'] = $timeout;
        }

        if ($config['api_key'] === '') {
            return [
                'ok' => false,
                'message' => 'API Key belum diisi. Masukkan API Key terlebih dahulu sebelum menguji koneksi.',
                'provider' => $config['provider'],
                'model' => $config['model'],
                'duration_ms' => 0,
            ];
        }

        if ($config['provider'] === AiSetting::PROVIDER_OPENAI_COMPATIBLE && $config['base_url'] === '') {
            return [
                'ok' => false,
                'message' => 'Base URL wajib diisi untuk provider OpenAI-Compatible (mis. https://api.groq.com/openai/v1).',
                'provider' => $config['provider'],
                'model' => $config['model'],
                'duration_ms' => 0,
            ];
        }

        $started = microtime(true);

        try {
            $systemPrompt = 'Anda adalah asisten uji koneksi API. Jawab singkat dalam JSON valid.';
            $userPrompt = 'Balas persis dengan JSON: {"status":"ok","pesan":"Koneksi berhasil"}';

            if ($config['provider'] === AiSetting::PROVIDER_GEMINI) {
                $rawText = $this->callGeminiRaw($config, $systemPrompt, $userPrompt, null, null, 64);
            } else {
                $rawText = $this->callOpenAiRaw($config, $systemPrompt, $userPrompt, 64);
            }

            $durationMs = (int) round((microtime(true) - $started) * 1000);
            if (trim($rawText) === '') {
                return [
                    'ok' => false,
                    'message' => 'Server AI merespons tetapi konten kosong. Periksa nama model yang digunakan.',
                    'provider' => $config['provider'],
                    'model' => $config['model'],
                    'duration_ms' => $durationMs,
                ];
            }

            return [
                'ok' => true,
                'message' => "Koneksi ke {$config['provider_label']} (model {$config['model']}) berhasil dalam {$durationMs} ms.",
                'provider' => $config['provider'],
                'model' => $config['model'],
                'duration_ms' => $durationMs,
            ];
        } catch (\Throwable $e) {
            $durationMs = (int) round((microtime(true) - $started) * 1000);

            return [
                'ok' => false,
                'message' => $this->redactSecrets($e->getMessage(), $config['api_key']),
                'provider' => $config['provider'],
                'model' => $config['model'],
                'duration_ms' => $durationMs,
            ];
        }
    }

    /**
     * Generate daftar butir soal CBT terstruktur dan ter-sanitasi.
     *
     * @param  array{
     *   question_bank_id?: int|null,
     *   mode?: string,
     *   bank_title?: string,
     *   subject_name?: string,
     *   grade?: string,
     *   description?: string,
     *   source_type?: string,
     *   topic_prompt?: string,
     *   pintar_material_id?: int|null,
     *   uploaded_file?: mixed,
     *   difficulty?: string,
     *   option_count?: int,
     *   extra_instruction?: string,
     *   slots: list<array{type: string}>,
     *   existing_questions?: list<string>
     * }  $params
     * @return array{
     *   questions: list<array{type: string, question_text: string, options: list<array{label: string, text: string, is_correct: bool}>}>,
     *   generated_count: int,
     *   provider: string,
     *   model: string,
     *   duration_ms: int,
     *   warnings: list<string>
     * }
     */
    public function generateQuestions(User $user, array $params): array
    {
        $config = AiSetting::resolvedConfig();

        if (! $config['enabled']) {
            throw new RuntimeException('Fitur Generate Soal AI sedang dinonaktifkan oleh Admin Sekolah.');
        }

        if (! $config['ready']) {
            throw new RuntimeException('Konfigurasi AI belum lengkap (API Key belum diatur oleh Admin Sekolah). Hubungi Admin untuk mengaktifkannya di menu Pengaturan AI.');
        }

        $usedToday = CbtAiGenerationLog::usedTodayByUser((int) $user->id);
        if ($usedToday >= $config['daily_quota_per_teacher']) {
            throw new RuntimeException("Kuota generate soal AI harian Anda telah habis ({$usedToday}/{$config['daily_quota_per_teacher']} hari ini). Silakan lanjutkan menyusun soal manual atau coba lagi besok.");
        }

        $slots = array_values(array_filter(
            $params['slots'] ?? [],
            fn ($slot): bool => is_array($slot) && in_array($slot['type'] ?? '', ['pilihan_ganda', 'uraian'], true)
        ));

        $requestedCount = count($slots);
        if ($requestedCount < 1) {
            throw new RuntimeException('Tidak ada slot soal yang perlu dibuat.');
        }

        if ($requestedCount > $config['max_questions_per_request']) {
            throw new RuntimeException("Maksimal {$config['max_questions_per_request']} soal per sekali generate. Kurangi jumlah soal atau gunakan tombol 'Isi Slot Kosong dengan AI' secara bertahap.");
        }

        $sourceType = (string) ($params['source_type'] ?? CbtAiGenerationLog::SOURCE_TOPIC);
        $mode = (string) ($params['mode'] ?? CbtAiGenerationLog::MODE_GENERATE_BANK);
        $optionCount = ((int) ($params['option_count'] ?? 4)) === 5 ? 5 : 4;
        $difficulty = (string) ($params['difficulty'] ?? 'campuran');
        $warnings = [];

        $started = microtime(true);

        try {
            $source = $this->prepareSourcePayload($user, $config, $sourceType, $params, $warnings);

            $existingSummaries = [];
            foreach (($params['existing_questions'] ?? []) as $existingText) {
                $clean = $this->summarizePlainText((string) $existingText, 120);
                if ($clean !== '') {
                    $existingSummaries[] = $clean;
                }
            }

            $batchSize = max(1, min(15, (int) $config['batch_size']));
            $slotChunks = array_chunk($slots, $batchSize);
            $generatedQuestions = [];

            foreach ($slotChunks as $batchIndex => $chunk) {
                $batchNumber = $batchIndex + 1;
                $totalBatches = count($slotChunks);

                $batchResults = $this->executeBatch(
                    config: $config,
                    params: $params,
                    sourceText: $source['text'],
                    pdfAttachment: $source['pdf'],
                    chunk: $chunk,
                    optionCount: $optionCount,
                    difficulty: $difficulty,
                    existingSummaries: array_slice($existingSummaries, -50),
                    batchNumber: $batchNumber,
                    totalBatches: $totalBatches,
                    warnings: $warnings,
                );

                foreach ($batchResults as $item) {
                    $generatedQuestions[] = $item;
                    $summary = $this->summarizePlainText($item['question_text'], 120);
                    if ($summary !== '') {
                        $existingSummaries[] = $summary;
                    }
                }
            }

            if ($generatedQuestions === []) {
                throw new RuntimeException('AI tidak menghasilkan butir soal yang valid. Coba perjelas topik/materi lalu ulangi.');
            }

            $durationMs = (int) round((microtime(true) - $started) * 1000);

            $this->writeLog([
                'user_id' => $user->id,
                'question_bank_id' => $params['question_bank_id'] ?? null,
                'provider' => $config['provider'],
                'model' => $config['model'],
                'source_type' => $sourceType,
                'mode' => $mode,
                'requested_count' => $requestedCount,
                'generated_count' => count($generatedQuestions),
                'status' => CbtAiGenerationLog::STATUS_SUCCESS,
                'error_message' => null,
                'duration_ms' => $durationMs,
            ]);

            return [
                'questions' => $generatedQuestions,
                'generated_count' => count($generatedQuestions),
                'provider' => $config['provider'],
                'model' => $config['model'],
                'duration_ms' => $durationMs,
                'warnings' => array_values(array_unique($warnings)),
            ];
        } catch (\Throwable $e) {
            $durationMs = (int) round((microtime(true) - $started) * 1000);
            $safeMessage = $this->redactSecrets($e->getMessage(), $config['api_key']);

            $this->writeLog([
                'user_id' => $user->id,
                'question_bank_id' => $params['question_bank_id'] ?? null,
                'provider' => $config['provider'],
                'model' => $config['model'],
                'source_type' => $sourceType,
                'mode' => $mode,
                'requested_count' => $requestedCount,
                'generated_count' => 0,
                'status' => CbtAiGenerationLog::STATUS_FAILED,
                'error_message' => Str::limit($safeMessage, 950),
                'duration_ms' => $durationMs,
            ]);

            throw new RuntimeException($safeMessage, 0, $e);
        }
    }

    /**
     * Siapkan bahan sumber (teks dan/atau lampiran PDF native Gemini).
     *
     * @param  array<string, mixed>  $config
     * @param  array<string, mixed>  $params
     * @param  list<string>  $warnings
     * @return array{text: string, pdf: array{mime_type: string, data: string, filename: string}|null}
     */
    protected function prepareSourcePayload(
        User $user,
        array $config,
        string $sourceType,
        array $params,
        array &$warnings
    ): array {
        $topicText = trim((string) ($params['topic_prompt'] ?? ''));
        $bankDescription = trim((string) ($params['description'] ?? ''));
        $bankTitle = trim((string) ($params['bank_title'] ?? ''));

        if ($sourceType === CbtAiGenerationLog::SOURCE_PINTAR) {
            $materialId = (int) ($params['pintar_material_id'] ?? 0);
            if ($materialId <= 0) {
                throw new RuntimeException('Pilih salah satu Modul Ajar dari PINTAR terlebih dahulu.');
            }

            $material = AcademicMaterial::query()
                ->where('id', $materialId)
                ->where(function ($query) use ($user): void {
                    $query->where('user_id', $user->id)
                        ->orWhere('is_published', true);
                })
                ->first();

            if (! $material) {
                throw new RuntimeException('Modul Ajar PINTAR yang dipilih tidak ditemukan atau tidak dapat diakses.');
            }

            $plainDesc = trim(html_entity_decode(strip_tags((string) $material->description), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            $combinedText = "Judul Modul PINTAR: {$material->title}\n"
                . "Mata Pelajaran Modul: {$material->subject} (Kelas {$material->grade})\n";

            if ($plainDesc !== '') {
                $combinedText .= "\nRingkasan / Isi Modul:\n" . Str::limit($plainDesc, self::MAX_TEXT_CHARS, '');
            }
            if ($topicText !== '') {
                $combinedText .= "\n\nCatatan Fokus Tambahan Guru:\n{$topicText}";
            }

            $pdf = null;
            $pdfPath = trim((string) $material->pdf_file);
            if ($pdfPath !== '' && Storage::disk('public')->exists($pdfPath)) {
                $size = (int) Storage::disk('public')->size($pdfPath);
                if ($config['supports_pdf']) {
                    if ($size > 0 && $size <= self::MAX_PDF_BYTES) {
                        $bytes = Storage::disk('public')->get($pdfPath);
                        if (is_string($bytes) && $bytes !== '') {
                            $pdf = [
                                'mime_type' => 'application/pdf',
                                'data' => base64_encode($bytes),
                                'filename' => basename($pdfPath),
                            ];
                        }
                    } elseif ($size > self::MAX_PDF_BYTES) {
                        $warnings[] = 'Ukuran berkas PDF modul melebihi 10 MB, sehingga AI hanya menggunakan ringkasan teks modul.';
                    }
                } else {
                    if ($plainDesc === '' && $topicText === '') {
                        throw new RuntimeException('Provider AI saat ini belum mendukung pembacaan isi file PDF langsung. Gunakan Google Gemini di Pengaturan AI atau tambahkan catatan/ringkasan teks materi.');
                    }
                    $warnings[] = "Provider {$config['provider_label']} tidak membaca PDF biner secara langsung; soal disusun dari ringkasan teks modul PINTAR.";
                }
            } elseif ($plainDesc === '' && $topicText === '') {
                throw new RuntimeException('Modul PINTAR yang dipilih tidak memiliki deskripsi maupun berkas PDF yang dapat dibaca.');
            }

            return ['text' => trim($combinedText), 'pdf' => $pdf];
        }

        if ($sourceType === CbtAiGenerationLog::SOURCE_UPLOAD) {
            $uploaded = $params['uploaded_file'] ?? null;
            if (! $uploaded || ! method_exists($uploaded, 'getRealPath')) {
                throw new RuntimeException('Unggah file materi berformat PDF atau TXT terlebih dahulu.');
            }

            $realPath = $uploaded->getRealPath();
            if (! is_string($realPath) || ! is_file($realPath)) {
                throw new RuntimeException('Berkas materi yang diunggah tidak dapat dibaca. Silakan unggah ulang.');
            }

            $ext = strtolower((string) $uploaded->getClientOriginalExtension());
            $size = (int) filesize($realPath);

            if (! in_array($ext, ['pdf', 'txt'], true)) {
                throw new RuntimeException('Format berkas tidak didukung. Gunakan file berformat .PDF atau .TXT.');
            }

            if ($size <= 0 || $size > self::MAX_PDF_BYTES) {
                throw new RuntimeException('Ukuran berkas materi harus lebih dari 0 byte dan maksimal 10 MB.');
            }

            if ($ext === 'txt') {
                $content = (string) file_get_contents($realPath);
                $content = mb_convert_encoding($content, 'UTF-8', 'UTF-8, ISO-8859-1, Windows-1252');
                $content = trim(Str::limit($content, self::MAX_TEXT_CHARS, ''));

                if ($content === '') {
                    throw new RuntimeException('File TXT yang diunggah kosong.');
                }

                $combined = "Isi Materi dari Berkas TXT:\n{$content}";
                if ($topicText !== '') {
                    $combined .= "\n\nCatatan Fokus Tambahan Guru:\n{$topicText}";
                }

                return ['text' => $combined, 'pdf' => null];
            }

            // PDF upload
            if (! $config['supports_pdf']) {
                throw new RuntimeException("Pembacaan langsung file PDF didukung oleh Google Gemini API. Saat ini provider aktif adalah {$config['provider_label']}. Gunakan file .TXT, tempel teks materi, atau ubah provider ke Google Gemini di Portal Admin.");
            }

            $bytes = (string) file_get_contents($realPath);
            $note = $topicText !== ''
                ? "Fokus/Arahan Guru atas dokumen PDF terlampir:\n{$topicText}"
                : 'Buat soal yang sepenuhnya mengacu pada isi dokumen materi PDF terlampir.';

            return [
                'text' => $note,
                'pdf' => [
                    'mime_type' => 'application/pdf',
                    'data' => base64_encode($bytes),
                    'filename' => (string) $uploaded->getClientOriginalName(),
                ],
            ];
        }

        // Default: Topik / Kisi-Kisi / Materi Teks
        $parts = [];
        if ($topicText !== '') {
            $parts[] = $topicText;
        }
        if ($bankDescription !== '' && ! str_contains($topicText, $bankDescription)) {
            $parts[] = "Kisi-kisi Bank Soal:\n{$bankDescription}";
        }
        if ($parts === [] && $bankTitle !== '') {
            $parts[] = "Judul Paket Soal: {$bankTitle}";
        }

        $finalText = trim(implode("\n\n", $parts));
        if ($finalText === '') {
            throw new RuntimeException('Isi topik, materi, atau kisi-kisi soal terlebih dahulu agar AI dapat menyusun soal dengan tepat.');
        }

        return [
            'text' => Str::limit($finalText, self::MAX_TEXT_CHARS, ''),
            'pdf' => null,
        ];
    }

    /**
     * Eksekusi satu batch pemanggilan AI dan normalkan outputnya.
     *
     * @param  array<string, mixed>  $config
     * @param  array<string, mixed>  $params
     * @param  array{mime_type: string, data: string, filename: string}|null  $pdfAttachment
     * @param  list<array{type: string}>  $chunk
     * @param  list<string>  $existingSummaries
     * @param  list<string>  $warnings
     * @return list<array{type: string, question_text: string, options: list<array{label: string, text: string, is_correct: bool}>}>
     */
    protected function executeBatch(
        array $config,
        array $params,
        string $sourceText,
        ?array $pdfAttachment,
        array $chunk,
        int $optionCount,
        string $difficulty,
        array $existingSummaries,
        int $batchNumber,
        int $totalBatches,
        array &$warnings
    ): array {
        $pgCount = count(array_filter($chunk, fn (array $s): bool => $s['type'] === 'pilihan_ganda'));
        $essayCount = count(array_filter($chunk, fn (array $s): bool => $s['type'] === 'uraian'));
        $totalChunk = count($chunk);

        $subjectName = trim((string) ($params['subject_name'] ?? 'Umum')) ?: 'Umum';
        $grade = trim((string) ($params['grade'] ?? 'VII')) ?: 'VII';
        $bankTitle = trim((string) ($params['bank_title'] ?? ''));
        $extraInstruction = trim((string) ($params['extra_instruction'] ?? ''));

        $difficultyInstruction = match ($difficulty) {
            'mudah' => 'Mudah (Level Kognitif C1-C2 / LOTS: mengingat & memahami konsep dasar).',
            'sedang' => 'Sedang (Level Kognitif C3 / MOTS: menerapkan konsep pada situasi langsung).',
            'sulit_hots' => 'Sulit / HOTS (Level Kognitif C4-C6: menganalisis, mengevaluasi, studi kasus kontekstual, penalaran kritis).',
            default => 'Campuran Proporsional (sekitar 30% Mudah C1-C2, 45% Sedang C3, 25% HOTS C4-C6).',
        };

        $optionLabels = $optionCount === 5 ? ['A', 'B', 'C', 'D', 'E'] : ['A', 'B', 'C', 'D'];
        $optionLabelList = implode(', ', $optionLabels);

        $systemPrompt = implode("\n", [
            'Anda adalah guru profesional dan pakar penyusun soal CBT SMP (Kurikulum Merdeka Indonesia).',
            'Tugas Anda adalah menyusun butir soal ujian berkualitas tinggi, akurat secara keilmuan, bebas ambigu, berbahasa Indonesia baku yang sesuai usia siswa SMP (kecuali mata pelajaran Bahasa Inggris / Bahasa Arab / Bahasa Daerah yang sesuai konteks mapel).',
            'KEMBALIKAN HANYA JSON VALID tanpa teks pembuka/penutup atau blok markdown.',
            'Struktur JSON WAJIB:',
            '{"questions":[{"type":"pilihan_ganda"|"uraian","question_html":"<p>...</p>","options":[{"label":"A","text_html":"...","is_correct":false}]}]}',
            'Aturan format HTML aman: gunakan tag sederhana seperti <p>, <strong>, <em>, <u>, <sup>, <sub>, <br>, <ul>, <ol>, <li>, <table>. Untuk tulisan Arab gunakan <span dir="rtl">...</span>. DILARANG menyertakan nomor urut di awal teks soal (mis. "1. ") atau huruf opsi di awal teks opsi (mis. "A. "). DILARANG memakai tag <script>, <style>, <img>, atau sintaks LaTeX mentah yang tidak terbaca HTML (gunakan simbol Unicode seperti ×, ÷, ≤, ≥, √, π, °, dan tag <sup>/<sub>).',
            "Untuk setiap soal bertipe pilihan_ganda: WAJIB berisi tepat {$optionCount} opsi ({$optionLabelList}), pengecoh harus logis dan setara panjangnya, dan TEPAT 1 opsi memiliki \"is_correct\": true. Sebarkan posisi kunci jawaban secara acak dan merata di antara {$optionLabelList}.",
            'Untuk setiap soal bertipe uraian: berikan pertanyaan esai/uraian yang jelas, terukur, dan kirimkan "options": [].',
        ]);

        $sequenceLines = [];
        foreach ($chunk as $i => $slot) {
            $seqType = $slot['type'] === 'uraian' ? 'uraian' : 'pilihan_ganda';
            $sequenceLines[] = 'Soal ke-' . ($i + 1) . ': ' . $seqType;
        }

        $userPromptParts = [
            "Informasi Paket Soal:",
            "- Judul Paket: {$bankTitle}",
            "- Mata Pelajaran: {$subjectName}",
            "- Tingkat Kelas SMP: {$grade}",
            "- Tingkat Kesulitan: {$difficultyInstruction}",
            "- Jumlah soal diminta pada batch ini ({$batchNumber}/{$totalBatches}): tepat {$totalChunk} butir ({$pgCount} Pilihan Ganda dengan {$optionCount} opsi [{$optionLabelList}], {$essayCount} Esai/Uraian).",
            "- Urutan tipe soal yang harus diikuti persis:\n" . implode("\n", $sequenceLines),
        ];

        if ($extraInstruction !== '') {
            $userPromptParts[] = "Arahan Tambahan dari Guru:\n{$extraInstruction}";
        }

        if ($existingSummaries !== []) {
            $avoidList = collect($existingSummaries)
                ->map(fn (string $s, int $i): string => ($i + 1) . '. ' . $s)
                ->implode("\n");
            $userPromptParts[] = "Daftar pertanyaan yang SUDAH ADA di bank soal (WAJIB hindari duplikasi topik/kalimat yang sama):\n{$avoidList}";
        }

        $userPromptParts[] = "Bahan Materi / Topik / Kisi-Kisi Acuan:\n{$sourceText}";

        $userPrompt = implode("\n\n", $userPromptParts);

        if ($config['provider'] === AiSetting::PROVIDER_GEMINI) {
            $rawJson = $this->callGeminiRaw(
                config: $config,
                systemPrompt: $systemPrompt,
                userPrompt: $userPrompt,
                pdfAttachment: $pdfAttachment,
                responseSchema: $this->geminiQuestionsSchema(),
                maxOutputTokens: 8192
            );
        } else {
            $rawJson = $this->callOpenAiRaw(
                config: $config,
                systemPrompt: $systemPrompt,
                userPrompt: $userPrompt,
                maxTokens: 4096
            );
        }

        $decoded = $this->decodeJsonResponse($rawJson);
        $rawItems = $decoded['questions'] ?? (array_is_list($decoded) ? $decoded : []);

        if (! is_array($rawItems) || $rawItems === []) {
            throw new RuntimeException('Format respons AI tidak berisi daftar soal yang valid. Silakan coba klik generate ulang.');
        }

        return $this->normalizeBatchItems($rawItems, $chunk, $optionCount, $warnings);
    }

    /**
     * Panggil Google Gemini API (generateContent) via header x-goog-api-key.
     *
     * @param  array<string, mixed>  $config
     * @param  array{mime_type: string, data: string, filename: string}|null  $pdfAttachment
     * @param  array<string, mixed>|null  $responseSchema
     */
    protected function callGeminiRaw(
        array $config,
        string $systemPrompt,
        string $userPrompt,
        ?array $pdfAttachment = null,
        ?array $responseSchema = null,
        int $maxOutputTokens = 8192
    ): string {
        $model = ltrim((string) $config['model'], '/');
        if (str_starts_with($model, 'models/')) {
            $model = substr($model, 7);
        }

        $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent";

        $parts = [];
        if ($pdfAttachment !== null) {
            $parts[] = [
                'inline_data' => [
                    'mime_type' => $pdfAttachment['mime_type'],
                    'data' => $pdfAttachment['data'],
                ],
            ];
        }
        $parts[] = ['text' => $userPrompt];

        $generationConfig = [
            'temperature' => 0.7,
            'maxOutputTokens' => $maxOutputTokens,
            'responseMimeType' => 'application/json',
        ];

        if ($responseSchema !== null) {
            $generationConfig['responseSchema'] = $responseSchema;
        }

        $payload = [
            'system_instruction' => [
                'parts' => [
                    ['text' => $systemPrompt],
                ],
            ],
            'contents' => [
                [
                    'role' => 'user',
                    'parts' => $parts,
                ],
            ],
            'generationConfig' => $generationConfig,
        ];

        try {
            $response = Http::timeout((int) $config['timeout_seconds'])
                ->withOptions(['verify' => (bool) $config['verify_ssl']])
                ->withHeaders([
                    'x-goog-api-key' => (string) $config['api_key'],
                    'Content-Type' => 'application/json',
                ])
                ->post($url, $payload);
        } catch (ConnectionException $e) {
            throw new RuntimeException('Gagal terhubung ke server Google Gemini (koneksi terputus atau timeout). Periksa koneksi internet server lalu coba lagi.', 0, $e);
        }

        $this->ensureSuccessfulResponse($response, 'Google Gemini');

        $json = $response->json();
        $candidate = $json['candidates'][0] ?? null;
        $text = '';
        if (is_array($candidate) && isset($candidate['content']['parts']) && is_array($candidate['content']['parts'])) {
            foreach ($candidate['content']['parts'] as $part) {
                if (isset($part['text']) && is_string($part['text'])) {
                    $text .= $part['text'];
                }
            }
        }

        if (trim($text) === '') {
            $blockReason = (string) ($json['promptFeedback']['blockReason'] ?? $candidate['finishReason'] ?? '');
            $detail = $blockReason !== '' ? " (alasan: {$blockReason})" : '';
            throw new RuntimeException("Google Gemini mengembalikan respons kosong{$detail}. Coba sesuaikan teks materi lalu ulangi.");
        }

        return $text;
    }

    /**
     * Panggil OpenAI atau endpoint OpenAI-Compatible (Groq / OpenRouter / DeepSeek / Lokal).
     *
     * @param  array<string, mixed>  $config
     */
    protected function callOpenAiRaw(
        array $config,
        string $systemPrompt,
        string $userPrompt,
        int $maxTokens = 4096
    ): string {
        $baseUrl = $config['provider'] === AiSetting::PROVIDER_OPENAI
            ? 'https://api.openai.com/v1'
            : rtrim((string) $config['base_url'], '/');

        if ($baseUrl === '') {
            throw new RuntimeException('Base URL untuk provider OpenAI-Compatible belum diisi di Pengaturan AI.');
        }

        $url = str_ends_with($baseUrl, '/chat/completions')
            ? $baseUrl
            : $baseUrl . '/chat/completions';

        $payload = [
            'model' => (string) $config['model'],
            'temperature' => 0.7,
            'max_tokens' => $maxTokens,
            'response_format' => ['type' => 'json_object'],
            'messages' => [
                ['role' => 'system', 'content' => $systemPrompt],
                ['role' => 'user', 'content' => $userPrompt],
            ],
        ];

        try {
            $response = Http::timeout((int) $config['timeout_seconds'])
                ->withOptions(['verify' => (bool) $config['verify_ssl']])
                ->withToken((string) $config['api_key'])
                ->acceptJson()
                ->post($url, $payload);
        } catch (ConnectionException $e) {
            throw new RuntimeException("Gagal terhubung ke server {$config['provider_label']} (koneksi terputus atau timeout). Coba beberapa saat lagi.", 0, $e);
        }

        $this->ensureSuccessfulResponse($response, (string) $config['provider_label']);

        $text = (string) ($response->json('choices.0.message.content') ?? '');
        if (trim($text) === '') {
            throw new RuntimeException("Respons dari {$config['provider_label']} kosong. Coba ulangi beberapa saat lagi.");
        }

        return $text;
    }

    protected function ensureSuccessfulResponse(Response $response, string $providerLabel): void
    {
        if ($response->successful()) {
            return;
        }

        $status = $response->status();
        $apiError = (string) (
            $response->json('error.message')
            ?? $response->json('message')
            ?? ''
        );
        $apiErrorShort = trim($apiError) !== '' ? ' Detail: ' . Str::limit($apiError, 220) : '';

        if ($status === 401 || $status === 403) {
            throw new RuntimeException("API Key {$providerLabel} tidak valid atau tidak memiliki izin akses (HTTP {$status}). Minta Admin Sekolah memeriksa Pengaturan AI.{$apiErrorShort}");
        }

        if ($status === 404) {
            throw new RuntimeException("Model atau endpoint {$providerLabel} tidak ditemukan (HTTP 404). Periksa nama model di Pengaturan AI.{$apiErrorShort}");
        }

        if ($status === 429) {
            throw new RuntimeException("Batas kecepatan/kuota API {$providerLabel} sedang penuh (HTTP 429). Tunggu 30–60 detik lalu coba lagi.{$apiErrorShort}");
        }

        if ($status >= 500) {
            throw new RuntimeException("Server {$providerLabel} sedang mengalami gangguan sementara (HTTP {$status}). Silakan coba beberapa saat lagi.");
        }

        throw new RuntimeException("Permintaan ke {$providerLabel} gagal (HTTP {$status}).{$apiErrorShort}");
    }

    /**
     * Skema JSON terstruktur untuk Google Gemini API.
     *
     * @return array<string, mixed>
     */
    protected function geminiQuestionsSchema(): array
    {
        return [
            'type' => 'OBJECT',
            'properties' => [
                'questions' => [
                    'type' => 'ARRAY',
                    'items' => [
                        'type' => 'OBJECT',
                        'properties' => [
                            'type' => [
                                'type' => 'STRING',
                                'enum' => ['pilihan_ganda', 'uraian'],
                            ],
                            'question_html' => ['type' => 'STRING'],
                            'options' => [
                                'type' => 'ARRAY',
                                'items' => [
                                    'type' => 'OBJECT',
                                    'properties' => [
                                        'label' => ['type' => 'STRING'],
                                        'text_html' => ['type' => 'STRING'],
                                        'is_correct' => ['type' => 'BOOLEAN'],
                                    ],
                                    'required' => ['label', 'text_html', 'is_correct'],
                                ],
                            ],
                        ],
                        'required' => ['type', 'question_html'],
                    ],
                ],
            ],
            'required' => ['questions'],
        ];
    }

    /**
     * Parse teks JSON dari AI secara defensif (termasuk jika dibungkus code fence).
     *
     * @return array<string, mixed>
     */
    protected function decodeJsonResponse(string $raw): array
    {
        $trimmed = trim($raw);

        // Bersihkan code fence ```json ... ``` bila ada
        if (preg_match('/^```(?:json)?\s*(.*?)\s*```$/is', $trimmed, $matches) === 1) {
            $trimmed = trim($matches[1]);
        }

        $decoded = json_decode($trimmed, true);
        if (is_array($decoded)) {
            return $decoded;
        }

        // Coba ekstrak objek JSON utama pertama jika ada teks tambahan
        $start = strpos($trimmed, '{');
        $end = strrpos($trimmed, '}');
        if ($start !== false && $end !== false && $end > $start) {
            $slice = substr($trimmed, $start, $end - $start + 1);
            $decoded = json_decode($slice, true);
            if (is_array($decoded)) {
                return $decoded;
            }
        }

        throw new RuntimeException('Respons AI tidak dapat dibaca sebagai JSON yang valid. Silakan coba klik generate ulang.');
    }

    /**
     * Normalisasi, sanitasi anti-XSS, dan validasi kunci jawaban tiap soal.
     *
     * @param  array<int, mixed>  $rawItems
     * @param  list<array{type: string}>  $expectedChunk
     * @param  list<string>  $warnings
     * @return list<array{type: string, question_text: string, options: list<array{label: string, text: string, is_correct: bool}>}>
     */
    protected function normalizeBatchItems(array $rawItems, array $expectedChunk, int $optionCount, array &$warnings): array
    {
        $labels = $optionCount === 5 ? ['A', 'B', 'C', 'D', 'E'] : ['A', 'B', 'C', 'D'];
        $normalized = [];
        $correctedKeyNotice = false;

        foreach ($expectedChunk as $idx => $slot) {
            $item = $rawItems[$idx] ?? null;
            if (! is_array($item)) {
                continue;
            }

            $expectedType = $slot['type'] === 'uraian' ? 'uraian' : 'pilihan_ganda';
            $rawQuestion = (string) ($item['question_html'] ?? $item['question_text'] ?? $item['question'] ?? '');
            $cleanQuestion = RichTextSanitizer::clean($this->stripLeadingQuestionNumber($rawQuestion));

            if (! RichTextSanitizer::hasMeaningfulContent($cleanQuestion)) {
                continue;
            }

            if ($expectedType === 'uraian') {
                $normalized[] = [
                    'type' => 'uraian',
                    'question_text' => $cleanQuestion,
                    'options' => [],
                ];

                continue;
            }

            $rawOptions = is_array($item['options'] ?? null) ? array_values($item['options']) : [];
            $cleanOptions = [];

            foreach ($labels as $optIdx => $label) {
                $rawOpt = $rawOptions[$optIdx] ?? null;
                $rawOptText = '';
                $isCorrect = false;

                if (is_array($rawOpt)) {
                    $rawOptText = (string) ($rawOpt['text_html'] ?? $rawOpt['option_text'] ?? $rawOpt['text'] ?? '');
                    $isCorrect = filter_var($rawOpt['is_correct'] ?? false, FILTER_VALIDATE_BOOL);
                } elseif (is_string($rawOpt)) {
                    $rawOptText = $rawOpt;
                }

                $cleanOptText = RichTextSanitizer::clean($this->stripLeadingOptionLabel($rawOptText));
                if (! RichTextSanitizer::hasMeaningfulContent($cleanOptText)) {
                    continue;
                }

                $cleanOptions[] = [
                    'label' => $label,
                    'text' => $cleanOptText,
                    'is_correct' => $isCorrect,
                ];
            }

            // Minimal 2 opsi valid untuk pilihan ganda
            if (count($cleanOptions) < 2) {
                continue;
            }

            // Pastikan label berurutan rapi (A, B, C, D...) dan TEPAT 1 kunci benar
            $correctIndexes = [];
            foreach ($cleanOptions as $i => $opt) {
                $cleanOptions[$i]['label'] = $labels[$i] ?? chr(65 + $i);
                if ($opt['is_correct']) {
                    $correctIndexes[] = $i;
                }
            }

            if (count($correctIndexes) === 0) {
                $cleanOptions[0]['is_correct'] = true;
                $correctedKeyNotice = true;
            } elseif (count($correctIndexes) > 1) {
                $keepIndex = $correctIndexes[0];
                foreach ($cleanOptions as $i => $opt) {
                    $cleanOptions[$i]['is_correct'] = ($i === $keepIndex);
                }
                $correctedKeyNotice = true;
            }

            $normalized[] = [
                'type' => 'pilihan_ganda',
                'question_text' => $cleanQuestion,
                'options' => $cleanOptions,
            ];
        }

        if ($correctedKeyNotice) {
            $warnings[] = 'Beberapa soal mengalami penyesuaian kunci jawaban otomatis. Mohon periksa kembali kunci jawaban setiap nomor.';
        }

        return $normalized;
    }

    protected function stripLeadingQuestionNumber(string $html): string
    {
        $trimmed = trim($html);

        // Hapus pola "1. " atau "<p>1. " yang kadang tetap disisipkan AI
        return (string) preg_replace('/^(\s*(?:<p[^>]*>\s*)?)\d{1,3}[\.\)]\s+/i', '$1', $trimmed, 1);
    }

    protected function stripLeadingOptionLabel(string $html): string
    {
        $trimmed = trim($html);

        return (string) preg_replace('/^(\s*(?:<p[^>]*>\s*)?)[A-E][\.\)]\s+/i', '$1', $trimmed, 1);
    }

    protected function summarizePlainText(string $html, int $limit = 120): string
    {
        $plain = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $plain = trim((string) preg_replace('/\s+/u', ' ', $plain));

        return Str::limit($plain, $limit, '...');
    }

    protected function redactSecrets(string $message, string $apiKey): string
    {
        if ($apiKey !== '') {
            $message = str_replace($apiKey, '[REDACTED]', $message);
        }

        return $message;
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    protected function writeLog(array $attributes): void
    {
        try {
            CbtAiGenerationLog::query()->create($attributes);
        } catch (\Throwable) {
            // Jangan gagalkan alur utama jika logging terganggu
        }
    }
}
