<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <style>
        /* ==============================
        BACKGROUND PASTEL DIEM
        ================================ */
        body.login-page {
            font-family: 'Comic Sans MS', cursive, sans-serif;
            background: linear-gradient(135deg, 
                #a3c9f9,  /* biru pastel */
                #c9b6f2,  /* ungu pastel */
                #ffd7a3,  /* oranye pastel */
                #f5b6b6   /* pink pastel */
            );
            background-attachment: fixed;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        /* ==============================
        CARD REGISTER (Glass Effect)
        ================================ */
        .login-card {
            background: rgba(255, 255, 255, 0.6);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-radius: 20px;
            padding: 35px;
            width: 400px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
            border: 1px solid rgba(255,255,255,0.3);
        }

        .login-card h3 {
            text-align: center;
            font-size: 1.8rem;
            margin-bottom: 25px;
            color: #333;
            font-weight: bold;
        }

        /* Input */
        .login-card .form-control {
            border-radius: 10px;
            border: 1px solid #ccc;
            padding: 12px;
            font-size: 1rem;
            margin-bottom: 20px;
            width: 100%;
            background: rgba(255,255,255,0.8);
            box-sizing: border-box;
        }

        .login-card .form-control:focus {
            border-color: #7aa6f9;
            box-shadow: 0 0 6px rgba(122,166,249,0.4);
            background: rgba(255,255,255,0.95);
        }

        /* Tombol */
        .login-card .btn {
            background-color: #7aa6f9;
            color: #fff;
            font-weight: bold;
            border: none;
            border-radius: 10px;
            padding: 12px;
            width: 100%;
            font-size: 1.05rem;
            transition: all 0.3s;
            cursor: pointer;
        }

        .login-card .btn:hover {
            background-color: #5c8de0;
            transform: scale(1.02);
        }

        /* Error Box */
        .login-card .alert-danger {
            border-radius: 10px;
            font-size: 0.9rem;
            text-align: center;
            background-color: rgba(244,67,54,0.85);
            color: white;
            margin-bottom: 15px;
            padding: 10px;
        }

        /* Link bawah */
        .login-card p {
            text-align: center;
            margin-top: 15px;
        }

        .login-card a {
            color: #5c8de0;
            font-weight: bold;
            text-decoration: none;
        }

        .login-card a:hover {
            text-decoration: underline;
        }

        @media (max-width: 450px) {
            .login-card {
                width: 90%;
                padding: 25px;
            }
        }
    </style>
</head>
<body class="login-page">
    <div class="login-card">
        <h3>Register</h3>

        {{-- Notifikasi error --}}
        @if ($errors->any())
            <div class="alert-danger">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        {{-- Notifikasi sukses --}}
        @if (session('success'))
            <div style="background-color: rgba(76,175,80,0.85); color:white; padding:10px; border-radius:10px; margin-bottom:15px; text-align:center;">
                {{ session('success') }}
            </div>
        @endif

        {{-- Form Register --}}
        <form method="POST" action="{{ route('register.post') }}">
            @csrf
            <label for="">Nama Lengkap</label>
            <input type="text" name="nama" placeholder="Nama Lengkap" class="form-control" required>
            <label for="">Username</label>
            <input type="text" name="username" placeholder="Username" class="form-control" required>
            <label for="">Password</label>
            <input type="password" name="password" placeholder="Password" class="form-control" required>
            <button type="submit" class="btn">Daftar</button>
        </form>

        <p>Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a></p>
    </div>
</body>
</html>
