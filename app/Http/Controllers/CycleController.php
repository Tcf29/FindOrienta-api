<?php

namespace App\Http\Controllers;

use App\Models\Cycle;
use Illuminate\Http\Request;

class CycleController extends Controller
{   
    
    public function create(Request $request){
         try {
           $data=$request->validate(["name"=>["required"]],["name.required"=>"Le nom du cycle est neccéssaire."]);
            Cycle::create($data);
           return response()->json([
            "message"=>"Le cycle à été créer avec succéss."
           ],201);
         } catch (\Throwable $th) {
           return response()->json([
                "message"=>"Une erreur est survenue sur le serveur.".$th
            ],500);
         }
    }
    public function update(Request $request,Cycle $cycle){
        try {
            $data=$request->validate(["name"=>["required"]],["name.required"=>"Le nom du cycle est neccéssaire."]);
            $cycle->update($data);
           return response()->json([
            "message"=>"Le cycle à été mis à jour avec succéss."
           ],200);
         } catch (\Throwable $th) {
           return  $this->errorServer();
        } 
    }
    public function getCycles(){
        try {
            return response()->json(Cycle::with("sousCycles")->get(),200);
        } catch (\Throwable $th) {
             return  $this->errorServer();
        }
    }

    public function getCycle(Cycle $cycle){
        try {
           return response()->json($cycle,200);
        } catch (\Throwable $th) {
            return $this->errorServer();
        }
    }
}
