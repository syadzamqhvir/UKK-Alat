@extends('layouts.petugas')

@section('content')
<div class="mb-10">
   <div class="text-right hidden sm:block">
    <p class="text-sm font-bold text-gray-900">{{ session('username') ?? 'Guest' }}</p>
    <p class="text-[10px] font-bold text-red-500 uppercase tracking-widest">
        @if(session('role_id') == 1) Admin
        @elseif(session('role_id') == 2) Petugas
        @else Peminjam @endif
    </p>
</div>
    <p class="text-gray-500 mt-1 font-medium">Panel kendali petugas untuk persetujuan alat.</p>
</div>

<div class="bg-white rounded-[2.5rem] border border-gray-100 shadow-sm overflow-hidden">
    <div class="px-8 py-7 border-b border-gray-50 flex justify-between items-center bg-gray-50/30">
        <h3 class="font-bold text-gray-900 text-lg">Daftar Pengajuan Peminjaman</h3>
        <a href="/petugas/laporan" class="bg-gray-900 text-white px-5 py-2.5 rounded-xl text-xs font-bold hover:bg-red-600 transition-all flex items-center gap-2">
            <i class="fas fa-file-pdf"></i> Cetak Laporan
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="text-gray-400 text-[10px] uppercase font-bold tracking-[0.15em]">
                    <th class="px-8 py-5">Peminjam</th>
                    <th class="px-8 py-5">Alat</th>
                    <th class="px-8 py-5 text-center">Jumlah</th>
                    <th class="px-8 py-5">Status</th>
                    <th class="px-8 py-5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($peminjamans as $p)
                <tr class="group hover:bg-gray-50/80 transition-all">
                    <td class="px-8 py-6">
                        <p class="font-bold text-gray-900">{{ $p->user->username }}</p>
                    </td>
                    <td class="px-8 py-6 font-bold text-gray-700">
                        {{ $p->alat->nama_alat ?? 'Alat Tidak Ditemukan' }}
                    </td>
                    <td class="px-8 py-6 text-center font-bold text-gray-600">
                        {{ $p->jumlah }}
                    </td>
                    <td class="px-8 py-6">
                        @if($p->status == 'menunggu')
                            <span class="bg-orange-100 text-orange-600 px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-wider">Menunggu</span>
                        @elseif($p->status == 'disetujui')
                            <span class="bg-green-100 text-green-600 px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-wider">Disetujui</span>
                        @endif
                    </td>
                    <td class="px-8 py-6 text-right">
                        @if($p->status == 'menunggu')
                            <form action="/petugas/setujui/{{ $p->id }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="bg-red-600 text-white px-5 py-2 rounded-xl text-xs font-bold hover:bg-red-700 transition-all shadow-md shadow-red-100">
                                    Setujui
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
