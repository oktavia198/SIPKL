<h1>Detail Penempatan</h1>

<a href="/admin/penempatan">Kembali</a>

<hr>

<h3>Informasi Penempatan</h3>
<ul>
    <li>Siswa: <a href="/admin/siswa/show/{{ $penempatan->siswa->id }}">{{ $penempatan->siswa->user->name }}</a></li>
    <li>Industri: <a href="/admin/industri/show/{{ $penempatan->industri->id }}">{{ $penempatan->industri->nama_industri }}</a></li>
    <li>Tanggal Mulai: {{ $penempatan->tanggal_mulai }}</li>
    <li>Tanggal Selesai: {{ $penempatan->tanggal_selesai }}</li>
    <li>Status Saat Ini: <strong>{{ $penempatan->siswa->status_pkl }}</strong></li>
</ul>

<hr>

<h3>Rekap Kehadiran</h3>
<ul>
    <li>Hadir: {{ $penempatan->presensis->where('status', 'Hadir')->count() }}</li>
    <li>Izin: {{ $penempatan->presensis->where('status', 'Izin')->count() }}</li>
    <li>Sakit: {{ $penempatan->presensis->where('status', 'Sakit')->count() }}</li>
    <li>Alpha: {{ $penempatan->presensis->where('status', 'Alpha')->count() }}</li>
</ul>

<hr>

<h3>Daftar Jurnal</h3>
<table border="1" cellpadding="5" cellspacing="0">
    <thead>
        <tr>
            <th>Tanggal</th>
            <th>Kegiatan</th>
        </tr>
    </thead>
    <tbody>
        @foreach($penempatan->jurnals as $j)
        <tr>
            <td>{{ $j->tanggal }}</td>
            <td>{{ $j->kegiatan }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<hr>

<h3>Penilaian Industri</h3>
@if($penempatan->penilaian)
    <ul>
        <li>Disiplin: {{ $penempatan->penilaian->disiplin }}</li>
        <li>Kerja Sama: {{ $penempatan->penilaian->kerja_sama }}</li>
        <li>Tanggung Jawab: {{ $penempatan->penilaian->tanggung_jawab }}</li>
        <li>Komunikasi: {{ $penempatan->penilaian->komunikasi }}</li>
        <li>Keterangan: {{ $penempatan->penilaian->keterangan ?? '-' }}</li>
    </ul>
@else
    <p>Belum ada penilaian dari industri.</p>
@endif
