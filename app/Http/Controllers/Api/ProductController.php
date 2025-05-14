<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;



class ProductController extends Controller
{
    // Afficher la liste des produits
    public function index()
    {
        return Product::where('status', 'approved')->inRandomOrder()->get();
    }


    public function store(Request $request)                        //ajouter produit
    {
        $request->validate([

            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'image' => 'required|max:2048', // Accepte soit une URL, soit un fichier
            'category_id' => 'sometimes|integer|min:0',
            'color' => 'nullable|array',
            'color.*' => 'string',
            'size' => 'nullable|array',
            'size.*' => 'string',
            'rating' => 'nullable|numeric|min:0|max:5',
            'review' => 'nullable|string',

        ]);
        /*$imagePath = $request->file('image')->store('product', 'public');  //******storage
        $imageUrl = Storage::url($imagePath);*/

        // Vérifier si l'image est un fichier ou une URL
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('product', 'public');
            $imageUrl = Storage::url($imagePath);
        } else {
            $imageUrl = $request->input('image'); // URL directement enregistrée
        }


        $product = Product::create([
            'name' => $request->input('name'),
            'description' => $request->input('description'),
            'price' => $request->input('price'),
            'stock' => $request->input('stock'),
            'image' => "http://127.0.0.1:8000" . $imageUrl,  // convertir path de storage local ->url
            'user_id' => auth()->id(),
            'category_id' => $request->input('category_id'),
            'color' => json_encode($request->input('color')),
            'size' => json_encode($request->input('size')),
            'rating' => $request->input('rating', 0),


        ]);

        return response()->json([
            'message' => 'Image uploaded successfully',
            'product' => [
                'id' => $product->id,
                'name' => $product->name,
                'description' => $product->description,
                'price' => $product->price,
                'stock' => $product->stock,
                'image' => $product->image,
                'user_id' => $product->user_id,
                'category_id' => $product->category_id,
                'color' => json_decode($product->color),
                'size' => json_decode($product->size),

            ]
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json(['message' => 'Produit non trouvé'], 404);
        }

        return response()->json($product);
    }


    /**
     * Rechercher des produits par nom ou catégorie                         //*****
     */
    public function search(Request $request)
    {
        // Récupérer la valeur du paramètre 'q' dans la requête
        $search = $request->query('q');

        // Rechercher dans les produits par nom ou catégorie
        $products = Product::where('name', 'like', "%{$search}%")->where('status', 'approved')
            //->orWhere('category', 'like', "%{$search}%")
            ->get();

        // Retourner les produits sous forme de JSON
        return response()->json($products);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $product = Product::find($id);
        if (!$product) {
            return response()->json(['message' => 'Produit non trouvé'], 404);
        }

        // Validate incoming data
        $request->validate([
            'name' => 'sometimes|string|max:255',
            'description' => 'sometimes|string|nullable',
            'price' => 'sometimes|numeric|min:0',
            'stock' => 'sometimes|integer|min:0',
            'image' => 'sometimes|image|mimes:jpeg,png,jpg,gif|max:2048',
            'rating' => 'sometimes|numeric|min:0|max:5',
        ]);

        // Handle image if uploaded
        if ($request->hasFile('image')) {
            if ($product->image && Storage::exists(str_replace('http://127.0.0.1:8000/storage/', '', $product->image))) {
                Storage::delete(str_replace('http://127.0.0.1:8000/storage/', '', $product->image));
            }

            $imagePath = $request->file('image')->store('product', 'public');
            $product->image = "http://127.0.0.1:8000" . Storage::url($imagePath);
        }

        // Update only fields that are actually in the request
        $fieldsToUpdate = $request->only(['name', 'description', 'price', 'stock', 'rating']);
        $product->update($fieldsToUpdate);

        return response()->json([
            'message' => 'Produit mis à jour avec succès',
            'product' => $product
        ]);
    }


    public function getproductByVendor()
    {
        $user = Auth::user();
        $products = $user->products()->where('status', 'approved')->get();
        // Vérifier si le vendeur a des produits
        if ($products->isEmpty()) {
            return response()->json(['message' => 'Aucun produit trouvé pour ce vendeur'], 404);
        }
        // Retourner la liste des produits en JSON
        return response()->json($products);
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $product = Product::find($id);                        // Trouver le produit par son ID

        if (!$product) {                                         // Vérifier si le produit existe
            return response()->json(['message' => 'Produit non trouvé'], 404);
        }

        $product->delete();                                      // Supprimer le produit

        return response()->json(['message' => 'Produit supprimé avec succès']);
    }


    public function filter(Request $request)
    {
        $query = Product::query()->where('status', 'approved'); // Filtrer uniquement les produits approuvés

        // Filtrer par prix (min et max)
        if ($request->has('min_price') && $request->has('max_price')) {
            $query->whereBetween('price', [$request->min_price, $request->max_price]);
        }

        // Filtrer par couleur
        if ($request->has('colors') && is_array($request->colors) && count($request->colors) > 0) {
            // Assure-toi que 'colors' est un tableau
            $colors = $request->colors;
            // Appliquer un filtre pour chaque couleur (OU logique)
            $query->where(function ($q) use ($colors) {
                foreach ($colors as $color) {
                    $q->orWhereJsonContains('color', $color);
                }
            });
        }

        // Filtrer par rating
        if ($request->has('rating')) {
            // Filtrer les produits dont le rating est supérieur ou égal à la valeur donnée
            $query->where('rating', '>=', $request->rating);
        }

        // Filtrer par catégorie (category_id)
        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filtrer par discount
        if ($request->has('discounts') && is_array($request->discounts) && count($request->discounts) > 0) {
            $discounts = $request->discounts;
            if (is_array($discounts)) {
                $query->whereIn('discount', $discounts);
            } else {
                return response()->json(['error' => 'Les discounts doivent être envoyés sous forme de tableau.'], 400);
            }
        }

        // récupérer les produits filtrés
        $products = $query->get();

        // Retourner les résultats sous forme de réponse JSON
        return response()->json([
            'success' => true,
            'products' => $products,
        ]);
    }

    public function addReview(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            //'rating' => 'required|numeric|min:1|max:5',
            'comment' => 'nullable|string',
        ]);

        $product = Product::findOrFail($request->product_id);

        // Récupérer les reviews existants (JSON -> array)
        $existingReviews = json_decode($product->reviews, true) ?? [];

        // Vérifier si l'utilisateur a déjà mis un avis
        foreach ($existingReviews as $review) {
            if ($review['user_id'] == auth()->id()) {
                return response()->json(['message' => 'Vous avez déjà laissé un avis.'], 403);
            }
        }

        // Ajouter le nouveau review
        $newReview = [
            'user_id' => auth()->id(),
            //'rating' => $request->rating,
            'comment' => $request->comment,

        ];

        $existingReviews[] = $newReview;

        // Sauvegarder
        $product->reviews = json_encode($existingReviews);

        $product->save();

        return response()->json(['message' => 'Avis ajouté', 'reviews' => $existingReviews]);
    }


    public function approveProduct($id)
    {
        $product = Product::findOrFail($id);
        $product->status = 'approved';
        $product->save();

        return response()->json(['message' => 'Product approved successfully']);
    }
    public function rejectProduct($id)
    {
        $product = Product::findOrFail($id);
        $product->status = 'rejected';
        $product->save();

        return response()->json(['message' => 'Product rejected successfully']);
    }

}
