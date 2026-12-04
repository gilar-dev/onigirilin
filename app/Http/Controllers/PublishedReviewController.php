<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\View\View;

class PublishedReviewController extends Controller
{
    public function __invoke(): View
    {
        return view('published-reviews', [
            'reviews' => Review::published()->paginate(12, ['display_name', 'rating', 'comment', 'created_at']),
        ]);
    }
}
