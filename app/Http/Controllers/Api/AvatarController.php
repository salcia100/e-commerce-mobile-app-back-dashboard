<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Avatar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AvatarController extends Controller
{
    // Afficher tous les avatars
    public function index()
    {
        // Récupérer tous les avatars depuis la base de données
        $avatars = Avatar::all();
        return response()->json($avatars);
    }


    // Ajouter un avatar
    public function store(Request $request)
    {
        // Validation des données envoyées
        $request->validate([
            'image' => 'required|max:2048',   // Valider que 'image_path' est une chaîne de caractères
        ]);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('product', 'public');
            $imageUrl = Storage::url($imagePath);
        } else {
            $imageUrl = $request->input('image'); // URL directement enregistrée
        }

        // Créer un nouvel avatar dans la base de données
        $avatar = Avatar::create([
            'image_path' =>  "http://127.0.0.1:8000" . $imageUrl,  // convertir path de storage local ->url
        ]);
        // Retourner une réponse avec le nouvel avatar ajouté
        return response()->json($avatar, 201);  // Code 201 pour créé
    }



    // Supprimer un avatar
    public function destroy($id)
    {
        // Récupérer l'avatar par son ID
        $avatar = Avatar::find($id);
        // Vérifier si l'avatar existe
        if (!$avatar) {
            return response()->json(['message' => 'Avatar non trouvé'], 404);
        }
        // Supprimer l'avatar
        $avatar->delete();
        // Retourner une réponse de succès
        return response()->json(['message' => 'Avatar supprimé avec succès']);
    }


}
