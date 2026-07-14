<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Tryout;

class Soal extends Model
{
    protected $fillable = [
        'kategori',
        'pertanyaan',
        'opsi_a',
        'opsi_b',
        'opsi_c',
        'opsi_d',
        'jawaban_benar',
    ];

    public function tryout()
    {
        return $this->belongsTo(Tryout::class);
    }
}
