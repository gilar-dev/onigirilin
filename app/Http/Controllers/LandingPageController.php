<?php

namespace App\Http\Controllers;

use Resend;
use App\Models\Review;
use App\Mail\ReviewSubmitted;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LandingPageController extends Controller
{
    public function __invoke(): View
    {
        $limit = 6;
        $reviewColumns = ['display_name', 'rating', 'comment', 'created_at'];
        $reviews = Review::published()->limit($limit + 1)->get($reviewColumns);

        return view('home', [
            'isAdmin' => !Auth::guest(),
            'reviews' => $reviews->take($limit),
            'hasMoreReviews' => $reviews->count() > $limit,
        ]);
    }

    public function sendEmail(): void {
        $review = new Review([
            'display_name' => 'Nori Jogja',
            'rating' => 5,
            'comment' => 'Chicken Mayo-nya enak, norinya masih renyah!',
        ]);

        $email = Resend::client(config('services.resend.key'))->emails->send([
            'from' => 'Onigirilin <' . config('mail.from.address') . '>',
            'to' => [config('mail.review_recipient')],
            'subject' => 'Onigirilin · Ulasan pelanggan baru',
            'html' => (new ReviewSubmitted($review))->render(),
        ]);

        $email->id;
    }
}
