<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class UsersTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('users')->delete();
        
        \DB::table('users')->insert(array (
            0 => 
            array (
                'id' => 1,
                'name' => 'Admin',
                'email' => 'unimaleducenter@gmail.com',
                'email_verified_at' => NULL,
                'password' => '$2y$12$rU/E8u0FqvGR0h5abfnn3O/84kwtTlGqpdNIX.qyE7.C78Zhh6/nS',
                'remember_token' => 'JOkA5tGQA1LbqqCP8oH4qMlGdE0Kq5Muvxw4v3uhOdtyUH7bXU06JEiSvylA',
                'created_at' => '2026-06-14 14:09:09',
                'updated_at' => '2026-06-14 14:39:26',
                'kode_peserta' => NULL,
                'telepon' => NULL,
                'alamat' => NULL,
                'foto' => NULL,
                'role' => 'admin',
            ),
            1 => 
            array (
                'id' => 2,
                'name' => 'Muliani',
                'email' => 'm4344406@gmail.com',
                'email_verified_at' => NULL,
                'password' => '$2y$12$gv8Rf4x5owjss0A56uRix.DlMBCCZgf0rYMT4ujxrpm.1m8oY4H5.',
                'remember_token' => NULL,
                'created_at' => '2026-06-18 05:18:55',
                'updated_at' => '2026-07-14 00:15:58',
                'kode_peserta' => 'PST20260002',
                'telepon' => '082267256586',
                'alamat' => 'Pidie Jaya, Aceh',
                'foto' => 'profil/X4ynBAdJqPMPgS37hT86ov9DlcjWOdG8L29Ngaba.jpg',
                'role' => 'peserta',
            ),
            2 => 
            array (
                'id' => 3,
                'name' => 'Fera Ananda',
                'email' => 'muliani.230170154@mhs.unimal.ac.id',
                'email_verified_at' => NULL,
                'password' => '$2y$12$DLCeCzVslq4ST/79kCUJRurGw8Ydne/cGz/5yWPdDz4l8X9E8I9wW',
                'remember_token' => NULL,
                'created_at' => '2026-08-05 09:51:13',
                'updated_at' => '2026-08-05 09:51:13',
                'kode_peserta' => 'PST20260003',
                'telepon' => '085215518045',
                'alamat' => 'Samalanga',
                'foto' => NULL,
                'role' => 'peserta',
            ),
        ));
        
        
    }
}