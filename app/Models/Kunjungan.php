<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kunjungan extends Model
{
    protected $table = 'kunjungan';

    protected $fillable = [
        'tamu_id',
        'jenis_keperluan_id',
        'bidang_id',
        'pegawai_id',
        'dicatat_oleh',
        'tanggal',
        'kode_qr',
        'jam_datang',
        'jam_pulang',
        'status',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function tamu()
    {
        return $this->belongsTo(Tamu::class);
    }

    public function jenisKeperluan()
    {
        return $this->belongsTo(JenisKeperluan::class, 'jenis_keperluan_id');
    }

    public function bidang()
    {
        return $this->belongsTo(Bidang::class);
    }

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class);
    }

    public function pencatat()
    {
        return $this->belongsTo(User::class, 'dicatat_oleh');
    }

    public function penilaian()
    {
        return $this->hasOne(Penilaian::class);
    }
}