<x-filament-panels::page>
    <style>
        .fi-backup-wrapper {
            display: flex;
            flex-direction: column;
            gap: 2.25rem !important;
        }
        .fi-backup-section {
            margin-bottom: 2.25rem !important;
        }
        .fi-backup-section:last-child {
            margin-bottom: 0 !important;
        }
        .fi-backup-icon {
            width: 20px !important;
            height: 20px !important;
            min-width: 20px !important;
            max-width: 20px !important;
            display: inline-block !important;
        }
        .fi-backup-icon-lg {
            width: 38px !important;
            height: 38px !important;
            min-width: 38px !important;
            max-width: 38px !important;
            display: inline-block !important;
        }

        /* Alert Warning Box */
        .fi-backup-alert {
            display: flex;
            align-items: flex-start;
            gap: 0.875rem;
            padding: 1rem 1.25rem;
            background-color: #fffbeb;
            border: 1px solid #fcd34d;
            border-left: 4px solid #f59e0b;
            border-radius: 0.5rem;
            color: #78350f;
            font-size: 0.875rem;
            line-height: 1.5;
            margin-bottom: 1.5rem;
        }
        :is(.dark) .fi-backup-alert {
            background-color: rgba(120, 53, 15, 0.25);
            border-color: rgba(245, 158, 11, 0.35);
            border-left-color: #f59e0b;
            color: #fef3c7;
        }
        .fi-backup-alert-icon {
            flex-shrink: 0;
            color: #d97706;
            margin-top: 0.125rem;
        }
        :is(.dark) .fi-backup-alert-icon {
            color: #fbbf24;
        }
        .fi-backup-alert-content strong {
            font-weight: 700;
        }

        /* Dropzone Styling */
        .fi-backup-dropzone {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2.5rem 1.5rem;
            border: 2px dashed #94a3b8;
            border-radius: 0.75rem;
            background-color: #f8fafc;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s ease-in-out;
            position: relative;
            user-select: none;
        }
        :is(.dark) .fi-backup-dropzone {
            border-color: #475569;
            background-color: rgba(15, 23, 42, 0.5);
        }
        .fi-backup-dropzone:hover {
            border-color: #0e7490;
            background-color: #f0fdfa;
        }
        :is(.dark) .fi-backup-dropzone:hover {
            border-color: #06b6d4;
            background-color: rgba(14, 116, 144, 0.15);
        }
        .fi-backup-dropzone.is-dragging {
            border-color: #0e7490 !important;
            border-style: solid !important;
            border-width: 2px !important;
            background-color: #ecfeff !important;
            box-shadow: 0 0 0 4px rgba(14, 116, 144, 0.2) !important;
            transform: scale(1.01);
        }
        :is(.dark) .fi-backup-dropzone.is-dragging {
            border-color: #22d3ee !important;
            background-color: rgba(6, 182, 212, 0.2) !important;
            box-shadow: 0 0 0 4px rgba(6, 182, 212, 0.3) !important;
        }

        .fi-backup-dropzone-icon {
            width: 58px;
            height: 58px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background-color: #e0f2fe;
            color: #0284c7;
            margin-bottom: 1rem;
            transition: transform 0.2s ease, background-color 0.2s ease, color 0.2s ease;
        }
        :is(.dark) .fi-backup-dropzone-icon {
            background-color: rgba(14, 116, 144, 0.25);
            color: #38bdf8;
        }
        .fi-backup-dropzone:hover .fi-backup-dropzone-icon {
            transform: translateY(-2px);
        }
        .fi-backup-dropzone.is-dragging .fi-backup-dropzone-icon {
            background-color: #0e7490 !important;
            color: #ffffff !important;
            transform: scale(1.1);
        }
        :is(.dark) .fi-backup-dropzone.is-dragging .fi-backup-dropzone-icon {
            background-color: #06b6d4 !important;
            color: #0f172a !important;
        }

        .fi-backup-dropzone-title {
            font-size: 1rem;
            font-weight: 600;
            color: #0f172a;
            margin-bottom: 0.35rem;
        }
        :is(.dark) .fi-backup-dropzone-title {
            color: #f8fafc;
        }
        .fi-backup-dropzone-desc {
            font-size: 0.8125rem;
            color: #64748b;
            margin-bottom: 1.25rem;
            max-width: 440px;
            line-height: 1.5;
        }
        :is(.dark) .fi-backup-dropzone-desc {
            color: #94a3b8;
        }

        .fi-backup-badge {
            display: inline-block;
            padding: 0.15rem 0.45rem;
            border-radius: 0.25rem;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 0.75rem;
            font-weight: 600;
            background-color: #e2e8f0;
            color: #334155;
        }
        :is(.dark) .fi-backup-badge {
            background-color: #334155;
            color: #cbd5e1;
        }

        /* File Card Info */
        .fi-backup-file-card {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            padding: 1.25rem;
            border-radius: 0.75rem;
            border: 1px solid #bae6fd;
            background-color: #f0f9ff;
        }
        @media (min-width: 640px) {
            .fi-backup-file-card {
                flex-direction: row;
                align-items: center;
                justify-content: space-between;
            }
        }
        :is(.dark) .fi-backup-file-card {
            border-color: rgba(14, 116, 144, 0.4);
            background-color: rgba(14, 116, 144, 0.12);
        }
        .fi-backup-file-info {
            display: flex;
            align-items: center;
            gap: 0.875rem;
        }
        .fi-backup-file-icon {
            width: 44px;
            height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 0.5rem;
            background-color: #0e7490;
            color: #ffffff;
            flex-shrink: 0;
        }
        .fi-backup-file-name {
            font-weight: 600;
            font-size: 0.875rem;
            color: #0f172a;
            word-break: break-all;
        }
        :is(.dark) .fi-backup-file-name {
            color: #f8fafc;
        }
        .fi-backup-file-meta {
            font-size: 0.75rem;
            color: #64748b;
            margin-top: 0.15rem;
        }
        :is(.dark) .fi-backup-file-meta {
            color: #94a3b8;
        }
        .fi-backup-file-actions {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            width: 100%;
        }
        @media (min-width: 640px) {
            .fi-backup-file-actions {
                width: auto;
                flex-shrink: 0;
            }
        }
        .fi-backup-upload-status {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.8125rem;
            color: #0e7490;
            font-weight: 500;
            margin-top: 0.75rem;
        }
        :is(.dark) .fi-backup-upload-status {
            color: #22d3ee;
        }

        /* Server Backups Table Styling */
        .fi-backup-table-container {
            overflow-x: auto;
            border-radius: 0.5rem;
            border: 1px solid #e2e8f0;
        }
        :is(.dark) .fi-backup-table-container {
            border-color: #334155;
        }
        .fi-backup-table {
            width: 100%;
            text-align: left;
            font-size: 0.875rem;
            border-collapse: collapse;
        }
        .fi-backup-table th {
            padding: 0.75rem 1.25rem;
            background-color: #f8fafc;
            color: #64748b;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border-bottom: 1px solid #e2e8f0;
        }
        :is(.dark) .fi-backup-table th {
            background-color: rgba(30, 41, 59, 0.6);
            color: #94a3b8;
            border-bottom-color: #334155;
        }
        .fi-backup-table td {
            padding: 0.875rem 1.25rem;
            border-bottom: 1px solid #f1f5f9;
        }
        :is(.dark) .fi-backup-table td {
            border-bottom-color: #1e293b;
        }
        .fi-backup-table tr:last-child td {
            border-bottom: none;
        }
        .fi-backup-table tr:hover td {
            background-color: #f8fafc;
        }
        :is(.dark) .fi-backup-table tr:hover td {
            background-color: rgba(30, 41, 59, 0.4);
        }
    </style>

    <div class="fi-backup-wrapper">
        <!-- Section 1: Buat Backup Baru (Grid 2 Kolom) -->
        <div class="fi-backup-section">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Card 1: Backup Database -->
                <x-filament::section
                    icon="heroicon-o-circle-stack"
                    icon-color="primary"
                >
                    <x-slot name="heading">
                        Backup Database (.sql)
                    </x-slot>
                    <x-slot name="description">
                        Pencadangan seluruh struktur & isi data tabel MySQL
                    </x-slot>

                    <div class="space-y-4">
                        <p class="text-sm text-gray-600 dark:text-gray-400">
                            Mencadangkan seluruh data sekolah: akun guru, berita, pengumuman, modul materi ajar, fasilitas, SPMB, dan galeri ke dalam satu berkas SQL murni yang ringan dan cepat diekspor.
                        </p>

                        <div>
                            <x-filament::button
                                wire:click="createDatabaseBackup"
                                wire:loading.attr="disabled"
                                icon="heroicon-o-arrow-down-tray"
                                color="primary"
                                class="w-full"
                            >
                                <span wire:loading.remove wire:target="createDatabaseBackup">Buat Backup Database Sekarang</span>
                                <span wire:loading wire:target="createDatabaseBackup">Sedang Mengekspor Data...</span>
                            </x-filament::button>
                        </div>
                    </div>
                </x-filament::section>

                <!-- Card 2: Backup Lengkap -->
                <x-filament::section
                    icon="heroicon-o-archive-box-arrow-down"
                    icon-color="success"
                >
                    <x-slot name="heading">
                        Backup Lengkap (.zip)
                    </x-slot>
                    <x-slot name="description">
                        Paket Database + Semua Berkas Media Upload
                    </x-slot>

                    <div class="space-y-4">
                        <p class="text-sm text-gray-600 dark:text-gray-400">
                            Mencadangkan seluruh isi basis data beserta berkas fisik yang diunggah guru dan staf (dokumen PDF modul ajar, foto galeri, logo, dan thumbnail artikel) ke dalam satu berkas ZIP.
                        </p>

                        <div>
                            <x-filament::button
                                wire:click="createFullBackup"
                                wire:loading.attr="disabled"
                                icon="heroicon-o-archive-box"
                                color="success"
                                class="w-full"
                            >
                                <span wire:loading.remove wire:target="createFullBackup">Buat Backup Lengkap (.zip)</span>
                                <span wire:loading wire:target="createFullBackup">Sedang Mengompresi Berkas...</span>
                            </x-filament::button>
                        </div>
                    </div>
                </x-filament::section>
            </div>
        </div>

        <!-- Section 2: Upload File Backup dari Komputer -->
        <div class="fi-backup-section">
            <x-filament::section
                icon="heroicon-o-cloud-arrow-up"
                icon-color="warning"
            >
                <x-slot name="heading">
                    Restore dari Komputer
                </x-slot>
                <x-slot name="description">
                    Unggah berkas cadangan (.sql atau .zip) dari laptop/komputer Anda untuk dipulihkan ke website
                </x-slot>

                <div>
                    <!-- Alert Notice -->
                    <div class="fi-backup-alert">
                        <div class="fi-backup-alert-icon">
                            <x-filament::icon
                                icon="heroicon-s-exclamation-triangle"
                                class="fi-backup-icon"
                            />
                        </div>
                        <div class="fi-backup-alert-content">
                            <strong>Peringatan Penting:</strong> Proses pemulihan (restore) akan menimpa data dan berkas yang ada saat ini dengan isi berkas cadangan. Sangat disarankan untuk membuat <strong>Backup Database baru</strong> terlebih dahulu sebelum melakukan restore.
                        </div>
                    </div>

                    <!-- Input Berkas Tersembunyi -->
                    <input
                        type="file"
                        id="backupFileInput"
                        wire:model="uploadedFile"
                        accept=".sql,.zip"
                        style="display: none;"
                    />

                    <!-- Area Dropzone Berkas dengan Drag & Drop -->
                    @if(!$uploadedFile)
                        <div
                            x-data="{
                                isDragging: false,
                                handleDrop(e) {
                                    this.isDragging = false;
                                    const files = e.dataTransfer ? e.dataTransfer.files : null;
                                    if (files && files.length > 0) {
                                        const file = files[0];
                                        const fileName = file.name.toLowerCase();
                                        if (!fileName.endsWith('.sql') && !fileName.endsWith('.zip')) {
                                            alert('Format berkas tidak valid! Hanya berkas berekstensi .sql atau .zip yang diperbolehkan.');
                                            return;
                                        }
                                        const input = document.getElementById('backupFileInput');
                                        if (input) {
                                            const dt = new DataTransfer();
                                            dt.items.add(file);
                                            input.files = dt.files;
                                            input.dispatchEvent(new Event('change', { bubbles: true }));
                                        }
                                    }
                                }
                            }"
                            @dragover.prevent="isDragging = true"
                            @dragenter.prevent="isDragging = true"
                            @dragleave.prevent="isDragging = false"
                            @drop.prevent="handleDrop($event)"
                            @click="document.getElementById('backupFileInput').click()"
                            :class="{ 'is-dragging': isDragging }"
                            class="fi-backup-dropzone"
                        >
                            <div class="fi-backup-dropzone-icon">
                                <x-filament::icon icon="heroicon-o-arrow-up-tray" class="fi-backup-icon-lg" />
                            </div>
                            <h4 class="fi-backup-dropzone-title">
                                <span x-show="!isDragging">Tarik & Lepas (Drag & Drop) Berkas Cadangan ke Sini</span>
                                <span x-show="isDragging" style="color: #0e7490; font-weight: 700;">Lepaskan Berkas Sekarang untuk Memilih</span>
                            </h4>
                            <p class="fi-backup-dropzone-desc">
                                Mendukung format basis data <span class="fi-backup-badge">.sql</span> atau paket arsip <span class="fi-backup-badge">.zip</span> (Maksimal 200 MB)
                            </p>
                            <div>
                                <x-filament::button
                                    type="button"
                                    color="gray"
                                    icon="heroicon-o-folder-open"
                                    size="sm"
                                    @click.stop="document.getElementById('backupFileInput').click()"
                                >
                                    Atau Pilih Berkas dari Komputer
                                </x-filament::button>
                            </div>
                        </div>
                    @else
                        <!-- Kartu Info Berkas yang Dipilih -->
                        <div class="fi-backup-file-card">
                            <div class="fi-backup-file-info">
                                <div class="fi-backup-file-icon">
                                    <x-filament::icon icon="heroicon-o-document-check" class="fi-backup-icon" />
                                </div>
                                <div>
                                    <div class="fi-backup-file-name">
                                        {{ $uploadedFile->getClientOriginalName() }}
                                    </div>
                                    <div class="fi-backup-file-meta">
                                        Ukuran: {{ number_format($uploadedFile->getSize() / 1024, 1) }} KB &bull; Siap untuk dipulihkan
                                    </div>
                                </div>
                            </div>
                            <div class="fi-backup-file-actions">
                                <x-filament::button
                                    type="button"
                                    color="gray"
                                    size="sm"
                                    wire:click="resetUploadedFile"
                                    icon="heroicon-o-x-mark"
                                    outlined
                                >
                                    Ganti Berkas
                                </x-filament::button>

                                <x-filament::button
                                    type="button"
                                    color="danger"
                                    size="sm"
                                    wire:click="restoreFromUpload"
                                    wire:loading.attr="disabled"
                                    wire:confirm="PERINGATAN: Apakah Anda yakin ingin memulihkan sistem dari berkas ini? Seluruh data yang ada saat ini akan ditimpa."
                                    icon="heroicon-o-arrow-path"
                                >
                                    <span wire:loading.remove wire:target="restoreFromUpload">Mulai Pulihkan (Restore)</span>
                                    <span wire:loading wire:target="restoreFromUpload">Memproses Restore...</span>
                                </x-filament::button>
                            </div>
                        </div>
                    @endif

                    <!-- Loading Indicator saat upload berkas -->
                    <div wire:loading wire:target="uploadedFile" class="fi-backup-upload-status">
                        <x-filament::loading-indicator class="fi-backup-icon" />
                        <span>Sedang mengunggah berkas ke server, mohon tunggu sebentar...</span>
                    </div>

                    @error('uploadedFile')
                        <p style="color: #ef4444; font-size: 0.8125rem; font-weight: 600; margin-top: 0.5rem;">{{ $message }}</p>
                    @enderror
                </div>
            </x-filament::section>
        </div>

        <!-- Section 3: Riwayat File Backup di Server -->
        <div class="fi-backup-section">
            <x-filament::section
                icon="heroicon-o-folder"
            >
                <x-slot name="heading">
                    Riwayat Berkas Cadangan di Server
                </x-slot>
                <x-slot name="description">
                    Berkas backup yang tersimpan di server sekolah (direktori <code>storage/app/backups</code>)
                </x-slot>
                <x-slot name="headerEnd">
                    <span style="font-size: 0.75rem; font-weight: 600; padding: 0.25rem 0.65rem; background-color: #f1f5f9; color: #475569; border-radius: 9999px;">
                        Total: {{ count($backups) }} Berkas
                    </span>
                </x-slot>

                @if(count($backups) > 0)
                    <div class="fi-backup-table-container">
                        <table class="fi-backup-table">
                            <thead>
                                <tr>
                                    <th>Nama Berkas</th>
                                    <th>Tipe</th>
                                    <th>Ukuran</th>
                                    <th>Tanggal Dibuat</th>
                                    <th style="text-align: right;">Tindakan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($backups as $b)
                                    <tr>
                                        <td style="font-family: monospace; font-size: 0.75rem; color: #0f172a;">
                                            <div style="display: flex; align-items: center; gap: 0.5rem;">
                                                @if($b['type'] === 'database')
                                                    <x-filament::icon icon="heroicon-o-circle-stack" class="fi-backup-icon" style="color: #0e7490;" />
                                                @else
                                                    <x-filament::icon icon="heroicon-o-archive-box" class="fi-backup-icon" style="color: #10b981;" />
                                                @endif
                                                <span title="{{ $b['name'] }}">{{ $b['name'] }}</span>
                                            </div>
                                        </td>
                                        <td style="white-space: nowrap;">
                                            @if($b['type'] === 'database')
                                                <span style="display: inline-flex; align-items: center; padding: 0.15rem 0.5rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 600; background-color: #e0f2fe; color: #0369a1;">
                                                    Database (.sql)
                                                </span>
                                            @else
                                                <span style="display: inline-flex; align-items: center; padding: 0.15rem 0.5rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 600; background-color: #d1fae5; color: #047857;">
                                                    Lengkap (.zip)
                                                </span>
                                            @endif
                                        </td>
                                        <td style="font-family: monospace; font-size: 0.75rem; white-space: nowrap;">
                                            {{ $b['size_formatted'] }}
                                        </td>
                                        <td style="font-size: 0.75rem; white-space: nowrap; color: #64748b;">
                                            {{ $b['created_at_formatted'] }}
                                        </td>
                                        <td style="text-align: right; white-space: nowrap;">
                                            <div style="display: inline-flex; align-items: center; gap: 0.35rem;">
                                                <!-- Unduh -->
                                                <x-filament::button
                                                    wire:click="downloadBackup('{{ $b['name'] }}')"
                                                    size="xs"
                                                    color="gray"
                                                    icon="heroicon-o-arrow-down-tray"
                                                >
                                                    Unduh
                                                </x-filament::button>

                                                <!-- Restore -->
                                                <x-filament::button
                                                    wire:click="restoreFromStored('{{ $b['name'] }}')"
                                                    wire:confirm="PERINGATAN: Apakah Anda yakin ingin memulihkan sistem dari berkas {{ $b['name'] }}? Seluruh data saat ini akan ditimpa."
                                                    size="xs"
                                                    color="danger"
                                                    icon="heroicon-o-arrow-path"
                                                >
                                                    Restore
                                                </x-filament::button>

                                                <!-- Hapus -->
                                                <x-filament::button
                                                    wire:click="deleteBackup('{{ $b['name'] }}')"
                                                    wire:confirm="Hapus berkas cadangan {{ $b['name'] }} dari server?"
                                                    size="xs"
                                                    color="danger"
                                                    outlined
                                                    icon="heroicon-o-trash"
                                                >
                                                    Hapus
                                                </x-filament::button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div style="padding: 2.5rem 1rem; text-align: center; color: #64748b;">
                        <x-filament::icon icon="heroicon-o-inbox" class="fi-backup-icon-lg" style="margin: 0 auto 0.75rem auto; color: #94a3b8;" />
                        <p style="font-weight: 500; color: #334155;">Belum ada berkas cadangan di server</p>
                        <p style="font-size: 0.75rem; margin-top: 0.25rem;">Gunakan tombol <strong>"Buat Backup Database"</strong> di atas untuk membuat cadangan pertama Anda.</p>
                    </div>
                @endif
            </x-filament::section>
        </div>
    </div>
</x-filament-panels::page>
