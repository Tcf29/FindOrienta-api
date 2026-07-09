<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Filiere extends Model
{
    protected $fillable = [
        "name"
    ];

    protected $table="filieres";

    protected function name():Attribute{
        return Attribute::make(
            get:fn(string $value)=>strtoupper($value),
            set:fn(string $value)=>strtoupper($value)
        );
    }

    public function filiereEntrees(){
        return $this->belongsToMany(FiliereEntree::class,"filiere_filiere_entree","id_filiere","id_filiere_entree");
    }

    public function filiereCriteres(){
       return $this->hasMany(FiliereCritere::class,"id_filiere");
    }
}
