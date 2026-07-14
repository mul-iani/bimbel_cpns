<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function ($table) {

        $table->string('kode_peserta')->nullable();

        $table->string('telepon')->nullable();

        $table->text('alamat')->nullable();

        $table->string('role')->default('peserta');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function ($table) {

        $table->dropColumn([
            'kode_peserta',
            'telepon',
            'alamat',
            'role'
        ]);

    });
    }
};
