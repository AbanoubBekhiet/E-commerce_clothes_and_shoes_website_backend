<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductVariant;
use App\Models\Coupon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function create_order(Request $request)
    {
        $request->validate([
            'coupon_code' => 'nullable|string',
        ]);

        $user = Auth::user();
        $cart = $user->cart;

        if (!$cart || $cart->cartItems->isEmpty()) {
            return $this->errorResponse('Cart is empty', 400);
        }

        $cartItems = $cart->cartItems()->with('product_variant.product')->get();

        // Get shipping price from user's profile city
        $profile = $user->profile()->with('city')->first();
        if (!$profile || !$profile->city) {
            return $this->errorResponse('User profile or city not found', 400);
        }

        if (!$profile->city->allowed_shipping) {
            return $this->errorResponse('Shipping is not available to your city', 400);
        }

        $shippingPrice = $profile->city->shipping_price;

        // Verify coupon if provided
        $coupon = null;
        if ($request->filled('coupon_code')) {
            $coupon = Coupon::where('code', strtoupper($request->coupon_code))->first();
            if (!$coupon) {
                return $this->errorResponse('Coupon not found', 404);
            }
            if (!$coupon->isValid()) {
                return $this->errorResponse('Coupon is invalid or expired', 400);
            }
        }

        try {
            $order = DB::transaction(function () use ($user, $cart, $cartItems, $shippingPrice, $coupon) {

                $totalPrice = 0;

                // Lock each product variant row and decrement stock
                foreach ($cartItems as $cartItem) {
                    $variant = ProductVariant::lockForUpdate()->find($cartItem->product_variant_id);

                    if (!$variant || $variant->quantity < $cartItem->quantity) {
                        $productName = $variant ? $variant->product->name : 'Unknown';
                        throw new \Exception(
                            "Insufficient stock for \"{$productName}\" (requested: {$cartItem->quantity}, available: " . ($variant->quantity ?? 0) . ")"
                        );
                    }

                    // Decrement the variant stock immediately
                    $variant->decrement('quantity', $cartItem->quantity);

                    $totalPrice += $cartItem->total_product_price;
                }

                $discountAmount = 0;
                if ($coupon) {
                    // Calculate discount on items subtotal
                    $discountAmount = $totalPrice * ($coupon->discount_percentage / 100);
                    // Increment coupon usage
                    $coupon->increment('used_count');
                }

                // Create the order
                $order = Order::create([
                    'user_id' => $user->id,
                    'shipping_price' => $shippingPrice,
                    'total_price' => max(0, ($totalPrice - $discountAmount)) + $shippingPrice,
                    'status' => 'pending',
                    'coupon_id' => $coupon ? $coupon->id : null,
                    'discount_amount' => $discountAmount,
                ]);

                // Create order items from cart items
                foreach ($cartItems as $cartItem) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_variant_id' => $cartItem->product_variant_id,
                        'price_at_addition' => $cartItem->price_at_addition,
                        'quantity' => $cartItem->quantity,
                        'total_product_price' => $cartItem->total_product_price,
                    ]);
                }

                // Clear the cart after order is placed
                $cart->cartItems()->delete();
                $cart->update(['total_price' => 0]);

                return $order;
            });

            return $this->successResponse(
                $order->load('orderItems.product_variant.product', 'coupon'),
                'Order created successfully',
                201
            );
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 400);
        }
    }

    public function get_all_orders()
    {
        $orders = Order::with('orderItems.product_variant.product', 'user', 'coupon')->latest()->cursorPaginate(30);
        return $this->successResponse($orders, 'All orders fetched successfully', 200);
    }

    public function get_order($id)
    {
        $order = Order::with('orderItems.product_variant.product', 'user', 'coupon')->find($id);

        if (!$order) {
            return $this->errorResponse('Order not found', 404);
        }

        return $this->successResponse($order, 'Order fetched successfully', 200);
    }

    public function update_order_status(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled',
        ]);

        $order = Order::with('orderItems')->find($id);

        if (!$order) {
            return $this->errorResponse('Order not found', 404);
        }

        $oldStatus = $order->status;
        $newStatus = $request->status;

        // If cancelling, restore the stock back to the product variants and return coupon usage
        if ($newStatus === 'cancelled' && $oldStatus !== 'cancelled') {
            DB::transaction(function () use ($order) {
                foreach ($order->orderItems as $item) {
                    $variant = ProductVariant::lockForUpdate()->find($item->product_variant_id);
                    if ($variant) {
                        $variant->increment('quantity', $item->quantity);
                    }
                }

                if ($order->coupon_id) {
                    $coupon = Coupon::find($order->coupon_id);
                    if ($coupon) {
                        $coupon->decrement('used_count');
                    }
                }
            });
        }

        $order->update(['status' => $newStatus]);

        return $this->successResponse(
            $order->load('orderItems.product_variant.product', 'coupon'),
            'Order status updated successfully',
            200
        );
    }

    public function delete_order($id)
    {
        $order = Order::with('orderItems')->find($id);

        if (!$order) {
            return $this->errorResponse('Order not found', 404);
        }

        // If the order was not already cancelled, restore stock and coupon usage before deleting
        if ($order->status !== 'cancelled') {
            DB::transaction(function () use ($order) {
                foreach ($order->orderItems as $item) {
                    $variant = ProductVariant::lockForUpdate()->find($item->product_variant_id);
                    if ($variant) {
                        $variant->increment('quantity', $item->quantity);
                    }
                }

                if ($order->coupon_id) {
                    $coupon = Coupon::find($order->coupon_id);
                    if ($coupon) {
                        $coupon->decrement('used_count');
                    }
                }
            });
        }

        $order->delete();

        return $this->successResponse(null, 'Order deleted successfully', 200);
    }

    public function get_user_orders()
    {
        $user = Auth::user();
        $orders = $user->orders()->with('orderItems.product_variant.product', 'coupon')->latest()->cursorPaginate(30);
        return $this->successResponse($orders, 'User orders fetched successfully', 200);
    }
}
