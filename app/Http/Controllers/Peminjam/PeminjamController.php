<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeminjamController extends Controller
{
    // Fitur: Melihat daftar alat
    public function index()
    {
        $alats = Alat::where('stok', '>', 0)->get();
        return view('peminjam.dashboard', compact('alats'));
    }

    // Fitur: Mengajukan peminjaman
    public function ajukan(Request $request)
    {
        $request->validate([
            'alat_id' => 'required',
            'jumlah' => 'required|numeric|min:1',
            'tanggal_kembali' => 'required|date|after:today'
        ]);

        Peminjaman::create([
            'user_id' => Auth::id(),
            'alat_id' => $request->alat_id,
            'jumlah' => $request->jumlah,
            'tanggal_pinjam' => now(),
            'tanggal_kembali' => $request->tanggal_kembali,
            'status' => 'menunggu', // Default status awal
        ]);

        return back()->with('success', 'Permintaan pinjam berhasil dikirim! Silakan tunggu ACC petugas.');
    }

    // Fitur: Melihat riwayat & Memantau Denda
    public function riwayat()
    {
        $pinjamans = Peminjaman::where('user_id', Auth::id())
            ->with('alat')
            ->latest()
            ->get();
        return view('peminjam.riwayat', compact('pinjamans'));
    }
}
