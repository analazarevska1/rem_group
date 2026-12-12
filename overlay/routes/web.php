<?php

use App\Http\Controllers\PageController;
use App\Http\Middleware\SetLocale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
| "/" sends visitors to /mk or /en, based on their browser language.
| Every real page lives under /{locale}/..., for example /mk/services.
*/
Route::get('/', function (Request $request) {
    $codes = array_keys(config('rem.locales'));
    $locale = $request->getPreferredLanguage($codes) ?? config('rem.default_locale');

    return redirect()->route('home', ['locale' => $locale]);
});

Route::prefix('{locale}')
    ->where(['locale' => implode('|', array_keys(config('rem.locales')))])
    ->middleware(SetLocale::class)
    ->group(function () {
        Route::get('/', [PageController::class, 'home'])->name('home');

        // TODO (colleague): replace each placeholder with a real page.
        Route::get('/properties', [PageController::class, 'properties'])->name('properties');
        Route::get('/services', [PageController::class, 'services'])->name('services');
        Route::get('/about', [PageController::class, 'about'])->name('about');
        Route::get('/contact', [PageController::class, 'contact'])->name('contact');

        // TODO (Ana): the REM Invest investor portal.
        Route::get('/invest', [PageController::class, 'invest'])->name('invest');
    });
