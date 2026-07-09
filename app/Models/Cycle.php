<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Cycle extends Model
{
    protected $fillable = [
        "name"
    ];
    
    protected function name():Attribute{
        return Attribute::make(
            get:fn(string $value)=>strtoupper($value),
            set:fn(string $value)=>strtoupper($value)
        );
    }
    public function sousCycles(){
        return $this->hasMany(SousCycle::class,"id_cycle");
    }
}
