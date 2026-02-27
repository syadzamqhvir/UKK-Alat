<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{

    // LIST USER
    public function index()
    {
        $users = User::with('role')->get();

        return view('admin.user.index', compact('users'));
    }


    // FORM CREATE
    public function create()
    {
        $roles = Role::all();

        return view('admin.user.create', compact('roles'));
    }


    // STORE
    public function store(Request $request)
    {
        User::create([

            'role_id' => $request->role_id,
            'nama' => $request->nama,
            'username' => $request->username,
            'password' => Hash::make($request->password)

        ]);

        return redirect('/admin/user')
        ->with('success','User berhasil dibuat');
    }


    // FORM EDIT
    public function edit($id)
    {
        $user = User::findOrFail($id);

        $roles = Role::all();

        return view('admin.user.edit',
        compact('user','roles'));
    }


    // UPDATE
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $user->role_id = $request->role_id;
        $user->nama = $request->nama;
        $user->username = $request->username;

        if($request->password)
        {
            $user->password =
            Hash::make($request->password);
        }

        $user->save();

        return redirect('/admin/user')
        ->with('success','User berhasil diupdate');
    }


    // DELETE
    public function delete($id)
    {
        User::findOrFail($id)->delete();

        return redirect('/admin/user')
        ->with('success','User berhasil dihapus');
    }

}
