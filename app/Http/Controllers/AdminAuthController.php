<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class AdminAuthController extends Controller
{
    public function showLogin()
    {
        return view('admin_login');
    }

    public function login(Request $request)
    {
        // Pastikan kolom is_admin sudah tersedia (setelah migrate)
        if (!Schema::hasColumn('users', 'is_admin')) {
            return back()->withErrors(['email' => 'Kolom is_admin belum ada. Jalankan: php artisan migrate']);
        }

        // Ensure at least one admin exists; create a default admin if none found (demo purpose)
        if (!User::where('is_admin', 1)->exists()) {
            User::updateOrCreate(
                ['email' => 'admin@rehan.local'],
                [
                    'name' => 'Administrator',
                    'password' => Hash::make('admin123'),
                    'is_admin' => 1,
                ]
            );
        }

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Attempt login
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            if (Auth::user()->is_admin ?? false) {
                return redirect()->intended('/admin');
            }

            Auth::logout();
            return back()->withErrors(['email' => 'Akun ini bukan admin.']);
        }

        return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
    }
}
