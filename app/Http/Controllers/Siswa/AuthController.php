<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('siswa.auth.login');
    }

    public function login(Request $r)
    {
        $credentials = $r->only('email', 'password');

        if (Auth::guard('siswa')->attempt($credentials)) {
            $r->session()->regenerate();
            return redirect()->route('siswa.dashboard');
        }

        return back()->withErrors(['email' => 'Email atau password salah.']);
    }

    public function logout(Request $r)
    {
        Auth::guard('siswa')->logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect()->route('siswa.login');
    }
}
