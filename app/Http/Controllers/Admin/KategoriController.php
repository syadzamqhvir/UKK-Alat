<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kategori;

class KategoriController extends Controller
{

    // LIST
    public function index()
    {
        $kategori = Kategori::all();

        return view('admin.kategori.index',
        compact('kategori'));
    }


    // FORM CREATE
    public function create()
    {
        return view('admin.kategori.create');
    }


    // STORE
    public function store(Request $request)
    {
        Kategori::create([

            'nama' => $request->nama

        ]);

        return redirect('/admin/kategori')
        ->with('success','Kategori berhasil dibuat');
    }


    // FORM EDIT
    public function edit($id)
    {
        $kategori = Kategori::findOrFail($id);

        return view('admin.kategori.edit',
        compact('kategori'));
    }


    // UPDATE
    public function update(Request $request, $id)
    {
        $kategori = Kategori::findOrFail($id);

        $kategori->nama = $request->nama;

        $kategori->save();

        return redirect('/admin/kategori')
        ->with('success','Kategori berhasil diupdate');
    }


    // DELETE
    public function delete($id)
    {
        Kategori::findOrFail($id)->delete();

        return redirect('/admin/kategori')
        ->with('success','Kategori berhasil dihapus');
    }

}
