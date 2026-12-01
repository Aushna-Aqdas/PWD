<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class PwdRegistration
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $token = $request->header('secret');

        // return response()->json([$token], 201);

        if($token != 'pwdreg'){

            return response()->json(['message' => 'APP key not found'], 401);

        }else{

             return $next($request);

        }
    }
}
