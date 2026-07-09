<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create("cycles",function(Blueprint $table){
             $table->id();
             $table->string("name");
             $table->timestamps();
        });
        Schema::create("sous_cycles",function(Blueprint $table){
             $table->id();
             $table->unsignedBigInteger("id_cycle");
             $table->foreign("id_cycle")->references("id")->on("cycles");
             $table->string("name");
             $table->timestamps();
        });
        Schema::create("filiere_entrees",function(Blueprint $table){
             $table->id();
             $table->unsignedBigInteger("id_sous_cycle");
             $table->foreign("id_sous_cycle")->references("id")->on("sous_cycles");
             $table->string("name");
             $table->string("type");
             $table->timestamps();
        });
        Schema::create("filieres",function(Blueprint $table){
            $table->id();
            $table->string("name");
            $table->timestamps();
        });
         Schema::create("explications",function(Blueprint $table){
            $table->id();
            $table->unsignedBigInteger("id_filiere");
            $table->foreign("id_filiere")->references("id")->on("filieres");
            $table->longText("message_explication");
            $table->integer("rang_explication");
            $table->timestamps();
        });
          Schema::create("groupe_recommandations",function(Blueprint $table){
            $table->id();
            $table->unsignedBigInteger("id_user");
            $table->foreign("id_user")->references("id")->on("users");
            $table->string("utilite_recommandation");
            $table->timestamps();
        });
        
        Schema::create("abonnements",function(Blueprint $table){
        $table->id();
        $table->unsignedBigInteger("id_user");
        $table->foreign("id_user")->references("id")->on("users");
        $table->string("type");
        $table->integer("nombre_recommandation");
        $table->timestamp("expires_at");
        $table->timestamps();
        });  
        Schema::create("payements",function(Blueprint $table){
        $table->id();
        $table->unsignedBigInteger("id_abonnement");
        $table->foreign("id_abonnement")->references("id")->on("abonnements");
        $table->string("mode");
        $table->string("status");
        $table->integer("montant");
        $table->timestamps();        
        });
        Schema::create("avis",function(Blueprint $table){
        $table->id();
        $table->unsignedBigInteger("id_user");
        $table->foreign("id_user")->references("id")->on("users");
        $table->longText("message");
        $table->integer("note");
        $table->timestamps();
        });
    //   c'est la création des tables issue des relations n à n
        Schema::create("filiere_filiere_entree",function(Blueprint $table){
        $table->foreignId("id_filiere")->constrained("filieres","id")->cascadeOnDelete();
        $table->foreignId("id_filiere_entree")->constrained("filiere_entrees","id")->cascadeOnDelete(); 
        }); 
        // Schema::create("critere_filiere_entree",function(Blueprint $table){
        // $table->foreignId("id_critere")->constrained("criteres","id")->cascadeOnDelete();
        // $table->foreignId("id_filiere_entree")->constrained("filiere_entrees","id")->cascadeOnDelete(); 
        // }); 
        Schema::create("filiere_critere",function(Blueprint $table){
        $table->id();
        $table->unsignedBigInteger("id_filiere");
        $table->foreign("id_filie re")->references("id")->on("filieres");
        $table->unsignedBigInteger("id_critere");
        $table->foreign("id_critere")->references("id")->on("criteres");
        $table->decimal("poids");
        $table->timestamps();
        });
        // Schema::create("notes",function(Blueprint $table){
        // $table->id();
        // $table->unsignedBigInteger("id_user");
        // $table->foreign("id_user")->references("id")->on("users");
        // $table->unsignedBigInteger("id_critere");
        // $table->foreign("id_critere")->references("id")->on("criteres");
        // $table->unsignedBigInteger("id_filiere");
        // $table->foreign("id_filiere")->references("id")->on("filieres");
        // $table->decimal("note");
        // $table->timestamps();
        // });
        Schema::create("groupe_filiere",function(Blueprint $table){
        $table->id();
        $table->unsignedBigInteger("id_filiere");
        $table->foreign("id_filiere")->references("id")->on("filieres");  
        $table->unsignedBigInteger("id_groupe");
        $table->foreign("id_groupe")->references("id")->on("groupe_recommandations");
        $table->decimal("score");
        $table->enum("rang",[1,2,3]);
        $table->longText("message_recommandation");
        $table->decimal("score_pourcentage");
        $table->timestamps();
        });
    }  

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists("cycles");
        Schema::dropIfExists("sous_cycles");
        Schema::dropIfExists("filiere_entrees");
        Schema::dropIfExists("filieres");
        Schema::dropIfExists("explications");
        Schema::dropIfExists("groupe_recommandations");
        Schema::dropIfExists("abonnements");
        Schema::dropIfExists("payements");
        Schema::dropIfExists("avis");
        Schema::dropIfExists("critere_filiere_entree");
        Schema::dropIfExists("filiere_critere");
        Schema::dropIfExists("notes");
        Schema::dropIfExists("groupe_filiere");
    }
};
