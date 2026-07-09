<x-app-layout>
    <!-- CDN -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <div class="relative min-h-screen bg-gradient-to-br from-slate-50 via-white to-indigo-50/40 flex items-center justify-center px-4 sm:px-6 lg:px-8 py-12 overflow-hidden">

        <!-- ===== ANIMASI LATAR ===== -->
        <!-- Bintang & Partikel -->
        <div class="absolute inset-0 pointer-events-none overflow-hidden">
            <div class="star star-1"></div>
            <div class="star star-2"></div>
            <div class="star star-3"></div>
            <div class="star star-4"></div>
            <div class="star star-5"></div>
            <div class="star star-6"></div>
            <div class="star star-7"></div>
            <div class="star star-8"></div>
            <!-- Tambahan partikel hati & medis -->
            <div class="float-icon float-icon-1"><i class="fas fa-heartbeat text-indigo-300/40"></i></div>
            <div class="float-icon float-icon-2"><i class="fas fa-stethoscope text-purple-300/40"></i></div>
            <div class="float-icon float-icon-3"><i class="fas fa-plus-circle text-indigo-300/30"></i></div>
            <div class="float-icon float-icon-4"><i class="fas fa-baby text-purple-300/30"></i></div>
        </div>

        <!-- Lingkaran dekoratif -->
        <div class="absolute top-10 left-10 w-72 h-72 bg-indigo-200/20 rounded-full blur-3xl animate-pulse-slow"></div>
        <div class="absolute bottom-10 right-10 w-96 h-96 bg-purple-200/20 rounded-full blur-3xl animate-pulse-slow" style="animation-delay: 2s;"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[800px] bg-indigo-100/10 rounded-full blur-3xl animate-float-slow"></div>

        <!-- Gambar dokter/karakter (animasi) -->
        <div class="absolute bottom-8 right-8 text-7xl text-indigo-400/70 animate-bounce-soft pointer-events-none select-none hidden sm:block">
            <i class="fas fa-user-md"></i> <!-- Dokter, bukan stickman anak -->
        </div>
        <!-- Stetoskop bergerak di sisi lain -->
        <div class="absolute top-12 left-12 text-6xl text-indigo-300/60 animate-float-slow pointer-events-none select-none hidden md:block">
            <i class="fas fa-stethoscope"></i>
        </div>

        <!-- ===== KONTEN UTAMA ===== -->
        @php
            $dokter = \App\Models\Dokter::first();
        @endphp

        @if($dokter)
            <div class="relative z-10 max-w-6xl w-full grid grid-cols-1 lg:grid-cols-5 gap-8 lg:gap-12 items-start">
                
                <!-- Kolom Kiri: Profil -->
                <div class="lg:col-span-2 space-y-6" data-aos="fade-right" data-aos-duration="800">
                    <div class="bg-white/80 backdrop-blur-sm rounded-3xl p-6 border border-white/50 shadow-xl shadow-indigo-100/20 text-center">
                        <div class="relative mx-auto w-32 h-32 rounded-full overflow-hidden ring-4 ring-white shadow-2xl">
                            <img src="{{ $dokter->foto_url }}" alt="{{ $dokter->nama }}" class="w-full h-full object-cover">
                        </div>
                        <h2 class="mt-4 text-2xl font-bold text-slate-800">{{ $dokter->nama }}</h2>
                        <p class="text-indigo-600 text-sm font-medium">{{ $dokter->spesialisasi }}</p>
                        @if($dokter->tempat_kerja_sekarang)
                            <p class="text-slate-500 text-xs mt-1 flex items-center justify-center gap-1.5">
                                <i class="fas fa-hospital-alt text-slate-400"></i>
                                {{ $dokter->tempat_kerja_sekarang }}
                            </p>
                        @endif
                    </div>

                    <div class="bg-white/80 backdrop-blur-sm rounded-3xl p-6 border border-white/50 shadow-xl shadow-indigo-100/20 space-y-3">
                        <div class="flex items-center gap-3 text-slate-700 text-sm">
                            <i class="fas fa-phone-alt w-5 text-indigo-400"></i>
                            <span>{{ $dokter->no_telp }}</span>
                        </div>
                        <div class="flex items-center gap-3 text-slate-700 text-sm">
                            <i class="fas fa-map-marker-alt w-5 text-indigo-400"></i>
                            <span>{{ $dokter->alamat ?? 'Alamat tidak tersedia' }}</span>
                        </div>
                        @if($dokter->updated_at)
                            <div class="flex items-center gap-3 text-slate-400 text-xs pt-2 border-t border-slate-100">
                                <i class="fas fa-clock w-5"></i>
                                <span>Diperbarui {{ $dokter->updated_at->diffForHumans() }}</span>
                            </div>
                        @endif
                    </div>

                    <a href="{{ route('user.dashboard') }}" 
                       class="inline-flex items-center gap-2 text-slate-600 hover:text-indigo-600 transition font-medium text-sm group">
                        <i class="fas fa-arrow-left group-hover:-translate-x-1 transition-transform"></i>
                        Kembali ke Dashboard
                    </a>
                </div>

                <!-- Kolom Kanan: Artikel -->
                <div class="lg:col-span-3 space-y-8" data-aos="fade-left" data-aos-duration="800" data-aos-delay="100">
                    <div>
                        <h1 class="text-3xl sm:text-4xl font-bold text-slate-800 leading-tight tracking-tight">
                            Tentang Pakar
                        </h1>
                        <p class="text-slate-500 text-sm mt-1">Profil dan latar belakang pakar sistem deteksi dini disleksia</p>
                    </div>

                    @if($dokter->tentang)
                        <div class="bg-white/80 backdrop-blur-sm rounded-3xl p-6 border border-white/50 shadow-xl shadow-indigo-100/20">
                            <h3 class="text-sm font-semibold text-indigo-600 uppercase tracking-wider mb-3 flex items-center gap-2">
                                <i class="fas fa-user-md text-indigo-400"></i> Latar Belakang
                            </h3>
                            <div class="text-slate-700 leading-relaxed space-y-4 text-sm">
                                @php
                                    $paragraf = array_filter(array_map('trim', explode("\n", $dokter->tentang)));
                                @endphp
                                @foreach($paragraf as $p)
                                    <p>{{ $p }}</p>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if($dokter->sejarah_sekolah)
                        <div class="bg-white/80 backdrop-blur-sm rounded-3xl p-6 border border-white/50 shadow-xl shadow-indigo-100/20">
                            <h3 class="text-sm font-semibold text-indigo-600 uppercase tracking-wider mb-3 flex items-center gap-2">
                                <i class="fas fa-graduation-cap text-indigo-400"></i> Pendidikan
                            </h3>
                            <ul class="space-y-2 text-sm text-slate-700">
                                @php
                                    $pendidikan = array_filter(array_map('trim', explode("\n", $dokter->sejarah_sekolah)));
                                @endphp
                                @foreach($pendidikan as $item)
                                    <li class="flex items-start gap-2">
                                        <span class="mt-1.5 w-1.5 h-1.5 bg-indigo-400 rounded-full flex-shrink-0"></span>
                                        <span>{{ $item }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if($dokter->riwayat_kerja)
                        <div class="bg-white/80 backdrop-blur-sm rounded-3xl p-6 border border-white/50 shadow-xl shadow-indigo-100/20">
                            <h3 class="text-sm font-semibold text-indigo-600 uppercase tracking-wider mb-3 flex items-center gap-2">
                                <i class="fas fa-briefcase text-indigo-400"></i> Pengalaman Kerja
                            </h3>
                            <ul class="space-y-2 text-sm text-slate-700">
                                @php
                                    $kerja = array_filter(array_map('trim', explode("\n", $dokter->riwayat_kerja)));
                                @endphp
                                @foreach($kerja as $item)
                                    <li class="flex items-start gap-2">
                                        <span class="mt-1.5 w-1.5 h-1.5 bg-indigo-400 rounded-full flex-shrink-0"></span>
                                        <span>{{ $item }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="bg-white/80 backdrop-blur-sm rounded-3xl p-6 border border-white/50 shadow-xl shadow-indigo-100/20">
                        <h3 class="text-sm font-semibold text-indigo-600 uppercase tracking-wider mb-3 flex items-center gap-2">
                            <i class="fas fa-info-circle text-indigo-400"></i> Tentang Sistem
                        </h3>
                        <p class="text-slate-700 text-sm leading-relaxed">
                            Sistem Pakar Deteksi Dini Disleksia menggunakan metode <strong class="text-slate-900">Teorema Bayes</strong> 
                            untuk membantu orang tua dan guru mendeteksi kemungkinan disleksia pada anak secara dini.
                        </p>
                    </div>
                </div>
            </div>
        @else
            <div class="relative z-10 max-w-md w-full bg-white/80 backdrop-blur-sm rounded-3xl shadow-2xl border border-white/50 p-10 text-center" data-aos="fade-up">
                <div class="w-20 h-20 mx-auto mb-5 bg-indigo-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-user-md text-3xl text-indigo-500"></i>
                </div>
                <h2 class="text-xl font-semibold text-slate-800 mb-2">Belum Ada Data Pakar</h2>
                <p class="text-slate-500 text-sm mb-6">Silakan admin menambahkan data dokter/pakar melalui menu Data Dokter.</p>
                <a href="{{ route('user.dashboard') }}" 
                   class="inline-flex items-center gap-2 px-5 py-2.5 bg-indigo-600 text-white rounded-lg text-sm font-medium hover:bg-indigo-700 transition shadow-lg shadow-indigo-200">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        @endif
    </div>

    <!-- Init AOS -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            AOS.init({
                duration: 800,
                once: true,
                easing: 'ease-in-out'
            });
        });
    </script>

    <!-- ===== STYLE TAMBAHAN ===== -->
    <style>
        /* Bintang */
        .star {
            position: absolute;
            width: 4px;
            height: 4px;
            background: rgba(99, 102, 241, 0.5);
            border-radius: 50%;
            animation: twinkle 2s ease-in-out infinite alternate;
        }
        .star-1 { top: 10%; left: 5%; animation-delay: 0.2s; width: 6px; height: 6px; }
        .star-2 { top: 20%; right: 8%; animation-delay: 0.8s; width: 3px; height: 3px; }
        .star-3 { top: 60%; left: 2%; animation-delay: 1.4s; width: 5px; height: 5px; }
        .star-4 { bottom: 30%; right: 3%; animation-delay: 0.5s; width: 4px; height: 4px; }
        .star-5 { top: 40%; left: 12%; animation-delay: 1.8s; width: 2px; height: 2px; background: rgba(139, 92, 246, 0.4); }
        .star-6 { bottom: 15%; left: 20%; animation-delay: 0.3s; width: 7px; height: 7px; background: rgba(79, 70, 229, 0.3); }
        .star-7 { top: 80%; right: 20%; animation-delay: 1.1s; width: 3px; height: 3px; background: rgba(124, 58, 237, 0.4); }
        .star-8 { top: 5%; left: 40%; animation-delay: 2.2s; width: 5px; height: 5px; background: rgba(99, 102, 241, 0.3); }

        @keyframes twinkle {
            0% { opacity: 0.2; transform: scale(0.8); }
            100% { opacity: 1; transform: scale(1.2); }
        }

        /* Ikon melayang */
        .float-icon {
            position: absolute;
            font-size: 2.5rem;
            opacity: 0.3;
            animation: float-icon 8s ease-in-out infinite;
        }
        .float-icon-1 { top: 15%; left: 8%; animation-delay: 0s; }
        .float-icon-2 { top: 70%; right: 5%; animation-delay: 2s; font-size: 3rem; }
        .float-icon-3 { bottom: 20%; left: 5%; animation-delay: 4s; font-size: 2rem; }
        .float-icon-4 { top: 40%; right: 15%; animation-delay: 6s; font-size: 3.5rem; }

        @keyframes float-icon {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(5deg); }
        }

        /* Karakter dokter */
        .animate-bounce-soft {
            animation: bounce-soft 3s ease-in-out infinite;
        }
        @keyframes bounce-soft {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }

        .animate-float-slow {
            animation: float-slow 10s ease-in-out infinite;
        }
        @keyframes float-slow {
            0%, 100% { transform: translate(-50%, -50%) scale(1); }
            50% { transform: translate(-50%, -50%) scale(1.1); }
        }
        .animate-pulse-slow {
            animation: pulse-slow 8s ease-in-out infinite;
        }
        @keyframes pulse-slow {
            0%, 100% { opacity: 0.3; transform: scale(1); }
            50% { opacity: 0.7; transform: scale(1.05); }
        }

        /* Tambahan animasi stetoskop di pojok (static position) */
        .fa-stethoscope {
            filter: drop-shadow(0 0 10px rgba(99, 102, 241, 0.3));
        }
    </style>
</x-app-layout>