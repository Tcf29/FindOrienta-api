<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RefreshToken extends Model
{
    protected $fillable = [
        "id_user",
        'token',
        "expires_at"
    ];
    protected $casts=[
      "expires_at"=>"datetime"
    ];
}
