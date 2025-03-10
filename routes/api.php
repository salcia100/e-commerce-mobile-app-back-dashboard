<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\role\AdminController;
use App\Http\Controllers\role\VendeurController;
use App\Http\Controllers\role\ClientController;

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

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('/auth/login', [AuthController::class, 'login']);
Route::post('/auth/register', [AuthController::class, 'register']);

Route::group(['middleware' => ['auth:sanctum']], function () {
    Route::get('auth/profile', [AuthController::class, 'profile']);
});

Route::get('/product/showall',[ProductController::class,'index']);

Route::get('/product/show/{id}',[ProductController::class,'show']);
Route::get('/product/search',[ProductController::class,'search']);
Route::post('/products/add',[ProductController::class,'store']);
Route::put('/product/update/{id}',[ProductController::class,'update']);
Route::delete('/product/delete/{id}',[ProductController::class,'destroy']);
Route::delete('/product/{vendor_id}',[ProductController::class,'getproductByVendor']);

Route::get('/admin/dashboard',[AdminController::class,'dashboard']);
Route::get('/vendeur/produits',[AdminController::class,'produits']);
Route::get('/client/commandes',[AdminController::class,'commandes']);