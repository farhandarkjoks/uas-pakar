<x-app-layout>
    <div class="py-8 px-4 sm:px-6 lg:px-8">
        <div class="w-full">
            
            <!-- Hero Section - Hanya Sapaan & Tombol -->
            <div class="relative overflow-hidden bg-gradient-to-br from-emerald-600 via-teal-600 to-cyan-700 rounded-2xl shadow-2xl p-6 sm:p-8 mb-6">
                <!-- Background Decoration -->
                <div class="absolute top-0 right-0 w-48 h-48 bg-white/10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2 animate-pulse"></div>
                <div class="absolute bottom-0 left-0 w-32 h-32 bg-teal-400/20 rounded-full blur-3xl translate-y-1/2 -translate-x-1/2 animate-pulse" style="animation-delay: 1s;"></div>
                
                <!-- Floating Particles -->
                <div class="absolute inset-0 overflow-hidden pointer-events-none">
                    <div class="absolute top-10 left-10 w-2 h-2 bg-white/30 rounded-full animate-float" style="animation-duration: 3s;"></div>
                    <div class="absolute top-20 right-20 w-3 h-3 bg-white/20 rounded-full animate-float" style="animation-duration: 4s; animation-delay: 0.5s;"></div>
                    <div class="absolute bottom-10 left-20 w-2 h-2 bg-white/25 rounded-full animate-float" style="animation-duration: 3.5s; animation-delay: 1s;"></div>
                    <div class="absolute bottom-20 right-10 w-4 h-4 bg-white/15 rounded-full animate-float" style="animation-duration: 4.5s; animation-delay: 0.3s;"></div>
                </div>
                
                <!-- Animasi Orang Bergerak -->
                <div class="absolute right-8 top-1/2 -translate-y-1/2 hidden md:block">
                    <div class="text-7xl animate-walking">🚶</div>
                </div>
                
                <div class="relative flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                    <div class="flex-1">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="text-3xl animate-wave">👋</span>
                            <h1 class="text-2xl sm:text-3xl font-bold text-white">
                                Selamat Datang, {{ Auth::user()->name }}!
                            </h1>
                        </div>
                        <p class="text-emerald-100 text-sm opacity-80">Mulai deteksi dini disleksia sekarang juga.</p>
                    </div>
                    
                    <div class="flex-shrink-0">
                        <a href="{{ route('user.konsultasi.index') }}" 
                           class="inline-flex items-center gap-2 bg-white text-emerald-700 px-6 py-2.5 rounded-xl font-bold hover:bg-emerald-50 transition-all duration-300 shadow-lg hover:shadow-xl hover:-translate-y-0.5 text-sm sm:text-base group">
                            🚀 Mulai Konsultasi
                            <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Penjelasan Disleksia - Card Putih Terpisah -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sm:p-8 mb-8">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 bg-emerald-100 rounded-xl flex items-center justify-center text-2xl flex-shrink-0">
                        📖
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-gray-800 mb-2">Apa Itu Disleksia?</h2>
                        <p class="text-gray-600 leading-relaxed text-sm sm:text-base">
                            <span class="font-semibold text-emerald-700">Disleksia</span> adalah gangguan belajar yang mempengaruhi kemampuan membaca, menulis, dan mengeja. 
                            Ini bukan masalah kecerdasan, melainkan perbedaan cara otak memproses informasi. 
                            Sistem ini hadir untuk membantu Anda melakukan <span class="font-semibold text-emerald-700">deteksi dini</span> secara mandiri agar langkah penanganan dapat diambil lebih cepat dan tepat.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Statistik Ringkas - Hanya 2 Card -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-8">
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center gap-4 hover:shadow-md transition-all duration-300 hover:-translate-y-1 group">
                    <div class="w-12 h-12 bg-emerald-100 rounded-xl flex items-center justify-center text-emerald-600 text-2xl group-hover:scale-110 transition-transform duration-300">
                        📋
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 font-semibold uppercase tracking-wider">Total Konsultasi</p>
                        <p class="text-2xl font-bold text-gray-800">{{ $totalKonsultasi ?? 0 }}</p>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center gap-4 hover:shadow-md transition-all duration-300 hover:-translate-y-1 group">
                    <div class="w-12 h-12 bg-emerald-100 rounded-xl flex items-center justify-center text-emerald-600 text-2xl group-hover:scale-110 transition-transform duration-300">
                        👶
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 font-semibold uppercase tracking-wider">Total Anak</p>
                        <p class="text-2xl font-bold text-gray-800">{{ $totalAnak ?? 0 }}</p>
                    </div>
                </div>
            </div>

            <!-- Riwayat Diagnosis Terakhir -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-8">
                <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                    <h2 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                        <span class="text-2xl"></span>
                        Riwayat Diagnosis Terakhir
                    </h2>
                    <a href="{{ route('user.konsultasi.index') }}" class="text-sm text-emerald-600 hover:text-emerald-800 font-medium hover:underline">
                        Lihat Semua →
                    </a>
                </div>
                
                <div class="p-6">
                    @if(isset($riwayatTerakhir) && $riwayatTerakhir)
                        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between p-4 bg-gradient-to-r from-emerald-50 to-emerald-100/30 rounded-xl border border-emerald-100">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-full bg-emerald-200 flex items-center justify-center text-emerald-700 font-bold text-lg">
                                    {{ Str::upper(Str::substr($riwayatTerakhir->anak->nama ?? '?', 0, 1)) }}
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-900">{{ $riwayatTerakhir->anak->nama ?? 'Nama tidak ditemukan' }}</p>
                                    <p class="text-sm text-gray-500">{{ $riwayatTerakhir->created_at->format('d M Y, H:i') }}</p>
                                </div>
                            </div>
                            <div class="mt-3 sm:mt-0 flex items-center gap-3">
                                <span class="px-4 py-2 rounded-full font-bold text-sm
                                    @php
                                        $hasil = $riwayatTerakhir->hasil_bayes ?? 0;
                                        if ($hasil >= 75) {
                                            echo 'bg-red-100 text-red-700';
                                        } elseif ($hasil >= 40) {
                                            echo 'bg-amber-100 text-amber-700';
                                        } else {
                                            echo 'bg-green-100 text-green-700';
                                        }
                                    @endphp">
                                    {{ $riwayatTerakhir->kesimpulan ?? 'Tidak ada data' }}
                                    ({{ number_format((float)($riwayatTerakhir->hasil_bayes ?? 0), 0) }}%)
                                </span>
                                <a href="{{ route('user.konsultasi.show', $riwayatTerakhir->id) }}" 
                                   class="text-emerald-600 hover:text-emerald-800 font-medium text-sm hover:underline">
                                    Detail →
                                </a>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-8">
                            <div class="text-6xl mb-4 animate-bounce">📭</div>
                            <p class="text-gray-500 font-medium">Belum ada riwayat diagnosis</p>
                            <p class="text-gray-400 text-sm mt-1">Mulai konsultasi pertama Anda sekarang!</p>
                            <a href="{{ route('user.konsultasi.index') }}" 
                               class="inline-block mt-4 text-emerald-600 hover:text-emerald-800 font-medium hover:underline">
                                Mulai Konsultasi →
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Informasi Disleksia Lengkap -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
                <div class="flex items-center gap-3 mb-6">
                    <span class="text-3xl"></span>
                    <h2 class="text-2xl font-bold text-gray-800">Informasi Lengkap Disleksia</h2>
                </div>

                <!-- Gejala -->
                <div class="mb-8">
                    <h3 class="text-lg font-bold text-gray-800 mb-3">Gejala Umum Disleksia</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <div class="flex items-start gap-2 text-gray-600 p-3 bg-gray-50 rounded-xl hover:bg-emerald-50 transition">
                            <span class="text-emerald-500 mt-1">•</span>
                            Kesulitan mengenali huruf dan kata
                        </div>
                        <div class="flex items-start gap-2 text-gray-600 p-3 bg-gray-50 rounded-xl hover:bg-emerald-50 transition">
                            <span class="text-emerald-500 mt-1">•</span>
                            Membaca terbalik (b/d, p/q)
                        </div>
                        <div class="flex items-start gap-2 text-gray-600 p-3 bg-gray-50 rounded-xl hover:bg-emerald-50 transition">
                            <span class="text-emerald-500 mt-1">•</span>
                            Kesulitan mengeja kata
                        </div>
                        <div class="flex items-start gap-2 text-gray-600 p-3 bg-gray-50 rounded-xl hover:bg-emerald-50 transition">
                            <span class="text-emerald-500 mt-1">•</span>
                            Lambat dalam membaca
                        </div>
                        <div class="flex items-start gap-2 text-gray-600 p-3 bg-gray-50 rounded-xl hover:bg-emerald-50 transition">
                            <span class="text-emerald-500 mt-1">•</span>
                            Kesulitan memahami bacaan
                        </div>
                        <div class="flex items-start gap-2 text-gray-600 p-3 bg-gray-50 rounded-xl hover:bg-emerald-50 transition">
                            <span class="text-emerald-500 mt-1">•</span>
                            Sulit membedakan kanan-kiri
                        </div>
                    </div>
                </div>

                <!-- Tingkatan -->
                <div class="mb-8">
                    <h3 class="text-lg font-bold text-gray-800 mb-3">Tingkatan Disleksia</h3>
                    <div class="space-y-3">
                        <div class="p-4 bg-green-50 border border-green-200 rounded-xl hover:shadow-md transition">
                            <span class="font-bold text-green-700">Ringan</span>
                            <p class="text-sm text-gray-600 mt-1">Kesulitan membaca dan mengeja yang masih bisa diatasi dengan bantuan dan latihan rutin.</p>
                        </div>
                        <div class="p-4 bg-amber-50 border border-amber-200 rounded-xl hover:shadow-md transition">
                            <span class="font-bold text-amber-700">Sedang</span>
                            <p class="text-sm text-gray-600 mt-1">Membutuhkan intervensi khusus dan pendampingan lebih intensif dari ahli.</p>
                        </div>
                        <div class="p-4 bg-red-50 border border-red-200 rounded-xl hover:shadow-md transition">
                            <span class="font-bold text-red-700">Berat</span>
                            <p class="text-sm text-gray-600 mt-1">Membutuhkan penanganan profesional dan pendampingan jangka panjang dari psikolog dan terapis.</p>
                        </div>
                    </div>
                </div>

                <!-- Penanganan -->
                <div class="mb-8">
                    <h3 class="text-lg font-bold text-gray-800 mb-3">Cara Penanganan</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <div class="flex items-start gap-2 text-gray-600 p-3 bg-gray-50 rounded-xl hover:bg-emerald-50 transition">
                            <span class="text-emerald-500 mt-1">✓</span>
                            <span>Konsultasi dengan psikolog anak</span>
                        </div>
                        <div class="flex items-start gap-2 text-gray-600 p-3 bg-gray-50 rounded-xl hover:bg-emerald-50 transition">
                            <span class="text-emerald-500 mt-1">✓</span>
                            <span>Terapi membaca dan menulis rutin</span>
                        </div>
                        <div class="flex items-start gap-2 text-gray-600 p-3 bg-gray-50 rounded-xl hover:bg-emerald-50 transition">
                            <span class="text-emerald-500 mt-1">✓</span>
                            <span>Metode pembelajaran multisensori</span>
                        </div>
                        <div class="flex items-start gap-2 text-gray-600 p-3 bg-gray-50 rounded-xl hover:bg-emerald-50 transition">
                            <span class="text-emerald-500 mt-1">✓</span>
                            <span>Dukungan emosional dan motivasi</span>
                        </div>
                    </div>
                </div>

                <!-- FAQ -->
                <div>
                    <h3 class="text-lg font-bold text-gray-800 mb-3">FAQ</h3>
                    <div class="space-y-3">
                        <div class="p-4 bg-gray-50 rounded-xl hover:bg-emerald-50 transition">
                            <p class="font-semibold text-gray-800">Q: Apakah disleksia bisa disembuhkan?</p>
                            <p class="text-sm text-gray-600 mt-1">A: Disleksia tidak bisa disembuhkan, tetapi dengan intervensi dini dan penanganan yang tepat, anak dapat mengembangkan strategi untuk mengatasi kesulitannya.</p>
                        </div>
                        <div class="p-4 bg-gray-50 rounded-xl hover:bg-emerald-50 transition">
                            <p class="font-semibold text-gray-800">Q: Apakah anak dengan disleksia bodoh?</p>
                            <p class="text-sm text-gray-600 mt-1">A: Tidak! Disleksia tidak berhubungan dengan kecerdasan. Banyak tokoh sukses memiliki disleksia.</p>
                        </div>
                        <div class="p-4 bg-gray-50 rounded-xl hover:bg-emerald-50 transition">
                            <p class="font-semibold text-gray-800">Q: Kapan sebaiknya melakukan deteksi dini?</p>
                            <p class="text-sm text-gray-600 mt-1">A: Deteksi dini sebaiknya dilakukan sejak anak mulai belajar membaca, sekitar usia 5-7 tahun.</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Style untuk Animasi -->
    <style>
        @keyframes wave {
            0%, 100% { transform: rotate(0deg); }
            25% { transform: rotate(15deg); }
            75% { transform: rotate(-15deg); }
        }
        .animate-wave {
            animation: wave 2s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0) scale(1); opacity: 0.3; }
            50% { transform: translateY(-20px) scale(1.5); opacity: 0.8; }
        }
        .animate-float {
            animation: float 3s ease-in-out infinite;
        }
        
        @keyframes walking {
            0% { transform: translateX(0) scaleX(1); }
            25% { transform: translateX(10px) scaleX(1); }
            50% { transform: translateX(0) scaleX(-1); }
            75% { transform: translateX(-10px) scaleX(-1); }
            100% { transform: translateX(0) scaleX(1); }
        }
        .animate-walking {
            animation: walking 3s ease-in-out infinite;
        }
    </style>
</x-app-layout>