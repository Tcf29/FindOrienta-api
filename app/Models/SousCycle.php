<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class SousCycle extends Model
{
    protected $fillable = [
        "id_cycle",
        "name"
    ];
    protected function name():Attribute{
        return Attribute::make(
            get:fn(string $value)=>strtoupper($value),
            set:fn(string $value)=>strtoupper($value)
        );
    }

    public function cycle(){
        return $this->belongsTo(Cycle::class,"id_cycle"); 
    }
    public function filiereEntrees(){
        return $this->hasMany(FiliereEntree::class,"id_sous_cycle");
    }
}
