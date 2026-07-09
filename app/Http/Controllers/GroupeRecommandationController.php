<?php

namespace App\Http\Controllers;

use App\Models\GroupeRecommandation;
use Illuminate\Http\Request;

class GroupeRecommandationController extends Controller
{
    public function getGroupeRecommandations(){
        try {
            return response()->json(GroupeRecommandation::all(),200);
        } catch (\Throwable $th) {
             return  $this->errorServer();
        }
    } 
   
    public function create(Request $request){
         try {
            $request->validate(["utilite_recommandation"=>["required"]],["utilite_recommandation"=>"L'utilité de la recommandation est nécessaire"]);
            GroupeRecommandation::create($request->validated());
           return response()->json([
            "message"=>"Le groupe de recommandation à été créer avec succéss."
           ],200);
         } catch (\Throwable $th) {
          return  $this->errorServer();
         }
    }
    public function update(Request $request,GroupeRecommandation $groupeRecommandation){
        try {
              $request->validate(["utilite_recommandation"=>["required"]],["utilite_recommandation"=>"L'utilité de la recommandation est nécessaire"]);
            $groupeRecommandation->update($request->validated());
           return response()->json([
            "message"=>"Le cycle à été mis à jour avec succéss."
           ],200);
         } catch (\Throwable $th) {
           return  $this->errorServer();
        } 
    }
}
