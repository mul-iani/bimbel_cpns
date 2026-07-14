<?php

namespace App\Http\Controllers;

use App\Models\HasilTryout;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $totalTryout = HasilTryout::where(
            'user_id',
            $user->id
        )->count();

        $nilaiTerbaik = HasilTryout::where(
            'user_id',
            $user->id
        )->max('total_nilai') ?? 0;

        $pakets = $user->pakets()
            ->wherePivot('status', 'aktif')
            ->orderBy('nama_paket')
            ->get();

        $bolehTryout = $user->pakets()
            ->where('jenis', 'tryout')
            ->wherePivot('status', 'aktif')
            ->wherePivot(
                'tanggal_berakhir',
                '>=',
                now()->toDateString()
            )
            ->exists();

        return view(
            'dashboard',
            compact(
                'user',
                'totalTryout',
                'nilaiTerbaik',
                'pakets',
                'bolehTryout'
            )
        );
    }
}