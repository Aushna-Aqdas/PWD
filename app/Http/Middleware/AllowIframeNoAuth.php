<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AllowIframeNoAuth
{
    public function handle(Request $request, Closure $next)
    {
        // Check if the request is coming from an iframe (Referer check)
  $allowedDomain = 'swbm-mis.punjab.gov.pk'; // Set your iframe source domain
        $referer = $request->headers->get('referer');

        // Log the referer for debugging
        \Log::info('Referer Header:', ['referer' => $referer]);

        // If the referer contains the allowed domain, bypass authentication
        if ($referer && str_contains($referer, $allowedDomain)) {
             if (!Auth::check()) {
                $user = User::where('email', 'kashifonline@gmail.com')->first(); // Use an existing user
                if ($user) {
                    Auth::login($user);
                }
            }
            return $next($request); // Allow access without authentication
        }

        // Otherwise, require authentication
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        return $next($request);
    }
}

