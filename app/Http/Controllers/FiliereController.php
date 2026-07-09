<?php

namespace App\Http\Controllers;

use App\Http\Requests\FiliereRequest;
use App\Models\Filiere;
use Illuminate\Support\Facades\DB;

class FiliereController extends Controller
{
    public function getFilieres(){
        try {
            return response()->json(Filiere::with("filiereEntrees")->get(),200);
        } catch (\Throwable $th) {
             return  $this->errorServer();
        }
    }
    
    public function getFiliere(Filiere $filiere){
        try {
        return response()->json(Filiere::with("filiereEntrees")->find($filiere->id),200);
        } catch (\Throwable $th) {
            return $this->errorServer();
        }
   }
   
    public function create(FiliereRequest $request){
             DB::beginTransaction();
         try {
            $filiere=Filiere::create(["name"=>$request->validated("name")]);
            $filiere->filiereEntrees()->attach($request->validated("filiereEntree"));
            DB::commit();
           return response()->json([
            "message"=>"La filiére à été créer avec succéss."
           ],200);
         } catch (\Throwable $th) {
            DB::rollBack();
          return  $this->errorServer();
         }
    }
    public function update(FiliereRequest $request,Filiere $filiere){
        DB::beginTransaction();
         try {
            $filiere->update(["name"=>$request->validated("name")]);
            $filiere->filiereEntrees()->sync($request->validated("filiereEntree"));
            DB::commit();
           return response()->json([
            "message"=>"La filiere à été mis à jour avec succéss."
           ],200);
         } catch (\Throwable $th) {
            DB::rollBack();
           return  $th;
        } 
    }
}
