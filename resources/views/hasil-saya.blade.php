<!DOCTYPE html>
<html>
<head>

<title>Riwayat Hasil</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body class="bg-light">

<div class="container mt-4">

    <h2>Riwayat Hasil Tryout</h2>

    <a href="/dashboard"
       class="btn btn-secondary mb-3">

       Kembali ke Dashboard

    </a>

    <table class="table table-bordered">

        <thead>

            <tr>
                <th>Tanggal</th>
                <th>TWK</th>
                <th>TIU</th>
                <th>TKP</th>
                <th>Total</th>
            </tr>

        </thead>

        <tbody>

        @foreach($hasils as $hasil)

            <tr>

                <td>
                    {{ $hasil->created_at }}
                </td>

                <td>
                    {{ $hasil->nilai_twk }}
                </td>

                <td>
                    {{ $hasil->nilai_tiu }}
                </td>

                <td>
                    {{ $hasil->nilai_tkp }}
                </td>

                <td>
                    <strong>
                        {{ $hasil->total_nilai }}
                    </strong>
                </td>

            </tr>

        @endforeach

        </tbody>

    </table>

</div>

</body>
</html>