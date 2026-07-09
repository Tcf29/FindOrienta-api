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
        Schema::create("criteres",function(Blueprint $table){
            $table->id(); 
            $table->string("name");
            $table->enum("type",["RIASEC","NOTE","FINANCE","APTITUDE"]);
            $table->enum("code",["N","R","I","A","S","E","C","F","AP"]);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
       Schema::dropIfExists('criteres');
    }
};
