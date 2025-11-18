<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class UserPasswordController extends Controller
{
    /**
     * Show the change password form.
     */
    public function show(): \Illuminate\Contracts\View\View
    {
        return view('user.change-password', [
            'user' => auth()->user(),
        ]);
    }

    /**
     * Handle password change request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function update(Request $request): \Illuminate\Http\RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'new_password' => ['required', 'string', 'min:8'],
            'new_password_confirmation' => ['required', 'same:new_password'],
        ], [
            'current_password.required' => 'Current password salah.',
            'new_password.required' => 'Password minimal 8 karakter.',
            'new_password.min' => 'Password minimal 8 karakter.',
            'new_password_confirmation.same' => 'Konfirmasi password tidak sesuai.',
            'new_password_confirmation.required' => 'Konfirmasi password tidak sesuai.',
        ]);

        if (!Hash::check($validated['current_password'], $user->password)) {
            throw ValidationException::withMessages([
                'current_password' => ['Current password salah.'],
            ]);
        }

        if (Hash::check($validated['new_password'], $user->password)) {
            throw ValidationException::withMessages([
                'new_password' => ['Password baru harus berbeda dari password lama.'],
            ]);
        }

        $user->password = $validated['new_password'];
        $user->save();

        return back()->with('success', 'Password berhasil diubah.');
    }
}


