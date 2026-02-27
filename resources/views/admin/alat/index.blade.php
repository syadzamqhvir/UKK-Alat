@extends('layouts.admin')

@section('title', 'Daftar Inventaris Alat')

@section('content')
<style>
    /* Header Tabel & Button */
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

    /* Tabel Styling */
    .custom-table {
        width: 100%;
        border-collapse: collapse;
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

    /* Badge & Stok */
    .badge-kategori {
        background: #e0f0ff;
        color: var(--primary-blue);
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .stok-number {
        font-weight: 700;
        color: #191c24;
    }

    /* Aksi Buttons */
    .action-links a {
        text-decoration: none;
        font-weight: 600;
        font-size: 0.85rem;
        margin-right: 10px;
    }

    .btn-edit { color: #f6c23e; }
    .btn-delete { color: #e74a3b; }
    .btn-edit:hover, .btn-delete:hover { text-decoration: underline; }
</style>

<div class="table-header">
    <div class="breadcrumb">
        <small style="color: var(--text-muted)">Master Data / Alat</small>
    </div>
    <a href="/admin/alat/create" class="btn-add">
        <i class="fas fa-plus" style="margin-right: 8px;"></i> Tambah Alat
    </a>
</div>

<table class="custom-table">
    <thead>
        <tr>
            <th width="50">ID</th>
            <th>Nama Alat</th>
            <th>Kategori</th>
            <th width="100">Stok</th>
            <th width="150">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($alat as $a)
        <tr>
            <td><span style="color: #8a92a6;">#{{ $a->id }}</span></td>
            <td><strong>{{ $a->nama }}</strong></td>
            <td>
                <span class="badge-kategori">
                    <i class="fas fa-tag fa-xs"></i> {{ $a->kategori->nama }}
                </span>
            </td>
            <td>
                <span class="stok-number">{{ $a->stok }}</span>
                <small style="color: #8a92a6;">Unit</small>
            </td>
            <td>
                <div class="action-links">
                    <a href="/admin/alat/edit/{{ $a->id }}" class="btn-edit">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <a href="/admin/alat/delete/{{ $a->id }}"
                       class="btn-delete"
                       onclick="return confirm('Yakin hapus alat ini?')">
                        <i class="fas fa-trash"></i> Delete
                    </a>
                </div>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" style="text-align: center; padding: 30px; color: var(--text-muted);">
                Belum ada data alat.
            </td>
        </tr>
        @endforelse
    </tbody>
</table>

@endsection
