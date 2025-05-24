<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\LikedProductController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\PaymeePaymentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AvatarController;
use App\Http\Controllers\Api\CustomOrderController;
use App\Models\User;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/
Route::post('/auth/login', [AuthController::class, 'login']);
Route::post('/auth/register', [AuthController::class, 'register']);
Route::delete('/users/delete/{id}', [AuthController::class, 'deleteUser']);
//product(for everyone)
Route::get('/product/showall', [ProductController::class, 'index']);
Route::get('/product/search', [ProductController::class, 'search']);

//category(for everyone)
Route::get('/categories/mainCategories/show', [CategoryController::class, 'mainCategories']);
Route::get('/categories/{id}/subCategories/show', [CategoryController::class, 'subCategoriesParCategorie']);
Route::get('/categories/{id}/products', [CategoryController::class, 'productsByCategory']);

//filter
Route::post('/products/filter', [ProductController::class, 'filter']);

Route::post('/avatars/add', [AvatarController::class, 'store']);  // Ajouter un avatar
Route::delete('/avatars/{id}', [AvatarController::class, 'destroy']);  // Supprimer un avatar
Route::post('/avatars/update/{id}', [AvatarController::class, 'update']);



Route::group(['middleware' => ['auth:sanctum']], function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::get('/avatars', [AvatarController::class, 'index']);  // Afficher tous les avatars
    Route::post('auth/profile/update', [AuthController::class, 'updateAvatar']);

    //profile
    Route::get('auth/profile', [AuthController::class, 'profile']);
    Route::post('auth/send-verification-request', [AuthController::class, 'sendVerificationRequest']);


    //cart
    Route::post('/cart/add', [CartController::class, 'addToCart']);
    Route::get('/cart', [CartController::class, 'getCart']);


    // liste des produits de category Accessible par tous
    //Route::get('/categories/{id}/products', [CategoryController::class, 'productsByCategory']);
    Route::get('/categories/show', [CategoryController::class, 'index']);


    //product
    Route::get('/product/show/{id}', [ProductController::class, 'show']);
    Route::post('/product/review', [ProductController::class, 'addReview']);





    //cart
    Route::put('/cart/update/{id}', [CartController::class, 'updateCart']);
    Route::delete('/cart/remove/{id}', [CartController::class, 'removeFromCart']);
    Route::get('/cart/{id}', [CartController::class, 'getOneCartItem']);
    Route::put('/cart/incrementquantity/{id}', [CartController::class, 'incrementquantity']);
    Route::put('/cart/decrementquantity/{id}', [CartController::class, 'decrementquantity']);


    //checkout
    Route::post('/checkout', [OrderController::class, 'checkout']);
    Route::get('/payment-success', [OrderController::class, 'paymentSuccess']);
    Route::get('/checkout-failed', [OrderController::class, 'checkoutFailed']);

    Route::post('/checkoutPendingOrder/{order_id}', [OrderController::class, 'checkoutPendingOrder']);
    Route::post('/pay-on-delivery/{orderId}', [OrderController::class, 'payOnDelivery']);



    //commande
    Route::get('/orders', [OrderController::class, 'getAllOrders']);
    Route::get('/order/{id}', [OrderController::class, 'getOrderById']);

    //likes
    Route::get('/likes', [LikedProductController::class, 'index']);
    Route::Post('/likes/add', [LikedProductController::class, 'store']);
    Route::delete('/likes/delete/{id}', [LikedProductController::class, 'destroy']);

    //product
    Route::post('/products/add', [ProductController::class, 'store']);
    Route::put('/product/update/{id}', [ProductController::class, 'update']);
    Route::delete('/product/delete/{id}', [ProductController::class, 'destroy']);
    Route::get('/VendorProducts', [ProductController::class, 'getproductByVendor']);
    Route::get('/vendorOrders', [OrderController::class, 'getVendorOrders']);

    //CustomOrder
    Route::get('/custom-orders/available', [CustomOrderController::class, 'availableCustomOrders']);
    Route::post('/custom-orders/add', [CustomOrderController::class, 'store']);
    Route::post('/custom-orders/{id}/accept-order', [CustomOrderController::class, 'acceptOrder']);
    Route::post('/custom-orders/{id}/confirm-vendor', [CustomOrderController::class, 'confirmVendor']);
    Route::post('/custom-orders/{id}/cancel-vendor', [CustomOrderController::class, 'cancelVendor']);
    Route::get('/custom-orders/my-custom-orders', [CustomOrderController::class, 'myCustomOrdersAsClient']);
    Route::get('/custom-orders/my-custom-sales', [CustomOrderController::class, 'myAcceptedCustomOrdersAsVendor']);





    Route::get('/notifications', function (Request $request) {
        return $request->user()->notifications()->latest()->get();
    });


});

//admin
Route::post('/admin/product/{id}/approve', [ProductController::class, 'approveProduct']);
Route::post('/admin/product/{id}/reject', [ProductController::class, 'rejectProduct']);
Route::post('/categories/add', [CategoryController::class, 'store']);
Route::post('/categories/update/{id}', [CategoryController::class, 'update']);
Route::delete('/categories/delete/{id}', [CategoryController::class, 'destroy']);


// Route to verify seller
Route::post('/verify-seller/{user}', [AuthController::class, 'verifySeller']);

// Route to unverify seller
Route::post('/unverify-seller/{user}', [AuthController::class, 'unverifySeller']);





