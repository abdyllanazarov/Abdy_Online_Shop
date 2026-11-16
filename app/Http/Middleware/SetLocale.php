<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cookie;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $supportedLocales = ['tk', 'ru', 'en'];

        // 1. Check direct query parameter (?lang=tk)
        if ($request->has('lang') && in_array($request->query('lang'), $supportedLocales, true)) {
            $locale = $request->query('lang');
            session(['locale' => $locale]);
            Cookie::queue('locale', $locale, 60 * 24 * 365);
        } else {
            // 2. Check session, then cookie, then default 'ru'
            $locale = session('locale') ?? $request->cookie('locale') ?? config('app.locale', 'ru');
        }

        if (!in_array($locale, $supportedLocales, true)) {
            $locale = 'ru';
        }

        App::setLocale($locale);

        return $next($request);
    }
}
