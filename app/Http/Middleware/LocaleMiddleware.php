<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LocaleMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->header('Accept-Language', config('app.locale'));
        
        // Extract ISO 639-1 code (first 2 characters)
        $locale = substr($locale, 0, 2);
        
        // Store locale in request for later use
        $request->attributes->set('locale', $locale);
        
        return $next($request);
    }
}
