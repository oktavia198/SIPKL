<h1>Profil PKL Saya</h1>

<hr>

@if($penempatan)

<h3>Data Siswa</h3>

<p>
    <b>Nama:</b>
    {{ $penempatan->siswa->user->name }}
</p>

<p>
    <b>NIS:</b>
    {{ $penempatan->siswa->nis }}
</p>

<p>
    <b>Kelas:</b>
    {{ $penempatan->siswa->kelas }}
</p>

<p>
    <b>Jurusan:</b>
    {{ $penempatan->siswa->jurusan }}
</p>

<hr>

<h3>Tempat PKL</h3>

<p>
    <b>Nama Industri:</b>
    {{ $penempatan->industri->nama_industri }}
</p>

<p>
    <b>Bidang:</b>
    {{ $penempatan->industri->bidang }}
</p>

<p>
    <b>Alamat:</b>
    {{ $penempatan->industri->alamat }}
</p>

<p>
    <b>Pembimbing Industri:</b>
    {{ $penempatan->industri->pembimbing_industri }}
</p>

<p>
    <b>No HP Pembimbing:</b>
    {{ $penempatan->industri->telepon }}
</p>

<hr>

<h3>Masa PKL</h3>

<p>
    <b>Mulai PKL:</b>
    {{ $penempatan->tanggal_mulai }}
</p>

<p>
    <b>Selesai:</b>
    {{ $penempatan->tanggal_selesai }}
</p>

<p>
    <b>Status PKL:</b>
    {{ $penempatan->siswa->status_pkl }}
</p>

@else

<p>
    Kamu belum memiliki penempatan PKL.
</p>

@endif

<br>

<a href="/dashboard">
    Kembali ke Dashboard
</a>
