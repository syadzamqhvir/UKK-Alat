<?php

namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Hash;
use Session;

class AuthController extends Controller
{
    function login()
    {
        return view('login');
    }

    function loginProses(Request $request)
{
    $user = User::where('username', $request->username)->first();

 if(!$user || !Hash::check($request->password, $user->password))
    {
        return back()->with('loginError','Username atau password salah');
    }


    Session::put('user_id', $user->id);
    Session::put('role_id', $user->role_id);
    Session::put('nama', $user->nama);
    Session::put('username', $user->username);

    // Redirect berdasarkan role
    if($user->role_id == 1){
        return redirect('/admin/dashboard');
    }
    elseif($user->role_id == 2){
        return redirect('/petugas/dashboard');
    }
    elseif($user->role_id == 3){
        return redirect('/peminjam/dashboard');
    }

    return redirect('/');

}

    function logout()
    {
        Session::flush();
        return redirect('/');
    }

    
}
