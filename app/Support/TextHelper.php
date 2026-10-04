<?php

namespace App\Support;

use Illuminate\Support\Str;

class TextHelper
{
    /**
     * Clean HTML text into a clean plain-text excerpt without HTML tags or entities like &nbsp;.
     */
    public static function excerpt(?string $html, int $limit = 130): string
    {
        if (empty($html)) {
            return '';
        }

        // 1. Strip HTML tags
        $clean = strip_tags($html);

        // 2. Decode entities (e.g. &nbsp;, &amp;, &quot;, &lt;, &gt;)
        $clean = html_entity_decode($clean, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $clean = html_entity_decode($clean, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        // 3. Replace non-breaking spaces and zero-width spaces with standard space
        $clean = str_replace(["\xc2\xa0", "\u{00a0}", "\u{200b}", '&nbsp;'], ' ', $clean);

        // 4. Collapse consecutive spaces, newlines, and tabs into a single space
        $clean = preg_replace('/\s+/u', ' ', $clean);

        // 5. Trim and apply limit
        return Str::limit(trim($clean), $limit);
    }
}
