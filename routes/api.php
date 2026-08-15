<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\SizeController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\FavouritController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SubAdminController;
use App\Http\Controllers\CouponController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/forgot-password', [AuthController::class, 'forgetPassword']);
Route::post('/validate-otp', [AuthController::class, 'validateOtp']);
Route::post('/reset-password', [AuthController::class, 'resetPassword']);

Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/{id}', [CategoryController::class, 'show']);

Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{id}', [ProductController::class, 'show']);

Route::get('/cities', [CityController::class, 'index']);
Route::get('/cities/{id}', [CityController::class, 'show']);

Route::get('/sizes', [SizeController::class, 'index']);
Route::get('/sizes/{id}', [SizeController::class, 'show']);

Route::get('/reviews/product', [ReviewController::class, 'get_product_reviews']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/email/verification-notification', [AuthController::class, 'resendVerificationEmail']);
    Route::post('/email/verify', [AuthController::class, 'verifyEmail']);

    Route::get('/cart', [CartController::class, 'showCart']);
    Route::post('/cart', [CartController::class, 'addToCart']);
    Route::match(['put', 'patch'], '/cart/item', [CartController::class, 'updateCartItem']);
    Route::delete('/cart/item', [CartController::class, 'deleteCartItem']);
    Route::post('/cart/clear', [CartController::class, 'clearCart']);

    Route::get('/favourites', [FavouritController::class, 'get_favourit']);
    Route::post('/favourites', [FavouritController::class, 'add_to_favourit']);
    Route::delete('/favourites', [FavouritController::class, 'remove_from_favourit']);
    Route::post('/favourites/check', [FavouritController::class, 'is_favourit']);

    Route::get('/reviews/user', [ReviewController::class, 'get_user_reviews']);
    Route::post('/reviews', [ReviewController::class, 'add_review']);
    Route::match(['put', 'patch'], '/reviews', [ReviewController::class, 'update_review']);
    Route::delete('/reviews', [ReviewController::class, 'delete_review']);

    Route::post('/orders', [OrderController::class, 'create_order']);
    Route::get('/orders/user', [OrderController::class, 'get_user_orders']);
    Route::get('/orders/{id}', [OrderController::class, 'get_order']);

    Route::post('/coupons/validate', [CouponController::class, 'validateCoupon']);

    Route::middleware('determineRole:admin,sub_admin')->group(function () {
        Route::post('/products', [ProductController::class, 'store']);
        Route::match(['put', 'patch'], '/products/{id}', [ProductController::class, 'update']);
        Route::delete('/products/{id}', [ProductController::class, 'destroy']);

        Route::post('/categories', [CategoryController::class, 'store']);
        Route::match(['put', 'patch'], '/categories/{id}', [CategoryController::class, 'update']);
        Route::delete('/categories/{id}', [CategoryController::class, 'destroy']);

        Route::post('/sizes', [SizeController::class, 'store']);
        Route::match(['put', 'patch'], '/sizes/{id}', [SizeController::class, 'update']);
        Route::delete('/sizes/{id}', [SizeController::class, 'destroy']);

        Route::get('/orders', [OrderController::class, 'get_all_orders']);
        Route::match(['put', 'patch'], '/orders/{id}/status', [OrderController::class, 'update_order_status']);

        Route::get('/coupons', [CouponController::class, 'index']);
        Route::post('/coupons', [CouponController::class, 'store']);
        Route::match(['put', 'patch'], '/coupons/{id}', [CouponController::class, 'update']);
        Route::delete('/coupons/{id}', [CouponController::class, 'destroy']);
    });

    Route::middleware('determineRole:admin')->group(function () {
        Route::post('/cities', [CityController::class, 'store']);
        Route::match(['put', 'patch'], '/cities/{id}', [CityController::class, 'update']);
        Route::delete('/cities/{id}', [CityController::class, 'destroy']);

        Route::delete('/orders/{id}', [OrderController::class, 'delete_order']);

        Route::get('/sub-admins', [SubAdminController::class, 'index']);
        Route::post('/sub-admins', [SubAdminController::class, 'store']);
        Route::match(['put', 'patch'], '/sub-admins/{id}', [SubAdminController::class, 'update']);
        Route::delete('/sub-admins/{id}', [SubAdminController::class, 'destroy']);
    });
});
