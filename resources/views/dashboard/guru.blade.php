<h1>Dashboard Guru</h1>

<h3>
    Halo,
    {{ auth()->user()->name }}
</h3>

<hr>

<h4>Statistik Monitoring</h4>
<ul>
    <li>Total Jurnal: {{ $stats['total_jurnal'] }}</li>
    <li>Total Presensi: {{ $stats['total_presensi'] }}</li>
    <li>Siswa Aktif PKL: {{ $stats['siswa_aktif'] }}</li>
</ul>

<hr>

<h4>Siswa Paling Rajin (Top 5 Jurnal)</h4>
<ol>
    @foreach($top_siswa as $s)
    <li>{{ $s->user->name }} ({{ $s->penempatan ? $s->penempatan->jurnals->count() : 0 }} Jurnal)</li>
    @endforeach
</ol>

<hr>

<h4>Siswa Belum Presensi Hari Ini</h4>
@if(count($belum_presensi) > 0)
    <ul>
        @foreach($belum_presensi as $s)
        <li>{{ $s->user->name }}</li>
        @endforeach
    </ul>
@else
    <p>Semua siswa sudah presensi hari ini.</p>
@endif

<hr>

<form method="POST" action="/logout">
    @csrf
    <button type="submit">Logout</button>
</form>
