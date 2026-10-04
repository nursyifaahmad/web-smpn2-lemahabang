<?php

namespace Tests\Unit;

use App\Models\AcademicMaterial;
use App\Models\Post;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class NewBadgeAndTimestampTest extends TestCase
{
    public function test_is_new_returns_true_for_recent_material_and_false_for_old(): void
    {
        $recentMaterial = new AcademicMaterial();
        $recentMaterial->created_at = Carbon::now()->subDays(2);
        $this->assertTrue($recentMaterial->is_new);

        $oldMaterial = new AcademicMaterial();
        $oldMaterial->created_at = Carbon::now()->subDays(4);
        $this->assertFalse($oldMaterial->is_new);
    }

    public function test_is_new_returns_true_for_recent_post_and_false_for_old(): void
    {
        $recentPost = new Post();
        $recentPost->published_at = Carbon::now()->subHours(12);
        $this->assertTrue($recentPost->is_new);

        $oldPost = new Post();
        $oldPost->published_at = Carbon::now()->subDays(5);
        $this->assertFalse($oldPost->is_new);
    }

    public function test_formatted_published_at_produces_indonesian_timestamp_format(): void
    {
        $material = new AcademicMaterial();
        $material->created_at = Carbon::parse('2026-10-04 10:30:00', 'Asia/Jakarta');

        $expected = 'Published on : 10.30 WIB, Minggu, 04 Oktober 2026';
        $this->assertSame($expected, $material->formatted_published_at);

        $post = new Post();
        $post->published_at = Carbon::parse('2026-10-04 10:30:00', 'Asia/Jakarta');
        $this->assertSame($expected, $post->formatted_published_at);
    }
}
