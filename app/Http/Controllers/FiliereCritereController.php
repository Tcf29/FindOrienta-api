<?php

namespace App\Http\Controllers;

use App\Http\Requests\FiliereCritereRequest;
use App\Models\FiliereCritere;

class FiliereCritereController extends Controller
{
    public function getFiliereCriteres(){
        try {
            return response()->json(FiliereCritere::with("filiere","critere")->get(),200);
        } catch (\Throwable $th) {
             return  $this->errorServer();
        }
    }
    
    public function getFiliereCritere(FiliereCritere $filiereCritere){
        try {
        return response()->json($filiereCritere,200);
        } catch (\Throwable $th) {
            return $this->errorServer();
        }
   }
   
    public function create(FiliereCritereRequest $request){
         try {
            FiliereCritere::create($request->validated());
           return response()->json([
            "message"=>"La filiére-critére à été créer avec succéss."
           ],200);
         } catch (\Throwable $th) {
          return  $this->errorServer();
         }
    }
    public function update(FiliereCritereRequest $request,FiliereCritere $filiereCritere){
         try {
           $filiereCritere->update($request->validated()); 
           return response()->json([
            "message"=>"La filiére-critére à été mis à jour avec succéss."
           ],200);
         } catch (\Throwable $th) {
           return  $this->errorServer();
        } 
    }
}
