<h1>Data Penempatan PKL</h1>

<a href="/admin/penempatan/create">Tambah Data</a> | <a href="/dashboard">Kembali ke Dashboard</a>

<hr>

@if(session('success'))
    <p style="color: green;">{{ session('success') }}</p>
@endif

<form action="/admin/penempatan" method="GET">
    <input type="text" name="search" placeholder="Cari Siswa atau Industri..." value="{{ request('search') }}">
    <button type="submit">Cari</button>
    @if(request('search'))
        <a href="/admin/penempatan">Reset</a>
    @endif
</form>

<br>

<table border="1" cellpadding="10" cellspacing="0">
    <thead>
        <tr>
            <th>Nama Siswa</th>
            <th>Industri</th>
            <th>Tanggal Mulai</th>
            <th>Tanggal Selesai</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($penempatans as $penempatan)
        <tr>
            <td>{{ $penempatan->siswa->user->name }}</td>
            <td>{{ $penempatan->industri->nama_industri }}</td>
            <td>{{ $penempatan->tanggal_mulai }}</td>
            <td>{{ $penempatan->tanggal_selesai }}</td>
            <td>{{ $penempatan->siswa->status_pkl }}</td>
            <td>
                <a href="/admin/penempatan/show/{{ $penempatan->id }}">Detail</a> |
                <a href="/admin/penempatan/edit/{{ $penempatan->id }}">Edit</a> |
                <a href="/admin/penempatan/delete/{{ $penempatan->id }}" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<br>

{{ $penempatans->links() }}
