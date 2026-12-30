<x-filament-panels::page>
    @php
        $summary = $this->getSummaryCounts();
        $reports = $this->getFilteredReports();
        $selectedReport = $this->getSelectedReport();
        $statusOptions = \App\Models\FeedbackReport::statusOptions();
        $categoryOptions = \App\Models\FeedbackReport::categoryOptions();
        $isTgReady = $tgEnabled && $maskedToken !== '' && trim($tgChatId) !== '';
    @endphp

    <style>
        .mf-shell { max-width: 74rem; margin: 0 auto; display: flex; flex-direction: column; gap: 1.2rem; }
        .mf-tabs { display: flex; flex-wrap: wrap; gap: 0.5rem; }
        .mf-tab {
            padding: 0.6rem 1.15rem; border-radius: 0.75rem; border: 1.5px solid #cbd5e1;
            background: #ffffff; color: #334155; font-size: 0.84rem; font-weight: 800; cursor: pointer;
        }
        .dark .mf-tab { background: #18181b; border-color: #3f3f46; color: #d4d4d8; }
        .mf-tab.is-active { background: #0e7490; border-color: #0e7490; color: #ffffff; }
        .mf-stats { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 0.85rem; }
        @media (max-width: 820px) { .mf-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        .mf-stat { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 0.95rem; padding: 1rem 1.1rem; }
        .dark .mf-stat { background: #18181b; border-color: #27272a; }
        .mf-stat-lbl { font-size: 0.72rem; font-weight: 700; text-transform: uppercase; color: #64748b; }
        .mf-stat-val { font-size: 1.4rem; font-weight: 800; color: #0f172a; margin-top: 0.2rem; }
        .dark .mf-stat-val { color: #f8fafc; }
        .mf-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 1rem; padding: 1.35rem; }
        .dark .mf-card { background: #18181b; border-color: #27272a; }
        .mf-head { border-bottom: 1px solid #f1f5f9; padding-bottom: 0.85rem; margin-bottom: 1.1rem; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 0.75rem; }
        .dark .mf-head { border-bottom-color: #27272a; }
        .mf-title { font-size: 1.05rem; font-weight: 800; color: #0f172a; margin: 0; }
        .dark .mf-title { color: #f8fafc; }
        .mf-desc { font-size: 0.8rem; color: #64748b; margin: 0.2rem 0 0; }
        .mf-table-wrap { overflow-x: auto; }
        .mf-table { width: 100%; border-collapse: collapse; font-size: 0.81rem; }
        .mf-table th, .mf-table td { text-align: left; padding: 0.7rem 0.75rem; border-bottom: 1px solid #f1f5f9; vertical-align: top; }
        .dark .mf-table th, .dark .mf-table td { border-bottom-color: #27272a; }
        .mf-table th { font-size: 0.72rem; text-transform: uppercase; color: #64748b; font-weight: 800; }
        .mf-badge { display: inline-flex; align-items: center; padding: 0.2rem 0.6rem; border-radius: 9999px; font-size: 0.7rem; font-weight: 800; }
        .mf-st-new { background: #fee2e2; color: #991b1b; }
        .mf-st-in_progress { background: #fef3c7; color: #92400e; }
        .mf-st-resolved { background: #dcfce7; color: #166534; }
        .mf-st-rejected { background: #e2e8f0; color: #475569; }
        .mf-btn { display: inline-flex; align-items: center; gap: 0.4rem; padding: 0.5rem 0.95rem; border-radius: 0.65rem; font-size: 0.8rem; font-weight: 700; border: 1.5px solid transparent; cursor: pointer; }
        .mf-btn-primary { background: #0e7490; color: #ffffff; }
        .mf-btn-secondary { background: #ffffff; border-color: #cbd5e1; color: #334155; }
        .dark .mf-btn-secondary { background: #27272a; border-color: #3f3f46; color: #e4e4e7; }
        .mf-btn-danger { background: #fef2f2; border-color: #fecaca; color: #b91c1c; padding: 0.35rem 0.7rem; font-size: 0.74rem; }
        .mf-input, .mf-select, .mf-textarea { width: 100%; border-radius: 0.65rem; border: 1.5px solid #cbd5e1; background: #ffffff; color: #0f172a; padding: 0.58rem 0.8rem; font-size: 0.85rem; box-sizing: border-box; }
        .dark .mf-input, .dark .mf-select, .dark .mf-textarea { border-color: #3f3f46; background: #09090b; color: #f4f4f5; }
        .mf-field { display: flex; flex-direction: column; gap: 0.35rem; margin-bottom: 0.95rem; }
        .mf-label { font-size: 0.82rem; font-weight: 700; color: #1e293b; }
        .dark .mf-label { color: #e4e4e7; }
        .mf-grid-2 { display: grid; grid-template-columns: minmax(0, 1.45fr) minmax(0, 1fr); gap: 1.2rem; align-items: start; }
        @media (max-width: 980px) { .mf-grid-2 { grid-template-columns: 1fr; } }
        .mf-backdrop { position: fixed; inset: 0; z-index: 60; background: rgba(15, 23, 42, 0.58); display: flex; align-items: center; justify-content: center; padding: 1rem; overflow-y: auto; }
        .mf-modal { width: 100%; max-width: 44rem; max-height: 90vh; overflow-y: auto; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 1.1rem; padding: 1.35rem; }
        .dark .mf-modal { background: #18181b; border-color: #27272a; }
    </style>

    <div class="mf-shell">
        <div class="mf-tabs">
            <button type="button" wire:click="switchTab('reports')" class="mf-tab {{ $activeTab === 'reports' ? 'is-active' : '' }}">
                📥 Laporan &amp; Saran Guru ({{ $summary['new'] }} Baru)
            </button>
            <button type="button" wire:click="switchTab('telegram')" class="mf-tab {{ $activeTab === 'telegram' ? 'is-active' : '' }}">
                ✈️ Pengaturan Bot Telegram ({{ $isTgReady ? 'Aktif' : 'Nonaktif' }})
            </button>
        </div>

        @if($activeTab === 'reports')
            <div class="mf-stats">
                <div class="mf-stat"><div class="mf-stat-lbl">Total Laporan</div><div class="mf-stat-val">{{ $summary['total'] }}</div></div>
                <div class="mf-stat"><div class="mf-stat-lbl">Belum Ditangani (Baru)</div><div class="mf-stat-val" style="color:#dc2626;">{{ $summary['new'] }}</div></div>
                <div class="mf-stat"><div class="mf-stat-lbl">Sedang Diproses</div><div class="mf-stat-val" style="color:#d97706;">{{ $summary['in_progress'] }}</div></div>
                <div class="mf-stat"><div class="mf-stat-lbl">Selesai</div><div class="mf-stat-val" style="color:#059669;">{{ $summary['resolved'] }}</div></div>
            </div>

            <div class="mf-card">
                <div class="mf-head">
                    <div>
                        <h2 class="mf-title">Daftar Pengaduan &amp; Saran Guru</h2>
                        <p class="mf-desc">Tinjau kendala, ubah status penanganan, dan kirim balasan langsung ke akun guru pelapor.</p>
                    </div>
                    <div style="display:flex;flex-wrap:wrap;gap:0.5rem;">
                        <select wire:model.live="statusFilter" class="mf-select" style="width:auto;">
                            <option value="all">Semua Status</option>
                            @foreach($statusOptions as $k => $v)
                                <option value="{{ $k }}">{{ $v }}</option>
                            @endforeach
                        </select>
                        <select wire:model.live="categoryFilter" class="mf-select" style="width:auto;">
                            <option value="all">Semua Kategori</option>
                            @foreach($categoryOptions as $k => $v)
                                <option value="{{ $k }}">{{ $v }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                @if($reports->isEmpty())
                    <div style="text-align:center;padding:2rem;color:#64748b;font-size:0.85rem;">Belum ada laporan pengaduan untuk filter ini.</div>
                @else
                    <div class="mf-table-wrap">
                        <table class="mf-table">
                            <thead>
                                <tr>
                                    <th>Tiket &amp; Waktu</th>
                                    <th>Pelapor</th>
                                    <th>Laporan</th>
                                    <th>Status &amp; Telegram</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($reports as $item)
                                    <tr>
                                        <td style="white-space:nowrap;">
                                            <code style="font-weight:800;color:#0e7490;">{{ $item->ticket_code }}</code>
                                            <div style="font-size:0.72rem;color:#64748b;">{{ $item->created_at?->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}</div>
                                        </td>
                                        <td>
                                            <div style="font-weight:700;">{{ $item->user?->name ?? '-' }}</div>
                                            <div style="font-size:0.72rem;color:#64748b;">{{ $item->user?->email ?? '' }}</div>
                                        </td>
                                        <td>
                                            <div style="font-weight:800;">{{ $item->title }}</div>
                                            <div style="font-size:0.74rem;color:#64748b;">{{ $item->category_label }} &bull; Prioritas {{ $item->priority_label }}{{ $item->module_area ? ' • ' . $item->module_area : '' }}</div>
                                            <div style="font-size:0.78rem;margin-top:0.25rem;">{{ \Illuminate\Support\Str::limit($item->description, 110) }}</div>
                                        </td>
                                        <td style="white-space:nowrap;">
                                            <span class="mf-badge mf-st-{{ $item->status }}">{{ $item->status_label }}</span>
                                            <div style="font-size:0.71rem;margin-top:0.35rem;color:{{ $item->telegram_sent_at ? '#059669' : '#64748b' }};">
                                                @if($item->telegram_sent_at)
                                                    ✓ Telegram Terkirim
                                                @elseif($item->telegram_error)
                                                    ⚠️ Telegram Gagal
                                                @else
                                                    • Belum ke Telegram
                                                @endif
                                            </div>
                                        </td>
                                        <td style="white-space:nowrap;">
                                            <div style="display:flex;flex-direction:column;gap:0.35rem;">
                                                <button type="button" wire:click="selectReport({{ $item->id }})" class="mf-btn mf-btn-primary" style="padding:0.38rem 0.72rem;font-size:0.75rem;">
                                                    💬 Tinjau &amp; Balas
                                                </button>
                                                @if(!$item->telegram_sent_at)
                                                    <button type="button" wire:click="resendTelegram({{ $item->id }})" class="mf-btn mf-btn-secondary" style="padding:0.34rem 0.7rem;font-size:0.73rem;">
                                                        ✈️ Kirim ke Telegram
                                                    </button>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        @else
            <div class="mf-grid-2">
                <div class="mf-card">
                    <div class="mf-head">
                        <div>
                            <h2 class="mf-title">Pengaturan Bot Telegram (Website Utama)</h2>
                            <p class="mf-desc">Bot Token disimpan terenkripsi di database. Anda dapat memakai 1 Bot &amp; Chat ID yang sama untuk Website Utama dan Web Administrasi Guru.</p>
                        </div>
                    </div>

                    <form wire:submit="saveTelegramSettings">
                        <div style="display:flex;align-items:center;justify-content:space-between;gap:1rem;padding:0.85rem 1rem;border-radius:0.8rem;border:1.5px solid {{ $tgEnabled ? '#0e7490' : '#cbd5e1' }};background:{{ $tgEnabled ? '#ecfeff' : '#f8fafc' }};margin-bottom:1rem;">
                            <div>
                                <div style="font-size:0.86rem;font-weight:800;">Aktifkan Notifikasi Bot Telegram</div>
                                <div style="font-size:0.75rem;color:#64748b;">Kirim pesan &amp; foto bukti secara real-time saat guru melapor.</div>
                            </div>
                            <label style="display:inline-flex;align-items:center;gap:0.45rem;font-weight:700;font-size:0.82rem;cursor:pointer;">
                                <input type="checkbox" wire:model.live="tgEnabled" style="width:1.1rem;height:1.1rem;accent-color:#0e7490;">
                                <span>{{ $tgEnabled ? 'Aktif' : 'Nonaktif' }}</span>
                            </label>
                        </div>

                        <div class="mf-field">
                            <div style="display:flex;align-items:center;justify-content:space-between;gap:0.5rem;">
                                <label for="tg-token" class="mf-label">Bot Token dari @BotFather</label>
                                @if($hasSavedDbToken)
                                    <button type="button" wire:click="clearSavedTelegramToken" wire:confirm="Hapus Bot Token tersimpan?" class="mf-btn mf-btn-danger">Hapus Token</button>
                                @endif
                            </div>
                            <input id="tg-token" type="password" wire:model="tgBotTokenInput" autocomplete="new-password" class="mf-input" placeholder="{{ $maskedToken !== '' ? 'Biarkan kosong untuk mempertahankan token tersimpan (' . $maskedToken . ')' : 'Contoh: 7123456789:AAH...' }}">
                            <span style="font-size:0.74rem;color:#64748b;">
                                @if($tokenSource === 'database')
                                    Tersimpan terenkripsi di database: <code>{{ $maskedToken }}</code>.
                                @elseif($tokenSource === 'env')
                                    Menggunakan fallback <code>.env</code>: <code>{{ $maskedToken }}</code>.
                                @else
                                    Belum ada Bot Token tersimpan.
                                @endif
                            </span>
                        </div>

                        <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:0.85rem;">
                            <div class="mf-field">
                                <label for="tg-chat-id" class="mf-label">Chat ID Tujuan (Pribadi / Grup)</label>
                                <input id="tg-chat-id" type="text" wire:model="tgChatId" class="mf-input" placeholder="Contoh: 123456789 atau -1001234567890">
                                <span style="font-size:0.73rem;color:#64748b;">Grup/channel biasanya diawali tanda minus (<code>-100...</code>).</span>
                            </div>
                            <div class="mf-field">
                                <label for="tg-thread-id" class="mf-label">Topic / Thread ID (Opsional)</label>
                                <input id="tg-thread-id" type="text" wire:model="tgThreadId" class="mf-input" placeholder="Kosongkan jika bukan grup bertopik">
                                @error('tgThreadId') <span style="font-size:0.75rem;color:#dc2626;font-weight:600;">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div style="display:flex;flex-wrap:wrap;gap:1rem;margin-bottom:1rem;font-size:0.82rem;font-weight:600;">
                            <label style="display:inline-flex;align-items:center;gap:0.4rem;cursor:pointer;">
                                <input type="checkbox" wire:model="tgNotifyBug" style="accent-color:#0e7490;"> Notifikasi Laporan Bug
                            </label>
                            <label style="display:inline-flex;align-items:center;gap:0.4rem;cursor:pointer;">
                                <input type="checkbox" wire:model="tgNotifySuggestion" style="accent-color:#0e7490;"> Notifikasi Saran Fitur
                            </label>
                            <label style="display:inline-flex;align-items:center;gap:0.4rem;cursor:pointer;">
                                <input type="checkbox" wire:model="tgNotifyMaintenance" style="accent-color:#0e7490;"> Notifikasi Status Maintenance
                            </label>
                        </div>

                        @if($lastTelegramTest)
                            <div style="margin-bottom:1rem;padding:0.8rem 0.95rem;border-radius:0.75rem;font-size:0.81rem;border:1px solid {{ $lastTelegramTest['ok'] ? '#86efac' : '#fecaca' }};background:{{ $lastTelegramTest['ok'] ? '#f0fdf4' : '#fef2f2' }};color:{{ $lastTelegramTest['ok'] ? '#166534' : '#991b1b' }};">
                                <strong>{{ $lastTelegramTest['ok'] ? '✓ Sukses:' : '✕ Gagal:' }}</strong> {{ $lastTelegramTest['message'] }}
                            </div>
                        @endif

                        <div style="display:flex;flex-wrap:wrap;gap:0.6rem;">
                            <button type="submit" wire:loading.attr="disabled" class="mf-btn mf-btn-primary">💾 Simpan Pengaturan Telegram</button>
                            <button type="button" wire:click="testTelegramConnection" wire:loading.attr="disabled" class="mf-btn mf-btn-secondary">✈️ Uji Kirim Pesan Telegram</button>
                        </div>
                    </form>
                </div>

                <div class="mf-card">
                    <div class="mf-head">
                        <div>
                            <h2 class="mf-title">Panduan Setup Bot Telegram</h2>
                            <p class="mf-desc">3 langkah singkat menghubungkan website dengan Telegram Anda.</p>
                        </div>
                    </div>
                    <ol style="margin:0;padding-left:1.15rem;display:flex;flex-direction:column;gap:0.65rem;font-size:0.81rem;line-height:1.55;color:#334155;">
                        <li>Buka Telegram, cari <strong>@BotFather</strong>, kirim perintah <code>/newbot</code>, lalu salin <strong>Bot Token</strong> yang diberikan.</li>
                        <li>Untuk Chat ID pribadi, buka bot Anda lalu klik <strong>Start</strong>, kemudian cek ID Anda melalui <strong>@userinfobot</strong>. Untuk Grup, tambahkan bot ke grup tersebut dan pakai Chat ID grup (<code>-100...</code>).</li>
                        <li>Tempel <strong>Bot Token</strong> &amp; <strong>Chat ID</strong> di form samping, aktifkan sakelar, klik <strong>Uji Kirim Pesan Telegram</strong>, lalu klik <strong>Simpan</strong>.</li>
                    </ol>
                </div>
            </div>
        @endif

        @if($selectedReport)
            <div class="mf-backdrop" role="dialog" aria-modal="true">
                <div class="mf-modal">
                    <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:0.75rem;border-bottom:1px solid #e2e8f0;padding-bottom:0.8rem;margin-bottom:1rem;">
                        <div>
                            <div style="font-size:0.76rem;font-weight:800;color:#0e7490;">{{ $selectedReport->ticket_code }} &bull; {{ $selectedReport->category_label }}</div>
                            <h3 class="mf-title" style="margin-top:0.15rem;">{{ $selectedReport->title }}</h3>
                            <div class="mf-desc">Dilaporkan oleh <strong>{{ $selectedReport->user?->name }}</strong> pada {{ $selectedReport->created_at?->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</div>
                        </div>
                        <button type="button" wire:click="closeReportModal" class="mf-btn mf-btn-secondary" style="padding:0.35rem 0.65rem;">✕</button>
                    </div>

                    <div style="padding:0.85rem;border-radius:0.75rem;background:#f8fafc;border:1px solid #e2e8f0;font-size:0.84rem;line-height:1.6;white-space:pre-line;margin-bottom:0.9rem;">{{ $selectedReport->description }}</div>

                    @if($selectedReport->screenshot_url)
                        <div style="margin-bottom:1rem;">
                            <div class="mf-label" style="margin-bottom:0.35rem;">Lampiran Screenshot:</div>
                            <a href="{{ $selectedReport->screenshot_url }}" target="_blank" rel="noopener noreferrer">
                                <img src="{{ $selectedReport->screenshot_url }}" alt="Screenshot Laporan" style="max-height:220px;border-radius:0.65rem;border:1px solid #cbd5e1;object-fit:contain;">
                            </a>
                        </div>
                    @endif

                    <form wire:submit="saveReportReply">
                        <div class="mf-field">
                            <label for="reply-status" class="mf-label">Status Penanganan</label>
                            <select id="reply-status" wire:model="replyStatus" class="mf-select">
                                @foreach($statusOptions as $k => $v)
                                    <option value="{{ $k }}">{{ $v }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mf-field">
                            <label for="reply-msg" class="mf-label">Tanggapan / Balasan untuk Guru</label>
                            <textarea id="reply-msg" wire:model="replyMessage" rows="4" class="mf-textarea" placeholder="Tuliskan konfirmasi perbaikan, penjelasan, atau tindak lanjut yang akan dibaca oleh Guru pelapor..."></textarea>
                        </div>

                        <div style="display:flex;justify-content:flex-end;gap:0.6rem;">
                            <button type="button" wire:click="closeReportModal" class="mf-btn mf-btn-secondary">Batal</button>
                            <button type="submit" class="mf-btn mf-btn-primary">💾 Simpan Status &amp; Balasan</button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    </div>
</x-filament-panels::page>
