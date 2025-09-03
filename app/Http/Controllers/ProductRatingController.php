<?php

namespace App\Http\Controllers;

use App\Models\ProductRating;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductRatingController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // التحقق من أن الزبون مسجل دخول
        if (!Auth::guard('customer')->check()) {
            return redirect()->back()->with('error', 'You must be logged in to rate a product.');
        }

        $request->validate([
            'product_id' => 'required|exists:products,id',
            'rating' => 'required|integer|min:1|max:5',
        ]);

        $customer = Auth::guard('customer')->user();

        // تحديث التقييم إن وجد أو إنشاؤه
        ProductRating::updateOrCreate(
            [
                'product_id' => $request->product_id,
                'customer_id' => $customer->id,
            ],
            [
                'rating' => $request->rating,
            ]
        );

        return redirect()->back()->with('success', 'Thank you for your rating!');
    }
}
