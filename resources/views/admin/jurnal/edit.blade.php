<h1>Edit Jurnal PKL</h1>

<form
    action="/admin/jurnal/update/{{ $jurnal->id }}"
    method="POST"
>

    @csrf

    <label>Nama Siswa</label>
    <br>

    <select name="penempatan_id">

        @foreach($penempatans as $penempatan)

        <option
            value="{{ $penempatan->id }}"
            {{ $jurnal->penempatan_id == $penempatan->id ? 'selected' : '' }}
        >
            {{ $penempatan->siswa->user->name }}
        </option>

        @endforeach

    </select>

    <br><br>

    <label>Tanggal</label>
    <br>

    <input
        type="date"
        name="tanggal"
        value="{{ $jurnal->tanggal }}"
    >

    <br><br>

    <label>Kegiatan</label>
    <br>

    <input
        type="text"
        name="kegiatan"
        value="{{ $jurnal->kegiatan }}"
    >

    <br><br>

    <label>Deskripsi</label>
    <br>

    <textarea
        name="deskripsi"
        rows="5"
        cols="40"
    >{{ $jurnal->deskripsi }}</textarea>

    <br><br>

    <button type="submit">
        Update
    </button>

</form>