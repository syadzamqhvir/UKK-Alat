@extends('layouts.admin')

@section('title', 'Tambah User Baru')

@section('content')
<style>
    .form-container {
        max-width: 600px;
        margin: 0 auto;
        background: #ffffff;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
    }

    .form-header {
        margin-bottom: 25px;
        border-bottom: 1px solid #eee;
        padding-bottom: 15px;
    }

    .form-header h2 {
        margin: 0;
        font-size: 1.5rem;
        color: #333;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        font-size: 0.9rem;
        font-weight: 600;
        color: #555;
        margin-bottom: 8px;
    }

    .form-control {
        width: 100%;
        padding: 12px 15px;
        border: 2px solid #f0f0f0;
        border-radius: 10px;
        font-size: 0.95rem;
        transition: 0.3s;
        box-sizing: border-box;
    }

    .form-control:focus {
        border-color: var(--primary-blue);
        outline: none;
        background: #fcfdfe;
    }

    .btn-save {
        width: 100%;
        padding: 14px;
        background-color: var(--primary-blue);
        color: white;
        border: none;
        border-radius: 10px;
        font-size: 1rem;
        font-weight: bold;
        cursor: pointer;
        transition: 0.3s;
        margin-top: 10px;
    }

    .btn-save:hover {
        background-color: #1e76d8;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(45, 140, 240, 0.3);
    }

    .btn-back {
        display: block;
        text-align: center;
        margin-top: 15px;
        color: #888;
        text-decoration: none;
        font-size: 0.85rem;
    }

    .btn-back:hover { color: #333; }
</style>

<div class="form-container">
    <div class="form-header">
        <h2><i class="fas fa-user-plus" style="color: var(--primary-blue); margin-right: 10px;"></i> Tambah User</h2>
    </div>

    <form action="/admin/user/store" method="POST">
        @csrf

        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" class="form-control" placeholder="Masukkan nama lengkap..." required>
        </div>

        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" class="form-control" placeholder="Buat username unik..." required>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
        </div>

        <div class="form-group">
            <label>Role / Jabatan</label>
            <select name="role_id" class="form-control" required>
                <option value="" disabled selected>Pilih Role...</option>
                @foreach($roles as $role)
                    {{-- Sembunyikan pilihan Admin agar tidak bisa buat admin baru dari sini --}}
                    @if(strtolower($role->nama) !== 'admin')
                        <option value="{{ $role->id }}">{{ $role->nama }}</option>
                    @endif
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn-save">Simpan Data User</button>

        <a href="/admin/user" class="btn-back">
            <i class="fas fa-arrow-left"></i> Kembali ke Daftar User
        </a>
    </form>
</div>
@endsection
