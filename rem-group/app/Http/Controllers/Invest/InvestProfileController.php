<?php

namespace App\Http\Controllers\Invest;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class InvestProfileController extends Controller
{
    public function index()
    {
        return view('invest.profile', ['user' => Auth::user()]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'name'       => ['required', 'string', 'min:2', 'max:100'],
            'is_visible' => ['nullable', 'boolean'],
        ]);

        Auth::user()->update([
            'name'       => $request->name,
            'is_visible' => $request->boolean('is_visible'),
        ]);

        return back()->with('success', __('invest.profile.profile_updated'));
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required'],
            'password'         => ['required', 'min:8', 'confirmed'],
        ]);

        if (! Hash::check($request->current_password, Auth::user()->password)) {
            return back()->withErrors(['current_password' => __('invest.profile.wrong_password')]);
        }

        Auth::user()->update(['password' => Hash::make($request->password)]);

        return back()->with('password_success', __('invest.profile.password_updated'));
    }
}
