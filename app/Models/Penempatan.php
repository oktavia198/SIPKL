<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penempatan extends Model
{
    protected $fillable = [
        'siswa_id',
        'industri_id',
        'tanggal_mulai',
        'tanggal_selesai',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function industri()
    {
        return $this->belongsTo(Industri::class);
    }

    public function jurnals()
    {
        return $this->hasMany(Jurnal::class);
    }

    public function presensis()
    {
        return $this->hasMany(Presensi::class);
    }

    public function penilaian()
    {
        return $this->hasOne(Penilaian::class);
    }
}