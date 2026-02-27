<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - @yield('title')</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --sidebar-width: 260px;
            --primary-blue: #2d8cf0;
            --bg-light: #f4f7fa;
            --sidebar-bg: #ffffff;
            --text-main: #191c24;
            --text-muted: #8a92a6;
            --border-color: #f1f1f1;
        }

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-light);
            color: var(--text-main);
            display: flex;
        }

        /* --- Sidebar --- */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--sidebar-bg);
            border-right: 1px solid var(--border-color);
            position: fixed;
            display: flex;
            flex-direction: column;
            z-index: 100;
        }

        .sidebar-brand {
            padding: 35px 25px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--text-main);
        }

        .sidebar-brand i {
            color: var(--primary-blue);
        }

        /* --- Menu Navigasi --- */
        .sidebar-menu {
            list-style: none;
            padding: 0 15px;
            margin: 0;
            flex-grow: 1;
        }

        .sidebar-menu li {
            margin-bottom: 5px;
        }

        .sidebar-menu a {
            color: var(--text-muted);
            text-decoration: none;
            padding: 12px 18px;
            display: flex;
            align-items: center;
            border-radius: 12px;
            font-size: 0.95rem;
            font-weight: 500;
            transition: all 0.3s ease;
            border-left: 4px solid transparent; /* Placeholder untuk garis biru */
        }

        .sidebar-menu a i {
            width: 28px;
            font-size: 1.1rem;
            margin-right: 12px;
            text-align: center;
        }

        .sidebar-menu a:hover {
            background: #f8f9fa;
            color: var(--text-main);
        }

        /* Menu Aktif (Blue Style) */
        .sidebar-menu a.active {
            background: #f0f7ff;
            color: var(--primary-blue);
            font-weight: 600;
            border-left: 4px solid var(--primary-blue);
            border-radius: 4px 12px 12px 4px;
        }

        /* --- Footer / Profile --- */
        .sidebar-footer {
            padding: 20px;
            border-top: 1px solid var(--border-color);
            background: #fff;
        }

        .user-card {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-avatar {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            object-fit: cover;
        }

        .user-info {
            flex-grow: 1;
            overflow: hidden;
        }

        .user-name {
            display: block;
            font-weight: 600;
            font-size: 0.9rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .user-role {
            display: block;
            font-size: 0.75rem;
            color: var(--text-muted);
        }

        .btn-logout {
            color: var(--text-muted);
            text-decoration: none;
            font-size: 1.1rem;
            transition: 0.3s;
            padding: 5px;
        }

        .btn-logout:hover {
            color: #ff4d4f;
        }

        /* --- Main Content --- */
        .main-content {
            margin-left: var(--sidebar-width);
            width: calc(100% - var(--sidebar-width));
            padding: 40px;
            box-sizing: border-box;
        }

        .page-title {
            margin: 0 0 30px 0;
            font-size: 1.8rem;
            font-weight: 700;
        }

        .content-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 30px;
            border: 1px solid var(--border-color);
            box-shadow: 0 4px 12px rgba(0,0,0,0.02);
        }
    </style>
</head>
<body>

<aside class="sidebar">
    <div class="sidebar-brand">
        <i class="fas fa-layer-group"></i>
        <span>Zentro</span>
    </div>

    <ul class="sidebar-menu">
        <li>
            <a href="/dashboard" class="{{ request()->is('dashboard*') ? 'active' : '' }}">
                <i class="fas fa-th-large"></i> Dashboard
            </a>
        </li>
        <li>
            <a href="/admin/user" class="{{ request()->is('admin/user*') ? 'active' : '' }}">
                <i class="fas fa-user-friends"></i> User
            </a>
        </li>
        <li>
            <a href="/admin/kategori" class="{{ request()->is('admin/kategori*') ? 'active' : '' }}">
                <i class="fas fa-tag"></i> Kategori
            </a>
        </li>
        <li>
            <a href="/admin/alat" class="{{ request()->is('alat*') ? 'active' : '' }}">
                <i class="fas fa-box"></i> Alat
            </a>
        </li>
        <li>
            <a href="/admin/peminjaman" class="{{ request()->is('peminjaman*') ? 'active' : '' }}">
                <i class="fas fa-exchange-alt"></i> Peminjaman
            </a>
        </li>
        <li>
            <a href="/pengembalian" class="{{ request()->is('pengembalian*') ? 'active' : '' }}">
                <i class="fas fa-undo"></i> Pengembalian
            </a>
        </li>
    </ul>

    <div class="sidebar-footer">
        <div class="user-card">
            <img
                src="https://ui-avatars.com/api/?name={{ session('username') }}&background=random&bold=true"
                class="user-avatar"
            >
            <div class="user-info">
                <span class="user-name">{{ session('username') ?? 'Guest' }}</span>
                <span class="user-role">
                    @if(session('role_id') == 1) Admin
                    @elseif(session('role_id') == 2) Petugas
                    @else Peminjam @endif
                </span>
            </div>
            <a href="/logout" class="btn-logout" title="Keluar">
                <i class="fas fa-sign-out-alt"></i>
            </a>
        </div>
    </div>
</aside>

<main class="main-content">
    <h1 class="page-title">@yield('title')</h1>

    <div class="content-card">
        @yield('content')
    </div>
</main>

</body>
</html>
