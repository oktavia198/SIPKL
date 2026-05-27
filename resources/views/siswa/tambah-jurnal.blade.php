<h1>Tambah Jurnal PKL</h1>

<form action="/siswa/jurnal/store" method="POST" enctype="multipart/form-data">

    @csrf

    <label>Tanggal</label>
    <br>

    <input
        type="date"
        name="tanggal"
        required
    >

    <br><br>

    <label>Kegiatan</label>
    <br>

    <input
        type="text"
        name="kegiatan"
        required
    >

    <br><br>

    <label>Deskripsi</label>
    <br>

    <textarea
        name="deskripsi"
        rows="5"
        cols="40"
        required
    ></textarea>

    <br><br>

    <label>Foto Kegiatan</label>
    <br>
    <input type="file" name="foto" accept="image/*">

    <br><br>

    <button type="submit">
        Simpan Jurnal
    </button>

</form>

<br>
<a href="/siswa/jurnal">Kembali</a>
