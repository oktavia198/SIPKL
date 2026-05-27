<?php

namespace App\Http\Controllers;

use App\Models\Industri;
use App\Models\User;
use Illuminate\Http\Request;

class IndustriController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $industris = Industri::when($search, function ($query) use ($search) {
            $query->where('nama_industri', 'like', "%{$search}%")
                  ->orWhere('bidang', 'like', "%{$search}%");
        })->paginate(10);

        return view(
            'admin.industri.index',
            compact('industris')
        );
    }

    public function show($id)
    {
        $industri = Industri::with(['penempatans.siswa.user', 'user'])->findOrFail($id);

        return view('admin.industri.show', compact('industri'));
    }

    public function create()
    {
        $users = User::where('role', 'industri')
            ->whereDoesntHave('industri')
            ->get();
            
        return view('admin.industri.create', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_industri' => 'required',
            'bidang' => 'required',
            'pembimbing_industri' => 'required',
            'telepon' => 'required',
            'alamat' => 'required',
            'user_id' => 'nullable|unique:industris,user_id',
        ]);

        Industri::create([
            'nama_industri' => $request->nama_industri,
            'bidang' => $request->bidang,
            'pembimbing_industri' => $request->pembimbing_industri,
            'telepon' => $request->telepon,
            'alamat' => $request->alamat,
            'user_id' => $request->user_id,
        ]);

        return redirect('/admin/industri')->with('success', 'Data industri berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $industri = Industri::findOrFail($id);
        $users = User::where('role', 'industri')
            ->where(function($q) use ($industri) {
                $q->whereDoesntHave('industri')
                  ->orWhere('id', $industri->user_id);
            })
            ->get();

        return view(
            'admin.industri.edit',
            compact('industri', 'users')
        );
    }

    public function update(
        Request $request,
        $id
    ) {

        $request->validate([
            'nama_industri' => 'required',
            'bidang' => 'required',
            'pembimbing_industri' => 'required',
            'telepon' => 'required',
            'alamat' => 'required',
            'user_id' => 'nullable|unique:industris,user_id,'.$id,
        ]);

        $industri = Industri::findOrFail($id);

        $industri->update([
            'nama_industri' => $request->nama_industri,
            'bidang' => $request->bidang,
            'pembimbing_industri' => $request->pembimbing_industri,
            'telepon' => $request->telepon,
            'alamat' => $request->alamat,
            'user_id' => $request->user_id,
        ]);

        return redirect('/admin/industri')->with('success', 'Data industri berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $industri = Industri::findOrFail($id);

        $industri->delete();

        return redirect('/admin/industri')->with('success', 'Data industri berhasil dihapus.');
    }
}