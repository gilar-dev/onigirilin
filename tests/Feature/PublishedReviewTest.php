<?php

namespace Tests\Feature;

use App\Models\Review;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublishedReviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_links_to_the_directory_only_after_six_approved_reviews(): void
    {
        $this->withoutVite();
        foreach (['pending', 'rejected'] as $status) {
            Review::create(['display_name' => 'Anonim', 'rating' => 4, 'comment' => "Private-$status", 'status' => $status]);
        }
        $this->get('/reviews')->assertOk()->assertSee('Belum ada ulasan')->assertDontSee('Private-');
        foreach (range(1, 13) as $index) {
            Review::create(['display_name' => 'Pembeli', 'rating' => 5, 'comment' => "Publik [$index]", 'status' => 'approved', 'approved_at' => now()]);
            if ($index === 6) {
                $this->get('/')->assertOk()->assertDontSee('Lihat semua ulasan');
            }
            if ($index === 7) {
                $this->get('/')->assertOk()->assertSee('Lihat semua ulasan')->assertSee('Publik [7]')->assertDontSee('Publik [1]');
            }
        }
        $this->get('/reviews')->assertOk()->assertSee('Publik [13]')->assertSee('Berikutnya')->assertDontSee('Publik [1]')->assertDontSee('Private-');
        $this->get('/reviews?page=2')->assertOk()->assertSee('Publik [1]')->assertSee('Sebelumnya')->assertDontSee('Private-');
    }
}
