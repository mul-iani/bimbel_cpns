<!DOCTYPE html>
<html>

<head>

    <title>Daftar Paket</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

</head>

<body class="bg-light">

<div class="container py-5">

    <h2 class="mb-4">

        📦 Daftar Paket

    </h2>

    <div class="row">

        @foreach($pakets as $paket)

            <div class="col-md-4 mb-4">

                <div class="card shadow h-100">

                    <div class="card-body">

                        <h4>

                            {{ $paket->nama_paket }}

                        </h4>

                        <hr>

                        <span class="badge bg-primary">

                            {{ ucfirst($paket->jenis) }}

                        </span>

                        <h3 class="mt-3">

                            Rp {{ number_format($paket->harga,0,',','.') }}

                        </h3>

                        <p>

                            Masa Aktif

                            <b>

                                {{ $paket->masa_aktif }}

                                Hari

                            </b>

                        </p>

                        <p>

                            {{ $paket->deskripsi }}

                        </p>

                    </div>

                </div>

            </div>

        @endforeach

    </div>

</div>

</body>

</html>