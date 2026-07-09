<?php

namespace App\Http\Controllers;

use App\Http\Requests\recommendationRequest;
use App\Models\Explication;
use App\Models\Filiere;
use App\Models\FiliereEntree;
use App\Models\GroupeFiliere;
use App\Models\GroupeRecommandation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RecommendationController extends Controller
{
    public function calculateScores(recommendationRequest $request){
        try {
            $score=[];
            $results=$request->validated("results");
            $idFiliereEntree=$request->validated("id_filiere_entree");
           $filieres=FiliereEntree::with("filieres")->find($idFiliereEntree)->filieres;
           foreach($filieres as $filiere){
              $poids=0;
              $filierePoids=Filiere::with("filiereCriteres")->find($filiere->id)->filiereCriteres;
              foreach($filierePoids as $critere){
                $poids+=$critere->poids;
              }
              if($poids==20){
                $score["$filiere->id"]=0;
                    foreach($filierePoids as $critere){
                        $score["$filiere->id"]+=$critere->poids*($results[$critere->id_critere]?? 0);
                    }
              }
           };
           if(empty($score)&&!isset($score)){
             return response()->json(["message"=>"Aucune ne filiere ne remplit les conditions demandés."],400);
           }
           arsort($score);
           $score=array_slice($score,0,3,true);
           $rang=0;
            // return response()->json([$filieres,$score],200);
           DB::beginTransaction();  
           $idGpre=GroupeRecommandation::create(["utilite_recommandation"=>"NON UTILE","id_user"=>auth("api")->user()->id]);
           foreach($score as $index=>$value){
                $rang+=1;
                $messages=Explication::query()->where("id_filiere",$index)->where("rang_explication",$rang)->get();
                $rand=rand(0,(sizeof($messages)-1));
                GroupeFiliere::create([
                "id_filiere"=>$index,
                "id_groupe"=>$idGpre->id,
                "score"=>$value,
                "rang"=>$rang,
                "message_recommandation"=>$messages[$rand]->message_explication,
                "score_pourcentage"=>($value/400)*100
           ]);
           }
           DB::commit();  
           return response()->json(GroupeRecommandation::with("groupeFilieres")->find($idGpre->id),200);
        } catch (\Throwable $th) {
            DB::rollBack();
            return $th;
        }
    }

    public function getStatitics(User $user){
        try {
            $stats=[
            "nbreRecommendation"=>GroupeRecommandation::where("id_user",$user->id)->count(),
            "lastPerformance"=>GroupeRecommandation::with("groupeFilieres")->where("id_user",$user->id)->latest()->first(),
            "groupeRecommendation"=>GroupeRecommandation::where("id_user",$user->id)->latest()->get()
        ];
        return response()->json($stats,200);
        } catch (\Throwable $th) {
           return $this->errorServer();
        }
    }

    public function getGroupeRecommendation(GroupeRecommandation $groupe){
        try {
            return response()->json(GroupeRecommandation::with("groupeFilieres")->find($groupe->id),200);
        } catch (\Throwable $th) {
            return $th;
        }
    }

    public function updateGroupe(GroupeRecommandation $groupe,Request $request){
         try{
             $data=$request->validate(["utilite"=>["required","in:UTILE,NON UTILE"]],["utilite.required"=>"L'utilité de la recommandation est requis.","utilite.in"=>"Mauvais format de l'utilité de la recommandation"]);
             $groupe->update(["utilite_recommandation"=>$data["utilite"]]);
             return response()->json(["message"=>"Le groupe de recommendation à été mis à jour avec success"],200);
         }catch(\Throwable $th){
             return $this->errorServer();
         }
    }
}
