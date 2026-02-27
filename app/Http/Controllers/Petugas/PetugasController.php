<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;

class PetugasController extends Controller
{
    // Halaman ACC: Masih butuh aksi manual petugas untuk menyetujui
    public function index()
    {
        $peminjamans = Peminjaman::where('status', 'menunggu')
            ->with(['user', 'alat'])
            ->latest()
            ->get();
        return view('petugas.dashboard', compact('peminjamans'));
    }

    public function setujui($id)
    {
        Peminjaman::findOrFail($id)->update(['status' => 'disetujui']);
        return back()->with('success', 'Peminjaman telah disetujui!');
    }

    // Halaman Monitoring: Cukup menampilkan data yang statusnya 'disetujui' atau 'kembali'
   public function monitoring()
{
    // Kita ambil data peminjaman yang sedang dipinjam atau sudah kembali
    $peminjamans = Peminjaman::with(['user', 'alat'])
        ->whereIn('status', ['disetujui', 'selesai', 'kembali'])
        ->latest()
        ->get();

    return view('petugas.monitoring', compact('peminjamans'));
}

    public function laporan()
    {
        $peminjamans = Peminjaman::with(['user', 'alat'])->latest()->get();
        return view('petugas.laporan', compact('peminjamans'));
    }
}
