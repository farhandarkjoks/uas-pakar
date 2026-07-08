<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Diagnosa</title>
    <style>
        /* ===== RESET & BASE ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'DejaVu Sans', 'Helvetica', 'Arial', sans-serif;
            background: #ffffff;
            color: #1a1a1a;
            padding: 40px 45px;
            font-size: 13px;
            line-height: 1.6;
        }

        /* ===== HEADER ===== */
        .header {
            text-align: center;
            border-bottom: 2px solid #1a1a1a;
            padding-bottom: 18px;
            margin-bottom: 30px;
        }
        .header h1 {
            font-size: 26px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: #000000;
            margin: 0;
        }
        .header .sub {
            color: #555555;
            font-size: 13px;
            margin-top: 4px;
            font-weight: 400;
        }
        .header .print-date {
            color: #777777;
            font-size: 11px;
            margin-top: 2px;
        }

        /* ===== SECTION ===== */
        .section {
            margin-bottom: 24px;
        }
        .section-title {
            font-size: 15px;
            font-weight: 700;
            color: #000000;
            border-bottom: 1px solid #cccccc;
            padding-bottom: 5px;
            margin-bottom: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* ===== INFO GRID ===== */
        .info-grid {
            display: table;
            width: 100%;
            border-collapse: collapse;
        }
        .info-row {
            display: table-row;
        }
        .info-label {
            display: table-cell;
            font-weight: 600;
            color: #000000;
            width: 35%;
            padding: 5px 0;
            border-bottom: 1px solid #eeeeee;
        }
        .info-value {
            display: table-cell;
            color: #1a1a1a;
            padding: 5px 0;
            border-bottom: 1px solid #eeeeee;
        }

        /* ===== BADGE (hitam-putih) ===== */
        .badge {
            display: inline-block;
            padding: 3px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            border: 1px solid #000000;
            background: #ffffff;
            color: #000000;
        }
        .badge-gray {
            border-color: #888888;
            background: #f5f5f5;
            color: #222222;
        }

        /* ===== GEJALA LIST ===== */
        .gejala-list {
            list-style: none;
            padding: 0;
            display: flex;
            flex-wrap: wrap;
            gap: 8px 10px;
            margin-top: 4px;
        }
        .gejala-list li {
            background: #f2f2f2;
            border: 1px solid #d0d0d0;
            padding: 4px 14px;
            border-radius: 20px;
            font-size: 12px;
            color: #1a1a1a;
        }

        /* ===== SOLUSI BOX ===== */
        .solusi-box {
            background: #f7f7f7;
            border-left: 4px solid #000000;
            padding: 14px 18px;
            border-radius: 4px;
            margin-top: 4px;
            color: #1a1a1a;
        }

        /* ===== KETERANGAN ===== */
        .keterangan {
            background: #f9f9f9;
            border: 1px solid #dddddd;
            padding: 10px 16px;
            border-radius: 4px;
            margin-top: 4px;
            color: #333333;
            font-size: 12px;
        }

        /* ===== FOOTER ===== */
        .footer {
            text-align: center;
            margin-top: 40px;
            font-size: 11px;
            color: #888888;
            border-top: 1px solid #cccccc;
            padding-top: 16px;
        }
        .footer span {
            font-weight: 600;
            color: #000000;
        }

        /* ===== RESPONSIVE / PRINT ===== */
        @media print {
            body { padding: 30px; }
            .section { break-inside: avoid; }
        }

        /* ===== TAMBAHAN UNTUK TABLE-LIKE ===== */
        .table {
            display: table;
            width: 100%;
        }
        .table-row {
            display: table-row;
        }
        .table-cell {
            display: table-cell;
            padding: 4px 0;
        }
    </style>
</head>
<body>

    <!-- ==================== HEADER ==================== -->
    <div class="header">
        <h1>Laporan Hasil Diagnosa</h1>
        <div class="sub">Sistem Pakar Deteksi Dini Disleksia</div>
        <div class="print-date">Dicetak : {{ now()->format('d M Y, H:i') }}</div>
    </div>

    <!-- ==================== INFORMASI ANAK ==================== -->
    <div class="section">
        <div class="section-title">Informasi Anak</div>
        <div class="info-grid">
            <div class="info-row">
                <span class="info-label">Nama Anak</span>
                <span class="info-value">{{ $riwayat->anak->nama_anak ?? '-' }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Usia</span>
                <span class="info-value">{{ $riwayat->anak->usia ?? '-' }} tahun</span>
            </div>
            <div class="info-row">
                <span class="info-label">Orang Tua / Wali</span>
                <span class="info-value">{{ $riwayat->user->name ?? '-' }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Tanggal Konsultasi</span>
                <span class="info-value">{{ $riwayat->created_at->format('d M Y, H:i') }}</span>
            </div>
        </div>
    </div>

    <!-- ==================== HASIL DIAGNOSA ==================== -->
    <div class="section">
        <div class="section-title">Hasil Diagnosa</div>
        <div class="info-grid">
            <div class="info-row">
                <span class="info-label">Diagnosa</span>
                <span class="info-value">
                    @php
                        $namaPenyakit = $riwayat->penyakit->nama_penyakit ?? $riwayat->kesimpulan ?? 'Tidak ada';
                    @endphp
                    <span class="badge badge-gray">{{ $namaPenyakit }}</span>
                </span>
            </div>
            <div class="info-row">
                <span class="info-label">Probabilitas</span>
                <span class="info-value">{{ number_format($riwayat->hasil_bayes ?? 0, 2) }}%</span>
            </div>
        </div>
    </div>

    <!-- ==================== GEJALA YANG DIPILIH ==================== -->
    <div class="section">
        <div class="section-title">Gejala anak</div>
        <ul class="gejala-list">
            @forelse($riwayat->details as $detail)
                <li>{{ $detail->gejala->nama_gejala ?? 'Gejala tidak diketahui' }}</li>
            @empty
                <li style="background:transparent; border:none; padding:0; color:#888;">Tidak ada gejala</li>
            @endforelse
        </ul>
    </div>

    <!-- ==================== SARAN TINDAKAN ==================== -->
    <div class="section">
        <div class="section-title">Saran Tindakan</div>
        <div class="solusi-box">
            {{ $riwayat->penyakit->solusi ?? 'Tidak ada saran untuk diagnosa ini' }}
        </div>
    </div>

    <!-- ==================== KETERANGAN TAMBAHAN (jika ada) ==================== -->
    @if($riwayat->keterangan)
    <div class="section">
        <div class="section-title">Keterangan Tambahan</div>
        <div class="keterangan">
            {{ $riwayat->keterangan }}
        </div>
    </div>
    @endif

    <!-- ==================== FOOTER ==================== -->
    <div class="footer">
        <span>Sistem Pakar Disleksia</span> &bull; Laporan ini dihasilkan secara otomatis &bull; Valid pada tanggal cetak
    </div>

</body>
</html>