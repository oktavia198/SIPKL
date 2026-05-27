<h1>Data Jurnal PKL</h1>

<a href="/admin/jurnal/create">Tambah Data</a> | 
<a href="/admin/jurnal/cetak" target="_blank">Cetak Laporan</a> | 
<a href="/dashboard">Kembali ke Dashboard</a>

<hr>

@if(session('success'))
    <p style="color: green;">{{ session('success') }}</p>
@endif

<form action="/admin/jurnal" method="GET">
    <input type="text" name="search" placeholder="Cari Kegiatan atau Nama Siswa..." value="{{ request('search') }}">
    
    <select name="siswa_id">
        <option value="">-- Semua Siswa --</option>
        @foreach($siswas as $s)
            <option value="{{ $s->id }}" {{ request('siswa_id') == $s->id ? 'selected' : '' }}>{{ $s->user->name }}</option>
        @endforeach
    </select>

    <button type="submit">Filter & Cari</button>
    @if(request('search') || request('siswa_id'))
        <a href="/admin/jurnal">Reset</a>
    @endif
</form>

<br>

<table border="1" cellpadding="10" cellspacing="0">
    <thead>
        <tr>
            <th>Nama Siswa</th>
            <th>Industri</th>
            <th>Tanggal</th>
            <th>Kegiatan</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($jurnals as $j)
        <tr>
            <td>{{ $j->penempatan->siswa->user->name }}</td>
            <td>{{ $j->penempatan->industri->nama_industri }}</td>
            <td>{{ $j->tanggal }}</td>
            <td>{{ $j->kegiatan }}</td>
            <td>
                <a href="/admin/jurnal/edit/{{ $j->id }}">Edit</a> |
                <a href="/admin/jurnal/delete/{{ $j->id }}" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<br>

{{ $jurnals->links() }}
