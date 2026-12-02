<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\ReviewInvitation;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class CustomerReviewController extends Controller
{
    public function show(string $token): Response
    {
        return $this->page($this->availableInvitation($token)->exists() ? 'form' : 'unavailable', $token);
    }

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
        $saved = DB::transaction(function () use ($token, $data): bool {
            if ($this->availableInvitation($token)->update(['used_at' => now()]) !== 1) {
                return false;
            }
            $invitation = ReviewInvitation::where('token_hash', hash('sha256', $token))->firstOrFail();
            Review::create($data + ['order_id' => $invitation->order_id, 'customer_id' => $invitation->order?->customer_id, 'status' => 'pending']);

            return true;
        });

        return $this->page($saved ? 'received' : 'unavailable');
    }

    private function availableInvitation(string $token): Builder
    {
        return ReviewInvitation::where('token_hash', hash('sha256', $token))
            ->whereNull('used_at')
            ->where(fn (Builder $query): Builder => $query->whereNull('expires_at')->orWhere('expires_at', '>', now()))
            ->where(fn (Builder $query): Builder => $query->whereNull('order_id')
                ->orWhereHas('order', fn (Builder $orders): Builder => $orders->where('status', 'completed')));
    }

    private function page(string $state, string $token = ''): Response
    {
        return response()->view('customer-review', compact('state', 'token'), $state === 'unavailable' ? 410 : 200)
            ->header('Cache-Control', 'no-store')->header('Referrer-Policy', 'no-referrer')->header('X-Robots-Tag', 'noindex');
    }
}
