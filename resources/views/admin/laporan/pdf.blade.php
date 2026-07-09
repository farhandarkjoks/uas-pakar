<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Sistem Pakar Disleksia</title>
    <style>
        @page {
            margin: 2cm;
            size: A4;
        }
        
        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            line-height: 1.5;
            color: #4a5568;
            margin: 0;
            padding: 0;
        }
        
        /* Header */
        .header {
            background: #1e3a5f;
            color: white;
            padding: 25px;
            margin-bottom: 25px;
        }
        
        .header h1 {
            font-size: 22px;
            margin: 0 0 8px 0;
            text-align: center;
            font-weight: bold;
        }
        
        .header .subtitle {
            text-align: center;
            font-size: 12px;
            margin-bottom: 15px;
            opacity: 0.9;
        }
        
        .header-meta {
            display: table;
            width: 100%;
            border-top: 1px solid rgba(255,255,255,0.3);
            padding-top: 12px;
        }
        
        .header-meta div {
            display: table-cell;
            width: 50%;
            font-size: 10px;
        }
        
        .header-meta div:last-child {
            text-align: right;
        }
        
        /* Section */
        .section {
            margin-bottom: 25px;
        }
        
        .section-title {
            font-size: 14px;
            font-weight: bold;
            color: #1e3a5f;
            border-bottom: 2px solid #1e3a5f;
            padding-bottom: 6px;
            margin-bottom: 15px;
        }
        
        /* Stats Grid */
        .stats-grid {
            display: table;
            width: 100%;
            table-layout: fixed;
            margin-bottom: 20px;
        }
        
        .stat-card {
            display: table-cell;
            width: 33.33%;
            border: 1px solid #cbd5e0;
            padding: 18px;
            text-align: center;
            background: #f7fafc;
        }
        
        .stat-card + .stat-card {
            border-left: none;
        }
        
        .stat-number {
            font-size: 32px;
            font-weight: bold;
            color: #1e3a5f;
            margin-bottom: 5px;
        }
        
        .stat-label {
            font-size: 10px;
            color: #718096;
            text-transform: uppercase;
            font-weight: 600;
            letter-spacing: 0.5px;
        }
        
        .stat-desc {
            font-size: 9px;
            color: #a0aec0;
            margin-top: 5px;
        }
        
        /* Distribution */
        .dist-grid {
            display: table;
            width: 100%;
            table-layout: fixed;
        }
        
        .dist-card {
            display: table-cell;
            width: 25%;
            border: 1px solid #cbd5e0;
            padding: 15px;
            text-align: center;
            background: white;
        }
        
        .dist-card + .dist-card {
            border-left: none;
        }
        
        .dist-label {
            font-size: 10px;
            font-weight: 600;
            color: #4a5568;
            margin-bottom: 8px;
        }
        
        .dist-number {
            font-size: 24px;
            font-weight: bold;
            color: #1e3a5f;
            margin: 8px 0;
        }
        
        .dist-percent {
            font-size: 12px;
            font-weight: bold;
            color: #718096;
            margin-bottom: 10px;
        }
        
        .progress-bg {
            background: #e2e8f0;
            height: 6px;
            border-radius: 3px;
            overflow: hidden;
        }
        
        .progress-fill {
            height: 100%;
            background: #1e3a5f;
            border-radius: 3px;
        }
        
        /* Table */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9px;
        }
        
        .data-table thead {
            background: #1e3a5f;
            color: white;
        }
        
        .data-table th {
            padding: 10px 8px;
            text-align: left;
            font-weight: 600;
            font-size: 9px;
            text-transform: uppercase;
        }
        
        .data-table td {
            padding: 8px;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .data-table tbody tr:nth-child(even) {
            background: #f7fafc;
        }
        
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 8px;
            font-size: 8px;
            font-weight: 600;
            background: #1e3a5f;
            color: white;
        }
        
        /* Summary Box */
        .summary-box {
            background: #f7fafc;
            border: 1px solid #cbd5e0;
            padding: 15px;
            margin-top: 20px;
        }
        
        .summary-box h3 {
            font-size: 11px;
            color: #1e3a5f;
            margin: 0 0 10px 0;
            font-weight: bold;
        }
        
        .summary-box p {
            font-size: 9px;
            color: #4a5568;
            margin: 5px 0;
            line-height: 1.6;
        }
        
        /* Info Section */
        .info-section {
            background: #f7fafc;
            border-left: 3px solid #1e3a5f;
            padding: 12px 15px;
            margin-top: 20px;
        }
        
        .info-section h3 {
            font-size: 11px;
            color: #1e3a5f;
            margin: 0 0 8px 0;
            font-weight: bold;
        }
        
        .info-section ul {
            margin: 0;
            padding-left: 18px;
        }
        
        .info-section li {
            font-size: 9px;
            color: #4a5568;
            margin-bottom: 5px;
            line-height: 1.5;
        }
        
        /* Footer */
        .footer {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 2px solid #1e3a5f;
            text-align: center;
        }
        
        .footer-brand {
            font-size: 11px;
            font-weight: bold;
            color: #1e3a5f;
            margin-bottom: 5px;
        }
        
        .footer-text {
            font-size: 9px;
            color: #718096;
        }
        
        /* Utility */
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
        .mb-2 { margin-bottom: 10px; }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>LAPORAN SISTEM PAKAR</h1>
        <div class="subtitle">Deteksi Dini Disleksia pada Anak</div>
        <div class="header-meta">
            <div>
                <strong>Periode Laporan:</strong> {{ now()->format('d F Y') }}<br>
                <strong>Total Data:</strong> {{ $totalKonsultasi }} konsultasi
            </div>
            <div>
                <strong>Dicetak:</strong> {{ now()->format('d M Y, H:i') }} WIB<br>
                <strong>Oleh:</strong> Administrator Sistem
            </div>
        </div>
    </div>

    <!-- Ringkasan Data -->
    <div class="section">
        <div class="section-title">I. RINGKASAN DATA SISTEM</div>
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number">{{ $totalUser }}</div>
                <div class="stat-label">Total User</div>
                <div class="stat-desc">Pengguna terdaftar dalam sistem</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">{{ $totalAnak }}</div>
                <div class="stat-label">Total Anak</div>
                <div class="stat-desc">Data pasien anak yang terdaftar</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">{{ $totalKonsultasi }}</div>
                <div class="stat-label">Total Konsultasi</div>
                <div class="stat-desc">Riwayat deteksi dini dilakukan</div>
            </div>
        </div>
    </div>

    <!-- Distribusi Hasil -->
    <div class="section">
        <div class="section-title">II. DISTRIBUSI HASIL DIAGNOSA</div>
        <div class="dist-grid">
            <div class="dist-card">
                <div class="dist-label">Risiko Rendah</div>
                <div class="dist-number">{{ $distribusi['rendah'] }}</div>
                <div class="dist-percent">{{ round(($distribusi['rendah'] / max($totalKonsultasi,1)) * 100, 1) }}%</div>
                <div class="progress-bg">
                    <div class="progress-fill" style="width: {{ round(($distribusi['rendah'] / max($totalKonsultasi,1)) * 100, 1) }}%"></div>
                </div>
            </div>
            <div class="dist-card">
                <div class="dist-label">Risiko Sedang</div>
                <div class="dist-number">{{ $distribusi['sedang'] }}</div>
                <div class="dist-percent">{{ round(($distribusi['sedang'] / max($totalKonsultasi,1)) * 100, 1) }}%</div>
                <div class="progress-bg">
                    <div class="progress-fill" style="width: {{ round(($distribusi['sedang'] / max($totalKonsultasi,1)) * 100, 1) }}%"></div>
                </div>
            </div>
            <div class="dist-card">
                <div class="dist-label">Risiko Tinggi</div>
                <div class="dist-number">{{ $distribusi['tinggi'] }}</div>
                <div class="dist-percent">{{ round(($distribusi['tinggi'] / max($totalKonsultasi,1)) * 100, 1) }}%</div>
                <div class="progress-bg">
                    <div class="progress-fill" style="width: {{ round(($distribusi['tinggi'] / max($totalKonsultasi,1)) * 100, 1) }}%"></div>
                </div>
            </div>
            <div class="dist-card">
                <div class="dist-label">Lainnya</div>
                <div class="dist-number">{{ $distribusi['lainnya'] }}</div>
                <div class="dist-percent">{{ round(($distribusi['lainnya'] / max($totalKonsultasi,1)) * 100, 1) }}%</div>
                <div class="progress-bg">
                    <div class="progress-fill" style="width: {{ round(($distribusi['lainnya'] / max($totalKonsultasi,1)) * 100, 1) }}%"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- 10 Konsultasi Terbaru -->
    <div class="section">
        <div class="section-title">III. 10 KONSULTASI TERBARU</div>
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 5%">No</th>
                    <th style="width: 20%">User</th>
                    <th style="width: 15%">Nama Anak</th>
                    <th style="width: 25%">Hasil Diagnosa</th>
                    <th style="width: 15%">Probabilitas</th>
                    <th style="width: 20%">Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($konsultasiTerbaru as $k)
                    @php
                        $namaPenyakit = $k->penyakit->nama_penyakit ?? $k->kesimpulan ?? '-';
                    @endphp
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $k->anak->user->name ?? '-' }}</td>
                        <td>{{ $k->anak->nama_anak ?? '-' }}</td>
                        <td><span class="badge">{{ $namaPenyakit }}</span></td>
                        <td class="text-center font-bold">{{ number_format($k->hasil_bayes ?? 0, 0) }}%</td>
                        <td>{{ $k->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Analisis & Kesimpulan -->
    <div class="section">
        <div class="section-title">IV. ANALISIS DAN KESIMPULAN</div>
        <div class="summary-box">
            <h3>Analisis Data</h3>
            <p>
                <strong>Dari total {{ $totalKonsultasi }} konsultasi yang telah dilakukan:</strong>
            </p>
            <p>
                • Sebanyak {{ round(($distribusi['rendah'] / max($totalKonsultasi,1)) * 100, 1) }}% menunjukkan risiko disleksia rendah<br>
                • Sebanyak {{ round(($distribusi['sedang'] / max($totalKonsultasi,1)) * 100, 1) }}% menunjukkan risiko disleksia sedang<br>
                • Sebanyak {{ round(($distribusi['tinggi'] / max($totalKonsultasi,1)) * 100, 1) }}% menunjukkan risiko disleksia tinggi
            </p>
            <p>
                <strong>Rata-rata probabilitas:</strong> 
                @php
                    $avgProb = $totalKonsultasi > 0 ? 
                        $konsultasiTerbaru->avg('hasil_bayes') : 0;
                @endphp
                {{ number_format($avgProb, 1) }}%
            </p>
        </div>
    </div>

    <!-- Informasi Sistem -->
    <div class="info-section">
        <h3>Informasi Sistem</h3>
        <ul>
            <li>Sistem ini menggunakan metode Teorema Bayes untuk analisis probabilitas deteksi dini disleksia</li>
            <li>Data dikumpulkan dari hasil konsultasi dengan gejala-gejala yang dipilih oleh orang tua/guru</li>
            <li>Hasil diagnosa bersifat screening awal dan bukan diagnosis medis final</li>
            <li>Untuk diagnosis yang akurat, disarankan konsultasi langsung dengan profesional (psikolog/psikiater anak)</li>
            <li>Sistem ini bertujuan membantu deteksi dini agar intervensi dapat dilakukan sedini mungkin</li>
        </ul>
    </div>

    <!-- Footer -->
    <div class="footer">
        <div class="footer-brand">Sistem Pakar Deteksi Dini Disleksia</div>
        <div class="footer-text">
            Laporan ini digenerate secara otomatis pada {{ now()->format('d F Y, H:i:s') }} WIB<br>
            Dokumen ini bersifat rahasia dan hanya untuk keperluan internal
        </div>
    </div>
</body>
</html>