@extends('layouts.petugas')

@section('content')
<div class="mb-10 flex justify-between items-center">
    <div>
        <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Laporan Aktivitas</h1>
        <p class="text-gray-500 mt-1 font-medium">Rekapitulasi seluruh data peminjaman alat.</p>
    </div>
    <button onclick="window.print()" class="bg-red-600 text-white px-6 py-3 rounded-xl font-bold hover:bg-red-700 shadow-lg shadow-red-100 flex items-center gap-2">
        <i class="fas fa-print"></i> Print PDF
    </button>
</div>

<div class="bg-white rounded-[2.5rem] border border-gray-100 shadow-sm overflow-hidden border-t-4 border-t-red-600">
    <div class="p-8">
        <div class="text-center mb-10 border-b pb-6">
            <h2 class="text-xl font-black uppercase tracking-widest">Laporan Peminjaman Anywhere App</h2>
            <p class="text-sm text-gray-500 italic mt-1 font-semibold">Periode: {{ date('F Y') }}</p>
        </div>

        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="text-gray-900 text-xs uppercase font-black border-b-2 border-gray-100">
                    <th class="py-4">No</th>
                    <th class="py-4">User</th>
                    <th class="py-4">Alat</th>
                    <th class="py-4 text-center">Qty</th>
                    <th class="py-4">Status</th>
                    <th class="py-4 text-right">Tgl Pinjam</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($peminjamans as $index => $p)
                <tr class="text-sm font-medium text-gray-700">
                    <td class="py-4">{{ $index + 1 }}</td>
                    <td class="py-4 font-bold">{{ $p->user->username }}</td>
                    <td class="py-4 italic">{{ $p->alat->nama_alat }}</td>
                    <td class="py-4 text-center">{{ $p->jumlah }}</td>
                    <td class="py-4">
                        <span class="uppercase text-[10px] font-black {{ $p->status == 'selesai' ? 'text-green-600' : 'text-orange-600' }}">
                            {{ $p->status }}
                        </span>
                    </td>
                    <td class="py-4 text-right font-mono">{{ $p->tanggal_pinjam }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<style>
    @media print {
        nav, button { display: none !important; }
        body { background: white; }
        main { padding: 0 !important; margin: 0 !important; max-width: 100% !important; }
        .bg-white { border: none !important; shadow: none !important; }
    }
</style>
@endsection
