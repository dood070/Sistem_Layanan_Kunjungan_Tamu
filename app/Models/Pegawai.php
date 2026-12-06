<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    protected $table = 'pegawai';

    protected $fillable = ['bidang_id', 'nama', 'jabatan'];

    public function bidang()
    {
        return $this->belongsTo(Bidang::class);
    }

    public function kunjungan()
    {
        return $this->hasMany(Kunjungan::class);
    }
}