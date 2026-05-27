<h1>Data Industri</h1>

<a href="/admin/industri/create">Tambah Data</a> | <a href="/dashboard">Kembali ke Dashboard</a>

<hr>

@if(session('success'))
    <p style="color: green;">{{ session('success') }}</p>
@endif

<form action="/admin/industri" method="GET">
    <input type="text" name="search" placeholder="Cari Nama atau Bidang..." value="{{ request('search') }}">
    <button type="submit">Cari</button>
    @if(request('search'))
        <a href="/admin/industri">Reset</a>
    @endif
</form>

<br>

<table border="1" cellpadding="10" cellspacing="0">
    <thead>
        <tr>
            <th>Nama Industri</th>
            <th>Bidang</th>
            <th>Alamat</th>
            <th>Pembimbing</th>
            <th>Telepon</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($industris as $industri)
        <tr>
            <td>{{ $industri->nama_industri }}</td>
            <td>{{ $industri->bidang }}</td>
            <td>{{ $industri->alamat }}</td>
            <td>{{ $industri->pembimbing_industri }}</td>
            <td>{{ $industri->telepon }}</td>
            <td>
                <a href="/admin/industri/show/{{ $industri->id }}">Detail</a> |
                <a href="/admin/industri/edit/{{ $industri->id }}">Edit</a> |
                <a href="/admin/industri/delete/{{ $industri->id }}" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<br>

{{ $industris->links() }}
