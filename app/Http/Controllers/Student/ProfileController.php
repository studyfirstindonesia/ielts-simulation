<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function show(Request $request): View
    {
        return view('student.profile.show', [
            'user' => $request->user(),
        ]);
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', 'different:current_password', Password::defaults()],
        ], [
            'current_password.required' => 'Password lama wajib diisi.',
            'current_password.current_password' => 'Password lama yang dimasukkan tidak sesuai.',
            'password.required' => 'Password baru wajib diisi.',
            'password.confirmed' => 'Konfirmasi password baru tidak sesuai.',
            'password.different' => 'Password baru harus berbeda dari password lama.',
            'password.min.string' => 'Password baru minimal :min karakter.',
            'password.max.string' => 'Password baru maksimal :max karakter.',
            'password.letters' => 'Password baru harus mengandung minimal satu huruf.',
            'password.numbers' => 'Password baru harus mengandung minimal satu angka.',
        ], [
            'current_password' => 'password lama',
            'password' => 'password baru',
        ]);

        $request->user()->update(['password' => $validated['password']]);

        Auth::logoutOtherDevices($validated['password']);

        return redirect()
            ->route('student.profile.show')
            ->with('status', 'Password berhasil diubah.');
    }
}
