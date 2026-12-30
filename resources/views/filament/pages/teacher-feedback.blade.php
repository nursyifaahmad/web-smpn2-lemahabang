<x-filament-panels::page>
    @php
        $myReports = $this->getMyReports();
        $categories = \App\Models\FeedbackReport::categoryOptions();
        $priorities = \App\Models\FeedbackReport::priorityOptions();
        $modules = \App\Models\FeedbackReport::moduleAreaOptions();
    @endphp

    <style>
        .fb-shell { max-width: 68rem; margin: 0 auto; display: flex; flex-direction: column; gap: 1.25rem; }
        .fb-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 1rem; padding: 1.4rem; box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04); }
        .dark .fb-card { background: #18181b; border-color: #27272a; }
        .fb-head { border-bottom: 1px solid #f1f5f9; padding-bottom: 0.9rem; margin-bottom: 1.15rem; }
        .dark .fb-head { border-bottom-color: #27272a; }
        .fb-title { font-size: 1.08rem; font-weight: 800; color: #0f172a; margin: 0; }
        .dark .fb-title { color: #f8fafc; }
        .fb-desc { font-size: 0.82rem; color: #64748b; margin: 0.25rem 0 0; line-height: 1.5; }
        .dark .fb-desc { color: #a1a1aa; }
        .fb-grid-3 { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 0.9rem; }
        @media (max-width: 768px) { .fb-grid-3 { grid-template-columns: 1fr; } }
        .fb-field { display: flex; flex-direction: column; gap: 0.35rem; margin-bottom: 1rem; }
        .fb-label { font-size: 0.83rem; font-weight: 700; color: #1e293b; }
        .dark .fb-label { color: #e4e4e7; }
        .fb-input, .fb-select, .fb-textarea {
            width: 100%; border-radius: 0.65rem; border: 1.5px solid #cbd5e1;
            background: #ffffff; color: #0f172a; padding: 0.62rem 0.85rem; font-size: 0.86rem; box-sizing: border-box;
        }
        .dark .fb-input, .dark .fb-select, .dark .fb-textarea { border-color: #3f3f46; background: #09090b; color: #f4f4f5; }
        .fb-input:focus, .fb-select:focus, .fb-textarea:focus { outline: none; border-color: #059669; box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.15); }
        .fb-help { font-size: 0.75rem; color: #64748b; }
        .fb-error { font-size: 0.76rem; font-weight: 600; color: #dc2626; }
        .fb-btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 0.45rem;
            padding: 0.65rem 1.25rem; border-radius: 0.72rem; font-size: 0.86rem; font-weight: 700;
            border: none; cursor: pointer; background: #059669; color: #ffffff;
            box-shadow: 0 3px 10px rgba(5, 150, 105, 0.25); transition: all 0.15s ease;
        }
        .fb-btn:hover:not(:disabled) { background: #047857; }
        .fb-btn:disabled { opacity: 0.55; cursor: not-allowed; }
        .fb-item {
            border: 1px solid #e2e8f0; border-radius: 0.9rem; padding: 1rem 1.15rem;
            background: #f8fafc; display: flex; flex-direction: column; gap: 0.55rem;
        }
        .dark .fb-item { border-color: #27272a; background: #09090b; }
        .fb-item-head { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 0.5rem; }
        .fb-badge { display: inline-flex; align-items: center; padding: 0.2rem 0.6rem; border-radius: 9999px; font-size: 0.7rem; font-weight: 800; }
        .fb-st-new { background: #fee2e2; color: #991b1b; }
        .fb-st-in_progress { background: #fef3c7; color: #92400e; }
        .fb-st-resolved { background: #dcfce7; color: #166534; }
        .fb-st-rejected { background: #e2e8f0; color: #475569; }
        .fb-cat-bug { background: #ffedd5; color: #9a3412; }
        .fb-cat-suggestion { background: #e0f2fe; color: #075985; }
        .fb-cat-other { background: #f3e8ff; color: #6b21a8; }
        .fb-reply-box {
            padding: 0.8rem 0.95rem; border-radius: 0.75rem;
            background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; font-size: 0.82rem; line-height: 1.55;
        }
        .dark .fb-reply-box { background: rgba(16, 185, 129, 0.12); border-color: rgba(16, 185, 129, 0.3); color: #a7f3d0; }
    </style>

    <div class="fb-shell">
        <div class="fb-card">
            <div class="fb-head">
                <h2 class="fb-title">Kirim Laporan Bug atau Saran Fitur Baru</h2>
                <p class="fb-desc">
                    Menemukan kendala, tampilan kurang pas, atau punya ide fitur baru untuk Portal Web Utama / CBT / PINTAR? Sampaikan di sini — laporan langsung tercatat dan diteruskan ke <strong>Bot Telegram Pengelola</strong>.
                </p>
            </div>

            <form wire:submit="submitReport">
                <div class="fb-grid-3">
                    <div class="fb-field">
                        <label for="fb-category" class="fb-label">Jenis Laporan <span style="color:#dc2626;">*</span></label>
                        <select id="fb-category" wire:model="category" class="fb-select">
                            @foreach($categories as $key => $label)
                                <option value="{{ $key }}">{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('category') <span class="fb-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="fb-field">
                        <label for="fb-priority" class="fb-label">Tingkat Urgensi <span style="color:#dc2626;">*</span></label>
                        <select id="fb-priority" wire:model="priority" class="fb-select">
                            @foreach($priorities as $key => $label)
                                <option value="{{ $key }}">{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('priority') <span class="fb-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="fb-field">
                        <label for="fb-module" class="fb-label">Menu / Bagian Terkait</label>
                        <select id="fb-module" wire:model="moduleArea" class="fb-select">
                            @foreach($modules as $mod)
                                <option value="{{ $mod }}">{{ $mod }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="fb-field">
                    <label for="fb-title" class="fb-label">Judul Singkat Laporan / Saran <span style="color:#dc2626;">*</span></label>
                    <input id="fb-title" type="text" wire:model="reportTitle" class="fb-input" placeholder="Contoh: Tombol export nilai PDF tidak muncul saat filter kelas VII-A">
                    @error('reportTitle') <span class="fb-error">{{ $message }}</span> @enderror
                </div>

                <div class="fb-field">
                    <label for="fb-desc" class="fb-label">Penjelasan Detail / Kronologi <span style="color:#dc2626;">*</span></label>
                    <textarea id="fb-desc" wire:model="description" rows="4" class="fb-textarea" placeholder="Ceritakan langkah yang dilakukan, kendala yang muncul, atau usulan fitur yang diharapkan..."></textarea>
                    @error('description') <span class="fb-error">{{ $message }}</span> @enderror
                </div>

                <div class="fb-field">
                    <label for="fb-ss" class="fb-label">Lampiran Screenshot Bukti (Opsional — JPG/PNG/WebP, maks. 4 MB)</label>
                    <input id="fb-ss" type="file" wire:model="screenshot" accept="image/png,image/jpeg,image/webp" class="fb-input">
                    <div wire:loading wire:target="screenshot" class="fb-help" style="color:#059669;font-weight:700;">Mengunggah gambar...</div>
                    @error('screenshot') <span class="fb-error">{{ $message }}</span> @enderror
                </div>

                <div style="display:flex;justify-content:flex-end;">
                    <button type="submit" wire:loading.attr="disabled" wire:target="submitReport,screenshot" class="fb-btn">
                        <span wire:loading.remove wire:target="submitReport">📩 Kirim Laporan Sekarang</span>
                        <span wire:loading wire:target="submitReport">Mengirim Laporan...</span>
                    </button>
                </div>
            </form>
        </div>

        <div class="fb-card">
            <div class="fb-head">
                <h2 class="fb-title">Riwayat Laporan &amp; Tanggapan Admin ({{ $myReports->count() }})</h2>
                <p class="fb-desc">Pantau status penanganan laporan Anda serta balasan resmi dari Administrator Website.</p>
            </div>

            <div style="display:flex;flex-direction:column;gap:0.85rem;">
                @forelse($myReports as $report)
                    <div class="fb-item">
                        <div class="fb-item-head">
                            <div style="display:flex;flex-wrap:wrap;align-items:center;gap:0.45rem;">
                                <code style="font-size:0.75rem;font-weight:800;color:#0e7490;">{{ $report->ticket_code }}</code>
                                <span class="fb-badge fb-cat-{{ $report->category }}">{{ $report->category_label }}</span>
                                <span class="fb-badge fb-st-{{ $report->status }}">{{ $report->status_label }}</span>
                            </div>
                            <span class="fb-help">{{ $report->created_at?->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</span>
                        </div>

                        <div style="font-size:0.94rem;font-weight:800;color:inherit;">{{ $report->title }}</div>
                        <div style="font-size:0.83rem;color:#475569;line-height:1.55;white-space:pre-line;">{{ $report->description }}</div>

                        @if($report->screenshot_url)
                            <div>
                                <a href="{{ $report->screenshot_url }}" target="_blank" rel="noopener noreferrer" style="display:inline-flex;align-items:center;gap:0.4rem;font-size:0.78rem;font-weight:700;color:#0e7490;text-decoration:underline;">
                                    🖼️ Lihat Screenshot Lampiran
                                </a>
                            </div>
                        @endif

                        @if($report->admin_reply)
                            <div class="fb-reply-box">
                                <div style="font-weight:800;margin-bottom:0.2rem;">
                                    💬 Tanggapan Admin ({{ $report->replier?->name ?? 'Administrator' }} &bull; {{ $report->replied_at?->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB):
                                </div>
                                <div style="white-space:pre-line;">{{ $report->admin_reply }}</div>
                            </div>
                        @endif
                    </div>
                @empty
                    <div style="text-align:center;padding:1.5rem;font-size:0.84rem;color:#64748b;">
                        Anda belum pernah mengirim laporan pengaduan atau saran fitur.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-filament-panels::page>
