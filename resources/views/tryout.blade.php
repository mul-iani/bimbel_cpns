<!DOCTYPE html>
<html>
<head>
    <title>Tryout CPNS</title>

    <style>

        body{
            font-family: Arial, sans-serif;
            max-width:900px;
            margin:auto;
            padding:20px;
        }

        .soal{
            border:1px solid #ddd;
            padding:15px;
            margin-bottom:20px;
            border-radius:10px;
        }

        .timer{
            color:red;
            font-size:24px;
            font-weight:bold;
        }

        button{
            padding:10px 20px;
            cursor:pointer;
        }

    </style>

</head>
<body>

<div class="card mb-3">
    <div class="card-body">

        <strong>
            {{ auth()->user()->name }}
        </strong>

        <br>

        Kode Peserta:
        {{ auth()->user()->kode_peserta }}

    </div>
</div>

<a href="/dashboard" class="btn btn-secondary mb-3">
    ← Kembali ke Dashboard
</a>

<h1>Tryout CPNS</h1>

<h2>
    Waktu Tersisa:
    <span class="timer" id="timer">10:00</span>
</h2>

<button type="button" id="btnMulai">
    Mulai Tryout
</button>

<br></br>

@if(session('success'))
    <h2>{{ session('success') }}</h2>
@endif

<form method="POST" action="/tryout/submit">
    @csrf

    <label>Nama Peserta</label>
    <br>
    <input 
        type="text" 
        name="nama_peserta" 
        value="{{ auth()->user()->name }}"
        readonly>
    <br><br>

    <h3>{{ $tryout->nama }}</h3>

    @if($tryout->deskripsi)
        <p>{{ $tryout->deskripsi }}</p>
    @endif

    @foreach($soals as $soal)

        <div class="soal">

        <p>
            <b>{{ $loop->iteration }}.
            {{ $soal->pertanyaan }}</b>
        </p>

        <input type="radio"
               name="soal_{{ $soal->id }}"
               value="A"
               disabled>

        {{ $soal->opsi_a }}

        <br>

        <input type="radio"
               name="soal_{{ $soal->id }}"
               value="B"
               disabled>

        {{ $soal->opsi_b }}

        <br>

        <input type="radio"
               name="soal_{{ $soal->id }}"
               value="C"
               disabled>

        {{ $soal->opsi_c }}

        <br>

        <input type="radio"
               name="soal_{{ $soal->id }}"
               value="D"
               disabled>

        {{ $soal->opsi_d }}

        </div>

        <hr>

    @endforeach

    <button
        type="submit"
        id="btnSubmit"
        disabled>

        Submit Tryout

    </button>

</form>

<script>
let waktu = 600;
let timer;

document.getElementById('btnMulai').addEventListener('click', function () {

    if (!confirm("Apakah Anda siap memulai Tryout?")) {
        return;
    }

    this.disabled = true;

    document
        .querySelectorAll('input[type=radio]')
        .forEach(function(item){

            item.disabled = false;

        });

    document
        .getElementById('btnSubmit')
        .disabled = false;

    timer = setInterval(function () {

        let menit = Math.floor(waktu / 60);
        let detik = waktu % 60;

        document.getElementById('timer').innerHTML =
            menit + ":" +
            (detik < 10 ? "0" : "") +
            detik;

        waktu--;

        if (waktu < 0) {

            clearInterval(timer);

            alert("Waktu habis!");

            document.querySelector("form").submit();

        }

    },1000);

});

</script>

</body>
</html>