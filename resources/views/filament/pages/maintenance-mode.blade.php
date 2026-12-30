<x-filament-panels::page>
    @php
        $scopeOptions = \App\Models\MaintenanceSetting::scopeOptions();
    @endphp

    <style>
        .mm-shell { max-width: 66rem; margin: 0 auto; display: flex; flex-direction: column; gap: 1.2rem; }
        .mm-grid { display: grid; grid-template-columns: minmax(0, 1.35fr) minmax(0, 1fr); gap: 1.2rem; align-items: start; }
        @media (max-width: 960px) { .mm-grid { grid-template-columns: 1fr; } }
        .mm-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 1rem; padding: 1.4rem; box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04); }
        .dark .mm-card { background: #18181b; border-color: #27272a; }
        .mm-head { border-bottom: 1px solid #f1f5f9; padding-bottom: 0.85rem; margin-bottom: 1.1rem; }
        .dark .mm-head { border-bottom-color: #27272a; }
        .mm-title { font-size: 1.06rem; font-weight: 800; color: #0f172a; margin: 0; }
        .dark .mm-title { color: #f8fafc; }
        .mm-desc { font-size: 0.8rem; color: #64748b; margin: 0.25rem 0 0; line-height: 1.5; }
        .mm-status-box {
            display: flex; align-items: center; justify-content: space-between; gap: 1rem;
            padding: 1rem 1.15rem; border-radius: 0.9rem; margin-bottom: 1.15rem;
            border: 1.5px solid #cbd5e1; background: #f8fafc;
        }
        .mm-status-box.is-active { border-color: #ef4444; background: #fef2f2; color: #991b1b; }
        .dark .mm-status-box { background: #09090b; border-color: #3f3f46; }
        .dark .mm-status-box.is-active { background: rgba(239, 68, 68, 0.14); border-color: #ef4444; color: #fecaca; }
        .mm-field { display: flex; flex-direction: column; gap: 0.35rem; margin-bottom: 1rem; }
        .mm-label { font-size: 0.83rem; font-weight: 700; color: #1e293b; }
        .dark .mm-label { color: #e4e4e7; }
        .mm-input, .mm-select, .mm-textarea {
            width: 100%; border-radius: 0.65rem; border: 1.5px solid #cbd5e1;
            background: #ffffff; color: #0f172a; padding: 0.62rem 0.85rem; font-size: 0.86rem; box-sizing: border-box;
        }
        .dark .mm-input, .dark .mm-select, .dark .mm-textarea { border-color: #3f3f46; background: #09090b; color: #f4f4f5; }
        .mm-btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 0.45rem;
            padding: 0.65rem 1.25rem; border-radius: 0.72rem; font-size: 0.86rem; font-weight: 700;
            border: none; cursor: pointer; color: #ffffff;
        }
        .mm-btn-save { background: #0e7490; }
        .mm-btn-danger { background: #dc2626; }
        .mm-preview {
            border-radius: 1rem; border: 1px solid #e2e8f0; background: #f8fafc;
            padding: 1.35rem 1.15rem; text-align: center;
        }
        .dark .mm-preview { background: #09090b; border-color: #27272a; }
    </style>

    <div class="mm-shell">
        <div class="mm-grid">
            <div class="mm-card">
                <div class="mm-head">
                    <h2 class="mm-title">Kontrol Mode Maintenance Website Utama</h2>
                    <p class="mm-desc">
                        Saat aktif, akses murid (CBT &amp; PINTAR), guru (`/guru`), dan pengunjung akan terkunci serta menampilkan layar pemeliharaan resmi (HTTP 503). <strong>Portal Admin (`/admin`) tidak pernah ikut terkunci.</strong>
                    </p>
                </div>

                <form wire:submit="saveMaintenance">
                    <div class="mm-status-box {{ $isEnabled ? 'is-active' : '' }}">
                        <div>
                            <div style="font-size:0.9rem;font-weight:800;">
                                {{ $isEnabled ? '🔧 Mode Maintenance AKAN AKTIF' : '🟢 Website Berjalan Normal (Publik & Portal Terbuka)' }}
                            </div>
                            <div style="font-size:0.76rem;opacity:0.85;margin-top:0.15rem;">
                                @if($activatedAtLabel)
                                    Diaktifkan sejak: <strong>{{ $activatedAtLabel }}</strong>
                                @else
                                    Geser centang di samping lalu klik Simpan untuk mengunci atau membuka layanan.
                                @endif
                            </div>
                        </div>
                        <label style="display:inline-flex;align-items:center;gap:0.45rem;font-weight:800;font-size:0.84rem;cursor:pointer;flex-shrink:0;">
                            <input type="checkbox" wire:model.live="isEnabled" style="width:1.2rem;height:1.2rem;accent-color:#dc2626;">
                            <span>{{ $isEnabled ? 'AKTIF' : 'Nonaktif' }}</span>
                        </label>
                    </div>

                    <div class="mm-field">
                        <label for="mm-scope" class="mm-label">Cakupan Penguncian Akses</label>
                        <select id="mm-scope" wire:model="scope" class="mm-select">
                            @foreach($scopeOptions as $k => $lbl)
                                <option value="{{ $k }}">{{ $lbl }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mm-field">
                        <label for="mm-title" class="mm-label">Judul Layar Maintenance <span style="color:#dc2626;">*</span></label>
                        <input id="mm-title" type="text" wire:model.live="maintenanceTitle" class="mm-input">
                        @error('maintenanceTitle') <span style="font-size:0.75rem;color:#dc2626;font-weight:600;">{{ $message }}</span> @enderror
                    </div>

                    <div class="mm-field">
                        <label for="mm-msg" class="mm-label">Pesan Informasi untuk Murid &amp; Guru <span style="color:#dc2626;">*</span></label>
                        <textarea id="mm-msg" wire:model.live="maintenanceMessage" rows="4" class="mm-textarea"></textarea>
                        @error('maintenanceMessage') <span style="font-size:0.75rem;color:#dc2626;font-weight:600;">{{ $message }}</span> @enderror
                    </div>

                    <div class="mm-field">
                        <label for="mm-eta" class="mm-label">Perkiraan Waktu Selesai — WIB (Opsional)</label>
                        <input id="mm-eta" type="datetime-local" wire:model.live="estimatedEndInput" class="mm-input">
                        <span style="font-size:0.74rem;color:#64748b;">Jika diisi, informasi perkiraan waktu selesai tampil di halaman maintenance. Maintenance tetap dimatikan manual oleh Admin setelah benar-benar siap.</span>
                    </div>

                    <div style="margin-bottom:1rem;font-size:0.81rem;font-weight:600;">
                        <label style="display:inline-flex;align-items:center;gap:0.45rem;cursor:pointer;">
                            <input type="checkbox" wire:model="notifyTelegram" style="accent-color:#0e7490;">
                            Kirim notifikasi perubahan status ke Bot Telegram (jika Bot Telegram aktif)
                        </label>
                    </div>

                    <button type="submit" wire:loading.attr="disabled" class="mm-btn {{ $isEnabled ? 'mm-btn-danger' : 'mm-btn-save' }}">
                        <span wire:loading.remove wire:target="saveMaintenance">
                            {{ $isEnabled ? '🔒 Simpan & Kunci Website (Maintenance ON)' : '🔓 Simpan & Buka Akses Normal' }}
                        </span>
                        <span wire:loading wire:target="saveMaintenance">Menyimpan Perubahan...</span>
                    </button>
                </form>
            </div>

            <div class="mm-card">
                <div class="mm-head">
                    <h2 class="mm-title">Pratinjau Layar Murid &amp; Guru</h2>
                    <p class="mm-desc">Tampilan informasi yang dilihat pengunjung saat Mode Maintenance aktif.</p>
                </div>

                <div class="mm-preview">
                    <img src="/assets/img/logo-xpendala.png" alt="Logo" style="width:44px;height:44px;object-fit:contain;margin:0 auto 0.65rem;">
                    <div>
                        <span style="display:inline-block;padding:0.25rem 0.7rem;border-radius:9999px;background:#fef3c7;color:#92400e;font-size:0.7rem;font-weight:800;margin-bottom:0.65rem;">
                            🔧 MODE PEMELIHARAAN AKTIF (503)
                        </span>
                    </div>
                    <div style="font-size:1.02rem;font-weight:800;margin-bottom:0.5rem;">{{ $maintenanceTitle ?: \App\Models\MaintenanceSetting::DEFAULT_TITLE }}</div>
                    <div style="font-size:0.8rem;color:#475569;line-height:1.55;white-space:pre-line;margin-bottom:0.85rem;">{{ $maintenanceMessage ?: \App\Models\MaintenanceSetting::DEFAULT_MESSAGE }}</div>
                    @if($estimatedEndInput)
                        <div style="display:inline-block;padding:0.45rem 0.85rem;border-radius:0.65rem;background:#ecfeff;border:1px solid #a5f3fc;color:#0e7490;font-size:0.75rem;font-weight:700;">
                            Estimasi selesai: {{ \Illuminate\Support\Carbon::parse($estimatedEndInput)->format('d/m/Y H:i') }} WIB
                        </div>
                    @endif
                </div>

                <div style="margin-top:1rem;padding:0.85rem;border-radius:0.75rem;background:#f0fdf4;border:1px solid #bbf7d0;color:#166534;font-size:0.78rem;line-height:1.55;">
                    <strong>Jaminan Anti-Lockout Administrator:</strong>
                    <ul style="margin:0.35rem 0 0 1.1rem;padding:0;">
                        <li>Halaman <code>/admin/login</code> dan seluruh menu <code>/admin/*</code> selalu dapat diakses meski Maintenance menyala.</li>
                        <li>Akun <code>Admin Utama</code> yang sedang login tetap dapat membuka halaman depan untuk melakukan pengecekan.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</x-filament-panels::page>
