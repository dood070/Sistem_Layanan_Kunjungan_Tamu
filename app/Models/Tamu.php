<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tamu extends Model
{
    protected $table = 'tamu';

    protected $fillable = ['nama', 'pekerjaan', 'instansi', 'no_hp'];

    public function kunjungan()
    {
        return $this->hasMany(Kunjungan::class);
    }
}