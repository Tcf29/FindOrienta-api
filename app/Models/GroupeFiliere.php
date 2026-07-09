<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class GroupeFiliere extends Model
{
    protected $table="groupe_filiere";
    protected $fillable = [
        "id_filiere",
        "id_groupe",
        "score",
        "rang",
        "message_recommandation",
        "score_pourcentage"
    ];
     protected $casts = [
        "created_at"=>"datetime",
        "updated_at"=>"datetime"
    ];
    protected function createdAt():Attribute{
        return Attribute::make(
            get:fn($value)=> Carbon::parse($value)->locale("fr")->translatedFormat("d F Y à H:i")
        );
    }
}
