<x-filament-panels::page>
    @php
        $summary = $this->getUsageSummary();
        $recentLogs = $this->getRecentLogs();
        $presets = $this->getModelPresetsForActiveProvider();
        $providerOptions = \App\Models\AiSetting::providerOptions();
        $isReadyNow = $isEnabled && $maskedApiKey !== '' && ($provider !== 'openai_compatible' || trim($baseUrl) !== '');
    @endphp

    <style>
        .ai-set-shell {
            max-width: 72rem;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
        }
        .ai-set-stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 0.9rem;
        }
        @media (max-width: 900px) {
            .ai-set-stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
        @media (max-width: 520px) {
            .ai-set-stats {
                grid-template-columns: 1fr;
            }
        }
        .ai-set-stat-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 1rem;
            padding: 1.05rem 1.15rem;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        }
        .dark .ai-set-stat-card {
            background: #18181b;
            border-color: #27272a;
        }
        .ai-set-stat-label {
            font-size: 0.74rem;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }
        .dark .ai-set-stat-label {
            color: #a1a1aa;
        }
        .ai-set-stat-value {
            font-size: 1.35rem;
            font-weight: 800;
            color: #0f172a;
            margin-top: 0.3rem;
            line-height: 1.2;
        }
        .dark .ai-set-stat-value {
            color: #f8fafc;
        }
        .ai-set-stat-sub {
            font-size: 0.74rem;
            color: #64748b;
            margin-top: 0.25rem;
        }
        .dark .ai-set-stat-sub {
            color: #a1a1aa;
        }
        .ai-set-grid-main {
            display: grid;
            grid-template-columns: minmax(0, 1.55fr) minmax(0, 1fr);
            gap: 1.25rem;
            align-items: start;
        }
        @media (max-width: 1024px) {
            .ai-set-grid-main {
                grid-template-columns: 1fr;
            }
        }
        .ai-set-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 1rem;
            padding: 1.4rem;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
        }
        .dark .ai-set-card {
            background: #18181b;
            border-color: #27272a;
        }
        .ai-set-card-head {
            border-bottom: 1px solid #f1f5f9;
            padding-bottom: 0.9rem;
            margin-bottom: 1.15rem;
        }
        .dark .ai-set-card-head {
            border-bottom-color: #27272a;
        }
        .ai-set-title {
            font-size: 1.05rem;
            font-weight: 800;
            color: #0f172a;
            margin: 0;
        }
        .dark .ai-set-title {
            color: #f8fafc;
        }
        .ai-set-desc {
            font-size: 0.8rem;
            color: #64748b;
            margin: 0.25rem 0 0;
            line-height: 1.5;
        }
        .dark .ai-set-desc {
            color: #a1a1aa;
        }
        .ai-set-field {
            display: flex;
            flex-direction: column;
            gap: 0.35rem;
            margin-bottom: 1rem;
        }
        .ai-set-label {
            font-size: 0.83rem;
            font-weight: 700;
            color: #1e293b;
        }
        .dark .ai-set-label {
            color: #e4e4e7;
        }
        .ai-set-input,
        .ai-set-select {
            width: 100%;
            border-radius: 0.65rem;
            border: 1.5px solid #cbd5e1;
            background: #ffffff;
            color: #0f172a;
            padding: 0.62rem 0.85rem;
            font-size: 0.86rem;
            box-sizing: border-box;
        }
        .dark .ai-set-input,
        .dark .ai-set-select {
            border-color: #3f3f46;
            background: #09090b;
            color: #f4f4f5;
        }
        .ai-set-input:focus,
        .ai-set-select:focus {
            outline: none;
            border-color: #0e7490;
            box-shadow: 0 0 0 3px rgba(14, 116, 144, 0.16);
        }
        .ai-set-help {
            font-size: 0.75rem;
            color: #64748b;
            line-height: 1.45;
        }
        .dark .ai-set-help {
            color: #a1a1aa;
        }
        .ai-set-error {
            font-size: 0.76rem;
            font-weight: 600;
            color: #dc2626;
        }
        .ai-set-row-2 {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.9rem;
        }
        .ai-set-row-3 {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 0.85rem;
        }
        @media (max-width: 640px) {
            .ai-set-row-2,
            .ai-set-row-3 {
                grid-template-columns: 1fr;
            }
        }
        .ai-set-toggle-box {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 0.95rem 1.05rem;
            border-radius: 0.85rem;
            border: 1.5px solid #cbd5e1;
            background: #f8fafc;
            margin-bottom: 1.15rem;
        }
        .dark .ai-set-toggle-box {
            border-color: #3f3f46;
            background: #09090b;
        }
        .ai-set-toggle-box.is-on {
            border-color: #0e7490;
            background: #ecfeff;
        }
        .dark .ai-set-toggle-box.is-on {
            border-color: #06b6d4;
            background: rgba(6, 182, 212, 0.1);
        }
        .ai-set-presets {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.35rem;
            margin-top: 0.25rem;
        }
        .ai-set-chip {
            padding: 0.24rem 0.6rem;
            border-radius: 9999px;
            border: 1px solid #cbd5e1;
            background: #f8fafc;
            color: #334155;
            font-size: 0.72rem;
            font-weight: 700;
            cursor: pointer;
        }
        .dark .ai-set-chip {
            border-color: #3f3f46;
            background: #27272a;
            color: #e4e4e7;
        }
        .ai-set-chip:hover {
            border-color: #0e7490;
            color: #0e7490;
        }
        .ai-set-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.28rem 0.7rem;
            border-radius: 9999px;
            font-size: 0.74rem;
            font-weight: 700;
        }
        .ai-set-badge-ok {
            background: #dcfce7;
            color: #166534;
        }
        .dark .ai-set-badge-ok {
            background: rgba(34, 197, 94, 0.2);
            color: #86efac;
        }
        .ai-set-badge-warn {
            background: #fef3c7;
            color: #92400e;
        }
        .dark .ai-set-badge-warn {
            background: rgba(245, 158, 11, 0.2);
            color: #fcd34d;
        }
        .ai-set-badge-err {
            background: #fee2e2;
            color: #991b1b;
        }
        .dark .ai-set-badge-err {
            background: rgba(239, 68, 68, 0.2);
            color: #fca5a5;
        }
        .ai-set-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.65rem;
            padding-top: 1rem;
            margin-top: 0.5rem;
            border-top: 1px solid #f1f5f9;
        }
        .dark .ai-set-actions {
            border-top-color: #27272a;
        }
        .ai-set-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            padding: 0.62rem 1.15rem;
            border-radius: 0.7rem;
            font-size: 0.84rem;
            font-weight: 700;
            border: 1.5px solid transparent;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .ai-set-btn:disabled {
            opacity: 0.55;
            cursor: not-allowed;
        }
        .ai-set-btn-primary {
            background: #0e7490;
            color: #ffffff;
        }
        .ai-set-btn-primary:hover:not(:disabled) {
            background: #155e75;
        }
        .ai-set-btn-secondary {
            background: #ffffff;
            border-color: #cbd5e1;
            color: #334155;
        }
        .dark .ai-set-btn-secondary {
            background: #27272a;
            border-color: #3f3f46;
            color: #e4e4e7;
        }
        .ai-set-btn-danger {
            background: #fef2f2;
            border-color: #fecaca;
            color: #b91c1c;
            padding: 0.35rem 0.7rem;
            font-size: 0.74rem;
        }
        .ai-set-guide-step {
            display: flex;
            gap: 0.65rem;
            align-items: flex-start;
            font-size: 0.8rem;
            color: #334155;
            line-height: 1.5;
            margin-bottom: 0.75rem;
        }
        .dark .ai-set-guide-step {
            color: #d4d4d8;
        }
        .ai-set-guide-num {
            width: 1.45rem;
            height: 1.45rem;
            border-radius: 9999px;
            background: #0e7490;
            color: #ffffff;
            font-weight: 800;
            font-size: 0.72rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin-top: 0.1rem;
        }
        .ai-set-table-wrap {
            overflow-x: auto;
        }
        .ai-set-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.8rem;
        }
        .ai-set-table th,
        .ai-set-table td {
            text-align: left;
            padding: 0.65rem 0.75rem;
            border-bottom: 1px solid #f1f5f9;
        }
        .dark .ai-set-table th,
        .dark .ai-set-table td {
            border-bottom-color: #27272a;
        }
        .ai-set-table th {
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            color: #64748b;
            font-weight: 800;
        }
    </style>

    <div class="ai-set-shell">
        {{-- RINGKASAN STATUS & STATISTIK --}}
        <div class="ai-set-stats">
            <div class="ai-set-stat-card">
                <div class="ai-set-stat-label">Status Layanan AI</div>
                <div class="ai-set-stat-value" style="font-size: 1.05rem; margin-top: 0.45rem;">
                    @if($isReadyNow)
                        <span class="ai-set-badge ai-set-badge-ok">● Aktif &amp; Siap Dipakai</span>
                    @elseif($isEnabled)
                        <span class="ai-set-badge ai-set-badge-warn">● Aktif (API Key Kosong)</span>
                    @else
                        <span class="ai-set-badge ai-set-badge-warn">● Nonaktif</span>
                    @endif
                </div>
                <div class="ai-set-stat-sub">{{ \App\Models\AiSetting::providerLabel($provider) }} &bull; {{ $model }}</div>
            </div>

            <div class="ai-set-stat-card">
                <div class="ai-set-stat-label">Generate Hari Ini</div>
                <div class="ai-set-stat-value">{{ $summary['today_requests'] }} Kali</div>
                <div class="ai-set-stat-sub">{{ $summary['today_questions'] }} butir soal berhasil dibuat</div>
            </div>

            <div class="ai-set-stat-card">
                <div class="ai-set-stat-label">Total 7 Hari Terakhir</div>
                <div class="ai-set-stat-value">{{ $summary['week_questions'] }} Soal</div>
                <div class="ai-set-stat-sub">Dari {{ $summary['week_requests'] }} permintaan sukses</div>
            </div>

            <div class="ai-set-stat-card">
                <div class="ai-set-stat-label">Kuota Harian Guru</div>
                <div class="ai-set-stat-value">{{ $dailyQuotaPerTeacher }} / Hari</div>
                <div class="ai-set-stat-sub">Maks. {{ $maxQuestionsPerRequest }} soal per generate</div>
            </div>
        </div>

        <div class="ai-set-grid-main">
            {{-- FORM KONFIGURASI AI TERPUSAT --}}
            <div class="ai-set-card">
                <div class="ai-set-card-head">
                    <h2 class="ai-set-title">Konfigurasi Provider &amp; API Key AI</h2>
                    <p class="ai-set-desc">
                        API Key disimpan <strong>terenkripsi</strong> di database dan tidak pernah ditampilkan kepada Guru. Seluruh Guru di Portal Guru otomatis menggunakan konfigurasi terpusat ini.
                    </p>
                </div>

                <form wire:submit="saveSettings">
                    <div class="ai-set-toggle-box {{ $isEnabled ? 'is-on' : '' }}">
                        <div>
                            <div style="font-size: 0.88rem; font-weight: 800; color: inherit;">
                                Aktifkan Fitur Generate Soal AI di Portal Guru
                            </div>
                            <div class="ai-set-help">
                                Jika aktif dan API Key valid, tombol <strong>✨ Generate Soal Otomatis (AI)</strong> aktif di Wizard Bank &amp; Butir Soal CBT.
                            </div>
                        </div>
                        <label style="display: inline-flex; align-items: center; gap: 0.5rem; cursor: pointer; font-weight: 700; font-size: 0.84rem; flex-shrink: 0;">
                            <input type="checkbox" wire:model.live="isEnabled" style="width: 1.15rem; height: 1.15rem; accent-color: #0e7490;">
                            <span>{{ $isEnabled ? 'Aktif' : 'Nonaktif' }}</span>
                        </label>
                    </div>

                    <div class="ai-set-field">
                        <label for="ai-provider" class="ai-set-label">Penyedia Layanan AI (Provider)</label>
                        <select id="ai-provider" wire:model.live="provider" class="ai-set-select">
                            @foreach($providerOptions as $key => $label)
                                <option value="{{ $key }}">{{ $label }}</option>
                            @endforeach
                        </select>
                        <span class="ai-set-help">
                            @if($provider === 'gemini')
                                <strong>Keunggulan Gemini:</strong> Mendukung kuota gratis Google AI Studio serta dapat membaca isi <strong>file PDF Modul PINTAR &amp; Upload PDF</strong> secara langsung.
                            @elseif($provider === 'openai')
                                Menggunakan endpoint resmi <code>https://api.openai.com/v1/chat/completions</code> (berbayar sesuai saldo OpenAI).
                            @else
                                Kompatibel dengan layanan bergaya OpenAI seperti <strong>Groq</strong> (<code>https://api.groq.com/openai/v1</code>), <strong>OpenRouter</strong> (<code>https://openrouter.ai/api/v1</code>), atau <strong>DeepSeek</strong>.
                            @endif
                        </span>
                        @error('provider') <span class="ai-set-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="ai-set-field">
                        <label for="ai-model" class="ai-set-label">Nama Model AI</label>
                        <input id="ai-model" type="text" wire:model="model" class="ai-set-input" placeholder="Contoh: gemini-2.5-flash">
                        <div class="ai-set-presets">
                            <span class="ai-set-help">Rekomendasi:</span>
                            @foreach($presets as $preset)
                                <button type="button" wire:click="applyModelPreset('{{ $preset }}')" class="ai-set-chip">{{ $preset }}</button>
                            @endforeach
                        </div>
                        @error('model') <span class="ai-set-error">{{ $message }}</span> @enderror
                    </div>

                    @if($provider === 'openai_compatible')
                        <div class="ai-set-field">
                            <label for="ai-base-url" class="ai-set-label">Base URL Endpoint OpenAI-Compatible</label>
                            <input id="ai-base-url" type="url" wire:model="baseUrl" class="ai-set-input" placeholder="https://api.groq.com/openai/v1">
                            <span class="ai-set-help">Contoh: <code>https://api.groq.com/openai/v1</code> atau <code>https://openrouter.ai/api/v1</code>.</span>
                            @error('baseUrl') <span class="ai-set-error">{{ $message }}</span> @enderror
                        </div>
                    @endif

                    <div class="ai-set-field">
                        <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 0.5rem;">
                            <label for="ai-api-key" class="ai-set-label">API Key Rahasia</label>
                            @if($hasSavedDbKey)
                                <button type="button"
                                        wire:click="clearSavedApiKey"
                                        wire:confirm="Hapus API Key yang tersimpan di database?"
                                        class="ai-set-btn ai-set-btn-danger">
                                    Hapus API Key Tersimpan
                                </button>
                            @endif
                        </div>
                        <input id="ai-api-key"
                               type="password"
                               wire:model="apiKeyInput"
                               autocomplete="new-password"
                               class="ai-set-input"
                               placeholder="{{ $maskedApiKey !== '' ? 'Biarkan kosong untuk mempertahankan API Key tersimpan (' . $maskedApiKey . ')' : 'Tempel API Key di sini (mis. AIzaSy...)' }}">
                        <span class="ai-set-help">
                            @if($apiKeySource === 'database')
                                Tersimpan terenkripsi di database: <code>{{ $maskedApiKey }}</code>. Isi kolom ini hanya jika ingin mengganti dengan API Key baru.
                            @elseif($apiKeySource === 'env')
                                Menggunakan fallback <code>AI_API_KEY</code> dari berkas <code>.env</code> server: <code>{{ $maskedApiKey }}</code>.
                            @else
                                Belum ada API Key tersimpan. Tempel API Key dari Google AI Studio / penyedia pilihan Anda.
                            @endif
                        </span>
                        @error('apiKeyInput') <span class="ai-set-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="ai-set-row-3">
                        <div class="ai-set-field" style="margin-bottom: 0;">
                            <label for="ai-daily-quota" class="ai-set-label">Kuota Harian / Guru</label>
                            <input id="ai-daily-quota" type="number" min="1" max="200" wire:model="dailyQuotaPerTeacher" class="ai-set-input">
                            <span class="ai-set-help">Jumlah generate sukses per hari (WIB).</span>
                            @error('dailyQuotaPerTeacher') <span class="ai-set-error">{{ $message }}</span> @enderror
                        </div>

                        <div class="ai-set-field" style="margin-bottom: 0;">
                            <label for="ai-max-q" class="ai-set-label">Maks. Soal / Request</label>
                            <input id="ai-max-q" type="number" min="1" max="100" wire:model="maxQuestionsPerRequest" class="ai-set-input">
                            <span class="ai-set-help">Otomatis dibagi batch &le;15 soal.</span>
                            @error('maxQuestionsPerRequest') <span class="ai-set-error">{{ $message }}</span> @enderror
                        </div>

                        <div class="ai-set-field" style="margin-bottom: 0;">
                            <label for="ai-timeout" class="ai-set-label">Timeout API (Detik)</label>
                            <input id="ai-timeout" type="number" min="15" max="300" wire:model="timeoutSeconds" class="ai-set-input">
                            <span class="ai-set-help">Disarankan 60–120 detik.</span>
                            @error('timeoutSeconds') <span class="ai-set-error">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    @if($lastTestResult)
                        <div style="margin-top: 1rem; padding: 0.85rem 1rem; border-radius: 0.75rem; font-size: 0.82rem; border: 1px solid {{ $lastTestResult['ok'] ? '#86efac' : '#fecaca' }}; background: {{ $lastTestResult['ok'] ? '#f0fdf4' : '#fef2f2' }}; color: {{ $lastTestResult['ok'] ? '#166534' : '#991b1b' }};">
                            <strong>{{ $lastTestResult['ok'] ? '✓ Uji Koneksi Sukses:' : '✕ Uji Koneksi Gagal:' }}</strong>
                            {{ $lastTestResult['message'] }}
                        </div>
                    @endif

                    <div class="ai-set-actions">
                        <button type="submit" wire:loading.attr="disabled" class="ai-set-btn ai-set-btn-primary">
                            <span wire:loading.remove wire:target="saveSettings">💾 Simpan Pengaturan AI</span>
                            <span wire:loading wire:target="saveSettings">Menyimpan...</span>
                        </button>

                        <button type="button" wire:click="testConnection" wire:loading.attr="disabled" class="ai-set-btn ai-set-btn-secondary">
                            <span wire:loading.remove wire:target="testConnection">🔌 Uji Koneksi AI</span>
                            <span wire:loading wire:target="testConnection">Menguji Koneksi...</span>
                        </button>
                    </div>
                </form>
            </div>

            {{-- PANDUAN SINGKAT GOOGLE AI STUDIO --}}
            <div class="ai-set-card">
                <div class="ai-set-card-head">
                    <h2 class="ai-set-title">Panduan Cepat API Key Gratis (Gemini)</h2>
                    <p class="ai-set-desc">
                        Langkah mudah mendapatkan API Key Google Gemini untuk operasional CBT sekolah.
                    </p>
                </div>

                <div class="ai-set-guide-step">
                    <span class="ai-set-guide-num">1</span>
                    <div>
                        Buka <strong>Google AI Studio</strong> di
                        <a href="https://aistudio.google.com/apikey" target="_blank" rel="noopener noreferrer" style="color: #0e7490; font-weight: 700; text-decoration: underline;">aistudio.google.com/apikey</a>
                        lalu masuk menggunakan akun Google resmi sekolah / admin.
                    </div>
                </div>

                <div class="ai-set-guide-step">
                    <span class="ai-set-guide-num">2</span>
                    <div>
                        Klik tombol <strong>Create API key</strong>, pilih proyek Google Cloud baru/tersedia, lalu salin kode kunci (diawali <code>AIza...</code>).
                    </div>
                </div>

                <div class="ai-set-guide-step">
                    <span class="ai-set-guide-num">3</span>
                    <div>
                        Tempel kunci pada kolom <strong>API Key Rahasia</strong> di samping, aktifkan toggle layanan, klik <strong>Uji Koneksi AI</strong>, lalu klik <strong>Simpan Pengaturan AI</strong>.
                    </div>
                </div>

                <div style="margin-top: 1rem; padding: 0.85rem; border-radius: 0.75rem; background: #f0f9ff; border: 1px solid #bae6fd; color: #0c4a6e; font-size: 0.78rem; line-height: 1.55;">
                    <strong>Catatan Keamanan:</strong>
                    <ul style="margin: 0.35rem 0 0 1.1rem; padding: 0;">
                        <li>API Key dienkripsi otomatis memakai <code>APP_KEY</code> Laravel sebelum masuk ke database.</li>
                        <li>Guru <strong>tidak memiliki akses</strong> ke halaman ini maupun isi API Key.</li>
                        <li>Batasi kuota harian per guru (rekomendasi: <code>10–20</code>/hari) agar penggunaan tetap efisien.</li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- RIWAYAT PENGGUNAAN AI TERBARU --}}
        <div class="ai-set-card">
            <div class="ai-set-card-head">
                <h2 class="ai-set-title">Riwayat Penggunaan Generate Soal AI (10 Terakhir)</h2>
                <p class="ai-set-desc">
                    Pantau aktivitas pemakaian AI oleh Guru di Portal Guru beserta status keberhasilan dan jumlah soal yang dihasilkan.
                </p>
            </div>

            @if($recentLogs->isEmpty())
                <div style="text-align: center; padding: 1.5rem; font-size: 0.84rem; color: #64748b;">
                    Belum ada riwayat penggunaan fitur Generate Soal AI.
                </div>
            @else
                <div class="ai-set-table-wrap">
                    <table class="ai-set-table">
                        <thead>
                            <tr>
                                <th>Waktu (WIB)</th>
                                <th>Guru</th>
                                <th>Bank Soal</th>
                                <th>Mode &amp; Sumber</th>
                                <th>Hasil</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentLogs as $log)
                                <tr>
                                    <td style="white-space: nowrap;">{{ $log->created_at?->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}</td>
                                    <td style="font-weight: 700;">{{ $log->user?->name ?? '-' }}</td>
                                    <td>{{ $log->questionBank?->title ?? '-' }}</td>
                                    <td>
                                        <div>{{ $log->mode_label }}</div>
                                        <div style="font-size: 0.72rem; color: #64748b;">{{ $log->source_label }} &bull; {{ $log->model }}</div>
                                    </td>
                                    <td style="white-space: nowrap;">
                                        <strong>{{ $log->generated_count }}</strong> / {{ $log->requested_count }} soal
                                        @if($log->duration_ms)
                                            <div style="font-size: 0.71rem; color: #64748b;">{{ number_format($log->duration_ms / 1000, 1) }} dtk</div>
                                        @endif
                                    </td>
                                    <td>
                                        @if($log->status === 'success')
                                            <span class="ai-set-badge ai-set-badge-ok">Berhasil</span>
                                        @else
                                            <span class="ai-set-badge ai-set-badge-err" title="{{ $log->error_message }}">Gagal</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</x-filament-panels::page>
