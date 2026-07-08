<x-app-layout>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <div class="py-10 px-4 sm:px-6 lg:px-8" style="background: linear-gradient(135deg, #f6f9fc 0%, #e9f2f9 100%);">
        <div class="max-w-4xl mx-auto">
            
            <div class="bg-white rounded-3xl shadow-2xl border border-gray-100 overflow-hidden" data-aos="fade-up" data-aos-duration="800">
                
                <div class="relative bg-gradient-to-r from-indigo-600 via-blue-600 to-teal-500 px-8 py-8 text-white">
                    <div class="absolute inset-0 opacity-10">
                        <div class="absolute top-0 right-0 w-48 h-48 bg-white rounded-full -translate-y-1/2 translate-x-1/2 animate-pulse"></div>
                        <div class="absolute bottom-0 left-0 w-32 h-32 bg-teal-300 rounded-full translate-y-1/2 -translate-x-1/2 animate-pulse" style="animation-delay: 1s;"></div>
                    </div>
                    <div class="relative flex flex-col md:flex-row items-center justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <div class="w-16 h-16 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center text-3xl">
                                <i class="fas fa-stethoscope"></i>
                            </div>
                            <div>
                                <h1 class="text-3xl font-bold">Hasil Diagnosa</h1>
                                <p class="text-blue-100 text-sm mt-1">
                                    <i class="fas fa-child mr-1"></i> 
                                    {{ $konsultasi->anak->nama_anak ?? 'Anak tidak ditemukan' }}
                                </p>
                            </div>
                        </div>
                        <div class="flex-shrink-0 bg-white/20 backdrop-blur-sm px-4 py-2 rounded-full text-sm font-medium border border-white/30 flex items-center gap-2">
                            <i class="fas fa-calendar-alt"></i>
                            {{ $konsultasi->created_at->format('d M Y, H:i') }}
                        </div>
                    </div>
                </div>

                <div class="p-6 md:p-8">
                    
                    <div class="mb-8" data-aos="fade-up" data-aos-delay="100">
                        <div class="flex flex-col items-center">
                            <span class="text-sm font-semibold text-gray-500 uppercase tracking-wider flex items-center gap-2">
                                <i class="fas fa-chart-line text-indigo-500"></i> Tingkat Probabilitas
                            </span>
                            <div class="text-5xl font-black text-indigo-600 mt-2">
                                {{ number_format($konsultasi->hasil_bayes, 0) }}%
                            </div>
                            <div class="w-full max-w-md mt-4 bg-gray-200 rounded-full h-4 overflow-hidden shadow-inner">
                                <div class="h-full rounded-full transition-all duration-1000 ease-out" 
                                     style="width: {{ $konsultasi->hasil_bayes }}%; 
                                            background: linear-gradient(90deg, #4ade80, #22d3ee, #6366f1);">
                                </div>
                            </div>
                            <div class="flex justify-between w-full max-w-md text-xs text-gray-400 mt-1">
                                <span>0%</span>
                                <span>50%</span>
                                <span>100%</span>
                            </div>
                        </div>
                    </div>

                    <div class="mb-6" data-aos="fade-up" data-aos-delay="200">
                        <p class="text-center text-gray-600 text-sm font-medium mb-2 flex items-center justify-center gap-2">
                            <i class="fas fa-flag-checkered text-indigo-500"></i> Hasil Diagnosa
                        </p>
                        <div class="bg-gradient-to-r from-gray-50 to-indigo-50 p-5 rounded-2xl border border-indigo-100 text-center">
                            @php
                                $namaPenyakit = $konsultasi->penyakit->nama_penyakit ?? $konsultasi->kesimpulan ?? 'Tidak ada data';
                                $warna = 'gray';
                                if (str_contains(strtolower($namaPenyakit), 'ringan')) {
                                    $warna = 'green';
                                } elseif (str_contains(strtolower($namaPenyakit), 'sedang')) {
                                    $warna = 'amber';
                                } elseif (str_contains(strtolower($namaPenyakit), 'berat') || str_contains(strtolower($namaPenyakit), 'tinggi')) {
                                    $warna = 'red';
                                }
                            @endphp
                            <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-sm font-medium border
                                {{ $warna === 'red' ? 'bg-red-50 text-red-700 border-red-200' : '' }}
                                {{ $warna === 'amber' ? 'bg-amber-50 text-amber-700 border-amber-200' : '' }}
                                {{ $warna === 'green' ? 'bg-green-50 text-green-700 border-green-200' : '' }}
                                {{ $warna === 'gray' ? 'bg-gray-50 text-gray-600 border-gray-200' : '' }}">
                                <span class="w-2 h-2 rounded-full inline-block
                                    {{ $warna === 'red' ? 'bg-red-500' : '' }}
                                    {{ $warna === 'amber' ? 'bg-amber-500' : '' }}
                                    {{ $warna === 'green' ? 'bg-green-500' : '' }}
                                    {{ $warna === 'gray' ? 'bg-gray-400' : '' }}"></span>
                                {{ $namaPenyakit }}
                            </span>
                            @if(!$konsultasi->penyakit)
                                <p class="text-xs text-gray-400 mt-2">
                                    <i class="fas fa-info-circle"></i> Data penyakit belum terhubung, hasil berdasarkan kesimpulan otomatis.
                                </p>
                            @endif
                        </div>
                    </div>

                    @if($konsultasi->keterangan)
                    <div class="text-center text-sm text-gray-400 italic mb-6" data-aos="fade-up" data-aos-delay="250">
                        <i class="fas fa-info-circle mr-1"></i> {{ $konsultasi->keterangan }}
                    </div>
                    @endif

                    @php
                        $solusi = $konsultasi->penyakit->solusi ?? ($solusi ?? null);
                    @endphp
                    @if($solusi)
                    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200 p-6 rounded-2xl mb-8" data-aos="fade-up" data-aos-delay="300">
                        <h3 class="font-bold text-blue-900 flex items-center gap-2 mb-3">
                            <i class="fas fa-lightbulb text-yellow-500"></i> Saran Tindakan
                        </h3>
                        <p class="text-blue-800 leading-relaxed text-sm">
                            {{ $solusi }}
                        </p>
                    </div>
                    @else
                    <div class="bg-gray-50 border border-gray-200 p-6 rounded-2xl mb-8 text-center" data-aos="fade-up" data-aos-delay="300">
                        <p class="text-gray-400 text-sm">
                            <i class="fas fa-info-circle mr-1"></i> Tidak ada saran untuk diagnosa ini
                        </p>
                    </div>
                    @endif

                    @if(isset($konsultasi->details) && $konsultasi->details->count())
                    <div class="mb-8" data-aos="fade-up" data-aos-delay="350">
                        <h4 class="font-semibold text-gray-700 flex items-center gap-2 mb-3">
                            <i class="fas fa-list-ul text-indigo-500"></i> Gejala yang Dipilih
                        </h4>
                        <div class="flex flex-wrap gap-2">
                            @foreach($konsultasi->details as $detail)
                                <span class="px-4 py-2 bg-gray-100 rounded-full text-sm text-gray-700 border border-gray-200 hover:bg-indigo-50 hover:border-indigo-300 transition">
                                    {{ $detail->gejala->nama_gejala ?? 'Gejala tidak diketahui' }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <div class="mb-8" data-aos="fade-up" data-aos-delay="380">
                        <div class="bg-slate-50 border border-slate-200 rounded-2xl p-4 flex flex-col sm:flex-row items-center justify-between gap-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-cyan-50 border border-cyan-200 text-cyan-600 flex items-center justify-center text-lg shadow-sm">
                                    <i class="fas fa-calculator"></i>
                                </div>
                                <div class="text-center sm:text-left">
                                    <h5 class="text-sm font-bold text-gray-700">Analisis Perhitungan Bayes</h5>
                                    <p class="text-xs text-gray-400">Lihat rincian rumus tabel & perbandingan probabilitas penyakit</p>
                                </div>
                            </div>
                            <a href="{{ route('user.konsultasi.detail_perhitungan', $konsultasi->id) }}" 
                               class="w-full sm:w-auto px-5 py-2.5 bg-gradient-to-r from-cyan-500 to-blue-500 text-white text-xs font-bold rounded-xl shadow-md hover:from-cyan-600 hover:to-blue-600 transition flex items-center justify-center gap-2">
                                <i class="fas fa-search-plus"></i> Lihat Detail Perhitungan Sistem
                            </a>
                        </div>
                    </div>
                    
                    <div class="flex flex-col sm:flex-row gap-3" data-aos="fade-up" data-aos-delay="400">
                        <a href="{{ route('user.dashboard') }}" 
                           class="flex-1 bg-gradient-to-r from-indigo-600 to-blue-600 text-white py-4 rounded-2xl font-bold hover:from-indigo-700 hover:to-blue-700 transition shadow-lg shadow-indigo-200 text-center flex items-center justify-center gap-2">
                            <i class="fas fa-home"></i> Kembali ke Dashboard
                        </a>
                        <a href="{{ route('user.konsultasi.index') }}" 
                           class="flex-1 bg-white text-indigo-600 border-2 border-indigo-200 py-4 rounded-2xl font-bold hover:bg-indigo-50 transition text-center flex items-center justify-center gap-2">
                            <i class="fas fa-redo"></i> Diagnosa Ulang
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            AOS.init({
                duration: 800,
                once: true,
                easing: 'ease-in-out'
            });
        });
    </script>

    <style>
        .rounded-full {
            transition: width 1.5s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .shadow-2xl {
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.08);
        }
        @media (max-width: 640px) {
            .text-5xl {
                font-size: 2.5rem;
            }
        }
    </style>
</x-app-layout>