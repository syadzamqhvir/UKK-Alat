@extends('layouts.petugas')

@section('content')
<div class="mb-10 flex justify-between items-end">
    <div>
        <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Monitoring Pengembalian</h1>
        <p class="text-gray-500 mt-1 font-medium">Pantau alat yang sedang aktif dipinjam oleh user.</p>
    </div>
</div>

<div class="bg-white rounded-[2.5rem] border border-gray-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="text-gray-400 text-[10px] uppercase font-bold tracking-[0.15em] bg-gray-50/50">
                    <th class="px-8 py-5">Peminjam</th>
                    <th class="px-8 py-5">Alat</th>
                    <th class="px-8 py-5">Tgl Pinjam</th>
                    <th class="px-8 py-5">Batas Kembali</th>
                    <th class="px-8 py-5 text-right">Tindakan</th>
                </tr>
            </thead>
           <tbody class="divide-y divide-gray-50">
    @forelse($peminjamans as $p)
    <tr class="group hover:bg-gray-50/80 transition-all">
        <td class="px-8 py-6 font-bold text-gray-900">{{ $p->user->username }}</td>
        <td class="px-8 py-6 font-semibold text-gray-700">{{ $p->alat->nama_alat }}</td>
        <td class="px-8 py-6 text-sm text-gray-500">{{ $p->tanggal_pinjam }}</td>

        <td class="px-8 py-6">
            @if($p->status == 'disetujui')
                <span class="text-blue-600 bg-blue-50 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest">Sedang Dipinjam</span>
            @else
                <span class="text-green-600 bg-green-50 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest">Sudah Kembali (Auto)</span>
            @endif
        </td>

        <td class="px-8 py-6 text-right">
            @if($p->denda > 0)
                <div class="flex flex-col items-end gap-1">
                    <span class="text-red-600 bg-red-50 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest w-fit">
                        Telat: Rp{{ number_format($p->denda, 0, ',', '.') }}
                    </span>
                    <p class="text-[9px] text-gray-400 font-bold italic">*Denda 5rb/hari</p>
                </div>
            @else
                <span class="text-green-600 bg-green-50 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest">
                    Tidak Ada Denda
                </span>
            @endif
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="5" class="px-8 py-10 text-center text-gray-400 italic">Belum ada aktivitas peminjaman.</td>
    </tr>
    @endforelse
</tbody>
        </table>
    </div>
</div>
@endsection
