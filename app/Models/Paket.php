<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paket extends Model
{
    protected $fillable = [
        'nama_paket',
        'jenis',
        'harga',
        'masa_aktif',
        'deskripsi',
    ];

    public function users()
    {
        return $this->belongsToMany(
            \App\Models\User::class
        )
        ->withPivot([
            'status',
            'tanggal_aktif',
            'tanggal_berakhir',
        ])
        ->withTimestamps();
    }
}