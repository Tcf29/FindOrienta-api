<?php

namespace App\Http\Controllers;

use App\Http\Requests\signInRequest;
use App\Http\Requests\signUpRequest;
use App\Http\Requests\updateUserRequest;
use App\Models\RefreshToken;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function login(signInRequest $request){
        try {
            $credentials=$request->validated();
            if(!$accessToken=Auth::guard('api')->attempt($credentials)){
                return response()->json([
                    "message"=>"Identifiants de connexion invalides"
                ],401);
            }
            $refreshToken=Str::random(128);
            RefreshToken::create([
                "id_user"=>Auth::guard("api")->id(),
                "token"=>hash("sha256",$refreshToken),
                "expires_at"=>now()->addDays(15)
            ]); 
            return response()->json([
                "access_token"=>$accessToken,
                "refresh_token"=>$refreshToken,
                "token_type"=>"Bearer",
                "expires_in"=>config("jwt.ttl")*60
            ],200);
        } catch (\Throwable $e) {
             return response()->json([
            "message"=>"Une erreur interne est survenue sur le serveur"
            ],500);
        }
    }
    public function me(){
      try {
            return response()->json([
            auth("api")->user()
           ]);
      } catch (\Throwable $e) {
             return response()->json([
            "message"=>"Une erreur interne est survenue sur le serveur"
            ],500);
        }
    }
    public function refresh(Request $request){
       try {
            $request->validate(["refresh_token"=>["required"]],["refresh_token.required"=>"Le refrsh token est néccessaire"]);
            $hashedToken=hash("sha256",$request->refresh_token);
            $refreshToken=RefreshToken::where("token",$hashedToken)->first();
            if(!$refreshToken){
                return response()->json([
                    "message"=>"Votre session a expiré.Veuillez vous reconnecté"
                ],401);
            }
            if($refreshToken->expires_at->isPast()){
                $refreshToken->delete();
                return response()->json([
                    "message"=>"Votre session a expiré.Veuillez vous reconnecté"
                ],401);
            }
            $user=User::find($refreshToken->id_user);
            $newAccessToken=Auth::guard("api")->login($user);
            return response()->json([
                "access_token"=>$newAccessToken
            ]);
       } catch (\Throwable $e) {
             return response()->json([
            "message"=>"Une erreur interne est survenue sur le serveur $e"
            ],500);
        }
    }
    public function logout(){
        try {
            $user=auth("api")->user();
            RefreshToken::where("id_user",$user->id)->delete();
            auth()->guard("api")->logout();
            return response()->json([
                "message"=>"L'utilisateur à été déconnecté avec succés."
            ],200);
        } catch (\Throwable $e) {
             return response()->json([
            "message"=>"Une erreur interne est survenue sur le serveur"
            ],500);
        }
    }
    public function register(signUpRequest $request){
       try{
        $path="";
        if($image=$request->validated("photo")){
             $filename=time().'_'.uniqid().'.'.$image->extension();
             $path="assets/images/users/".$filename;
             $image->move(public_path('assets/images/users'),$filename); 
        }

        $data=[
            "name"=>strtoupper($request->validated("name")),
            "email"=>strtolower($request->validated("email")),
            "password"=>$request->validated("password"),
            "photo"=>$path,
            "statut"=>$request->validated("statut"),
            "role"=>$request->validated("role")
        ];
        User::create($data);
        return response()->json([
            "message"=>"Le compte à été créer avec succés"
        ],201);
       }catch(\Throwable $e){
        return response()->json([
            "message"=>"Une erreur interne est survenue sur le serveur"
        ],500);
       };
       
    }

    public function updateUser(updateUserRequest $request, User $user){
        try {
            $path="";
        if($image=$request->validated("photo")){
             if($user->photo){
             File::exists(public_path($user->photo))? File::delete(public_path($user->photo)):"";
             }
             $filename=time().'_'.uniqid().'.'.$image->extension();
             $path="assets/images/users/".$filename;
             $image->move(public_path('assets/images/users'),$filename); 
            $data=[
            "name"=>strtoupper($request->validated("name")),
            "email"=>strtolower($request->validated("email")),
            "photo"=>$path,
            "statut"=>$request->validated("statut")?? $user->statut,
            "role"=>$request->validated("role")?? $user->role
        ];
            $user->update($data);
        }else{
            $data=[
            "name"=>strtoupper($request->validated("name")),
            "email"=>strtolower($request->validated("email")),
            "statut"=>$request->validated("statut")?? $user->statut,
            "role"=>$request->validated("role")?? $user->role
        ];
            $user->update($data);
        }
        return response()->json($user,201);
        } catch (\Throwable $th) {
            $this->errorServer();
        }
    }

    public function getUser(User $user){
        try {
           return response()->json($user,200);
        } catch (\Throwable $th) {
            return $this->errorServer();
        }
    }
    public function getUsers(User $user){
        try {
            return response()->json(User::query()->where("id","!=",$user->id)->get(),200);
        } catch (\Throwable $th) {
            return $this->errorServer();
        }
    }
}


