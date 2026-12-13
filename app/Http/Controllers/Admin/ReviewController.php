<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $query = Review::with('product');

        // Filters
        if ($request->filled('status')) {
            if ($request->status === 'pending') $query->where('is_approved', false);
            if ($request->status === 'approved') $query->where('is_approved', true);
            if ($request->status === 'featured') $query->where('is_featured', true);
        }
        if ($request->filled('search')) {
            $query->where('customer_name', 'like', '%' . $request->search . '%')
                ->orWhere('message', 'like', '%' . $request->search . '%');
        }

        $reviews = $query->latest()->paginate(20)->withQueryString();

        $stats = [
            'total' => Review::count(),
            'pending' => Review::where('is_approved', false)->count(),
            'approved' => Review::where('is_approved', true)->count(),
            'featured' => Review::where('is_featured', true)->count(),
            'avg_rating' => round(Review::where('is_approved', true)->avg('rating') ?? 0, 1),
        ];

        return view('admin.reviews.index', compact('reviews', 'stats'));
    }

    public function approve(Review $review)
    {
        $review->update(['is_approved' => true]);
        return back()->with('success', '✅ Review approved!');
    }

    public function reject(Review $review)
    {
        $review->update(['is_approved' => false, 'is_featured' => false]);
        return back()->with('success', '✅ Review rejected!');
    }

    public function feature(Review $review)
    {
        $review->update(['is_featured' => !$review->is_featured, 'is_approved' => true]);
        $status = $review->is_featured ? 'featured' : 'unfeatured';
        return back()->with('success', "✅ Review {$status}!");
    }

    public function destroy(Review $review)
    {
        $review->delete();
        return back()->with('success', '✅ Review deleted!');
    }
}