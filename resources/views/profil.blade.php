<!DOCTYPE html>
<html>
<head>

    <title>Profil Peserta</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">

    <div class="container">

        <span class="navbar-brand">

            UNIMAL EDUCENTER

        </span>

        <a href="/dashboard" class="btn btn-light">

            Dashboard

        </a>

    </div>

</nav>

<div class="container mt-4">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card shadow border-0">

                <div class="card-header bg-primary text-white">

                    <h4 class="mb-0">

                        👤 Profil Peserta

                    </h4>

                </div>

                <div class="card-body">

                    <div class="text-center mb-4">

                        <div class="text-center mb-4">

                            @if($user->foto)

                                <img
                                    src="{{ asset('storage/'.$user->foto) }}"
                                    class="rounded-circle shadow border border-3 border-primary"
                                    width="180"
                                    height="180"
                                    style="object-fit: cover;">

                            @else

                                <img
                                    src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=0D6EFD&color=fff&size=180"
                                    class="rounded-circle shadow border border-3 border-primary"
                                    width="180"
                                    height="180">

                            @endif

                        </div>

                    <table class="table">

                        <tr>

                            <th width="200">

                                Nama

                            </th>

                            <td>

                                {{ $user->name }}

                            </td>

                        </tr>

                        <tr>

                            <th>

                                Kode Peserta

                            </th>

                            <td>

                                {{ $user->kode_peserta }}

                            </td>

                        </tr>

                        <tr>

                            <th>

                                Email

                            </th>

                            <td>

                                {{ $user->email }}

                            </td>

                        </tr>

                        <tr>

                            <th>

                                No. HP

                            </th>

                            <td>

                                {{ $user->telepon }}

                            </td>

                        </tr>

                        <tr>

                            <th>

                                Alamat

                            </th>

                            <td>

                                {{ $user->alamat }}

                            </td>

                        </tr>

                    </table>

                </div>

            </div>

            <div class="card shadow border-0 mt-4">

                <div class="card-header bg-success text-white">

                    <h5 class="mb-0">

                        Paket Saya

                    </h5>

                </div>

                <div class="card-body">

                    @forelse($pakets as $paket)

                        <div class="alert alert-success">

                            <strong>

                                {{ $paket->nama_paket }}

                            </strong>

                            <br>

                            Jenis :

                            {{ ucfirst($paket->jenis) }}

                            <br>

                            Berlaku sampai :

                            {{ \Carbon\Carbon::parse(
                                $paket->pivot->tanggal_berakhir
                            )->translatedFormat('d F Y') }}

                        </div>

                    @empty

                        <div class="alert alert-danger">

                            Belum memiliki paket aktif.

                        </div>

                    @endforelse

                </div>

            </div>

            <div class="card shadow border-0 mt-4">

                <div class="card-body text-center">

                    <a href="{{ route('profil.edit') }}" class="btn btn-warning">

                        Edit Profil

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>