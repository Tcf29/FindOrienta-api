<?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CritereController;
use App\Http\Controllers\CycleController;
use App\Http\Controllers\ExplicationController;
use App\Http\Controllers\FiliereController;
use App\Http\Controllers\FiliereCritereController;
use App\Http\Controllers\FiliereEntreeController;
use App\Http\Controllers\RecommendationController;
use App\Http\Controllers\SousCycleController;
use Illuminate\Support\Facades\Route;

Route::post("/login",[AuthController::class,"login"]);
Route::post("/refresh-token",[AuthController::class,"refresh"]);
Route::post("/register",[AuthController::class,"register"]);
Route::get("/",function(){
    return response()->json(["azerty"=>"azerty"],200);
});
Route::prefix("auth")->middleware("auth:api")->group(function(){
    Route::get("/me",[AuthController::class,"me"]);  
    Route::post("/logout",[AuthController::class,"logout"]);
    Route::post("/calculate-scores",[RecommendationController::class,"calculateScores"]);
    Route::post("/get-statitics/{user}",[RecommendationController::class,"getStatitics"]);
    Route::post("/get-groupe/{groupe}",[RecommendationController::class,"getGroupeRecommendation"]);
    Route::post("update-groupe/{groupe}",[RecommendationController::class,"updateGroupe"]);
    Route::get("get-users/{user}",[AuthController::class,"getUsers"]);
    Route::post("update-user/{user}",[AuthController::class,"updateUser"]);
    Route::post("get-user/{user}",[AuthController::class,"getUser"]);
    Route::prefix("/admin")->group(function(){
        Route::prefix("/cycle/")->group(function(){
            Route::get("all",[CycleController::class,"getCycles"]);
            Route::post("create",[CycleController::class,"create"]);
            Route::put("update/{cycle}",[CycleController::class,"update"]);
            Route::get("{cycle}",[CycleController::class,"getCycle"]);
        });

         Route::prefix("/sous-cycle/")->group(function(){
            Route::get("all",[SousCycleController::class,"getSousCycles"]);
            Route::post("create",[SousCycleController::class,"create"]);
            Route::put("update/{sousCycle}",[SousCycleController::class,"update"]);
            Route::get("{sousCycle}",[SousCycleController::class,"getSousCycle"]);
        });

         Route::prefix("/filiere-entree/")->group(function(){
            Route::get("all",[FiliereEntreeController::class,"getFiliereEntrees"]);
            Route::post("create",[FiliereEntreeController::class,"create"]);
            Route::put("update/{filiereEntree}",[FiliereEntreeController::class,"update"]);
            Route::get("{filiereEntree}",[FiliereEntreeController::class,"getFiliereEntree"]);
            Route::get("get-criteres/{filiereEntree}",[FiliereEntreeController::class,"getCriteres"]);
        });

         Route::prefix("/filiere/")->group(function(){
            Route::get("all",[FiliereController::class,"getFilieres"]);
            Route::post("create",[FiliereController::class,"create"]);
            Route::get("{filiere}",[FiliereController::class,"getFiliere"]);
            Route::put("update/{filiere}",[FiliereController::class,"update"]);
        });

        Route::prefix("/filiere-critere/")->group(function(){
            Route::get("all",[FiliereCritereController::class,"getFiliereCriteres"]);
            Route::post("create",[FiliereCritereController::class,"create"]);
            Route::put("update/{filiereCritere}",[FiliereCritereController::class,"update"]);
            Route::get("{filiereCritere}",[FiliereCritereController::class,"getFiliereCritere"]);
        });

         Route::prefix("/explication/")->group(function(){
            Route::get("all",[ExplicationController::class,"getExplications"]);
            Route::post("create",[ExplicationController::class,"create"]);
            Route::put("update/{explication}",[ExplicationController::class,"update"]);
            Route::get("{explication}",[ExplicationController::class,"getExplication"]);
        });

        Route::prefix("/critere/")->group(function(){
            Route::get("all",[CritereController::class,"getCriteres"]);
            Route::get("get-riasec",[CritereController::class,"getTypeRiasec"]);
            Route::post("create",[CritereController::class,"create"]);
            Route::put("update/{critere}",[CritereController::class,"update"]);
            Route::get("{critere}",[CritereController::class,"getCritere"]);
        });
    });
});