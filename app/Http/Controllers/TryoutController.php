<?php

namespace App\Http\Controllers;

use App\Models\Soal;
use App\Models\HasilTryout;
use App\Models\Tryout;
use Illuminate\Http\Request;

class TryoutController extends Controller
{
    private function cekAksesTryout()
    {
        $user = auth()->user();

        $bolehTryout = $user->pakets()
            ->where('jenis', 'tryout')
            ->wherePivot('status', 'aktif')
            ->wherePivot(
                'tanggal_berakhir',
                '>=',
                now()->toDateString()
            )
            ->exists();

        if (!$bolehTryout) {

            return redirect('/dashboard')
                ->with(
                    'error',
                    'Paket Tryout Anda belum aktif atau sudah berakhir.'
                );
        }

        return null;
    }

    public function index()
    {
        $redirect = $this->cekAksesTryout();

        if ($redirect) {
            return $redirect;
        }

        $tryout = Tryout::where('status', 'aktif')->first();

        if (!$tryout) {
            return redirect('/dashboard')
                ->with('error', 'Belum ada tryout yang aktif.');
        }

        $soals = $tryout->soals;

        return view('tryout', compact('tryout', 'soals'));
    }

    public function submit(Request $request)
    {
        $redirect = $this->cekAksesTryout();

        if ($redirect) {
            return $redirect;
        }

        $tryout = Tryout::where('status', 'aktif')->first();

        if (!$tryout) {
            return redirect('/dashboard')
                ->with('error', 'Belum ada tryout yang aktif.');
        }
        
        $soals = $tryout->soals;

        $nilaiTWK = 0;
        $nilaiTIU = 0;
        $nilaiTKP = 0;

        foreach ($soals as $soal) {

            $jawabanUser = $request->input('soal_'.$soal->id);

            if ($jawabanUser == $soal->jawaban_benar) {

                if ($soal->kategori == 'TWK') {
                    $nilaiTWK += 5;
                }

                if ($soal->kategori == 'TIU') {
                    $nilaiTIU += 5;
                }

                if ($soal->kategori == 'TKP') {
                    $nilaiTKP += 5;
                }
            }
        }

        $total = $nilaiTWK + $nilaiTIU + $nilaiTKP;

        HasilTryout::create([
            'user_id' => auth()->id(),
            'tryout_id' => $tryout->id,
            'nama_peserta' => auth()->user()->name,
            'nilai_twk' => $nilaiTWK,
            'nilai_tiu' => $nilaiTIU,
            'nilai_tkp' => $nilaiTKP,
            'total_nilai' => $total,
        ]);

        return redirect('/tryout')
            ->with('success', 'Nilai Anda: '.$total);
    }

    public function hasilSaya()
    {
        $hasils = HasilTryout::where(
            'user_id',
            auth()->id()
        )
        ->latest()
        ->get();

        return view(
            'hasil-saya',
            compact('hasils')
        );
    }
}