<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Cart;
use \DB;

class CartController extends Controller
{
    //Add Product to Cart
    public function addToCart(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',  // Ensure product_id exists in the products table
            'quantity' => 'required|integer|min:1'  // Quantity must be at least 1
        ]);

        // Get the correct price from the database
        $product = Product::find($request->product_id);

        $cartItem = Cart::updateOrCreate( //If the product already exists in the user's cart, it updates the quantity.Otherwise, it creates a new cart item.
            ['user_id' => auth()->id(), 'product_id' => $request->product_id],
            ['quantity' => DB::raw('quantity + ' . $request->quantity), 'price' => $product->price,]//to increment the quantity in the database.
        );

        return response()->json(['message' => 'Product added to cart', 'cart' => $cartItem]);
    }

    //Get Cart Items
    public function getCart()
    {
        //Fetches all cart items belonging to the authenticated user. with('product') to include product details .
        $cartItems = Cart::where('user_id', auth()->id())->with('product')->get();
        //Returns the cart items as JSON.
        return response()->json($cartItems);
    }

    //Update Cart Item Quantity
    public function updateCart(Request $request, $id)
    {
        //Validates the new quantity.
        $request->validate(['quantity' => 'required|integer|min:1']);
        //Finds the cart item by ID (ensures it belongs to the logged-in user).
        $cartItem = Cart::where('user_id', auth()->id())->where('id', $id)->first();
        if (!$cartItem)
            //If it doesn't exist, returns 404 Not Found.
            return response()->json(['message' => 'Cart item not found'], 404);
        //Updates the quantity and returns a success response.
        $cartItem->update(['quantity' => $request->quantity]);

        return response()->json(['message' => 'Cart updated', 'cart' => $cartItem]);
    }

    //Remove Product from Cart
    public function removeFromCart($id)
    {
        //Searches for the cart item by its ID.
        $cartItem = Cart::where('user_id', auth()->id())->where('id', $id)->first();
        if (!$cartItem)
            return response()->json(['message' => 'Cart item not found'], 404);
        //Deletes the item from the cart and sends a confirmation response.
        $cartItem->delete();

        return response()->json(['message' => 'Item removed from cart']);
    }

}
