<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use App\Models\Cart;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Srmklive\PayPal\Services\PayPal as PayPalClient;
use Stripe\Stripe;
use Stripe\Checkout\Session;
use Illuminate\Support\Facades\Auth;



class OrderController extends Controller
{
    public function checkout(Request $request)
    {

        // Vérifier si l'utilisateur est connecté
        $user = Auth::user();
        if (!$user) {
            return response()->json(['error' => 'Utilisateur non authentifié'], 401);
        }

        // Valider les entrées (l'adresse est requise)
        $request->validate([
            'shipping_address' => 'required',
            'name' => 'required',
            'phone' => 'required',
            'payment_method' => 'required',
        ]);

        // Get the user's cart items
        $cartItems = Cart::where('user_id', $user->id)->get();

        if ($cartItems->isEmpty()) {
            return response()->json(['error' => 'cart is Empty'], 400);
        }

        // Calculate total price
        $totalPrice = 0;
        $totalQuantity = 0;
        $lineItems = [];
        $orderItems = [];

        foreach ($cartItems as $cartItem) {
            $product = Product::find($cartItem->product_id);

            //Add to total price
            $totalPrice += $product->price * $cartItem->quantity;

            //Add to total quantity
            $totalQuantity += $cartItem->quantity;

            // Prepare items for Stripe checkout
            $lineItems[] = [
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => [
                        'name' => $product->name,
                    ],
                    'unit_amount' => $product->price * 100, // Convert to cents
                ],
                'quantity' => $cartItem->quantity,
            ];

            // Prepare order items
            $orderItems[] = [
                'product_id' => $cartItem->product_id,
                'quantity' => $cartItem->quantity,
                'price' => $product->price * $cartItem->quantity,
            ];
        }


        //Create the order (status: pending)
        $order = Order::create([
            'user_id' => $user->id,
            'total_price' => $totalPrice,
            'status' => 'pending', // Not paid yet
            'shipping_address' => $request->shipping_address ?? 'Not provided',
            'name' => $request->name ?? 'none',
            'phone' => $request->phone ?? 'none',
            'total_quantity' => $totalQuantity,
            'payment_method' => $request->payment_method ?? 'cash_on_delivery',

        ]);

        // Store order items
        foreach ($orderItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
            ]);
        }


        // Clear the user's cart after order is created
        Cart::where('user_id', $user->id)->delete();



        // Redirect user to Stripe Checkout
        Stripe::setApiKey(env('STRIPE_SECRET'));

        $session = Session::create([
            'payment_method_types' => ['card'],
            'line_items' => $lineItems,
            'mode' => 'payment',
            'success_url' => url('/api/payment-success?order_id=' . $order->id),
            'cancel_url' => url('/api/checkout-failed'),
        ]);

        return response()->json(['url' => $session->url, 'order_id' => $order->id], 200);
    }

    public function paymentSuccess(Request $request)
    {
        $order = Order::find($request->order_id);
        if ($order) {
            $order->update(['status' => 'paid']);
            // Check if this order has a related custom order
            if ($order->customOrder) {
                $order->customOrder->status = 'paid';
                $order->customOrder->save();
            }
            return response()->json(['message' => 'Payment successful']);
        }

        return response()->json(['error' => 'Order not found'], 404);
    }

    public function checkoutFailed()
    {
        return response()->json(['message' => 'Payment failed'], 400);
    }




    public function getAllOrders()
    {
        try {
            // Récupérer l'utilisateur connecté
            $user = Auth::user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Utilisateur non authentifié'
                ], 401);
            }

            // Récupérer les commandes du client avec les produits commandés
            $orders = Order::where('user_id', $user->id)
                ->whereDoesntHave('customOrder') // Exclure les commandes personnalisées
                ->with(['orderItem.product']) // Charger les produits commandés
                ->orderBy('created_at', 'desc') // Trier par date décroissante (dernières commandes en premier)
                ->get();

            return response()->json([
                'success' => true,
                'orders' => $orders
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des commandes',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    public function getOrderById($id)
    {
        // pour trouver la commande par son ID
        $order = Order::with('orderItem.product') // Charger les éléments de la commande
            ->find($id);

        // Vérifier si la commande existe
        if ($order) {
            return response()->json([
                'success' => true,
                'order' => $order
            ], 200);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Commande non trouvée'
            ], 404);
        }
    }


    public function getVendorOrders()
    {
        $vendorId = Auth::id();

        $orders = Order::whereHas('orderItem.product', function ($query) use ($vendorId) {
            $query->where('user_id', $vendorId);
        })
            ->with([
                'orderItem' => function ($query) use ($vendorId) {
                    $query->whereHas('product', function ($q) use ($vendorId) {
                        $q->where('user_id', $vendorId);
                    })->with('product');
                }
            ])
            ->get();

        return response()->json($orders);
    }










    ////pour les  commendes deja cree mais pas encore payees et les custom_orders
    public function checkoutPendingOrder($orderId)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['error' => 'Utilisateur non authentifié'], 401);
        }

        // Récupérer l'ordre
        $order = Order::with(['orderItem', 'customOrder'])
            ->where('id', $orderId)
            ->where('user_id', $user->id)
            ->where('status', 'pending')
            ->first();

        if (!$order) {
            return response()->json(['error' => 'Order non trouvé ou déjà payé'], 404);
        }

        $lineItems = [];

        // Cas 1 : commande personnalisée
        if ($order->customOrder) {
            $custom = $order->customOrder;

            $lineItems[] = [
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => [
                        'name' => $custom->title ?? 'Commande personnalisée',
                    ],
                    'unit_amount' => $custom->budget * 100,
                ],
                'quantity' => $custom->quantity,
            ];
        }

        // Cas 2 : commande classique avec plusieurs produits
        elseif ($order->orderItem && $order->orderItem->count() > 0) {
            foreach ($order->orderItem as $item) {
                $product = Product::find($item->product_id);
                if (!$product)
                    continue;

                $lineItems[] = [
                    'price_data' => [
                        'currency' => 'usd',
                        'product_data' => [
                            'name' => $product->name,
                        ],
                        'unit_amount' => $product->price * 100,
                    ],
                    'quantity' => $item->quantity,
                ];
            }
        } else {
            return response()->json(['error' => 'Aucun article lié à cette commande'], 400);
        }

        //  Met à jour la méthode de paiement
        $order->payment_method = 'stripe';
        $order->save();

        // Stripe
        Stripe::setApiKey(env('STRIPE_SECRET'));

        $session = Session::create([
            'payment_method_types' => ['card'],
            'line_items' => $lineItems,
            'mode' => 'payment',
            'success_url' => url('/api/payment-success?order_id=' . $order->id),
            'cancel_url' => url('/api/checkout-failed'),
        ]);

        return response()->json(['url' => $session->url, 'order_id' => $order->id], 200);
    }


    public function payOnDelivery($orderId)
    {
        $user = Auth::user();

        $order = Order::where('id', $orderId)
            ->where('user_id', $user->id)
            ->where('status', 'pending')
            ->first();

        if (!$order) {
            return response()->json(['error' => 'Commande non trouvée'], 404);
        }

        // Met à jour la commande
        $order->payment_method = 'cash_on_delivery';
        $order->status = 'awaiting_delivery'; // ou ce que tu veux
        $order->save();

        return response()->json(['message' => 'Commande mise à jour avec paiement à la livraison.'], 200);
    }



}
