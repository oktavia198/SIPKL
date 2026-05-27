<h1>Data Presensi PKL</h1>

<a href="/admin/presensi/create">Tambah Data</a> | 
<a href="/admin/presensi/rekap">Rekap Kehadiran</a> | 
<a href="/admin/presensi/cetak" target="_blank">Cetak Laporan</a> | 
<a href="/dashboard">Kembali ke Dashboard</a>

<hr>

@if(session('success'))
    <p style="color: green;">{{ session('success') }}</p>
@endif

<form action="/admin/presensi" method="GET">
    <input type="text" name="search" placeholder="Cari Nama Siswa..." value="{{ request('search') }}">
    
    <select name="status">
        <option value="">-- Semua Status --</option>
        <option value="Hadir" {{ request('status') == 'Hadir' ? 'selected' : '' }}>Hadir</option>
        <option value="Izin" {{ request('status') == 'Izin' ? 'selected' : '' }}>Izin</option>
        <option value="Sakit" {{ request('status') == 'Sakit' ? 'selected' : '' }}>Sakit</option>
        <option value="Alpha" {{ request('status') == 'Alpha' ? 'selected' : '' }}>Alpha</option>
    </select>

    <input type="date" name="tanggal" value="{{ request('tanggal') }}">

    <button type="submit">Filter & Cari</button>
    @if(request('search') || request('status') || request('tanggal'))
        <a href="/admin/presensi">Reset</a>
    @endif
</form>

<br>

<table border="1" cellpadding="10" cellspacing="0">
    <thead>
        <tr>
            <th>Nama Siswa</th>
            <th>Industri</th>
            <th>Tanggal</th>
            <th>Masuk</th>
            <th>Pulang</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($presensis as $p)
        <tr>
            <td>{{ $p->penempatan->siswa->user->name }}</td>
            <td>{{ $p->penempatan->industri->nama_industri }}</td>
            <td>{{ $p->tanggal }}</td>
            <td>{{ $p->jam_masuk ?? '-' }}</td>
            <td>{{ $p->jam_pulang ?? '-' }}</td>
            <td>{{ $p->status }}</td>
            <td>
                <a href="/admin/presensi/edit/{{ $p->id }}">Edit</a> |
                <a href="/admin/presensi/delete/{{ $p->id }}" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<br>

{{ $presensis->links() }}
