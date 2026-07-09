<?php

namespace App\Http\Controllers;

use App\Http\Requests\FiliereEntreeRequest;
use App\Models\Critere;
use App\Models\Filiere;
use App\Models\FiliereEntree;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FiliereEntreeController extends Controller
{
    public function getFiliereEntrees(){
         try {
            return response()->json(FiliereEntree::with("sousCycle")->get(),200);
         } catch (\Throwable $th) {
            return $this->errorServer();
         }
    }

    public function getFiliereEntree(FiliereEntree $filiereEntree){
    try {
       return response()->json($filiereEntree,200);
    } catch (\Throwable $th) {
        return $this->errorServer();
    }
   }

    public function create(FiliereEntreeRequest $request){
        try {
            FiliereEntree::create($request->validated());
            return response()->json([
                "message"=>"La filiére d'entrée a été créer avec succéss"
            ],200);
        } catch (\Throwable $th) {
           return $this->errorServer();
        }
    }
    public function update(FiliereEntreeRequest $request,FiliereEntree $filiereEntree){
        try {
             $filiereEntree->update($request->validated());
             return response()->json([
               "message"=>"La filiére d'entrée a été mis à jour avec succéss"
             ],200);
        } catch (\Throwable $th) {
            DB::rollBack();
            return $this->errorServer();
        }
    }

   public function getCriteres(FiliereEntree $filiereEntree){
    try {
          $criteres=[];
          foreach($filiereEntree->filieres as $filiere){
              $criterePoids=Filiere::with("filiereCriteres")->find($filiere->id)->filiereCriteres;
              foreach($criterePoids as $critere){
                 if(!array_key_exists($critere->id_critere,$criteres)){
                    $criteres["$critere->id_critere"]=Critere::find($critere->id_critere);
                 }
              }
          }
       return response()->json([$criteres,$filiereEntree],200);
    } catch (\Throwable $th) {
        return $this->errorServer();
    }
   } 
}
