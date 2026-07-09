<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Explication extends Model
{
    protected $fillable = [
        "id_filiere",
        "message_explication",
        "rang_explication"
    ];

    public function filiere(){
        return $this->belongsTo(Filiere::class,"id_filiere");
    }
}
