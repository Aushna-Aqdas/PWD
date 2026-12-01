<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BuildingPayments
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->header('secret');

        if ($token != 'building$p!t&') {
            return response()->json(['message' => 'APP key not found'], 401);
        }

        return $next($request);
    }
}
