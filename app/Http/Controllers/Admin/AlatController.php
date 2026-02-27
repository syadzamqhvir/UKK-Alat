<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Alat;
use App\Models\Kategori;

class AlatController extends Controller
{

    public function index()
    {
        $alat = Alat::with('kategori')->get();

        return view('admin.alat.index',
        compact('alat'));
    }


    public function create()
    {
        $kategori = Kategori::all();

        return view('admin.alat.create',
        compact('kategori'));
    }


    public function store(Request $request)
    {

        Alat::create([

            'kategori_id' => $request->kategori_id,
            'nama' => $request->nama,
            'deskripsi' => $request->deskripsi,
            'stok' => $request->stok

        ]);

        return redirect('/admin/alat')
        ->with('success','Alat berhasil dibuat');
    }


    public function edit($id)
    {
        $alat = Alat::findOrFail($id);

        $kategori = Kategori::all();

        return view('admin.alat.edit',
        compact('alat','kategori'));
    }


    public function update(Request $request, $id)
    {
        $alat = Alat::findOrFail($id);

        $alat->kategori_id = $request->kategori_id;
        $alat->nama = $request->nama;
        $alat->deskripsi = $request->deskripsi;
        $alat->stok = $request->stok;

        $alat->save();

        return redirect('/admin/alat')
        ->with('success','Alat berhasil diupdate');
    }


    public function delete($id)
    {
        Alat::findOrFail($id)->delete();

        return redirect('/admin/alat')
        ->with('success','Alat berhasil dihapus');
    }

}
