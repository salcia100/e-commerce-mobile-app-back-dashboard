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


            // Determine the welcome message based on the user's role
            $message = match (true) {
                $user->isAdmin()  => 'Welcome Admin',
                $user->isVendor() => 'Welcome Vendor',
                $user->isClient() => 'Welcome Client',
                default           => 'Welcome'
            };


            return response()->json([
                "status" => true,
                "message" => "user connecté avec succes :" .$message,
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

            // Assign roles based on user role input
            if ($request->role == 'vendor') {
                $user->assignRole(['client', 'vendor']);
            } elseif ($request->role == 'admin') {
                $user->assignRole(['client', 'vendor', 'admin']);
            } else {
                $user->assignRole('client');
            }  // Assigner le rôle                              //#########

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
        return response()->json([
            "status" => true,
            "message" => "profile  utilisateur",
            "data" => $request->user(),
        ]);
    }
}
