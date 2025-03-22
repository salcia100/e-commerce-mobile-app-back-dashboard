<?php

namespace App\Http\Controllers\Api;

use GuzzleHttp\Psr7\Message;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\LikedProduct;

class LikedProductController extends Controller
{
    // Get all liked products for the authenticated user
    public function index()
    {
        $user = Auth::user();

        $likedProducts = LikedProduct::where('user_id', $user->id)
            ->with('product')
            ->get();

        return response()->json($likedProducts);
    }


    // Like a product
    public function store(Request $request)
    {
        $user = Auth::user();
        $product_id = $request->product_id;


        // Check if the product is already liked
        $existProduct = LikedProduct::where('user_id', $user->id)->where('product_id', $product_id)->first();

        if ($existProduct) {
            return response()->json(['Message' => 'product already exist '], 409);
        }

        // Create a new like
        $like = LikedProduct::create(['user_id'=>$user->id, 'product_id'=>$product_id]);
        return response()->json(['Message' => 'product liked avec success', 'like' => $like], 201);
    }


    // Unlike a product
    public function destroy($id)
    {
        $user = Auth::user();
        $LikedProduct = LikedProduct::where('user_id', $user->id)->where('product_id', $id)->first();

        if ($LikedProduct) {
            $LikedProduct->delete();
            return response()->json(['Message' => 'product unliked avec sucess'], 200);
        }
        return response()->json(['Message' => 'liked product not found '], 404);


    }
}
