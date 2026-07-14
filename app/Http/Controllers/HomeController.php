<?php

namespace App\Http\Controllers;

use App\Models\Paket;

class HomeController extends Controller
{
    public function index()
    {
        $pakets = Paket::orderBy('harga')->get();

        return view('home', compact('pakets'));
    }
}