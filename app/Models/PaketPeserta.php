<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaketPeserta extends Model
{
    protected $table = 'paket_user';

    protected $fillable = [
        'user_id',
        'paket_id',
        'status',
        'tanggal_aktif',
        'tanggal_berakhir',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function paket()
    {
        return $this->belongsTo(Paket::class);
    }
}
