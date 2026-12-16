<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Admin melihat semua ulasan dan bisa menghapus ulasan yang tidak pantas. */
class AdminReviewController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate(['bintang' => ['nullable', 'integer', 'min:1', 'max:5']]);
        $reviews = Review::with(['product:id,name,image', 'user:id,name,email', 'order:id,reference'])
            ->when($request->integer('bintang'), fn ($q, $star) => $q->where('rating', $star))
            ->latest('id')->paginate(15)->withQueryString();

        return view('admin.reviews.index', [
            'reviews' => $reviews,
            'average' => Review::avg('rating'),
            'total' => Review::count(),
        ]);
    }

    public function destroy(Review $review): RedirectResponse
    {
        $review->delete();

        return back()->with('status', 'Ulasan dihapus.');
    }
}
