<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Apply the visitor's chosen locale (session, then cookie, then default).
     */
    public function handle(Request $request, Closure $next): Response
    {
        $supported = array_keys(config('localization.supported', []));

        $candidates = [
            $request->hasSession() ? $request->session()->get('locale') : null,
            $request->cookie(config('localization.cookie', 'locale')),
        ];

        foreach ($candidates as $locale) {
            if (is_string($locale) && in_array($locale, $supported, true)) {
                App::setLocale($locale);

                break;
            }
        }

        return $next($request);
    }
}
