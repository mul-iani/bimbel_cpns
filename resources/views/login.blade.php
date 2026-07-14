<!DOCTYPE html>

<html>
<head>
    <title>Login Peserta - Bimbel CPNS UEC</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background:#f8f9fa;
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
        }

        .login-card{
            width:100%;
            max-width:450px;
            border:none;
            border-radius:20px;
            overflow:hidden;
        }

        .logo{
            width:80px;
            height:80px;
            object-fit:contain;
        }

    </style>

</head>
<body>

<div class="card shadow-lg login-card border-0">

<div class="bg-primary text-white text-center p-4">

    <img
        src="{{ asset('images/logo.png') }}"
        class="logo mb-2"
        alt="Logo">

    <h4 class="mb-0">
        Bimbel CPNS UEC
    </h4>

</div>


<div class="card-body p-5">

    @if($errors->any())

        <div class="alert alert-danger">

            {{ $errors->first() }}

        </div>

    @endif

    <form method="POST" action="/login">

        @csrf

        <div class="mb-3">

            <label class="form-label">
                Email
            </label>

            <input
                type="email"
                name="email"
                class="form-control"
                required>

        </div>

        <div class="mb-4">

            <label class="form-label">
                Password
            </label>

            <input
                type="password"
                name="password"
                class="form-control"
                required>

        </div>

        <button
            type="submit"
            class="btn btn-warning w-100 fw-bold">

            Masuk

        </button>

    </form>

    <hr>

    <div class="text-center">

        Belum punya akun?

        <a href="/register">
            Daftar Sekarang
        </a>

    </div>

    <div class="text-center mt-3">

        <a href="/">
            ← Kembali ke Beranda
        </a>

    </div>

</div>

</div>

</body>
</html>
