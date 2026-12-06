<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penilaian extends Model
{
    protected $table = 'penilaian';

    protected $fillable = [
        'kunjungan_id',
        'nilai_umum',
        'nilai_kecepatan',
        'nilai_keramahan',
        'nilai_sistem',
        'kategori',
        'isi_masukan',
        'anonim',
        'status_tindak_lanjut',
        'catatan_tindak_lanjut',
    ];

    protected $casts = [
        'anonim' => 'boolean',
    ];

    public function kunjungan()
    {
        return $this->belongsTo(Kunjungan::class);
    }
}