<?php

namespace App\Http\Controllers;

use App\Models\Penilaian;
use App\Models\Penempatan;
use Illuminate\Http\Request;

class PenilaianController extends Controller
{
    public function index()
    {
        $penilaians = Penilaian::with('penempatan.siswa.user')->get();
        return view('admin.penilaian.index', compact('penilaians'));
    }

    public function create()
    {
        $penempatans = Penempatan::with('siswa.user')->get();
        return view('admin.penilaian.create', compact('penempatans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'penempatan_id' => 'required|unique:penilaians',
            'disiplin' => 'required|integer|min:0|max:100',
            'kerja_sama' => 'required|integer|min:0|max:100',
            'tanggung_jawab' => 'required|integer|min:0|max:100',
            'komunikasi' => 'required|integer|min:0|max:100',
        ]);

        Penilaian::create($request->all());

        return redirect('/admin/penilaian');
    }

    public function edit($id)
    {
        $penilaian = Penilaian::findOrFail($id);
        $penempatans = Penempatan::with('siswa.user')->get();
        return view('admin.penilaian.edit', compact('penilaian', 'penempatans'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'disiplin' => 'required|integer|min:0|max:100',
            'kerja_sama' => 'required|integer|min:0|max:100',
            'tanggung_jawab' => 'required|integer|min:0|max:100',
            'komunikasi' => 'required|integer|min:0|max:100',
        ]);

        $penilaian = Penilaian::findOrFail($id);
        $penilaian->update($request->all());

        return redirect('/admin/penilaian');
    }

    public function destroy($id)
    {
        $penilaian = Penilaian::findOrFail($id);
        $penilaian->delete();
        return redirect('/admin/penilaian');
    }
}
