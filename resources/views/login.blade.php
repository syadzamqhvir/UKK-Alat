<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Admin System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --bg-dark: #161920;
            --primary-blue: #2d8cf0;
            --input-bg: #242834;
            --text-main: #ffffff;
            --text-dim: #94a3b8;
        }

        body, html {
            margin: 0;
            padding: 0;
            height: 100%;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg-dark);
            color: var(--text-main);
            overflow: hidden;
        }

        .login-container {
            display: flex;
            height: 100vh;
            width: 100%;
        }

        /* --- Sisi Kiri: Bagian Form --- */
        .login-form-section {
            flex: 1;
            min-width: 450px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 0 8%;
            background-color: var(--bg-dark);
            z-index: 5;
        }

        .brand-logo {
            font-size: 1.4rem;
            font-weight: bold;
            margin-bottom: 60px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo-dot {
            width: 22px;
            height: 22px;
            background: var(--primary-blue);
            border-radius: 50%;
        }

        .header-text { margin-bottom: 35px; }
        .header-text p:first-child {
            font-size: 0.75rem;
            letter-spacing: 2px;
            color: var(--text-dim);
            margin-bottom: 10px;
        }
        .header-text h1 { font-size: 2.5rem; margin: 0 0 10px 0; }
        .header-text p:last-child { color: var(--text-dim); }

        /* --- STYLE BARU UNTUK ALERT ERROR --- */
        .alert-error {
            background-color: rgba(220, 38, 38, 0.15);
            border: 1px solid #dc2626;
            color: #fca5a5;
            padding: 14px;
            border-radius: 12px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 0.85rem;
            animation: shake 0.4s ease-in-out;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-6px); }
            75% { transform: translateX(6px); }
        }

        .form-group { margin-bottom: 20px; }
        .form-group label {
            display: block;
            font-size: 0.85rem;
            color: var(--text-dim);
            margin-bottom: 8px;
            margin-left: 2px;
        }

        input {
            width: 100%;
            padding: 16px 20px;
            background: var(--input-bg);
            border: 2px solid transparent;
            border-radius: 12px;
            color: white;
            font-size: 1rem;
            outline: none;
            transition: 0.3s;
            box-sizing: border-box;
        }

        input:focus {
            border-color: var(--primary-blue);
            background: #2a2f3d;
        }

        .btn-login {
            width: 100%;
            padding: 16px;
            background: var(--primary-blue);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            margin-top: 25px;
            transition: 0.3s;
        }

        .btn-login:hover {
            background: #1e76d8;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(45, 140, 240, 0.3);
        }

        /* --- Sisi Kanan: Gambar --- */
        .login-image-section {
            flex: 1.4;
            position: relative;
            background-color: var(--bg-dark);
        }

        .bg-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .overlay-blend {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(to right,
                var(--bg-dark) 0%,
                rgba(22, 25, 32, 0.9) 10%,
                rgba(22, 25, 32, 0) 40%
            );
            z-index: 2;
        }

        .image-darken {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.2);
            z-index: 1;
        }

        /* CSS Tambahan agar Alert Terlihat Jelas */
    .alert-error {
        background-color: rgba(239, 68, 68, 0.2); /* Merah transparan */
        border: 2px solid #ef4444; /* Border Merah Terang */
        color: #fca5a5;
        padding: 15px;
        border-radius: 12px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 0.9rem;
        font-weight: 600;
        /* Efek getar agar user sadar ada yang salah */
        animation: shake 0.5s ease-in-out;
    }

    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-8px); }
        75% { transform: translateX(8px); }
    }

        @media (max-width: 900px) {
            .login-image-section { display: none; }
            .login-form-section { padding: 0 15%; }
        }
    </style>
</head>
<body>

    <div class="login-container">
        <div class="login-form-section">
            <div class="brand-logo">
                <div class="logo-dot"></div> Anywhere app.
            </div>

            <div class="header-text">
                <p>START FOR FREE</p>
                <h1>Sign in to Account.</h1>
                <p>Enter your details below</p>
            </div>

            @if (session()->has('loginError'))
                <div class="alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <span>{{ session('loginError') }}</span>
                </div>
            @endif

            <form method="POST" action="/login">
                @csrf
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" placeholder="Masukkan username" required autofocus>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="••••••••" required>
                </div>

                <button type="submit" class="btn-login">Login Sekarang</button>
            </form>
        </div>

        <div class="login-image-section">
            <div class="overlay-blend"></div>
            <div class="image-darken"></div>
            <img src="{{ asset('images/login.jpg') }}" alt="Login Background" class="bg-image">
        </div>
    </div>

</body>
</html>
