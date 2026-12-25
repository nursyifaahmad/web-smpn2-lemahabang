<?php

namespace App\Services;

use App\Models\SchoolProfile;
use Illuminate\Http\Request;

class GuidebookService
{
    public function loadHydratedHtml(Request $request, string $type): string
    {
        $filename = $type === 'admin'
            ? 'GUIDEBOOK_PORTAL_ADMIN.html'
            : 'GUIDEBOOK_PORTAL_GURU.html';

        $path = base_path('docs/' . $filename);
        abort_unless(is_file($path), 404, 'Berkas buku panduan tidak ditemukan.');

        $raw = (string) file_get_contents($path);

        $profile = SchoolProfile::query()->first();
        $schoolName = trim((string) ($profile?->school_name ?? '')) ?: 'SMP Negeri 2 Lemahabang';

        $appUrl = rtrim($request->getSchemeAndHttpHost() . $request->getBasePath(), '/');
        if ($appUrl === '') {
            $appUrl = rtrim((string) config('app.url', url('/')), '/');
        }

        $contactParts = array_values(array_filter([
            trim((string) ($profile?->phone ?? '')),
            trim((string) ($profile?->email ?? '')),
        ], static fn (string $v): bool => $v !== ''));

        $adminContact = 'Admin / Operator ' . $schoolName
            . (! empty($contactParts) ? ' (' . implode(' / ', $contactParts) . ')' : '');

        $version = 'v' . ltrim((string) config('app.version', '1.2.0'), 'vV');

        $replacements = [
            '[URL Website]' => e($appUrl),
            '[Kontak Admin]' => e($adminContact),
            'SMP Negeri 2 Lemahabang' => e($schoolName),
        ];

        $hydrated = str_replace(array_keys($replacements), array_values($replacements), $raw);

        return (string) preg_replace('/\bv\d+\.\d+\.\d+\b/', e($version), $hydrated);
    }

    public function extractInnerContent(string $fullHtml): string
    {
        $marker = '<div class="content">';
        $startPos = strpos($fullHtml, $marker);
        if ($startPos === false) {
            return $fullHtml;
        }

        $inner = substr($fullHtml, $startPos + strlen($marker));
        $bodyEnd = strripos($inner, '</body>');
        if ($bodyEnd !== false) {
            $inner = substr($inner, 0, $bodyEnd);
        }

        // Hapus 2 penutup </div> milik .content dan .book di akhir dokumen
        return (string) preg_replace('/\s*<\/div>\s*<\/div>\s*$/i', '', trim($inner));
    }
}
