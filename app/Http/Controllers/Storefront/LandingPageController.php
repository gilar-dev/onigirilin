<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Bundle;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LandingPageController extends Controller
{
    /**
     * Fetch one extra review to decide whether to link to the full directory
     * without counting every published review on each visit.
     */
    public function __invoke(): View
    {
        $limit = 6;
        $reviewColumns = ['display_name', 'rating', 'comment', 'created_at'];
        $reviews = Review::published()->limit($limit + 1)->get($reviewColumns);

        return view('storefront.home', [
            'isAdmin' => Auth::user()?->isAdmin() ?? false,
            'products' => Product::visible()->orderBy('sort_order')->orderBy('name')->get(),
            'hasManagedBundles' => Bundle::query()->exists(),
            'bundles' => Bundle::visible()->with('products')->orderBy('sort_order')->orderBy('id')->get(),
            'reviews' => $reviews->take($limit),
            'hasMoreReviews' => $reviews->count() > $limit,
        ]);
    }
}
