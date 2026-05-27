<h1>Tambah Presensi</h1>

<form action="/admin/presensi/store" method="POST">

    @csrf

    <label>Nama Siswa PKL</label>
    <br>

    <select name="penempatan_id">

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
    >

    <br><br>

    <label>Jam Masuk</label>
    <br>

    <input
        type="time"
        name="jam_masuk"
    >

    <br><br>

    <label>Jam Keluar</label>
    <br>

    <input
        type="time"
        name="jam_pulang"
    >

    <br><br>

    <label>Status</label>
    <br>

    <select name="status">
        <option value="Hadir">
            Hadir
        </option>

        <option value="Izin">
            Izin
        </option>

        <option value="Sakit">
            Sakit
        </option>

        <option value="Alpha">
            Alpha
        </option>
    </select>

    <br><br>

    <button type="submit">
        Simpan
    </button>

</form>