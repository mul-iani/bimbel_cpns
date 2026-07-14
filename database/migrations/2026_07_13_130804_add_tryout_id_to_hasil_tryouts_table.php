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
        Schema::table('hasil_tryouts', function (Blueprint $table) {
            $table->foreignId('tryout_id')
            ->nullable()
            ->after('user_id')
            ->constrained('tryouts')
            ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('hasil_tryouts', function (Blueprint $table) {
            $table->dropForeign(['tryout_id']);
            $table->dropColumn('tryout_id');
        });
    }
};
