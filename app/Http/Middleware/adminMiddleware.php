<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class adminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {   $user=auth()->guard("api")->user();
        if($user){
            if($user->role!="ADMIN" && $user->role!="SUPERADMIN"){
                return response()->json([
                    "message"=>"Accéss non autorisé"
                ],403);
            }
        }
        return $next($request);
    }
}
