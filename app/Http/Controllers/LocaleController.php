<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class LocaleController extends Controller
{
    /**
     * Switch the application locale and remember it in session + cookie.
     */
    public function __invoke(Request $request, string $locale): RedirectResponse
    {
        abort_unless(array_key_exists($locale, config('localization.supported', [])), 404);

        $request->session()->put('locale', $locale);

        Cookie::queue(
            config('localization.cookie', 'locale'),
            $locale,
            config('localization.cookie_lifetime', 525600),
        );

        return redirect()->back(fallback: route('public.menu.index'));
    }
}
