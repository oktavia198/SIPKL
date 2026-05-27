<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Presensi extends Model
{
    use HasFactory;

    protected $fillable = [
        'penempatan_id',
        'tanggal',
        'jam_masuk',
        'jam_pulang',
        'status',
    ];

    public function penempatan()
    {
        return $this->belongsTo(
            Penempatan::class
        );
    }
}