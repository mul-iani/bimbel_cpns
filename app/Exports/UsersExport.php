<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class UsersExport implements FromCollection
{
    public function collection()
    {
        return User::select(
            'kode_peserta',
            'name',
            'email',
            'kode_peserta',
            'telepon',
            'role',
            'created_at'
        )->get();
    }

    public function headings(): array
    {
        return [
            'Kode Peserta',
            'Nama Peserta',
            'Email',
            'No. HP',
            'Role',
            'Tanggal Daftar',
        ];
    }
}