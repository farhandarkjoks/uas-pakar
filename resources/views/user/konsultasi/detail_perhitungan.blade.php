<x-app-layout>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js"></script>

    <div class="py-10 px-4 sm:px-6 lg:px-8" style="background: linear-gradient(135deg, #f6f9fc 0%, #e9f2f9 100%);">
        <div class="max-w-6xl mx-auto">
            
            <div class="bg-white rounded-3xl shadow-2xl border border-gray-100 overflow-hidden" data-aos="fade-up" data-aos-duration="800">
                <div class="relative bg-gradient-to-r from-cyan-600 via-blue-600 to-indigo-600 px-8 py-8 text-white">
                    <div class="relative flex flex-col md:flex-row items-center justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <div class="w-14 h-14 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center text-2xl">
                                <i class="fas fa-calculator"></i>
                            </div>
                            <div>
                                <h1 class="text-2xl font-bold">Rincian Perhitungan Teorema Bayes</h1>
                                <p class="text-blue-100 text-xs mt-1">Nama Anak: {{ $konsultasi->anak->nama_anak ?? 'Anak' }} | ID: #KNS-{{ $konsultasi->id }}</p>
                            </div>
                        </div>
                        <a href="{{ route('user.konsultasi.hasil', $konsultasi->id) }}" class="bg-white/20 hover:bg-white/30 text-white px-4 py-2 rounded-xl text-xs font-medium transition flex items-center gap-2">
                            <i class="fas fa-arrow-left"></i> Kembali ke Hasil
                        </a>
                    </div>
                </div>

                <div class="p-6 md:p-8 space-y-8">
                    
                    <!-- ==================== LANGKAH I ==================== -->
                    <div>
                        <h3 class="text-lg font-bold text-gray-800 mb-2 flex items-center gap-2">
                            <span class="w-1.5 h-5 bg-blue-600 rounded-full inline-block"></span>
                            1. Langkah I: Mencari Nilai Probabilitas Masing-masing Gejala P[H]
                        </h3>
                        <p class="text-xs text-gray-500 mb-4 bg-blue-50 border border-blue-100 rounded-xl p-3 leading-relaxed font-mono">
                            Rumus: $$P[H] = \frac{H}{\sum H}$$
                            <span class="block text-gray-400 text-[10px] mt-1">*Catatan: Ketika dijumlahkan semua total P[H] pada penyakit harus bernilai = 1 atau 0.99</span>
                        </p>

                        @foreach($daftarPenyakit as $penyakit)
                            @php
                                $rulesCocok = $allRules->where('penyakit_id', $penyakit->id)->whereIn('gejala_id', $gejalaTerpilihIds);
                            @endphp
                            
                            @if(!$rulesCocok->isEmpty())
                                <div class="mt-4 mb-2 font-bold text-sm text-cyan-700 flex items-center gap-2">
                                    <i class="fas fa-folder-open"></i> Analisis Kategori Penyakit: {{ $penyakit->nama_penyakit }}
                                </div>
                                <div class="overflow-x-auto border border-gray-200 rounded-2xl mb-6">
                                    <table class="w-full text-sm text-left text-gray-500">
                                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b border-gray-200">
                                            <tr>
                                                <th class="px-6 py-3">Kode & Nama Gejala Terpilih</th>
                                                <th class="px-6 py-3 text-center">Nilai Bobot Aturan (H)</th>
                                                <th class="px-6 py-3 text-center">Substitusi (\(H / \sum H\))</th>
                                                <th class="px-6 py-3 text-center">Hasil P[H]</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-200 bg-white">
                                            @php $sigmaH = $rulesCocok->sum('bobot'); @endphp
                                            @foreach($rulesCocok as $rule)
                                                @php $hasilPH = $rule->bobot / ($sigmaH ?: 1); @endphp
                                                <tr>
                                                    <td class="px-6 py-4 font-medium text-gray-900">
                                                        <span class="bg-blue-100 text-blue-800 text-xs px-2 py-0.5 rounded font-mono mr-1">
                                                            {{ $rule->gejala->kode_gejala ?? 'G' }}
                                                        </span>
                                                        {{ $rule->gejala->nama_gejala ?? '-' }}
                                                    </td>
                                                    <td class="px-6 py-4 text-center font-mono text-gray-700">{{ number_format($rule->bobot, 2) }}</td>
                                                    <td class="px-6 py-4 text-center font-mono text-xs text-gray-400">{{ number_format($rule->bobot, 2) }} / {{ number_format($sigmaH, 2) }}</td>
                                                    <td class="px-6 py-4 text-center font-mono bg-cyan-50/50 text-cyan-700 font-bold">{{ number_format($hasilPH, 4) }}</td>
                                                </tr>
                                            @endforeach
                                            <tr class="bg-gray-50/80 font-bold border-t border-gray-200 text-gray-800">
                                                <td class="px-6 py-3 text-right">Total Akumulasi (\(\sum H\)) =</td>
                                                <td class="px-6 py-3 text-center font-mono text-blue-600">{{ number_format($sigmaH, 2) }}</td>
                                                <td class="px-6 py-3 text-right">Total \(\sum P[H]\) =</td>
                                                <td class="px-6 py-3 text-center font-mono text-cyan-600">1.0000</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        @endforeach
                    </div>

                    <!-- ==================== LANGKAH II & III ==================== -->
                    <div>
                        <h3 class="text-lg font-bold text-gray-800 mb-2 flex items-center gap-2">
                            <span class="w-1.5 h-5 bg-blue-600 rounded-full inline-block"></span>
                            2. Langkah II & III: Penghitungan Evidence dan Hasil Diagnosa Akhir
                        </h3>
                        <div class="text-xs text-gray-500 mb-4 bg-slate-50 border border-slate-200 rounded-xl p-3 space-y-1 font-mono">
                            <p>&bull; \(\text{Probabilitas Evidence} = \sum [P(E|H) \times P(H)]\)</p>
                            <p>&bull; \(\text{Posterior P(H|E)} = \dfrac{P(E|H) \times P(H)}{\text{Probabilitas Evidence}}\)</p>
                            <p>&bull; \(\text{Hasil Diagnosa Akhir} = \sum [\text{Bobot} \times \text{Posterior P(H|E)}] \times 100\%\)</p>
                        </div>
                        
                        @foreach($daftarPenyakit as $penyakit)
                            @php
                                $rulesCocok = $allRules->where('penyakit_id', $penyakit->id)->whereIn('gejala_id', $gejalaTerpilihIds);
                            @endphp
                            
                            @if(!$rulesCocok->isEmpty())
                                @php
                                    $sigmaH = $rulesCocok->sum('bobot');
                                    $arrayPH = [];
                                    foreach ($rulesCocok as $rule) {
                                        $arrayPH[$rule->gejala_id] = $rule->bobot / ($sigmaH ?: 1);
                                    }
                                    $probEvidence = 0;
                                    foreach ($rulesCocok as $rule) {
                                        $probEvidence += $rule->bobot * $arrayPH[$rule->gejala_id];
                                    }
                                    $totalHasilDiagnosa = 0;
                                    $arrayPosterior = [];
                                    foreach ($rulesCocok as $rule) {
                                        $posterior = ($probEvidence > 0) ? ($rule->bobot * $arrayPH[$rule->gejala_id]) / $probEvidence : 0;
                                        $arrayPosterior[$rule->gejala_id] = $posterior;
                                        $totalHasilDiagnosa += $rule->bobot * $posterior;
                                    }
                                    $persen = round($totalHasilDiagnosa * 100, 2);
                                    $isWinner = ($persen == $nilaiTertinggi && $penyakit->nama_penyakit === $penyakitTerbesar);
                                @endphp

                                <div class="mt-6 mb-2 font-bold text-sm text-cyan-700 flex items-center gap-2">
                                    <i class="fas fa-calculator"></i> Perhitungan untuk: {{ $penyakit->nama_penyakit }}
                                    @if($isWinner)
                                        <span class="bg-emerald-100 text-emerald-800 text-[10px] font-bold px-2 py-0.5 rounded-md border border-emerald-200 flex items-center gap-1">
                                            ⭐ Terbesar
                                        </span>
                                    @endif
                                </div>

                                <div class="overflow-x-auto border border-gray-200 rounded-2xl mb-6">
                                    <table class="w-full text-sm text-left text-gray-500">
                                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b border-gray-200">
                                            <tr>
                                                <th class="px-6 py-3">Kode Gejala</th>
                                                <th class="px-6 py-3 text-center">Bobot (H)</th>
                                                <th class="px-6 py-3 text-center">P[H] = H / ΣH</th>
                                                <th class="px-6 py-3 text-center">P[H|E] = (H × P[H]) / Prob.Evidence</th>
                                                <th class="px-6 py-3 text-center">Bobot × P[H|E]</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-200 bg-white">
                                            @foreach($rulesCocok as $rule)
                                                @php
                                                    $ph = $arrayPH[$rule->gejala_id];
                                                    $posterior = $arrayPosterior[$rule->gejala_id];
                                                    $kontribusi = $rule->bobot * $posterior;
                                                @endphp
                                                <tr>
                                                    <td class="px-6 py-4 font-medium text-gray-900">
                                                        <span class="bg-blue-100 text-blue-800 text-xs px-2 py-0.5 rounded font-mono">
                                                            {{ $rule->gejala->kode_gejala ?? 'G' }}
                                                        </span>
                                                    </td>
                                                    <td class="px-6 py-4 text-center font-mono text-gray-700">{{ number_format($rule->bobot, 2) }}</td>
                                                    <td class="px-6 py-4 text-center font-mono">{{ number_format($ph, 4) }}</td>
                                                    <td class="px-6 py-4 text-center font-mono bg-cyan-50/50 text-cyan-700 font-semibold">{{ number_format($posterior, 4) }}</td>
                                                    <td class="px-6 py-4 text-center font-mono bg-indigo-50/50 text-indigo-700 font-semibold">{{ number_format($kontribusi, 4) }}</td>
                                                </tr>
                                            @endforeach
                                            <tr class="bg-gray-50/80 font-bold border-t border-gray-200 text-gray-800">
                                                <td class="px-6 py-3 text-right" colspan="2">
                                                    Probabilitas Evidence = {{ number_format($probEvidence, 4) }}
                                                </td>
                                                <td class="px-6 py-3 text-right" colspan="2">
                                                    Total Hasil Diagnosa (HD) = {{ number_format($totalHasilDiagnosa, 4) }}
                                                </td>
                                                <td class="px-6 py-3 text-center font-mono text-base text-emerald-600">
                                                    {{ $persen }}%
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        @endforeach
                    </div>

                    <!-- ==================== KESIMPULAN ==================== -->
                    <div class="bg-gradient-to-r from-emerald-50 to-green-50 border border-emerald-200 rounded-2xl p-5">
                        <h4 class="text-emerald-900 font-bold text-sm flex items-center gap-2 mb-1">
                            <i class="fas fa-graduation-cap text-emerald-500"></i> Kesimpulan Verifikasi Akademik Kampus
                        </h4>
                        <p class="text-emerald-800 text-sm leading-relaxed">
                            Berdasarkan perhitungan Teorema Bayes Bersyarat (Modul Pertemuan 10) di atas, indikasi kecocokan tertinggi mengarah pada klasifikasi 
                            <strong class="underline font-semibold">{{ $penyakitTerbesar }}</strong> dengan bobot tingkat keandalan sebesar <strong>{{ $nilaiTertinggi }}%</strong>.
                        </p>
                    </div>

                    <div class="pt-4 border-t border-gray-100 flex flex-wrap gap-3 justify-end">
                        <a href="{{ route('user.konsultasi.pdf', $konsultasi->id) }}" class="inline-flex items-center gap-2 bg-rose-600 hover:bg-rose-700 text-white font-bold px-6 py-3 rounded-xl text-sm shadow-md transition">
                            <i class="fas fa-file-pdf"></i> Unduh Berkas Hasil Cetak (PDF)
                        </a>
                        <a href="{{ route('user.konsultasi.hasil', $konsultasi->id) }}" class="inline-flex items-center gap-2 bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold px-6 py-3 rounded-xl text-sm transition">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>

                </div>
            </div>
            
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            AOS.init({ duration: 800, once: true });
        });
    </script>
</x-app-layout>