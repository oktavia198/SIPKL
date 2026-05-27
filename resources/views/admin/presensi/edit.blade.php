<h1>Edit Presensi PKL</h1>

<form
    action="/admin/presensi/update/{{ $presensi->id }}"
    method="POST"
>

    @csrf

    <label>Nama Siswa</label>
    <br>

    <select name="penempatan_id">

        @foreach($penempatans as $penempatan)

        <option
            value="{{ $penempatan->id }}"
            {{ $presensi->penempatan_id == $penempatan->id ? 'selected' : '' }}
        >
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
        value="{{ $presensi->tanggal }}"
    >

    <br><br>

    <label>Jam Masuk</label>
    <br>

    <input
        type="time"
        name="jam_masuk"
        value="{{ $presensi->jam_masuk }}"
    >

    <br><br>

    <label>Jam Keluar</label>
    <br>

    <input
        type="time"
        name="jam_keluar"
        value="{{ $presensi->jam_pulang }}"
    >

    <br><br>

    <label>Status</label>
    <br>

    <input
        type="text"
        name="status"
        value="{{ $presensi->status }}"
    >

    <br><br>

    <button type="submit">
        Update
    </button>

</form>