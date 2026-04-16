<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next)
{
    if(auth()->user()->role != 'admin'){
        return response()->json(['message' => 'akses ditolak'], 403);
    }
    return $next($request);
}
}
