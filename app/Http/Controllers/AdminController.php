<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Avatar;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class AdminController extends Controller
{
    public function index()
    {
        $users =User::all();
        $userCount = $users->count();
        $avatars = Avatar::all();
        $products = Product::all();
        $productCount = $products->count();
        $categories = Category::all();


        return view('dashboard.admin', compact('users', 'userCount', 'avatars', 'products', 'productCount','categories'));
    }

}
