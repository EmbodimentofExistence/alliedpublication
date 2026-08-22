<?php

namespace App\Http\Controllers;

use App\Models\PublicUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            return redirect()->route('login')->withErrors(['google' => 'Google authentication failed. Please try again.']);
        }

        $email = $googleUser->getEmail();
        if (! $email) {
            return redirect()->route('login')->withErrors(['google' => 'Google did not provide an email address.']);
        }

        $user = PublicUser::where('email', $email)->first();

        if (! $user) {
            session([
                'google_profile' => [
                    'id' => $googleUser->getId(),
                    'name' => $googleUser->getName() ?: $googleUser->getNickname() ?: 'Google User',
                    'email' => $email,
                ],
            ]);

            return redirect()->route('register')->with('message', 'Finish your profile to complete Google registration.');
        }

        if ((int) $user->status !== 1) {
            return redirect()->route('login')->withErrors(['google' => 'Your account is still awaiting administrator approval.']);
        }

        $user->forceFill(['google_id' => $googleUser->getId()])->save();
        Auth::guard('web')->login($user, true);
        request()->session()->regenerate();

        return redirect()->intended('/');
    }
}
