<h1>Data Penilaian PKL</h1>

<a href="/admin/penilaian/create">Tambah Penilaian</a>
<hr>

<table border="1" cellpadding="10" cellspacing="0">
    <thead>
        <tr>
            <th>Nama Siswa</th>
            <th>Disiplin</th>
            <th>Kerja Sama</th>
            <th>Tanggung Jawab</th>
            <th>Komunikasi</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($penilaians as $p)
        <tr>
            <td>{{ $p->penempatan->siswa->user->name }}</td>
            <td>{{ $p->disiplin }}</td>
            <td>{{ $p->kerja_sama }}</td>
            <td>{{ $p->tanggung_jawab }}</td>
            <td>{{ $p->komunikasi }}</td>
            <td>
                <a href="/admin/penilaian/edit/{{ $p->id }}">Edit</a> |
                <a href="/admin/penilaian/delete/{{ $p->id }}">Hapus</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<br>
<a href="/dashboard">Kembali ke Dashboard</a>
