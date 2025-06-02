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
use Carbon\Carbon;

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


        // Groupement par mois
        $monthlyEarnings = Order::selectRaw('MONTH(created_at) as month, SUM(total_price) as total')
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month');//Summaries with month/value pairs

        $monthlyLabels = [];
        $monthlyData = [];
        $adminEarnings = []; // 10% des ventes

        foreach (range(1, 6) as $month) {
            $monthlyLabels[] = Carbon::create()->month($month)->format('M'); // convert a month number into a month name
            $monthlyData[] = $monthlyEarnings[$month] ?? 0;
            $adminEarnings[] = round(($monthlyEarnings[$month] ?? 0) * 0.10, 2); // 10% arrondi à 2 décimales
        }


        // Meilleurs vendeurs par chiffre d'affaires
        $topSellers = OrderItem::select('users.id as user_id', 'users.name', DB::raw('SUM(order_items.price) as total_revenue'))
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('users', 'products.user_id', '=', 'users.id')
            ->groupBy('users.id', 'users.name')
            ->orderByDesc('total_revenue')
            ->take(5)
            ->get();





        return view('dashboard.admin', compact('users', 'userCount', 'avatars', 'products', 'productCount', 'categories', 'orders', 'orderCount', 'topSellers', 'customOrder', 'monthlyLabels', 'monthlyData', 'adminEarnings'));
    }

}
