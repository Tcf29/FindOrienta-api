<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class FiliereCritere extends Model
{
    protected $fillable = [
        "id_filiere",
        "id_critere",
        "poids"
    ];
    protected $table="filiere_critere";
    public function filiere(){
        return $this->belongsTo(Filiere::class,"id_filiere");
    }

    public function critere(){
        return $this->belongsTo(Critere::class,"id_critere");
    }
}
