@extends('layouts.admin')

@section('title', 'Dashboard Utama')

@section('content')
<style>
    /* Styling khusus komponen Dashboard */
    .stats-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-card {
        padding: 20px;
        border-radius: 10px;
        color: white;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: transform 0.2s;
    }

    .stat-card:hover { transform: translateY(-5px); }

    .bg-blue { background: linear-gradient(45deg, #4e73df, #224abe); }
    .bg-green { background: linear-gradient(45deg, #1cc88a, #13855c); }
    .bg-yellow { background: linear-gradient(45deg, #f6c23e, #dda20a); }
    .bg-red { background: linear-gradient(45deg, #e74a3b, #be2617); }

    .stat-info h3 { font-size: 0.8rem; text-transform: uppercase; margin-bottom: 5px; opacity: 0.8; }
    .stat-info div { font-size: 1.5rem; font-weight: bold; }
    .stat-icon { font-size: 2rem; opacity: 0.3; }

    .recent-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 20px;
    }

    .table-mini {
        width: 100%;
        border-collapse: collapse;
    }

    .table-mini th { text-align: left; padding: 12px; border-bottom: 2px solid #eee; color: #555; }
    .table-mini td { padding: 12px; border-bottom: 1px solid #eee; font-size: 0.9rem; }

    .badge {
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 0.75rem;
        font-weight: bold;
    }
    .badge-success { background: #eafaf1; color: #2ecc71; }
    .badge-warning { background: #fef9e7; color: #f1c40f; }
</style>

<div class="stats-container">
    <div class="stat-card bg-blue">
        <div class="stat-info">
            <h3>Total User</h3>
            <div class="stat-value">{{ $totalUser ?? '0' }}</div>
        </div>
        <i class="fas fa-users stat-icon"></i>
    </div>
    <div class="stat-card bg-green">
        <div class="stat-info">
            <h3>Alat Tersedia</h3>
            <div>45</div>
        </div>
        <i class="fas fa-box stat-icon"></i>
    </div>
    <div class="stat-card bg-yellow">
        <div class="stat-info">
            <h3>Sedang Dipinjam</h3>
            <div>12</div>
        </div>
        <i class="fas fa-hand-holding stat-icon"></i>
    </div>
    <div class="stat-card bg-red">
        <div class="stat-info">
            <h3>Terlambat</h3>
            <div>3</div>
        </div>
        <i class="fas fa-exclamation-triangle stat-icon"></i>
    </div>
</div>

<div class="recent-grid">
    <div>
        <h3 style="margin-bottom: 15px; color: #333;">Peminjaman Terbaru</h3>
        <table class="table-mini">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Alat</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Rizky Amalia</td>
                    <td>Kamera Sony A7III</td>
                    <td><span class="badge badge-success">Selesai</span></td>
                </tr>
                <tr>
                    <td>Ahmad Subarjo</td>
                    <td>Tripod Libec</td>
                    <td><span class="badge badge-warning">Dipinjam</span></td>
                </tr>
            </tbody>
        </table>
    </div>

    <div style="background: #fdfdfd; padding: 15px; border-radius: 10px; border: 1px dashed #ccc;">
        <h3 style="font-size: 1rem; margin-bottom: 10px;">Shortcut Cepat</h3>
        <ul style="list-style: none; padding: 0;">
            <li style="margin-bottom: 8px;">
                <a href="/peminjaman/create" style="color: #4e73df; text-decoration: none; font-size: 0.9rem;">
                    <i class="fas fa-plus-circle"></i> Input Peminjaman Baru
                </a>
            </li>
            <li>
                <a href="/alat/create" style="color: #4e73df; text-decoration: none; font-size: 0.9rem;">
                    <i class="fas fa-plus-circle"></i> Tambah Stok Alat
                </a>
            </li>
        </ul>
    </div>
</div>
@endsection
