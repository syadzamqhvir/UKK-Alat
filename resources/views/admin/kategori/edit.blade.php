@extends('layouts.admin')

@section('title', 'Edit Kategori')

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

    .btn-update {
        background-color: #f6c23e; /* Warna kuning khas tombol edit */
        color: #fff;
        border: none;
        padding: 12px 25px;
        border-radius: 10px;
        font-weight: 600;
        cursor: pointer;
        font-size: 0.95rem;
        transition: all 0.3s ease;
    }

    .btn-update:hover {
        background-color: #dda20a;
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

    .info-badge {
        display: inline-block;
        background: #f0f7ff;
        color: var(--primary-blue);
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 0.8rem;
        margin-bottom: 15px;
        font-weight: bold;
    }
</style>

<div style="max-width: 600px;">
    <span class="info-badge">Mengedit ID: #{{ $kategori->id }}</span>

    <form method="POST" action="/admin/kategori/update/{{ $kategori->id }}">
        @csrf

        <div class="form-group">
            <label for="nama">Nama Kategori</label>
            <input
                type="text"
                id="nama"
                name="nama"
                class="form-control"
                value="{{ $kategori->nama }}"
                placeholder="Masukkan nama kategori"
                required
            >
        </div>

        <div class="btn-container">
            <button type="submit" class="btn-update">
                <i class="fas fa-sync-alt" style="margin-right: 8px;"></i> Update Kategori
            </button>
            <a href="/admin/kategori" class="btn-cancel">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
