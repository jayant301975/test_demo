<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Log;

class LogRequest
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
       $userId = optional($request->user())->id ?? 'guest';
        $endpoint = $request->method() . ' ' . $request->path();
        $timestamp = now()->toDateTimeString();

        // Log to default log channel
        Log::info('api-request', [
            'user_id' => $userId,
            'endpoint' => $endpoint,
            'timestamp' => $timestamp,
            'ip' => $request->ip()
        ]);

        return $next($request);

    }
}
