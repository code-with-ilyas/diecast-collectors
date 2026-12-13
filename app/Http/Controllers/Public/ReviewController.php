<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'nullable|exists:products,id',
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'nullable|string|max:20',
            'customer_city' => 'nullable|string|max:100',
            'rating' => 'required|integer|min:1|max:5',
            'message' => 'required|string|min:10|max:1000',
        ]);

        Review::create([
            'product_id' => $validated['product_id'] ?? null,
            'customer_name' => $validated['customer_name'],
            'customer_phone' => $validated['customer_phone'] ?? null,
            'customer_city' => $validated['customer_city'] ?? null,
            'rating' => $validated['rating'],
            'message' => $validated['message'],
            'is_approved' => false,
            'is_featured' => false,
        ]);

        return back()->with('review_success', '✅ Shukriya! Aap ka review receive ho gaya. Admin approval ke baad public dikhega.');
    }
}