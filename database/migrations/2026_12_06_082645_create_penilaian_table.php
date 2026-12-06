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
        Schema::create('penilaian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kunjungan_id')->unique()->constrained('kunjungan')->cascadeOnDelete();
            $table->unsignedTinyInteger('nilai_umum')->nullable();
            $table->unsignedTinyInteger('nilai_kecepatan')->nullable();
            $table->unsignedTinyInteger('nilai_keramahan')->nullable();
            $table->unsignedTinyInteger('nilai_sistem')->nullable();
            $table->string('kategori')->nullable();
            $table->text('isi_masukan')->nullable();
            $table->boolean('anonim')->default(false);
            $table->string('status_tindak_lanjut')->default('baru');
            $table->text('catatan_tindak_lanjut')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penilaian');
    }
};
