<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;

#[Fillable([
    'name',
    'email',
    'password',
    'kode_peserta',
    'telepon',
    'alamat',
    'foto',
    'role'
    ])]
#[Hidden(['password', 'remember_token'])]

class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function pakets()
    {
        return $this->belongsToMany(
            \App\Models\Paket::class
        )
        ->withPivot([
            'status',
            'tanggal_aktif',
            'tanggal_berakhir'
        ])
        ->withTimestamps();
    }

    public function hasilTryouts()
    {
        return $this->hasMany(
            \App\Models\HasilTryout::class
        );
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return $this->role === 'admin';
    }

}
