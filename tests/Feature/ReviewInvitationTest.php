<?php

namespace Tests\Feature;

use App\Models\Review;
use App\Models\ReviewInvitation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReviewInvitationTest extends TestCase
{
    use RefreshDatabase;

    public function test_independent_invitations_remain_active_until_the_first_valid_review(): void
    {
        $this->withoutVite();
        $issue = route('admin.review-invitations.store');
        $this->post($issue)->assertRedirect(route('login'));
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->post($issue)->assertSessionHas('invitation_url');
        $old = session('invitation_url');
        $this->post($issue)->assertSessionHas('invitation_url');
        $link = session('invitation_url');
        $this->assertNotSame($old, $link);
        $this->travel(1)->years();
        $this->post(route('admin.logout'));
        $this->get($old)->assertOk();
        $this->get($link)->assertOk()->assertSee('Nama tampilan');
        $this->post($link, ['rating' => 9])->assertSessionHasErrors(['display_name', 'rating', 'comment']);
        $this->assertEquals(2, ReviewInvitation::whereNull('used_at')->count());
        $data = ['display_name' => 'Nori Jogja', 'rating' => 5, 'comment' => 'Isian favorit saya'];
        $this->post($link, $data)->assertOk()->assertSee('Terima kasih');
        $this->post($link, $data)->assertGone();
        $this->assertSame('pending', Review::sole()->status);
        $this->get('/')->assertOk()->assertDontSee($data['comment']);
        $this->actingAs($admin)->patch(route('admin.reviews.update', Review::sole()), ['status' => 'approved'])->assertRedirect();
        $this->get('/')->assertOk()->assertSee($data['comment']);
        $this->get($link)->assertGone();
        $this->get($old)->assertOk();
    }
}
