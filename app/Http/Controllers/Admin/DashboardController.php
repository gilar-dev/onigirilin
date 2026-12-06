<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bundle;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\Review;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'productCount' => Product::count(),
            'bundleCount' => Bundle::count(),
            'activePromotionCount' => Promotion::where('is_active', true)->count(),
            'pendingReviewCount' => Review::where('status', 'pending')->count(),
        ]);
    }
}
