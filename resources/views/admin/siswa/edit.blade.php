<h1>Edit Data Siswa</h1>

<form
    action="/admin/siswa/update/{{ $siswa->id }}"
    method="POST"
>

    @csrf

    <label>NIS</label>
    <br>

    <input
        type="text"
        name="nis"
        value="{{ $siswa->nis }}"
    >

    <br><br>

    <label>Kelas</label>
    <br>

    <input
        type="text"
        name="kelas"
        value="{{ $siswa->kelas }}"
    >

    <br><br>

    <label>Jurusan</label>
    <br>

    <input
        type="text"
        name="jurusan"
        value="{{ $siswa->jurusan }}"
    >

    <br><br>

    <label>No HP</label>
    <br>

    <input
        type="text"
        name="no_hp"
        value="{{ $siswa->no_hp }}"
    >

    <br><br>

    <label>Alamat</label>
    <br>

    <textarea
        name="alamat"
        rows="5"
        cols="40"
    >{{ $siswa->alamat }}</textarea>

    <br><br>

    <button type="submit">
        Update
    </button>

</form>