<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jurnal extends Model
{
    protected $fillable = [
        'penempatan_id',
        'tanggal',
        'kegiatan',
        'deskripsi',
        'foto',
    ];

    public function penempatan()
    {
        return $this->belongsTo(Penempatan::class);
    }
}