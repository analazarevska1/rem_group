<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class InvestAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            return redirect()->route('invest.login', ['locale' => app()->getLocale()]);
        }

        $user = Auth::user();

        if (! in_array($user->role, ['investor', 'admin'])) {
            abort(403);
        }

        return $next($request);
    }
}
