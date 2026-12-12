<?php

use App\Http\Controllers\Invest\InvestAdminController;
use App\Http\Controllers\Invest\InvestInquiryController;
use App\Http\Controllers\Invest\InvestAnalyticsController;
use App\Http\Controllers\Invest\InvestAuthController;
use App\Http\Controllers\Invest\InvestHomeController;
use App\Http\Controllers\Invest\InvestPlanController;
use App\Http\Controllers\Invest\InvestProfileController;
use App\Http\Controllers\Invest\InvestProjectController;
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

// Public website
Route::prefix('{locale}')
    ->where(['locale' => implode('|', array_keys(config('rem.locales')))])
    ->middleware(SetLocale::class)
    ->group(function () {
        Route::get('/', [PageController::class, 'home'])->name('home');
        Route::get('/properties', [PageController::class, 'properties'])->name('properties');
        Route::get('/services', [PageController::class, 'services'])->name('services');
        Route::get('/about', [PageController::class, 'about'])->name('about');
        Route::get('/contact', [PageController::class, 'contact'])->name('contact');
        Route::post('/contact', [PageController::class, 'submitContact'])->name('contact.submit');
    });

// REM INVEST portal
Route::prefix('{locale}/invest')
    ->name('invest.')
    ->where(['locale' => 'mk|en'])
    ->middleware(SetLocale::class)
    ->group(function () {
        // Public auth routes
        Route::get('/login', [InvestAuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [InvestAuthController::class, 'login'])->middleware('throttle:5,1')->name('login.post');
        Route::post('/logout', [InvestAuthController::class, 'logout'])->name('logout');

        // Authenticated investor routes
        Route::middleware('invest.auth')->group(function () {
            Route::get('/', [InvestHomeController::class, 'index'])->name('home');
            Route::get('/investments', [InvestPlanController::class, 'index'])->name('investments');
            Route::post('/investments', [InvestPlanController::class, 'store'])->name('investments.store');
            Route::post('/investments/confirm', [InvestPlanController::class, 'confirm'])->name('investments.confirm');
            Route::get('/investments/confirmed', [InvestPlanController::class, 'confirmed'])->name('investments.confirmed');
            Route::get('/projects', [InvestProjectController::class, 'index'])->name('projects');
            Route::get('/projects/{project}', [InvestProjectController::class, 'show'])->name('projects.show');
            Route::get('/analytics', [InvestAnalyticsController::class, 'index'])->name('analytics');
            Route::get('/profile', [InvestProfileController::class, 'index'])->name('profile');
            Route::post('/profile', [InvestProfileController::class, 'update'])->name('profile.update');
            Route::post('/profile/password', [InvestProfileController::class, 'updatePassword'])->name('profile.password');
        });

        // Admin routes
        Route::prefix('/admin')
            ->name('admin.')
            ->middleware(['invest.auth', 'invest.admin'])
            ->group(function () {
                Route::get('/', [InvestAdminController::class, 'index'])->name('home');
                Route::get('/users', [InvestAdminController::class, 'users'])->name('users');
                Route::post('/users', [InvestAdminController::class, 'storeUser'])->name('users.store');
                Route::patch('/users/{user}', [InvestAdminController::class, 'updateUser'])->name('users.update');
                Route::get('/plans', [InvestAdminController::class, 'plans'])->name('plans');
                Route::get('/plans/{plan}', [InvestAdminController::class, 'showPlan'])->name('plans.show');
                Route::patch('/plans/{plan}/review', [InvestAdminController::class, 'reviewPlan'])->name('plans.review');
                Route::get('/projects', [InvestAdminController::class, 'projects'])->name('projects');
                Route::post('/projects', [InvestAdminController::class, 'storeProject'])->name('projects.store');
                Route::patch('/projects/{project}', [InvestAdminController::class, 'updateProject'])->name('projects.update');
                Route::get('/audit', [InvestAdminController::class, 'auditLog'])->name('audit');
                // Inquiries — export must be before {inquiry} to avoid route conflict
                Route::get('/inquiries/export', [InvestInquiryController::class, 'export'])->name('inquiries.export');
                Route::get('/inquiries', [InvestInquiryController::class, 'index'])->name('inquiries');
                Route::get('/inquiries/{inquiry}', [InvestInquiryController::class, 'show'])->name('inquiries.show');
                Route::patch('/inquiries/{inquiry}', [InvestInquiryController::class, 'update'])->name('inquiries.update');
            });
    });
