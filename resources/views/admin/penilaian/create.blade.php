<h1>Tambah Penilaian PKL</h1>

<form action="/admin/penilaian/store" method="POST">
    @csrf

    <label>Pilih Siswa (Penempatan)</label><br>
    <select name="penempatan_id" required>
        @foreach($penempatans as $p)
            <option value="{{ $p->id }}">{{ $p->siswa->user->name }} - {{ $p->industri->nama_industri }}</option>
        @endforeach
    </select>
    <br><br>

    <label>Disiplin (0-100)</label><br>
    <input type="number" name="disiplin" min="0" max="100" required>
    <br><br>

    <label>Kerja Sama (0-100)</label><br>
    <input type="number" name="kerja_sama" min="0" max="100" required>
    <br><br>

    <label>Tanggung Jawab (0-100)</label><br>
    <input type="number" name="tanggung_jawab" min="0" max="100" required>
    <br><br>

    <label>Komunikasi (0-100)</label><br>
    <input type="number" name="komunikasi" min="0" max="100" required>
    <br><br>

    <label>Keterangan</label><br>
    <textarea name="keterangan" rows="3" cols="40"></textarea>
    <br><br>

    <button type="submit">Simpan Penilaian</button>
</form>

<br>
<a href="/admin/penilaian">Kembali</a>
