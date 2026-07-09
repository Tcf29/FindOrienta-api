<?php

namespace App\Http\Controllers;

abstract class Controller
{
    public function errorServer(){
        return response()->json([
                "message"=>"Une erreur est survenue sur le serveur."
            ],500);
}
}
