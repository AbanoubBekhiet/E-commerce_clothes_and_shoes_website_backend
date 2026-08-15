<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Coupon;

class CouponController extends Controller
{
    /**
     * List all coupons.
     */
    public function index()
    {
        $coupons = Coupon::cursorPaginate(30);
        return $this->successResponse($coupons, 'Coupons retrieved successfully', 200);
    }

    /**
     * Create a new coupon.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:255|unique:coupons,code',
            'discount_percentage' => 'required|numeric|min:0|max:100',
            'max_uses' => 'nullable|integer|min:0',
            'expires_at' => 'nullable|date|after:now',
            'is_active' => 'nullable|boolean',
        ]);

        $coupon = Coupon::create([
            'code' => strtoupper($validated['code']),
            'discount_percentage' => $validated['discount_percentage'],
            'max_uses' => $validated['max_uses'] ?? 0,
            'expires_at' => $validated['expires_at'] ?? null,
            'is_active' => $validated['is_active'] ?? true,
        ]);

        return $this->successResponse($coupon, 'Coupon created successfully', 201);
    }

    /**
     * Update an existing coupon.
     */
    public function update(Request $request, string $id)
    {
        $coupon = Coupon::find($id);

        if (!$coupon) {
            return $this->errorResponse('Coupon not found', 404);
        }

        $validated = $request->validate([
            'code' => 'sometimes|required|string|max:255|unique:coupons,code,' . $id,
            'discount_percentage' => 'sometimes|required|numeric|min:0|max:100',
            'max_uses' => 'nullable|integer|min:0',
            'expires_at' => 'nullable|date',
            'is_active' => 'sometimes|required|boolean',
        ]);

        if (isset($validated['code'])) {
            $coupon->code = strtoupper($validated['code']);
        }
        if (isset($validated['discount_percentage'])) {
            $coupon->discount_percentage = $validated['discount_percentage'];
        }
        if (array_key_exists('max_uses', $validated)) {
            $coupon->max_uses = $validated['max_uses'] ?? 0;
        }
        if (array_key_exists('expires_at', $validated)) {
            $coupon->expires_at = $validated['expires_at'] ?? null;
        }
        if (isset($validated['is_active'])) {
            $coupon->is_active = $validated['is_active'];
        }

        $coupon->save();

        return $this->successResponse($coupon, 'Coupon updated successfully', 200);
    }

    /**
     * Delete a coupon.
     */
    public function destroy(string $id)
    {
        $coupon = Coupon::find($id);

        if (!$coupon) {
            return $this->errorResponse('Coupon not found', 404);
        }

        $coupon->delete();

        return $this->successResponse(null, 'Coupon deleted successfully', 200);
    }

    /**
     * Validate coupon code (For Client use).
     */
    public function validateCoupon(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string',
        ]);

        $coupon = Coupon::where('code', strtoupper($validated['code']))->first();

        if (!$coupon) {
            return $this->errorResponse('Coupon not found', 404);
        }

        if (!$coupon->isValid()) {
            return $this->errorResponse('Coupon is invalid or expired', 400);
        }

        return $this->successResponse([
            'code' => $coupon->code,
            'discount_percentage' => $coupon->discount_percentage,
        ], 'Coupon is valid', 200);
    }
}
