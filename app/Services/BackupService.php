<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class BackupService
{
    protected string $backupDir;

    public function __construct()
    {
        $this->backupDir = storage_path('app/backups');
        $this->ensureDirectoryExists($this->backupDir);
    }

    public function ensureDirectoryExists(string $path): void
    {
        if (!is_dir($path)) {
            mkdir($path, 0755, true);
        }
    }

    /**
     * Dumps the database into an SQL file.
     */
    public function dumpDatabaseToFile(string $filePath): void
    {
        $pdo = DB::connection()->getPdo();
        $handle = fopen($filePath, 'w');
        if (!$handle) {
            throw new \Exception("Gagal membuat file backup database pada path: {$filePath}");
        }

        fwrite($handle, "-- --------------------------------------------------------\n");
        fwrite($handle, "-- SMPN 2 LEMAHABANG - DATABASE BACKUP\n");
        fwrite($handle, "-- Tanggal Pembuatan: " . date('Y-m-d H:i:s') . "\n");
        fwrite($handle, "-- --------------------------------------------------------\n\n");
        fwrite($handle, "SET FOREIGN_KEY_CHECKS = 0;\n");
        fwrite($handle, "SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';\n");
        fwrite($handle, "START TRANSACTION;\n");
        fwrite($handle, "SET time_zone = '+00:00';\n\n");

        $tables = Schema::getTableListing();
        $excludeDataTables = ['sessions', 'cache', 'cache_locks', 'jobs', 'failed_jobs', 'job_batches'];

        foreach ($tables as $table) {
            fwrite($handle, "-- --------------------------------------------------------\n");
            fwrite($handle, "-- Struktur Tabel untuk `{$table}`\n");
            fwrite($handle, "-- --------------------------------------------------------\n");
            fwrite($handle, "DROP TABLE IF EXISTS `{$table}`;\n");

            $createResult = DB::select("SHOW CREATE TABLE `{$table}`");
            $createSql = $createResult[0]->{'Create Table'} ?? null;
            if ($createSql) {
                fwrite($handle, $createSql . ";\n\n");
            }

            // Skip data for transient tables
            if (in_array($table, $excludeDataTables)) {
                continue;
            }

            $count = DB::table($table)->count();
            if ($count > 0) {
                fwrite($handle, "-- Data untuk Tabel `{$table}` ({$count} baris)\n");

                DB::table($table)->orderBy(DB::raw('1'))->chunk(200, function ($rows) use ($handle, $table, $pdo) {
                    foreach ($rows as $row) {
                        $rowArray = (array) $row;
                        $columns = array_map(fn($col) => "`{$col}`", array_keys($rowArray));
                        $values = array_map(function ($val) use ($pdo) {
                            if ($val === null) {
                                return 'NULL';
                            }
                            if (is_int($val) || is_float($val)) {
                                return (string) $val;
                            }
                            return $pdo->quote((string) $val);
                        }, array_values($rowArray));

                        $sql = sprintf(
                            "INSERT INTO `%s` (%s) VALUES (%s);\n",
                            $table,
                            implode(', ', $columns),
                            implode(', ', $values)
                        );
                        fwrite($handle, $sql);
                    }
                });
                fwrite($handle, "\n");
            }
        }

        fwrite($handle, "COMMIT;\n");
        fwrite($handle, "SET FOREIGN_KEY_CHECKS = 1;\n");
        fclose($handle);
    }

    /**
     * Create a database backup (.sql).
     */
    public function createDatabaseBackup(): array
    {
        $timestamp = date('Y-m-d_His');
        $filename = "backup_db_smpn2_{$timestamp}.sql";
        $filePath = $this->backupDir . DIRECTORY_SEPARATOR . $filename;

        $this->dumpDatabaseToFile($filePath);

        return [
            'name' => $filename,
            'path' => $filePath,
            'size' => filesize($filePath),
            'type' => 'database',
            'created_at' => now(),
        ];
    }

    /**
     * Create a full backup (.zip containing database.sql + storage files).
     */
    public function createFullBackup(): array
    {
        if (!class_exists('ZipArchive')) {
            throw new \Exception("Ekstensi PHP ZipArchive tidak aktif.");
        }

        $timestamp = date('Y-m-d_His');
        $filename = "backup_full_smpn2_{$timestamp}.zip";
        $zipPath = $this->backupDir . DIRECTORY_SEPARATOR . $filename;
        $tempSqlPath = $this->backupDir . DIRECTORY_SEPARATOR . "temp_db_{$timestamp}.sql";

        // 1. Dump database to temporary file
        $this->dumpDatabaseToFile($tempSqlPath);

        // 2. Pack zip
        $zip = new \ZipArchive();
        if ($zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
            if (file_exists($tempSqlPath)) unlink($tempSqlPath);
            throw new \Exception("Gagal menginisialisasi berkas ZIP backup.");
        }

        $zip->addFile($tempSqlPath, 'database.sql');

        // 3. Add storage files
        $publicStorage = storage_path('app/public');
        if (is_dir($publicStorage)) {
            $files = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($publicStorage, \RecursiveDirectoryIterator::SKIP_DOTS),
                \RecursiveIteratorIterator::LEAVES_ONLY
            );

            foreach ($files as $file) {
                if (!$file->isDir()) {
                    $filePath = $file->getRealPath();
                    $relativePath = 'storage/' . substr($filePath, strlen($publicStorage) + 1);
                    $zip->addFile($filePath, str_replace('\\', '/', $relativePath));
                }
            }
        }

        $zip->close();

        if (file_exists($tempSqlPath)) {
            unlink($tempSqlPath);
        }

        return [
            'name' => $filename,
            'path' => $zipPath,
            'size' => filesize($zipPath),
            'type' => 'full',
            'created_at' => now(),
        ];
    }

    /**
     * Get list of existing backups sorted by date.
     */
    public function getBackups(): Collection
    {
        $this->ensureDirectoryExists($this->backupDir);
        $files = scandir($this->backupDir);
        $backups = collect();

        foreach ($files as $file) {
            if ($file === '.' || $file === '..' || str_starts_with($file, 'temp_')) {
                continue;
            }

            $path = $this->backupDir . DIRECTORY_SEPARATOR . $file;
            if (!is_file($path)) {
                continue;
            }

            $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
            if (!in_array($ext, ['sql', 'zip'])) {
                continue;
            }

            $backups->push([
                'name' => $file,
                'path' => $path,
                'size' => filesize($path),
                'size_formatted' => $this->formatFileSize(filesize($path)),
                'type' => $ext === 'sql' ? 'database' : 'full',
                'created_at' => filemtime($path),
                'created_at_formatted' => date('d M Y, H:i:s', filemtime($path)),
            ]);
        }

        return $backups->sortByDesc('created_at')->values();
    }

    /**
     * Restore from an SQL file.
     */
    public function executeSqlFile(string $filePath): void
    {
        $pdo = DB::connection()->getPdo();
        $pdo->exec("SET FOREIGN_KEY_CHECKS = 0;");
        $pdo->exec("SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';");

        $handle = fopen($filePath, 'r');
        if (!$handle) {
            throw new \Exception("Gagal membaca berkas SQL restore: {$filePath}");
        }

        $query = '';
        $inSingleQuote = false;
        $inDoubleQuote = false;
        $isEscaped = false;

        while (($line = fgets($handle)) !== false) {
            $trimmed = trim($line);
            if (!$inSingleQuote && !$inDoubleQuote && (str_starts_with($trimmed, '--') || str_starts_with($trimmed, '/*') || $trimmed === '')) {
                continue;
            }

            $length = strlen($line);
            for ($i = 0; $i < $length; $i++) {
                $char = $line[$i];

                if ($isEscaped) {
                    $query .= $char;
                    $isEscaped = false;
                    continue;
                }

                if ($char === '\\') {
                    $query .= $char;
                    $isEscaped = true;
                    continue;
                }

                if ($char === "'" && !$inDoubleQuote) {
                    $inSingleQuote = !$inSingleQuote;
                } elseif ($char === '"' && !$inSingleQuote) {
                    $inDoubleQuote = !$inDoubleQuote;
                } elseif ($char === ';' && !$inSingleQuote && !$inDoubleQuote) {
                    $stmt = trim($query);
                    if (!empty($stmt)) {
                        $pdo->exec($stmt);
                    }
                    $query = '';
                    continue;
                }

                $query .= $char;
            }
        }

        $lastStmt = trim($query);
        if (!empty($lastStmt)) {
            $pdo->exec($lastStmt);
        }

        fclose($handle);
        $pdo->exec("SET FOREIGN_KEY_CHECKS = 1;");
    }

    /**
     * Restore from a ZIP package (database.sql + storage files).
     */
    public function restoreFromZip(string $zipPath): void
    {
        if (!class_exists('ZipArchive')) {
            throw new \Exception("Ekstensi PHP ZipArchive tidak aktif.");
        }

        $zip = new \ZipArchive();
        if ($zip->open($zipPath) !== true) {
            throw new \Exception("Berkas ZIP cadangan rusak atau tidak valid.");
        }

        $tempExtractDir = $this->backupDir . DIRECTORY_SEPARATOR . 'temp_restore_' . uniqid();
        $this->ensureDirectoryExists($tempExtractDir);

        $zip->extractTo($tempExtractDir);
        $zip->close();

        // 1. Restore Database SQL
        $sqlPath = $tempExtractDir . DIRECTORY_SEPARATOR . 'database.sql';
        if (file_exists($sqlPath)) {
            $this->executeSqlFile($sqlPath);
        }

        // 2. Restore Files to storage/app/public
        $extractedStorage = $tempExtractDir . DIRECTORY_SEPARATOR . 'storage';
        if (is_dir($extractedStorage)) {
            $targetStorage = storage_path('app/public');
            $this->ensureDirectoryExists($targetStorage);
            $this->copyDirectory($extractedStorage, $targetStorage);
        }

        // 3. Clean up temp folder
        $this->deleteDirectory($tempExtractDir);
    }

    /**
     * Main restore entrance based on file extension.
     */
    public function restoreBackup(string $filePath): void
    {
        if (!file_exists($filePath)) {
            throw new \Exception("Berkas cadangan tidak ditemukan: {$filePath}");
        }

        $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));

        if ($ext === 'sql') {
            $this->executeSqlFile($filePath);
        } elseif ($ext === 'zip') {
            $this->restoreFromZip($filePath);
        } else {
            throw new \Exception("Format file tidak didukung. Harap gunakan berkas berekstensi .sql atau .zip");
        }

        // Refresh cache
        Artisan::call('optimize:clear');
    }

    /**
     * Delete a backup file.
     */
    public function deleteBackup(string $filename): bool
    {
        $filePath = $this->backupDir . DIRECTORY_SEPARATOR . basename($filename);
        if (file_exists($filePath)) {
            return unlink($filePath);
        }
        return false;
    }

    /**
     * Copy directory recursively.
     */
    protected function copyDirectory(string $src, string $dst): void
    {
        $dir = opendir($src);
        $this->ensureDirectoryExists($dst);

        while (($file = readdir($dir)) !== false) {
            if ($file !== '.' && $file !== '..') {
                if (is_dir($src . '/' . $file)) {
                    $this->copyDirectory($src . '/' . $file, $dst . '/' . $file);
                } else {
                    copy($src . '/' . $file, $dst . '/' . $file);
                }
            }
        }
        closedir($dir);
    }

    /**
     * Delete directory recursively.
     */
    protected function deleteDirectory(string $dir): bool
    {
        if (!is_dir($dir)) {
            return false;
        }

        $files = array_diff(scandir($dir), ['.', '..']);
        foreach ($files as $file) {
            $path = $dir . DIRECTORY_SEPARATOR . $file;
            is_dir($path) ? $this->deleteDirectory($path) : unlink($path);
        }
        return rmdir($dir);
    }

    /**
     * Helper to format bytes to human readable.
     */
    protected function formatFileSize(int $bytes): string
    {
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        }
        return $bytes . ' B';
    }
}
