<x-filament-panels::page>
    @php
        $subjects = $this->getAvailableSubjects();
        $plannedTotalQuestions = $this->getStep2PlannedTotalQuestions();
        $plannedTotalWeight = $this->getStep2PlannedTotalWeight();
        $completedCount = $this->getCompletedQuestionsCount();
        $totalSlots = count($this->questionMap);
        $currentTotalWeight = $this->getCurrentBankTotalWeight();
        $aiQuota = $this->getAiQuotaStatus();
        $emptySlotCount = $this->getEmptySlotCount();
        $pintarMaterials = $showAiModal ? $this->getAvailablePintarMaterials() : collect();
    @endphp

    <style>
        .qb-shell {
            max-width: 74rem;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
        }

        /* Stepper Header */
        .qb-stepper {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 0.75rem;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 1rem;
            padding: 0.85rem;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05);
        }
        .dark .qb-stepper {
            background: #18181b;
            border-color: #27272a;
        }
        @media (max-width: 768px) {
            .qb-stepper {
                grid-template-columns: 1fr;
            }
        }
        .qb-step-btn {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            width: 100%;
            text-align: left;
            padding: 0.75rem 0.9rem;
            border-radius: 0.75rem;
            border: 1.5px solid #e2e8f0;
            background: #f8fafc;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .dark .qb-step-btn {
            border-color: #27272a;
            background: #09090b;
        }
        .qb-step-btn:hover {
            border-color: #10b981;
        }
        .qb-step-btn.is-active {
            border-color: #059669;
            background: #ecfdf5;
            box-shadow: 0 2px 8px rgba(5, 150, 105, 0.12);
        }
        .dark .qb-step-btn.is-active {
            border-color: #10b981;
            background: rgba(16, 185, 129, 0.14);
        }
        .qb-step-btn.is-done {
            border-color: #a7f3d0;
            background: #f0fdf4;
        }
        .dark .qb-step-btn.is-done {
            border-color: rgba(16, 185, 129, 0.35);
            background: rgba(16, 185, 129, 0.06);
        }
        .qb-step-num {
            width: 2rem;
            height: 2rem;
            border-radius: 9999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 0.85rem;
            flex-shrink: 0;
            background: #e2e8f0;
            color: #475569;
        }
        .dark .qb-step-num {
            background: #27272a;
            color: #a1a1aa;
        }
        .qb-step-btn.is-active .qb-step-num,
        .qb-step-btn.is-done .qb-step-num {
            background: #059669;
            color: #ffffff;
        }
        .qb-step-title {
            font-size: 0.85rem;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.25;
        }
        .dark .qb-step-title {
            color: #f4f4f5;
        }
        .qb-step-sub {
            font-size: 0.72rem;
            color: #64748b;
            margin-top: 0.15rem;
        }
        .dark .qb-step-sub {
            color: #a1a1aa;
        }

        /* Card Container */
        .qb-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 1rem;
            padding: 1.5rem;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
        }
        .dark .qb-card {
            background: #18181b;
            border-color: #27272a;
        }
        @media (max-width: 640px) {
            .qb-card {
                padding: 1.1rem;
            }
        }
        .qb-card-head {
            border-bottom: 1px solid #f1f5f9;
            padding-bottom: 1rem;
            margin-bottom: 1.25rem;
        }
        .dark .qb-card-head {
            border-bottom-color: #27272a;
        }
        .qb-card-title {
            font-size: 1.1rem;
            font-weight: 800;
            color: #0f172a;
            margin: 0;
        }
        .dark .qb-card-title {
            color: #f8fafc;
        }
        .qb-card-desc {
            font-size: 0.82rem;
            color: #64748b;
            margin: 0.3rem 0 0;
            line-height: 1.5;
        }
        .dark .qb-card-desc {
            color: #a1a1aa;
        }

        /* Form Elements */
        .qb-grid-2 {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1rem;
        }
        @media (max-width: 768px) {
            .qb-grid-2 {
                grid-template-columns: 1fr;
            }
        }
        .qb-field {
            display: flex;
            flex-direction: column;
            gap: 0.35rem;
            margin-bottom: 1rem;
        }
        .qb-label {
            font-size: 0.84rem;
            font-weight: 700;
            color: #1e293b;
        }
        .dark .qb-label {
            color: #e4e4e7;
        }
        .qb-req {
            color: #dc2626;
        }
        .qb-input,
        .qb-select,
        .qb-textarea {
            width: 100%;
            border-radius: 0.65rem;
            border: 1.5px solid #cbd5e1;
            background: #ffffff;
            color: #0f172a;
            padding: 0.65rem 0.85rem;
            font-size: 0.88rem;
            line-height: 1.5;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
            box-sizing: border-box;
        }
        .dark .qb-input,
        .dark .qb-select,
        .dark .qb-textarea {
            border-color: #3f3f46;
            background: #09090b;
            color: #f4f4f5;
        }
        .qb-input:focus,
        .qb-select:focus,
        .qb-textarea:focus {
            outline: none;
            border-color: #059669;
            box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.15);
        }
        .qb-help {
            font-size: 0.76rem;
            color: #64748b;
            line-height: 1.45;
        }
        .dark .qb-help {
            color: #a1a1aa;
        }
        .qb-error {
            font-size: 0.78rem;
            font-weight: 600;
            color: #dc2626;
        }

        /* TinyMCE Wrapper Polish */
        .qb-tiny-wrap .tox-tinymce {
            border-radius: 0.7rem !important;
            border: 1.5px solid #cbd5e1 !important;
            overflow: hidden;
        }
        .dark .qb-tiny-wrap .tox-tinymce {
            border-color: #3f3f46 !important;
        }
        .qb-tiny-wrap .tox-editor-header {
            box-shadow: none !important;
            border-bottom: 1px solid #e2e8f0 !important;
        }
        .dark .qb-tiny-wrap .tox-editor-header {
            border-bottom-color: #27272a !important;
        }

        /* Mode Cards (Step 2) */
        .qb-mode-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 0.85rem;
            margin-bottom: 1.25rem;
        }
        @media (max-width: 768px) {
            .qb-mode-grid {
                grid-template-columns: 1fr;
            }
        }
        .qb-mode-card {
            display: flex;
            flex-direction: column;
            gap: 0.35rem;
            text-align: left;
            padding: 1rem;
            border-radius: 0.85rem;
            border: 2px solid #e2e8f0;
            background: #f8fafc;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .dark .qb-mode-card {
            border-color: #27272a;
            background: #09090b;
        }
        .qb-mode-card:hover {
            border-color: #10b981;
        }
        .qb-mode-card.is-selected {
            border-color: #059669;
            background: #ecfdf5;
            box-shadow: 0 4px 12px rgba(5, 150, 105, 0.14);
        }
        .dark .qb-mode-card.is-selected {
            border-color: #10b981;
            background: rgba(16, 185, 129, 0.14);
        }
        .qb-mode-title {
            font-size: 0.92rem;
            font-weight: 800;
            color: #0f172a;
        }
        .dark .qb-mode-title {
            color: #f8fafc;
        }
        .qb-mode-desc {
            font-size: 0.76rem;
            color: #64748b;
            line-height: 1.45;
        }
        .dark .qb-mode-desc {
            color: #a1a1aa;
        }

        .qb-presets {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.4rem;
            margin-top: 0.35rem;
        }
        .qb-preset-btn {
            padding: 0.28rem 0.65rem;
            border-radius: 9999px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #334155;
            font-size: 0.74rem;
            font-weight: 700;
            cursor: pointer;
        }
        .dark .qb-preset-btn {
            border-color: #3f3f46;
            background: #27272a;
            color: #e4e4e7;
        }
        .qb-preset-btn:hover {
            border-color: #059669;
            color: #059669;
        }

        .qb-summary-box {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.85rem;
            padding: 1rem 1.15rem;
            border-radius: 0.85rem;
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            margin-top: 0.5rem;
        }
        .dark .qb-summary-box {
            background: rgba(16, 185, 129, 0.1);
            border-color: rgba(16, 185, 129, 0.3);
        }

        /* Step 3 Layout (2 Columns: Left Active Editor, Right Number Grid) */
        .qb-step3-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 18.5rem;
            gap: 1.25rem;
            align-items: start;
        }
        @media (max-width: 1024px) {
            .qb-step3-layout {
                grid-template-columns: 1fr;
            }
            .qb-map-sidebar {
                order: -1;
            }
        }

        /* Number Grid Buttons */
        .qb-num-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 0.45rem;
            margin: 0.85rem 0;
        }
        @media (max-width: 1024px) {
            .qb-num-grid {
                grid-template-columns: repeat(auto-fill, minmax(2.5rem, 1fr));
            }
        }
        .qb-num-btn {
            position: relative;
            height: 2.5rem;
            border-radius: 0.6rem;
            border: 1.5px solid #cbd5e1;
            background: #f8fafc;
            color: #475569;
            font-size: 0.84rem;
            font-weight: 800;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.12s ease;
        }
        .dark .qb-num-btn {
            border-color: #3f3f46;
            background: #09090b;
            color: #a1a1aa;
        }
        .qb-num-btn:hover {
            border-color: #059669;
            transform: translateY(-1px);
        }
        .qb-num-btn.status-complete {
            background: #dcfce7;
            border-color: #22c55e;
            color: #166534;
        }
        .dark .qb-num-btn.status-complete {
            background: rgba(34, 197, 94, 0.2);
            border-color: #22c55e;
            color: #86efac;
        }
        .qb-num-btn.status-partial {
            background: #fef9c3;
            border-color: #eab308;
            color: #854d0e;
        }
        .dark .qb-num-btn.status-partial {
            background: rgba(234, 179, 8, 0.2);
            border-color: #eab308;
            color: #fde047;
        }
        .qb-num-btn.is-current {
            background: #059669 !important;
            border-color: #047857 !important;
            color: #ffffff !important;
            box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.28);
        }
        .qb-num-badge-type {
            position: absolute;
            top: 2px;
            right: 3px;
            font-size: 0.52rem;
            font-weight: 800;
            opacity: 0.8;
            line-height: 1;
        }

        .qb-legend {
            display: flex;
            flex-wrap: wrap;
            gap: 0.6rem;
            font-size: 0.72rem;
            color: #64748b;
            padding-top: 0.65rem;
            border-top: 1px solid #f1f5f9;
        }
        .dark .qb-legend {
            color: #a1a1aa;
            border-top-color: #27272a;
        }
        .qb-legend-item {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
        }
        .qb-dot {
            width: 0.65rem;
            height: 0.65rem;
            border-radius: 9999px;
            display: inline-block;
        }

        /* Option Cards (Pilihan Ganda dengan TinyMCE Penuh) */
        .qb-opt-list {
            display: flex;
            flex-direction: column;
            gap: 0.85rem;
        }
        .qb-opt-card {
            display: flex;
            flex-direction: column;
            gap: 0.6rem;
            padding: 0.85rem;
            border-radius: 0.85rem;
            border: 1.5px solid #e2e8f0;
            background: #f8fafc;
            transition: all 0.15s ease;
        }
        .dark .qb-opt-card {
            border-color: #27272a;
            background: #09090b;
        }
        .qb-opt-card.is-correct {
            border-color: #10b981;
            background: #ecfdf5;
            box-shadow: 0 2px 8px rgba(16, 185, 129, 0.12);
        }
        .dark .qb-opt-card.is-correct {
            border-color: #10b981;
            background: rgba(16, 185, 129, 0.12);
        }
        .qb-opt-header {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
        }
        .qb-opt-letter {
            width: 1.9rem;
            height: 1.9rem;
            border-radius: 0.5rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 0.82rem;
            background: #e2e8f0;
            color: #334155;
            flex-shrink: 0;
        }
        .qb-opt-card.is-correct .qb-opt-letter {
            background: #059669;
            color: #ffffff;
        }
        .qb-key-btn {
            padding: 0.38rem 0.8rem;
            border-radius: 0.55rem;
            border: 1.5px solid #cbd5e1;
            background: #ffffff;
            color: #475569;
            font-size: 0.76rem;
            font-weight: 700;
            white-space: nowrap;
            cursor: pointer;
            transition: all 0.15s ease;
            flex-shrink: 0;
        }
        .dark .qb-key-btn {
            border-color: #3f3f46;
            background: #18181b;
            color: #a1a1aa;
        }
        .qb-key-btn.is-correct {
            border-color: #059669;
            background: #059669;
            color: #ffffff;
        }

        /* Action Buttons */
        .qb-actions-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            margin-top: 1.25rem;
            padding-top: 1.15rem;
            border-top: 1px solid #f1f5f9;
        }
        .dark .qb-actions-bar {
            border-top-color: #27272a;
        }
        .qb-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            padding: 0.65rem 1.15rem;
            border-radius: 0.7rem;
            font-size: 0.84rem;
            font-weight: 700;
            border: 1.5px solid transparent;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .qb-btn:disabled {
            opacity: 0.45;
            cursor: not-allowed;
        }
        .qb-btn-primary {
            background: #059669;
            color: #ffffff;
            box-shadow: 0 2px 6px rgba(5, 150, 105, 0.22);
        }
        .qb-btn-primary:hover:not(:disabled) {
            background: #047857;
        }
        .qb-btn-secondary {
            background: #ffffff;
            border-color: #cbd5e1;
            color: #334155;
        }
        .dark .qb-btn-secondary {
            background: #27272a;
            border-color: #3f3f46;
            color: #e4e4e7;
        }
        .qb-btn-secondary:hover:not(:disabled) {
            border-color: #94a3b8;
        }
        .qb-btn-danger-soft {
            background: #fef2f2;
            border-color: #fecaca;
            color: #b91c1c;
            padding: 0.38rem 0.7rem;
            font-size: 0.74rem;
        }
        .dark .qb-btn-danger-soft {
            background: rgba(220, 38, 38, 0.14);
            border-color: rgba(220, 38, 38, 0.35);
            color: #fca5a5;
        }
        .qb-pill-info {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.3rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 700;
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }
        .dark .qb-pill-info {
            background: rgba(16, 185, 129, 0.16);
            color: #6ee7b7;
            border-color: rgba(16, 185, 129, 0.35);
        }
        .qb-weight-box {
            margin-top: 0.85rem;
            padding: 0.75rem;
            border-radius: 0.7rem;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            font-size: 0.78rem;
            display: flex;
            justify-content: space-between;
            color: #64748b;
        }
        .dark .qb-weight-box {
            background: #09090b;
            border-color: #27272a;
            color: #a1a1aa;
        }

        /* AI Generator Buttons & Modal */
        .qb-btn-ai {
            background: linear-gradient(135deg, #4f46e5 0%, #0e7490 100%);
            color: #ffffff;
            border-color: transparent;
            box-shadow: 0 3px 10px rgba(79, 70, 229, 0.24);
        }
        .qb-btn-ai:hover:not(:disabled) {
            filter: brightness(1.06);
            transform: translateY(-1px);
        }
        .qb-btn-ai-soft {
            background: #eef2ff;
            border-color: #c7d2fe;
            color: #3730a3;
            padding: 0.38rem 0.72rem;
            font-size: 0.75rem;
        }
        .dark .qb-btn-ai-soft {
            background: rgba(99, 102, 241, 0.16);
            border-color: rgba(99, 102, 241, 0.38);
            color: #c7d2fe;
        }
        .qb-ai-banner {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding: 0.9rem 1.05rem;
            border-radius: 0.85rem;
            background: linear-gradient(135deg, #eef2ff 0%, #ecfeff 100%);
            border: 1px solid #c7d2fe;
            margin-top: 0.85rem;
        }
        .dark .qb-ai-banner {
            background: linear-gradient(135deg, rgba(79, 70, 229, 0.14) 0%, rgba(14, 116, 144, 0.14) 100%);
            border-color: rgba(99, 102, 241, 0.35);
        }
        .qb-ai-backdrop {
            position: fixed;
            inset: 0;
            z-index: 60;
            background: rgba(15, 23, 42, 0.58);
            backdrop-filter: blur(3px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            overflow-y: auto;
        }
        .qb-ai-modal {
            width: 100%;
            max-width: 46rem;
            max-height: 92vh;
            overflow-y: auto;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 1.15rem;
            padding: 1.35rem;
            box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.35);
        }
        .dark .qb-ai-modal {
            background: #18181b;
            border-color: #27272a;
        }
        .qb-ai-source-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 0.65rem;
            margin-bottom: 1rem;
        }
        @media (max-width: 640px) {
            .qb-ai-source-grid {
                grid-template-columns: 1fr;
            }
        }
        .qb-ai-source-btn {
            text-align: left;
            padding: 0.72rem 0.82rem;
            border-radius: 0.75rem;
            border: 1.5px solid #cbd5e1;
            background: #f8fafc;
            cursor: pointer;
            transition: all 0.14s ease;
        }
        .dark .qb-ai-source-btn {
            border-color: #3f3f46;
            background: #09090b;
        }
        .qb-ai-source-btn.is-active {
            border-color: #4f46e5;
            background: #eef2ff;
            box-shadow: 0 2px 8px rgba(79, 70, 229, 0.14);
        }
        .dark .qb-ai-source-btn.is-active {
            border-color: #818cf8;
            background: rgba(99, 102, 241, 0.18);
        }
        .qb-ai-loading-box {
            padding: 0.9rem 1rem;
            border-radius: 0.8rem;
            background: #eef2ff;
            border: 1px solid #c7d2fe;
            color: #312e81;
            font-size: 0.82rem;
            font-weight: 600;
            margin-top: 0.75rem;
        }
        .dark .qb-ai-loading-box {
            background: rgba(99, 102, 241, 0.18);
            border-color: rgba(129, 140, 248, 0.35);
            color: #e0e7ff;
        }
    </style>

    {{-- Helper JS Terpadu untuk TinyMCE Bergaya MS Word + Sinkronisasi Instan Livewire --}}
    <script>
        if (!window.CbtTiny) {
            window.CbtTiny = {
                registry: {},
                uploadUrl: @js(route('admin.upload-editor-image')),
                langUrl: @js(asset('vendor/tinymce/langs/id.js')),
                getCsrf() {
                    return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || @js(csrf_token());
                },
                mount(elId, wire, wireProp, initialHtml, mode, attempt = 0) {
                    if (typeof window.tinymce === 'undefined') {
                        if (attempt < 50) {
                            setTimeout(() => this.mount(elId, wire, wireProp, initialHtml, mode, attempt + 1), 80);
                        }
                        return;
                    }

                    const targetEl = document.getElementById(elId);
                    if (!targetEl) {
                        return;
                    }

                    const existing = window.tinymce.get(elId);
                    if (existing) {
                        try { existing.remove(); } catch (e) {}
                    }

                    const isDark = document.documentElement.classList.contains('dark');
                    const isQuestion = mode === 'question';
                    const self = this;

                    const uploadImageBlob = (blob, filename, progress) => new Promise((resolve, reject) => {
                        const xhr = new XMLHttpRequest();
                        xhr.open('POST', self.uploadUrl);
                        xhr.setRequestHeader('X-CSRF-TOKEN', self.getCsrf());
                        xhr.setRequestHeader('Accept', 'application/json');

                        if (progress) {
                            xhr.upload.onprogress = (e) => {
                                if (e.lengthComputable) {
                                    progress((e.loaded / e.total) * 100);
                                }
                            };
                        }

                        xhr.onload = () => {
                            if (xhr.status < 200 || xhr.status >= 300) {
                                reject('Gagal mengunggah gambar (HTTP ' + xhr.status + ').');
                                return;
                            }
                            try {
                                const json = JSON.parse(xhr.responseText);
                                if (json && typeof json.location === 'string') {
                                    resolve(json.location);
                                } else {
                                    reject('Respons server gambar tidak valid.');
                                }
                            } catch (e) {
                                reject('Format respons unggah gambar tidak dikenali.');
                            }
                        };

                        xhr.onerror = () => reject('Koneksi terputus saat mengunggah gambar.');

                        const formData = new FormData();
                        formData.append('file', blob, filename);
                        formData.append('_token', self.getCsrf());
                        xhr.send(formData);
                    });

                    window.tinymce.init({
                        selector: '#' + elId,
                        license_key: 'gpl',
                        language: 'id',
                        language_url: self.langUrl,
                        promotion: false,
                        branding: false,
                        menubar: false,
                        statusbar: isQuestion,
                        skin: isDark ? 'oxide-dark' : 'oxide',
                        content_css: isDark ? 'dark' : 'default',
                        min_height: isQuestion ? 230 : 92,
                        max_height: isQuestion ? 520 : 260,
                        autoresize_bottom_margin: isQuestion ? 16 : 8,
                        plugins: isQuestion
                            ? 'advlist autolink lists link image charmap table directionality autoresize fullscreen searchreplace wordcount'
                            : 'lists image charmap directionality autoresize',
                        toolbar: isQuestion
                            ? 'undo redo | fontsize fontfamily | bold italic underline strikethrough | superscript subscript | forecolor backcolor | alignleft aligncenter alignright alignjustify | rtl ltr | bullist numlist outdent indent | table image charmap | removeformat fullscreen'
                            : 'bold italic underline | superscript subscript | forecolor backcolor | alignleft aligncenter alignright | rtl ltr | image charmap | removeformat',
                        toolbar_mode: 'wrap',
                        font_size_formats: '10pt 12pt 14pt 16pt 18pt 24pt 32pt',
                        font_family_formats: 'Plus Jakarta Sans=Plus Jakarta Sans,sans-serif; Arial=arial,helvetica,sans-serif; Times New Roman=times new roman,times,serif; Georgia=georgia,palatino,serif; Courier New=courier new,courier,monospace; Tahoma=tahoma,sans-serif; Verdana=verdana,sans-serif',
                        content_style: isQuestion
                            ? 'body { font-family: "Plus Jakarta Sans", Arial, sans-serif; font-size: 14px; line-height: 1.6; padding: 6px 8px; } p { margin: 0 0 0.5rem 0; } img { max-width: 100%; height: auto; border-radius: 6px; } table { border-collapse: collapse; width: 100%; } table td, table th { border: 1px solid #cbd5e1; padding: 6px 8px; }'
                            : 'body { font-family: "Plus Jakarta Sans", Arial, sans-serif; font-size: 13.5px; line-height: 1.5; padding: 4px 6px; } p { margin: 0 0 0.25rem 0; } p:last-child { margin-bottom: 0; } img { max-width: 100%; max-height: 160px; height: auto; border-radius: 6px; }',
                        paste_data_images: true,
                        automatic_uploads: true,
                        relative_urls: false,
                        remove_script_host: true,
                        convert_urls: false,
                        image_uploadtab: true,
                        images_upload_url: self.uploadUrl,
                        file_picker_types: 'image',
                        file_picker_callback: (cb) => {
                            const input = document.createElement('input');
                            input.type = 'file';
                            input.accept = 'image/png,image/jpeg,image/jpg,image/gif,image/webp';
                            input.onchange = () => {
                                const file = input.files?.[0];
                                if (!file) return;
                                uploadImageBlob(file, file.name)
                                    .then((url) => cb(url, { alt: file.name }))
                                    .catch((msg) => alert(msg));
                            };
                            input.click();
                        },
                        images_upload_handler: (blobInfo, progress) => uploadImageBlob(blobInfo.blob(), blobInfo.filename(), progress),
                        setup: (editor) => {
                            const pushState = () => {
                                try {
                                    wire.$set(wireProp, editor.getContent(), false);
                                } catch (e) {}
                            };

                            editor.on('init', () => {
                                editor.setContent(initialHtml || '');
                                self.registry[elId] = { wire, wireProp };
                            });

                            editor.on('input change keyup undo redo SetContent ExecCommand ObjectResized NodeChange blur', pushState);
                        },
                    });
                },
                unmount(elId) {
                    delete this.registry[elId];
                    if (typeof window.tinymce !== 'undefined') {
                        const ed = window.tinymce.get(elId);
                        if (ed) {
                            try { ed.remove(); } catch (e) {}
                        }
                    }
                },
                flush(wire) {
                    if (typeof window.tinymce === 'undefined') {
                        return;
                    }
                    Object.keys(this.registry).forEach((elId) => {
                        const entry = this.registry[elId];
                        const ed = window.tinymce.get(elId);
                        if (ed && entry) {
                            try {
                                (wire || entry.wire).$set(entry.wireProp, ed.getContent(), false);
                            } catch (e) {}
                        }
                    });
                },
            };
        }
    </script>

    <div class="qb-shell">
        {{-- ================= STEPPER 3 LANGKAH ================= --}}
        <div class="qb-stepper" role="tablist" aria-label="Tahapan Pembuatan Bank Soal">
            <button type="button"
                    x-on:click="window.CbtTiny?.flush($wire); $wire.goToStep(1)"
                    class="qb-step-btn {{ $currentStep === 1 ? 'is-active' : ($currentStep > 1 ? 'is-done' : '') }}">
                <span class="qb-step-num">{{ $currentStep > 1 ? '✓' : '1' }}</span>
                <div>
                    <div class="qb-step-title">Langkah 1: Identitas Bank Soal</div>
                    <div class="qb-step-sub">Judul, Mata Pelajaran &amp; Tingkat Kelas</div>
                </div>
            </button>

            <button type="button"
                    x-on:click="window.CbtTiny?.flush($wire); $wire.goToStep(2)"
                    class="qb-step-btn {{ $currentStep === 2 ? 'is-active' : ($currentStep > 2 ? 'is-done' : '') }}">
                <span class="qb-step-num">{{ $currentStep > 2 ? '✓' : '2' }}</span>
                <div>
                    <div class="qb-step-title">Langkah 2: Jumlah, Jenis &amp; Bobot</div>
                    <div class="qb-step-sub">PG / Esai / Kombinasi &amp; Nilai Default</div>
                </div>
            </button>

            <button type="button"
                    x-on:click="window.CbtTiny?.flush($wire); $wire.goToStep(3)"
                    class="qb-step-btn {{ $currentStep === 3 ? 'is-active' : '' }}">
                <span class="qb-step-num">3</span>
                <div>
                    <div class="qb-step-title">Langkah 3: Buat Butir Soal</div>
                    <div class="qb-step-sub">
                        @if($totalSlots > 0)
                            Terisi {{ $completedCount }} dari {{ $totalSlots }} soal
                        @else
                            Isi soal satu per satu per nomor
                        @endif
                    </div>
                </div>
            </button>
        </div>

        {{-- ================= LANGKAH 1: IDENTITAS BANK SOAL ================= --}}
        @if($currentStep === 1)
            <div class="qb-card">
                <div class="qb-card-head">
                    <h2 class="qb-card-title">1. Tentukan Identitas &amp; Informasi Bank Soal</h2>
                    <p class="qb-card-desc">
                        Mulai dengan mengisi informasi dasar paket soal Anda. Nama Guru Pembuat (<strong>{{ auth()->user()?->name }}</strong>) tercatat otomatis oleh sistem.
                    </p>
                </div>

                @if($subjects->isEmpty())
                    <div style="margin-bottom: 1rem; padding: 0.85rem 1rem; border-radius: 0.75rem; background: #fffbeb; border: 1px solid #fde68a; color: #92400e; font-size: 0.82rem;">
                        <strong>Mata Pelajaran belum tersedia:</strong> Silakan buka menu <strong>Data Siswa Kelas Saya</strong> lalu klik tombol <strong>Sinkron dari Administrasi Guru</strong> agar mata pelajaran yang Anda ajar otomatis masuk ke sini.
                    </div>
                @endif

                <div class="qb-field">
                    <label for="qb-title" class="qb-label">Judul Bank Soal <span class="qb-req">*</span></label>
                    <input id="qb-title"
                           type="text"
                           wire:model="bankTitle"
                           placeholder="Contoh: Penilaian Harian Bab 1 — Sistem Komputer Kelas VII"
                           class="qb-input">
                    @error('bankTitle') <span class="qb-error">{{ $message }}</span> @enderror
                </div>

                <div class="qb-grid-2">
                    <div class="qb-field">
                        <label for="qb-subject" class="qb-label">Mata Pelajaran <span class="qb-req">*</span></label>
                        <select id="qb-subject" wire:model="subjectId" class="qb-select">
                            <option value="">-- Pilih Mata Pelajaran --</option>
                            @foreach($subjects as $subj)
                                <option value="{{ $subj->id }}">{{ $subj->name }}</option>
                            @endforeach
                        </select>
                        <span class="qb-help">Otomatis disinkronkan dari mata pelajaran Anda di Web Administrasi Guru.</span>
                        @error('subjectId') <span class="qb-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="qb-field">
                        <label for="qb-grade" class="qb-label">Tingkat Kelas <span class="qb-req">*</span></label>
                        <select id="qb-grade" wire:model="grade" class="qb-select">
                            <option value="VII">Kelas VII (Tujuh)</option>
                            <option value="VIII">Kelas VIII (Delapan)</option>
                            <option value="IX">Kelas IX (Sembilan)</option>
                            <option value="Semua Kelas">Semua Tingkat</option>
                        </select>
                        <span class="qb-help">Target jenjang kelas untuk paket soal ini.</span>
                        @error('grade') <span class="qb-error">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="qb-field">
                    <label for="qb-desc" class="qb-label">Keterangan / Kisi-Kisi Singkat (Opsional)</label>
                    <textarea id="qb-desc"
                              wire:model="description"
                              rows="3"
                              placeholder="Contoh: Materi Bab 1–2, perangkat keras & perangkat lunak, atau petunjuk singkat untuk catatan guru..."
                              class="qb-textarea"></textarea>
                    @error('description') <span class="qb-error">{{ $message }}</span> @enderror
                </div>

                <div class="qb-actions-bar">
                    <a href="{{ \App\Filament\Resources\CbtQuestionBanks\CbtQuestionBankResource::getUrl('index') }}"
                       class="qb-btn qb-btn-secondary" style="text-decoration: none;">
                        Batal
                    </a>
                    <button type="button" wire:click="goToStep2" wire:loading.attr="disabled" class="qb-btn qb-btn-primary">
                        <span>Lanjut ke Langkah 2: Jumlah &amp; Jenis Soal &rarr;</span>
                    </button>
                </div>
            </div>
        @endif

        {{-- ================= LANGKAH 2: JUMLAH, JENIS & BOBOT SOAL ================= --}}
        @if($currentStep === 2)
            <div class="qb-card">
                <div class="qb-card-head">
                    <h2 class="qb-card-title">2. Tentukan Jumlah Soal, Jenis Soal &amp; Bobot Nilai</h2>
                    <p class="qb-card-desc">
                        Atur komposisi soal untuk <strong>{{ $bankTitle }}</strong>. Bobot nilai bawaan di bawah ini tetap dapat diubah satuan per nomor soal pada Langkah 3.
                    </p>
                </div>

                <div class="qb-label" style="margin-bottom: 0.5rem;">Pilih Jenis Soal <span class="qb-req">*</span></div>
                <div class="qb-mode-grid">
                    <button type="button"
                            wire:click="setQuestionMode('pilihan_ganda')"
                            class="qb-mode-card {{ $questionMode === 'pilihan_ganda' ? 'is-selected' : '' }}">
                        <div class="qb-mode-title">📋 Pilihan Ganda Semua</div>
                        <div class="qb-mode-desc">Seluruh soal berupa pilihan A, B, C, D (atau E) dengan penilaian skor otomatis.</div>
                    </button>

                    <button type="button"
                            wire:click="setQuestionMode('uraian')"
                            class="qb-mode-card {{ $questionMode === 'uraian' ? 'is-selected' : '' }}">
                        <div class="qb-mode-title">✍️ Esai / Uraian Semua</div>
                        <div class="qb-mode-desc">Siswa mengetikkan jawaban uraian secara langsung di layar ujian.</div>
                    </button>

                    <button type="button"
                            wire:click="setQuestionMode('kombinasi')"
                            class="qb-mode-card {{ $questionMode === 'kombinasi' ? 'is-selected' : '' }}">
                        <div class="qb-mode-title">🧩 Kombinasi (PG + Esai)</div>
                        <div class="qb-mode-desc">Gabungan Pilihan Ganda di nomor awal lalu dilanjutkan soal Esai/Uraian.</div>
                    </button>
                </div>

                @if(in_array($questionMode, ['pilihan_ganda', 'kombinasi'], true))
                    <div style="padding: 1rem; border-radius: 0.85rem; border: 1px solid #e2e8f0; margin-bottom: 1rem;">
                        <div style="font-size: 0.85rem; font-weight: 800; color: #059669; margin-bottom: 0.75rem;">
                            Pengaturan Soal Pilihan Ganda
                        </div>
                        <div class="qb-grid-2">
                            <div class="qb-field" style="margin-bottom: 0;">
                                <label for="qb-pg-count" class="qb-label">Jumlah Soal Pilihan Ganda <span class="qb-req">*</span></label>
                                <input id="qb-pg-count"
                                       type="number"
                                       min="1"
                                       max="100"
                                       wire:model.live="pgCount"
                                       class="qb-input">
                                <div class="qb-presets">
                                    <span class="qb-help">Cepat:</span>
                                    @foreach([10, 20, 30, 40, 50] as $preset)
                                        <button type="button" wire:click="applyPresetCount({{ $preset }})" class="qb-preset-btn">{{ $preset }} Soal</button>
                                    @endforeach
                                </div>
                                @error('pgCount') <span class="qb-error">{{ $message }}</span> @enderror
                            </div>

                            <div class="qb-field" style="margin-bottom: 0;">
                                <label for="qb-pg-weight" class="qb-label">Bobot Nilai Default per Soal PG <span class="qb-req">*</span></label>
                                <input id="qb-pg-weight"
                                       type="number"
                                       step="0.1"
                                       min="0.1"
                                       max="1000"
                                       wire:model.live="pgWeight"
                                       class="qb-input">
                                <span class="qb-help">Bisa bilangan bulat (mis. <code>2</code>, <code>5</code>) atau desimal (mis. <code>2.5</code>). Bisa diubah per soal nanti.</span>
                                @error('pgWeight') <span class="qb-error">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                @endif

                @if(in_array($questionMode, ['uraian', 'kombinasi'], true))
                    <div style="padding: 1rem; border-radius: 0.85rem; border: 1px solid #e2e8f0; margin-bottom: 1rem;">
                        <div style="font-size: 0.85rem; font-weight: 800; color: #0284c7; margin-bottom: 0.75rem;">
                            Pengaturan Soal Esai / Uraian
                        </div>
                        <div class="qb-grid-2">
                            <div class="qb-field" style="margin-bottom: 0;">
                                <label for="qb-essay-count" class="qb-label">Jumlah Soal Esai <span class="qb-req">*</span></label>
                                <input id="qb-essay-count"
                                       type="number"
                                       min="1"
                                       max="100"
                                       wire:model.live="essayCount"
                                       class="qb-input">
                                @if($questionMode === 'uraian')
                                    <div class="qb-presets">
                                        <span class="qb-help">Cepat:</span>
                                        @foreach([5, 10, 15, 20] as $preset)
                                            <button type="button" wire:click="applyPresetCount({{ $preset }})" class="qb-preset-btn">{{ $preset }} Soal</button>
                                        @endforeach
                                    </div>
                                @endif
                                @error('essayCount') <span class="qb-error">{{ $message }}</span> @enderror
                            </div>

                            <div class="qb-field" style="margin-bottom: 0;">
                                <label for="qb-essay-weight" class="qb-label">Bobot Nilai Default per Soal Esai <span class="qb-req">*</span></label>
                                <input id="qb-essay-weight"
                                       type="number"
                                       step="0.1"
                                       min="0.1"
                                       max="1000"
                                       wire:model.live="essayWeight"
                                       class="qb-input">
                                <span class="qb-help">Contoh: 5 soal esai × 20 poin = 100, atau 5 esai × 8 poin = 40 poin.</span>
                                @error('essayWeight') <span class="qb-error">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                @endif

                <div class="qb-summary-box">
                    <div>
                        <div style="font-size: 0.82rem; font-weight: 800; color: #065f46;">
                            Ringkasan Struktur Paket Soal:
                        </div>
                        <div style="font-size: 0.84rem; color: #0f172a; margin-top: 0.2rem;">
                            Total <strong>{{ $plannedTotalQuestions }} Butir Soal</strong>
                            @if($questionMode === 'kombinasi')
                                (No. 1–{{ max(1, (int) $pgCount) }} Pilihan Ganda &amp; No. {{ max(1, (int) $pgCount) + 1 }}–{{ $plannedTotalQuestions }} Esai)
                            @endif
                            &bull; Estimasi Total Bobot: <strong>{{ rtrim(rtrim(number_format($plannedTotalWeight, 2, '.', ''), '0'), '.') }} Poin</strong>
                        </div>
                    </div>

                    <button type="button" wire:click="autoBalanceWeightTo100" class="qb-btn qb-btn-secondary" style="padding: 0.45rem 0.85rem; font-size: 0.76rem;">
                        ⚖️ Hitung Bobot Otomatis = 100
                    </button>
                </div>

                <div class="qb-ai-banner">
                    <div style="flex: 1; min-width: 14rem;">
                        <div style="font-size: 0.85rem; font-weight: 800; color: #312e81;">
                            ✨ Ingin Lebih Cepat? Buat Draf Soal Otomatis dengan AI
                        </div>
                        <div class="qb-help" style="margin-top: 0.18rem;">
                            @if($aiQuota['ready'])
                                AI akan menyusun soal &amp; kunci jawaban dari topik, Modul Ajar PINTAR, atau PDF Anda.
                                Kuota hari ini: <strong>{{ $aiQuota['remaining_today'] }} / {{ $aiQuota['daily_limit'] }}</strong> tersisa.
                            @else
                                Fitur AI belum diaktifkan oleh Admin Sekolah. Anda tetap dapat menyusun soal secara manual seperti biasa.
                            @endif
                        </div>
                    </div>

                    @if($aiQuota['ready'])
                        <button type="button"
                                wire:click="openAiModal('generate_bank')"
                                wire:loading.attr="disabled"
                                @disabled($aiQuota['remaining_today'] <= 0)
                                class="qb-btn qb-btn-ai">
                            ✨ Generate Soal Otomatis (AI)
                        </button>
                    @endif
                </div>

                <div class="qb-actions-bar">
                    <button type="button" wire:click="goToStep(1)" class="qb-btn qb-btn-secondary">
                        &larr; Kembali ke Langkah 1
                    </button>
                    <button type="button" wire:click="initializeQuestionsAndGoToStep3" wire:loading.attr="disabled" class="qb-btn qb-btn-primary">
                        <span wire:loading.remove wire:target="initializeQuestionsAndGoToStep3">Mulai Buat Soal Manual (Langkah 3) &rarr;</span>
                        <span wire:loading wire:target="initializeQuestionsAndGoToStep3">Menyiapkan Nomor Soal...</span>
                    </button>
                </div>
            </div>
        @endif

        {{-- ================= LANGKAH 3: EDITOR 1 SOAL (TINYMCE WORD) + PETA TOMBOL ANGKA ================= --}}
        @if($currentStep === 3)
            <div class="qb-step3-layout">
                {{-- KOLOM KIRI: EDITOR 1 SOAL AKTIF --}}
                <div class="qb-card">
                    <div class="qb-card-head" style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 0.75rem;">
                        <div>
                            <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 0.5rem;">
                                <span class="qb-pill-info" style="font-size: 0.82rem;">
                                    Soal Nomor {{ $activeQuestionIndex + 1 }} dari {{ $totalSlots }}
                                </span>
                                <span style="font-size: 0.75rem; color: #64748b; font-weight: 600;">
                                    {{ $bankTitle }}
                                </span>
                            </div>
                            <p class="qb-card-desc">
                                Ketik pertanyaan &amp; jawaban dengan format layaknya Microsoft Word. Progres otomatis tersimpan saat berpindah nomor.
                            </p>
                        </div>

                        <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 0.45rem;">
                            @if($aiQuota['ready'] && $aiQuota['remaining_today'] > 0)
                                <button type="button"
                                        x-on:click="window.CbtTiny?.flush($wire); $wire.openAiModal('regenerate_single')"
                                        class="qb-btn qb-btn-ai-soft"
                                        title="Buat ulang pertanyaan &amp; opsi nomor ini menggunakan AI">
                                    ✨ Buat Ulang No. {{ $activeQuestionIndex + 1 }} (AI)
                                </button>
                            @endif

                            @if($totalSlots > 1)
                                <button type="button"
                                        x-on:click="window.CbtTiny?.flush($wire)"
                                        wire:click="deleteCurrentQuestion"
                                        wire:confirm="Hapus Soal Nomor {{ $activeQuestionIndex + 1 }}? Urutan nomor soal berikutnya akan otomatis dirapikan."
                                        class="qb-btn qb-btn-danger-soft">
                                    🗑️ Hapus No. {{ $activeQuestionIndex + 1 }}
                                </button>
                            @endif
                        </div>
                    </div>

                    <div class="qb-grid-2">
                        <div class="qb-field">
                            <label for="qb-q-type" class="qb-label">Jenis Soal Nomor {{ $activeQuestionIndex + 1 }}</label>
                            <select id="qb-q-type"
                                    x-on:change="window.CbtTiny?.flush($wire)"
                                    wire:model.live="activeQuestionType"
                                    class="qb-select">
                                <option value="pilihan_ganda">Pilihan Ganda (A, B, C, D / E)</option>
                                <option value="uraian">Esai / Uraian (Siswa Ketik Jawaban)</option>
                            </select>
                        </div>

                        <div class="qb-field">
                            <label for="qb-q-weight" class="qb-label">Bobot Poin Soal Nomor {{ $activeQuestionIndex + 1 }} <span class="qb-req">*</span></label>
                            <input id="qb-q-weight"
                                   type="number"
                                   step="0.1"
                                   min="0.1"
                                   max="1000"
                                   wire:model.live="activeScoreWeight"
                                   class="qb-input">
                            <span class="qb-help">Bisa diubah khusus untuk soal ini. Total bobot paket saat ini: <strong>{{ rtrim(rtrim(number_format($currentTotalWeight, 2, '.', ''), '0'), '.') }} poin</strong>.</span>
                            @error('activeScoreWeight') <span class="qb-error">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    {{-- EDITOR PERTANYAAN SOAL (TINYMCE BERGAYA MS WORD) --}}
                    @php
                        $qEditorId = 'cbt-tiny-q-' . ($activeQuestionId ?? 'new') . '-r' . $editorRevision;
                    @endphp
                    <div class="qb-field">
                        <label for="{{ $qEditorId }}" class="qb-label">Teks Pertanyaan Soal <span class="qb-req">*</span></label>
                        <div class="qb-tiny-wrap"
                             wire:key="tiny-wrap-q-{{ $activeQuestionId }}-{{ $editorRevision }}"
                             wire:ignore
                             x-data="{
                                 elId: @js($qEditorId),
                                 initial: @js($activeQuestionText),
                                 init() {
                                     this.$nextTick(() => window.CbtTiny?.mount(this.elId, $wire, 'activeQuestionText', this.initial, 'question'));
                                 },
                                 destroy() {
                                     window.CbtTiny?.unmount(this.elId);
                                 }
                             }">
                            <textarea id="{{ $qEditorId }}"
                                      rows="6"
                                      placeholder="Tuliskan bunyi pertanyaan untuk Soal Nomor {{ $activeQuestionIndex + 1 }} di sini..."
                                      class="qb-textarea">{{ $activeQuestionText }}</textarea>
                        </div>
                        <span class="qb-help">
                            Mendukung format MS Word: tebal, miring, pangkat (x<sup>2</sup>), indeks (H<sub>2</sub>O), simbol Matematika/IPA, daftar, tabel, tulisan Arab (RTL), serta sisip atau tempel gambar langsung (<code>Ctrl + V</code>).
                        </span>
                    </div>

                    {{-- Opsi 1: Tampilkan lampiran gambar lama hanya bila soal eksisting sudah memiliki question_image --}}
                    @if($activeQuestionImage)
                        <div class="qb-field">
                            <label class="qb-label">Gambar Lampiran Soal Sebelumnya</label>
                            <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 0.85rem; padding: 0.75rem; border-radius: 0.75rem; border: 1px solid #cbd5e1;">
                                <img src="{{ asset('storage/' . $activeQuestionImage) }}"
                                     alt="Gambar Soal"
                                     style="max-height: 120px; border-radius: 0.5rem; object-fit: contain;">
                                <button type="button"
                                        x-on:click="window.CbtTiny?.flush($wire); $wire.removeQuestionImage()"
                                        class="qb-btn qb-btn-danger-soft">
                                    Hapus Gambar Lampiran
                                </button>
                            </div>
                        </div>
                    @endif

                    {{-- EDITOR PILIHAN JAWABAN A-E (TINYMCE RINGKAS BERGAYA MS WORD) --}}
                    @if($activeQuestionType === 'pilihan_ganda')
                        <div class="qb-field" style="margin-top: 1.25rem;">
                            <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 0.5rem; margin-bottom: 0.35rem;">
                                <label class="qb-label">Pilihan Jawaban &amp; Kunci Benar <span class="qb-req">*</span></label>
                                @if(count($activeOptions) < 5)
                                    <button type="button"
                                            x-on:click="window.CbtTiny?.flush($wire); $wire.addOption()"
                                            class="qb-preset-btn">
                                        + Tambah Opsi {{ ['A', 'B', 'C', 'D', 'E'][count($activeOptions)] ?? 'E' }}
                                    </button>
                                @endif
                            </div>

                            <div class="qb-opt-list">
                                @foreach($activeOptions as $optIdx => $opt)
                                    @php
                                        $optEditorId = 'cbt-tiny-opt-' . ($activeQuestionId ?? 'new') . '-' . $optIdx . '-r' . $editorRevision;
                                    @endphp
                                    <div class="qb-opt-card {{ !empty($opt['is_correct']) ? 'is-correct' : '' }}" wire:key="opt-card-{{ $activeQuestionId }}-{{ $optIdx }}-{{ $editorRevision }}">
                                        <div class="qb-opt-header">
                                            <div style="display: inline-flex; align-items: center; gap: 0.5rem;">
                                                <span class="qb-opt-letter">{{ $opt['label'] }}</span>
                                                <span class="qb-label" style="font-size: 0.8rem;">
                                                    Pilihan Jawaban {{ $opt['label'] }}
                                                </span>
                                            </div>

                                            <div style="display: inline-flex; align-items: center; gap: 0.4rem;">
                                                <button type="button"
                                                        x-on:click="window.CbtTiny?.flush($wire); $wire.setCorrectOption({{ $optIdx }})"
                                                        class="qb-key-btn {{ !empty($opt['is_correct']) ? 'is-correct' : '' }}">
                                                    {{ !empty($opt['is_correct']) ? '✓ Kunci Benar' : 'Jadikan Kunci' }}
                                                </button>

                                                @if(count($activeOptions) > 2 && $optIdx >= 4)
                                                    <button type="button"
                                                            x-on:click="window.CbtTiny?.flush($wire); $wire.removeOption({{ $optIdx }})"
                                                            class="qb-btn qb-btn-danger-soft"
                                                            title="Hapus Opsi {{ $opt['label'] }}">
                                                        ✕
                                                    </button>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="qb-tiny-wrap"
                                             wire:key="tiny-wrap-opt-{{ $activeQuestionId }}-{{ $optIdx }}-{{ $editorRevision }}"
                                             wire:ignore
                                             x-data="{
                                                 elId: @js($optEditorId),
                                                 prop: @js('activeOptions.' . $optIdx . '.text'),
                                                 initial: @js($opt['text'] ?? ''),
                                                 init() {
                                                     this.$nextTick(() => window.CbtTiny?.mount(this.elId, $wire, this.prop, this.initial, 'option'));
                                                 },
                                                 destroy() {
                                                     window.CbtTiny?.unmount(this.elId);
                                                 }
                                             }">
                                            <textarea id="{{ $optEditorId }}"
                                                      rows="2"
                                                      placeholder="Tuliskan teks atau sisipkan gambar untuk pilihan {{ $opt['label'] }}..."
                                                      class="qb-textarea">{{ $opt['text'] ?? '' }}</textarea>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <span class="qb-help" style="margin-top: 0.35rem;">
                                Klik tombol <strong>Jadikan Kunci</strong> pada tepat 1 jawaban benar (tombol berubah hijau bertanda <strong>✓ Kunci Benar</strong>). Tiap opsi mendukung pangkat, indeks, simbol, Arab (RTL), dan sisip/paste gambar.
                            </span>
                        </div>
                    @else
                        <div style="padding: 1rem; border-radius: 0.75rem; background: #eff6ff; border: 1px solid #bfdbfe; color: #1e40af; font-size: 0.82rem; line-height: 1.55;">
                            <strong>✍️ Soal Tipe Esai / Uraian:</strong> Siswa akan mengetikkan jawaban uraian secara langsung pada lembar CBT. Tidak perlu mengisi pilihan ganda A–D.
                        </div>
                    @endif

                    {{-- NAVIGASI BAWAH ANTAR NOMOR SOAL --}}
                    <div class="qb-actions-bar">
                        <button type="button"
                                x-on:click="window.CbtTiny?.flush($wire); $wire.saveAndPrevQuestion()"
                                wire:loading.attr="disabled"
                                @disabled($activeQuestionIndex === 0)
                                class="qb-btn qb-btn-secondary">
                            &larr; Soal Sebelumnya
                        </button>

                        <div style="display: flex; flex-wrap: wrap; gap: 0.5rem;">
                            <button type="button"
                                    x-on:click="window.CbtTiny?.flush($wire); $wire.saveCurrentQuestion()"
                                    wire:loading.attr="disabled"
                                    class="qb-btn qb-btn-secondary">
                                💾 Simpan No. {{ $activeQuestionIndex + 1 }}
                            </button>

                            @if($activeQuestionIndex + 1 < $totalSlots)
                                <button type="button"
                                        x-on:click="window.CbtTiny?.flush($wire); $wire.saveAndNextQuestion()"
                                        wire:loading.attr="disabled"
                                        class="qb-btn qb-btn-primary">
                                    Simpan &amp; Lanjut ke No. {{ $activeQuestionIndex + 2 }} &rarr;
                                </button>
                            @else
                                <button type="button"
                                        x-on:click="window.CbtTiny?.flush($wire); $wire.attemptFinishWizard()"
                                        wire:loading.attr="disabled"
                                        class="qb-btn qb-btn-primary">
                                    ✓ Simpan &amp; Selesai
                                </button>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- KOLOM KANAN: PETA TOMBOL ANGKA NOMOR SOAL --}}
                <div class="qb-card qb-map-sidebar">
                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 0.5rem;">
                        <h3 class="qb-card-title" style="font-size: 0.95rem;">Peta Nomor Soal</h3>
                        <span class="qb-pill-info">{{ $completedCount }}/{{ $totalSlots }} Lengkap</span>
                    </div>
                    <p class="qb-card-desc" style="font-size: 0.75rem;">
                        Klik angka untuk langsung berpindah nomor (soal saat ini otomatis tersimpan).
                    </p>

                    <div class="qb-num-grid" role="navigation" aria-label="Peta Nomor Soal">
                        @foreach($questionMap as $idx => $item)
                            <button type="button"
                                    x-on:click="window.CbtTiny?.flush($wire); $wire.selectQuestion({{ $idx }})"
                                    wire:key="map-num-{{ $item['id'] }}"
                                    title="Soal No. {{ $item['number'] }} ({{ $item['type'] === 'uraian' ? 'Esai' : 'Pilihan Ganda' }}, Bobot {{ $item['score_weight'] }})"
                                    class="qb-num-btn status-{{ $item['status'] }} {{ $idx === $activeQuestionIndex ? 'is-current' : '' }}">
                                <span>{{ $item['number'] }}</span>
                                <span class="qb-num-badge-type">{{ $item['type'] === 'uraian' ? 'E' : 'PG' }}</span>
                            </button>
                        @endforeach
                    </div>

                    <div class="qb-legend">
                        <span class="qb-legend-item"><span class="qb-dot" style="background: #059669;"></span> Sedang Dibuka</span>
                        <span class="qb-legend-item"><span class="qb-dot" style="background: #22c55e;"></span> Lengkap</span>
                        <span class="qb-legend-item"><span class="qb-dot" style="background: #eab308;"></span> Belum Lengkap</span>
                        <span class="qb-legend-item"><span class="qb-dot" style="background: #cbd5e1;"></span> Kosong</span>
                    </div>

                    <div class="qb-weight-box">
                        <span style="font-weight: 600;">Total Bobot Paket:</span>
                        <strong style="color: #059669;">{{ rtrim(rtrim(number_format($currentTotalWeight, 2, '.', ''), '0'), '.') }} Poin</strong>
                    </div>

                    <div style="display: flex; flex-direction: column; gap: 0.5rem; margin-top: 0.85rem;">
                        @if($aiQuota['ready'] && $emptySlotCount > 0)
                            <button type="button"
                                    x-on:click="window.CbtTiny?.flush($wire); $wire.openAiModal('fill_empty')"
                                    @disabled($aiQuota['remaining_today'] <= 0)
                                    class="qb-btn qb-btn-ai"
                                    style="width: 100%; padding: 0.52rem 0.75rem; font-size: 0.78rem;">
                                ✨ Isi {{ $emptySlotCount }} Slot Kosong (AI)
                            </button>
                        @endif
                        <button type="button"
                                x-on:click="window.CbtTiny?.flush($wire); $wire.addQuestionSlot()"
                                class="qb-btn qb-btn-secondary"
                                style="width: 100%; padding: 0.5rem 0.75rem; font-size: 0.78rem;">
                            + Tambah 1 Nomor Soal
                        </button>
                        <button type="button"
                                x-on:click="window.CbtTiny?.flush($wire); $wire.attemptFinishWizard()"
                                class="qb-btn qb-btn-primary"
                                style="width: 100%; padding: 0.55rem 0.75rem; font-size: 0.82rem;">
                            ✓ Simpan &amp; Selesai
                        </button>
                    </div>
                </div>
            </div>

            {{-- BANNER KONFIRMASI JIKA MASIH ADA SOAL BELUM LENGKAP --}}
            @if($showIncompleteWarning)
                <div class="qb-card" style="border-color: #f59e0b; background: #fffbeb;">
                    <div style="font-weight: 800; color: #92400e; font-size: 0.95rem; margin-bottom: 0.35rem;">
                        ⚠️ Masih Ada {{ count($incompleteNumbers) }} Nomor Soal yang Belum Lengkap
                    </div>
                    <p style="font-size: 0.82rem; color: #78350f; margin: 0 0 0.85rem; line-height: 1.55;">
                        Nomor berikut masih kosong atau belum memilih kunci jawaban benar:
                        <strong>No. {{ implode(', ', $incompleteNumbers) }}</strong>.
                        Anda dapat melengkapinya sekarang, atau menyimpannya sebagai <em>Draft</em> untuk dilanjutkan lain waktu (soal kosong tidak akan muncul ke siswa).
                    </p>
                    <div style="display: flex; flex-wrap: wrap; gap: 0.6rem;">
                        <button type="button" wire:click="dismissIncompleteWarning" class="qb-btn qb-btn-primary">
                            Lengkapi Soal No. {{ $incompleteNumbers[0] ?? 1 }} Sekarang
                        </button>
                        <button type="button" wire:click="confirmSaveDraftAndExit" class="qb-btn qb-btn-secondary">
                            Tetap Simpan sebagai Draft &amp; Keluar
                        </button>
                    </div>
                </div>
            @endif
        @endif

        {{-- ================= MODAL GENERATOR SOAL OTOMATIS DENGAN AI ================= --}}
        @if($showAiModal)
            @php
                $modalTitle = match ($aiActionMode) {
                    'fill_empty' => "✨ Isi {$emptySlotCount} Slot Soal Kosong dengan AI",
                    'regenerate_single' => '✨ Buat Ulang Soal Nomor ' . ($activeQuestionIndex + 1) . ' dengan AI',
                    default => '✨ Generate Paket Soal Otomatis dengan AI',
                };
                $modalTargetSummary = match ($aiActionMode) {
                    'fill_empty' => "AI akan melengkapi hingga {$emptySlotCount} nomor soal yang masih kosong tanpa mengubah soal yang sudah Anda tulis.",
                    'regenerate_single' => 'AI akan membuat 1 soal baru bertipe ' . ($activeQuestionType === 'uraian' ? 'Esai/Uraian' : 'Pilihan Ganda') . ' untuk menggantikan Soal Nomor ' . ($activeQuestionIndex + 1) . '.',
                    default => "AI akan menyusun soal sesuai struktur Langkah 2 ({$plannedTotalQuestions} butir untuk {$bankTitle}, Kelas {$grade}) lalu membawa Anda ke Langkah 3 untuk ditinjau.",
                };
                $showOptionCountField = match ($aiActionMode) {
                    'regenerate_single' => $activeQuestionType === 'pilihan_ganda',
                    default => in_array($questionMode, ['pilihan_ganda', 'kombinasi'], true),
                };
            @endphp

            <div class="qb-ai-backdrop" role="dialog" aria-modal="true" aria-labelledby="qb-ai-modal-title">
                <div class="qb-ai-modal">
                    <div style="display: flex; align-items: flex-start; justify-content: space-between; gap: 0.75rem; border-bottom: 1px solid #e2e8f0; padding-bottom: 0.85rem; margin-bottom: 1rem;">
                        <div>
                            <h3 id="qb-ai-modal-title" class="qb-card-title" style="font-size: 1.05rem;">{{ $modalTitle }}</h3>
                            <p class="qb-card-desc" style="margin-top: 0.25rem;">{{ $modalTargetSummary }}</p>
                        </div>
                        <button type="button" wire:click="closeAiModal" class="qb-btn qb-btn-secondary" style="padding: 0.35rem 0.65rem; font-size: 0.8rem;" aria-label="Tutup">
                            ✕
                        </button>
                    </div>

                    <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 0.5rem; margin-bottom: 1rem; padding: 0.6rem 0.85rem; border-radius: 0.7rem; background: #f8fafc; border: 1px solid #e2e8f0; font-size: 0.76rem; color: #475569;">
                        <span>Mesin AI: <strong>{{ $aiQuota['provider_label'] }}</strong> (<code>{{ $aiQuota['model'] }}</code>)</span>
                        <span>Sisa Kuota Hari Ini: <strong style="color: #059669;">{{ $aiQuota['remaining_today'] }} / {{ $aiQuota['daily_limit'] }}</strong></span>
                    </div>

                    {{-- PILIH SUMBER BAHAN SOAL --}}
                    <div class="qb-label" style="margin-bottom: 0.45rem;">1. Pilih Sumber Bahan Materi</div>
                    <div class="qb-ai-source-grid">
                        <button type="button"
                                wire:click="setAiSourceType('topic')"
                                class="qb-ai-source-btn {{ $aiSourceType === 'topic' ? 'is-active' : '' }}">
                            <div style="font-size: 0.82rem; font-weight: 800; color: inherit;">📝 Topik / Teks Materi</div>
                            <div class="qb-help">Ketik topik, CP/TP, kisi-kisi, atau tempel ringkasan bab.</div>
                        </button>

                        <button type="button"
                                wire:click="setAiSourceType('pintar_material')"
                                class="qb-ai-source-btn {{ $aiSourceType === 'pintar_material' ? 'is-active' : '' }}">
                            <div style="font-size: 0.82rem; font-weight: 800; color: inherit;">📚 Modul Ajar PINTAR</div>
                            <div class="qb-help">Ambil langsung dari materi &amp; PDF yang ada di PINTAR.</div>
                        </button>

                        <button type="button"
                                wire:click="setAiSourceType('uploaded_file')"
                                class="qb-ai-source-btn {{ $aiSourceType === 'uploaded_file' ? 'is-active' : '' }}">
                            <div style="font-size: 0.82rem; font-weight: 800; color: inherit;">📄 Unggah PDF / TXT</div>
                            <div class="qb-help">Unggah berkas modul/ringkasan (maks. 10 MB).</div>
                        </button>
                    </div>

                    @if($aiSourceType === 'topic')
                        <div class="qb-field">
                            <label for="ai-topic-prompt" class="qb-label">Topik, Kisi-Kisi, atau Ringkasan Materi <span class="qb-req">*</span></label>
                            <textarea id="ai-topic-prompt"
                                      wire:model="aiTopicPrompt"
                                      rows="4"
                                      class="qb-textarea"
                                      placeholder="Contoh: Bab 2 Sistem Pencernaan Manusia kelas VIII — organ pencernaan, enzim lambung & usus halus, serta gangguan pencernaan..."></textarea>
                            @error('aiTopicPrompt') <span class="qb-error">{{ $message }}</span> @enderror
                        </div>
                    @elseif($aiSourceType === 'pintar_material')
                        <div class="qb-field">
                            <label for="ai-pintar-id" class="qb-label">Pilih Modul Ajar dari PINTAR <span class="qb-req">*</span></label>
                            <select id="ai-pintar-id" wire:model="aiPintarMaterialId" class="qb-select">
                                <option value="">-- Pilih Modul Ajar PINTAR --</option>
                                @foreach($pintarMaterials as $mat)
                                    <option value="{{ $mat->id }}">
                                        {{ $mat->title }} ({{ $mat->subject }} - Kelas {{ $mat->grade }}){{ $mat->pdf_file ? ' [Ada PDF]' : '' }}
                                    </option>
                                @endforeach
                            </select>
                            <span class="qb-help">
                                @if($aiQuota['supports_pdf'])
                                    AI akan membaca deskripsi sekaligus isi berkas PDF modul yang dipilih secara langsung.
                                @else
                                    Provider aktif hanya membaca ringkasan teks modul (aktifkan Google Gemini untuk membaca isi PDF penuh).
                                @endif
                            </span>
                            @error('aiPintarMaterialId') <span class="qb-error">{{ $message }}</span> @enderror
                        </div>

                        <div class="qb-field">
                            <label for="ai-pintar-focus" class="qb-label">Fokus Bagian Materi (Opsional)</label>
                            <input id="ai-pintar-focus"
                                   type="text"
                                   wire:model="aiTopicPrompt"
                                   class="qb-input"
                                   placeholder="Contoh: Fokus pada Sub-bab B dan latihan studi kasus...">
                        </div>
                    @else
                        <div class="qb-field">
                            <label for="ai-upload-file" class="qb-label">Unggah File Materi (.PDF atau .TXT, maks. 10 MB) <span class="qb-req">*</span></label>
                            <input id="ai-upload-file"
                                   type="file"
                                   wire:model="aiUploadedFile"
                                   accept=".pdf,.txt"
                                   class="qb-input">
                            <span class="qb-help">
                                @if($aiQuota['supports_pdf'])
                                    Mendukung file PDF buku/modul ajar dan file teks (.txt). File hanya dipakai sementara saat generate.
                                @else
                                    Provider saat ini mendukung file .TXT (untuk membaca PDF langsung, minta Admin memakai Google Gemini).
                                @endif
                            </span>
                            <div wire:loading wire:target="aiUploadedFile" class="qb-help" style="color: #4f46e5; font-weight: 700;">
                                Mengunggah file sementara...
                            </div>
                            @error('aiUploadedFile') <span class="qb-error">{{ $message }}</span> @enderror
                        </div>

                        <div class="qb-field">
                            <label for="ai-upload-focus" class="qb-label">Catatan Fokus dari Dokumen (Opsional)</label>
                            <input id="ai-upload-focus"
                                   type="text"
                                   wire:model="aiTopicPrompt"
                                   class="qb-input"
                                   placeholder="Contoh: Buat soal dari halaman materi utama saja, hindari daftar pustaka...">
                        </div>
                    @endif

                    {{-- PENGATURAN KUALITAS & LEVEL KOGNITIF --}}
                    <div class="qb-grid-2">
                        <div class="qb-field">
                            <label for="ai-difficulty" class="qb-label">2. Tingkat Kesulitan / Level Kognitif</label>
                            <select id="ai-difficulty" wire:model="aiDifficulty" class="qb-select">
                                <option value="campuran">Campuran Proporsional (Disarankan)</option>
                                <option value="mudah">Mudah (C1–C2 / Pemahaman Dasar)</option>
                                <option value="sedang">Sedang (C3 / Penerapan)</option>
                                <option value="sulit_hots">Sulit / HOTS (C4–C6 / Penalaran &amp; Analisis)</option>
                            </select>
                        </div>

                        @if($showOptionCountField)
                            <div class="qb-field">
                                <label for="ai-opt-count" class="qb-label">Jumlah Pilihan Jawaban PG</label>
                                <select id="ai-opt-count" wire:model="aiOptionCount" class="qb-select">
                                    <option value="4">4 Pilihan (A, B, C, D) — Standar SMP</option>
                                    <option value="5">5 Pilihan (A, B, C, D, E)</option>
                                </select>
                            </div>
                        @endif
                    </div>

                    <div class="qb-field">
                        <label for="ai-extra" class="qb-label">Arahan Tambahan (Opsional)</label>
                        <input id="ai-extra"
                               type="text"
                               wire:model="aiExtraInstruction"
                               class="qb-input"
                               placeholder="Contoh: Gunakan soal cerita kontekstual sehari-hari, atau buat kalimat singkat &amp; mudah dipahami...">
                    </div>

                    @if($aiErrorMessage)
                        <div style="padding: 0.8rem 0.95rem; border-radius: 0.75rem; background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; font-size: 0.8rem; line-height: 1.5; margin-bottom: 0.75rem;">
                            <strong>Generate Gagal:</strong> {{ $aiErrorMessage }}
                        </div>
                    @endif

                    <div wire:loading wire:target="runAiGeneration" class="qb-ai-loading-box">
                        ⏳ AI sedang menyusun soal &amp; kunci jawaban secara terstruktur... Mohon tunggu sekitar 10–40 detik dan jangan tutup halaman ini.
                    </div>

                    <div class="qb-actions-bar" style="margin-top: 1rem;">
                        <button type="button" wire:click="closeAiModal" wire:loading.attr="disabled" wire:target="runAiGeneration" class="qb-btn qb-btn-secondary">
                            Batal
                        </button>
                        <button type="button" wire:click="runAiGeneration" wire:loading.attr="disabled" wire:target="runAiGeneration,aiUploadedFile" class="qb-btn qb-btn-ai">
                            <span wire:loading.remove wire:target="runAiGeneration">✨ Mulai Generate Soal dengan AI</span>
                            <span wire:loading wire:target="runAiGeneration">Sedang Menyusun Soal...</span>
                        </button>
                    </div>
                </div>
            </div>
        @endif
    </div>
</x-filament-panels::page>
