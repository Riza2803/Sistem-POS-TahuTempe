<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $username = trim($validated['username']);
        $password = $validated['password'];

        $user = User::where('username', $username)->first();

        if (!$user) {
            return back()
                ->withInput($request->only('username'))
                ->withErrors(['username' => 'Username tidak ditemukan.']);
        }

        if (!Hash::check($password, $user->password)) {
            return back()
                ->withInput($request->only('username'))
                ->withErrors(['password' => 'Password tidak sesuai.']);
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'))
            ->with('success', 'Selamat datang kembali, ' . $user->name . '.')
            ->with('just_logged_in', true);
    }

    public function showResetPassword()
    {
        if (Auth::check()) {
            return redirect()->route('account.password.form');
        }
        return view('auth.reset-password');
    }

    public function resetPassword(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string',
            'recovery_code' => 'required|string',
            'password' => 'required|string|min:4|confirmed',
        ], [
            'username.required' => 'Username wajib diisi.',
            'recovery_code.required' => 'Kode pemulihan wajib diisi.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal 4 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak sama.',
        ]);

        $user = User::where('username', trim($validated['username']))->first();

        if (!$user) {
            return back()
                ->withInput($request->only('username'))
                ->withErrors(['username' => 'Username tidak ditemukan.']);
        }

        $code = trim($validated['recovery_code']);
        if ($user->pin === null || !hash_equals((string) $user->pin, $code)) {
            return back()
                ->withInput($request->only('username'))
                ->withErrors(['recovery_code' => 'Kode pemulihan tidak sesuai.']);
        }

        $user->password = Hash::make($validated['password']);
        $user->save();

        return redirect()->route('login')
            ->withInput($request->only('username'))
            ->with('info', 'Password berhasil direset. Silakan masuk dengan password baru.');
    }

    public function showChangePassword()
    {
        return view('account.password');
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:4|confirmed',
        ], [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal 4 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak sama.',
        ]);

        /** @var User $user */
        $user = Auth::user();

        if (!Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'Password saat ini tidak sesuai.']);
        }

        $user->password = Hash::make($validated['password']);
        $user->save();
        $request->session()->regenerate();

        return redirect()->route('account.password.form')->with('success', 'Password akun berhasil diperbarui.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('info', 'Anda telah keluar dari sistem.');
    }
}
