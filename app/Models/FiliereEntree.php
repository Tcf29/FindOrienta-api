<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class FiliereEntree extends Model
{
    protected $fillable = [
        "id_sous_cycle",
        "name",
        "type"
    ];

    protected $table="filiere_entrees";
    
    protected function name():Attribute{
        return Attribute::make(
            get:fn(string $value)=>strtoupper($value),
            set:fn(string $value)=>strtoupper($value)
        );
    }

    public function sousCycle(){
        return $this->belongsTo(SousCycle::class,"id_sous_cycle");
    }

    public function filieres(){
        return $this->belongsToMany(Filiere::class,"filiere_filiere_entree","id_filiere_entree","id_filiere");
    }

    // public function criteres(){
    //     return $this->belongsToMany(Critere::class,"critere_filiere_entree","id_filiere_entree","id_critere");
    // }
}
