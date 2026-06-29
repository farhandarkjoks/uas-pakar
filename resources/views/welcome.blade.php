<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Sistem Pakar Deteksi Disleksia') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    </head>
    <body class="font-sans antialiased bg-white min-h-screen">
        <div class="min-h-screen">
            <!-- Navbar Modern -->
            <nav class="bg-white/90 backdrop-blur-lg border-b border-gray-100/80 sticky top-0 z-50 shadow-sm">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex justify-between items-center h-16">
                        <!-- Logo -->
                        <a href="{{ route('home') }}" class="flex items-center gap-2.5 group">
                            <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg shadow-indigo-200 group-hover:scale-105 transition duration-300">
                                <span class="text-xl">🧠</span>
                            </div>
                            <div>
                                <span class="text-lg font-extrabold text-gray-800">Sistem Pakar</span>
                                <span class="text-lg font-extrabold text-indigo-600">Disleksia</span>
                            </div>
                        </a>

                        <!-- Tombol Login & Register (Tanpa Dashboard) -->
                        <div class="flex items-center gap-3">
                            <a href="{{ route('login') }}" 
                               class="px-5 py-2.5 text-gray-600 hover:text-indigo-600 transition-all duration-300 text-sm font-semibold hover:bg-indigo-50 rounded-xl">
                                Login
                            </a>
                            <a href="{{ route('register') }}" 
                               class="px-5 py-2.5 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-xl hover:from-indigo-700 hover:to-purple-700 transition-all duration-300 text-sm font-semibold shadow-lg shadow-indigo-200 hover:shadow-indigo-300 hover:-translate-y-0.5">
                                Register
                            </a>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Main Content -->
            <main>
                <!-- Hero Section -->
                <section id="home" class="relative overflow-hidden">
                    <!-- Background Decoration -->
                    <div class="absolute inset-0 bg-gradient-to-br from-indigo-50 via-white to-purple-50"></div>
                    <div class="absolute top-0 right-0 w-96 h-96 bg-indigo-200/30 rounded-full blur-3xl"></div>
                    <div class="absolute bottom-0 left-0 w-96 h-96 bg-purple-200/30 rounded-full blur-3xl"></div>
                    
                    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-28">
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                            <!-- Left Column -->
                            <div class="space-y-8">
                                <div class="inline-flex items-center gap-2.5 bg-indigo-100/80 text-indigo-700 px-4 py-2 rounded-full text-sm font-semibold backdrop-blur-sm border border-indigo-200/50">
                                    <span class="relative flex h-2 w-2">
                                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span>
                                        <span class="relative inline-flex rounded-full h-2 w-2 bg-indigo-500"></span>
                                    </span>
                                    Sistem Pakar Deteksi Dini Disleksia
                                </div>
                                
                                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-gray-900 leading-tight">
                                    Deteksi Dini 
                                    <span class="bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">Disleksia</span>
                                    <br>dengan Metode 
                                    <span class="bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">Bayes</span>
                                </h1>
                                
                                <p class="text-lg text-gray-600 leading-relaxed max-w-lg">
                                    Sistem pakar berbasis <strong class="text-indigo-700">Teorema Bayes</strong> 
                                    untuk mendeteksi dini kemungkinan disleksia pada anak. 
                                    Akurat, mudah, dan dapat diakses kapan saja.
                                </p>

                                <div class="flex flex-wrap gap-4">
                                    <a href="{{ route('register') }}" 
                                       class="px-8 py-3.5 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-xl hover:from-indigo-700 hover:to-purple-700 transition-all duration-300 font-semibold shadow-xl shadow-indigo-200 hover:shadow-indigo-300 hover:-translate-y-1 flex items-center gap-2">
                                        🚀 Mulai Deteksi Sekarang
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                                        </svg>
                                    </a>
                                    <a href="#panduan" 
                                       class="px-8 py-3.5 border-2 border-gray-200 text-gray-700 rounded-xl hover:border-indigo-400 hover:text-indigo-600 transition-all duration-300 font-semibold hover:bg-indigo-50/50">
                                        📖 Lihat Panduan
                                    </a>
                                </div>

                                <!-- Stats -->
                                <div class="grid grid-cols-3 gap-6 pt-8 border-t border-gray-200/60">
                                    <div class="group">
                                        <div class="text-3xl font-extrabold text-indigo-600 group-hover:scale-110 transition duration-300">15+</div>
                                        <div class="text-sm text-gray-500 font-medium">Indikator Gejala</div>
                                    </div>
                                    <div class="group">
                                        <div class="text-3xl font-extrabold text-indigo-600 group-hover:scale-110 transition duration-300">95%</div>
                                        <div class="text-sm text-gray-500 font-medium">Akurasi Sistem</div>
                                    </div>
                                    <div class="group">
                                        <div class="text-3xl font-extrabold text-indigo-600 group-hover:scale-110 transition duration-300">1000+</div>
                                        <div class="text-sm text-gray-500 font-medium">Konsultasi</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Right Column - Illustration -->
                            <div class="relative flex justify-center">
                                <div class="relative">
                                    <!-- Main Card -->
                                    <div class="bg-gradient-to-br from-indigo-500 via-indigo-600 to-purple-700 p-8 rounded-3xl shadow-2xl text-white w-full max-w-md relative overflow-hidden">
                                        <!-- Decoration -->
                                        <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full blur-2xl"></div>
                                        <div class="absolute bottom-0 left-0 w-32 h-32 bg-purple-400/20 rounded-full blur-2xl"></div>
                                        
                                        <div class="relative text-center">
                                            <div class="text-7xl mb-4">🧠</div>
                                            <h3 class="text-2xl font-bold mb-1">Sistem Pakar</h3>
                                            <p class="text-indigo-200 text-sm font-medium">Metode Teorema Bayes</p>
                                            
                                            <div class="mt-6 bg-white/15 backdrop-blur-sm rounded-2xl p-5 border border-white/10">
                                                <div class="flex justify-between items-center text-sm">
                                                    <span class="text-indigo-200 font-medium">Probabilitas Disleksia</span>
                                                    <span class="font-bold text-white text-lg">75%</span>
                                                </div>
                                                <div class="w-full bg-white/20 rounded-full h-2.5 mt-2">
                                                    <div class="bg-gradient-to-r from-yellow-400 to-red-400 h-2.5 rounded-full transition-all duration-1000" style="width: 75%"></div>
                                                </div>
                                                <p class="text-xs text-indigo-200 mt-3 font-medium">⚠️ Risiko Tinggi - Segera konsultasi</p>
                                            </div>

                                            <div class="mt-5 flex justify-center gap-8 text-xs">
                                                <div class="text-center">
                                                    <div class="w-3 h-3 bg-green-400 rounded-full mx-auto mb-1.5 shadow-lg shadow-green-400/50"></div>
                                                    <span class="text-indigo-200 font-medium">Rendah</span>
                                                </div>
                                                <div class="text-center">
                                                    <div class="w-3 h-3 bg-yellow-400 rounded-full mx-auto mb-1.5 shadow-lg shadow-yellow-400/50"></div>
                                                    <span class="text-indigo-200 font-medium">Sedang</span>
                                                </div>
                                                <div class="text-center">
                                                    <div class="w-3 h-3 bg-red-400 rounded-full mx-auto mb-1.5 shadow-lg shadow-red-400/50"></div>
                                                    <span class="text-indigo-200 font-medium">Tinggi</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Floating Badges -->
                                    <div class="absolute -top-4 -right-4 bg-white rounded-2xl shadow-2xl p-3.5 animate-float border border-gray-100">
                                        <div class="text-center">
                                            <span class="text-2xl block">📋</span>
                                            <span class="text-xs font-semibold text-gray-600">Konsultasi</span>
                                        </div>
                                    </div>
                                    <div class="absolute -bottom-4 -left-4 bg-white rounded-2xl shadow-2xl p-3.5 animate-float-delayed border border-gray-100">
                                        <div class="text-center">
                                            <span class="text-2xl block">👶</span>
                                            <span class="text-xs font-semibold text-gray-600">Anak</span>
                                        </div>
                                    </div>
                                    <div class="absolute top-1/2 -right-6 -translate-y-1/2 bg-white rounded-2xl shadow-2xl p-3.5 border border-gray-100 hidden lg:block">
                                        <div class="text-center">
                                            <span class="text-2xl block">📊</span>
                                            <span class="text-xs font-semibold text-gray-600">Analisis</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Informasi Disleksia -->
                <section id="informasi" class="py-20 bg-white">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div class="text-center mb-16">
                            <span class="inline-block px-4 py-1.5 bg-indigo-100 text-indigo-700 rounded-full text-sm font-semibold mb-4">Edukasi</span>
                            <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900">Apa Itu Disleksia?</h2>
                            <p class="text-gray-500 mt-3 text-lg">Kenali ciri-ciri dan pentingnya deteksi dini</p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                            <div class="group bg-gradient-to-br from-blue-50 to-indigo-50 p-8 rounded-2xl hover:shadow-xl transition-all duration-300 hover:-translate-y-1 border border-white">
                                <div class="text-5xl mb-4 group-hover:scale-110 transition duration-300">📖</div>
                                <h3 class="font-extrabold text-gray-800 text-xl mb-3">Apa Itu Disleksia?</h3>
                                <p class="text-gray-600 leading-relaxed">
                                    Disleksia adalah gangguan belajar yang mempengaruhi kemampuan membaca, menulis, 
                                    dan mengeja. Ini bukan masalah kecerdasan, melainkan perbedaan cara otak 
                                    memproses informasi.
                                </p>
                            </div>

                            <div class="group bg-gradient-to-br from-purple-50 to-pink-50 p-8 rounded-2xl hover:shadow-xl transition-all duration-300 hover:-translate-y-1 border border-white">
                                <div class="text-5xl mb-4 group-hover:scale-110 transition duration-300">🔍</div>
                                <h3 class="font-extrabold text-gray-800 text-xl mb-3">Ciri-Ciri Disleksia</h3>
                                <ul class="text-gray-600 space-y-2">
                                    <li class="flex items-start gap-2">
                                        <span class="text-purple-500 mt-1">•</span>
                                        Kesulitan mengenali huruf dan kata
                                    </li>
                                    <li class="flex items-start gap-2">
                                        <span class="text-purple-500 mt-1">•</span>
                                        Membaca terbalik (b/d, p/q)
                                    </li>
                                    <li class="flex items-start gap-2">
                                        <span class="text-purple-500 mt-1">•</span>
                                        Kesulitan mengeja kata
                                    </li>
                                    <li class="flex items-start gap-2">
                                        <span class="text-purple-500 mt-1">•</span>
                                        Lambat dalam membaca
                                    </li>
                                </ul>
                            </div>

                            <div class="group bg-gradient-to-br from-green-50 to-emerald-50 p-8 rounded-2xl hover:shadow-xl transition-all duration-300 hover:-translate-y-1 border border-white">
                                <div class="text-5xl mb-4 group-hover:scale-110 transition duration-300">⭐</div>
                                <h3 class="font-extrabold text-gray-800 text-xl mb-3">Pentingnya Deteksi Dini</h3>
                                <p class="text-gray-600 leading-relaxed">
                                    Deteksi dini memungkinkan intervensi lebih awal, meningkatkan hasil belajar, 
                                    dan mencegah dampak psikologis. Semakin cepat diketahui, semakin baik 
                                    penanganannya.
                                </p>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Tentang Kami & Panduan -->
                <section id="tentang" class="py-20 bg-gray-50/50">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">
                            <!-- Tentang Kami -->
                            <div>
                                <span class="inline-block px-4 py-1.5 bg-indigo-100 text-indigo-700 rounded-full text-sm font-semibold mb-4">Tentang Kami</span>
                                <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900 mb-6">Siapa Kami?</h2>
                                <p class="text-gray-600 leading-relaxed mb-4 text-lg">
                                    Sistem Pakar Deteksi Disleksia dikembangkan oleh tim ahli psikologi dan teknologi 
                                    informasi untuk membantu orang tua dan guru dalam mendeteksi dini disleksia pada anak.
                                </p>
                                <p class="text-gray-600 leading-relaxed">
                                    Kami berkomitmen untuk menyediakan alat screening yang akurat, mudah digunakan, 
                                    dan dapat diakses oleh semua kalangan.
                                </p>
                                <div class="mt-8 flex flex-wrap gap-6">
                                    <div class="flex items-center gap-3 bg-white px-5 py-3 rounded-xl shadow-sm border border-gray-100">
                                        <span class="text-3xl">👨‍⚕️</span>
                                        <span class="text-sm font-semibold text-gray-700">Tim Psikolog</span>
                                    </div>
                                    <div class="flex items-center gap-3 bg-white px-5 py-3 rounded-xl shadow-sm border border-gray-100">
                                        <span class="text-3xl">💻</span>
                                        <span class="text-sm font-semibold text-gray-700">Tim IT</span>
                                    </div>
                                    <div class="flex items-center gap-3 bg-white px-5 py-3 rounded-xl shadow-sm border border-gray-100">
                                        <span class="text-3xl">📚</span>
                                        <span class="text-sm font-semibold text-gray-700">Peneliti</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Panduan -->
                            <div id="panduan">
                                <span class="inline-block px-4 py-1.5 bg-purple-100 text-purple-700 rounded-full text-sm font-semibold mb-4">Panduan</span>
                                <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900 mb-6">Cara Penggunaan</h2>
                                <div class="space-y-4">
                                    <div class="flex items-start gap-5 p-4 bg-white rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition duration-300 hover:border-indigo-200">
                                        <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-purple-600 text-white rounded-xl flex items-center justify-center font-extrabold text-sm flex-shrink-0 shadow-lg shadow-indigo-200">1</div>
                                        <div>
                                            <h4 class="font-extrabold text-gray-800">Daftar Akun</h4>
                                            <p class="text-sm text-gray-500">Register sebagai orang tua atau guru</p>
                                        </div>
                                    </div>
                                    <div class="flex items-start gap-5 p-4 bg-white rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition duration-300 hover:border-indigo-200">
                                        <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-purple-600 text-white rounded-xl flex items-center justify-center font-extrabold text-sm flex-shrink-0 shadow-lg shadow-indigo-200">2</div>
                                        <div>
                                            <h4 class="font-extrabold text-gray-800">Input Data Anak</h4>
                                            <p class="text-sm text-gray-500">Tambahkan profil anak yang akan dites</p>
                                        </div>
                                    </div>
                                    <div class="flex items-start gap-5 p-4 bg-white rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition duration-300 hover:border-indigo-200">
                                        <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-purple-600 text-white rounded-xl flex items-center justify-center font-extrabold text-sm flex-shrink-0 shadow-lg shadow-indigo-200">3</div>
                                        <div>
                                            <h4 class="font-extrabold text-gray-800">Mulai Konsultasi</h4>
                                            <p class="text-sm text-gray-500">Pilih gejala yang muncul pada anak</p>
                                        </div>
                                    </div>
                                    <div class="flex items-start gap-5 p-4 bg-white rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition duration-300 hover:border-indigo-200">
                                        <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-purple-600 text-white rounded-xl flex items-center justify-center font-extrabold text-sm flex-shrink-0 shadow-lg shadow-indigo-200">4</div>
                                        <div>
                                            <h4 class="font-extrabold text-gray-800">Lihat Hasil</h4>
                                            <p class="text-sm text-gray-500">Dapatkan hasil diagnosa dan rekomendasi</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- CTA Section -->
                <section class="py-20">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div class="relative overflow-hidden bg-gradient-to-r from-indigo-600 via-indigo-700 to-purple-700 rounded-3xl p-10 lg:p-16 text-center text-white shadow-2xl">
                            <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
                            <div class="absolute bottom-0 left-0 w-64 h-64 bg-purple-400/20 rounded-full blur-3xl"></div>
                            
                            <div class="relative">
                                <div class="text-5xl mb-4">🚀</div>
                                <h2 class="text-3xl sm:text-4xl font-extrabold mb-4">Siap Mendeteksi Disleksia?</h2>
                                <p class="text-indigo-100 text-lg mb-8 max-w-2xl mx-auto">
                                    Mulai deteksi dini sekarang dan dapatkan hasil yang akurat untuk perkembangan anak Anda.
                                </p>
                                <a href="{{ route('register') }}" 
                                   class="inline-flex items-center gap-2 px-10 py-4 bg-white text-indigo-700 rounded-xl hover:bg-indigo-50 transition-all duration-300 font-extrabold shadow-xl hover:shadow-2xl hover:-translate-y-1 text-lg">
                                    🚀 Mulai Deteksi Sekarang
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Footer -->
                <footer class="border-t border-gray-200/60 py-10 bg-white">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div class="flex flex-col sm:flex-row justify-between items-center gap-6">
                            <div class="flex items-center gap-3">
                                <span class="text-2xl">🧠</span>
                                <span class="text-sm font-extrabold text-gray-700">Sistem Pakar Disleksia</span>
                            </div>
                            <div class="text-sm text-gray-500">
                                &copy; {{ date('Y') }} All rights reserved.
                            </div>
                            <div class="flex gap-6 text-sm text-gray-500">
                                <a href="#tentang" class="hover:text-indigo-600 transition font-medium">Tentang</a>
                                <a href="#" class="hover:text-indigo-600 transition font-medium">Kontak</a>
                                <a href="#" class="hover:text-indigo-600 transition font-medium">Privasi</a>
                            </div>
                        </div>
                        <div class="text-center text-xs text-gray-400 mt-6">
                            Dibangun dengan ❤️ untuk deteksi dini disleksia
                        </div>
                    </div>
                </footer>
            </main>
        </div>

        <!-- Custom Animations -->
        <style>
            @keyframes float {
                0%, 100% { transform: translateY(0px); }
                50% { transform: translateY(-10px); }
            }
            @keyframes floatDelayed {
                0%, 100% { transform: translateY(0px); }
                50% { transform: translateY(-10px); }
            }
            .animate-float {
                animation: float 3s ease-in-out infinite;
            }
            .animate-float-delayed {
                animation: floatDelayed 3s ease-in-out infinite 1.5s;
            }
            html {
                scroll-behavior: smooth;
            }
        </style>
    </body>
</html>