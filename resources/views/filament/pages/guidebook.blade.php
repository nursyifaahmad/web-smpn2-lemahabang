<x-filament-panels::page>
    <div class="gb-wrapper"
         x-data="{
            query: '',
            matchedCount: null,
            filterChapters() {
                const root = this.$refs.guideBody;
                if (!root) return;
                const q = this.query.trim().toLowerCase();
                const toc = root.querySelector('section.toc-section');
                const sections = root.querySelectorAll('section.chapter, section.cheatsheet-page, section.checklist-page');

                if (q === '') {
                    if (toc) toc.style.display = '';
                    sections.forEach((sec) => { sec.style.display = ''; });
                    this.matchedCount = null;
                    return;
                }

                if (toc) toc.style.display = 'none';
                let hits = 0;
                sections.forEach((sec) => {
                    const text = (sec.innerText || sec.textContent || '').toLowerCase();
                    const match = text.includes(q);
                    sec.style.display = match ? '' : 'none';
                    if (match) hits++;
                });
                this.matchedCount = hits;
            },
            clearSearch() {
                this.query = '';
                this.filterChapters();
            }
         }">

        @if($allowSwitch)
            <div class="gb-switcher">
                <div class="gb-switcher-tabs">
                    <a href="{{ $adminTabUrl }}" class="gb-tab {{ $isAdminGuide ? 'gb-tab-active-admin' : '' }}">
                        <span>🛡️</span>
                        <span>Panduan Portal Admin</span>
                    </a>
                    <a href="{{ $guruTabUrl }}" class="gb-tab {{ ! $isAdminGuide ? 'gb-tab-active-guru' : '' }}">
                        <span>📘</span>
                        <span>Panduan Portal Guru</span>
                    </a>
                </div>
                <div class="gb-switcher-note">
                    Sebagai <strong>Admin Utama Website</strong>, Anda dapat membaca &amp; mencetak kedua buku panduan di sini.
                </div>
            </div>
        @endif

        <div class="gb-banner {{ $isAdminGuide ? 'gb-banner-admin' : 'gb-banner-guru' }}">
            <div class="gb-banner-top">
                <div class="gb-banner-text">
                    <div class="gb-banner-badges">
                        <span class="gb-badge-role">{{ $isAdminGuide ? 'Portal Admin Website Utama' : 'Portal Guru Website Utama' }}</span>
                        <span class="gb-badge-ver">v{{ $appVersion }}</span>
                    </div>
                    <h2 class="gb-banner-title">
                        {{ $isAdminGuide ? 'Guide Book Website Utama — Administrator & Operator' : 'Guide Book Website Utama — Pengguna Portal Guru' }}
                    </h2>
                    <p class="gb-banner-sub">
                        {{ $isAdminGuide
                            ? 'Panduan pengelolaan Profil Sekolah, Kepala Sekolah, Berita, SPMB, Materi PDF, CBT, Kebijakan Maks. 3 Admin & Proteksi SSO, serta Backup & Restore.'
                            : 'Panduan login 1 akun SSO Guru, publikasi Materi & Modul Ajar (PDF), penyusunan Bank Soal, Jadwal/Token CBT, serta Live Monitoring ujian siswa.' }}
                    </p>
                </div>

                <div class="gb-banner-actions">
                    <a href="#daftar-isi" class="gb-btn gb-btn-ghost">📑 Daftar Isi</a>
                    <a href="{{ $printUrl }}" target="_blank" rel="noopener" class="gb-btn gb-btn-white">🖨️ Versi Cetak / Simpan PDF</a>
                </div>
            </div>

            <div class="gb-search-bar">
                <div class="gb-search-input-wrap">
                    <input type="text"
                           x-model="query"
                           @input="filterChapters()"
                           placeholder="{{ $isAdminGuide ? 'Cari topik panduan... (misal: SSO, 3 admin, backup, CBT, hero, kepala sekolah)' : 'Cari topik panduan... (misal: SSO, PDF, bank soal, token, terkunci, buka kunci)' }}"
                           class="gb-search-input">
                    <button type="button" x-show="query.trim() !== ''" x-cloak @click="clearSearch()" class="gb-search-reset">
                        Reset
                    </button>
                </div>
                <div x-show="matchedCount !== null" x-cloak class="gb-search-count">
                    <span x-text="matchedCount > 0 ? (`Ditemukan di ${matchedCount} bagian`) : 'Topik tidak ditemukan'"></span>
                </div>
            </div>
        </div>

        <div x-show="matchedCount === 0" x-cloak class="gb-empty">
            <div style="font-size: 1.5rem; margin-bottom: 0.25rem;">🔎</div>
            <div style="font-weight: 700; color: #0f172a; margin-bottom: 0.25rem;">
                Topik "<span x-text="query"></span>" tidak ditemukan pada panduan ini.
            </div>
            <p style="font-size: 0.8rem; color: #64748b; margin-bottom: 0.75rem;">
                Coba kata kunci lebih singkat seperti <em>SSO</em>, <em>CBT</em>, <em>PDF</em>, <em>token</em>, <em>backup</em>, atau <em>admin</em>.
            </p>
            <button type="button" @click="clearSearch()" class="gb-btn-reset-all">Tampilkan Semua Bab</button>
        </div>

        <div class="gb-paper guidebook-prose {{ $isAdminGuide ? 'guidebook-admin' : 'guidebook-guru' }}" x-ref="guideBody">
            {!! $guideContentHtml !!}
        </div>
    </div>

    <style>
        .gb-wrapper { display: flex; flex-direction: column; gap: 1rem; max-width: 64rem; margin: 0 auto; }
        .gb-switcher {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 1rem;
            padding: 0.75rem 1rem;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
        }
        .gb-switcher-tabs { display: inline-flex; flex-wrap: wrap; gap: 0.35rem; background: #f1f5f9; padding: 0.25rem; border-radius: 0.75rem; border: 1px solid #e2e8f0; }
        .gb-tab {
            display: inline-flex; align-items: center; gap: 0.4rem;
            padding: 0.45rem 0.9rem; border-radius: 0.55rem;
            font-size: 0.78rem; font-weight: 700; text-decoration: none; color: #475569;
            transition: all 0.15s ease;
        }
        .gb-tab:hover { color: #0f172a; }
        .gb-tab-active-admin { background: #ffffff; color: #0e7490; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.08); }
        .gb-tab-active-guru { background: #ffffff; color: #059669; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.08); }
        .gb-switcher-note { font-size: 0.75rem; color: #64748b; }

        .gb-banner { border-radius: 1rem; padding: 1.4rem 1.6rem; color: #ffffff; box-shadow: 0 10px 25px -12px rgba(15, 23, 42, 0.35); }
        .gb-banner-admin { background: linear-gradient(135deg, #0f172a 0%, #164e63 55%, #0e7490 100%); }
        .gb-banner-guru { background: linear-gradient(135deg, #0f172a 0%, #064e3b 55%, #059669 100%); }
        .gb-banner-top { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem; }
        .gb-banner-text { flex: 1; min-width: 240px; }
        .gb-banner-badges { display: flex; flex-wrap: wrap; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem; }
        .gb-badge-role {
            padding: 0.2rem 0.65rem; border-radius: 999px;
            background: rgba(255, 255, 255, 0.14); border: 1px solid rgba(255, 255, 255, 0.24);
            font-size: 0.7rem; font-weight: 800; letter-spacing: 0.05em; text-transform: uppercase; color: #e2e8f0;
        }
        .gb-badge-ver {
            padding: 0.2rem 0.65rem; border-radius: 999px;
            background: #38bdf8; color: #082f49;
            font-size: 0.7rem; font-weight: 800; font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
        }
        .gb-banner-guru .gb-badge-ver { background: #34d399; color: #022c22; }
        .gb-banner-title { margin: 0 0 0.35rem; font-size: 1.25rem; font-weight: 800; color: #ffffff; line-height: 1.3; }
        .gb-banner-sub { margin: 0; font-size: 0.8rem; color: rgba(255, 255, 255, 0.85); max-width: 44rem; line-height: 1.55; }
        .gb-banner-actions { display: flex; flex-wrap: wrap; gap: 0.5rem; flex-shrink: 0; }
        .gb-btn {
            display: inline-flex; align-items: center; gap: 0.35rem;
            padding: 0.55rem 0.95rem; border-radius: 0.7rem;
            font-size: 0.78rem; font-weight: 800; text-decoration: none; transition: opacity 0.15s ease;
        }
        .gb-btn:hover { opacity: 0.92; }
        .gb-btn-ghost { background: rgba(255, 255, 255, 0.12); border: 1px solid rgba(255, 255, 255, 0.25); color: #ffffff; }
        .gb-btn-white { background: #ffffff; color: #0f172a; box-shadow: 0 2px 6px rgba(15, 23, 42, 0.18); }

        .gb-search-bar {
            margin-top: 1rem; padding-top: 1rem; border-top: 1px solid rgba(255, 255, 255, 0.16);
            display: flex; flex-wrap: wrap; align-items: center; gap: 0.75rem;
        }
        .gb-search-input-wrap { position: relative; flex: 1; min-width: 220px; }
        .gb-search-input {
            width: 100%; border-radius: 0.75rem; background: #ffffff; color: #0f172a;
            border: 1px solid rgba(255, 255, 255, 0.35); padding: 0.6rem 4.2rem 0.6rem 0.95rem;
            font-size: 0.82rem; font-weight: 500; outline: none;
        }
        .gb-search-reset {
            position: absolute; right: 0.45rem; top: 50%; transform: translateY(-50%);
            padding: 0.25rem 0.65rem; border-radius: 0.5rem; border: none;
            background: #e2e8f0; color: #334155; font-size: 0.72rem; font-weight: 700; cursor: pointer;
        }
        .gb-search-count { font-size: 0.78rem; font-weight: 700; color: #a5f3fc; }
        .gb-banner-guru .gb-search-count { color: #a7f3d0; }

        .gb-empty {
            background: #ffffff; border: 1px solid #fde68a; border-radius: 1rem;
            padding: 1.5rem; text-align: center;
        }
        .gb-btn-reset-all {
            padding: 0.45rem 1rem; border-radius: 0.65rem; border: none;
            background: #0e7490; color: #ffffff; font-size: 0.78rem; font-weight: 700; cursor: pointer;
        }

        .gb-paper {
            background: #ffffff;
            color: #1e293b;
            border: 1px solid #e2e8f0;
            border-radius: 1rem;
            padding: 1.75rem 2rem;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
            font-size: 14px;
            line-height: 1.7;
        }
        @media (max-width: 640px) {
            .gb-paper { padding: 1.25rem 1.15rem; }
        }

        .guidebook-prose section { scroll-margin-top: 84px; }
        .guidebook-prose .toc-title { margin: 0 0 6px; font-size: 1.35rem; font-weight: 800; color: #0f172a; }
        .guidebook-prose .toc-desc { margin: 0 0 16px; font-size: 12.5px; color: #475569; }
        .guidebook-prose .toc-grid { display: grid; grid-template-columns: 1fr; gap: 6px; margin-bottom: 20px; }
        .guidebook-prose .toc-link {
            display: flex; align-items: center; gap: 12px; padding: 9px 14px; border-radius: 10px;
            text-decoration: none; color: #0f172a; background: #f8fafc; border: 1px solid #e2e8f0;
            font-size: 13px; font-weight: 600; transition: background 0.15s, border-color 0.15s;
        }
        .guidebook-admin .toc-link:hover { background: #ecfeff; border-color: #a5f3fc; color: #155e75; }
        .guidebook-guru .toc-link:hover { background: #ecfdf5; border-color: #a7f3d0; color: #065f46; }
        .guidebook-prose .toc-num {
            display: inline-block; min-width: 82px; font-size: 10.5px; font-weight: 800; text-transform: uppercase;
            border-radius: 6px; padding: 2px 8px; text-align: center; flex-shrink: 0;
        }
        .guidebook-admin .toc-num { color: #155e75; background: #ecfeff; border: 1px solid #a5f3fc; }
        .guidebook-guru .toc-num { color: #065f46; background: #ecfdf5; border: 1px solid #a7f3d0; }
        .guidebook-prose .toc-text { flex: 1; }

        .guidebook-prose .flow-card { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px; padding: 16px 18px; margin: 16px 0 22px; }
        .guidebook-prose .flow-title { font-size: 12px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; margin: 0 0 12px; }
        .guidebook-admin .flow-title { color: #155e75; }
        .guidebook-guru .flow-title { color: #065f46; }
        .guidebook-prose .flow-steps { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 10px; }
        .guidebook-prose .flow-step { background: #ffffff; border: 1px solid #cbd5e1; border-radius: 10px; padding: 10px 12px; font-size: 12px; line-height: 1.45; }
        .guidebook-admin .flow-step { border-top: 3px solid #0e7490; }
        .guidebook-guru .flow-step { border-top: 3px solid #059669; }
        .guidebook-prose .flow-step b { display: block; font-size: 11px; margin-bottom: 3px; }
        .guidebook-admin .flow-step b { color: #155e75; }
        .guidebook-guru .flow-step b { color: #065f46; }

        .guidebook-prose .chapter { padding-top: 22px; margin-top: 26px; border-top: 2px solid #e2e8f0; }
        .guidebook-prose .chapter-head { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; margin-bottom: 14px; }
        .guidebook-prose .chapter-pill { font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; padding: 4px 10px; border-radius: 8px; white-space: nowrap; }
        .guidebook-admin .chapter-pill { background: #0f172a; color: #67e8f9; }
        .guidebook-guru .chapter-pill { background: #059669; color: #ffffff; }
        .guidebook-prose h2 { margin: 0; font-size: 1.25rem; line-height: 1.3; color: #0f172a; font-weight: 800; }
        .guidebook-prose h3 { margin: 18px 0 8px; font-size: 0.98rem; font-weight: 800; }
        .guidebook-admin h3 { color: #155e75; }
        .guidebook-guru h3 { color: #065f46; }
        .guidebook-prose p { margin: 0 0 11px; }
        .guidebook-prose ul { list-style-type: disc; margin: 0 0 14px; padding-left: 22px; }
        .guidebook-prose ol { list-style-type: decimal; margin: 0 0 14px; padding-left: 22px; }
        .guidebook-prose li { margin-bottom: 6px; }

        .guidebook-prose .ui-btn { display: inline-block; padding: 1px 8px; border-radius: 6px; font-size: 12px; font-weight: 700; background: #f1f5f9; border: 1px solid #cbd5e1; color: #0f172a; white-space: nowrap; }
        .guidebook-prose .ui-btn-cyan { background: #ecfeff; border-color: #a5f3fc; color: #155e75; }
        .guidebook-prose .ui-btn-emerald { background: #ecfdf5; border-color: #6ee7b7; color: #065f46; }
        .guidebook-prose .ui-btn-sky { background: #f0f9ff; border-color: #7dd3fc; color: #075985; }
        .guidebook-prose .ui-btn-indigo { background: #eef2ff; border-color: #c7d2fe; color: #4338ca; }
        .guidebook-prose .ui-btn-amber { background: #fffbeb; border-color: #fcd34d; color: #92400e; }
        .guidebook-prose .ui-btn-rose { background: #fff1f2; border-color: #fda4af; color: #9f1239; }
        .guidebook-prose .ui-btn-dark { background: #0f172a; border-color: #0f172a; color: #ffffff; }
        .guidebook-prose code { font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-size: 12px; background: #f1f5f9; border: 1px solid #e2e8f0; border-radius: 5px; padding: 1px 5px; color: #0f172a; }

        .guidebook-prose .callout { border-radius: 12px; padding: 13px 16px; margin: 14px 0; font-size: 13px; }
        .guidebook-prose .callout-title { font-weight: 800; margin-bottom: 5px; display: flex; align-items: center; gap: 6px; }
        .guidebook-prose .callout-tip { background: #ecfdf5; border: 1px solid #a7f3d0; border-left: 4px solid #059669; color: #064e3b; }
        .guidebook-prose .callout-info { background: #eef2ff; border: 1px solid #c7d2fe; border-left: 4px solid #4338ca; color: #312e81; }
        .guidebook-prose .callout-warn { background: #fffbeb; border: 1px solid #fde68a; border-left: 4px solid #d97706; color: #78350f; }
        .guidebook-prose .callout-danger { background: #fff1f2; border: 1px solid #fecdd3; border-left: 4px solid #be123c; color: #881337; }

        .guidebook-prose table { width: 100%; border-collapse: collapse; margin: 12px 0 16px; font-size: 13px; display: block; overflow-x: auto; }
        @media (min-width: 640px) { .guidebook-prose table { display: table; } }
        .guidebook-prose th, .guidebook-prose td { border: 1px solid #cbd5e1; padding: 9px 12px; text-align: left; vertical-align: top; }
        .guidebook-prose th { background: #f1f5f9; color: #0f172a; font-weight: 800; font-size: 12px; }

        .guidebook-prose .cheatsheet-page, .guidebook-prose .checklist-page { margin-top: 28px; padding-top: 22px; border-top: 2px solid #e2e8f0; }
        .guidebook-prose .cs-banner { background: linear-gradient(135deg, #065f46, #059669); color: #ffffff; border-radius: 14px; padding: 16px 20px; margin-bottom: 14px; display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 10px; }
        .guidebook-prose .cl-banner { background: linear-gradient(135deg, #0f172a, #0e7490); color: #ffffff; border-radius: 14px; padding: 16px 20px; margin-bottom: 14px; display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 10px; }
        .guidebook-prose .cs-banner h2, .guidebook-prose .cl-banner h2 { color: #ffffff; font-size: 1.15rem; }
        .guidebook-prose .cs-grid { display: grid; grid-template-columns: repeat(1, minmax(0, 1fr)); gap: 12px; }
        @media (min-width: 768px) { .guidebook-prose .cs-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        .guidebook-prose .cs-card { border: 1px solid #cbd5e1; border-radius: 12px; padding: 13px 15px; background: #ffffff; font-size: 12.5px; line-height: 1.55; }
        .guidebook-prose .cs-card h4 { margin: 0 0 8px; font-size: 13px; font-weight: 800; color: #065f46; border-bottom: 1px solid #e2e8f0; padding-bottom: 5px; }
        .guidebook-prose .cl-list { list-style: none; padding: 0; margin: 0; display: grid; gap: 8px; }
        .guidebook-prose .cl-item { display: flex; align-items: flex-start; gap: 10px; padding: 10px 13px; border: 1px solid #cbd5e1; border-radius: 10px; background: #ffffff; font-size: 12.5px; line-height: 1.5; }
        .guidebook-prose .cl-box { font-size: 16px; line-height: 1.1; color: #155e75; font-weight: 800; flex-shrink: 0; }
        .guidebook-prose .book-footer { margin-top: 28px; padding: 14px 16px; background: #f8fafc; border-top: 2px solid #e2e8f0; border-radius: 12px; display: flex; flex-wrap: wrap; justify-content: space-between; gap: 8px; font-size: 12px; color: #475569; }
    </style>
</x-filament-panels::page>
