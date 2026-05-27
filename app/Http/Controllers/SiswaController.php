<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $siswas = Siswa::with(['user', 'penempatan.industri'])
            ->when($search, function ($query) use ($search) {
                $query->where('nis', 'like', "%{$search}%")
                      ->orWhereHas('user', function ($q) use ($search) {
                          $q->where('name', 'like', "%{$search}%");
                      });
            })
            ->paginate(10);

        return view(
            'admin.siswa.index',
            compact('siswas')
        );
    }

    public function show($id)
    {
        $siswa = Siswa::with(['user', 'penempatan.industri', 'penempatan.jurnals', 'penempatan.presensis'])->findOrFail($id);

        return view('admin.siswa.show', compact('siswa'));
    }

    public function create()
    {
        $users = User::where('role', 'siswa')
            ->whereDoesntHave('siswa')
            ->get();

        return view(
            'admin.siswa.create',
            compact('users')
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|unique:siswas,user_id',
            'nis' => 'required|unique:siswas,nis',
            'kelas' => 'required',
            'jurusan' => 'required',
        ], [
            'user_id.unique' => 'User ini sudah terdaftar sebagai siswa.',
            'nis.unique' => 'NIS sudah digunakan.',
        ]);

        Siswa::create([
            'user_id' => $request->user_id,
            'nis' => $request->nis,
            'kelas' => $request->kelas,
            'jurusan' => $request->jurusan,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
        ]);

        return redirect('/admin/siswa')->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $siswa = Siswa::findOrFail($id);

        return view(
            'admin.siswa.edit',
            compact('siswa')
        );
    }

    public function update(
        Request $request,
        $id
    ) {

        $request->validate([
            'nis' => 'required|unique:siswas,nis,'.$id,
            'kelas' => 'required',
            'jurusan' => 'required',
        ]);

        $siswa = Siswa::findOrFail($id);

        $siswa->update([
            'nis' => $request->nis,
            'kelas' => $request->kelas,
            'jurusan' => $request->jurusan,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
        ]);

        return redirect('/admin/siswa')->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $siswa = Siswa::findOrFail($id);

        $siswa->delete();

        return redirect('/admin/siswa')->with('success', 'Data siswa berhasil dihapus.');
    }
}