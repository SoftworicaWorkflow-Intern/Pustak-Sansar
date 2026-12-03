<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $supported = config('pustaksansar.supported_locales', ['ne', 'en']);
        $locale = session('locale')
            ?? $request->cookie('ps_locale')
            ?? ($request->user()?->preferred_locale)
            ?? config('pustaksansar.default_locale', 'ne');

        if (! in_array($locale, $supported, true)) {
            $locale = 'ne';
        }

        app()->setLocale($locale);

        if (! session()->has('numeral_mode')) {
            $numMode = $request->cookie('ps_numerals')
                ?? ($request->user()?->preferred_numerals)
                ?? $locale;
            session(['numeral_mode' => in_array($numMode, ['ne', 'en'], true) ? $numMode : $locale]);
        }

        return $next($request);
    }
}
