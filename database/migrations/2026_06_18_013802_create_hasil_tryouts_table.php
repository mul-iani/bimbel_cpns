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
        Schema::create('hasil_tryouts', function (Blueprint $table) {
        $table->id();

        $table->string('nama_peserta');

        $table->integer('nilai_twk')->default(0);
        $table->integer('nilai_tiu')->default(0);
        $table->integer('nilai_tkp')->default(0);

        $table->integer('total_nilai')->default(0);

        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hasil_tryouts');
    }
};
