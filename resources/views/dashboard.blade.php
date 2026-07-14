<!DOCTYPE html>
<html>
<head>

    <title>Dashboard Peserta</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

</head>

<body class="bg-light">

    <nav class="navbar navbar-dark bg-primary">
        <div class="container">

            <span class="navbar-brand">
                UNIMAL EDUCENTER
            </span>

            <form method="POST" action="/logout">
                @csrf

                <button
                    type="submit"
                    class="btn btn-outline-light">

                    <i class="bi bi-box-arrow-right"></i>

                    Logout

                </button>

            </form>

        </div>
    </nav>

    @if(session('error'))

        <div class="alert alert-danger">

            {{ session('error') }}

        </div>

    @endif

    <div class="container mt-4">

        @if(session('error'))

            <div class="alert alert-danger alert-dismissible fade show">

                {{ session('error') }}

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
                </button>

            </div>

        @endif

        <div class="card shadow mb-4">

            <div class="card-body">

                <div class="row align-items-center">

                    <div class="col-md-2 text-center">

                        @if(auth()->user()->foto)

                            <img
                                src="{{ asset('storage/'.auth()->user()->foto) }}"
                                class="rounded-circle shadow border border-3 border-primary"
                                width="120"
                                height="120"
                                style="object-fit: cover;">

                        @else

                            <img
                                src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=0D6EFD&color=fff&size=120"
                                class="rounded-circle shadow">

                        @endif

                    </div>

                    @php

                    $jam = now()->hour;

                    if ($jam < 12) {

                        $salam = 'Selamat Pagi';

                    } elseif ($jam < 15) {

                        $salam = 'Selamat Siang';

                    } elseif ($jam < 18) {

                        $salam = 'Selamat Sore';

                    } else {

                        $salam = 'Selamat Malam';

                    }

                    @endphp

                    <div class="col-md-10">

                        <h2 class="fw-bold">

                            {{ $salam }},

                            {{ auth()->user()->name }}

                            👋

                        </h2>

                        <p class="text-muted">

                            Semoga hari ini menjadi langkah baru menuju ASN impian Anda.

                        </p>

                        @if($pakets->count())

                            <span class="badge bg-success">

                                {{ $pakets->count() }} Paket Aktif

                            </span>

                        @else

                            <span class="badge bg-danger">

                                Belum Memiliki Paket

                            </span>

                        @endif

                        @php

                            $pesanAdmin =

                            "Halo Admin ".\App\Helpers\SettingHelper::namaAplikasi().".

                            Saya membutuhkan bantuan.

                            Nama :
                            ".auth()->user()->name."

                            Kode Peserta :
                            ".auth()->user()->kode_peserta."

                            Email :
                            ".auth()->user()->email."

                            Mohon dibantu.

                            Terima kasih.";

                        @endphp

                        <hr>

                        <p>

                            <strong>Kode Peserta :</strong>

                            {{ auth()->user()->kode_peserta }}

                        </p>

                        <p>

                            <strong>Email :</strong>

                            {{ auth()->user()->email }}

                        </p>

                        <p>

                            <strong>No. HP :</strong>

                            {{ auth()->user()->telepon }}

                        </p>

                    </div>

                </div>

            </div>

        </div>

        <div class="alert alert-primary shadow-sm border-0">

            <h5>

                <i class="bi bi-stars"></i>

                Motivasi Hari Ini

            </h5>

            <p class="mb-0">

                Konsistensi belajar setiap hari
                lebih penting daripada belajar
                banyak tetapi tidak teratur.

            </p>

        </div>

        <div class="mt-3">

            <a
                href="https://wa.me/{{ \App\Helpers\SettingHelper::whatsapp() }}?text={{ urlencode($pesanAdmin) }}"
                target="_blank"
                class="btn btn-success">

                Hubungi Admin

            </a>

            <a
                href="{{ route('profil.edit') }}"
                class="btn btn-warning">

                Edit Profil

            </a>

        </div>

        <div class="row">

            <div class="col-md-4">

                <div class="card text-center shadow">

                    <div class="card-body">

                        <h5 class="mb-3">
                            Paket Saya
                        </h5>

                        @if($pakets->count())

                        <div class="row">

                            @foreach($pakets as $paket)

                                <div class="col-md-6 mb-3">

                                    <div class="card shadow-sm border-0 h-100">

                                        <div class="card-header bg-primary text-white">

                                            <strong>

                                                @if($paket->jenis == 'bimbel')

                                                    <i class="bi bi-book-fill"></i>

                                                @else

                                                    <i class="bi bi-clipboard-check-fill"></i>

                                                @endif

                                                {{ $paket->nama_paket }}

                                            </strong>

                                        </div>

                                        <div class="card-body">

                                            <div class="card bg-warning text-dark shadow border-0">

                                            <p class="mb-2">

                                                <strong>Jenis :</strong>

                                                @if($paket->jenis == 'bimbel')

                                                    <span class="badge bg-success">

                                                        Bimbel

                                                    </span>

                                                @else

                                                    <span class="badge bg-info">

                                                        Tryout

                                                    </span>

                                                @endif

                                            </p>

                                            <p class="mb-2">

                                                <strong>Status :</strong>

                                                <span class="badge bg-success">

                                                    {{ ucfirst($paket->pivot->status) }}

                                                </span>

                                            </p>

                                            <p class="mb-0">

                                                <strong>Berlaku sampai :</strong>

                                                <br>

                                                {{ \Carbon\Carbon::parse(
                                                    $paket->pivot->tanggal_berakhir
                                                )->translatedFormat('d F Y') }}

                                            </p>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            @endforeach

                        </div>

                        @else

                        <div class="alert alert-warning">

                            <h6>

                                Belum memiliki paket aktif

                            </h6>

                            Silakan hubungi Admin untuk melakukan aktivasi paket.

                        </div>

                        @endif

                    </div>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card text-center shadow">

                    <div class="card-body">

                        <div class="card bg-primary text-white shadow border-0">

                        <div class="mb-3">

                            <i class="bi bi-pencil-square text-white fs-1"></i>

                        </div>

                        <h5>

                            Total Tryout

                        </h5>

                        </div>

                        <h3>

                            {{ $totalTryout }}

                        </h3>

                    </div>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card text-center shadow">

                    <div class="card-body">

                        <div class="card bg-success text-white shadow border-0">

                        <div class="mb-3">

                            <i class="bi bi-award-fill text-white fs-1"></i>

                        </div>

                        <h5>Nilai Terbaik</h5>

                        </div>

                        <h3>{{ $nilaiTerbaik }}</h3>

                    </div>

                </div>

            </div>

        </div>

    <div class="card shadow mt-4">

        <div class="card-body">

            <h4>Menu Peserta</h4>

            <div class="d-grid gap-2 mt-3">

                @if($bolehTryout)
                    <a href="/tryout" class="btn btn-success">

                        Mulai Tryout

                    </a>
                @else
                    <button
                        class="btn btn-secondary"
                        disabled>

                        🔒 Paket Tryout Belum Aktif

                    </button>  

                @endif

                <a href="/hasil-saya"
                class="btn btn-primary">

                    Riwayat Hasil

                </a>

                <a href="/profil"
                class="btn btn-warning">

                    Profil Saya

                </a>

            </div>

        </div>

    </div>

    <div class="card shadow mt-4">

        <div class="card-header bg-primary text-white">

            <strong>Informasi Peserta</strong>

        </div>

        <div class="card-body">

            <div class="alert alert-success">

                Selamat datang di Bimbel CPNS UEC.
                Gunakan dashboard ini untuk mengakses paket belajar,
                tryout, dan melihat riwayat hasil.

            </div>

            <table class="table table-borderless">

                <tr>
                    <td width="220"><strong>Status Paket</strong></td>
                    <td>Aktif sesuai paket yang dimiliki.</td>
                </tr>

                <tr>
                    <td><strong>Tryout</strong></td>
                    <td>Dapat diakses apabila paket Tryout aktif.</td>
                </tr>

                <tr>
                    <td><strong>Bantuan</strong></td>
                    <td>Hubungi Admin melalui tombol WhatsApp.</td>
                </tr>

            </table>

        </div>

    </div>

    <hr class="mt-5">

    <div class="text-center text-muted mb-4">

        <p class="mb-1">

            © {{ date('Y') }}

            UNIMAL EDUCENTER

        </p>

        <small>

            Tetap semangat belajar dan raih impian menjadi ASN.

        </small>

    </div>

    @include('components.floating-whatsapp')

</body>
</html>