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
            'image' => 'required|image|max:2048',   // Valider que 'image_path' est une chaîne de caractères
        ]);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('avatars', 'public');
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
  /*    public function update(Request $request)
    {
        $request->validate([
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $avatar = Avatar::findOrFail($request->id);

        if ($request->hasFile('image')) {
            // Supprimer l'ancienne image
            if ($avatar->image_path && Storage::disk('public')->exists($avatar->image_path)) {
                Storage::disk('public')->delete($avatar->image_path);
            }

            $path = $request->file('image')->store('avatars', 'public');
            $avatar->image_path = $path;
        }

        $avatar->save();

        return response()->json(['message' => 'Avatar updated successfully']);
    }*/
        public function update(Request $request, $id)
    {
        $avatar = Avatar::find($id);
        if (!$avatar) {
            return response()->json(['message' => 'avatar non trouvée'], 404);
        }
        // Validation
        $request->validate([
            'image' => 'sometimes|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        // Traitement de l'image
        if ($request->hasFile('image')) {
            // Supprimer l’ancienne image si elle existe
            if ($avatar->image_path && Storage::exists(str_replace('http://127.0.0.1:8000/storage/', '', $avatar->image_path))) {
                Storage::delete(str_replace('http://127.0.0.1:8000/storage/', '', $avatar->image_path));
            }
            // Sauvegarder la nouvelle image
            $imagePath = $request->file('image')->store('avatars', 'public');
            $avatar->image_path = "http://127.0.0.1:8000" . Storage::url($imagePath);
        }
        $avatar->save();
        
        return response()->json([
            'message' => 'avatar successfully updated',
            'avatar' => $avatar
        ]);
    }
    


}
