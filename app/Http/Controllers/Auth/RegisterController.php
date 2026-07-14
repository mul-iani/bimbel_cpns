<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function showRegisterForm()
    {
        return view('register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'telepon' => 'required',
            'alamat' => 'required',
            'password' => 'required|min:6|confirmed',
        ]);

        $jumlahPeserta = User::count() + 1;

        $kodePeserta =
            'PST' .
            date('Y') .
            str_pad($jumlahPeserta, 4, '0', STR_PAD_LEFT);

        User::create([
            'kode_peserta' => $kodePeserta,
            'name' => $request->name,
            'email' => $request->email,
            'telepon' => $request->telepon,
            'alamat' => $request->alamat,
            'role' => 'peserta',
            'password' => Hash::make($request->password),
        ]);

        return redirect('/login')
            ->with('success', 'Registrasi berhasil.');
    }
}
