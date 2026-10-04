<?php

namespace Tests\Unit;

use App\Models\AcademicMaterial;
use App\Models\Post;
use App\Support\TextHelper;
use PHPUnit\Framework\TestCase;

class TextHelperTest extends TestCase
{
    public function test_excerpt_cleans_html_entities_and_nbsp(): void
    {
        $input = '<p>asaasas : sds sd sds ds ds a a s &nbsp; a &nbsp; &nbsp; &nbsp; sadddddddddddddddd &nbsp; &nbsp; &nbsp; &nbsp; &amp; tes</p>';
        $output = TextHelper::excerpt($input, 150);

        $this->assertStringNotContainsString('&nbsp;', $output);
        $this->assertStringNotContainsString('&amp;', $output);
        $this->assertStringNotContainsString('<p>', $output);
        $this->assertStringNotContainsString('</p>', $output);
        $this->assertStringContainsString('asaasas : sds sd sds ds ds a a s a sadddddddddddddddd & tes', $output);
    }

    public function test_excerpt_handles_empty_or_null(): void
    {
        $this->assertSame('', TextHelper::excerpt(null));
        $this->assertSame('', TextHelper::excerpt(''));
    }
}
