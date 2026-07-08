<x-app-layout>
    <!-- ====== CDN ====== -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <div class="py-8 px-4 sm:px-6 lg:px-8" style="background: linear-gradient(135deg, #f6f9fc 0%, #e9f2f9 100%);">
        <div class="max-w-7xl mx-auto">
            
            <!-- ====== HERO / GREETING ====== -->
            <div class="relative overflow-hidden bg-gradient-to-r from-indigo-600 via-blue-600 to-teal-500 rounded-3xl shadow-2xl p-8 mb-10" data-aos="fade-down" data-aos-duration="800">
                <div class="absolute inset-0 opacity-10">
                    <div class="absolute top-0 right-0 w-64 h-64 bg-white rounded-full -translate-y-1/2 translate-x-1/2 animate-pulse"></div>
                    <div class="absolute bottom-0 left-0 w-48 h-48 bg-teal-300 rounded-full translate-y-1/2 -translate-x-1/2 animate-pulse" style="animation-delay: 1s;"></div>
                </div>
                <!-- Karakter Bayi Animasi -->
                <div class="absolute right-6 top-1/2 -translate-y-1/2 hidden lg:block">
                    <div class="text-8xl animate-bounce-slow">
                        <i class="fas fa-baby"></i>
                    </div>
                </div>
                <div class="relative flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
                    <div>
                        <div class="flex items-center gap-3">
                            <span class="text-4xl animate-wave">👋</span>
                            <h1 class="text-3xl font-bold text-white">
                                Selamat Datang, {{ Auth::user()->name }}!
                            </h1>
                        </div>
                        <p class="text-blue-100 mt-2 text-sm md:text-base max-w-xl">
                            Deteksi dini disleksia secara mandiri dan dapatkan rekomendasi penanganan terbaik.
                        </p>
                    </div>
                    <a href="{{ route('user.konsultasi.index') }}" 
                       class="inline-flex items-center gap-2 bg-white text-indigo-700 px-6 py-3 rounded-xl font-bold hover:bg-indigo-50 transition-all duration-300 shadow-lg hover:shadow-xl hover:-translate-y-1 group">
                        <i class="fas fa-rocket mr-1 group-hover:animate-pulse"></i>
                        Mulai Konsultasi
                        <i class="fas fa-arrow-right transition-transform duration-300 group-hover:translate-x-1"></i>
                    </a>
                </div>
            </div>

            <!-- ====== STATISTIK CARD ====== -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-10" data-aos="fade-up" data-aos-delay="100">
                <div class="bg-white rounded-2xl shadow-md p-6 flex items-center gap-5 border-l-4 border-indigo-500 hover:shadow-xl transition-all duration-300 hover:-translate-y-1 group">
                    <div class="w-14 h-14 bg-indigo-100 rounded-2xl flex items-center justify-center text-indigo-600 text-3xl group-hover:scale-110 transition-transform">
                        <i class="fas fa-notes-medical"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-400 font-medium uppercase tracking-wider">Total Konsultasi</p>
                        <p class="text-3xl font-extrabold text-gray-800">{{ $totalKonsultasi }}</p>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-md p-6 flex items-center gap-5 border-l-4 border-emerald-500 hover:shadow-xl transition-all duration-300 hover:-translate-y-1 group">
                    <div class="w-14 h-14 bg-emerald-100 rounded-2xl flex items-center justify-center text-emerald-600 text-3xl group-hover:scale-110 transition-transform">
                        <i class="fas fa-child"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-400 font-medium uppercase tracking-wider">Total Anak</p>
                        <p class="text-3xl font-extrabold text-gray-800">{{ $totalAnak }}</p>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-md p-6 flex items-center gap-5 border-l-4 border-amber-500 hover:shadow-xl transition-all duration-300 hover:-translate-y-1 group">
                    <div class="w-14 h-14 bg-amber-100 rounded-2xl flex items-center justify-center text-amber-600 text-3xl group-hover:scale-110 transition-transform">
                        <i class="fas fa-brain"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-400 font-medium uppercase tracking-wider">Skor Terakhir</p>
                        <p class="text-3xl font-extrabold text-gray-800">
                            @if(isset($riwayatTerakhir) && $riwayatTerakhir)
                                {{ number_format((float)($riwayatTerakhir->hasil_bayes ?? 0), 0) }}%
                            @else
                                -
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            <!-- ====== RIWAYAT TERAKHIR ====== -->
            <div class="bg-white rounded-3xl shadow-lg overflow-hidden mb-10 border border-gray-100" data-aos="fade-up" data-aos-delay="200">
                <div class="px-6 py-5 border-b border-gray-100 flex flex-wrap items-center justify-between gap-3 bg-gray-50/50">
                    <div class="flex items-center gap-3">
                        <i class="fas fa-history text-2xl text-indigo-500"></i>
                        <h2 class="text-xl font-bold text-gray-800">Riwayat Diagnosa Terakhir</h2>
                    </div>
                    <a href="{{ route('user.konsultasi.index') }}" class="text-sm text-indigo-600 hover:text-indigo-800 font-medium hover:underline flex items-center gap-1">
                        Lihat Semua <i class="fas fa-arrow-right text-xs"></i>
                    </a>
                </div>

                <div class="p-6">
                    @if(isset($riwayatTerakhir) && $riwayatTerakhir)
                        <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-4 p-5 bg-gradient-to-r from-indigo-50 to-blue-50 rounded-2xl border border-indigo-100">
                            <div class="flex items-center gap-4">
                                <div class="w-16 h-16 rounded-full bg-indigo-200 flex items-center justify-center text-indigo-700 font-bold text-2xl shadow-inner">
                                    {{ Str::upper(Str::substr($riwayatTerakhir->anak->nama_anak ?? '?', 0, 1)) }}
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-800 text-lg">{{ $riwayatTerakhir->anak->nama_anak ?? 'Nama tidak ditemukan' }}</p>
                                    <p class="text-sm text-gray-500">
                                        <i class="far fa-calendar-alt mr-1"></i> {{ $riwayatTerakhir->created_at->format('d M Y, H:i') }}
                                    </p>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 flex-wrap">
                                <span class="px-4 py-2 rounded-full font-bold text-sm shadow-sm
                                    @php
                                        $hasil = $riwayatTerakhir->hasil_bayes ?? 0;
                                        if ($hasil >= 75) echo 'bg-red-100 text-red-700 border border-red-200';
                                        elseif ($hasil >= 40) echo 'bg-amber-100 text-amber-700 border border-amber-200';
                                        else echo 'bg-green-100 text-green-700 border border-green-200';
                                    @endphp">
                                    <i class="fas fa-circle text-[8px] mr-1.5 align-middle"></i>
                                    {{ $riwayatTerakhir->kesimpulan ?? 'Tidak ada data' }}
                                    ({{ number_format((float)($riwayatTerakhir->hasil_bayes ?? 0), 0) }}%)
                                </span>
                                <a href="{{ route('user.konsultasi.show', $riwayatTerakhir->id) }}" 
                                   class="inline-flex items-center gap-1.5 px-4 py-2 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 transition text-sm font-medium shadow hover:shadow-md">
                                    Detail <i class="fas fa-arrow-right text-xs"></i>
                                </a>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-12">
                            <div class="text-7xl mb-4 animate-bounce">
                                <i class="fas fa-inbox text-gray-300"></i>
                            </div>
                            <p class="text-gray-500 font-medium text-lg">Belum ada riwayat diagnosa</p>
                            <p class="text-gray-400 text-sm mt-1">Mulai konsultasi pertama Anda sekarang!</p>
                            <a href="{{ route('user.konsultasi.index') }}" 
                               class="inline-flex items-center gap-2 mt-4 text-indigo-600 hover:text-indigo-800 font-medium hover:underline">
                                Mulai Konsultasi <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- ====== INFORMASI DISLEKSIA (RINGKAS) ====== -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-10" data-aos="fade-up" data-aos-delay="300">
                <!-- Apa itu Disleksia -->
                <div class="bg-white rounded-3xl shadow-lg p-6 border border-gray-100 hover:shadow-xl transition-shadow duration-300">
                    <div class="flex items-start gap-4">
                        <div class="w-14 h-14 bg-indigo-100 rounded-2xl flex items-center justify-center text-3xl text-indigo-600 flex-shrink-0">
                            <i class="fas fa-book-open"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-800 mb-2">Apa Itu Disleksia?</h3>
                            <p class="text-gray-600 text-sm leading-relaxed">
                                Disleksia adalah gangguan belajar yang memengaruhi kemampuan membaca, menulis, dan mengeja. 
                                Bukan masalah kecerdasan, melainkan perbedaan cara otak memproses informasi. 
                                Deteksi dini membantu penanganan lebih cepat dan tepat.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Gejala Utama -->
                <div class="bg-white rounded-3xl shadow-lg p-6 border border-gray-100 hover:shadow-xl transition-shadow duration-300">
                    <div class="flex items-start gap-4">
                        <div class="w-14 h-14 bg-amber-100 rounded-2xl flex items-center justify-center text-3xl text-amber-600 flex-shrink-0">
                            <i class="fas fa-list-ul"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-800 mb-2">Gejala Umum</h3>
                            <ul class="grid grid-cols-1 sm:grid-cols-2 gap-x-4 gap-y-1 text-sm text-gray-600">
                                <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-indigo-400 rounded-full"></span> Kesulitan mengenali huruf</li>
                                <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-indigo-400 rounded-full"></span> Membaca terbalik (b/d)</li>
                                <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-indigo-400 rounded-full"></span> Kesulitan mengeja</li>
                                <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-indigo-400 rounded-full"></span> Lambat membaca</li>
                                <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-indigo-400 rounded-full"></span> Sulit memahami bacaan</li>
                                <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-indigo-400 rounded-full"></span> Sulit bedakan kanan-kiri</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ====== TINGKATAN & PENANGANAN ====== -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6" data-aos="fade-up" data-aos-delay="400">
                <!-- Tingkatan -->
                <div class="bg-white rounded-3xl shadow-lg p-6 border border-gray-100 lg:col-span-1 hover:shadow-xl transition">
                    <h4 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <i class="fas fa-layer-group text-indigo-500"></i> Tingkatan Disleksia
                    </h4>
                    <div class="space-y-3">
                        <div class="p-3 bg-green-50 rounded-xl border border-green-100">
                            <span class="font-bold text-green-700">Ringan</span>
                            <p class="text-xs text-gray-600 mt-1">Diatasi dengan latihan rutin dan bimbingan.</p>
                        </div>
                        <div class="p-3 bg-amber-50 rounded-xl border border-amber-100">
                            <span class="font-bold text-amber-700">Sedang</span>
                            <p class="text-xs text-gray-600 mt-1">Butuh intervensi khusus dan pendampingan.</p>
                        </div>
                        <div class="p-3 bg-red-50 rounded-xl border border-red-100">
                            <span class="font-bold text-red-700">Berat</span>
                            <p class="text-xs text-gray-600 mt-1">Penanganan profesional jangka panjang.</p>
                        </div>
                    </div>
                </div>

                <!-- Penanganan -->
                <div class="bg-white rounded-3xl shadow-lg p-6 border border-gray-100 lg:col-span-2 hover:shadow-xl transition">
                    <h4 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <i class="fas fa-hand-holding-heart text-rose-500"></i> Cara Penanganan
                    </h4>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div class="flex items-start gap-2 text-sm text-gray-600 bg-gray-50 p-3 rounded-xl">
                            <i class="fas fa-check-circle text-emerald-500 mt-0.5"></i> Konsultasi psikolog anak
                        </div>
                        <div class="flex items-start gap-2 text-sm text-gray-600 bg-gray-50 p-3 rounded-xl">
                            <i class="fas fa-check-circle text-emerald-500 mt-0.5"></i> Terapi membaca & menulis
                        </div>
                        <div class="flex items-start gap-2 text-sm text-gray-600 bg-gray-50 p-3 rounded-xl">
                            <i class="fas fa-check-circle text-emerald-500 mt-0.5"></i> Metode multisensori
                        </div>
                        <div class="flex items-start gap-2 text-sm text-gray-600 bg-gray-50 p-3 rounded-xl">
                            <i class="fas fa-check-circle text-emerald-500 mt-0.5"></i> Dukungan emosional & motivasi
                        </div>
                    </div>
                </div>
            </div>

            <!-- ====== FAQ (opsional, bisa diperpendek) ====== -->
            <div class="mt-10 bg-white rounded-3xl shadow-lg p-6 border border-gray-100" data-aos="fade-up" data-aos-delay="500">
                <h4 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <i class="fas fa-question-circle text-indigo-500"></i> Pertanyaan Umum (FAQ)
                </h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="p-4 bg-gray-50 rounded-xl">
                        <p class="font-semibold text-gray-800 text-sm">Apakah disleksia bisa disembuhkan?</p>
                        <p class="text-xs text-gray-500 mt-1">Tidak bisa disembuhkan, tapi dengan intervensi dini anak dapat mengembangkan strategi mengatasi kesulitan.</p>
                    </div>
                    <div class="p-4 bg-gray-50 rounded-xl">
                        <p class="font-semibold text-gray-800 text-sm">Apakah anak dengan disleksia bodoh?</p>
                        <p class="text-xs text-gray-500 mt-1">Tidak! Disleksia tidak berhubungan dengan kecerdasan. Banyak tokoh sukses mengalaminya.</p>
                    </div>
                    <div class="p-4 bg-gray-50 rounded-xl md:col-span-2">
                        <p class="font-semibold text-gray-800 text-sm">Kapan sebaiknya melakukan deteksi dini?</p>
                        <p class="text-xs text-gray-500 mt-1">Sebaiknya sejak anak mulai belajar membaca, sekitar usia 5–7 tahun.</p>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- ====== SCRIPTS ====== -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            AOS.init({
                duration: 800,
                once: true,
                easing: 'ease-in-out'
            });
        });
    </script>

    <!-- ====== STYLE TAMBAHAN ====== -->
    <style>
        /* Animasi gerak karakter */
        @keyframes wave {
            0%, 100% { transform: rotate(0deg); }
            25% { transform: rotate(12deg); }
            75% { transform: rotate(-12deg); }
        }
        .animate-wave {
            animation: wave 1.8s ease-in-out infinite;
            display: inline-block;
        }

        @keyframes bounce-slow {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-18px); }
        }
        .animate-bounce-slow {
            animation: bounce-slow 2.4s ease-in-out infinite;
        }

        /* Efek halus pada card */
        .bg-white {
            transition: all 0.3s ease;
        }
        .bg-white:hover {
            transform: translateY(-2px);
        }

        /* Tambahan untuk responsif */
        @media (max-width: 640px) {
            .text-8xl { font-size: 4rem; }
        }
    </style>
</x-app-layout>