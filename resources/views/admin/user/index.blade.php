    @extends('layouts.admin')

    @section('title', 'Kelola Data User')

    @section('content')
    <style>
        /* CSS kamu tetap sama */
        .btn-add {
            display: inline-flex;
            align-items: center;
            padding: 10px 20px;
            background-color: var(--primary-blue);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            margin-bottom: 25px;
            transition: 0.3s;
        }

        .btn-add:hover {
            background-color: #1e76d8;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(45, 140, 240, 0.2);
        }

        .table-container { width: 100%; overflow-x: auto; }

        .custom-table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            border-radius: 12px;
            overflow: hidden;
        }

        .custom-table th {
            background-color: #f8f9fc;
            color: #4e73df;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.8rem;
            padding: 15px;
            text-align: left;
            border-bottom: 2px solid #e3e6f0;
        }

        .custom-table td {
            padding: 15px;
            border-bottom: 1px solid #e3e6f0;
            color: #5a5c69;
            font-size: 0.9rem;
        }

        .custom-table tr:hover { background-color: #f8f9fc; }

        .badge-role {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: bold;
            background-color: #ebf2ff;
            color: #4e73df;
        }

        .action-links { display: flex; gap: 10px; }
        .btn-edit { color: #f6c23e; text-decoration: none; font-weight: bold; }
        .btn-delete { color: #e74a3b; text-decoration: none; font-weight: bold; }
        .btn-edit:hover, .btn-delete:hover { text-decoration: underline; }
    </style>

    <div class="table-header">
        <a href="/admin/user/create" class="btn-add">
            <i class="fas fa-plus" style="margin-right: 8px;"></i> Tambah User Baru
        </a>
    </div>

    <div class="table-container">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Lengkap</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                    {{-- Cek apakah role user bukan admin --}}
                    @if(strtolower($user->role->nama) !== 'admin')
                    <tr>
                        <td><strong>#{{ $user->id }}</strong></td>
                        <td>{{ $user->nama }}</td>
                        <td><code style="color: #e83e8c;">{{ $user->username }}</code></td>
                        <td>
                            <span class="badge-role">{{ $user->role->nama }}</span>
                        </td>
                        <td>
                            <div class="action-links">
                                <a href="/admin/user/edit/{{ $user->id }}" class="btn-edit">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <span style="color: #d1d3e2;">|</span>
                                <a href="/admin/user/delete/{{ $user->id }}"
                                class="btn-delete"
                                onclick="return confirm('Yakin ingin menghapus user ini?')">
                                    <i class="fas fa-trash"></i> Delete
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endif
                @endforeach
            </tbody>
        </table>
    </div>

    @if($users->where('role.nama', '!=', 'admin')->isEmpty())
        <div style="text-align: center; padding: 40px; color: #b7b9cc;">
            <i class="fas fa-user-slash fa-3x" style="margin-bottom: 15px;"></i>
            <p>Tidak ada data user (selain Admin) untuk ditampilkan.</p>
        </div>
    @endif

    @endsection
