<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


class ProductController extends Controller
{
    // Afficher la liste des produits
    public function index()
    {
        return Product::all();
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)                        //ajouter produit
    {
        $request->validate([

            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'image' => 'required|max:2048', // Accepte soit une URL, soit un fichier
            //'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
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
            //'category' => $validatedData['category'],
            'price' => $request->input('price'),
            'stock' => $request->input('stock'),
            'image' => "http://127.0.0.1:8000" . $imageUrl,  // convertir path de storage local ->url
            'user_id' => auth()->id(),
        ]);
        return response()->json([
            'message' => 'Image uploaded successfully',
            'product' => $product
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
        $products = Product::where('name', 'like', "%{$search}%")
            //->orWhere('category', 'like', "%{$search}%")
            ->get();

        // Retourner les produits sous forme de JSON
        return response()->json($products);
    }



    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $product = Product::find($id);                     // Trouver le produit par son ID


        if (!$product) {
            return response()->json(['message' => 'Produit non trouvé'], 404);
        }

        $validatedData = $request->validate([                           // Valider les données envoyées par le vendeur
            'name' => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'price' => 'sometimes|numeric|min:0',
            'stock' => 'sometimes|integer|min:0',
            'image' => 'sometimes|url',
            //'category' => 'sometimes|string|max:255'
        ]);

        $product->update($validatedData);                // Mettre à jour le produit avec les nouvelles données

        return response()->json([                           // Retourner une réponse JSON avec le produit mis à jour
            'message' => 'Produit mis à jour avec succès',
            'product' => $product
        ], 200);
    }


    public function getproductByVendor($vendor_id)
    {
        // Rechercher les produits où le vendor_id correspond à l'ID du vendeur
        $products = Product::where('vendor_id', $vendor_id)->get();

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

        return response()->json(['message' => 'Produit supprimé avec succès']);            // Retourner une réponse
    }
}
