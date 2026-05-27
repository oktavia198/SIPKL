<!DOCTYPE html>
<html>
<head>
    <title>Cetak Jurnal PKL</title>
    <style>
        @media print {
            .no-print {
                display: none;
            }
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }
    </style>
</head>
<body>
    <div class="no-print">
        <button onclick="window.print()">Cetak / Simpan PDF</button>
        <a href="/admin/jurnal">Kembali</a>
        <hr>
    </div>

    <h2 style="text-align: center;">LAPORAN JURNAL KEGIATAN PKL</h2>
    
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Siswa</th>
                <th>Tanggal</th>
                <th>Kegiatan</th>
                <th>Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($jurnals as $index => $j)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $j->penempatan->siswa->user->name }}</td>
                <td>{{ $j->tanggal }}</td>
                <td>{{ $j->kegiatan }}</td>
                <td>{{ $j->deskripsi }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
