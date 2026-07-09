<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payement extends Model
{
    protected $fillable = [
        "id_abonnement",
        "mode",
        "status",
        "montant"
    ];
}
