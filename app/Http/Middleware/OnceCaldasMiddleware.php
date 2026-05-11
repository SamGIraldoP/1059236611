<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\User;

class OnceCaldasMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $cantidad_usuarios = User::count();
        if($cantidad_usuarios>10){
            return $next($request);
        }else{
            return abort(403);
        }
        return $next($request);
    }
}
