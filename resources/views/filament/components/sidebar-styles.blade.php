<style id="smpn2-sidebar-theme">
    /* Gaya sidebar halus & modern: membedakan header dropdown dan sub-menu tanpa outline kaku */
    .fi-sidebar-nav {
        padding-top: 1.25rem;
        padding-bottom: 1.5rem;
    }

    .fi-sidebar-nav-groups {
        row-gap: 0.85rem !important;
    }

    /* Header Dropdown Grup: latar lembut tipis tanpa border/outline, teks semi-tebal natural */
    .fi-sidebar-group[data-group-label]:not([data-group-label=""]) > .fi-sidebar-group-btn {
        background-color: color-mix(in srgb, var(--primary-500) 6%, #f8fafc);
        border: none;
        border-radius: 0.5rem;
        padding: 0.36rem 0.65rem;
        transition: background-color 150ms ease;
    }

    .fi-sidebar-group[data-group-label]:not([data-group-label=""]) > .fi-sidebar-group-btn:hover {
        background-color: color-mix(in srgb, var(--primary-500) 11%, #f1f5f9);
    }

    .fi-sidebar-group[data-group-label]:not([data-group-label=""]).fi-active > .fi-sidebar-group-btn {
        background-color: color-mix(in srgb, var(--primary-500) 10%, #f8fafc);
    }

    .fi-sidebar-group[data-group-label]:not([data-group-label=""]) > .fi-sidebar-group-btn > .fi-sidebar-group-label {
        font-size: 0.78rem;
        font-weight: 600;
        letter-spacing: 0.01em;
        color: color-mix(in srgb, var(--primary-700) 76%, #475569);
    }

    .fi-sidebar-group[data-group-label]:not([data-group-label=""]) > .fi-sidebar-group-btn .fi-sidebar-group-collapse-btn,
    .fi-sidebar-group[data-group-label]:not([data-group-label=""]) > .fi-sidebar-group-btn .fi-sidebar-group-collapse-btn .fi-icon {
        color: color-mix(in srgb, var(--primary-600) 68%, #64748b);
    }

    /* Daftar Sub-Menu di bawah Dropdown: garis pemandu 1px halus & indentasi ringan */
    .fi-sidebar-group[data-group-label]:not([data-group-label=""]) > .fi-sidebar-group-items {
        margin-left: 0.65rem;
        margin-top: 0.25rem;
        padding-left: 0.55rem;
        border-left: 1px solid rgba(148, 163, 184, 0.32);
    }

    /* Item Menu Biasa: bersih tanpa outline */
    .fi-sidebar-item.fi-sidebar-item-has-url > .fi-sidebar-item-btn {
        border: none;
        border-radius: 0.5rem;
        transition: background-color 140ms ease;
    }

    .fi-sidebar-item.fi-sidebar-item-has-url:not(.fi-active) > .fi-sidebar-item-btn:hover {
        background-color: rgba(15, 23, 42, 0.04);
    }

    /* Item Menu Aktif: pill lembut tanpa outline/border */
    .fi-sidebar-item.fi-active > .fi-sidebar-item-btn {
        background-color: color-mix(in srgb, var(--primary-500) 12%, transparent) !important;
        border: none;
        box-shadow: none;
    }

    .fi-sidebar-item.fi-active > .fi-sidebar-item-btn > .fi-sidebar-item-label {
        font-weight: 600;
        color: var(--primary-700);
    }

    .fi-sidebar-item.fi-active > .fi-sidebar-item-btn > .fi-icon {
        color: var(--primary-600);
    }

    /* ==================== DARK MODE ==================== */
    .dark .fi-sidebar-group[data-group-label]:not([data-group-label=""]) > .fi-sidebar-group-btn {
        background-color: color-mix(in srgb, var(--primary-500) 11%, rgba(255, 255, 255, 0.03));
    }

    .dark .fi-sidebar-group[data-group-label]:not([data-group-label=""]) > .fi-sidebar-group-btn:hover,
    .dark .fi-sidebar-group[data-group-label]:not([data-group-label=""]).fi-active > .fi-sidebar-group-btn {
        background-color: color-mix(in srgb, var(--primary-500) 17%, rgba(255, 255, 255, 0.04));
    }

    .dark .fi-sidebar-group[data-group-label]:not([data-group-label=""]) > .fi-sidebar-group-btn > .fi-sidebar-group-label {
        color: color-mix(in srgb, var(--primary-300) 80%, #cbd5e1);
    }

    .dark .fi-sidebar-group[data-group-label]:not([data-group-label=""]) > .fi-sidebar-group-btn .fi-sidebar-group-collapse-btn,
    .dark .fi-sidebar-group[data-group-label]:not([data-group-label=""]) > .fi-sidebar-group-btn .fi-sidebar-group-collapse-btn .fi-icon {
        color: color-mix(in srgb, var(--primary-400) 75%, #94a3b8);
    }

    .dark .fi-sidebar-group[data-group-label]:not([data-group-label=""]) > .fi-sidebar-group-items {
        border-left-color: rgba(148, 163, 184, 0.18);
    }

    .dark .fi-sidebar-item.fi-sidebar-item-has-url:not(.fi-active) > .fi-sidebar-item-btn:hover {
        background-color: rgba(255, 255, 255, 0.05);
    }

    .dark .fi-sidebar-item.fi-active > .fi-sidebar-item-btn {
        background-color: color-mix(in srgb, var(--primary-500) 16%, transparent) !important;
    }

    .dark .fi-sidebar-item.fi-active > .fi-sidebar-item-btn > .fi-sidebar-item-label {
        color: var(--primary-300);
    }

    .dark .fi-sidebar-item.fi-active > .fi-sidebar-item-btn > .fi-icon {
        color: var(--primary-400);
    }
</style>
