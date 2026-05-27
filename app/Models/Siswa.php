<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $fillable = [
        'user_id',
        'nis',
        'kelas',
        'jurusan',
        'no_hp',
        'alamat'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function penempatan()
    {
        return $this->hasOne(Penempatan::class);
    }

    public function getStatusPklAttribute()
    {
        $penempatan = $this->penempatan;

        if (!$penempatan) {
            return 'Belum Ditempatkan';
        }

        $today = date('Y-m-d');

        if ($today < $penempatan->tanggal_mulai) {
            return 'Belum Mulai';
        } elseif ($today >= $penempatan->tanggal_mulai && $today <= $penempatan->tanggal_selesai) {
            return 'Sedang PKL';
        } else {
            return 'PKL Selesai';
        }
    }
}