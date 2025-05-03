<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Auth;
use Hash;
use Illuminate\Http\Request;
use Validator;
use App\Models\User;


class AuthController extends Controller
{

    public function login(Request $request)
    {
        try {
            $input = $request->all();
            $validator = Validator::make($input, [
                "email" => "required|email",
                "password" => "required",
            ]);
            if ($validator->fails()) {
                return response()->json([
                    "status" => false,
                    "message" => "error de validation",
                    "errors" => $validator->errors(),
                ], 422, );
            }
            //!Auth::attemptnot working anymore !!

            $user = User::where('email', $request->email)->first();

            // Verify user exists and password is correct
            if (!$user || !Hash::check($request->password, $user->password)) {
                return response()->json([
                    "status" => false,
                    "message" => "Email ou mot de passe incorrect",
                ], 401);
            }


            return response()->json([
                "status" => true,
                "message" => "user connecté avec succes ",
                "data" => [
                    "token" => $user->createToken('auth_user')->plainTextToken,
                    "token_type" => "Bearer",
                ],
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                "status" => false,
                "message" => $th->getMessage(),
            ], 500, );
        }

    }
    public function register(Request $request)
    {

        try {
            $input = $request->all();
            $validator = Validator::make($input, [
                "name" => "required",
                "email" => "required|email|unique:users,email",
                "password" => "required|confirmed",
                "password_confirmation" => "required|same:password",
                "avatar_id" => "nullable|exists:avatars,id",

                //"role" => "required|in:client,vendor,admin",  // Validation du rôle             //########
            ]);
            if ($validator->fails()) {
                return response()->json([
                    "status" => false,
                    "message" => "error de validation",
                    "errors" => $validator->errors(),
                ], 422, );
            }
            $input['password'] = Hash::make($request->password);
            $user = User::create($input);

            return response()->json([
                "status" => true,
                "message" => "user creer avec succes",
                "data" => [
                    "token" => $user->createToken('auth_user')->plainTextToken,
                    "token_type" => "Bearer",
                ],
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                "status" => false,
                "message" => $th->getMessage(),
            ], 500, );
        }
    }
    public function profile(Request $request)
    {

        $user = $request->user()->load('avatar');
        return response()->json([
            "status" => true,
            "message" => "profile  utilisateur",
            "data" => $user,
        ]);
    }

    public function updateAvatar(Request $request)
    {
        $request->validate([
            'avatar_id' => 'required|exists:avatars,id',
        ]);

        $user = Auth::user(); // Get the authenticated user
        $user->avatar_id = $request->input('avatar_id');
        $user->save();

        return response()->json([
            'message' => 'Avatar updated successfully.',
            'user' => $user,
        ]);
    }


    public function deleteUser($id)
    {
        try {$user = User::findOrFail($id);
        $user->delete();
        return response()->json(['message' => 'Utilisateur supprimé avec succès.']);}
        catch (\Throwable $th) {
            return response()->json([
                "status" => false,
                "message" => $th->getMessage(),
            ], 500, );}
    }
}
