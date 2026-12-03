<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tarif_retribusi', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('tahun');
            $table->enum('jenis_blok', ['umum', 'khusus']);
            $table->unsignedBigInteger('nominal');
            $table->date('jatuh_tempo');
            $table->timestamps();

            $table->unique(['tahun', 'jenis_blok']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tarif_retribusi');
    }
};
