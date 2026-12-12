<?php

namespace App\Http\Controllers\Invest;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class InvestAuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }

        return view('invest.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            return $this->redirectByRole(Auth::user());
        }

        throw ValidationException::withMessages([
            'email' => [__('invest.auth.invalid_credentials')],
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('invest.login', ['locale' => app()->getLocale()]);
    }

    private function redirectByRole($user)
    {
        if ($user->isAdmin()) {
            return redirect()->route('invest.admin.home', ['locale' => app()->getLocale()]);
        }

        return redirect()->route('invest.home', ['locale' => app()->getLocale()]);
    }
}
