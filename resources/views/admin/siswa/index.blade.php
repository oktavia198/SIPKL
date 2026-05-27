<h1>Data Siswa PKL</h1>

<a href="/admin/siswa/create">Tambah Data</a> | <a href="/dashboard">Kembali ke Dashboard</a>

<hr>

@if(session('success'))
    <p style="color: green;">{{ session('success') }}</p>
@endif

<form action="/admin/siswa" method="GET">
    <input type="text" name="search" placeholder="Cari Nama atau NIS..." value="{{ request('search') }}">
    <button type="submit">Cari</button>
    @if(request('search'))
        <a href="/admin/siswa">Reset</a>
    @endif
</form>

<br>

<table border="1" cellpadding="10" cellspacing="0">
    <thead>
        <tr>
            <th>Nama</th>
            <th>NIS</th>
            <th>Kelas</th>
            <th>Jurusan</th>
            <th>Industri</th>
            <th>Status PKL</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($siswas as $siswa)
        <tr>
            <td>{{ $siswa->user->name }}</td>
            <td>{{ $siswa->nis }}</td>
            <td>{{ $siswa->kelas }}</td>
            <td>{{ $siswa->jurusan }}</td>
            <td>{{ $siswa->penempatan->industri->nama_industri ?? 'Belum Ditempatkan' }}</td>
            <td>{{ $siswa->status_pkl }}</td>
            <td>
                <a href="/admin/siswa/show/{{ $siswa->id }}">Detail</a> |
                <a href="/admin/siswa/edit/{{ $siswa->id }}">Edit</a> |
                <a href="/admin/siswa/delete/{{ $siswa->id }}" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<br>

{{ $siswas->links() }}
