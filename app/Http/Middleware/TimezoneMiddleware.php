<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TimezoneMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $timezone = $request->header('Timezone', config('app.timezone'));
        
        // Validate timezone
        try {
            new \DateTimeZone($timezone);
            $request->attributes->set('timezone', $timezone);
        } catch (\Exception $e) {
            $request->attributes->set('timezone', config('app.timezone'));
        }
        
        return $next($request);
    }
}
