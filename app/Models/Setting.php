<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [

        'nama_aplikasi',

        'whatsapp_admin',

        'email',

        'logo',

        'alamat'

    ];
}
