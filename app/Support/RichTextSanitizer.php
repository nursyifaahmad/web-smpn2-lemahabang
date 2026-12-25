<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;

class RichTextSanitizer
{
    /**
     * Tag HTML aman yang dipertahankan dari editor bergaya MS Word (TinyMCE).
     *
     * @var list<string>
     */
    private const ALLOWED_TAGS = [
        'p', 'br', 'div', 'span',
        'strong', 'b', 'em', 'i', 'u', 's', 'strike', 'del', 'ins',
        'sub', 'sup', 'small', 'mark',
        'ul', 'ol', 'li',
        'table', 'thead', 'tbody', 'tfoot', 'tr', 'th', 'td', 'caption', 'colgroup', 'col',
        'blockquote', 'pre', 'code', 'hr',
        'h1', 'h2', 'h3', 'h4', 'h5', 'h6',
        'a', 'img', 'figure', 'figcaption',
    ];

    /**
     * Tag yang seluruh isi anaknya wajib dihapus total.
     *
     * @var list<string>
     */
    private const DROP_WITH_CONTENT_TAGS = [
        'script', 'style', 'iframe', 'object', 'embed', 'applet',
        'form', 'input', 'button', 'textarea', 'select', 'option',
        'meta', 'link', 'base', 'svg', 'math',
    ];

    /**
     * Atribut aman per tag atau global.
     *
     * @var list<string>
     */
    private const GLOBAL_ALLOWED_ATTRS = ['dir', 'style', 'title'];

    /**
     * @var array<string, list<string>>
     */
    private const TAG_ALLOWED_ATTRS = [
        'a' => ['href', 'target', 'rel'],
        'img' => ['src', 'alt', 'width', 'height'],
        'td' => ['colspan', 'rowspan', 'align', 'valign', 'width'],
        'th' => ['colspan', 'rowspan', 'align', 'valign', 'width', 'scope'],
        'table' => ['border', 'cellpadding', 'cellspacing', 'width'],
        'ol' => ['start', 'type'],
        'col' => ['span', 'width'],
    ];

    /**
     * Properti CSS inline yang diizinkan dari TinyMCE / MS Word.
     *
     * @var list<string>
     */
    private const ALLOWED_CSS_PROPERTIES = [
        'color', 'background-color', 'text-align',
        'font-size', 'font-family', 'font-weight', 'font-style',
        'text-decoration', 'line-height',
        'padding', 'padding-top', 'padding-right', 'padding-bottom', 'padding-left',
        'margin', 'margin-top', 'margin-right', 'margin-bottom', 'margin-left',
        'width', 'height', 'max-width',
        'border', 'border-color', 'border-style', 'border-width', 'border-collapse',
        'vertical-align', 'list-style-type', 'direction',
    ];

    /**
     * Bersihkan HTML dari editor TinyMCE agar aman dari XSS sekaligus mempertahankan format MS Word.
     */
    public static function clean(?string $html): string
    {
        $raw = trim((string) $html);
        if ($raw === '') {
            return '';
        }

        // Jika teks murni tanpa tag HTML, kembalikan langsung setelah trim
        if (! str_contains($raw, '<')) {
            return $raw;
        }

        $dom = new DOMDocument('1.0', 'UTF-8');
        $previousErrors = libxml_use_internal_errors(true);

        $wrapped = '<!DOCTYPE html><html><head><meta charset="UTF-8"></head><body><div id="__cbt_root__">' . $raw . '</div></body></html>';
        $dom->loadHTML($wrapped, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);

        libxml_clear_errors();
        libxml_use_internal_errors($previousErrors);

        $root = $dom->getElementById('__cbt_root__');
        if (! $root) {
            return trim(strip_tags($raw));
        }

        self::sanitizeNode($root);

        $output = '';
        foreach ($root->childNodes as $child) {
            $output .= $dom->saveHTML($child);
        }

        $output = trim($output);

        if (! self::hasMeaningfulContent($output)) {
            return '';
        }

        return $output;
    }

    /**
     * Periksa apakah HTML mengandung konten bermakna (teks non-kosong atau gambar inline <img>).
     */
    public static function hasMeaningfulContent(?string $html): bool
    {
        $raw = trim((string) $html);
        if ($raw === '') {
            return false;
        }

        if (preg_match('/<img\b[^>]*\bsrc\s*=\s*["\'][^"\']+["\']/i', $raw) === 1) {
            return true;
        }

        $decoded = html_entity_decode(strip_tags($raw), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        // Hapus non-breaking space (\xC2\xA0), zero-width space, dan whitespace biasa
        $cleaned = preg_replace('/[\s\x{00A0}\x{200B}-\x{200D}\x{FEFF}]+/u', '', $decoded) ?? '';

        return $cleaned !== '';
    }

    private static function sanitizeNode(DOMNode $node): void
    {
        $children = [];
        foreach ($node->childNodes as $child) {
            $children[] = $child;
        }

        foreach ($children as $child) {
            if ($child->nodeType === XML_COMMENT_NODE) {
                $node->removeChild($child);

                continue;
            }

            if (! $child instanceof DOMElement) {
                continue;
            }

            $tag = strtolower($child->tagName);

            if (in_array($tag, self::DROP_WITH_CONTENT_TAGS, true)) {
                $node->removeChild($child);

                continue;
            }

            // Rekursi ke anak terlebih dahulu sebelum unwrap
            self::sanitizeNode($child);

            if (! in_array($tag, self::ALLOWED_TAGS, true)) {
                // Unwrap: pindahkan anak-anak yang sudah bersih ke parent lalu hapus wrapper tag
                while ($child->firstChild) {
                    $node->insertBefore($child->firstChild, $child);
                }
                $node->removeChild($child);

                continue;
            }

            self::sanitizeAttributes($child, $tag);
        }
    }

    private static function sanitizeAttributes(DOMElement $element, string $tag): void
    {
        $allowed = array_merge(
            self::GLOBAL_ALLOWED_ATTRS,
            self::TAG_ALLOWED_ATTRS[$tag] ?? []
        );

        $attrNames = [];
        foreach ($element->attributes as $attr) {
            $attrNames[] = $attr->name;
        }

        foreach ($attrNames as $name) {
            $lower = strtolower($name);

            if (str_starts_with($lower, 'on') || ! in_array($lower, $allowed, true)) {
                $element->removeAttribute($name);

                continue;
            }

            $value = trim($element->getAttribute($name));

            if ($lower === 'href' || $lower === 'src') {
                $isImageSrc = $lower === 'src' && $tag === 'img';
                $normalizedUrl = self::normalizeStorageUrl($value, $isImageSrc);

                if (! self::isSafeUrl($normalizedUrl, allowDataImage: $isImageSrc)) {
                    $element->removeAttribute($name);
                } elseif ($normalizedUrl !== $value) {
                    $element->setAttribute($name, $normalizedUrl);
                }

                continue;
            }

            if ($lower === 'style') {
                $cleanStyle = self::sanitizeStyle($value);
                if ($cleanStyle === '') {
                    $element->removeAttribute($name);
                } else {
                    $element->setAttribute($name, $cleanStyle);
                }

                continue;
            }

            if ($lower === 'target' && ! in_array($value, ['_blank', '_self'], true)) {
                $element->removeAttribute($name);
            }
        }

        if ($tag === 'a' && $element->getAttribute('target') === '_blank') {
            $element->setAttribute('rel', 'noopener noreferrer');
        }
    }

    /**
     * Normalisasi URL gambar relatif hasil konversi TinyMCE (mis. "../../storage/...", "storage/...",
     * atau "http://localhost:8000/storage/...") menjadi path root-relatif "/storage/..." agar
     * selalu tampil di halaman mana pun (/guru maupun /cbt/exam/{id}/room) serta aman di HTTP/HTTPS.
     */
    private static function normalizeStorageUrl(string $url, bool $isImageSrc): string
    {
        $trimmed = trim($url);
        if (! $isImageSrc || $trimmed === '') {
            return $trimmed;
        }

        // Tangani path relatif seperti "../../storage/materials/editor-images/abc.png" atau "./storage/..."
        if (preg_match('#^(?:\.\.?/)+storage/(.+)$#i', $trimmed, $m) === 1) {
            return '/storage/' . ltrim($m[1], '/');
        }

        // Tangani path tanpa slash awal seperti "storage/materials/editor-images/abc.png"
        if (preg_match('#^storage/(.+)$#i', $trimmed, $m) === 1) {
            return '/storage/' . ltrim($m[1], '/');
        }

        // Tangani URL absolut localhost/127.0.0.1 atau host APP_URL yang mengarah ke /storage/...
        if (preg_match('#^https?://([^/]+)(/storage/.+)$#i', $trimmed, $m) === 1) {
            $host = strtolower(preg_replace('/:\d+$/', '', $m[1]) ?? $m[1]);
            $appHost = strtolower((string) parse_url((string) config('app.url'), PHP_URL_HOST));

            if (in_array($host, ['localhost', '127.0.0.1'], true) || ($appHost !== '' && $host === $appHost)) {
                return $m[2];
            }
        }

        return $trimmed;
    }

    private static function isSafeUrl(string $url, bool $allowDataImage = false): bool
    {
        $normalized = preg_replace('/[\x00-\x20]+/', '', $url) ?? '';
        if ($normalized === '') {
            return false;
        }

        if (str_starts_with($normalized, '/') || str_starts_with($normalized, '#')) {
            return ! str_starts_with($normalized, '//');
        }

        if (preg_match('/^https?:\/\//i', $normalized) === 1) {
            return true;
        }

        if ($allowDataImage && preg_match('/^data:image\/(png|jpeg|jpg|gif|webp);base64,[a-zA-Z0-9+\/=]+$/i', $normalized) === 1) {
            return true;
        }

        return false;
    }

    private static function sanitizeStyle(string $style): string
    {
        if (preg_match('/expression\s*\(|url\s*\(|@import|javascript:/i', $style) === 1) {
            return '';
        }

        $safeDeclarations = [];
        foreach (explode(';', $style) as $decl) {
            if (! str_contains($decl, ':')) {
                continue;
            }

            [$prop, $val] = explode(':', $decl, 2);
            $prop = strtolower(trim($prop));
            $val = trim($val);

            if ($prop === '' || $val === '' || ! in_array($prop, self::ALLOWED_CSS_PROPERTIES, true)) {
                continue;
            }

            // Cegah injeksi tanda kutip/karakter kontrol aneh
            if (preg_match('/[<>`{}]/', $val) === 1) {
                continue;
            }

            $safeDeclarations[] = "{$prop}: {$val}";
        }

        return implode('; ', $safeDeclarations);
    }
}
