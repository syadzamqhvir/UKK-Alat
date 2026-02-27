<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Petugas Dashboard | Anywhere App</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#f8fafc]">

    <nav class="bg-white/80 backdrop-blur-md border-b border-gray-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">

                <div class="flex items-center gap-10">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-gradient-to-tr from-red-600 to-red-400 rounded-xl shadow-lg shadow-red-200 flex items-center justify-center text-white">
                            <i class="fas fa-cube"></i>
                        </div>
                        <span class="font-bold text-xl tracking-tight text-gray-900">Anywhere<span class="text-red-600">.</span></span>
                    </div>

                    <div class="hidden md:flex items-center bg-gray-100/50 p-1 rounded-2xl">
                        <a href="/petugas/dashboard" class="px-5 py-2 rounded-xl text-sm font-semibold transition-all {{ request()->is('petugas/dashboard') ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-500 hover:text-gray-900' }}">
                            Persetujuan
                        </a>
                        <a href="/petugas/monitoring" class="px-5 py-2 rounded-xl text-sm font-semibold text-gray-500 hover:text-gray-900 transition-all">
                            Monitoring
                        </a>
                        <a href="/petugas/laporan" class="px-5 py-2 rounded-xl text-sm font-semibold text-gray-500 hover:text-gray-900 transition-all">
                            Laporan
                        </a>
                    </div>
                </div>

                <div class="flex items-center gap-6">
                   <div class="text-right hidden sm:block">
    <p class="text-sm font-bold text-gray-900">{{ session('username') ?? 'Guest' }}</p>
    <p class="text-[10px] font-bold text-red-500 uppercase tracking-widest">
        @if(session('role_id') == 1) Admin
        @elseif(session('role_id') == 2) Petugas
        @else Peminjam @endif
    </p>
</div>
                    <div class="h-8 w-[1px] bg-gray-200"></div>

                    <a href="/logout" class="flex items-center gap-2 text-gray-400 hover:text-red-600 transition-colors group">
                        <span class="text-sm font-semibold group-hover:pr-1 transition-all">Keluar</span>
                        <i class="fas fa-sign-out-alt"></i>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
        @yield('content')
    </main>

</body>
</html>
