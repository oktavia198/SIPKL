<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Siswa;
use App\Models\Industri;
use App\Models\Jurnal;
use App\Models\Presensi;
use App\Models\Penempatan;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // DASHBOARD ADMIN
        if ($user->role == 'admin') {

            $stats = [
                'siswa' => Siswa::count(),
                'industri' => Industri::count(),
                'jurnal' => Jurnal::count(),
                'presensi' => Presensi::count(),
            ];

            $siswa_status = Siswa::with([
                'user',
                'penempatan.industri'
            ])->get();

            $notifications = [];

            foreach ($siswa_status as $s) {

                if ($s->penempatan) {

                    $diff = now()->diffInDays(
                        $s->penempatan->tanggal_selesai,
                        false
                    );

                    if ($diff >= 0 && $diff <= 7) {

                        $notifications[] =
                            "PKL {$s->user->name} di {$s->penempatan->industri->nama_industri} akan selesai dalam {$diff} hari";
                    }
                }
            }

            return view(
                'dashboard.admin',
                compact(
                    'stats',
                    'siswa_status',
                    'notifications'
                )
            );
        }

        // DASHBOARD GURU
        if ($user->role == 'guru') {

            $stats = [
                'total_jurnal' => Jurnal::count(),
                'total_presensi' => Presensi::count(),
                'siswa_aktif' => Penempatan::where('tanggal_selesai', '>=', now()->toDateString())->count(),
            ];

            // Siswa paling rajin (berdasarkan jumlah jurnal)
            $top_siswa = Siswa::withCount('penempatan as total_jurnal') // ini salah, harusnya hitung jurnals melalui penempatan
                ->with(['user', 'penempatan.jurnals'])
                ->get()
                ->sortByDesc(function($siswa) {
                    return $siswa->penempatan ? $siswa->penempatan->jurnals->count() : 0;
                })->take(5);

            // Siswa belum presensi hari ini
            $today = now()->toDateString();
            $belum_presensi = Siswa::whereHas('penempatan', function($q) use ($today) {
                $q->whereDoesntHave('presensis', function($sq) use ($today) {
                    $sq->where('tanggal', $today);
                });
            })->with('user')->get();

            return view(
                'dashboard.guru',
                compact(
                    'stats',
                    'top_siswa',
                    'belum_presensi'
                )
            );
        }

        // DASHBOARD INDUSTRI
        if ($user->role == 'industri') {

            $industri = $user->industri;
            
            if (!$industri) {
                return view('dashboard.industri', ['penempatans' => [], 'error' => 'Akun Anda belum terhubung dengan data Industri.']);
            }

            $penempatans = Penempatan::where('industri_id', $industri->id)
                ->with(['siswa.user', 'presensis', 'jurnals'])
                ->get();

            return view(
                'dashboard.industri',
                compact('penempatans', 'industri')
            );
        }

        // DASHBOARD SISWA
        if ($user->role == 'siswa') {

            $siswa = $user->siswa;
            $penempatan = $siswa ? $siswa->penempatan()->with('industri')->first() : null;
            
            $stats = [
                'total_jurnal' => $penempatan ? $penempatan->jurnals()->count() : 0,
                'total_presensi' => $penempatan ? $penempatan->presensis()->count() : 0,
            ];

            return view(
                'dashboard.siswa',
                compact('siswa', 'penempatan', 'stats')
            );
        }

        return redirect('/');
    }
}