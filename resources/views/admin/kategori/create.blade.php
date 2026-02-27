@extends('layouts.admin')

@section('title', 'Tambah Kategori Baru')

@section('content')
<style>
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

    .form-control {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #e1e1e1;
        border-radius: 10px;
        font-family: 'Inter', sans-serif;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        box-sizing: border-box;
    }

    .form-control:focus {
        outline: none;
        border-color: var(--primary-blue);
        box-shadow: 0 0 0 4px rgba(45, 140, 240, 0.1);
    }

    .btn-container {
        display: flex;
        gap: 10px;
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
        transition: all 0.3s ease;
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
        transition: all 0.3s ease;
        display: inline-block;
        border: 1px solid #e1e1e1;
    }

    .btn-cancel:hover {
        background-color: #eee;
        color: var(--text-main);
    }
</style>

<div style="max-width: 600px;">
    <form method="POST" action="/admin/kategori/store">
        @csrf

        <div class="form-group">
            <label for="nama">Nama Kategori</label>
            <input
                type="text"
                id="nama"
                name="nama"
                class="form-control"
                placeholder="Masukkan nama kategori (Contoh: Kamera)"
                required
                autofocus
            >
            <small style="color: var(--text-muted); margin-top: 5px; display: block;">
                Pastikan nama kategori belum pernah terdaftar sebelumnya.
            </small>
        </div>

        <div class="btn-container">
            <button type="submit" class="btn-save">
                <i class="fas fa-save" style="margin-right: 8px;"></i> Simpan Kategori
            </button>
            <a href="/admin/kategori" class="btn-cancel">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
