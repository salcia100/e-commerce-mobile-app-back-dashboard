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

    public function login(Request $request){
        try{
            $input =$request->all();
            $validator =Validator::make($input,[
                "email"=>"required|email",
                "password"=>"required",
            ]);
            if($validator->fails()){
                return response()->json([
                    "status"=>false,
                    "message"=>"error de validation",
                    "errors"=>$validator->errors(),
                ],422,);
            }
            if(!Auth::attempt($request->only(['email','password']))){
                return response()->json([
                    "status"=>false,
                    "message"=>"email ou password incorrecte",
                    "errors"=>$validator->errors(),
                ],401,);
            }
            $user =User::where('email',$request->email)->first();
            return response()->json([
                "status"=>true,
                "message"=>"user connecté avec succes",
                "data"=>[
                    "token"=>$user->createToken('auth_user')->plainTextToken,
                    "token_type"=>"Bearer",
                ],
            ]);

        }catch(\Throwable $th ){
            return response()->json([
                "status"=>false,
                "message"=>$th->getMessage(),
            ],500,);
        }

    }
    public function register(Request $request){

        try{
            $input =$request->all();
            $validator =Validator::make($input,[
                "name"=>"required",
                "email"=>"required|email|unique:users,email",
                "password"=>"required|confirmed",
                "password_confirmation"=>"required",
                "role" => "required|in:client,vendeur,admin",  // Validation du rôle             //########
            ]);
            if($validator->fails()){
                return response()->json([
                    "status"=>false,
                    "message"=>"error de validation",
                    "errors"=>$validator->errors(),
                ],422,);
            }
            $input['password']=Hash::make($request->password);
            $user =User::create($input);

            // Attribution du rôle à l'utilisateur
             $user->assignRole($request->role);  // Assigner le rôle                              //#########

            return response()->json([
                "status"=>true,
                "message"=>"user creer avec succes",
                "data"=>[
                    "token"=>$user->createToken('auth_user')->plainTextToken,
                    "token_type"=>"Bearer",
                ],
            ]);

        }catch(\Throwable $th ){
            return response()->json([
                "status"=>false,
                "message"=>$th->getMessage(),
            ],500,);
        }
    }
    public function profile(Request $request){
        return response()->json([
            "status"=>true,
            "message"=>"profile  utilisateur",
            "data"=>$request->user(),
        ]);
    }
}
