<h1>Rekap Kehadiran Siswa PKL</h1>

<a href="/admin/presensi">Kembali ke Data Presensi</a> | <a href="/dashboard">Kembali ke Dashboard</a>
<hr>

<table border="1" cellpadding="10" cellspacing="0">
    <thead>
        <tr>
            <th>Nama Siswa</th>
            <th>Tempat Industri</th>
            <th>Hadir</th>
            <th>Izin</th>
            <th>Sakit</th>
            <th>Alpha</th>
            <th>Total Hari Kerja</th>
        </tr>
    </thead>
    <tbody>
        @foreach($rekap as $data)
        <tr>
            <td>{{ $data['nama'] }}</td>
            <td>{{ $data['industri'] }}</td>
            <td>{{ $data['hadir'] }}</td>
            <td>{{ $data['izin'] }}</td>
            <td>{{ $data['sakit'] }}</td>
            <td>{{ $data['alpha'] }}</td>
            <td>{{ $data['total'] }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
