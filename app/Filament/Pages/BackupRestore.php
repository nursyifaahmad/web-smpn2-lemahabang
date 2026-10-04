<?php

namespace App\Filament\Pages;

use App\Services\BackupService;
use BackedEnum;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Livewire\WithFileUploads;
use UnitEnum;

class BackupRestore extends Page
{
    use WithFileUploads;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-circle-stack';
    protected static string|UnitEnum|null $navigationGroup = 'Pengaturan Sistem';
    protected static ?string $navigationLabel = 'Backup & Restore';
    protected static ?string $title = 'Backup & Restore Sistem';
    protected static ?int $navigationSort = 99;

    protected string $view = 'filament.pages.backup-restore';

    public $uploadedFile;

    public static function canAccess(): bool
    {
        return auth()->check() && auth()->user()->role === 'admin';
    }

    public function createDatabaseBackup(): void
    {
        try {
            $service = app(BackupService::class);
            $backup = $service->createDatabaseBackup();

            Notification::make()
                ->title('Backup Database Berhasil')
                ->body("Berkas {$backup['name']} berhasil dibuat dan tersimpan.")
                ->success()
                ->send();
        } catch (\Exception $e) {
            Notification::make()
                ->title('Gagal Membuat Backup Database')
                ->body($e->getMessage())
                ->danger()
                ->send();
        }
    }

    public function createFullBackup(): void
    {
        try {
            $service = app(BackupService::class);
            $backup = $service->createFullBackup();

            Notification::make()
                ->title('Backup Lengkap Berhasil')
                ->body("Berkas {$backup['name']} (Database + Berkas Media) berhasil dibuat.")
                ->success()
                ->send();
        } catch (\Exception $e) {
            Notification::make()
                ->title('Gagal Membuat Backup Lengkap')
                ->body($e->getMessage())
                ->danger()
                ->send();
        }
    }

    public function downloadBackup(string $filename)
    {
        $path = storage_path('app/backups/' . basename($filename));
        if (file_exists($path)) {
            return response()->download($path);
        }

        Notification::make()
            ->title('Berkas Tidak Ditemukan')
            ->danger()
            ->send();
    }

    public function restoreFromStored(string $filename): void
    {
        try {
            $service = app(BackupService::class);
            $path = storage_path('app/backups/' . basename($filename));
            $service->restoreBackup($path);

            Notification::make()
                ->title('Restore Berhasil Dilakukan')
                ->body("Data dan sistem sekolah berhasil dipulihkan dari berkas {$filename}.")
                ->success()
                ->send();
        } catch (\Exception $e) {
            Notification::make()
                ->title('Gagal Melakukan Restore')
                ->body($e->getMessage())
                ->danger()
                ->send();
        }
    }

    public function deleteBackup(string $filename): void
    {
        try {
            $service = app(BackupService::class);
            $deleted = $service->deleteBackup($filename);

            if ($deleted) {
                Notification::make()
                    ->title('Berkas Backup Dihapus')
                    ->body("Berkas {$filename} telah berhasil dihapus dari server.")
                    ->success()
                    ->send();
            } else {
                throw new \Exception("Berkas tidak ditemukan.");
            }
        } catch (\Exception $e) {
            Notification::make()
                ->title('Gagal Menghapus')
                ->body($e->getMessage())
                ->danger()
                ->send();
        }
    }

    public function resetUploadedFile(): void
    {
        $this->reset('uploadedFile');
    }

    public function restoreFromUpload(): void
    {
        if (!$this->uploadedFile) {
            Notification::make()
                ->title('Pilih Berkas Terlebih Dahulu')
                ->body('Silakan pilih berkas backup (.sql atau .zip) dari komputer Anda terlebih dahulu.')
                ->warning()
                ->send();
            return;
        }

        $this->validate([
            'uploadedFile' => 'required|file|max:204800', // 200MB
        ], [
            'uploadedFile.required' => 'Silakan pilih berkas cadangan (.sql atau .zip) terlebih dahulu.',
            'uploadedFile.file' => 'Berkas yang diunggah tidak valid.',
            'uploadedFile.max' => 'Ukuran berkas maksimal 200 MB.',
        ]);

        try {
            $originalName = $this->uploadedFile->getClientOriginalName();
            $ext = strtolower($this->uploadedFile->getClientOriginalExtension());

            if (!in_array($ext, ['sql', 'zip'])) {
                throw new \Exception('Format berkas tidak valid. Harap unggah berkas .sql atau .zip.');
            }

            // Simpan berkas yang diunggah ke folder backups
            $savedFilename = 'uploaded_' . date('Ymd_His') . '_' . basename($originalName);
            $destinationPath = storage_path('app/backups/' . $savedFilename);
            copy($this->uploadedFile->getRealPath(), $destinationPath);

            $service = app(BackupService::class);
            $service->restoreBackup($destinationPath);

            $this->reset('uploadedFile');

            Notification::make()
                ->title('Restore dari Unggahan Berhasil')
                ->body("Sistem sekolah berhasil dipulihkan dari berkas {$originalName}.")
                ->success()
                ->send();
        } catch (\Exception $e) {
            Notification::make()
                ->title('Restore Unggahan Gagal')
                ->body($e->getMessage())
                ->danger()
                ->send();
        }
    }

    public function getViewData(): array
    {
        $service = app(BackupService::class);
        return [
            'backups' => $service->getBackups(),
        ];
    }
}
