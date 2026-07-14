<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Soal;
use App\Models\HasilTryout;

class Tryout extends Model
{
    protected $fillable = [

        'nama',

        'deskripsi',

        'durasi',

        'status',

    ];

    protected static function booted()
    {
        static::saving(function ($tryout) {

            if ($tryout->status == 'aktif') {

                self::where('id', '!=', $tryout->id)
                    ->update([
                        'status' => 'nonaktif'
                    ]);

            }

        });
    }

    public function soals()
    {
        return $this->hasMany(Soal::class);
    }

    public function hasilTryouts()
    {
        return $this->hasMany(HasilTryout::class);
    }
}
