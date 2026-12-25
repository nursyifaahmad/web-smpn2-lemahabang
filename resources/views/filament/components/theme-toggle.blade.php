@if (filament()->hasDarkMode() && (! filament()->hasDarkModeForced()))
    <style>
        .smpn2-theme-toggle {
            display: inline-flex;
            align-items: center;
            gap: 2px;
            height: 32px;
            padding: 2px;
            border-radius: 9999px;
            border: 1px solid #cbd5e1;
            background-color: #f1f5f9;
            flex-shrink: 0;
            box-sizing: border-box;
        }
        .dark .smpn2-theme-toggle {
            border-color: rgba(148, 163, 184, 0.28);
            background-color: rgba(15, 23, 42, 0.72);
        }
        .smpn2-theme-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            height: 26px;
            padding: 0 9px;
            border-radius: 9999px;
            border: 0;
            background-color: transparent;
            color: #64748b;
            font-size: 11.5px;
            font-weight: 600;
            line-height: 1;
            white-space: nowrap;
            cursor: pointer;
            transition: background-color 0.15s ease, color 0.15s ease, box-shadow 0.15s ease;
        }
        .dark .smpn2-theme-btn {
            color: #94a3b8;
        }
        .smpn2-theme-btn:hover {
            color: #0f172a;
        }
        .dark .smpn2-theme-btn:hover {
            color: #f8fafc;
        }
        .smpn2-theme-btn.is-active-light {
            background-color: #ffffff;
            color: #0e7490;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.12);
        }
        .fi-panel-guru .smpn2-theme-btn.is-active-light {
            color: #047857;
        }
        .smpn2-theme-btn.is-active-dark {
            background-color: #1e293b;
            color: #38bdf8;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.35);
        }
        .fi-panel-guru .smpn2-theme-btn.is-active-dark {
            color: #34d399;
        }
        .smpn2-theme-btn svg {
            width: 13px;
            height: 13px;
            flex-shrink: 0;
            display: block;
        }
        @media (max-width: 640px) {
            .smpn2-theme-btn {
                padding: 0 7px;
            }
            .smpn2-theme-label {
                display: none;
            }
        }
    </style>

    <div
        x-data="{
            theme: localStorage.getItem('theme') || @js(filament()->getDefaultThemeMode()->value),
            isDark() {
                if (this.theme === 'dark') return true;
                if (this.theme === 'light') return false;
                return window.matchMedia('(prefers-color-scheme: dark)').matches;
            },
            setTheme(mode) {
                this.theme = mode;
                localStorage.setItem('theme', mode);
                $dispatch('theme-changed', mode);
            }
        }"
        x-on:theme-changed.window="theme = $event.detail"
        class="smpn2-theme-toggle"
        role="group"
        aria-label="Pengaturan Tema Terang / Gelap"
    >
        <button
            type="button"
            x-on:click="setTheme('light')"
            :class="!isDark() ? 'is-active-light' : ''"
            class="smpn2-theme-btn"
            title="Aktifkan Tema Terang"
        >
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
            </svg>
            <span class="smpn2-theme-label">Terang</span>
        </button>

        <button
            type="button"
            x-on:click="setTheme('dark')"
            :class="isDark() ? 'is-active-dark' : ''"
            class="smpn2-theme-btn"
            title="Aktifkan Tema Gelap"
        >
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z" />
            </svg>
            <span class="smpn2-theme-label">Gelap</span>
        </button>
    </div>
@endif
