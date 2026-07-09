<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Deteksi Disleksia') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    <!-- ====== CDN ====== -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        /* === RESET === */
        * { box-sizing: border-box; margin: 0; }
        body {
            font-family: 'Figtree', sans-serif;
            background: #ffffff;
            color: #1f2937;
            line-height: 1.6;
            overflow-x: hidden;
        }

        /* === ANIMASI HALUS === */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(16px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-up {
            animation: fadeUp 0.7s ease-out forwards;
        }
        .delay-1 { animation-delay: 0.1s; }
        .delay-2 { animation-delay: 0.2s; }
        .delay-3 { animation-delay: 0.3s; }

        /* === SECTION === */
        section { padding: 80px 0; }
        @media (max-width: 768px) { section { padding: 60px 0; } }

        /* === CARD HOVER === */
        .card-hover {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px -8px rgba(0,0,0,0.06);
        }

        /* === BUTTON === */
        .btn-primary {
            background: #4f46e5;
            color: #fff;
            padding: 0.7rem 2rem;
            border-radius: 9999px;
            font-weight: 600;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            border: none;
            text-decoration: none;
            font-size: 0.95rem;
        }
        .btn-primary:hover {
            background: #4338ca;
            transform: translateY(-2px);
            box-shadow: 0 8px 16px -6px rgba(79,70,229,0.25);
            color: #fff;
        }
        .btn-outline {
            background: transparent;
            color: #1f2937;
            padding: 0.7rem 2rem;
            border-radius: 9999px;
            font-weight: 600;
            border: 2px solid #e5e7eb;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
            font-size: 0.95rem;
        }
        .btn-outline:hover {
            border-color: #4f46e5;
            color: #4f46e5;
            background: rgba(79,70,229,0.04);
        }

        /* === ANIMASI LATAR === */
        .bg-animation {
            position: absolute;
            inset: 0;
            pointer-events: none;
            overflow: hidden;
            z-index: 0;
        }

        .bg-shape {
            position: absolute;
            border-radius: 50%;
            background: rgba(99, 102, 241, 0.05);
            animation: floatShape 20s ease-in-out infinite;
        }
        .bg-shape:nth-child(1) { width: 300px; height: 300px; top: -80px; right: -80px; animation-delay: 0s; }
        .bg-shape:nth-child(2) { width: 200px; height: 200px; bottom: -60px; left: -60px; animation-delay: 5s; background: rgba(139, 92, 246, 0.05); }
        .bg-shape:nth-child(3) { width: 150px; height: 150px; top: 40%; left: 70%; animation-delay: 10s; background: rgba(79, 70, 229, 0.04); }
        .bg-shape:nth-child(4) { width: 250px; height: 250px; top: 60%; left: -100px; animation-delay: 2s; background: rgba(99, 102, 241, 0.04); }
        .bg-shape:nth-child(5) { width: 120px; height: 120px; top: 10%; left: 10%; animation-delay: 7s; background: rgba(167, 139, 250, 0.06); }

        @keyframes floatShape {
            0%, 100% { transform: translate(0, 0) scale(1) rotate(0deg); }
            25% { transform: translate(40px, -50px) scale(1.05) rotate(5deg); }
            50% { transform: translate(-30px, 30px) scale(0.95) rotate(-5deg); }
            75% { transform: translate(50px, 20px) scale(1.02) rotate(3deg); }
        }

        /* === BINTANG & PARTIKEL === */
        .star {
            position: absolute;
            width: 4px;
            height: 4px;
            background: rgba(99, 102, 241, 0.4);
            border-radius: 50%;
            animation: twinkle 2.5s ease-in-out infinite alternate;
        }
        .star:nth-child(1) { top: 10%; left: 5%; animation-delay: 0.2s; width: 6px; height: 6px; }
        .star:nth-child(2) { top: 20%; right: 8%; animation-delay: 0.8s; width: 3px; height: 3px; }
        .star:nth-child(3) { top: 60%; left: 2%; animation-delay: 1.4s; width: 5px; height: 5px; }
        .star:nth-child(4) { bottom: 30%; right: 3%; animation-delay: 0.5s; width: 4px; height: 4px; }
        .star:nth-child(5) { top: 40%; left: 12%; animation-delay: 1.8s; width: 2px; height: 2px; background: rgba(139, 92, 246, 0.4); }
        .star:nth-child(6) { bottom: 15%; left: 20%; animation-delay: 0.3s; width: 7px; height: 7px; background: rgba(79, 70, 229, 0.3); }
        .star:nth-child(7) { top: 80%; right: 20%; animation-delay: 1.1s; width: 3px; height: 3px; background: rgba(124, 58, 237, 0.4); }
        .star:nth-child(8) { top: 5%; left: 40%; animation-delay: 2.2s; width: 5px; height: 5px; background: rgba(99, 102, 241, 0.3); }

        @keyframes twinkle {
            0% { opacity: 0.2; transform: scale(0.8); }
            100% { opacity: 1; transform: scale(1.2); }
        }

        /* === KARAKTER / IKON MELAYANG === */
        .float-icon {
            position: absolute;
            font-size: 3rem;
            opacity: 0.25;
            animation: floatIcon 10s ease-in-out infinite;
            filter: drop-shadow(0 4px 12px rgba(99,102,241,0.1));
        }
        .float-icon:nth-child(1) { top: 12%; left: 6%; animation-delay: 0s; font-size: 3.5rem; color: #6366f1; }
        .float-icon:nth-child(2) { top: 70%; right: 4%; animation-delay: 3s; font-size: 4rem; color: #8b5cf6; }
        .float-icon:nth-child(3) { bottom: 20%; left: 5%; animation-delay: 6s; font-size: 2.5rem; color: #4f46e5; }
        .float-icon:nth-child(4) { top: 40%; right: 12%; animation-delay: 9s; font-size: 3rem; color: #a78bfa; }
        .float-icon:nth-child(5) { top: 85%; left: 45%; animation-delay: 4.5s; font-size: 2rem; color: #818cf8; }

        @keyframes floatIcon {
            0%, 100% { transform: translateY(0) rotate(0deg); opacity: 0.25; }
            50% { transform: translateY(-30px) rotate(5deg); opacity: 0.5; }
        }

        /* === KARAKTER DOKTER (bergerak di pojok kanan) === */
        .doctor-char {
            position: fixed;
            bottom: 30px;
            right: 30px;
            font-size: 4.5rem;
            color: #6366f1;
            opacity: 0.2;
            animation: doctorWalk 6s ease-in-out infinite;
            pointer-events: none;
            z-index: 0;
            filter: drop-shadow(0 4px 20px rgba(99,102,241,0.15));
        }
        @keyframes doctorWalk {
            0%, 100% { transform: translateX(0) scaleX(1) rotate(0deg); }
            25% { transform: translateX(15px) scaleX(1) rotate(-2deg); }
            50% { transform: translateX(0) scaleX(-1) rotate(2deg); }
            75% { transform: translateX(-15px) scaleX(-1) rotate(-2deg); }
        }

        /* === KARAKTER ANAK (bermain di pojok kiri) === */
        .child-char {
            position: fixed;
            bottom: 30px;
            left: 30px;
            font-size: 4.5rem;
            color: #f59e0b;
            opacity: 0.25;
            animation: childJump 2.5s ease-in-out infinite;
            pointer-events: none;
            z-index: 0;
            filter: drop-shadow(0 4px 20px rgba(245,158,11,0.15));
        }
        .child-char .balloon {
            position: absolute;
            top: -60px;
            left: 50%;
            transform: translateX(-50%);
            font-size: 2.5rem;
            color: #ef4444;
            animation: balloonFloat 3s ease-in-out infinite;
        }
        @keyframes childJump {
            0%, 100% { transform: translateY(0) scale(1) rotate(0deg); }
            30% { transform: translateY(-25px) scale(1.05) rotate(-3deg); }
            60% { transform: translateY(0) scale(0.95) rotate(3deg); }
            80% { transform: translateY(-10px) scale(1.02) rotate(-1deg); }
        }
        @keyframes balloonFloat {
            0%, 100% { transform: translateX(-50%) translateY(0); }
            50% { transform: translateX(-50%) translateY(-15px); }
        }

        /* === TAMBAHAN: ILLUSTRASI TANGAN BESAR MEMEGANG ANAK (LINE ART) === */
        .hand-illustration {
            position: absolute;
            bottom: 5%;
            left: 2%;
            font-size: 22rem;
            color: rgba(99, 102, 241, 0.04);
            pointer-events: none;
            z-index: 0;
            animation: swingHand 8s ease-in-out infinite;
            transform-origin: bottom center;
            filter: drop-shadow(0 0 30px rgba(99,102,241,0.02));
        }
        .hand-illustration .fa-child {
            position: absolute;
            font-size: 5rem;
            bottom: 38%;
            right: 12%;
            color: rgba(245, 158, 11, 0.08);
            animation: childSwing 3s ease-in-out infinite;
        }
        .hand-illustration .fa-child::after {
            content: '';
            position: absolute;
            width: 30px;
            height: 30px;
            border: 2px dashed rgba(245, 158, 11, 0.1);
            border-radius: 50%;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            animation: pulseRing 2s ease-in-out infinite;
        }
        @keyframes swingHand {
            0%, 100% { transform: rotate(-6deg) translateY(0); }
            50% { transform: rotate(6deg) translateY(-12px); }
        }
        @keyframes childSwing {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            50% { transform: translate(8px, -10px) rotate(5deg); }
        }
        @keyframes pulseRing {
            0%, 100% { transform: translate(-50%, -50%) scale(0.8); opacity: 0.3; }
            50% { transform: translate(-50%, -50%) scale(1.2); opacity: 0.8; }
        }

        /* === TAMBAHAN: ANIME CHILD CHARACTERS (BERJALAN DI LAYAR) === */
        .walking-child {
            position: fixed;
            font-size: 3.5rem;
            opacity: 0.2;
            pointer-events: none;
            z-index: 0;
            filter: drop-shadow(0 4px 15px rgba(99,102,241,0.1));
        }
        .walking-child:nth-child(1) {
            bottom: 20%;
            left: -5%;
            color: #8b5cf6;
            animation: walkAcross 16s linear infinite;
        }
        .walking-child:nth-child(2) {
            top: 25%;
            right: -5%;
            color: #f59e0b;
            font-size: 3rem;
            animation: walkAcrossReverse 18s linear infinite;
            animation-delay: 3s;
        }
        .walking-child:nth-child(3) {
            bottom: 45%;
            left: -5%;
            color: #ec4899;
            font-size: 2.8rem;
            animation: walkAcross 22s linear infinite;
            animation-delay: 7s;
        }
        .walking-child .balloon-small {
            position: absolute;
            top: -45px;
            left: 50%;
            transform: translateX(-50%);
            font-size: 1.8rem;
            color: #ef4444;
            animation: balloonFloat 2.5s ease-in-out infinite;
        }
        .walking-child .balloon-small:nth-child(2) {
            color: #3b82f6;
            animation-delay: 0.8s;
            top: -55px;
            left: 30%;
        }

        @keyframes walkAcross {
            0% { transform: translateX(-10%) scaleX(1); }
            50% { transform: translateX(110vw) scaleX(1); }
            51% { transform: translateX(110vw) scaleX(-1); }
            100% { transform: translateX(-10%) scaleX(-1); }
        }
        @keyframes walkAcrossReverse {
            0% { transform: translateX(110vw) scaleX(-1); }
            50% { transform: translateX(-10%) scaleX(-1); }
            51% { transform: translateX(-10%) scaleX(1); }
            100% { transform: translateX(110vw) scaleX(1); }
        }

        /* === HERO SECTION OVERLAY === */
        .hero-wrapper {
            position: relative;
            overflow: hidden;
            background: white;
        }
        .hero-wrapper .bg-animation {
            z-index: 0;
        }
        .hero-wrapper .container {
            position: relative;
            z-index: 1;
        }

        /* === RESPONSIVE === */
        @media (max-width: 768px) {
            .float-icon { display: none; }
            .doctor-char { font-size: 3rem; bottom: 15px; right: 15px; }
            .child-char { font-size: 3rem; bottom: 15px; left: 15px; }
            .child-char .balloon { font-size: 1.8rem; top: -45px; }
            .bg-shape { display: none; }
            .walking-child { display: none; }
            .hand-illustration { font-size: 12rem; bottom: 0; left: -10%; }
            .hand-illustration .fa-child { font-size: 3rem; bottom: 35%; right: 15%; }
        }
    </style>
</head>
<body>

    <div class="min-h-screen flex flex-col">

        <!-- ===== NAVBAR ===== -->
        <nav class="bg-white border-b border-gray-100/80 sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16">
                    <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                        <div class="w-10 h-10 bg-blue-50 rounded-xl flex items-center justify-center">
                            <i class="fas fa-children text-blue-600 text-lg"></i>
                        </div>
                        <div>

                            <span class="text-lg font-extrabold text-blue-600">DeteksiDisleksia</span>
                        </div>
                    </a>

                    <div class="flex items-center gap-3">
                        <a href="{{ route('login') }}" class="px-5 py-2.5 text-sm font-semibold text-gray-600 hover:text-blue-600 transition hover:bg-blue-50 rounded-xl">
                            <i class="fas fa-sign-in-alt mr-2"></i> Login
                        </a>
                        <a href="{{ route('register') }}" class="px-5 py-2.5 text-sm font-semibold bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition shadow-sm hover:shadow-md hover:-translate-y-0.5">
                            <i class="fas fa-user-plus mr-2"></i> Register
                        </a>
                    </div>
                </div>
            </div>
        </nav>

        <!-- ===== HERO ===== -->
        <section class="hero-wrapper bg-white">
            <div class="bg-animation">
                <div class="bg-shape"></div>
                <div class="bg-shape"></div>
                <div class="bg-shape"></div>
                <div class="bg-shape"></div>
                <div class="bg-shape"></div>

                <div class="star"></div>
                <div class="star"></div>
                <div class="star"></div>
                <div class="star"></div>
                <div class="star"></div>
                <div class="star"></div>
                <div class="star"></div>
                <div class="star"></div>

                <div class="float-icon"><i class="fas fa-heartbeat"></i></div>
                <div class="float-icon"><i class="fas fa-baby"></i></div>
                <div class="float-icon"><i class="fas fa-stethoscope"></i></div>
                <div class="float-icon"><i class="fas fa-brain"></i></div>
                <div class="float-icon"><i class="fas fa-user-md"></i></div>

                <!-- ===== ILLUSTRASI TANGAN BESAR ===== -->
                <div class="hand-illustration">
                    <i class="fas fa-hand-holding-heart"></i>
                    <i class="fas fa-child"></i>
                </div>
            </div>

            <!-- ===== KARAKTER ANAK ANIME BERJALAN (3 karakter) ===== -->
            <div class="walking-child">
                <i class="fas fa-child"></i>
                <span class="balloon-small"><i class="fas fa-balloon"></i></span>
                <span class="balloon-small"><i class="fas fa-balloon"></i></span>
            </div>
            <div class="walking-child">
                <i class="fas fa-child"></i>
                <span class="balloon-small"><i class="fas fa-star"></i></span>
            </div>
            <div class="walking-child">
                <i class="fas fa-child"></i>
                <span class="balloon-small"><i class="fas fa-heart"></i></span>
            </div>

            <!-- Karakter Anak (pojok kiri bawah) -->
            <div class="child-char">
                <i class="fas fa-child"></i>
                <div class="balloon"><i class="fas fa-balloon"></i></div>
            </div>

            <!-- Karakter Dokter (pojok kanan bawah) -->
            <div class="doctor-char">
                <i class="fas fa-user-md"></i>
            </div>

            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-28 text-center relative z-10">
                <div class="inline-flex items-center gap-2.5 bg-blue-50 text-blue-700 px-4 py-2 rounded-full text-sm font-semibold border border-blue-100/50 mb-6 animate-fade-up">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-blue-500"></span>
                    </span>
                    <i class="fas fa-stethoscope mr-1"></i> Deteksi Dini Disleksia
                </div>

                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-gray-900 leading-tight animate-fade-up delay-1">
                    Deteksi Dini
                    <span class="text-blue-600">Disleksia</span>
                    <br>
                    dengan Metode
                    <span class="text-blue-600">Teorema Bayes</span>
                </h1>

                <p class="mt-6 text-lg text-gray-600 max-w-2xl mx-auto animate-fade-up delay-2">
                    Sistem pakar untuk mendeteksi kemungkinan disleksia pada anak secara dini, mudah, dan akurat.
                </p>

                <div class="mt-10 flex flex-wrap justify-center gap-4 animate-fade-up delay-3">
                    <a href="{{ route('register') }}" class="btn-primary">
                        <i class="fas fa-rocket"></i> Mulai Deteksi Sekarang
                        <i class="fas fa-arrow-right text-sm"></i>
                    </a>
                    <a href="#panduan" class="btn-outline">
                        <i class="fas fa-book-open"></i> Lihat Panduan
                    </a>
                </div>

                <div class="mt-16 grid grid-cols-1 sm:grid-cols-2 gap-8 border-t border-gray-100 pt-10 max-w-2xl mx-auto animate-fade-up delay-3">
                    <div>
                        <div class="text-3xl font-extrabold text-blue-600">15+</div>
                        <div class="text-sm text-gray-500">Indikator Gejala</div>
                    </div>
                    <div>
                        <div class="text-3xl font-extrabold text-blue-600">95%</div>
                        <div class="text-sm text-gray-500">Akurasi Sistem</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===== INFORMASI ===== -->
        <section class="bg-gray-50/50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-14" data-aos="fade-up">
                    <span class="inline-block px-4 py-1.5 bg-blue-50 text-blue-700 rounded-full text-sm font-semibold mb-4">
                        <i class="fas fa-graduation-cap mr-2"></i> Edukasi
                    </span>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900">Apa Itu Disleksia?</h2>
                    <p class="text-gray-500 mt-2 text-lg max-w-2xl mx-auto">Kenali ciri-ciri dan pentingnya deteksi dini</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="bg-white rounded-2xl p-8 border border-gray-100 card-hover" data-aos="fade-up" data-aos-delay="50">
                        <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center text-blue-600 text-2xl mb-5">
                            <i class="fas fa-book-open"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3">Apa Itu Disleksia?</h3>
                        <p class="text-gray-600 leading-relaxed text-sm">
                            Disleksia adalah gangguan belajar yang mempengaruhi kemampuan membaca, menulis, dan mengeja. Bukan masalah kecerdasan, melainkan perbedaan cara otak memproses informasi.
                        </p>
                    </div>

                    <div class="bg-white rounded-2xl p-8 border border-gray-100 card-hover" data-aos="fade-up" data-aos-delay="100">
                        <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center text-blue-600 text-2xl mb-5">
                            <i class="fas fa-list-ul"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3">Ciri-Ciri</h3>
                        <ul class="text-gray-600 space-y-2 text-sm">
                            <li class="flex items-start gap-2"><span class="text-blue-500 mt-1">•</span> Kesulitan mengenali huruf</li>
                            <li class="flex items-start gap-2"><span class="text-blue-500 mt-1">•</span> Membaca terbalik (b/d, p/q)</li>
                            <li class="flex items-start gap-2"><span class="text-blue-500 mt-1">•</span> Kesulitan mengeja</li>
                            <li class="flex items-start gap-2"><span class="text-blue-500 mt-1">•</span> Lambat membaca</li>
                        </ul>
                    </div>

                    <div class="bg-white rounded-2xl p-8 border border-gray-100 card-hover" data-aos="fade-up" data-aos-delay="150">
                        <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center text-blue-600 text-2xl mb-5">
                            <i class="fas fa-star"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3">Deteksi Dini</h3>
                        <p class="text-gray-600 leading-relaxed text-sm">
                            Deteksi dini memungkinkan intervensi lebih awal, meningkatkan hasil belajar, dan mencegah dampak psikologis. Semakin cepat diketahui, semakin baik penanganannya.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===== TENTANG KAMI & PANDUAN ===== -->
        <section class="bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">
                    <div data-aos="fade-right">
                        <span class="inline-block px-4 py-1.5 bg-blue-50 text-blue-700 rounded-full text-sm font-semibold mb-4">
                            <i class="fas fa-info-circle mr-2"></i> Tentang Kami
                        </span>
                        <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900 mb-6">Siapa Kami?</h2>
                        <p class="text-gray-600 leading-relaxed text-lg">
                            Sistem Pakar Deteksi Disleksia dikembangkan oleh tim ahli psikologi dan teknologi informasi untuk membantu orang tua dan guru dalam mendeteksi dini disleksia pada anak.
                        </p>
                        <p class="text-gray-600 leading-relaxed mt-4">
                            Kami berkomitmen untuk menyediakan alat screening yang akurat, mudah digunakan, dan dapat diakses oleh semua kalangan.
                        </p>
                        <div class="mt-8 flex flex-wrap gap-4">
                            <div class="flex items-center gap-3 bg-gray-50 px-5 py-3 rounded-xl border border-gray-100">
                                <i class="fas fa-user-md text-2xl text-blue-500"></i>
                                <span class="text-sm font-semibold text-gray-700">Tim Psikolog</span>
                            </div>
                            <div class="flex items-center gap-3 bg-gray-50 px-5 py-3 rounded-xl border border-gray-100">
                                <i class="fas fa-laptop-code text-2xl text-blue-500"></i>
                                <span class="text-sm font-semibold text-gray-700">Tim IT</span>
                            </div>
                            <div class="flex items-center gap-3 bg-gray-50 px-5 py-3 rounded-xl border border-gray-100">
                                <i class="fas fa-flask text-2xl text-blue-500"></i>
                                <span class="text-sm font-semibold text-gray-700">Peneliti</span>
                            </div>
                        </div>
                    </div>

                    <div id="panduan" data-aos="fade-left">
                        <span class="inline-block px-4 py-1.5 bg-blue-50 text-blue-700 rounded-full text-sm font-semibold mb-4">
                            <i class="fas fa-compass mr-2"></i> Panduan
                        </span>
                        <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900 mb-6">Cara Penggunaan</h2>
                        <div class="space-y-4">
                            <div class="flex items-start gap-5 p-4 bg-white rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition hover:border-blue-200">
                                <div class="w-10 h-10 bg-blue-100 text-blue-700 rounded-xl flex items-center justify-center font-extrabold text-sm flex-shrink-0">1</div>
                                <div>
                                    <h4 class="font-bold text-gray-800">Daftar Akun</h4>
                                    <p class="text-sm text-gray-500">Register sebagai orang tua atau guru</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-5 p-4 bg-white rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition hover:border-blue-200">
                                <div class="w-10 h-10 bg-blue-100 text-blue-700 rounded-xl flex items-center justify-center font-extrabold text-sm flex-shrink-0">2</div>
                                <div>
                                    <h4 class="font-bold text-gray-800">Input Data Anak</h4>
                                    <p class="text-sm text-gray-500">Tambahkan profil anak yang akan dites</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-5 p-4 bg-white rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition hover:border-blue-200">
                                <div class="w-10 h-10 bg-blue-100 text-blue-700 rounded-xl flex items-center justify-center font-extrabold text-sm flex-shrink-0">3</div>
                                <div>
                                    <h4 class="font-bold text-gray-800">Mulai Konsultasi</h4>
                                    <p class="text-sm text-gray-500">Pilih gejala yang muncul pada anak</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-5 p-4 bg-white rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition hover:border-blue-200">
                                <div class="w-10 h-10 bg-blue-100 text-blue-700 rounded-xl flex items-center justify-center font-extrabold text-sm flex-shrink-0">4</div>
                                <div>
                                    <h4 class="font-bold text-gray-800">Lihat Hasil</h4>
                                    <p class="text-sm text-gray-500">Dapatkan hasil diagnosa dan rekomendasi</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===== CTA ===== -->
        <section class="bg-gray-50/50">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center" data-aos="zoom-in">
                <div class="bg-white border border-gray-100 rounded-3xl p-10 lg:p-16 shadow-sm">
                    <div class="text-5xl mb-4 text-blue-500">
                        <i class="fas fa-rocket"></i>
                    </div>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900 mb-4">Siap Mendeteksi Disleksia?</h2>
                    <p class="text-gray-500 text-lg mb-8 max-w-2xl mx-auto">
                        Mulai deteksi dini sekarang dan dapatkan hasil yang akurat untuk perkembangan anak Anda.
                    </p>
                    <a href="{{ route('register') }}" class="inline-flex items-center gap-2 px-10 py-4 bg-blue-600 text-white rounded-full hover:bg-blue-700 transition font-extrabold shadow-md hover:shadow-lg hover:-translate-y-1 text-lg">
                        <i class="fas fa-rocket"></i> Mulai Deteksi Sekarang
                        <i class="fas fa-arrow-right text-sm"></i>
                    </a>
                </div>
            </div>
        </section>

        <!-- ===== FOOTER ===== -->
        <footer class="border-t border-gray-100 py-8 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col sm:flex-row justify-between items-center gap-6">
                    <div class="flex items-center gap-3">
                        <i class="fas fa-children text-2xl text-blue-500"></i>
                        <span class="text-sm font-bold text-gray-700">DeteksiDisleksia</span>
                    </div>
                    <div class="text-sm text-gray-500">&copy; {{ date('Y') }} All rights reserved.</div>
                    <div class="flex gap-6 text-sm text-gray-500">
                        <a href="#tentang" class="hover:text-blue-600 transition">Tentang</a>
                        <a href="#" class="hover:text-blue-600 transition">Kontak</a>
                        <a href="#" class="hover:text-blue-600 transition">Privasi</a>
                    </div>
                </div>
                <div class="text-center text-xs text-gray-400 mt-6">
                    <i class="fas fa-heart text-red-400 mr-1"></i> Dibangun untuk deteksi dini disleksia
                </div>
            </div>
        </footer>
    </div>

    <!-- ===== SCRIPTS ===== -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            AOS.init({
                duration: 600,
                once: true,
                easing: 'ease-in-out'
            });
        });
    </script>
</body>
</html>