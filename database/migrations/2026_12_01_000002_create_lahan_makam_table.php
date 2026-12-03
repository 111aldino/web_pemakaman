<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lahan_makam', function (Blueprint $table) {
            $table->id();
            // Blok yang masih memiliki lahan tidak dapat dihapus (restrict).
            $table->foreignId('blok_id')->constrained('blok')->restrictOnDelete();
            $table->string('nomor_lahan');
            $table->enum('status', ['kosong', 'dipesan', 'terisi'])->default('kosong');
            $table->timestamps();

            $table->unique(['blok_id', 'nomor_lahan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lahan_makam');
    }
};
