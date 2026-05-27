<?php

namespace App\Http\Controllers;

use App\Models\Jurnal;
use App\Models\Penempatan;
use App\Models\Presensi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SiswaAreaController extends Controller
{
    public function profilPKL()
    {
        $user = Auth::user();

        $penempatan = Penempatan::with(
            'siswa.user',
            'industri'
        )
        ->whereHas('siswa', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })
        ->first();

        return view(
            'siswa.profil-pkl',
            compact('penempatan')
        );
    }

    public function jurnalSaya()
    {
        $user = Auth::user();

        $penempatan = Penempatan::whereHas(
            'siswa',
            function ($query) use ($user) {
                $query->where('user_id', $user->id);
            }
        )->first();

        $jurnals = [];

        if ($penempatan) {
            $jurnals = Jurnal::where(
                'penempatan_id',
                $penempatan->id
            )->get();
        }

        return view(
            'siswa.jurnal',
            compact('jurnals')
        );
    }

    public function tambahJurnal()
    {
        return view('siswa.tambah-jurnal');
    }

    public function simpanJurnal(Request $request)
    {
        $request->validate([
            'tanggal' => 'required',
            'kegiatan' => 'required',
            'deskripsi' => 'required',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user = Auth::user();

        $penempatan = Penempatan::whereHas(
            'siswa',
            function ($query) use ($user) {
                $query->where('user_id', $user->id);
            }
        )->first();

        if ($penempatan) {
            $data = [
                'penempatan_id' => $penempatan->id,
                'tanggal' => $request->tanggal,
                'kegiatan' => $request->kegiatan,
                'deskripsi' => $request->deskripsi,
            ];

            if ($request->hasFile('foto')) {
                $fotoPath = $request->file('foto')->store('jurnals', 'public');
                $data['foto'] = $fotoPath;
            }

            Jurnal::create($data);
        }

        return redirect('/siswa/jurnal')->with('success', 'Jurnal berhasil disimpan');
    }

    public function presensiSaya()
    {
        $user = Auth::user();

        $penempatan = Penempatan::whereHas(
            'siswa',
            function ($query) use ($user) {
                $query->where('user_id', $user->id);
            }
        )->first();

        $presensis = [];

        if ($penempatan) {
            $presensis = Presensi::where(
                'penempatan_id',
                $penempatan->id
            )->latest()
             ->get();
        }

        return view(
            'siswa.presensi',
            compact('presensis')
        );
    }

    public function checkIn()
    {
        $user = Auth::user();

        $penempatan = Penempatan::whereHas(
            'siswa',
            function ($query) use ($user) {
                $query->where('user_id', $user->id);
            }
        )->first();

        if (!$penempatan) {
            return redirect('/siswa/presensi')->with('error', 'Penempatan belum diatur');
        }

        $cekPresensi = Presensi::where(
            'penempatan_id',
            $penempatan->id
        )
        ->whereDate(
            'tanggal',
            now()->toDateString()
        )
        ->first();

        if ($cekPresensi) {
            return redirect('/siswa/presensi')->with('error', 'Presensi hari ini sudah tersedia');
        }

        Presensi::create([
            'penempatan_id' => $penempatan->id,
            'tanggal' => now()->toDateString(),
            'jam_masuk' => now()->format('H:i:s'),
            'status' => 'Hadir',
        ]);

        return redirect('/siswa/presensi')->with('success', 'Presensi masuk berhasil');
    }

    public function checkOut()
    {
        $user = Auth::user();

        $penempatan = Penempatan::whereHas(
            'siswa',
            function ($query) use ($user) {
                $query->where('user_id', $user->id);
            }
        )->first();

        if (!$penempatan) {
            return redirect('/siswa/presensi')->with('error', 'Penempatan belum diatur');
        }

        $presensi = Presensi::where(
            'penempatan_id',
            $penempatan->id
        )
        ->whereDate(
            'tanggal',
            now()->toDateString()
        )
        ->first();

        if (!$presensi) {
            return redirect('/siswa/presensi')->with('error', 'Anda belum melakukan presensi masuk');
        }

        if ($presensi->jam_pulang) {
            return redirect('/siswa/presensi')->with('error', 'Anda sudah melakukan presensi pulang');
        }

        $presensi->update([
            'jam_pulang' => now()->format('H:i:s'),
        ]);

        return redirect('/siswa/presensi')->with('success', 'Presensi pulang berhasil');
    }
}