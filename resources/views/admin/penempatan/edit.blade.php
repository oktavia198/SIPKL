<h1>Edit Penempatan PKL</h1>

<form
    action="/admin/penempatan/update/{{ $penempatan->id }}"
    method="POST"
>

    @csrf

    <label>Siswa</label>
    <br>

    <select name="siswa_id">

        @foreach($siswas as $siswa)

        <option
            value="{{ $siswa->id }}"
            {{ $penempatan->siswa_id == $siswa->id ? 'selected' : '' }}
        >
            {{ $siswa->user->name }}
        </option>

        @endforeach

    </select>

    <br><br>

    <label>Industri</label>
    <br>

    <select name="industri_id">

        @foreach($industris as $industri)

        <option
            value="{{ $industri->id }}"
            {{ $penempatan->industri_id == $industri->id ? 'selected' : '' }}
        >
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
        value="{{ $penempatan->tanggal_mulai }}"
    >

    <br><br>

    <label>Tanggal Selesai</label>
    <br>

    <input
        type="date"
        name="tanggal_selesai"
        value="{{ $penempatan->tanggal_selesai }}"
    >

    <br><br>

    <button type="submit">
        Update
    </button>

</form>