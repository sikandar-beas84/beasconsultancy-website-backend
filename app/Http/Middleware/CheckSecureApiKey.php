<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckSecureApiKey
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $headerKey = $request->header('X-SECURE-KEY');

        if ($headerKey !== env('API_SECURE_KEY')) {
            return response()->json([
                'message' => 'Unauthorized: Invalid API Key'
            ], 401);
        }
        return $next($request);
    }
}
