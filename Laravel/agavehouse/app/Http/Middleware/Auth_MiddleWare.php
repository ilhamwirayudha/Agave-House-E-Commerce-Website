<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class TestMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (array_intersect($roles, Auth::user()->roles->pluck('role')->toArray())) {
            return $next($request);
        }

        abort(403); //forbidden
    }
}
