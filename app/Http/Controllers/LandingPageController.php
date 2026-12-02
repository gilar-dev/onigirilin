<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\View\View;

class LandingPageController extends Controller
{
    public function __invoke(): View
    {
        return view('home', ['reviews' => Review::where('status', 'approved')
            ->orderByDesc('is_featured')->latest('approved_at')->limit(6)
            ->get(['display_name', 'rating', 'comment'])]);
    }
}
