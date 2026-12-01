<?php
namespace App\Http\Middleware;

use App\Models\ApiToken;
use Closure;
use Illuminate\Http\Request;

class ValidateApiToken
{
    public function handle(Request $request, Closure $next)
    {
        $token = $request->bearerToken() ?? $request->header('X-API-TOKEN');

        if (!$token) {
            return response()->json(['error' => 'Token missing'], 401);
        }

        $apiToken = ApiToken::where('token', $token)->first();

        if (!$apiToken || $apiToken->isExpired()) {
            return response()->json(['error' => 'Token invalid or expired'], 401);
        }

        $request->merge(['api_client_id' => $apiToken->api_client_id]);

        return $next($request);
    }
}