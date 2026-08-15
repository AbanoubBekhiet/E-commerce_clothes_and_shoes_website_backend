<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\Carts\Update;
use App\Http\Requests\Carts\Create;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function addToCart(Create $request)
    {
        $validatedData = $request->validated();
        $quantity = $validatedData['quantity'] ?? 1;
        $user = Auth::user();
        
        $productVariant = ProductVariant::with('product')->find($validatedData['product_variant_id']);
        if (!$productVariant) {
            return $this->errorResponse('Product variant not found', 404);
        }
        
        if ($productVariant->quantity < $quantity) {
            return $this->errorResponse('Out of stock', 400);
        }
        
        $cart = $user->cart;
        if (!$cart) {
            $cart = Cart::create([
                'user_id' => $user->id,
                'total_price' => 0,
            ]);
        }

        $price = $productVariant->price_override ?? $productVariant->product->price;

        $cartItem = CartItem::where('cart_id', $cart->id)
            ->where('product_variant_id', $productVariant->id)
            ->first();

        if ($cartItem) {
            if ($productVariant->quantity < ($cartItem->quantity + $quantity)) {
                return $this->errorResponse('Requested quantity exceeds available stock', 400);
            }

            $cartItem->update([
                'quantity' => $cartItem->quantity + $quantity,
                'total_product_price' => $price * ($cartItem->quantity + $quantity),
            ]);
        } else {
            CartItem::create([
                'cart_id' => $cart->id,
                'product_variant_id' => $productVariant->id,
                'price_at_addition' => $price,
                'quantity' => $quantity,
                'total_product_price' => $price * $quantity,
            ]);
        }

        $cart->update([
            'total_price' => $cart->cartItems()->sum('total_product_price'),
        ]);

        return $this->successResponse(
            $cart->load('cartItems.product_variant.product'),
            'Item added to cart successfully',
            200
        );
    }

    public function updateCartItem(Update $request)
    {
        $validatedData = $request->validated();
        $user = Auth::user();
        
        $cart = $user->cart;
        if (!$cart) {
            return $this->errorResponse('Cart not found', 404);
        }

        $productVariant = ProductVariant::find($validatedData['product_variant_id']);
        if (!$productVariant) {
            return $this->errorResponse('Product variant not found', 404);
        }

        if ($productVariant->quantity < $validatedData['quantity']) {
            return $this->errorResponse('Requested quantity exceeds available stock', 400);
        }

        $cartItem = CartItem::where('cart_id', $cart->id)
            ->where('product_variant_id', $validatedData['product_variant_id'])
            ->first();

        if (!$cartItem) {
            return $this->errorResponse('Item not found in cart', 404);
        }

        if ($validatedData['quantity'] <= 0) {
            $cartItem->delete();
        } else {
            $cartItem->update([
                'quantity' => $validatedData['quantity'],
                'price_at_addition' => $validatedData['price_at_addition'],
                'total_product_price' => $validatedData['price_at_addition'] * $validatedData['quantity'],
            ]);
        }

        $cart->update([
            'total_price' => $cart->cartItems()->sum('total_product_price'),
        ]);

        return $this->successResponse(
            $cart->load('cartItems.product_variant.product'),
            'Cart item updated successfully',
            200
        );
    }

    public function deleteCartItem(Request $request)
    {
        $validatedData = $request->validate([
            'product_variant_id' => 'required|exists:product_variants,id',
        ]);

        $user = Auth::user();
        $cart = $user->cart;
        if (!$cart) {
            return $this->errorResponse('Cart not found', 404);
        }

        $cartItem = CartItem::where('cart_id', $cart->id)
            ->where('product_variant_id', $validatedData['product_variant_id'])
            ->first();

        if (!$cartItem) {
            return $this->errorResponse('Item not found in cart', 404);
        }

        $cartItem->delete();

        $cart->update([
            'total_price' => $cart->cartItems()->sum('total_product_price'),
        ]);

        return $this->successResponse(
            $cart->load('cartItems.product_variant.product'),
            'Item removed from cart successfully',
            200
        );
    }

    public function showCart(Request $request)
    {
        $user = Auth::user();
        $cart = $user->cart;
        
        if (!$cart) {
            $cart = Cart::create([
                'user_id' => $user->id,
                'total_price' => 0,
            ]);
        }

        return $this->successResponse(
            $cart->load('cartItems.product_variant.product'),
            'Cart fetched successfully',
            200
        );
    }

    public function clearCart()
    {
        $user = Auth::user();
        $cart = $user->cart;
        
        if ($cart) {
            $cart->cartItems()->delete();
            $cart->update(['total_price' => 0]);
        }

        return $this->successResponse(
            $cart ? $cart->load('cartItems') : null,
            'Cart cleared successfully',
            200
        );
    }
}
