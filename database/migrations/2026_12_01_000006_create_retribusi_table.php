<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('retribusi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lahan_makam_id')->constrained('lahan_makam')->restrictOnDelete();
            $table->unsignedSmallInteger('tahun');
            // Nominal & jatuh tempo disalin dari tarif saat diterbitkan.
            $table->unsignedBigInteger('nominal');
            $table->date('jatuh_tempo');
            $table->enum('status', ['belum', 'lunas'])->default('belum');
            $table->date('tgl_bayar')->nullable();
            $table->string('dibayar_oleh')->nullable();
            $table->foreignId('dicatat_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            // Mencegah tagihan ganda pada tahun yang sama.
            $table->unique(['lahan_makam_id', 'tahun']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('retribusi');
    }
};
