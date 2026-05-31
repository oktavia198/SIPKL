<style>
    .profil-container {
        max-width: 900px;
        margin: 20px auto;
        padding: 10px;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .page-title {
        color: #1e293b;
        font-size: 24px;
        margin-bottom: 20px;
        font-weight: 700;
    }
    .grid-container {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }
    .full-width {
        grid-column: span 2;
    }
    .card-profil {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 24px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    }
    .card-profil h3 {
        color: #0284c7;
        font-size: 16px;
        margin-bottom: 16px;
        border-bottom: 2px solid #f1f5f9;
        padding-bottom: 8px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .info-item {
        margin-bottom: 12px;
        font-size: 14px;
        display: flex;
        border-bottom: 1px dashed #f1f5f9;
        padding-bottom: 8px;
    }
    .info-item:last-child {
        border-bottom: none;
    }
    .info-label {
        width: 150px;
        color: #64748b;
        font-weight: 600;
    }
    .info-value {
        color: #1e293b;
        font-weight: 500;
        flex: 1;
    }
    .badge-status {
        background-color: #dcfce7;
        color: #15803d;
        padding: 4px 8px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
    }
    .alert-empty {
        background-color: #f8fafc;
        border: 1px dashed #cbd5e1;
        color: #64748b;
        padding: 30px;
        text-align: center;
        border-radius: 12px;
        font-size: 15px;
    }
    .btn-kembali {
        display: inline-block;
        margin-top: 20px;
        background-color: #475569;
        color: white;
        text-decoration: none;
        padding: 10px 20px;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 600;
        transition: background-color 0.2s;
    }
    .btn-kembali:hover {
        background-color: #334155;
    }
</style>

<div class="profil-container">
    <h1 class="page-title">💻 Profil PKL Saya</h1>

    @if($penempatan)
        <div class="grid-container">
            
            <div class="card-profil">
                <h3>👤 Data Siswa</h3>
                <div class="info-item">
                    <div class="info-label">Nama:</div>
                    <div class="info-value">{{ $penempatan->siswa->user->name }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">NIS:</div>
                    <div class="info-value">{{ $penempatan->siswa->nis }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Kelas:</div>
                    <div class="info-value">{{ $penempatan->siswa->kelas }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Jurusan:</div>
                    <div class="info-value">{{ $penempatan->siswa->jurusan }}</div>
                </div>
            </div>

            <div class="card-profil">
                <h3>🏢 Tempat PKL</h3>
                <div class="info-item">
                    <div class="info-label">Nama Industri:</div>
                    <div class="info-value">{{ $penempatan->industri->nama_industri }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Bidang:</div>
                    <div class="info-value">{{ $penempatan->industri->bidang }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Alamat:</div>
                    <div class="info-value">{{ $penempatan->industri->alamat }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Pembimbing:</div>
                    <div class="info-value">{{ $penempatan->industri->pembimbing_industri }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">No HP Pembimbing:</div>
                    <div class="info-value">{{ $penempatan->industri->telepon }}</div>
                </div>
            </div>

            <div class="card-profil full-width">
                <h3>📅 Masa & Status PKL</h3>
                <div class="info-item">
                    <div class="info-label">Mulai PKL:</div>
                    <div class="info-value">{{ $penempatan->tanggal_mulai }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Selesai PKL:</div>
                    <div class="info-value">{{ $penempatan->tanggal_selesai }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Status PKL:</div>
                    <div class="info-value">
                        <span class="badge-status">{{ $penempatan->siswa->status_pkl }}</span>
                    </div>
                </div>
            </div>

        </div>
    @else
        <div class="alert-empty">
            📌 Kamu belum memiliki penempatan PKL. Silakan hubungi Guru Pembimbing kelompokmu.
        </div>
    @endif

    <a href="/dashboard" class="btn-kembali">
        ⬅️ Kembali ke Dashboard
    </a>
</div>