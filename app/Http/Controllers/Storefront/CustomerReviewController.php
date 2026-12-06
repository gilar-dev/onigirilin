<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Mail\ReviewSubmitted;
use App\Models\Review;
use App\Models\ReviewInvitation;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class CustomerReviewController extends Controller
{
    public function show(string $token): Response
    {
        return $this->page($this->availableInvitation($token)->exists() ? 'form' : 'unavailable', $token);
    }

    /**
     * Claim the invitation and save the review in one transaction. The conditional
     * update admits only one submission even when two requests pass validation.
     */
    public function store(Request $request, string $token): Response
    {
        if (! $this->availableInvitation($token)->exists()) {
            return $this->page('unavailable');
        }
        $data = $request->validate([
            'display_name' => ['required', 'string', 'max:80'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['required', 'string', 'max:2000'],
        ]);
        $review = DB::transaction(function () use ($token, $data): ?Review {
            if ($this->availableInvitation($token)->update(['used_at' => now()]) !== 1) {
                return null;
            }
            $invitation = ReviewInvitation::where('token_hash', hash('sha256', $token))->firstOrFail();

            return Review::create($data + [
                'order_id' => $invitation->order_id,
                'customer_id' => $invitation->order?->customer_id,
                'status' => 'pending',
            ]);
        });

        if (! $review) {
            return $this->page('unavailable');
        }

        rescue(fn () => Mail::to(config('mail.review_recipient'))->queue(new ReviewSubmitted($review)));

        return $this->page('received');
    }

    /**
     * Standalone links can remain valid until first use. Invitations linked
     * to an order also require that order to have been completed.
     *
     * @return Builder<ReviewInvitation>
     */
    private function availableInvitation(string $token): Builder
    {
        return ReviewInvitation::query()->where('token_hash', hash('sha256', $token))
            ->whereNull('used_at')
            ->where(fn (Builder $query): Builder => $query->whereNull('expires_at')->orWhere('expires_at', '>', now()))
            ->where(fn (Builder $query): Builder => $query->whereNull('order_id')
                ->orWhereHas('order', fn (Builder $orders): Builder => $orders->where('status', 'completed')));
    }

    /**
     * The URL contains a one-time token. Keep it out of referrers and search
     * results, and prevent caches from serving a form after the link is used.
     */
    private function page(string $state, string $token = ''): Response
    {
        return response()->view('storefront.reviews.create', compact('state', 'token'), $state === 'unavailable' ? 410 : 200)
            ->header('Cache-Control', 'no-store')->header('Referrer-Policy', 'no-referrer')->header('X-Robots-Tag', 'noindex');
    }
}
