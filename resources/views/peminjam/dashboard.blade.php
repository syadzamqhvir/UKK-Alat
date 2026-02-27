@extends('layouts.peminjam')

@section('content')
<div class="mb-10">
    <h1 class="text-3xl font-extrabold text-gray-900">Katalog Alat Tersedia</h1>
    <p class="text-gray-500 mt-1 font-medium">Pilih alat yang ingin kamu pinjam hari ini.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
    @foreach($alats as $alat)
    <div class="bg-white rounded-[2rem] border border-gray-100 shadow-sm p-6 hover:shadow-xl transition-all">
        <div class="w-12 h-12 bg-red-50 rounded-2xl flex items-center justify-center text-red-600 mb-4">
            <i class="fas fa-tools"></i>
        </div>
        <h3 class="font-black text-gray-900 text-lg leading-tight">{{ $alat->nama_alat }}</h3>
        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-1 mb-4">Sisa Stok: {{ $alat->stok }}</p>

        <form action="/peminjam/ajukan" method="POST" class="space-y-3">
            @csrf
            <input type="hidden" name="alat_id" value="{{ $alat->id }}">
            <div class="grid grid-cols-2 gap-2">
                <input type="number" name="jumlah" placeholder="Qty" min="1" max="{{ $alat->stok }}" required
                       class="w-full bg-gray-50 border-none rounded-xl text-xs font-bold p-3">
                <input type="date" name="tanggal_kembali" required
                       class="w-full bg-gray-50 border-none rounded-xl text-[10px] font-bold p-3">
            </div>
            <button type="submit" class="w-full bg-gray-900 text-white py-3 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-red-600 transition-all">
                Ajukan Pinjam
            </button>
        </form>
    </div>
    @endforeach
</div>
@endsection
