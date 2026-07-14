<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $pakets = $user->pakets()
            ->wherePivot('status', 'aktif')
            ->get();

        return view(
            'profil',
            compact(
                'user',
                'pakets'
            )
        );
    }

    public function edit()
    {
        return view('profil-edit');
    }

    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'telepon' => 'nullable|max:20',
            'alamat' => 'nullable',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $user = auth()->user();

        if ($request->hasFile('foto')) {

            // Hapus foto lama jika ada
            if ($user->foto && Storage::disk('public')->exists($user->foto)) {

                Storage::disk('public')->delete($user->foto);

            }

            $foto = $request
                ->file('foto')
                ->store('profil', 'public');

        } else {

            $foto = $user->foto;

        }

        $user->update([
            'name' => $request->name,
            'telepon' => $request->telepon,
            'alamat' => $request->alamat,
            'foto' => $foto,
        ]);

        return redirect('/profil')
            ->with('success', 'Profil berhasil diperbarui.');
    }
}
