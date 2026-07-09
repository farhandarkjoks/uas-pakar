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
            font-size: 10px;
            line-height: 1.4;
            padding: 15px 20px;
            background: #ffffff;
        }
        /* === HEADER === */
        .header {
            text-align: center;
            border-bottom: 2px solid #000000;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        .header h1 {
            font-size: 16px;
            font-weight: 700;
            text-transform: uppercase;
            color: #000000;
            letter-spacing: 1px;
            margin: 0;
        }
        .header .sub {
            font-size: 11px;
            color: #444444;
            margin-top: 2px;
        }
        .header .date {
            font-size: 9px;
            color: #777777;
            margin-top: 2px;
        }
        /* === INFO ANAK === */
        .info-grid {
            width: 100%;
            margin-bottom: 15px;
            font-size: 10px;
        }
        .info-grid td {
            padding: 2px 0;
            border-bottom: 1px solid #eeeeee;
        }
        .info-grid .label {
            font-weight: 600;
            color: #000000;
            width: 15%;
        }
        .info-grid .value {
            color: #1a1a1a;
        }
        /* === SECTION TITLE === */
        .section-title {
            font-size: 12px;
            font-weight: 700;
            color: #000000;
            border-bottom: 1px solid #cccccc;
            padding-bottom: 3px;
            margin-top: 14px;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .sub-title {
            font-size: 11px;
            font-weight: 700;
            color: #1a1a1a;
            margin-top: 10px;
            margin-bottom: 5px;
            padding-left: 2px;
        }
        /* === TABEL === */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
            font-size: 9px;
        }
        .data-table th {
            background-color: #f0f0f0;
            color: #000000;
            padding: 4px 5px;
            border: 1px solid #aaaaaa;
            text-align: center;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 8px;
        }
        .data-table td {
            padding: 3px 5px;
            border: 1px solid #cccccc;
            color: #1a1a1a;
            font-size: 9px;
        }
        .data-table .text-center { text-align: center; }
        .data-table .text-right { text-align: right; }
        .data-table .font-mono { font-family: 'Courier New', monospace; font-size: 9px; }
        .data-table .bg-highlight { background-color: #f5f5f5; font-weight: 600; }
        .data-table .bg-winner { background-color: #e0e0e0; font-weight: 700; }
        /* === RUMUS BOX === */
        .rumus-box {
            background-color: #f7f7f7;
            border-left: 3px solid #000000;
            padding: 6px 10px;
            margin: 4px 0 10px 0;
            font-family: 'Courier New', monospace;
            font-size: 9px;
            color: #222222;
        }
        /* === KESIMPULAN === */
        .kesimpulan-box {
            background-color: #f7f7f7;
            border: 1px solid #aaaaaa;
            padding: 8px 12px;
            margin-top: 8px;
            border-radius: 4px;
            color: #1a1a1a;
            font-size: 10px;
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
            font-size: 8px;
            color: #888888;
            padding: 6px 0;
            border-top: 1px solid #cccccc;
            background: #ffffff;
        }
        .page-break { page-break-before: always; }
        .mt-5 { margin-top: 5px; }
        .mb-5 { margin-bottom: 5px; }
        .badge-winner {
            background-color: #000000;
            color: #ffffff;
            padding: 1px 6px;
            border-radius: 3px;
            font-size: 8px;
            font-weight: 700;
        }
        .kode-gejala {
            background-color: #e8e8e8;
            padding: 1px 6px;
            border-radius: 3px;
            font-family: 'Courier New', monospace;
            font-weight: 600;
            font-size: 9px;
        }
        /* === TABEL PERHITUNGAN EVIDENCE === */
        .evidence-table td {
            padding: 2px 4px;
        }
        .evidence-table .col-gejala { width: 15%; }
        .evidence-table .col-bobot { width: 12%; }
        .evidence-table .col-ph { width: 18%; }
        .evidence-table .col-posterior { width: 25%; }
        .evidence-table .col-kontribusi { width: 18%; }
    </style>
</head>
<body>

    <!-- ==================== HEADER ==================== -->
    <div class="header">
        <h1>Laporan Hasil Diagnosa Disleksia</h1>
        <div class="sub">Sistem Pakar Deteksi Dini – Metode Teorema Bayes</div>
        <div class="date">Dicetak : {{ now()->format('d M Y, H:i') }}</div>
    </div>

    <!-- ==================== INFORMASI ANAK ==================== -->
    <table class="info-grid">
        <tr>
            <td class="label">Nama Anak</td>
            <td class="value">: {{ $konsultasi->anak->nama_anak ?? '-' }}</td>
            <td class="label" style="width: 12%;">ID Transaksi</td>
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
    @php
        $gejalaTerpilih = $konsultasi->details->map(function($d) {
            return (object) [
                'kode' => $d->gejala->kode_gejala ?? 'G',
                'nama' => $d->gejala->nama_gejala ?? 'Tidak diketahui',
                'bobot' => $d->bobot ?? 0
            ];
        })->sortBy('kode');
    @endphp
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 12%;">Kode</th>
                <th style="width: 68%;">Nama Gejala</th>
                <th style="width: 20%;" class="text-center">Bobot (H)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($gejalaTerpilih as $g)
            <tr>
                <td class="text-center"><span class="kode-gejala">{{ $g->kode }}</span></td>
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

    <!-- ==================== 2. PERHITUNGAN TEOREMA BAYES ==================== -->
    <div class="section-title">2. Perhitungan Teorema Bayes</div>
    <div class="rumus-box">
        Rumus : P[H] = H / ΣH &nbsp;|&nbsp; Prob.Evidence = Σ (H × P[H]) &nbsp;|&nbsp; P[H|E] = (H × P[H]) / Prob.Evidence &nbsp;|&nbsp; HD = Σ (Bobot × P[H|E]) × 100%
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
            $rulesTerpilih = $rulesPenyakit->whereIn('gejala_id', $gejalaTerpilihIds)
                ->sortBy(function($rule) {
                    return $rule->gejala->kode_gejala ?? 'ZZZ';
                });
            if ($rulesTerpilih->isEmpty()) continue;

            $sigmaH = $rulesTerpilih->sum('bobot');
            if ($sigmaH == 0) continue;

            $arrayPH = [];
            $arrayEvidence = [];
            foreach ($rulesTerpilih as $rule) {
                $ph = $rule->bobot / $sigmaH;
                $arrayPH[$rule->gejala_id] = $ph;
                $arrayEvidence[] = 1 * $ph;
            }
            $probEvidence = array_sum($arrayEvidence);

            $totalHD = 0;
            $arrayPosterior = [];
            foreach ($rulesTerpilih as $rule) {
                $ph = $arrayPH[$rule->gejala_id];
                $posterior = ($probEvidence > 0) ? (1 * $ph) / $probEvidence : 0;
                $arrayPosterior[$rule->gejala_id] = $posterior;
                $totalHD += $rule->bobot * $posterior;
            }
            $persentase = round($totalHD * 100, 2);

            $hasilArray[] = [
                'penyakit' => $penyakit,
                'sigmaH' => $sigmaH,
                'probEvidence' => $probEvidence,
                'totalHD' => $totalHD,
                'persen' => $persentase,
                'rules' => $rulesTerpilih,
                'arrayPH' => $arrayPH,
                'arrayPosterior' => $arrayPosterior
            ];

            if ($persentase > $maxPersen) {
                $maxPersen = $persentase;
                $penyakitTerpilih = $penyakit;
            }
        @endphp
    @endforeach

    <!-- Tabel per penyakit dengan detail perhitungan -->
    @foreach($hasilArray as $item)
        <div class="sub-title">
            Kandidat : {{ $item['penyakit']->nama_penyakit }}
            @if($item['persen'] == $maxPersen)
                <span class="badge-winner">★ TERBESAR</span>
            @endif
        </div>
        <table class="data-table evidence-table">
            <thead>
                <tr>
                    <th class="col-gejala">Kode</th>
                    <th class="text-center">Gejala</th>
                    <th class="col-bobot text-center">Bobot (H)</th>
                    <th class="col-ph text-center">P[H] = H/ΣH</th>
                    <th class="col-posterior text-center">P[H|E]</th>
                    <th class="col-kontribusi text-center">Bobot × P[H|E]</th>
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
                        $posterior = $item['arrayPosterior'][$rule->gejala_id];
                        $kontribusi = $rule->bobot * $posterior;
                    @endphp
                    <tr>
                        <td class="text-center"><span class="kode-gejala">{{ $rule->gejala->kode_gejala ?? 'G' }}</span></td>
                        <td>{{ $rule->gejala->nama_gejala ?? '-' }}</td>
                        <td class="text-center font-mono">{{ number_format($rule->bobot, 2) }}</td>
                        <td class="text-center font-mono">{{ number_format($ph, 4) }}</td>
                        <td class="text-center font-mono">{{ number_format($posterior, 4) }}</td>
                        <td class="text-center font-mono">{{ number_format($kontribusi, 4) }}</td>
                    </tr>
                @endforeach
                <tr class="bg-highlight">
                    <td colspan="3" class="text-right font-mono">ΣH = {{ number_format($sigmaH, 2) }}</td>
                    <td colspan="2" class="text-right font-mono">Prob.Evidence = {{ number_format($probEv, 4) }}</td>
                    <td class="text-center font-mono" style="font-size:11px; font-weight:700;">
                        HD = {{ number_format($item['totalHD'] * 100, 2) }}%
                    </td>
                </tr>
            </tbody>
        </table>
    @endforeach

    <!-- ==================== 3. KESIMPULAN ==================== -->
    <div class="section-title">3. Kesimpulan</div>
    <div class="kesimpulan-box">
        @if($penyakitTerpilih)
            Berdasarkan perhitungan Teorema Bayes, anak teridentifikasi masuk ke kategori <strong>{{ $penyakitTerpilih->nama_penyakit }}</strong>
            dengan tingkat probabilitas sebesar <strong>{{ $maxPersen }}%</strong>.
        @else
            Tidak ada cukup data untuk menentukan diagnosa.
        @endif
    </div>

    <!-- ==================== 4. SARAN TINDAKAN ==================== -->
    @if(isset($konsultasi->penyakit) && $konsultasi->penyakit->solusi)
    <div class="section-title">4. Saran Tindakan</div>
    <div style="background-color: #f7f7f7; border-left: 3px solid #000; padding: 8px 14px; margin-top: 4px;">
        {{ $konsultasi->penyakit->solusi }}
    </div>
    @endif

    <!-- ==================== FOOTER ==================== -->
    <div class="footer">
        Laporan ini dihasilkan secara otomatis oleh Sistem Pakar Disleksia &bull; Universitas Cipasung
    </div>

</body>
</html>