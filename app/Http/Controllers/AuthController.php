<?php
namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin() { return view('auth.login'); }

    public function login(Request $r)
    {
        $c = $r->validate(['username' => 'required|string', 'password' => 'required|string']);
        $u = User::where('username', $c['username'])->first();
        if ($u && !$u->is_active) { ActivityLog::record('Login ditolak (akun nonaktif)', $c['username'], null, $u); return back()->withErrors(['username' => 'Akun nonaktif tidak dapat login.'])->onlyInput('username'); }
        if (Auth::attempt($c)) {
            $r->session()->regenerate();
            ActivityLog::record('Login berhasil', $c['username']);
            return redirect()->route(Auth::user()->homeRoute());
        }
        ActivityLog::record('Login gagal', $c['username']); // password tidak dicatat
        return back()->withErrors(['username' => 'Username atau password salah.'])->onlyInput('username');
    }

    public function logout(Request $r)
    {
        ActivityLog::record('Logout', $r->user()->username);
        Auth::logout(); $r->session()->invalidate(); $r->session()->regenerateToken();
        return redirect()->route('login');
    }
    public function home() { return redirect()->route(auth()->user()->homeRoute()); }
}
