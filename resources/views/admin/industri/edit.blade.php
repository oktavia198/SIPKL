<h1>Edit Industri</h1>

<form action="/admin/industri/update/{{ $industri->id }}" method="POST">
    @csrf

    <label>Pilih Akun User (Role Industri)</label>
    <br>
    <select name="user_id">
        <option value="">-- Tanpa Akun --</option>
        @foreach($users as $user)
            <option value="{{ $user->id }}" {{ $industri->user_id == $user->id ? 'selected' : '' }}>
                {{ $user->name }} ({{ $user->email }})
            </option>
        @endforeach
    </select>
    <br><br>

    <label>Nama Industri</label>
    <br>
    <input type="text" name="nama_industri" value="{{ $industri->nama_industri }}" required>
    <br><br>

    <label>Bidang</label>
    <br>
    <input type="text" name="bidang" value="{{ $industri->bidang }}" required>
    <br><br>

    <label>Pembimbing Industri</label>
    <br>
    <input type="text" name="pembimbing_industri" value="{{ $industri->pembimbing_industri }}" required>
    <br><br>

    <label>Telepon</label>
    <br>
    <input type="text" name="telepon" value="{{ $industri->telepon }}">
    <br><br>

    <label>Alamat</label>
    <br>
    <textarea name="alamat" rows="5" cols="40">{{ $industri->alamat }}</textarea>
    <br><br>

    <button type="submit">Update</button>
</form>
