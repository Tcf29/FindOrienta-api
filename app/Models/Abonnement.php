<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Abonnement extends Model
{
    protected $fillable = [
        "id_user",
        "type",
        "nombre_recommandation",
        "expires_at"
    ];
}
