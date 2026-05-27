<?php

namespace App\Http\Controllers;

use App\Models\Presensi;
use App\Models\Penempatan;
use Illuminate\Http\Request;

class PresensiController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');
        $tanggal = $request->input('tanggal');

        $presensis = Presensi::with(['penempatan.siswa.user', 'penempatan.industri'])
            ->when($search, function ($query) use ($search) {
                $query->whereHas('penempatan.siswa.user', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                });
            })
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->when($tanggal, function ($query) use ($tanggal) {
                $query->where('tanggal', $tanggal);
            })
            ->latest('tanggal')
            ->paginate(15);

        return view(
            'admin.presensi.index',
            compact('presensis')
        );
    }

    public function create()
    {
        $penempatans = Penempatan::with(
            'siswa.user'
        )->get();

        return view(
            'admin.presensi.create',
            compact('penempatans')
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'penempatan_id' => 'required',
            'tanggal' => 'required|date',
            'jam_masuk' => 'required',
            'jam_pulang' => 'nullable',
            'status' => 'required',
        ]);

        Presensi::create([
            'penempatan_id' => $request->penempatan_id,
            'tanggal' => $request->tanggal,
            'jam_masuk' => $request->jam_masuk,
            'jam_pulang' => $request->jam_pulang,
            'status' => $request->status,
        ]);

        return redirect('/admin/presensi')->with('success', 'Data presensi berhasil ditambahkan.');
    }

    public function rekap()
    {
        $penempatans = Penempatan::with(['siswa.user', 'presensis', 'industri'])->get();

        $rekap = $penempatans->map(function ($p) {
            return [
                'nama' => $p->siswa->user->name,
                'industri' => $p->industri->nama_industri,
                'hadir' => $p->presensis->where('status', 'Hadir')->count(),
                'izin' => $p->presensis->where('status', 'Izin')->count(),
                'sakit' => $p->presensis->where('status', 'Sakit')->count(),
                'alpha' => $p->presensis->where('status', 'Alpha')->count(),
                'total' => $p->presensis->count(),
            ];
        });

        return view('admin.presensi.rekap', compact('rekap'));
    }

    public function cetak()
    {
        $presensis = Presensi::with('penempatan.siswa.user')->get();
        return view('admin.presensi.cetak', compact('presensis'));
    }

    public function edit($id)
    {
        $presensi = Presensi::findOrFail($id);

        $penempatans = Penempatan::with(
            'siswa.user'
        )->get();

        return view(
            'admin.presensi.edit',
            compact(
                'presensi',
                'penempatans'
            )
        );
    }

    public function update(
        Request $request,
        $id
    ) {

        $request->validate([
            'penempatan_id' => 'required',
            'tanggal' => 'required|date',
            'jam_masuk' => 'required',
            'jam_pulang' => 'nullable',
            'status' => 'required',
        ]);

        $presensi = Presensi::findOrFail($id);

        $presensi->update([
            'penempatan_id' => $request->penempatan_id,
            'tanggal' => $request->tanggal,
            'jam_masuk' => $request->jam_masuk,
            'jam_pulang' => $request->jam_pulang,
            'status' => $request->status,
        ]);

        return redirect('/admin/presensi')->with('success', 'Data presensi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $presensi = Presensi::findOrFail($id);

        $presensi->delete();

        return redirect('/admin/presensi')->with('success', 'Data presensi berhasil dihapus.');
    }
}