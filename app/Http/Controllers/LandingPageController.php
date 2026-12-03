<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LandingPageController extends Controller
{
    public function __invoke(): View
    {
        $limit = 6;
        $reviews = Review::published()->limit($limit + 1)->get(['display_name', 'rating', 'comment']);

        return view('home', [
            'isAdmin' => !Auth::guest(),
            'reviews' => $reviews->take($limit),
            'hasMoreReviews' => $reviews->count() > $limit,
        ]);
    }
}
