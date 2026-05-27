<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penilaian extends Model
{
    protected $fillable = [
        'penempatan_id',
        'disiplin',
        'kerja_sama',
        'tanggung_jawab',
        'komunikasi',
        'keterangan',
    ];

    public function penempatan()
    {
        return $this->belongsTo(Penempatan::class);
    }
}
