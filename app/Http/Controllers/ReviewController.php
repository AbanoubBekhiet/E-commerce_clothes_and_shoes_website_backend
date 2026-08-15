<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function add_review(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string',
        ]);

        $review = Review::create([
            'product_id' => $request->product_id,
            'user_id' => Auth::user()->id,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return successResponse($review,"review added successfully",201);
    }

    public function update_review(Request $request)
    {
        $request->validate([
            'review_id' => 'required|exists:reviews,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string',
        ]);

        $review = Review::where('id', $request->review_id)->where('user_id', Auth::user()->id)->first();
        if (!$review) {
            return errorResponse("review not found",404);
        }
        $review->update([
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return successResponse($review,"review updated successfully",200);
    }

    public function delete_review(Request $request)
    {
        $request->validate([
            'review_id' => 'required|exists:reviews,id',
        ]);

        $review = Review::where('id', $request->review_id)->where('user_id', Auth::user()->id)->first();
        if (!$review) {
            return errorResponse("review not found",404);
        }
        $review->delete();

        return successResponse(null,"review deleted successfully",200);
    }

    public function get_product_reviews(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        $reviews = Review::where('product_id', $request->product_id)->cursorPaginate(30);

        return successResponse($reviews,"reviews",200);
    }

    public function get_user_reviews()
    {
        $reviews = Review::where('user_id', Auth::user()->id)->with('product')->cursorPaginate(30);

        return successResponse($reviews,"reviews",200);
    }
}
