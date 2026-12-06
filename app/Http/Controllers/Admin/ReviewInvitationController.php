<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ReviewInvitation;
use Illuminate\Http\RedirectResponse;

class ReviewInvitationController extends Controller
{
    /**
     * Return the shareable token once. Only its hash belongs in the invitation table.
     */
    public function __invoke(): RedirectResponse
    {
        $token = bin2hex(random_bytes(32));
        ReviewInvitation::create(['token_hash' => hash('sha256', $token)]);

        return to_route('admin.reviews.index')->with('invitation_url', route('customer-reviews.show', $token));
    }
}
