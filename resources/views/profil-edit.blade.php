<!DOCTYPE html>
<html>

    <head>

        <title>Edit Profil</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
            rel="stylesheet">

    </head>

    <body class="bg-light">

        <div class="container mt-5">

            <div class="card shadow">

                <div class="card-header bg-primary text-white">

                    <h3>Edit Profil</h3>

                </div>

                <div class="card-body">

                    <form method="POST" 
                        action="{{ route('profil.update') }}"
                        enctype="multipart/form-data">

                        @csrf

                        <div class="mb-3">

                            <label>Nama</label>

                            <input
                                type="text"
                                name="name"
                                class="form-control"
                                value="{{ auth()->user()->name }}">

                        </div>

                        <div class="mb-3">

                            <label>Nomor HP</label>

                            <input
                                type="text"
                                name="telepon"
                                class="form-control"
                                value="{{ auth()->user()->telepon }}">

                        </div>

                        <div class="mb-3">

                            <label>Alamat</label>

                            <textarea
                                name="alamat"
                                class="form-control"
                                rows="4">{{ auth()->user()->alamat }}</textarea>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">

                                Foto Profil

                            </label>

                            @if(auth()->user()->foto)

                            <img
                                src="{{ asset('storage/'.auth()->user()->foto) }}"
                                width="150"
                                class="rounded-circle mb-3 border">

                            @endif

                            <input
                                type="file"
                                name="foto"
                                class="form-control">

                        </div>

                        <button class="btn btn-success">

                            Simpan

                        </button>

                        <a href="/profil" class="btn btn-secondary">

                            Kembali

                        </a>

                    </form>

                </div>

            </div>

        </div>

    </body>

</html>