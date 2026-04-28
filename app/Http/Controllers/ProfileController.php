<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        return view('profile.edit', ['user' => $request->user()]);
    }

    /**
     * Update nama & username
     */
    public function update(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'name'     => 'required|string|max:100',
            'username' => 'required|string|max:50|alpha_dash|unique:users,username,' . $user->id,
            'email'    => 'required|email|unique:users,email,' . $user->id,
        ], [
            'username.alpha_dash' => 'Username hanya boleh huruf, angka, - dan _',
            'username.unique'     => 'Username sudah digunakan.',
            'email.unique'        => 'Email sudah digunakan.',
        ]);

        $user->update($request->only('name', 'username', 'email'));

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    /**
     * Ganti password
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|current_password',
            'password'         => ['required', 'confirmed', Password::min(6)],
        ], [
            'current_password.current_password' => 'Password lama tidak sesuai.',
            'password.confirmed'                => 'Konfirmasi password tidak cocok.',
            'password.min'                      => 'Password minimal 6 karakter.',
        ]);

        $request->user()->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success_pass', 'Password berhasil diubah.');
    }
}
