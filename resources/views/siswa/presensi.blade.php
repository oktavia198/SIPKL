<h1>Presensi PKL Saya</h1>

@if(session('success'))
    <p style="color: green;">{{ session('success') }}</p>
@endif

@if(session('error'))
    <p style="color: red;">{{ session('error') }}</p>
@endif

<hr>

<p>Waktu Sekarang: {{ now()->format('H:i:s') }}</p>

<form
    action="/siswa/check-in"
    method="POST"
    style="display:inline;"
>
    @csrf

    <button type="submit">
        Presensi Masuk (Check In)
    </button>
</form>

<form
    action="/siswa/check-out"
    method="POST"
    style="display:inline;"
>
    @csrf

    <button type="submit">
        Presensi Pulang (Check Out)
    </button>
</form>

<br><br>

<table border="1" cellpadding="10" cellspacing="0">

    <tr>
        <th>Tanggal</th>
        <th>Jam Masuk</th>
        <th>Jam Pulang</th>
        <th>Status</th>
    </tr>

    @forelse($presensis as $presensi)

    <tr>

        <td>
            {{ $presensi->tanggal }}
        </td>

        <td>
            {{ $presensi->jam_masuk }}
        </td>

        <td>
            {{ $presensi->jam_pulang ?? '-' }}
        </td>

        <td>
            {{ $presensi->status }}
        </td>

    </tr>

    @empty

    <tr>
        <td colspan="4">
            Belum ada data presensi
        </td>
    </tr>

    @endforelse

</table>

<br>

<a href="/dashboard">
    Kembali ke Dashboard
</a>
