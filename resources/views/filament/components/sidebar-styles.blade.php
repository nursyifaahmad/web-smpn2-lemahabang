<style id="smpn2-sidebar-theme">
    /* Pembeda visual yang lembut & jelas antara Header Dropdown Grup dan Item Menu pada Sidebar Filament */
    .fi-sidebar-nav {
        padding-top: 1.25rem;
        padding-bottom: 1.5rem;
    }

    .fi-sidebar-nav-groups {
        row-gap: 0.9rem !important;
    }

    /* Header Dropdown (Grup Menu yang memiliki label) */
    .fi-sidebar-group[data-group-label]:not([data-group-label=""]) > .fi-sidebar-group-btn {
        background-color: color-mix(in srgb, var(--primary-500) 9%, #f8fafc);
        border: 1px solid color-mix(in srgb, var(--primary-500) 20%, #e2e8f0);
        border-left: 3px solid var(--primary-600);
        border-radius: 0.625rem;
        padding: 0.45rem 0.65rem;
        transition: background-color 150ms ease, border-color 150ms ease, box-shadow 150ms ease;
    }

    .fi-sidebar-group[data-group-label]:not([data-group-label=""]) > .fi-sidebar-group-btn:hover {
        background-color: color-mix(in srgb, var(--primary-500) 15%, #f1f5f9);
        border-color: color-mix(in srgb, var(--primary-500) 32%, #cbd5e1);
        border-left-color: var(--primary-700);
    }

    .fi-sidebar-group[data-group-label]:not([data-group-label=""]).fi-active > .fi-sidebar-group-btn {
        background-color: color-mix(in srgb, var(--primary-500) 15%, #f8fafc);
        border-color: color-mix(in srgb, var(--primary-500) 36%, #cbd5e1);
        border-left-color: var(--primary-700);
    }

    .fi-sidebar-group[data-group-label]:not([data-group-label=""]) > .fi-sidebar-group-btn > .fi-sidebar-group-label {
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: var(--primary-700);
    }

    .fi-sidebar-group[data-group-label]:not([data-group-label=""]) > .fi-sidebar-group-btn .fi-sidebar-group-collapse-btn,
    .fi-sidebar-group[data-group-label]:not([data-group-label=""]) > .fi-sidebar-group-btn .fi-sidebar-group-collapse-btn .fi-icon {
        color: var(--primary-600);
    }

    /* Daftar Sub-Menu di bawah Dropdown: beri garis pemandu halus & indentasi rapi */
    .fi-sidebar-group[data-group-label]:not([data-group-label=""]) > .fi-sidebar-group-items {
        margin-left: 0.55rem;
        margin-top: 0.25rem;
        padding-left: 0.65rem;
        border-left: 2px solid color-mix(in srgb, var(--primary-500) 22%, #e2e8f0);
    }

    /* Item Menu Biasa (hover lembut berbeda dari dropdown header) */
    .fi-sidebar-item.fi-sidebar-item-has-url > .fi-sidebar-item-btn {
        border-radius: 0.55rem;
        border: 1px solid transparent;
        transition: background-color 140ms ease, border-color 140ms ease;
    }

    .fi-sidebar-item.fi-sidebar-item-has-url:not(.fi-active) > .fi-sidebar-item-btn:hover {
        background-color: color-mix(in srgb, var(--primary-500) 6%, #f8fafc);
        border-color: color-mix(in srgb, var(--primary-500) 14%, transparent);
    }

    /* Item Menu Aktif */
    .fi-sidebar-item.fi-active > .fi-sidebar-item-btn {
        background-color: color-mix(in srgb, var(--primary-500) 13%, #ffffff) !important;
        border: 1px solid color-mix(in srgb, var(--primary-500) 28%, transparent);
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
    }

    .fi-sidebar-item.fi-active > .fi-sidebar-item-btn > .fi-sidebar-item-label {
        font-weight: 700;
        color: var(--primary-700);
    }

    .fi-sidebar-item.fi-active > .fi-sidebar-item-btn > .fi-icon {
        color: var(--primary-600);
    }

    /* ==================== DARK MODE ==================== */
    .dark .fi-sidebar-group[data-group-label]:not([data-group-label=""]) > .fi-sidebar-group-btn {
        background-color: color-mix(in srgb, var(--primary-500) 14%, rgba(255, 255, 255, 0.03));
        border: 1px solid color-mix(in srgb, var(--primary-400) 22%, rgba(255, 255, 255, 0.08));
        border-left: 3px solid var(--primary-400);
    }

    .dark .fi-sidebar-group[data-group-label]:not([data-group-label=""]) > .fi-sidebar-group-btn:hover,
    .dark .fi-sidebar-group[data-group-label]:not([data-group-label=""]).fi-active > .fi-sidebar-group-btn {
        background-color: color-mix(in srgb, var(--primary-500) 22%, rgba(255, 255, 255, 0.04));
        border-color: color-mix(in srgb, var(--primary-400) 35%, rgba(255, 255, 255, 0.12));
        border-left-color: var(--primary-300);
    }

    .dark .fi-sidebar-group[data-group-label]:not([data-group-label=""]) > .fi-sidebar-group-btn > .fi-sidebar-group-label {
        color: var(--primary-300);
    }

    .dark .fi-sidebar-group[data-group-label]:not([data-group-label=""]) > .fi-sidebar-group-btn .fi-sidebar-group-collapse-btn,
    .dark .fi-sidebar-group[data-group-label]:not([data-group-label=""]) > .fi-sidebar-group-btn .fi-sidebar-group-collapse-btn .fi-icon {
        color: var(--primary-400);
    }

    .dark .fi-sidebar-group[data-group-label]:not([data-group-label=""]) > .fi-sidebar-group-items {
        border-left-color: color-mix(in srgb, var(--primary-400) 25%, rgba(255, 255, 255, 0.1));
    }

    .dark .fi-sidebar-item.fi-sidebar-item-has-url:not(.fi-active) > .fi-sidebar-item-btn:hover {
        background-color: color-mix(in srgb, var(--primary-500) 10%, rgba(255, 255, 255, 0.03));
        border-color: color-mix(in srgb, var(--primary-400) 18%, transparent);
    }

    .dark .fi-sidebar-item.fi-active > .fi-sidebar-item-btn {
        background-color: color-mix(in srgb, var(--primary-500) 18%, rgba(255, 255, 255, 0.03)) !important;
        border: 1px solid color-mix(in srgb, var(--primary-400) 32%, transparent);
    }

    .dark .fi-sidebar-item.fi-active > .fi-sidebar-item-btn > .fi-sidebar-item-label {
        color: var(--primary-300);
    }

    .dark .fi-sidebar-item.fi-active > .fi-sidebar-item-btn > .fi-icon {
        color: var(--primary-400);
    }
</style>
