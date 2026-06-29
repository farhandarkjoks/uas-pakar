@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<div class="space-y-6">
    <!-- Header dengan Background Gradient -->
    <div class="relative overflow-hidden bg-gradient-to-r from-indigo-600 via-indigo-700 to-purple-700 rounded-2xl p-6 sm:p-8 text-white">
        <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
        <div class="absolute bottom-0 left-0 w-48 h-48 bg-purple-400/20 rounded-full blur-3xl translate-y-1/2 -translate-x-1/2"></div>
        
        <div class="relative flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl sm:text-3xl font-extrabold">Selamat Datang, {{ Auth::user()->name }}!</h2>
                <p class="text-indigo-200 mt-1 text-sm">Berikut adalah ringkasan sistem pakar deteksi disleksia.</p>
            </div>
            <div class="flex items-center gap-3 flex-wrap">
                <span class="px-4 py-1.5 bg-white/20 backdrop-blur-sm text-white rounded-full text-xs font-semibold border border-white/20 flex items-center gap-1.5">
                    <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
                    Sistem Aktif
                </span>
                <span class="px-4 py-1.5 bg-white/10 backdrop-blur-sm text-white/80 rounded-full text-xs border border-white/10">
                    {{ now()->format('d M Y, H:i') }}
                </span>
            </div>
        </div>
    </div>

    <!-- Statistik Utama -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total User -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-medium">Total User</p>
                    <h3 class="text-3xl font-extrabold text-gray-800 mt-1 group-hover:text-indigo-600 transition">{{ $totalUsers ?? 0 }}</h3>
                </div>
                <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-xl flex items-center justify-center text-white text-xl shadow-lg shadow-indigo-200 group-hover:scale-110 transition">
                    👥
                </div>
            </div>
            <div class="mt-3 flex items-center gap-2 text-xs">
                <span class="text-green-600 font-medium">● {{ $userAktif ?? 0 }}</span>
                <span class="text-gray-400">aktif</span>
            </div>
        </div>

        <!-- Total Gejala -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-medium">Total Gejala</p>
                    <h3 class="text-3xl font-extrabold text-gray-800 mt-1 group-hover:text-blue-600 transition">{{ $totalGejala ?? 0 }}</h3>
                </div>
                <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center text-white text-xl shadow-lg shadow-blue-200 group-hover:scale-110 transition">
                    🩺
                </div>
            </div>
            <div class="mt-3 flex items-center gap-2 text-xs">
                <span class="text-blue-600 font-medium">● {{ $gejalaAktif ?? 0 }}</span>
                <span class="text-gray-400">aktif</span>
            </div>
        </div>

        <!-- Total Konsultasi -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-medium">Total Konsultasi</p>
                    <h3 class="text-3xl font-extrabold text-gray-800 mt-1 group-hover:text-emerald-600 transition">{{ $totalKonsultasi ?? 0 }}</h3>
                </div>
                <div class="w-12 h-12 bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-xl flex items-center justify-center text-white text-xl shadow-lg shadow-emerald-200 group-hover:scale-110 transition">
                    📋
                </div>
            </div>
            <div class="mt-3 flex items-center gap-2 text-xs">
                <span class="text-emerald-600 font-medium">● {{ $konsultasiHariIni ?? 0 }}</span>
                <span class="text-gray-400">hari ini</span>
            </div>
        </div>

        <!-- Total Anak -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-medium">Total Anak</p>
                    <h3 class="text-3xl font-extrabold text-gray-800 mt-1 group-hover:text-purple-600 transition">{{ $totalAnak ?? 0 }}</h3>
                </div>
                <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center text-white text-xl shadow-lg shadow-purple-200 group-hover:scale-110 transition">
                    👶
                </div>
            </div>
            <div class="mt-3 flex items-center gap-2 text-xs">
                <span class="text-purple-600 font-medium">● {{ $anakBaru ?? 0 }}</span>
                <span class="text-gray-400">baru bulan ini</span>
            </div>
        </div>
    </div>

    <!-- Distribusi Hasil & Konsultasi Terbaru -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Distribusi Hasil -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-5">
                <h3 class="font-bold text-gray-800 flex items-center gap-2">
                    <span>📊</span> Distribusi Hasil Diagnosa
                </h3>
                <span class="text-xs text-gray-400 bg-gray-50 px-3 py-1 rounded-full">Total: {{ $totalKonsultasi ?? 0 }}</span>
            </div>
            <div class="space-y-4">
                <div>
                    <div class="flex justify-between text-sm mb-1.5">
                        <span class="text-gray-600">🔴 Risiko Tinggi (>75%)</span>
                        <span class="font-bold text-red-600">{{ $distribusiHasil['tinggi'] ?? 0 }}</span>
                    </div>
                    <div class="w-full bg-gray-100 rounded-full h-2.5">
                        <div class="bg-gradient-to-r from-red-400 to-red-600 h-2.5 rounded-full transition-all duration-1000" 
                             style="width: {{ ($totalKonsultasi ?? 1) > 0 ? (($distribusiHasil['tinggi'] ?? 0) / $totalKonsultasi) * 100 : 0 }}%">
                        </div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between text-sm mb-1.5">
                        <span class="text-gray-600">🟡 Risiko Sedang (40-75%)</span>
                        <span class="font-bold text-amber-600">{{ $distribusiHasil['sedang'] ?? 0 }}</span>
                    </div>
                    <div class="w-full bg-gray-100 rounded-full h-2.5">
                        <div class="bg-gradient-to-r from-amber-400 to-amber-600 h-2.5 rounded-full transition-all duration-1000" 
                             style="width: {{ ($totalKonsultasi ?? 1) > 0 ? (($distribusiHasil['sedang'] ?? 0) / $totalKonsultasi) * 100 : 0 }}%">
                        </div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between text-sm mb-1.5">
                        <span class="text-gray-600">🟢 Risiko Rendah (<40%)</span>
                        <span class="font-bold text-green-600">{{ $distribusiHasil['rendah'] ?? 0 }}</span>
                    </div>
                    <div class="w-full bg-gray-100 rounded-full h-2.5">
                        <div class="bg-gradient-to-r from-green-400 to-green-600 h-2.5 rounded-full transition-all duration-1000" 
                             style="width: {{ ($totalKonsultasi ?? 1) > 0 ? (($distribusiHasil['rendah'] ?? 0) / $totalKonsultasi) * 100 : 0 }}%">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Konsultasi Terbaru -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-5">
                <h3 class="font-bold text-gray-800 flex items-center gap-2">
                    <span>📋</span> Konsultasi Terbaru
                </h3>
                <a href="#" class="text-xs text-indigo-600 hover:text-indigo-800 font-medium hover:underline">
                    Lihat Semua →
                </a>
            </div>
            <div class="space-y-3 max-h-72 overflow-y-auto pr-1">
                @forelse($konsultasiTerbaru ?? [] as $item)
                    <div class="flex items-center justify-between p-3 bg-gray-50/80 rounded-xl hover:bg-indigo-50/50 transition group border border-transparent hover:border-indigo-100">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-indigo-100 to-indigo-200 text-indigo-700 flex items-center justify-center font-bold text-sm">
                                {{ Str::upper(Str::substr($item->anak->nama ?? '?', 0, 1)) }}
                            </div>
                            <div>
                                <p class="font-medium text-sm text-gray-800 group-hover:text-indigo-700 transition">
                                    {{ $item->anak->nama ?? 'Tidak diketahui' }}
                                </p>
                                <p class="text-xs text-gray-400">{{ $item->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="text-sm font-bold 
                                {{ ($item->hasil_bayes ?? 0) >= 75 ? 'text-red-600' : 
                                   (($item->hasil_bayes ?? 0) >= 40 ? 'text-amber-600' : 'text-green-600') }}">
                                {{ $item->hasil_bayes ?? 0 }}%
                            </span>
                            <br>
                            <span class="text-xs text-gray-400">by {{ $item->user->name ?? 'Unknown' }}</span>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-10">
                        <div class="text-6xl mb-3">📭</div>
                        <p class="text-sm text-gray-400">Belum ada data konsultasi.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Manajemen Sistem -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="{{ route('admin.gejala.index') }}" 
           class="group bg-white p-5 rounded-2xl shadow-sm border border-gray-100 hover:shadow-lg hover:border-indigo-300 hover:-translate-y-1 transition-all duration-300">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-gradient-to-br from-blue-400 to-blue-600 rounded-xl flex items-center justify-center text-white text-xl shadow-lg shadow-blue-200 group-hover:scale-110 transition">
                    📋
                </div>
                <div>
                    <h4 class="font-semibold text-gray-800 group-hover:text-indigo-600 transition">Kelola Gejala</h4>
                    <p class="text-xs text-gray-400">Tambah/edit data gejala</p>
                </div>
            </div>
        </a>

        <a href="#" 
           class="group bg-white p-5 rounded-2xl shadow-sm border border-gray-100 hover:shadow-lg hover:border-indigo-300 hover:-translate-y-1 transition-all duration-300">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-gradient-to-br from-purple-400 to-purple-600 rounded-xl flex items-center justify-center text-white text-xl shadow-lg shadow-purple-200 group-hover:scale-110 transition">
                    🧠
                </div>
                <div>
                    <h4 class="font-semibold text-gray-800 group-hover:text-indigo-600 transition">Basis Pengetahuan</h4>
                    <p class="text-xs text-gray-400">Kelola aturan & bobot</p>
                </div>
            </div>
        </a>

        <a href="#" 
           class="group bg-white p-5 rounded-2xl shadow-sm border border-gray-100 hover:shadow-lg hover:border-indigo-300 hover:-translate-y-1 transition-all duration-300">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-gradient-to-br from-emerald-400 to-emerald-600 rounded-xl flex items-center justify-center text-white text-xl shadow-lg shadow-emerald-200 group-hover:scale-110 transition">
                    👥
                </div>
                <div>
                    <h4 class="font-semibold text-gray-800 group-hover:text-indigo-600 transition">Manajemen User</h4>
                    <p class="text-xs text-gray-400">Data wali/guru & admin</p>
                </div>
            </div>
        </a>

        <a href="#" 
           class="group bg-white p-5 rounded-2xl shadow-sm border border-gray-100 hover:shadow-lg hover:border-indigo-300 hover:-translate-y-1 transition-all duration-300">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-gradient-to-br from-amber-400 to-amber-600 rounded-xl flex items-center justify-center text-white text-xl shadow-lg shadow-amber-200 group-hover:scale-110 transition">
                    📊
                </div>
                <div>
                    <h4 class="font-semibold text-gray-800 group-hover:text-indigo-600 transition">Laporan</h4>
                    <p class="text-xs text-gray-400">Export data & statistik</p>
                </div>
            </div>
        </a>
    </div>

    <!-- Info Sistem -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="bg-gradient-to-br from-amber-50 to-orange-50 border border-amber-200/50 p-4 rounded-2xl">
            <div class="flex items-start gap-3">
                <span class="text-2xl">💡</span>
                <div>
                    <h4 class="font-semibold text-amber-800 text-sm">Tips Admin</h4>
                    <p class="text-xs text-amber-700 mt-1">
                        Pastikan data gejala dan bobot selalu diperbarui untuk akurasi sistem yang maksimal.
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-blue-50 to-indigo-50 border border-blue-200/50 p-4 rounded-2xl">
            <div class="flex items-start gap-3">
                <span class="text-2xl">📌</span>
                <div>
                    <h4 class="font-semibold text-blue-800 text-sm">Statistik Sistem</h4>
                    <p class="text-xs text-blue-700 mt-1">
                        Total {{ $totalKonsultasi ?? 0 }} konsultasi dari {{ $totalUsers ?? 0 }} user dengan {{ $totalGejala ?? 0 }} gejala.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection