<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Str;

class GoogleController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback()
    {
    /** @var \Laravel\Socialite\Two\GoogleProvider $provider */
    $provider = Socialite::driver('google');
    $googleUser = $provider->stateless()->user();

        // 1. Cek berdasarkan google_id
        $user = User::where('google_id', $googleUser->getId())->first();

        if (!$user) {

            // 2. Cek berdasarkan email
            $user = User::where('email', $googleUser->getEmail())->first();

            if ($user) {
                // Jika email sudah ada, tambahkan google_id
                $user->update([
                    'google_id' => $googleUser->getId(),
                ]);
            } else {
                // 3. Buat akun baru (Behavior A)
                $user = User::create([
                    'name' => $googleUser->getName() ?? $googleUser->getNickname(),
                    'email' => $googleUser->getEmail(),
                    'google_id' => $googleUser->getId(),
                    'password' => Hash::make(Str::random(24)),
                    'role' => User::ROLE_STUDENT,
                    'email_verified_at' => now(),
                ]);
            }
        }

        Auth::login($user);

        return redirect()->route('dashboard');
    }
}