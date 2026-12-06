<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(): View
    {
        return view('admin.reviews.index', ['reviews' => Review::latest()->orderByDesc('id')->paginate(20)]);
    }

    public function update(Request $request, Review $review): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,approved,rejected'],
            'is_featured' => ['boolean'],
        ]);

        $data['is_featured'] = $data['is_featured'] ?? false;
        $data['approved_by'] = $data['status'] === 'approved' ? $request->user()->id : null;
        $data['approved_at'] = $data['status'] === 'approved' ? now() : null;

        $review->update($data);

        return back()->with('status', 'Status ulasan diperbarui.');
    }

    public function destroy(Review $review): RedirectResponse
    {
        $review->delete();

        return back()->with('status', 'Ulasan telah dihapus.');
    }
}
