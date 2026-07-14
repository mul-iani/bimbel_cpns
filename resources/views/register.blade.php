<!DOCTYPE html>

<html>
<head>
    <title>Daftar Peserta - Bimbel CPNS UEC</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

    body{
        background:#f8f9fa;
        min-height:100vh;
        display:flex;
        justify-content:center;
        align-items:center;
        padding:30px 0;
    }

    .register-card{
        width:100%;
        max-width:650px;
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

<div class="card shadow-lg register-card">

<div class="bg-primary text-white text-center p-4">

    <img
        src="{{ asset('images/logo.png') }}"
        class="logo mb-2"
        alt="Logo">

    <h4 class="mb-0">
        Bimbel CPNS UEC
    </h4>

    <small>
        Registrasi Peserta
    </small>

</div>

<div class="card-body p-4">

    @if($errors->any())

        <div class="alert alert-danger">

            <ul class="mb-0">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    <form action="/register" method="POST">

        @csrf

        <div class="mb-3">

            <label class="form-label">
                Nama Lengkap
            </label>

            <input
                type="text"
                name="name"
                class="form-control"
                required>

        </div>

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

        <div class="mb-3">

            <label class="form-label">
                Nomor Telepon
            </label>

            <input
                type="text"
                name="telepon"
                class="form-control">

        </div>

        <div class="mb-3">

            <label class="form-label">
                Alamat
            </label>

            <textarea
                name="alamat"
                rows="3"
                class="form-control"></textarea>

        </div>

        <div class="mb-3">

            <label class="form-label">
                Password
            </label>

            <input
                type="password"
                name="password"
                class="form-control"
                required>

        </div>

        <div class="mb-4">

            <label class="form-label">
                Konfirmasi Password
            </label>

            <input
                type="password"
                name="password_confirmation"
                class="form-control"
                required>

        </div>

        <button
            type="submit"
            class="btn btn-warning w-100 fw-bold">

            Daftar Sekarang

        </button>

    </form>

    <hr>

    <div class="text-center">

        Sudah punya akun?

        <a href="/login">
            Login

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
