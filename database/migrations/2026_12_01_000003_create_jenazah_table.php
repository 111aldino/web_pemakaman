<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jenazah', function (Blueprint $table) {
            $table->id();
            // Satu lahan ditempati paling banyak satu jenazah (unik).
            // Nullable agar pendaftaran yang ditolak/dibatalkan dapat melepas
            // lahan (kembali kosong) tanpa menghapus riwayat pendaftaran;
            // label lahan disimpan pada kolom lahan_snapshot.
            $table->foreignId('lahan_makam_id')->nullable()->unique()
                ->constrained('lahan_makam')->restrictOnDelete();
            $table->string('lahan_snapshot')->nullable();
            $table->foreignId('dicatat_oleh')->constrained('users')->restrictOnDelete();
            $table->foreignId('diverifikasi_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nama');
            $table->date('tanggal_wafat');
            $table->date('tanggal_dimakamkan');
            $table->enum('status_pendaftaran', ['menunggu', 'disetujui', 'ditolak'])->default('menunggu');
            $table->text('alasan_penolakan')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jenazah');
    }
};
