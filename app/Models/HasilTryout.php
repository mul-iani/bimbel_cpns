<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Tryout;

class HasilTryout extends Model
{
    protected $fillable = [
    'user_id',
    'tryout_id',
    'nama_peserta',
    'nilai_twk',
    'nilai_tiu',
    'nilai_tkp',
    'total_nilai',
];

    public function user()
    {
        return $this->belongsTo(
            \App\Models\User::class
        );
    }

    public function tryout()
    {
        return $this->belongsTo(Tryout::class);
    }
}
