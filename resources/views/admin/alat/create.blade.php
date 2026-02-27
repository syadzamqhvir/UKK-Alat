@extends('layouts.admin')

@section('title', 'Tambah Inventaris Alat')

@section('content')
<style>
    .form-container {
        max-width: 700px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        font-weight: 600;
        margin-bottom: 8px;
        color: var(--text-main);
        font-size: 0.9rem;
    }

    /* Styling untuk Input, Select, dan Textarea */
    .form-control {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #e1e1e1;
        border-radius: 10px;
        font-family: 'Inter', sans-serif;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        box-sizing: border-box;
        background-color: #fff;
    }

    .form-control:focus {
        outline: none;
        border-color: var(--primary-blue);
        box-shadow: 0 0 0 4px rgba(45, 140, 240, 0.1);
    }

    textarea.form-control {
        resize: vertical;
        min-height: 100px;
    }

    /* Grid untuk input pendek */
    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .btn-container {
        display: flex;
        gap: 12px;
        margin-top: 30px;
    }

    .btn-save {
        background-color: var(--primary-blue);
        color: white;
        border: none;
        padding: 12px 25px;
        border-radius: 10px;
        font-weight: 600;
        cursor: pointer;
        font-size: 0.95rem;
        transition: 0.3s;
    }

    .btn-save:hover {
        background-color: #1e76d8;
        transform: translateY(-2px);
    }

    .btn-cancel {
        background-color: #f8f9fa;
        color: var(--text-muted);
        text-decoration: none;
        padding: 12px 25px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 0.95rem;
        border: 1px solid #e1e1e1;
        transition: 0.3s;
    }

    .btn-cancel:hover {
        background-color: #eee;
        color: var(--text-main);
    }
</style>

<div class="form-container">
    <div style="margin-bottom: 25px;">
        <a href="/admin/alat" style="text-decoration: none; color: var(--primary-blue); font-size: 0.9rem;">
            <i class="fas fa-arrow-left"></i> Kembali ke Daftar Alat
        </a>
    </div>

    <form method="POST" action="/admin/alat/store">
        @csrf

        <div class="form-group">
            <label for="nama">Nama Alat</label>
            <input type="text" name="nama" id="nama" class="form-control" placeholder="Contoh: Sony Alpha A7 III" required>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="kategori_id">Kategori</label>
                <select name="kategori_id" id="kategori_id" class="form-control" required>
                    <option value="" hidden>Pilih Kategori</option>
                    @foreach($kategori as $k)
                        <option value="{{ $k->id }}">{{ $k->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="stok">Jumlah Stok</label>
                <input type="number" name="stok" id="stok" class="form-control" placeholder="0" min="0" required>
            </div>
        </div>

        <div class="form-group">
            <label for="deskripsi">Deskripsi Alat</label>
            <textarea name="deskripsi" id="deskripsi" class="form-control" placeholder="Tuliskan spesifikasi atau kondisi alat..."></textarea>
        </div>

        <div class="btn-container">
            <button type="submit" class="btn-save">
                <i class="fas fa-plus-circle"></i> Simpan Alat
            </button>
            <a href="/admin/alat" class="btn-cancel">Batal</a>
        </div>
    </form>
</div>
@endsection
