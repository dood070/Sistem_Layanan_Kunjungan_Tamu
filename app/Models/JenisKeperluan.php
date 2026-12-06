<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisKeperluan extends Model
{
    protected $table = 'jenis_keperluan';

    protected $fillable = ['nama_keperluan'];

    public function kunjungan()
    {
        return $this->hasMany(Kunjungan::class, 'jenis_keperluan_id');
    }
}