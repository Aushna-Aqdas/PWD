<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class newframeNoAuth
{
    public function handle(Request $request, Closure $next)
    {
        $allowedDomain = '127.0.0.1:5501'; 
        $referer = $request->headers->get('referer');
        \Log::info('Referer Header:', ['referer' => $referer]);

        // Agar request iframe se aa rahi hai
        if ($referer && str_contains($referer, $allowedDomain)) {
            if (!Auth::check()) {
                // Agar login hi nahi hai, redirect login page
                return redirect()->route('login');
            }
            return $next($request); // Show dashboard for currently logged in user
        }

        // Normal access ke liye bhi login required
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        return $next($request);
    }
}
