<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckTryoutPackage
{
    public function handle(Request $request, Closure $next)
    {
        $user = auth()->user();

        if (!$user) {
            return redirect('/login');
        }

        $punyaPaket = $user->pakets()

            ->where('jenis', 'tryout')

            ->wherePivot('status', 'aktif')

            ->wherePivot(
                'tanggal_berakhir',
                '>=',
                now()->toDateString()
            )

            ->exists();

        if (!$punyaPaket) {

            return redirect('/dashboard')
                ->with(
                    'error',
                    'Paket Tryout belum aktif.'
                );

        }

        return $next($request);
    }
}