<h1>Tambah Penempatan PKL</h1>

<form action="/admin/penempatan/store" method="POST">

    @csrf

    <label>Siswa</label>
    <br>

    <select name="siswa_id" required>

        <option value="">
            -- Pilih Siswa --
        </option>

        @foreach($siswas as $siswa)

        <option value="{{ $siswa->id }}">
            {{ $siswa->user->name }}
        </option>

        @endforeach

    </select>

    <br><br>

    <label>Industri</label>
    <br>

    <select name="industri_id" required>

        <option value="">
            -- Pilih Industri --
        </option>

        @foreach($industris as $industri)

        <option value="{{ $industri->id }}">
            {{ $industri->nama_industri }}
        </option>

        @endforeach

    </select>

    <br><br>

    <label>Tanggal Mulai</label>
    <br>

    <input
        type="date"
        name="tanggal_mulai"
        required>

    <br><br>

    <label>Tanggal Selesai</label>
    <br>

    <input
        type="date"
        name="tanggal_selesai"
        required>

    <br><br>

    <button type="submit">
        Simpan
    </button>

</form>