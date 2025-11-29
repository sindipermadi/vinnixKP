<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Tampilkan form profile user.
     */
public function edit(Request $request): View
{
    $user = $request->user();

    // ambil beberapa riwayat mentoring terakhir (sebagai student)
    $mentoringSessions = $user->mentoringSessionsAsStudent()
        ->with('mentor')
        ->latest()
        ->take(5)
        ->get();

    return view('profile.edit', [
        'user' => $user,
        'mentoringSessions' => $mentoringSessions,
    ]);
}


    /**
     * Update data profile (nama, email, phone, headline, bio).
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        // semua field yang boleh diupdate diatur di ProfileUpdateRequest
        $request->user()->fill($request->validated());

        // kalau email berubah, reset verifikasi
        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Update password user.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'confirmed', Password::defaults()],
        ]);

        $user = $request->user();

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return Redirect::route('profile.edit')->with('status', 'password-updated');
    }

    /**
     * Hapus akun user.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
