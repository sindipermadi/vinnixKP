<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;


class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],

            // validasi tambahan untuk lokasi
            'city'     => ['nullable', 'string', 'max:150'],
            'province' => ['nullable', 'string', 'max:150'],
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),

            // default role untuk pendaftar baru
            'role'     => User::ROLE_STUDENT,

            // simpan lokasi
            'city'     => $request->city,
            'province' => $request->province,
        ]);

        event(new Registered($user));

        Auth::login($user);

        // tetap pakai route('dashboard') seperti sebelumnya
        return redirect(route('dashboard', absolute: false));
    }
}
