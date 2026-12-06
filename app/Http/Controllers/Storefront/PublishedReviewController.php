<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\View\View;

class PublishedReviewController extends Controller
{
    public function __invoke(): View
    {
        return view('storefront.reviews.index', [
            'reviews' => Review::published()->paginate(12, ['display_name', 'rating', 'comment', 'created_at']),
        ]);
    }
}
