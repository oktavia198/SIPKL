<h1>Detail Siswa</h1>

<a href="/admin/siswa">Kembali</a>

<hr>

<h3>Informasi Pribadi</h3>
<ul>
    <li>Nama: {{ $siswa->user->name }}</li>
    <li>Email: {{ $siswa->user->email }}</li>
    <li>NIS: {{ $siswa->nis }}</li>
    <li>Kelas: {{ $siswa->kelas }}</li>
    <li>Jurusan: {{ $siswa->jurusan }}</li>
    <li>No. HP: {{ $siswa->no_hp ?? '-' }}</li>
    <li>Alamat: {{ $siswa->alamat ?? '-' }}</li>
</ul>

<hr>

<h3>Informasi PKL</h3>
@if($siswa->penempatan)
    <ul>
        <li>Tempat: {{ $siswa->penempatan->industri->nama_industri }}</li>
        <li>Periode: {{ $siswa->penempatan->tanggal_mulai }} s/d {{ $siswa->penempatan->tanggal_selesai }}</li>
        <li>Status: <strong>{{ $siswa->status_pkl }}</strong></li>
    </ul>

    <h4>Riwayat Presensi</h4>
    <table border="1" cellpadding="5" cellspacing="0">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Masuk</th>
                <th>Pulang</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($siswa->penempatan->presensis as $p)
            <tr>
                <td>{{ $p->tanggal }}</td>
                <td>{{ $p->jam_masuk ?? '-' }}</td>
                <td>{{ $p->jam_pulang ?? '-' }}</td>
                <td>{{ $p->status }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <h4>Riwayat Jurnal</h4>
    <table border="1" cellpadding="5" cellspacing="0">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Kegiatan</th>
                <th>Foto</th>
            </tr>
        </thead>
        <tbody>
            @foreach($siswa->penempatan->jurnals as $j)
            <tr>
                <td>{{ $j->tanggal }}</td>
                <td>{{ $j->kegiatan }}</td>
                <td>
                    @if($j->foto)
                        <img src="{{ asset('storage/' . $j->foto) }}" width="100">
                    @else
                        -
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@else
    <p>Belum ditempatkan.</p>
@endif
