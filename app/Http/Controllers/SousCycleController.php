<?php

namespace App\Http\Controllers;

use App\Models\SousCycle;
use Illuminate\Http\Request;

class SousCycleController extends Controller
{
   public function getSousCycles(){
    try {
        return response()->json(SousCycle::with("cycle")->get(),200);
    } catch (\Throwable $th) {
       return response()->json($th,500);
    }
   }
   public function create(Request $request){
    try {
            $data=$request->validate([
            "name"=>["required"],
            "id_cycle"=>["required","exists:cycles,id"]],
            ["name.required"=>"Le nom du sous cycle est requis.",
            "id_cycle.required"=>"Le choix du cycle est requis.",
            "id_cycle.exists"=>"Le cycle choisis n'existe pas."]);
            
            SousCycle::create($data);
            return response()->json([
                "message"=>"Le sous cycle à été créer avec succéss"
            ],200);
    } catch (\Throwable $th) {
        $this->errorServer();
    }
   }
   
   public function update(Request $request, SousCycle $sousCycle){
         try {
            $data=$request->validate([
            "name"=>["required"],
            "id_cycle"=>["required","exists:Cycles,id"]],
            ["name.required"=>"Le nom du sous cycle est requis.",
            "id_cycle.required"=>"Le choix du cycle est requis.",
            "id_cycle.exists"=>"Le cycle choisis n'existe pas."]);
            
            $sousCycle->update($data);
            return response()->json([
                "message"=>"Le sous cycle à été mis à jour avec succéss"
            ],200);
         } catch (\Throwable $th) {
           return $this->errorServer();
         }

   }

   public function getSousCycle(SousCycle $sousCycle){
    try {
       return response()->json(SousCycle::with("filiereEntrees")->find($sousCycle->id),200);
    } catch (\Throwable $th) {
        return $this->errorServer();
    }
   }
} 
