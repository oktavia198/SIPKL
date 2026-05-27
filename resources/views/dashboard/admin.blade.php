<h1>Dashboard Admin</h1>

<h3>Halo, {{ auth()->user()->name }}</h3>

<hr>

@if(session('success'))
    <p style="color: green;">{{ session('success') }}</p>
@endif

<h4>Statistik Cepat</h4>
<ul>
    <li>Total Siswa: {{ $stats['siswa'] }}</li>
    <li>Total Industri: {{ $stats['industri'] }}</li>
    <li>Total Jurnal: {{ $stats['jurnal'] }}</li>
    <li>Total Presensi: {{ $stats['presensi'] }}</li>
</ul>

<hr>

<h4>Notifikasi PKL Akan Selesai (7 Hari ke Depan)</h4>
@if(count($notifications) > 0)
    <ul>
        @foreach($notifications as $notif)
            <li style="color: orange;">{{ $notif }}</li>
        @endforeach
    </ul>
@else
    <p>Tidak ada notifikasi mendesak.</p>
@endif

<hr>

<h4>Daftar Siswa & Status PKL</h4>
<table border="1" cellpadding="5" cellspacing="0">
    <thead>
        <tr>
            <th>Nama Siswa</th>
            <th>Industri</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($siswa_status as $s)
        <tr>
            <td>{{ $s->user->name }}</td>
            <td>{{ $s->penempatan->industri->nama_industri ?? 'Belum Ditempatkan' }}</td>
            <td>{{ $s->status_pkl }}</td>
            <td><a href="/admin/siswa/show/{{ $s->id }}">Detail</a></td>
        </tr>
        @endforeach
    </tbody>
</table>

<hr>

<h4>Menu Navigasi</h4>
<ul>
    <li><a href="/admin/siswa">Kelola Data Siswa</a></li>
    <li><a href="/admin/industri">Kelola Data Industri</a></li>
    <li><a href="/admin/penempatan">Kelola Penempatan PKL</a></li>
    <li><a href="/admin/jurnal">Monitoring Jurnal</a></li>
    <li><a href="/admin/presensi">Monitoring Presensi</a></li>
    <li><a href="/admin/penilaian">Monitoring Penilaian</a></li>
</ul>

<hr>

<form method="POST" action="/logout">
    @csrf
    <button type="submit">Logout</button>
</form>
