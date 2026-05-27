<h1>Jurnal PKL Saya</h1>

@if(session('success'))
    <p style="color: green;">{{ session('success') }}</p>
@endif

<a href="/siswa/jurnal/create">
    Tambah Jurnal
</a>

<hr>

<table border="1" cellpadding="10" cellspacing="0">

    <tr>
        <th>Tanggal</th>
        <th>Kegiatan</th>
        <th>Deskripsi</th>
        <th>Foto</th>
    </tr>

    @forelse($jurnals as $jurnal)

    <tr>

        <td>
            {{ $jurnal->tanggal }}
        </td>

        <td>
            {{ $jurnal->kegiatan }}
        </td>

        <td>
            {{ $jurnal->deskripsi }}
        </td>

        <td>
            @if($jurnal->foto)
                <img src="{{ asset('storage/' . $jurnal->foto) }}" width="100" alt="Foto Kegiatan">
            @else
                Tidak ada foto
            @endif
        </td>

    </tr>

    @empty

    <tr>
        <td colspan="4">
            Belum ada jurnal PKL
        </td>
    </tr>

    @endforelse

</table>

<br>

<a href="/dashboard">
    Kembali ke Dashboard
</a>
