<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Raport | Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #dbe0e6;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Segoe UI', sans-serif;
        }
        .login-box {
            background: white;
            padding: 30px 40px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            width: 380px;
            text-align: center;
        }
        .login-box h3 {
            font-weight: bold;
            color: #3b3b3b;
        }
        .form-control {
            border-radius: 5px;
        }
        .btn-login {
            background-color: #007bff;
            color: white;
            border: none;
            width: 100%;
            padding: 10px;
            border-radius: 5px;
            font-weight: 500;
        }
        .btn-login:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <h3>Register Akun</h3>
        <p>Buat akun untuk dapat login</p>

        {{-- alert --}}
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <form action="{{ route('register.process') }}" method="POST">
            @csrf

            <div class="mb-3 text-start">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" class="form-control" name="name" placeholder="Masukkan nama lengkap" required>
            </div>

            <div class="mb-3 text-start">
                <label class="form-label">Username / Email</label>
                <input type="text" class="form-control" name="email" placeholder="Masukkan username" required>
            </div>

            <div class="mb-3 text-start">
                <label class="form-label">Password</label>
                <input type="password" class="form-control" name="password" placeholder="Masukkan password" required>
            </div>

            <div class="mb-3 text-start">
                <label class="form-label">Role</label>
                <select class="form-control" name="role" required>
                    <option value="siswa">Siswa</option>
                    <option value="guru">Guru</option>
                    <option value="admin">Admin</option>
                </select>
            </div>

            <button type="submit" class="btn-login">Daftar</button>
        </form>

        <p class="mt-3" style="font-size: 13px;">
            Sudah punya akun?  
            <a href="{{ route('login') }}" class="text-primary">Login</a>
        </p>

        <p class="mt-2 text-muted" style="font-size: 12px;">&copy; {{ date('Y') }} Aplikasi Raport Online</p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

