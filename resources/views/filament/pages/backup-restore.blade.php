<x-filament-panels::page>
    <style>
        .fi-backup-page svg {
            display: inline-block;
            vertical-align: middle;
        }
        .fi-backup-icon {
            width: 20px !important;
            height: 20px !important;
            min-width: 20px !important;
            max-width: 20px !important;
        }
        .fi-backup-icon-lg {
            width: 40px !important;
            height: 40px !important;
            min-width: 40px !important;
            max-width: 40px !important;
        }
    </style>

    <div class="fi-backup-page space-y-6">
        <!-- Section 1: Buat Backup Baru (Grid 2 Kolom) -->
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

        <!-- Section 2: Upload File Backup dari Komputer -->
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

            <div class="space-y-4">
                <!-- Warning Notice -->
                <div class="p-4 rounded-xl bg-amber-50 dark:bg-amber-950/30 border border-amber-200 dark:border-amber-800/60 text-amber-800 dark:text-amber-300 text-sm flex items-start space-x-3">
                    <x-filament::icon
                        icon="heroicon-s-exclamation-triangle"
                        class="fi-backup-icon text-amber-600 dark:text-amber-400 mt-0.5 flex-shrink-0"
                    />
                    <div>
                        <strong class="font-bold">Peringatan:</strong> Proses pemulihan (restore) akan menimpa data dan berkas yang ada dengan isi file cadangan. Sangat disarankan untuk membuat <strong>Backup Database baru</strong> terlebih dahulu sebelum melakukan restore.
                    </div>
                </div>

                <form wire:submit="restoreFromUpload" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-4">
                    <div class="flex-grow">
                        <input
                            type="file"
                            wire:model="uploadedFile"
                            accept=".sql,.zip"
                            class="block w-full text-sm text-gray-900 dark:text-gray-200 border border-gray-300 dark:border-gray-700 rounded-lg cursor-pointer bg-gray-50 dark:bg-gray-800 p-2.5 focus:outline-none"
                        />
                        @error('uploadedFile')
                            <p class="text-xs text-danger-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="flex-shrink-0">
                        <x-filament::button
                            type="submit"
                            color="danger"
                            icon="heroicon-o-arrow-path"
                            wire:loading.attr="disabled"
                            wire:confirm="PERINGATAN: Apakah Anda yakin ingin memulihkan sistem dari berkas ini? Seluruh data yang ada akan diperbarui sesuai file cadangan."
                        >
                            <span wire:loading.remove wire:target="restoreFromUpload">Pulihkan (Restore)</span>
                            <span wire:loading wire:target="restoreFromUpload">Memproses Restore...</span>
                        </x-filament::button>
                    </div>
                </form>
                <div wire:loading wire:target="uploadedFile" class="text-xs text-primary-600 dark:text-primary-400 font-medium">
                    Mengunggah berkas ke server, mohon tunggu...
                </div>
            </div>
        </x-filament::section>

        <!-- Section 3: Riwayat File Backup di Server -->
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
                <span class="text-xs font-semibold px-2.5 py-1 bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 rounded-full">
                    Total: {{ count($backups) }} Berkas
                </span>
            </x-slot>

            @if(count($backups) > 0)
                <div class="overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-800">
                    <table class="w-full text-left text-sm text-gray-600 dark:text-gray-400 divide-y divide-gray-200 dark:divide-gray-800">
                        <thead class="bg-gray-50 dark:bg-gray-800/60 text-xs uppercase font-semibold text-gray-500 dark:text-gray-400">
                            <tr>
                                <th class="px-5 py-3">Nama Berkas</th>
                                <th class="px-5 py-3">Tipe</th>
                                <th class="px-5 py-3">Ukuran</th>
                                <th class="px-5 py-3">Tanggal Dibuat</th>
                                <th class="px-5 py-3 text-right">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800 bg-white dark:bg-gray-900">
                            @foreach($backups as $b)
                                <tr class="hover:bg-gray-50/60 dark:hover:bg-gray-800/40 transition">
                                    <td class="px-5 py-3.5 font-mono text-xs text-gray-900 dark:text-white">
                                        <div class="flex items-center space-x-2">
                                            @if($b['type'] === 'database')
                                                <x-filament::icon icon="heroicon-o-circle-stack" class="fi-backup-icon text-primary-500 flex-shrink-0" />
                                            @else
                                                <x-filament::icon icon="heroicon-o-archive-box" class="fi-backup-icon text-emerald-500 flex-shrink-0" />
                                            @endif
                                            <span class="truncate max-w-xs sm:max-w-md" title="{{ $b['name'] }}">{{ $b['name'] }}</span>
                                        </div>
                                    </td>
                                    <td class="px-5 py-3.5 whitespace-nowrap">
                                        @if($b['type'] === 'database')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-primary-50 text-primary-700 dark:bg-primary-950/50 dark:text-primary-400">
                                                Database (.sql)
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-400">
                                                Lengkap (.zip)
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-3.5 font-mono text-xs whitespace-nowrap">
                                        {{ $b['size_formatted'] }}
                                    </td>
                                    <td class="px-5 py-3.5 text-xs whitespace-nowrap text-gray-500 dark:text-gray-400">
                                        {{ $b['created_at_formatted'] }}
                                    </td>
                                    <td class="px-5 py-3.5 text-right space-x-1 whitespace-nowrap">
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
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="py-10 text-center text-gray-500 dark:text-gray-400">
                    <x-filament::icon icon="heroicon-o-inbox" class="fi-backup-icon-lg mx-auto mb-3 text-gray-400 dark:text-gray-600" />
                    <p class="font-medium text-gray-700 dark:text-gray-300">Belum ada berkas cadangan di server</p>
                    <p class="text-xs mt-1">Gunakan tombol <strong>"Buat Backup Database"</strong> di atas untuk membuat cadangan pertama Anda.</p>
                </div>
            @endif
        </x-filament::section>
    </div>
</x-filament-panels::page>
