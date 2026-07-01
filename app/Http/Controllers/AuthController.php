<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (session()->has('admin_login')) {
            return redirect()->route('admin.campaigns.index')
                ->with('success', 'Anda masih login sebagai admin. Klik tombol Logout jika ingin keluar.');
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $user = DB::table('users')->where('username', $request->username)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            $request->session()->regenerate();

            session([
                'admin_login' => true,
                'admin_username' => $user->username,
            ]);

            return redirect()->route('admin.campaigns.index')
                ->with('success', 'Login berhasil. Admin akan tetap login sampai tombol Logout diklik.');
        }

        return back()->withInput()->with('error', 'Username atau password salah.');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget(['admin_login', 'admin_username']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Logout berhasil. Silakan login kembali jika ingin masuk ke admin.');
    }
}
