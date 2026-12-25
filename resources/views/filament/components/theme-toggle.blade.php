@if (filament()->hasDarkMode() && (! filament()->hasDarkModeForced()))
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
        style="display: inline-flex; align-items: center; gap: 0.2rem; padding: 0.2rem; border-radius: 9999px; border: 1px solid rgba(148, 163, 184, 0.35); background-color: rgba(148, 163, 184, 0.12);"
        role="group"
        aria-label="Pengaturan Tema Terang / Gelap"
    >
        <button
            type="button"
            x-on:click="setTheme('light')"
            :style="!isDark() ? 'background-color: #ffffff; color: #0e7490; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.16);' : 'background-color: transparent; color: #94a3b8;'"
            style="display: inline-flex; align-items: center; gap: 0.3rem; padding: 0.28rem 0.65rem; border-radius: 9999px; border: none; font-size: 0.72rem; font-weight: 700; cursor: pointer; transition: all 0.15s ease;"
            title="Aktifkan Tema Terang"
        >
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 0.9rem; height: 0.9rem;">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
            </svg>
            <span>Terang</span>
        </button>

        <button
            type="button"
            x-on:click="setTheme('dark')"
            :style="isDark() ? 'background-color: #0f172a; color: #38bdf8; box-shadow: 0 1px 3px rgba(0, 0, 0, 0.35);' : 'background-color: transparent; color: #64748b;'"
            style="display: inline-flex; align-items: center; gap: 0.3rem; padding: 0.28rem 0.65rem; border-radius: 9999px; border: none; font-size: 0.72rem; font-weight: 700; cursor: pointer; transition: all 0.15s ease;"
            title="Aktifkan Tema Gelap"
        >
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 0.9rem; height: 0.9rem;">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z" />
            </svg>
            <span>Gelap</span>
        </button>
    </div>
@endif
