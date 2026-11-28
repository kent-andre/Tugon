<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Applies the language a visitor picked on the public site (English, Filipino, Bisaya).
 * Texts are in lang/fil.json and lang/ceb.json; anything not translated stays in English.
 */
class SetLocale
{
    public const LOCALES = [
        'en' => ['label' => 'English',  'short' => 'EN'],
        'fil' => ['label' => 'Filipino', 'short' => 'FIL'],
        'ceb' => ['label' => 'Bisaya',   'short' => 'BIS'],
    ];

    public function handle(Request $request, Closure $next)
    {
        $locale = $request->session()->get('locale');
        if (is_string($locale) && array_key_exists($locale, self::LOCALES)) {
            app()->setLocale($locale);
        }

        return $next($request);
    }
}
