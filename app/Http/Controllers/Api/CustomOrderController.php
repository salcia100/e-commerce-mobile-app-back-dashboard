<?php

namespace App\Http\Controllers\Api;

use App\Models\CustomOrder;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Order;

class CustomOrderController extends Controller
{
    //Voir toutes les commandes "waiting_for_vendor" pour les vendeurs
    public function AvailableCustomOrders()
    {
        $orders = CustomOrder::with('client.avatar')->where('status', 'waiting_for_vendor')
        ->with('client')
        ->get();

        return response()->json(['CustomOrders' => $orders]);
    }



    //Créer une nouvelle commande personnalisée (côté client)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'budget' => 'required|numeric|min:0',
            'quantity' => 'required|numeric|min:1',
            'category_id' => 'required|numeric|min:0',
            'image' => 'nullable|image|max:2048', // image optionnelle
            'material' => 'nullable|String', // material optionnelle
            'color' => 'nullable|String', // color optionnelle
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:255',
            'shipping_address' => 'required|string|max:255',

        ]);

        $order = new Order();
        $order->user_id = Auth::id();
        $order->total_price = $validated['budget'];
        $order->total_quantity = $validated['quantity'];
        $order->name = $validated['name'];
        $order->phone = $validated['phone']; // pas de paiement pour les commandes personnalisées
        $order->shipping_address = $validated['shipping_address'];
        $order->status = 'pending'; // par défaut
       // $order->total_quantity = 1; // par défaut
        $order->save();

        $customOrder = new CustomOrder();
        $customOrder->order_id = $order->id; // Associer la commande personnalisée à la commande
        $customOrder->client_id = Auth::id();
        $customOrder->title = $validated['title'];
        $customOrder->description = $validated['description'];
        $customOrder->budget = $validated['budget'];
        $customOrder->quantity = $validated['quantity'];
        $customOrder->category_id = $validated['category_id'];
        $customOrder->status = 'waiting_for_vendor'; // par défaut
        $customOrder->materials = $validated['material'] ?? null; // valeur par défaut null
        $customOrder->colors= $validated['color'] ?? null; // valeur par défaut null
        // Vérifier si l'image est un fichier
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('custom_orders', 'public');
            $imageUrl = Storage::url($path); // Convertir le chemin de stockage local en URL
            $customOrder->image = "http://127.0.0.1:8000" . $imageUrl; // convertir path de storage local ->url
        }

        $customOrder->save();

        return response()->json(['message' => 'Commande personnalisée créée avec succès.', 'order' => $customOrder]);
    }


    //Un vendeur accepte une commande
    public function acceptOrder($id)
    {
        $order = CustomOrder::findOrFail($id);

        if ($order->accepted_by_vendor_id !== null) {
            return response()->json(['message' => 'Cette commande est déjà en attente de confirmation.'], 403);
        }

        $order->accepted_by_vendor_id = Auth::id();
        $order->status = 'accepted_by_vendor';
        $order->save();

        return response()->json(['message' => 'Commande acceptée. En attente de validation du client.', 'order' => $order]);
    }


    //Le client confirme le vendeur
    public function confirmVendor($id)
    {
        $order = CustomOrder::findOrFail($id);

        if ($order->client_id != Auth::id()) {
            return response()->json(['message' => 'Non autorisé.'], 403);
        }

        if ($order->accepted_by_vendor_id == null) {
            return response()->json(['message' => 'Aucun vendeur à confirmer.'], 400);
        }

        $order->status = 'confirmed';
        $order->save();

        return response()->json(['message' => 'Vendeur confirmé. Commande acceptée.', 'order' => $order]);
    }


    //Le client refuse (annule) le vendeur
    public function cancelVendor($id)
    {
        $order = CustomOrder::findOrFail($id);

        if ($order->client_id != Auth::id()) {
            return response()->json(['message' => 'Non autorisé.'], 403);
        }
        if (is_null($order->accepted_by_vendor_id)) {
            // Si aucun vendeur n'a été accepté, supprimer complètement la commande
            $order->delete();
            return response()->json(['message' => 'Commande supprimée car aucun vendeur n’était assigné.']);
        }

        $order->accepted_by_vendor_id = null;
        $order->status = 'waiting_for_vendor';
        $order->save();

        return response()->json(['message' => 'Vendeur annulé. Commande disponible à nouveau.', 'order' => $order]);
    }



    //Toutes les commandes personnalisées que ce client a envoyées.
    public function myCustomOrdersAsClient()
    {
        $user = Auth::user();

        $orders = CustomOrder::where('client_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->with('client')
            ->with('client.avatar')
            ->with('acceptedVendor')
            ->with('order')
            ->get();

        return response()->json(['MycustomOrders' => $orders]);
    }



    // Toutes les commandes personnalisées que ce vendeur a acceptées (et qu'il est censé traiter).
    public function myAcceptedCustomOrdersAsVendor()
    {
        $user = Auth::user();

        $orders = CustomOrder::where('accepted_by_vendor_id', $user->id)
            ->orderBy('updated_at', 'desc')
            ->with('client')
            ->with('client.avatar')
            ->with('category')
            ->get();

        return response()->json(['MySales' => $orders]);
    }
}
