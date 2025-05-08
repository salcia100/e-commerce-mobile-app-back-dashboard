<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Avatar;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\CustomOrder;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function index()
    {
        $users = User::all();
        $userCount = $users->count();
        $avatars = Avatar::all();
        $products = Product::all();
        $productCount = $products->count();
        $categories = Category::all();
        $orders = Order::all();
        $orderCount = $orders->count();
        $customOrder = CustomOrder::all();



        // Meilleurs vendeurs par chiffre d'affaires
        $topSellers = OrderItem::select('users.id as user_id', 'users.name', DB::raw('SUM(order_items.price) as total_revenue'))
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('users', 'products.user_id', '=', 'users.id')
            ->groupBy('users.id', 'users.name')
            ->orderByDesc('total_revenue')
            ->take(5)
            ->get();





        return view('dashboard.admin', compact('users', 'userCount', 'avatars', 'products', 'productCount', 'categories', 'orders', 'orderCount', 'topSellers', 'customOrder'));
    }
    
}
