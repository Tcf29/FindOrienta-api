<?php

namespace App\Http\Controllers;

use App\Http\Requests\CritereRequest;
use App\Models\Critere;

class CritereController extends Controller
{
    public function getCriteres(){
        try {
            return response()->json(Critere::all(),200);
        } catch (\Throwable $th) {
            return $this->errorServer();
        }
    }

     public function getCritere(Critere $critere){
        try {
        return response()->json($critere,200);
        } catch (\Throwable $th) {
            return $this->errorServer();
        }
   }

    public function create(CritereRequest $request){
        try {
            Critere::create($request->validated());
            return response()->json([
                "message"=>"Le critére d'évaluation à été créer avec succéss."
            ],200);
        } catch (\Throwable $th) {
            return $this->errorServer();
        }
    }

    public function update(CritereRequest $request,Critere $critere){
        try {
           $critere->update($request->validated());
           return response()->json([
            "message"=>"Le critére d'évaluation à été mis à jour avec succéss."
           ],200);
        } catch (\Throwable $th) {
            return $this->errorServer();
        }
    }

    public function getTypeRiasec(){
        try {
          return response()->json(Critere::query()->where("type","!=","NOTE")->get(),200);  
        } catch (\Throwable $th) {
            return $this->errorServer();
        }
    }
}
