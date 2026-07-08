<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Diagnosa - Sistem Pakar Disleksia</title>
    <style>
        /* === RESET & BASE === */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'DejaVu Sans', 'Helvetica', 'Arial', sans-serif;
            color: #1a1a1a;
            font-size: 11px;
            line-height: 1.5;
            padding: 20px 25px;
            background: #ffffff;
        }
        /* === HEADER === */
        .header {
            text-align: center;
            border-bottom: 2px solid #000000;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }
        .header h1 {
            font-size: 18px;
            font-weight: 700;
            text-transform: uppercase;
            color: #000000;
            letter-spacing: 1px;
            margin: 0;
        }
        .header .sub {
            font-size: 12px;
            color: #444444;
            margin-top: 2px;
        }
        .header .date {
            font-size: 10px;
            color: #777777;
            margin-top: 2px;
        }
        /* === INFO ANAK === */
        .info-grid {
            width: 100%;
            margin-bottom: 18px;
        }
        .info-grid td {
            padding: 3px 0;
            border-bottom: 1px solid #eeeeee;
        }
        .info-grid .label {
            font-weight: 600;
            color: #000000;
            width: 18%;
        }
        .info-grid .value {
            color: #1a1a1a;
        }
        /* === SECTION TITLE === */
        .section-title {
            font-size: 13px;
            font-weight: 700;
            color: #000000;
            border-bottom: 1px solid #cccccc;
            padding-bottom: 4px;
            margin-top: 18px;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        /* === TABEL === */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
            font-size: 10px;
        }
        .data-table th {
            background-color: #f0f0f0;
            color: #000000;
            padding: 5px 6px;
            border: 1px solid #aaaaaa;
            text-align: center;
            font-weight: 700;
            text-transform: uppercase;
        }
        .data-table td {
            padding: 4px 6px;
            border: 1px solid #cccccc;
            color: #1a1a1a;
        }
        .data-table .text-center { text-align: center; }
        .data-table .text-right { text-align: right; }
        .data-table .font-mono { font-family: 'Courier New', monospace; }
        .data-table .bg-highlight { background-color: #f5f5f5; font-weight: 600; }
        .data-table .bg-winner { background-color: #e0e0e0; font-weight: 700; }
        /* === RUMUS BOX === */
        .rumus-box {
            background-color: #f7f7f7;
            border-left: 3px solid #000000;
            padding: 8px 12px;
            margin: 6px 0 12px 0;
            font-family: 'Courier New', monospace;
            font-size: 10px;
            color: #222222;
        }
        /* === KESIMPULAN === */
        .kesimpulan-box {
            background-color: #f7f7f7;
            border: 1px solid #aaaaaa;
            padding: 10px 14px;
            margin-top: 10px;
            border-radius: 4px;
            color: #1a1a1a;
        }
        .kesimpulan-box strong {
            color: #000000;
        }
        /* === FOOTER === */
        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 9px;
            color: #888888;
            padding: 8px 0;
            border-top: 1px solid #cccccc;
            background: #ffffff;
        }
        .page-break { page-break-before: always; }
        /* === TAMBAHAN UNTUK SPACING === */
        .mt-10 { margin-top: 10px; }
        .mb-10 { margin-bottom: 10px; }
    </style>
</head>
<body>

    <!-- ==================== HEADER ==================== -->
    <div class="header">
        <h1>Laporan Hasil Diagnosa</h1>
        <div class="sub">Sistem Pakar Deteksi Dini Disleksia – Teorema Bayes</div>
        <div class="date">Dicetak : {{ now()->format('d M Y, H:i') }}</div>
    </div>

    <!-- ==================== INFORMASI ANAK ==================== -->
    <table class="info-grid">
        <tr>
            <td class="label">Nama Anak</td>
            <td class="value">: {{ $konsultasi->anak->nama_anak ?? '-' }}</td>
            <td class="label" style="width: 15%;">ID Transaksi</td>
            <td class="value">: #KNS-{{ $konsultasi->id }}</td>
        </tr>
        <tr>
            <td class="label">Usia</td>
            <td class="value">: {{ $konsultasi->anak->usia ?? '-' }} tahun</td>
            <td class="label">Orang Tua</td>
            <td class="value">: {{ $konsultasi->user->name ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Tanggal Konsultasi</td>
            <td class="value">: {{ $konsultasi->created_at->format('d M Y, H:i') }}</td>
            <td class="label">Metode</td>
            <td class="value">: Teorema Bayes</td>
        </tr>
    </table>

    <!-- ==================== 1. GEJALA YANG DIPILIH ==================== -->
    <div class="section-title">1. Gejala yang Dipilih</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 10%;">Kode</th>
                <th style="width: 70%;">Nama Gejala</th>
                <th style="width: 20%;">Bobot Pakar (H)</th>
            </tr>
        </thead>
        <tbody>
            @php
                $gejalaTerpilih = $konsultasi->details->map(function($d) {
                    return (object) [
                        'kode' => $d->gejala->kode_gejala ?? 'G',
                        'nama' => $d->gejala->nama_gejala ?? 'Tidak diketahui',
                        'bobot' => $d->bobot ?? 0
                    ];
                });
            @endphp
            @forelse($gejalaTerpilih as $g)
            <tr>
                <td class="text-center">{{ $g->kode }}</td>
                <td>{{ $g->nama }}</td>
                <td class="text-center font-mono">{{ number_format($g->bobot, 2) }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="3" class="text-center" style="color: #888;">Tidak ada gejala yang dipilih</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <!-- ==================== 2. PERHITUNGAN BAYES PER PENYAKIT ==================== -->
    <div class="section-title">2. Perhitungan Teorema Bayes</div>
    <div class="rumus-box">
        Rumus : P[H] = H / ΣH &nbsp;|&nbsp; Prob.Evidence = Σ (E × P[H]) &nbsp;|&nbsp; P[H|E] = (E × P[H]) / Prob.Evidence &nbsp;|&nbsp; HD = Σ (Bobot × P[H|E]) × 100%
    </div>

    @php
        $allRules = \App\Models\Rule::with('gejala')->get();
        $daftarPenyakit = \App\Models\Penyakit::all();
        $gejalaTerpilihIds = $konsultasi->details->pluck('gejala_id')->toArray();
        $hasilArray = [];
        $maxPersen = 0;
        $penyakitTerpilih = null;
    @endphp

    @foreach($daftarPenyakit as $penyakit)
        @php
            $pId = $penyakit->id;
            $rulesPenyakit = $allRules->where('penyakit_id', $pId);
            $rulesTerpilih = $rulesPenyakit->whereIn('gejala_id', $gejalaTerpilihIds);
            if ($rulesTerpilih->isEmpty()) continue;

            // Hitung ΣH
            $sigmaH = $rulesTerpilih->sum('bobot');
            if ($sigmaH == 0) continue;

            // Hitung P[H] dan Evidence
            $arrayPH = [];
            $arrayEvidence = [];
            foreach ($rulesTerpilih as $rule) {
                $ph = $rule->bobot / $sigmaH;
                $arrayPH[$rule->gejala_id] = $ph;
                // E = 1 (karena gejala dipilih)
                $arrayEvidence[] = 1 * $ph;
            }
            $probEvidence = array_sum($arrayEvidence);

            // Hitung Posterior dan HD
            $totalHD = 0;
            foreach ($rulesTerpilih as $rule) {
                $ph = $arrayPH[$rule->gejala_id];
                $posterior = (1 * $ph) / $probEvidence;
                $totalHD += $rule->bobot * $posterior;
            }
            $persentase = round($totalHD * 100, 2);

            // Simpan untuk ditampilkan
            $hasilArray[] = [
                'penyakit' => $penyakit,
                'sigmaH' => $sigmaH,
                'probEvidence' => $probEvidence,
                'totalHD' => $totalHD,
                'persen' => $persentase,
                'rules' => $rulesTerpilih,
                'arrayPH' => $arrayPH
            ];

            // Cari nilai tertinggi
            if ($persentase > $maxPersen) {
                $maxPersen = $persentase;
                $penyakitTerpilih = $penyakit;
            }
        @endphp
    @endforeach

    <!-- Tabel per penyakit -->
    @foreach($hasilArray as $item)
        <div style="margin-top: 12px; font-weight: 700; color: #000; border-bottom: 1px dashed #aaa; padding-bottom: 3px;">
            Kandidat : {{ $item['penyakit']->nama_penyakit }}
        </div>
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 25%;">Gejala</th>
                    <th style="width: 15%;" class="text-center">Bobot (H)</th>
                    <th style="width: 20%;" class="text-center">P[H] = H/ΣH</th>
                    <th style="width: 20%;" class="text-center">P[H|E]</th>
                    <th style="width: 20%;" class="text-center">Bobot × P[H|E]</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $sigmaH = $item['sigmaH'];
                    $probEv = $item['probEvidence'];
                @endphp
                @foreach($item['rules'] as $rule)
                    @php
                        $ph = $item['arrayPH'][$rule->gejala_id];
                        $posterior = (1 * $ph) / $probEv;
                        $kontribusi = $rule->bobot * $posterior;
                    @endphp
                    <tr>
                        <td>{{ $rule->gejala->nama_gejala ?? '-' }}</td>
                        <td class="text-center font-mono">{{ number_format($rule->bobot, 2) }}</td>
                        <td class="text-center font-mono">{{ number_format($ph, 4) }}</td>
                        <td class="text-center font-mono">{{ number_format($posterior, 4) }}</td>
                        <td class="text-center font-mono">{{ number_format($kontribusi, 4) }}</td>
                    </tr>
                @endforeach
                <tr class="bg-highlight">
                    <td colspan="2" class="text-right">ΣH = {{ number_format($sigmaH, 2) }}</td>
                    <td colspan="2" class="text-right">Prob.Evidence = {{ number_format($probEv, 4) }}</td>
                    <td class="text-center font-mono" style="font-size:12px; color:#000;">
                        HD = {{ number_format($item['totalHD'] * 100, 2) }}%
                    </td>
                </tr>
            </tbody>
        </table>
    @endforeach

    <!-- ==================== 3. RANGKUMAN KESIMPULAN ==================== -->
    <div class="section-title">3. Kesimpulan</div>
    <div class="kesimpulan-box">
        @if($penyakitTerpilih)
            Berdasarkan perhitungan Teorema Bayes, anak teridentifikasi masuk ke kategori <strong>{{ $penyakitTerpilih->nama_penyakit }}</strong>
            dengan tingkat probabilitas sebesar <strong>{{ $maxPersen }}%</strong>.
        @else
            Tidak ada cukup data untuk menentukan diagnosa.
        @endif
    </div>

    @if(isset($konsultasi->penyakit) && $konsultasi->penyakit->solusi)
    <div class="section-title">4. Saran Tindakan</div>
    <div style="background-color: #f7f7f7; border-left: 3px solid #000; padding: 8px 14px; margin-top: 6px;">
        {{ $konsultasi->penyakit->solusi }}
    </div>
    @endif

    <!-- ==================== FOOTER ==================== -->
    <div class="footer">
        Laporan ini dihasilkan secara otomatis oleh Sistem Pakar Disleksia &bull; Universitas Cipasung
    </div>

</body>
</html>