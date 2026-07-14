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
        Schema::create('paket_user', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id') 
                ->constrained() 
                ->cascadeOnDelete(); 
                
            $table->foreignId('paket_id') 
                ->constrained() 
                ->cascadeOnDelete(); 
                
            $table->enum('status', [ 
                'aktif',
                'nonaktif' 
                ])->default('aktif'); 
                
            $table->date('tanggal_aktif') 
                    ->nullable(); 
                    $table->date('tanggal_berakhir') 
                    ->nullable();
            
            $table->date('tanggal_aktif')->nullable();

            $table->date('tanggal_berakhir')->nullable();
                    
            $table->timestamps(); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('paket_user');
    }
};
