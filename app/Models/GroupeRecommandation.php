<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute ;
use Illuminate\Database\Eloquent\Model;

class GroupeRecommandation extends Model
{  
    protected $casts = [
        "created_at"=>"datetime",
        "updated_at"=>"datetime"
    ];
    protected $fillable = [
        "utilite_recommandation",
        "id_user"
    ];
    protected function createdAt():Attribute{
        return Attribute::make(
            get:fn($value)=> Carbon::parse($value)->locale("fr")->translatedFormat("d F Y à H:i")
        );
    }
    public function groupeFilieres(){
      return $this->hasMany(GroupeFiliere::class,"id_groupe");  
    }
}
