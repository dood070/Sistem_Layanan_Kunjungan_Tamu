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
        Schema::create('kunjungan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tamu_id')->constrained('tamu')->restrictedOnDelete();
            $table->foreignId('jenis_keperluan_id')->constrained('jenis_keperluan')->restrictedOnDelete();
            $table->foreignId('bidang_id')->constrained('bidang')->restrictedOnDelete();
            $table->foreignId('pegawai_id')->nullable()->constrained('pegawai')->nullOnDelete();
            $table->foreignId('dicatat_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('tanggal');
            $table->string('kode_qr')->unique();
            $table->time('jam_datang')->nullable();
            $table->time('jam_pulang')->nullable();
            $table->string('status')->default('terdaftar');
            $table->timestamps();

            $table->index('tanggal');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kunjungan');
    }
};
