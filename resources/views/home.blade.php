<!DOCTYPE html>

<html>
<head>
    <title>Bimbel CPNS UNIMAL EDU CENTER</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>

    body{

        padding-top:75px;

    }    

    .hero{
    background:white;
    padding:100px 0;
    }

    .hero-title{
        color:#0d6efd;
        font-weight:bold;
    }

    .btn-daftar{
        background:#ffc107;
        border:none;
        color:black;
    }

    .btn-daftar:hover{
        background:#ffca2c;
    }

    .section-title{
        color:#0d6efd;
        font-weight:bold;
    }
        .section{
            padding:70px 0;
        }

        .card-hover{
            transition:0.3s;
        }

        .card-hover:hover{
            transform:translateY(-5px);
        }

        footer{
            background:#212529;
            color:white;
            padding:30px;
        }

    .hero img{

        transition:.4s;

    }

    .hero img:hover{

        transform:scale(1.05);

    }

    </style>

</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm fixed-top">

        <div class="container">

            <a class="navbar-brand fw-bold d-flex align-items-center" href="/">

                <img
                    src="{{ asset('images/logo.png') }}"
                    alt="Logo"
                    width="40"
                    height="40"
                    class="me-2">

                <span>UNIMAL EDUCENTER</span>

            </a>

            <div class="navbar-nav ms-auto">

                <a class="nav-link" href="#paket">Paket</a>
                <a class="nav-link" href="#faq">FAQ</a>
                <a class="nav-link" href="/login">Masuk</a>
                <a class="nav-link" href="/register">Daftar</a>

            </div>
        </div>
    </nav>

    <section class="hero">

        <div class="container">

            <div class="row align-items-center">

                <div class="col-md-6">

                    <h1 class="display-3 fw-bold mb-3">

                        Memandu Generasi, Mengantarkan Prestasi Bersama

                        <span class="text-warning">

                            Bimbel CPNS UEC

                        </span>

                    </h1>

                    <h4 class="fw-light mb-4">

                        Platform Bimbingan Belajar CPNS
                        berbasis web dengan sistem latihan
                        dan Tryout CAT.

                    </h4>

                    <p class="lead">

                        Belajar lebih terarah bersama tentor berpengalaman dan kompeten, simulasi tryout,
                        serta pemantauan hasil belajar, mulai langkahmu meraih kursi ASN.

                    </p>

                    <a href="/register" class="btn btn-daftar btn-lg">

                        Daftar Sekarang

                    </a>

                    <a href="/login" class="btn btn-primary btn-lg">

                        Masuk

                    </a>

                    @php

                        if(auth()->check()){

                            $pesanKonsultasi =

                        "Halo Admin ".\App\Helpers\SettingHelper::namaAplikasi().".

                        Saya sudah memiliki akun.

                        Nama :
                        ".auth()->user()->name."

                        Kode Peserta :
                        ".auth()->user()->kode_peserta."

                        Email :
                        ".auth()->user()->email."

                        Saya ingin berkonsultasi mengenai program bimbingan CPNS.

                        Terima kasih.";

                        }
                        
                        else{

                            $pesanKonsultasi =

                        "Halo Admin ".\App\Helpers\SettingHelper::namaAplikasi().".

                        Saya ingin berkonsultasi mengenai program bimbingan CPNS.

                        Mohon informasi lebih lanjut.

                        Terima kasih.";

                        }

                    @endphp

                    <a
                        href="https://wa.me/{{ \App\Helpers\SettingHelper::whatsapp() }}?text={{ urlencode($pesanKonsultasi) }}"
                        target="_blank"
                        class="btn btn-success btn-lg">

                        Konsultasi Gratis

                    </a>

                </div>

                <div class="col-md-6 text-center">

                    <img
                    src="{{ asset('images/logo.png') }}"
                    style="max-width:300px;">

                </div>

            </div>

        </div>

    </section>

    <section class="section">

        <div class="container">

            <h2 class="text-center mb-5">
            Mengapa Memilih Kami?
            </h2>

            <div class="row">

                <div class="col-md-4">

                    <div class="card card-hover shadow">

                        <div class="card-body text-center">

                            <i class="bi bi-journal-bookmark-fill fs-1 text-primary"></i>

                            <h4 class="mt-3">

                            Bank Soal Lengkap

                            </h4>

                            <p>
                            Ratusan soal TWK, TIU dan TKP.
                            </p>

                        </div>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="card card-hover shadow">

                        <div class="card-body text-center">

                            <i class="bi bi-laptop text-success fs-1"></i>

                            <h4 class="mt-3">
                                
                                Simulasi CAT
                            
                            </h4>

                            <p>
                            Pengalaman tryout seperti ujian asli.
                            </p>

                        </div>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="card card-hover shadow">

                        <div class="card-body text-center">

                            <i class="bi bi-graph-up-arrow text-warning fs-1 text-primary"></i>

                            <h4 class="mt-3">
                                
                                Analisis Nilai
                            
                            </h4>

                            <p>
                                Pantau perkembangan hasil belajar.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <section id="paket" class="section bg-light">

        <div class="container">

            <h2 class="text-center mb-5 section-title">
                Paket Bimbel
            </h2>

            <div class="row">

                @foreach($pakets as $paket)

                    <div class="col-md-4">

                        <div class="card shadow card-hover mb-4">

                            <div class="card-body">

                                <h4 class="fw-bold">

                                    {{ $paket->nama_paket }}

                                </h4>

                                @if($paket->jenis == 'tryout')

                                    <span class="badge bg-primary mb-3">

                                        TRYOUT

                                    </span>

                                @else

                                    <span class="badge bg-success mb-3">

                                        BIMBEL

                                    </span>

                                @endif

                                <h3 class="text-success fw-bold">

                                    Rp {{ number_format($paket->harga) }}

                                </h3>

                                <p>

                                    {{ $paket->deskripsi }}

                                </p>

                                <hr>

                                <p class="mb-2">

                                    Masa Aktif :
                                    <strong>{{ $paket->masa_aktif }} Hari</strong>

                                </p>

                                @php

                                    if(auth()->check()){

                                        $pesan =

                                    "Halo Admin ".\App\Helpers\SettingHelper::namaAplikasi().".

                                    Saya sudah memiliki akun.

                                    Nama :
                                    ".auth()->user()->name."

                                    Kode Peserta :
                                    ".auth()->user()->kode_peserta."

                                    Email :
                                    ".auth()->user()->email."

                                    Saya ingin membeli paket:

                                    ".$paket->nama_paket."

                                    Harga :
                                    Rp ".number_format($paket->harga)."

                                    Mohon diproses.

                                    Terima kasih.";

                                    }
                                    else{

                                        $pesan =

                                    "Halo Admin ".\App\Helpers\SettingHelper::namaAplikasi().".

                                    Saya ingin membeli paket:

                                    ".$paket->nama_paket."

                                    Harga :
                                    Rp ".number_format($paket->harga)."

                                    Mohon informasi pembayaran.

                                    Terima kasih.";

                                    }

                                @endphp

                                <a

                                    href="https://wa.me/{{ \App\Helpers\SettingHelper::whatsapp() }}?text={{ urlencode($pesan) }}"

                                    target="_blank"

                                    class="btn btn-success w-100">

                                    Beli via WhatsApp

                                </a>

                            </div>

                        </div>

                    </div>

                @endforeach

            </div>

        </div>

    </section>

    

    <section id="faq" class="section bg-light">

        <div class="container">

            <h2 class="text-center mb-5 section-title">
                Pertanyaan yang Sering Diajukan
            </h2>

            <div class="accordion" id="faqAccordion">

                <div class="accordion-item">

                    <h2 class="accordion-header">

                        <button class="accordion-button"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#faq1">

                            Bagaimana cara membeli paket?

                        </button>

                    </h2>

                    <div id="faq1"
                        class="accordion-collapse collapse show">

                        <div class="accordion-body">

                            Pilih paket yang diinginkan,
                            kemudian klik tombol
                            <strong>Beli via WhatsApp</strong>.
                            Admin akan membantu proses aktivasi.

                        </div>

                    </div>

                </div>

                <div class="accordion-item">

                    <h2 class="accordion-header">

                        <button class="accordion-button collapsed"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#faq2">

                            Kapan paket aktif?

                        </button>

                    </h2>

                    <div id="faq2"
                        class="accordion-collapse collapse">

                        <div class="accordion-body">

                            Paket akan aktif setelah pembayaran
                            dikonfirmasi oleh admin.

                        </div>

                    </div>

                </div>

                <div class="accordion-item">

                    <h2 class="accordion-header">

                        <button class="accordion-button collapsed"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#faq3">

                            Bagaimana mengerjakan Tryout?

                        </button>

                    </h2>

                    <div id="faq3"
                        class="accordion-collapse collapse">

                        <div class="accordion-body">

                            Setelah paket aktif,
                            peserta dapat login dan membuka menu Tryout.

                        </div>

                    </div>

                </div>

            </div>

            <div class="text-center mt-5">

                <h5>

                    Masih memiliki pertanyaan?

                </h5>

                <a
                    href="https://wa.me/{{ \App\Helpers\SettingHelper::whatsapp() }}?text={{ urlencode($pesanKonsultasi) }}"
                    target="_blank"
                    class="btn btn-success">

                    Hubungi Admin

                </a>

            </div>

        </div>

    </section>

    <footer class="bg-dark text-white py-5">

        <div class="container text-center">

        <img
        src="{{ asset('images/logo.png') }}"
        width="60"
        class="mb-3">

        <h4>

        UNIMAL EDUCENTER

        </h4>

        <p>

        Platform Bimbingan Belajar CPNS
        berbasis web.

        </p>

        <hr>

        <p>

        © {{ date('Y') }}

        UNIMAL EDUCENTER

        </p>

        </div>

    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @include('components.floating-whatsapp')

</body>
</html>
