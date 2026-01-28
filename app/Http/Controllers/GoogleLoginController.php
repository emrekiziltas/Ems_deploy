<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class GoogleLoginController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
{
    try {
        $googleUser = Socialite::driver('google')->user();

        \Log::info('Google User:', [
            'id' => $googleUser->id,
            'email' => $googleUser->email,
            'name' => $googleUser->name,
            'avatar' => $googleUser->avatar,
        ]);

        $user = User::updateOrCreate(
            ['email' => $googleUser->email],
            [
                'name' => $googleUser->name,
                'google_id' => $googleUser->id,
                'avatar' => $googleUser->avatar,
                'password' => bcrypt(rand(100000, 999999))
            ]
        );

        \Log::info('User After Update:', [
            'id' => $user->id,
            'google_id' => $user->google_id,
            'avatar' => $user->avatar,
        ]);

        Auth::login($user);

        return redirect('/dashboard');

    } catch (\Exception $e) {
        \Log::error('Google Login Error: ' . $e->getMessage());
        return redirect('/login')->with('error', 'Google login failed!');
    }
}
}
