<h1>Tambah Industri</h1>

<form action="/admin/industri/store" method="POST">
    @csrf

    <label>Pilih Akun User (Role Industri)</label>
    <br>
    <select name="user_id">
        <option value="">-- Tanpa Akun --</option>
        @foreach($users as $user)
            <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
        @endforeach
    </select>
    <br><br>

    <label>Nama Industri</label>
    <br>
    <input type="text" name="nama_industri" required>
    <br><br>

    <label>Bidang</label>
    <br>
    <input type="text" name="bidang" required>
    <br><br>

    <label>Pembimbing Industri</label>
    <br>
    <input type="text" name="pembimbing_industri" required>
    <br><br>

    <label>Telepon</label>
    <br>
    <input type="text" name="telepon">
    <br><br>

    <label>Alamat</label>
    <br>
    <textarea name="alamat"></textarea>
    <br><br>

    <button type="submit">Simpan</button>
</form>
