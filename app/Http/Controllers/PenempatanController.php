<?php

namespace App\Http\Controllers;

use App\Models\Penempatan;
use App\Models\Siswa;
use App\Models\Industri;
use Illuminate\Http\Request;

class PenempatanController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $penempatans = Penempatan::with(['siswa.user', 'industri'])
            ->when($search, function ($query) use ($search) {
                $query->whereHas('siswa.user', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                })->orWhereHas('industri', function ($q) use ($search) {
                    $q->where('nama_industri', 'like', "%{$search}%");
                });
            })
            ->paginate(10);

        return view(
            'admin.penempatan.index',
            compact('penempatans')
        );
    }

    public function show($id)
    {
        $penempatan = Penempatan::with(['siswa.user', 'industri', 'jurnals', 'presensis', 'penilaian'])->findOrFail($id);
        return view('admin.penempatan.show', compact('penempatan'));
    }

    public function create()
    {
        // Hanya siswa yang belum ditempatkan
        $siswas = Siswa::whereDoesntHave('penempatan')->with('user')->get();
        $industris = Industri::all();

        return view(
            'admin.penempatan.create',
            compact(
                'siswas',
                'industris'
            )
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required|unique:penempatans,siswa_id',
            'industri_id' => 'required',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
        ], [
            'siswa_id.unique' => 'Siswa ini sudah memiliki penempatan.',
            'tanggal_selesai.after' => 'Tanggal selesai harus setelah tanggal mulai.',
        ]);

        Penempatan::create([
            'siswa_id' => $request->siswa_id,
            'industri_id' => $request->industri_id,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
        ]);

        return redirect('/admin/penempatan')->with('success', 'Data penempatan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $penempatan = Penempatan::findOrFail($id);

        $siswas = Siswa::with('user')->get();
        $industris = Industri::all();

        return view(
            'admin.penempatan.edit',
            compact(
                'penempatan',
                'siswas',
                'industris'
            )
        );
    }

    public function update(
        Request $request,
        $id
    ) {

        $request->validate([
            'siswa_id' => 'required|unique:penempatans,siswa_id,'.$id,
            'industri_id' => 'required',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
        ]);

        $penempatan = Penempatan::findOrFail($id);

        $penempatan->update([
            'siswa_id' => $request->siswa_id,
            'industri_id' => $request->industri_id,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
        ]);

        return redirect('/admin/penempatan')->with('success', 'Data penempatan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $penempatan = Penempatan::findOrFail($id);

        $penempatan->delete();

        return redirect('/admin/penempatan')->with('success', 'Data penempatan berhasil dihapus.');
    }
}