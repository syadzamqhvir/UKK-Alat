@extends('layouts.admin')

@section('title', 'Kelola Data Kategori')

@section('content')
<style>
    /* Styling Header Tabel & Tombol Tambah */
    .table-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }

    .btn-add {
        display: inline-flex;
        align-items: center;
        padding: 10px 20px;
        background-color: var(--primary-blue);
        color: white;
        text-decoration: none;
        border-radius: 10px;
        font-weight: 600;
        transition: 0.3s;
    }

    .btn-add:hover {
        background-color: #1e76d8;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(45, 140, 240, 0.2);
    }

    /* Styling Tabel Modern */
    .custom-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }

    .custom-table th {
        background-color: #f8f9fc;
        color: var(--text-muted);
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.75rem;
        padding: 15px;
        text-align: left;
        border-bottom: 2px solid var(--border-color);
    }

    .custom-table td {
        padding: 15px;
        border-bottom: 1px solid var(--border-color);
        color: var(--text-main);
        font-size: 0.9rem;
    }

    .custom-table tr:hover {
        background-color: #fcfdfe;
    }

    /* Badge ID */
    .badge-id {
        background: #f1f1f1;
        padding: 4px 8px;
        border-radius: 6px;
        font-weight: bold;
        color: #555;
    }

    /* Aksi Styling */
    .action-links a {
        text-decoration: none;
        font-weight: 600;
        font-size: 0.85rem;
    }

    .btn-edit { color: #f6c23e; margin-right: 10px; }
    .btn-delete { color: #e74a3b; }
    .btn-edit:hover, .btn-delete:hover { text-decoration: underline; }
</style>

<div class="table-header">
    <div class="breadcrumb">
        <small style="color: var(--text-muted)">Master Data / Kategori</small>
    </div>
    <a href="/admin/kategori/create" class="btn-add">
        <i class="fas fa-plus" style="margin-right: 8px;"></i> Tambah Kategori
    </a>
</div>

<table class="custom-table">
    <thead>
        <tr>
            <th width="80">ID</th>
            <th>Nama Kategori</th>
            <th width="150">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($kategori as $k)
        <tr>
            <td><span class="badge-id">#{{ $k->id }}</span></td>
            <td><strong>{{ $k->nama }}</strong></td>
            <td>
                <div class="action-links">
                    <a href="/admin/kategori/edit/{{ $k->id }}" class="btn-edit">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <a href="/admin/kategori/delete/{{ $k->id }}"
                       class="btn-delete"
                       onclick="return confirm('Yakin ingin menghapus kategori ini?')">
                        <i class="fas fa-trash"></i> Hapus
                    </a>
                </div>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@if($kategori->isEmpty())
    <div style="text-align: center; padding: 40px; color: var(--text-muted);">
        <i class="fas fa-folder-open fa-3x" style="margin-bottom: 15px; opacity: 0.3;"></i>
        <p>Belum ada data kategori.</p>
    </div>
@endif

@endsection
