<?php

namespace App\Http\Controllers;

use App\Models\Paket;

class PaketController extends Controller
{
   public function index()
    {
        $pakets = Paket::orderBy('harga')->get();

        return view(
            'pakets',
            compact('pakets')
        );
    }
}
