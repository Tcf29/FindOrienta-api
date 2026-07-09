<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Critere extends Model
{
    protected $fillable = [
        "name",
        "type",
        "code"
    ];

    protected function name():Attribute{
        return Attribute::make(
            get:fn(string $value)=>strtoupper($value),
            set:fn(string $value)=>strtoupper($value)
        );
    }

    public function filiereEntrees(){
        return $this->belongsToMany(FiliereEntree::class,"critere_filiere_entree","id_critere","id_filiere_entree");
    }
}
