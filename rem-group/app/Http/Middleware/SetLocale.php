<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

/**
 * Reads the {locale} part of the URL (/mk/..., /en/...), switches the app to that
 * language, and makes route('home') etc. keep the current language automatically.
 */
class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locales = config('rem.locales');
        $locale = $request->route('locale');

        if (! array_key_exists($locale, $locales)) {
            $locale = config('rem.default_locale');
        }

        App::setLocale($locale);
        URL::defaults(['locale' => $locale]);

        // Controllers don't need the {locale} argument.
        $request->route()->forgetParameter('locale');

        // Available in every view.
        View::share([
            'routeName' => $request->route()->getName(),
            'locales' => $locales,
        ]);

        return $next($request);
    }
}
