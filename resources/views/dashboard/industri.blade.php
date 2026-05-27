<h1>Dashboard Industri</h1>

<h3>
    Halo,
    {{ auth()->user()->name }}
</h3>

@if(isset($error))
    <p style="color: red;">{{ $error }}</p>
@else
    <h4>Industri: {{ $industri->nama_industri }}</h4>
    <hr>

    <h4>Daftar Siswa PKL & Rekap Kehadiran</h4>
    <table border="1" cellpadding="5" cellspacing="0">
        <thead>
            <tr>
                <th>Nama Siswa</th>
                <th>Masa PKL</th>
                <th>Hadir</th>
                <th>Izin/Sakit</th>
                <th>Alpha</th>
                <th>Total Jurnal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($penempatans as $p)
            <tr>
                <td>{{ $p->siswa->user->name }}</td>
                <td>{{ $p->tanggal_mulai }} s/d {{ $p->tanggal_selesai }}</td>
                <td>{{ $p->presensis->where('status', 'Hadir')->count() }}</td>
                <td>{{ $p->presensis->whereIn('status', ['Izin', 'Sakit'])->count() }}</td>
                <td>{{ $p->presensis->where('status', 'Alpha')->count() }}</td>
                <td>{{ $p->jurnals->count() }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endif

<hr>

<form method="POST" action="/logout">
    @csrf
    <button type="submit">Logout</button>
</form>
