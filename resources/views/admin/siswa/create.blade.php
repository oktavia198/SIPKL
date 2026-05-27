<h1>Tambah Data Siswa</h1>

<form action="/admin/siswa/store" method="POST">

    @csrf

    <label>Nama Siswa</label>
    <br>

    <select name="user_id" required>
        <option value="">
            -- Pilih Siswa --
        </option>

        @foreach($users as $user)
            <option value="{{ $user->id }}">
                {{ $user->name }}
            </option>
        @endforeach
    </select>

    <br><br>

    <label>NIS</label>
    <br>
    <input type="text" name="nis" required>

    <br><br>

    <label>Kelas</label>
    <br>
    <input type="text" name="kelas" required>

    <br><br>

    <label>Jurusan</label>
    <br>
    <input type="text" name="jurusan" required>

    <br><br>

    <label>No HP</label>
    <br>
    <input type="text" name="no_hp">

    <br><br>

    <label>Alamat</label>
    <br>
    <textarea name="alamat"></textarea>

    <br><br>

    <button type="submit">
        Simpan
    </button>

</form>