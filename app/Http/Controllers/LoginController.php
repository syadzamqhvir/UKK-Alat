<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function index() {
        return view('auth.login');
    }

   public function authenticate(Request $request)
{
    $credentials = $request->validate([
        'username' => ['required'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();

        // Ambil data role user yang baru saja login
        $user = Auth::user();

        // Arahkan berdasarkan role nama (sesuaikan dengan database kamu)
        if ($user->role->nama == 'admin') {
            return redirect()->intended('/admin/dashboard');
        } elseif ($user->role->nama == 'petugas') {
            return redirect()->intended('/petugas/dashboard');
        } else {
            return redirect()->intended('/user/home');
        }
    }

    return back()->with('loginError', 'Login Gagal!');
    dd(session()->all());
}

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }


}
