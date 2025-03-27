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

        // Vérifiez si le produit existe déjà dans le panier
        $cartItem = Cart::where('user_id', auth()->id())
            ->where('product_id', $request->product_id)
            ->first();

        if ($cartItem) {
            // Si le produit existe, mettez à jour la quantité
            $cartItem->quantity += $request->quantity;
            $cartItem->save();
        } else {
            // Sinon, créez un nouvel élément dans le panier
            $cartItem = Cart::create([
                'user_id' => auth()->id(),
                'product_id' => $request->product_id,
                'quantity' => $request->quantity,
                'price' => $product->price,
            ]);
        }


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

    public function getOneCartItem($id)
    {
        // Récupère un seul élément du panier pour l'utilisateur authentifié, basé sur l'ID du panier.
        $cartItem = Cart::where('user_id', auth()->id())->where('id', $id)->with('product')->first();

        // Vérifie si l'élément a été trouvé
        if ($cartItem) {
            return response()->json($cartItem);
        } else {
            return response()->json(['message' => 'Item not found'], 404);
        }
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



    public function incrementquantity($id)
    {
        $cartItem = Cart::where('user_id', auth()->id())->where('id', $id)->first();
        if (!$cartItem) {
            return response()->json(['message' => 'Cart item not found'], 404);
        }
        $cartItem->increment('quantity');
        return response()->json(['message' => 'Cart updated', 'cart' => $cartItem]);
    }
    public function decrementquantity($id)
    {
        $cartItem = Cart::where('user_id', auth()->id())->where('id', $id)->first();
        if (!$cartItem) {
            return response()->json(['message' => 'Cart item not found'], 404);
        }
        $cartItem->decrement('quantity');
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
