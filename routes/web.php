<?php

use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});
Route::get('/page1',[PageController::class,'afficherPage1']);
Route::get('/page2',[PageController::class,'afficherPage2']);

Route::get('/affichage/donnees',[PageController::class,'donnees']);





Route::get('/category/form',[CategoryController::class,'ShowFormCategory']);
Route::post('/category/add',[CategoryController::class,'addCategory']);
