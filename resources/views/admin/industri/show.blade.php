<h1>Detail Industri</h1>

<a href="/admin/industri">Kembali</a>

<hr>

<h3>Informasi Industri</h3>
<ul>
    <li>Nama Industri: {{ $industri->nama_industri }}</li>
    <li>Bidang: {{ $industri->bidang }}</li>
    <li>Pembimbing: {{ $industri->pembimbing_industri }}</li>
    <li>Telepon: {{ $industri->telepon }}</li>
    <li>Alamat: {{ $industri->alamat }}</li>
    <li>Akun Terhubung: {{ $industri->user->name ?? 'Belum ada' }} ({{ $industri->user->email ?? '-' }})</li>
</ul>

<hr>

<h3>Siswa yang PKL di Sini</h3>
<table border="1" cellpadding="5" cellspacing="0">
    <thead>
        <tr>
            <th>Nama Siswa</th>
            <th>NIS</th>
            <th>Kelas</th>
            <th>Masa PKL</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($industri->penempatans as $p)
        <tr>
            <td>{{ $p->siswa->user->name }}</td>
            <td>{{ $p->siswa->nis }}</td>
            <td>{{ $p->siswa->kelas }}</td>
            <td>{{ $p->tanggal_mulai }} s/d {{ $p->tanggal_selesai }}</td>
            <td>
                <a href="/admin/siswa/show/{{ $p->siswa->id }}">Detail Siswa</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
