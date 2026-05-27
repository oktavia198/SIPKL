<h1>Dashboard Siswa</h1>

<h3>
    Halo,
    {{ auth()->user()->name }}
</h3>

<hr>

@if($penempatan)
    <h4>Informasi PKL</h4>
    <ul>
        <li>Tempat: {{ $penempatan->industri->nama_industri }}</li>
        <li>Periode: {{ $penempatan->tanggal_mulai }} s/d {{ $penempatan->tanggal_selesai }}</li>
        <li>Status: <strong>{{ auth()->user()->siswa->status_pkl }}</strong></li>
    </ul>

    <h4>Statistik Saya</h4>
    <ul>
        <li>Total Presensi: {{ $stats['total_presensi'] }}</li>
        <li>Total Jurnal: {{ $stats['total_jurnal'] }}</li>
    </ul>
@else
    <p>Anda belum ditempatkan di industri manapun.</p>
@endif

<hr>

<h4>Menu Siswa</h4>
<ul>
    <li><a href="/siswa/profil-pkl">Profil PKL</a></li>
    <li><a href="/siswa/jurnal">Jurnal PKL</a></li>
    <li><a href="/siswa/presensi">Presensi PKL</a></li>
</ul>

<hr>

<form method="POST" action="/logout">
    @csrf
    <button type="submit">Logout</button>
</form>
