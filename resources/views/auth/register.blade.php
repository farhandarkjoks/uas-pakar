<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Sistem Pakar Disleksia') }} - Register</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    <!-- ====== CDN ====== -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        /* ===== RESET & BASE ===== */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Figtree', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            overflow: hidden;
            position: relative;
            background: #f8f9fc;
        }

        /* ===== LATAR BELAKANG DENGAN ANIMASI ===== */
        .bg-animation {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            overflow: hidden;
            pointer-events: none;
            background: linear-gradient(135deg, #f8f9fc 0%, #eef1f5 100%);
        }

        /* ===== GRADIEN HALUS BERGERAK ===== */
        .bg-gradient-move {
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at 20% 30%, rgba(99, 102, 241, 0.05) 0%, transparent 50%),
                        radial-gradient(circle at 80% 70%, rgba(139, 92, 246, 0.04) 0%, transparent 50%);
            animation: gradientFloat 12s ease-in-out infinite alternate;
        }
        @keyframes gradientFloat {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(20px, -10px) scale(1.05); }
        }

        /* ===== FLOATING SHAPES ===== */
        .shape {
            position: absolute;
            border-radius: 50%;
            opacity: 0.15;
            animation: floatShape 10s ease-in-out infinite;
        }
        .shape-1 {
            width: 300px;
            height: 300px;
            top: -80px;
            right: -50px;
            background: #6366f1;
            animation-duration: 14s;
            opacity: 0.08;
        }
        .shape-2 {
            width: 200px;
            height: 200px;
            bottom: -40px;
            left: -40px;
            background: #8b5cf6;
            animation-duration: 12s;
            animation-delay: 2s;
            opacity: 0.07;
        }
        .shape-3 {
            width: 150px;
            height: 150px;
            top: 40%;
            left: 10%;
            background: #4f46e5;
            animation-duration: 16s;
            animation-delay: 4s;
            opacity: 0.06;
        }
        .shape-4 {
            width: 100px;
            height: 100px;
            top: 20%;
            right: 20%;
            background: #a78bfa;
            animation-duration: 8s;
            animation-delay: 1s;
            opacity: 0.1;
        }
        .shape-5 {
            width: 180px;
            height: 180px;
            bottom: 30%;
            right: 10%;
            background: #818cf8;
            animation-duration: 15s;
            animation-delay: 3s;
            opacity: 0.06;
        }

        @keyframes floatShape {
            0%, 100% { transform: translate(0, 0) scale(1) rotate(0deg); }
            25% { transform: translate(30px, -20px) scale(1.1) rotate(5deg); }
            50% { transform: translate(-20px, 30px) scale(0.9) rotate(-3deg); }
            75% { transform: translate(20px, 15px) scale(1.05) rotate(4deg); }
        }

        /* ===== PARTIKEL KECIL ===== */
        .particle {
            position: absolute;
            border-radius: 50%;
            background: rgba(99, 102, 241, 0.12);
            animation: floatParticle 6s ease-in-out infinite;
        }
        .particle:nth-child(1) { width: 8px; height: 8px; top: 10%; left: 15%; animation-delay: 0s; }
        .particle:nth-child(2) { width: 6px; height: 6px; top: 25%; right: 20%; animation-delay: 1.2s; }
        .particle:nth-child(3) { width: 10px; height: 10px; bottom: 20%; left: 25%; animation-delay: 2.4s; }
        .particle:nth-child(4) { width: 5px; height: 5px; top: 60%; right: 15%; animation-delay: 0.6s; }
        .particle:nth-child(5) { width: 7px; height: 7px; top: 40%; left: 5%; animation-delay: 1.8s; }
        .particle:nth-child(6) { width: 9px; height: 9px; bottom: 10%; right: 40%; animation-delay: 3s; }
        .particle:nth-child(7) { width: 4px; height: 4px; top: 80%; left: 60%; animation-delay: 0.3s; }
        .particle:nth-child(8) { width: 6px; height: 6px; top: 5%; right: 50%; animation-delay: 2s; }

        @keyframes floatParticle {
            0%, 100% { transform: translateY(0) scale(1); opacity: 0.2; }
            50% { transform: translateY(-25px) scale(1.4); opacity: 0.6; }
        }

        /* ===== KARAKTER ANAK ===== */
        .character-wrapper {
            position: fixed;
            bottom: 30px;
            right: 40px;
            z-index: 1;
            pointer-events: none;
        }

        .character {
            font-size: 72px;
            color: #6366f1;
            filter: drop-shadow(0 8px 25px rgba(99, 102, 241, 0.15));
            animation: jumpWalk 3s ease-in-out infinite;
            position: relative;
        }

        .character i {
            display: block;
            animation: tilt 1.5s ease-in-out infinite;
        }

        .shadow {
            width: 40px;
            height: 6px;
            background: rgba(0, 0, 0, 0.06);
            border-radius: 50%;
            margin: -6px auto 0;
            animation: shadowPulse 1.5s ease-in-out infinite;
        }

        .cloud {
            position: absolute;
            font-size: 28px;
            color: rgba(99, 102, 241, 0.08);
            animation: floatCloud 8s ease-in-out infinite;
        }
        .cloud-1 { top: -50px; left: -60px; animation-delay: 0s; }
        .cloud-2 { top: -80px; right: -30px; animation-delay: 2s; font-size: 20px; }
        .cloud-3 { bottom: 10px; left: -100px; animation-delay: 4s; font-size: 24px; }

        .star {
            position: absolute;
            font-size: 14px;
            color: #fbbf24;
            filter: drop-shadow(0 0 8px rgba(251, 191, 36, 0.2));
            animation: twinkle 2.5s ease-in-out infinite;
        }
        .star-1 { top: -30px; right: -20px; animation-delay: 0.5s; }
        .star-2 { top: -60px; left: -40px; animation-delay: 1.2s; font-size: 10px; }

        @keyframes jumpWalk {
            0%, 100% { transform: translateY(0) scale(1); }
            30% { transform: translateY(-16px) scale(1.02); }
            60% { transform: translateY(0) scale(0.98); }
            80% { transform: translateY(-8px) scale(1.01); }
        }
        @keyframes tilt {
            0%, 100% { transform: rotate(-4deg) scaleX(1); }
            50% { transform: rotate(4deg) scaleX(-1); }
        }
        @keyframes shadowPulse {
            0%, 100% { transform: scale(1); opacity: 0.4; }
            50% { transform: scale(0.7); opacity: 0.2; }
        }
        @keyframes floatCloud {
            0%, 100% { transform: translateX(0); }
            50% { transform: translateX(20px); }
        }
        @keyframes twinkle {
            0%, 100% { opacity: 0.3; transform: scale(0.8); }
            50% { opacity: 1; transform: scale(1.2); }
        }

        /* ===== CARD REGISTER ===== */
        .register-card {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 460px;
            max-height: 95vh;
            overflow-y: auto;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-radius: 32px;
            padding: 36px 30px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.04), 0 0 0 1px rgba(255, 255, 255, 0.8);
            border: 1px solid rgba(255, 255, 255, 0.9);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .register-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.06), 0 0 0 1px rgba(255, 255, 255, 0.9);
        }
        .register-card::-webkit-scrollbar {
            width: 4px;
        }
        .register-card::-webkit-scrollbar-track {
            background: transparent;
        }
        .register-card::-webkit-scrollbar-thumb {
            background: rgba(99, 102, 241, 0.2);
            border-radius: 10px;
        }

        .register-header {
            text-align: center;
            margin-bottom: 28px;
        }
        .register-header .icon {
            font-size: 44px;
            color: #6366f1;
            background: rgba(99, 102, 241, 0.08);
            width: 76px;
            height: 76px;
            border-radius: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 14px;
            box-shadow: 0 6px 16px rgba(99, 102, 241, 0.06);
            transition: transform 0.3s ease;
        }
        .register-header .icon:hover {
            transform: scale(1.05) rotate(-3deg);
        }
        .register-header h1 {
            font-size: 24px;
            font-weight: 800;
            color: #1a1a2e;
            letter-spacing: -0.5px;
        }
        .register-header p {
            color: #6b7280;
            font-size: 14px;
            margin-top: 4px;
        }

        .walking-icon {
            display: inline-block;
            animation: walkInPlace 1.2s ease-in-out infinite;
            color: #6366f1;
        }
        @keyframes walkInPlace {
            0% { transform: translateY(0) rotate(-3deg) scaleX(1); }
            25% { transform: translateY(-6px) rotate(2deg) scaleX(1); }
            50% { transform: translateY(0) rotate(-2deg) scaleX(-1); }
            75% { transform: translateY(-6px) rotate(3deg) scaleX(-1); }
            100% { transform: translateY(0) rotate(-3deg) scaleX(1); }
        }

        /* ===== FORM ===== */
        .form-group {
            margin-bottom: 16px;
        }
        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #1a1a2e;
            margin-bottom: 5px;
        }
        .form-group label i {
            margin-right: 6px;
            color: #6366f1;
        }
        .form-group input {
            width: 100%;
            padding: 11px 15px;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            font-size: 14px;
            background: #fafafa;
            transition: all 0.2s ease;
            outline: none;
            color: #1a1a2e;
        }
        .form-group input::placeholder {
            color: #9ca3af;
        }
        .form-group input:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.08);
            background: #ffffff;
        }

        .form-error {
            margin-top: 4px;
            font-size: 12px;
            color: #ef4444;
            display: flex;
            align-items: center;
            gap: 4px;
        }
        .form-error i {
            font-size: 12px;
        }

        .btn-register {
            width: 100%;
            padding: 13px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            border: none;
            border-radius: 14px;
            color: white;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 6px 20px rgba(99, 102, 241, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 4px;
        }
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(99, 102, 241, 0.25);
        }
        .btn-register:active {
            transform: scale(0.97);
        }

        .login-link {
            text-align: center;
            margin-top: 18px;
            font-size: 14px;
            color: #6b7280;
        }
        .login-link a {
            color: #6366f1;
            font-weight: 600;
            text-decoration: none;
            transition: color 0.2s;
        }
        .login-link a:hover {
            color: #4f46e5;
            text-decoration: underline;
        }

        .session-status {
            margin-bottom: 18px;
            padding: 10px 14px;
            background: #ecfdf5;
            border: 1px solid #d1fae5;
            border-radius: 14px;
            color: #065f46;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .session-status i {
            color: #10b981;
            font-size: 18px;
        }

        /* Error umum */
        .general-error {
            margin-bottom: 16px;
            padding: 10px 14px;
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 14px;
            color: #991b1b;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .general-error i {
            color: #ef4444;
            font-size: 18px;
        }

        @media (max-width: 480px) {
            .register-card { padding: 24px 16px; max-height: 98vh; }
            .character-wrapper { bottom: 10px; right: 10px; }
            .character { font-size: 48px; }
            .register-header .icon { width: 60px; height: 60px; font-size: 32px; }
            .cloud { display: none; }
            .shape { display: none; }
        }

        [data-aos] {
            pointer-events: auto;
        }
    </style>
</head>
<body>

    <!-- ===== LATAR BELAKANG ===== -->
    <div class="bg-animation">
        <div class="bg-gradient-move"></div>

        <!-- Floating Shapes -->
        <div class="shape shape-1"></div>
        <div class="shape shape-2"></div>
        <div class="shape shape-3"></div>
        <div class="shape shape-4"></div>
        <div class="shape shape-5"></div>

        <!-- Partikel kecil -->
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
    </div>

    <!-- ===== KARAKTER ANAK ===== -->
    <div class="character-wrapper" data-aos="fade-left" data-aos-duration="1500">
        <div class="character">
            <i class="fas fa-child"></i>
            <div class="shadow"></div>
        </div>
        <div class="cloud cloud-1"><i class="fas fa-cloud"></i></div>
        <div class="cloud cloud-2"><i class="fas fa-cloud"></i></div>
        <div class="cloud cloud-3"><i class="fas fa-cloud"></i></div>
        <div class="star star-1"><i class="fas fa-star"></i></div>
        <div class="star star-2"><i class="fas fa-star"></i></div>
    </div>

    <!-- ===== REGISTER CARD ===== -->
    <div class="register-card" data-aos="fade-up" data-aos-duration="800" data-aos-delay="100">

        <div class="register-header">
            <div class="icon" data-aos="zoom-in" data-aos-duration="600" data-aos-delay="200">
                <i class="fas fa-child walking-icon"></i>
            </div>
            <h1>Buat Akun</h1>
            <p>Daftar sekarang untuk mulai deteksi dini</p>
        </div>

        @if ($errors->any())
            <div class="general-error">
                <i class="fas fa-exclamation-circle"></i>
                Terjadi kesalahan pada form
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}" data-aos="fade-up" data-aos-delay="300">
            @csrf

            <!-- Name -->
            <div class="form-group">
                <label for="name"><i class="fas fa-user"></i> Nama Lengkap</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="Masukkan nama lengkap" required autofocus autocomplete="name">
                @error('name')
                    <span class="form-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</span>
                @enderror
            </div>

            <!-- Email -->
            <div class="form-group">
                <label for="email"><i class="fas fa-envelope"></i> Alamat Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="Masukkan email" required autocomplete="username">
                @error('email')
                    <span class="form-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</span>
                @enderror
            </div>

            <!-- Password -->
            <div class="form-group">
                <label for="password"><i class="fas fa-lock"></i> Password</label>
                <input id="password" type="password" name="password" placeholder="Buat password (min. 8 karakter)" required autocomplete="new-password">
                @error('password')
                    <span class="form-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</span>
                @enderror
            </div>

            <!-- Confirm Password -->
            <div class="form-group">
                <label for="password_confirmation"><i class="fas fa-check-circle"></i> Konfirmasi Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" placeholder="Ulangi password" required autocomplete="new-password">
                @error('password_confirmation')
                    <span class="form-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</span>
                @enderror
            </div>

            <!-- Submit -->
            <button type="submit" class="btn-register">
                <i class="fas fa-user-plus fa-beat-fade"></i> Daftar
            </button>

            <!-- Login Link -->
            <div class="login-link">
                Sudah punya akun? <a href="{{ route('login') }}">Masuk sekarang</a>
            </div>
        </form>

    </div>

    <!-- ===== SCRIPTS ===== -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            AOS.init({
                duration: 800,
                once: true,
                easing: 'ease-in-out'
            });
        });
    </script>

</body>
</html>