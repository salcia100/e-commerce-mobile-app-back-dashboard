<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    // Ajouter une nouvelle catégorie
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'required|max:2048',
            'parent_id' => 'nullable|exists:categories,id', // Vérifie si le parent_id existe dans la table categories
        ]);
        // Gestion de l'image
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('categories', 'public');
            $imageUrl = Storage::url($imagePath);
        } else {
            $imageUrl = $request->input('image'); // URL directement enregistrée
        }
        // Création de la catégorie
        $category = Category::create([
            'name' => $validated['name'],
            'parent_id' => $validated['parent_id'],
            'image' => "http://127.0.0.1:8000" . $imageUrl,  // convertir path de storage local ->url
        ]);
        // Retourner la catégorie créée
        return response()->json([
            'message' => 'Catégorie créée avec succès',
            'category' => $category,
        ], 201);
    }


    // Récupérer toutes les catégories
    public function index()
    {
        // Récupérer toutes les catégories de la base de données
        $categories = Category::all();
        // Retourner les catégories en réponse JSON
        return response()->json([
            'message' => 'Liste des catégories récupérée avec succès',
            'categories' => $categories
        ]);
    }



    // Récupérer toutes les catégories principales
    public function mainCategories()
    {
        // Récupérer toutes les main catégories incuding women de la base de données
        $mainCategories = Category::wherenull('parent_id')->orWhere('parent_id', 1)->get();
        // Retourner les catégories en réponse JSON
        return response()->json([
            'message' => 'Liste des catégories récupérée avec succès',
            'categories' => $mainCategories
        ]);
    }

    // Récupérer toutes les sous-catégories d'une catégorie principale
    public function subCategoriesParCategorie($id)
    {
        $category = Category::find($id);
        if (!$category) {
            return response()->json(['message' => 'Catégorie non trouvée 🧐'], 404);
        }
        $sousCategories = $category->children;
        return response()->json([
            'message' => 'Sous-catégories récupérées avec succès',
            'parent' => $category->name,
            'sub_categories' => $sousCategories
        ]);
    }



    // Mettre à jour une catégorie existante

    public function update(Request $request, $id)
    {
        $category = Category::find($id);
        if (!$category) {
            return response()->json(['message' => 'Catégorie non trouvée'], 404);
        }
        // Validation
        $request->validate([
            'name' => 'sometimes|string|max:255',
            'image' => 'sometimes|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        // Traitement de l'image
        if ($request->hasFile('image')) {
            // Supprimer l’ancienne image si elle existe
            if ($category->image && Storage::exists(str_replace('http://127.0.0.1:8000/storage/', '', $category->image))) {
                Storage::delete(str_replace('http://127.0.0.1:8000/storage/', '', $category->image));
            }
            // Sauvegarder la nouvelle image
            $imagePath = $request->file('image')->store('category', 'public');
            $category->image = "http://127.0.0.1:8000" . Storage::url($imagePath);
        }
        // Update only fields that are actually in the request
        $fieldsToUpdate = $request->only(['name']);
        // Mise à jour finale
        $category->update($fieldsToUpdate);
        return response()->json([
            'message' => 'Catégorie mise à jour avec succès 🎉',
            'category' => $category
        ]);
    }

    public function destroy($id)
    {
        // Trouver la catégorie
        $category = Category::find($id);
        if (!$category) {
            return response()->json(['message' => 'Catégorie non trouvée 🧐'], 404);
        }
        // Supprimer l’image si elle existe
        if ($category->image && Storage::exists(str_replace('http://127.0.0.1:8000/storage/', '', $category->image))) {
            Storage::delete(str_replace('http://127.0.0.1:8000/storage/', '', $category->image));
        }
        // Supprimer la catégorie
        $category->delete();
        return response()->json(['message' => 'Catégorie supprimée avec succès ✅']);
    }


    //liste des produits pour chaque categorie
    public function productsByCategory($id)
    {
        $category = Category::find($id);

        if (!$category) {
            return response()->json(['message' => 'Catégorie non trouvée 🧐'], 404);
        }
        // Get products directly linked to this category
        $products = $category->products;

        // Get products from subcategories
        foreach ($category->children as $child) {
            $products = $products->merge($child->products);
        }


        return response()->json([
            'category' => $category->name,
            'products' => $products
        ]);
    }


}
