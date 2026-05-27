<h1>Tambah Jurnal PKL</h1>

<form action="/admin/jurnal/store" method="POST">

    @csrf

    <label>Siswa / Industri</label>
    <br>

    <select name="penempatan_id" required>

        <option value="">
            -- Pilih Penempatan --
        </option>

        @foreach($penempatans as $penempatan)

        <option value="{{ $penempatan->id }}">
            {{ $penempatan->siswa->user->name }}
            -
            {{ $penempatan->industri->nama_industri }}
        </option>

        @endforeach

    </select>

    <br><br>

    <label>Tanggal</label>
    <br>

    <input
        type="date"
        name="tanggal"
        required>

    <br><br>

    <label>Kegiatan</label>
    <br>

    <input
        type="text"
        name="kegiatan"
        required>

    <br><br>

    <label>Deskripsi</label>
    <br>

    <textarea
        name="deskripsi"
        required>
    </textarea>

    <br><br>

    <button type="submit">
        Simpan
    </button>

</form>