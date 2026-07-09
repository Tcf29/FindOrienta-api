<?php

namespace App\Http\Controllers;

use App\Http\Requests\ExplicationRequest;
use App\Models\Explication;
use Illuminate\Http\Request;

class ExplicationController extends Controller
{
     public function getExplications(){
       try {
          return response()->json(Explication::with("filiere")->get(),200);
       } catch (\Throwable $th) {
          return $this->errorServer();
       }
     }

      public function getExplication(Explication $explication){
        try {
        return response()->json($explication,200);
        } catch (\Throwable $th) {
            return $this->errorServer();
        }
   }
     
     public function create(ExplicationRequest $request){
       try {
        Explication::create($request->validated());
        return response()->json([
            "message"=>"L'explication à été créer avec succéss."
        ]);
       } catch (\Throwable $th) {
        return $this->errorServer();
       }
     }

     public function update(ExplicationRequest $request,Explication $explication){
        try {
            $explication->update($request->validated());
            return response()->json([
              "message"=>"L'explication à été mis à jour avec succéss."  
            ],200);
        } catch (\Throwable $th) {
           return $this->errorServer();
        }
     }
}
