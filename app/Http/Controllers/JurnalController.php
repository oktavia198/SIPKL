<?php

namespace App\Http\Controllers;

use App\Models\Jurnal;
use App\Models\Penempatan;
use App\Models\Siswa;
use Illuminate\Http\Request;

class JurnalController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $siswa_id = $request->input('siswa_id');

        $jurnals = Jurnal::with(['penempatan.siswa.user', 'penempatan.industri'])
            ->when($search, function ($query) use ($search) {
                $query->where('kegiatan', 'like', "%{$search}%")
                      ->orWhereHas('penempatan.siswa.user', function ($q) use ($search) {
                          $q->where('name', 'like', "%{$search}%");
                      });
            })
            ->when($siswa_id, function ($query) use ($siswa_id) {
                $query->whereHas('penempatan', function ($q) use ($siswa_id) {
                    $q->where('siswa_id', $siswa_id);
                });
            })
            ->latest('tanggal')
            ->paginate(15);

        $siswas = Siswa::with('user')->get();

        return view(
            'admin.jurnal.index',
            compact('jurnals', 'siswas')
        );
    }

    public function show($id)
    {
        $jurnal = Jurnal::with('penempatan.siswa.user', 'penempatan.industri')->findOrFail($id);
        return view('admin.jurnal.show', compact('jurnal'));
    }

    public function cetak()
    {
        $jurnals = Jurnal::with('penempatan.siswa.user')->get();
        return view('admin.jurnal.cetak', compact('jurnals'));
    }

    public function create()
    {
        $penempatans = Penempatan::with(
            'siswa.user'
        )->get();

        return view(
            'admin.jurnal.create',
            compact('penempatans')
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'penempatan_id' => 'required',
            'tanggal' => 'required|date',
            'kegiatan' => 'required',
            'deskripsi' => 'required',
        ]);

        Jurnal::create([
            'penempatan_id' => $request->penempatan_id,
            'tanggal' => $request->tanggal,
            'kegiatan' => $request->kegiatan,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect('/admin/jurnal')->with('success', 'Jurnal berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $jurnal = Jurnal::findOrFail($id);

        $penempatans = Penempatan::with(
            'siswa.user'
        )->get();

        return view(
            'admin.jurnal.edit',
            compact(
                'jurnal',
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
            'kegiatan' => 'required',
            'deskripsi' => 'required',
        ]);

        $jurnal = Jurnal::findOrFail($id);

        $jurnal->update([
            'penempatan_id' => $request->penempatan_id,
            'tanggal' => $request->tanggal,
            'kegiatan' => $request->kegiatan,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect('/admin/jurnal')->with('success', 'Jurnal berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $jurnal = Jurnal::findOrFail($id);

        $jurnal->delete();

        return redirect('/admin/jurnal')->with('success', 'Jurnal berhasil dihapus.');
    }
}