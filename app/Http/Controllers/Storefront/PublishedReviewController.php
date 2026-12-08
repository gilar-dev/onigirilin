<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\View\View;

class PublishedReviewController extends Controller
{
    /**
     * Get reviews landing page
     * @return View
     */
    public function __invoke(): View
    {
        $columns = ['displpay_name', 'rating', 'comment', 'created_at'];

        return view('storefront.reviews.index', [
            'reviews' => Review::published()->paginate(12, $columns)
        ]);
    }
}
