<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Auth;
use Hash;
use Illuminate\Http\Request;
use Validator;
use App\Models\User;
use App\Models\Notification;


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
        try {
            $user = User::findOrFail($id);
            $user->delete();
            return response()->json(['message' => 'Utilisateur supprimé avec succès.']);
        } catch (\Throwable $th) {
            return response()->json([
                "status" => false,
                "message" => $th->getMessage(),
            ], 500, );
        }
    }


    /*** */
    public function sendVerificationRequest(Request $request)
    {
        $user = Auth::user();

        // Enregistrer la demande dans la table users
        $user->verification_request_date = now(); // Date actuelle de la demande
        $user->save();

        return response()->json(['message' => 'Your request has been sent to the admin.']);
    }


    public function verifySeller(User $user)
    {
        $user->is_verified_seller = 1; // Set the seller to verified
        $user->save();

        Notification::create([
            'user_id' => $user->id,
            'title' => 'Account Verified',
            'message' => 'Your seller account has been approved by the admin.',
        ]);
        return response()->json(['success' => true, 'message' => 'User verified successfully']);
    }


    public function unverifySeller(User $user)
    {
        // Laravel does User::find($id) automatically for you via Route Model Binding
        $user->is_verified_seller = 0; // Set the seller to not verified
        $user->save();

        Notification::create([
            'user_id' => $user->id,
            'title' => 'Account Unverified',
            'message' => 'Your seller status has been removed by the admin. Please contact support for more information.',
        ]);
        return response()->json(['success' => true, 'message' => 'User unverified successfully']);
    }



}
