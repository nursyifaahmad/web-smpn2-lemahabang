<x-filament-panels::page>
    @php
        $data = $this->getChangelogData();
    @endphp

    <style>
        .ul-shell { max-width: 68rem; margin: 0 auto; display: flex; flex-direction: column; gap: 1.25rem; }
        .ul-hero {
            background: linear-gradient(135deg, #0e7490 0%, #059669 100%);
            color: #ffffff;
            border-radius: 1.15rem;
            padding: 1.45rem 1.65rem;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            box-shadow: 0 10px 25px -10px rgba(14, 116, 144, 0.35);
        }
        .ul-hero-title { font-size: 1.25rem; font-weight: 800; margin: 0; }
        .ul-hero-sub { font-size: 0.84rem; opacity: 0.92; margin: 0.3rem 0 0; }
        .ul-hero-badges { display: flex; flex-wrap: wrap; gap: 0.55rem; }
        .ul-hero-pill {
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.28);
            padding: 0.42rem 0.85rem;
            border-radius: 9999px;
            font-size: 0.78rem;
            font-weight: 700;
            backdrop-filter: blur(4px);
        }
        .ul-toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 0.95rem;
            padding: 0.85rem 1rem;
        }
        .dark .ul-toolbar { background: #18181b; border-color: #27272a; }
        .ul-filters { display: flex; flex-wrap: wrap; gap: 0.45rem; }
        .ul-chip {
            padding: 0.42rem 0.85rem;
            border-radius: 9999px;
            border: 1.5px solid #cbd5e1;
            background: #f8fafc;
            color: #334155;
            font-size: 0.78rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.14s ease;
        }
        .dark .ul-chip { border-color: #3f3f46; background: #09090b; color: #d4d4d8; }
        .ul-chip.is-active { background: #059669; border-color: #059669; color: #ffffff; }
        .ul-search {
            min-width: 15rem;
            flex: 1;
            max-width: 22rem;
            padding: 0.5rem 0.85rem;
            border-radius: 0.65rem;
            border: 1.5px solid #cbd5e1;
            background: #ffffff;
            color: #0f172a;
            font-size: 0.84rem;
        }
        .dark .ul-search { border-color: #3f3f46; background: #09090b; color: #f4f4f5; }
        .ul-timeline { display: flex; flex-direction: column; gap: 1rem; }
        .ul-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 1rem;
            padding: 1.3rem 1.45rem;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
        }
        .dark .ul-card { background: #18181b; border-color: #27272a; }
        .ul-card.is-latest { border-color: #10b981; box-shadow: 0 4px 16px rgba(16, 185, 129, 0.1); }
        .ul-card-head {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            padding-bottom: 0.8rem;
            margin-bottom: 0.85rem;
            border-bottom: 1px solid #f1f5f9;
        }
        .dark .ul-card-head { border-bottom-color: #27272a; }
        .ul-ver-group { display: flex; flex-wrap: wrap; align-items: center; gap: 0.5rem; }
        .ul-ver-tag { font-size: 1.05rem; font-weight: 800; color: #0f172a; }
        .dark .ul-ver-tag { color: #f8fafc; }
        .ul-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.2rem 0.62rem;
            border-radius: 9999px;
            font-size: 0.7rem;
            font-weight: 800;
            letter-spacing: 0.02em;
        }
        .ul-badge-latest { background: #059669; color: #ffffff; }
        .ul-badge-major { background: #fee2e2; color: #991b1b; }
        .ul-badge-minor { background: #e0f2fe; color: #075985; }
        .ul-badge-patch { background: #fef3c7; color: #92400e; }
        .dark .ul-badge-minor { background: rgba(14, 165, 233, 0.2); color: #7dd3fc; }
        .dark .ul-badge-patch { background: rgba(245, 158, 11, 0.2); color: #fcd34d; }
        .ul-date { font-size: 0.78rem; font-weight: 600; color: #64748b; }
        .dark .ul-date { color: #a1a1aa; }
        .ul-summary { font-size: 0.86rem; color: #334155; line-height: 1.6; margin: 0 0 0.85rem; }
        .dark .ul-summary { color: #d4d4d8; }
        .ul-sec-title { font-size: 0.8rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.03em; color: #0e7490; margin: 0.75rem 0 0.45rem; }
        .dark .ul-sec-title { color: #38bdf8; }
        .ul-list { margin: 0; padding-left: 1.2rem; display: flex; flex-direction: column; gap: 0.42rem; font-size: 0.84rem; color: #334155; line-height: 1.6; }
        .dark .ul-list { color: #d4d4d8; }
    </style>

    <div class="ul-shell">
        <div class="ul-hero">
            <div>
                <h2 class="ul-hero-title">Riwayat Pembaruan Sistem (Changelog Resmi)</h2>
                <p class="ul-hero-sub">Seluruh fitur baru, peningkatan performa, dan perbaikan patch Website Utama SMPN 2 Lemahabang tercatat otomatis di sini.</p>
            </div>
            <div class="ul-hero-badges">
                <span class="ul-hero-pill">Versi Aktif: {{ $data['app_version'] }}</span>
                <span class="ul-hero-pill">{{ $data['total_releases'] }} Rilis Tercatat</span>
            </div>
        </div>

        <div class="ul-toolbar">
            <div class="ul-filters">
                <button type="button" wire:click="setTypeFilter('all')" class="ul-chip {{ $typeFilter === 'all' ? 'is-active' : '' }}">
                    Semua ({{ $data['total_releases'] }})
                </button>
                <button type="button" wire:click="setTypeFilter('minor')" class="ul-chip {{ $typeFilter === 'minor' ? 'is-active' : '' }}">
                    ✨ Fitur Baru ({{ $data['minor_count'] }})
                </button>
                <button type="button" wire:click="setTypeFilter('patch')" class="ul-chip {{ $typeFilter === 'patch' ? 'is-active' : '' }}">
                    🛠️ Perbaikan / Patch ({{ $data['patch_count'] }})
                </button>
            </div>

            <input type="search"
                   wire:model.live.debounce.250ms="searchQuery"
                   placeholder="Cari fitur, versi (mis. v1.14), atau perbaikan..."
                   class="ul-search">
        </div>

        <div class="ul-timeline">
            @forelse($data['entries'] as $idx => $entry)
                @php
                    $isLatest = $idx === 0 && $typeFilter === 'all' && trim($searchQuery) === '';
                @endphp
                <article class="ul-card {{ $isLatest ? 'is-latest' : '' }}">
                    <div class="ul-card-head">
                        <div class="ul-ver-group">
                            <span class="ul-ver-tag">{{ $entry['version'] }}</span>
                            @if($isLatest)
                                <span class="ul-badge ul-badge-latest">TERBARU</span>
                            @endif
                            <span class="ul-badge ul-badge-{{ $entry['type'] }}">{{ $entry['type_label'] }}</span>
                        </div>
                        <span class="ul-date">📅 {{ $entry['formatted_date'] }}</span>
                    </div>

                    @if($entry['summary_html'] !== '')
                        <p class="ul-summary">{!! $entry['summary_html'] !!}</p>
                    @endif

                    @foreach($entry['sections'] as $section)
                        <div class="ul-sec-title">{{ $section['title'] }}</div>
                        <ul class="ul-list">
                            @foreach($section['items'] as $itemHtml)
                                <li>{!! $itemHtml !!}</li>
                            @endforeach
                        </ul>
                    @endforeach
                </article>
            @empty
                <div class="ul-card" style="text-align: center; padding: 2rem; color: #64748b;">
                    Tidak ada catatan pembaruan yang cocok dengan filter atau kata kunci pencarian Anda.
                </div>
            @endforelse
        </div>
    </div>
</x-filament-panels::page>
