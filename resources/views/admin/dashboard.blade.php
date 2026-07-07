@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<div class="space-y-8">
    <!-- Header -->
    <div class="relative overflow-hidden bg-gradient-to-r from-indigo-600 via-indigo-700 to-violet-800 rounded-2xl p-6 sm:p-8 text-white shadow-xl shadow-indigo-100">
        <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
        <div class="absolute bottom-0 left-0 w-48 h-48 bg-purple-400/20 rounded-full blur-3xl translate-y-1/2 -translate-x-1/2"></div>
        
        <div class="relative flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Selamat Datang, {{ Auth::user()->name }}!</h2>
                <p class="text-indigo-100 mt-1.5 text-sm font-medium opacity-90">Berikut adalah ringkasan sistem pakar deteksi disleksia.</p>
            </div>
            <div class="flex items-center gap-3 flex-wrap">
                <span class="px-4 py-1.5 bg-white/20 backdrop-blur-md text-white rounded-full text-xs font-semibold border border-white/20 flex items-center gap-2">
                    <span class="w-2 h-2 bg-emerald-400 rounded-full animate-pulse"></span>
                    Sistem Aktif
                </span>
                <span class="px-4 py-1.5 bg-white/10 backdrop-blur-md text-indigo-50 rounded-full text-xs font-medium border border-white/10">
                    {{ now()->format('d M Y, H:i') }}
                </span>
            </div>
        </div>
    </div>

    <!-- Statistik Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100/80 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Total User</p>
                    <h3 class="text-3xl font-black text-gray-800 mt-2 group-hover:text-indigo-600 transition-colors">{{ $totalUsers ?? 0 }}</h3>
                </div>
                <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center shadow-inner group-hover:bg-indigo-600 group-hover:text-white group-hover:scale-110 transition-all duration-300">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-gray-50 flex items-center gap-2 text-xs">
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700">● {{ $userAktif ?? 0 }} aktif</span>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100/80 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Total Gejala</p>
                    <h3 class="text-3xl font-black text-gray-800 mt-2 group-hover:text-blue-600 transition-colors">{{ $totalGejala ?? 0 }}</h3>
                </div>
                <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center shadow-inner group-hover:bg-blue-600 group-hover:text-white group-hover:scale-110 transition-all duration-300">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-gray-50 flex items-center gap-2 text-xs">
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-blue-50 text-blue-700">● {{ $gejalaAktif ?? 0 }} aktif</span>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100/80 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Total Konsultasi</p>
                    <h3 class="text-3xl font-black text-gray-800 mt-2 group-hover:text-emerald-600 transition-colors">{{ $totalKonsultasi ?? 0 }}</h3>
                </div>
                <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center shadow-inner group-hover:bg-emerald-600 group-hover:text-white group-hover:scale-110 transition-all duration-300">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-gray-50 flex items-center gap-2 text-xs">
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700">● {{ $konsultasiHariIni ?? 0 }} hari ini</span>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100/80 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Total Anak</p>
                    <h3 class="text-3xl font-black text-gray-800 mt-2 group-hover:text-violet-600 transition-colors">{{ $totalAnak ?? 0 }}</h3>
                </div>
                <div class="w-12 h-12 bg-violet-50 text-violet-600 rounded-xl flex items-center justify-center shadow-inner group-hover:bg-violet-600 group-hover:text-white group-hover:scale-110 transition-all duration-300">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9s2.015-9 4.5-9m0 0a3.375 3.375 0 100-6.75 3.375 3.375 0 000 6.75z"/></svg>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-gray-50 flex items-center gap-2 text-xs">
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-violet-50 text-violet-700">● {{ $anakBaru ?? 0 }} bulan ini</span>
            </div>
        </div>
    </div>

    <!-- Distribusi & Riwayat -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-6">
                <h3 class="font-bold text-gray-800 flex items-center gap-2.5">
                    <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/><path stroke-linecap="round" stroke-linejoin="round" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/></svg>
                    Distribusi Hasil Diagnosa
                </h3>
                <span class="text-xs font-semibold text-gray-500 bg-gray-100 px-3 py-1 rounded-full">Total: {{ $totalKonsultasi ?? 0 }}</span>
            </div>
            <div class="space-y-5">
                <div>
                    <div class="flex justify-between text-sm mb-2">
                        <span class="text-gray-600 font-medium flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full bg-red-500"></span> Risiko Tinggi (>75%)</span>
                        <span class="font-bold text-red-600">{{ $distribusiHasil['tinggi'] ?? 0 }}</span>
                    </div>
                    <div class="w-full bg-gray-100 rounded-full h-3">
                        <div class="bg-gradient-to-r from-red-400 to-red-500 h-3 rounded-full transition-all duration-1000 shadow-sm" 
                             style="width: {{ ($totalKonsultasi ?? 1) > 0 ? (($distribusiHasil['tinggi'] ?? 0) / $totalKonsultasi) * 100 : 0 }}%">
                        </div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between text-sm mb-2">
                        <span class="text-gray-600 font-medium flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span> Risiko Sedang (40-75%)</span>
                        <span class="font-bold text-amber-600">{{ $distribusiHasil['sedang'] ?? 0 }}</span>
                    </div>
                    <div class="w-full bg-gray-100 rounded-full h-3">
                        <div class="bg-gradient-to-r from-amber-400 to-amber-500 h-3 rounded-full transition-all duration-1000 shadow-sm" 
                             style="width: {{ ($totalKonsultasi ?? 1) > 0 ? (($distribusiHasil['sedang'] ?? 0) / $totalKonsultasi) * 100 : 0 }}%">
                        </div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between text-sm mb-2">
                        <span class="text-gray-600 font-medium flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span> Risiko Rendah (<40%)</span>
                        <span class="font-bold text-emerald-600">{{ $distribusiHasil['rendah'] ?? 0 }}</span>
                    </div>
                    <div class="w-full bg-gray-100 rounded-full h-3">
                        <div class="bg-gradient-to-r from-emerald-400 to-emerald-500 h-3 rounded-full transition-all duration-1000 shadow-sm" 
                             style="width: {{ ($totalKonsultasi ?? 1) > 0 ? (($distribusiHasil['rendah'] ?? 0) / $totalKonsultasi) * 100 : 0 }}%">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-6">
                <h3 class="font-bold text-gray-800 flex items-center gap-2.5">
                    <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Konsultasi Terbaru
                </h3>
                <a href="{{ route('admin.riwayat.index') }}" class="text-xs text-indigo-600 hover:text-indigo-800 font-semibold tracking-wide uppercase hover:underline">
                    Lihat Semua →
                </a>
            </div>
            <div class="space-y-3.5 max-h-[230px] overflow-y-auto pr-1">
                @forelse($konsultasiTerbaru ?? [] as $item)
                    <div class="flex items-center justify-between p-3.5 bg-gray-50 rounded-xl hover:bg-indigo-50/40 transition-all duration-200 group border border-transparent hover:border-indigo-100/50">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-indigo-500 to-indigo-600 text-white flex items-center justify-center font-bold text-sm shadow-md shadow-indigo-100">
                                {{ Str::upper(Str::substr($item->anak->nama ?? '?', 0, 1)) }}
                            </div>
                            <div>
                                <p class="font-semibold text-sm text-gray-800 group-hover:text-indigo-700 transition-colors">
                                    {{ $item->anak->nama ?? 'Tidak diketahui' }}
                                </p>
                                <p class="text-xs text-gray-400 mt-0.5">{{ $item->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold 
                                {{ ($item->hasil_bayes ?? 0) >= 75 ? 'bg-red-50 text-red-700' : 
                                   (($item->hasil_bayes ?? 0) >= 40 ? 'bg-amber-50 text-amber-700' : 'bg-emerald-50 text-emerald-700') }}">
                                {{ $item->hasil_bayes ?? 0 }}%
                            </span>
                            <p class="text-[10px] text-gray-400 mt-1">by {{ $item->user->name ?? 'Unknown' }}</p>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-12">
                        <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 13.5h3.86a2.25 2.25 0 012.008 1.24l.885 1.77a2.25 2.25 0 002.007 1.24h1.98a2.25 2.25 0 002.007-1.24l.885-1.77a2.25 2.25 0 012.007-1.24h3.86m-18 0h18a2.25 2.25 0 012.25 2.25v4.25A2.25 2.25 0 0118 21H6a2.25 2.25 0 01-2.25-2.25v-4.25A2.25 2.25 0 012.25 13.5zM2.25 13.5V7.5A2.25 2.25 0 014.25 5h15.5A2.25 2.25 0 0122 7.5v6m-18 0A2.25 2.25 0 002.25 15v4.25a2.25 2.25 0 002.25 2.25h13.5a2.25 2.25 0 002.25-2.25V15a2.25 2.25 0 00-2.25-2.25H6z"/></svg>
                        <p class="text-sm text-gray-400 font-medium">Belum ada data konsultasi.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Manajemen Sistem -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="{{ route('admin.gejala.index') }}" 
           class="group bg-white p-5 rounded-2xl shadow-sm border border-gray-100 hover:shadow-xl hover:border-indigo-200 hover:-translate-y-1 transition-all duration-300">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white group-hover:scale-110 transition-all duration-300">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
                <div>
                    <h4 class="font-bold text-gray-800 text-sm group-hover:text-indigo-600 transition-colors">Kelola Gejala</h4>
                    <p class="text-xs text-gray-400 mt-0.5">Tambah/edit data gejala</p>
                </div>
            </div>
        </a>

        <a href="{{ route('admin.penyakit.index') }}" 
           class="group bg-white p-5 rounded-2xl shadow-sm border border-gray-100 hover:shadow-xl hover:border-indigo-200 hover:-translate-y-1 transition-all duration-300">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-purple-50 text-purple-600 rounded-xl flex items-center justify-center group-hover:bg-purple-600 group-hover:text-white group-hover:scale-110 transition-all duration-300">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>
                </div>
                <div>
                    <h4 class="font-bold text-gray-800 text-sm group-hover:text-indigo-600 transition-colors">Data Penyakit</h4>
                    <p class="text-xs text-gray-400 mt-0.5">Kelola jenis penyakit</p>
                </div>
            </div>
        </a>

        <a href="{{ route('admin.users.index') }}" 
           class="group bg-white p-5 rounded-2xl shadow-sm border border-gray-100 hover:shadow-xl hover:border-indigo-200 hover:-translate-y-1 transition-all duration-300">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center group-hover:bg-emerald-600 group-hover:text-white group-hover:scale-110 transition-all duration-300">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </div>
                <div>
                    <h4 class="font-bold text-gray-800 text-sm group-hover:text-indigo-600 transition-colors">Manajemen User</h4>
                    <p class="text-xs text-gray-400 mt-0.5">Data wali/guru & admin</p>
                </div>
            </div>
        </a>

        <a href="{{ route('admin.riwayat.index') }}" 
           class="group bg-white p-5 rounded-2xl shadow-sm border border-gray-100 hover:shadow-xl hover:border-indigo-200 hover:-translate-y-1 transition-all duration-300">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-amber-50 text-amber-600 rounded-xl flex items-center justify-center group-hover:bg-amber-600 group-hover:text-white group-hover:scale-110 transition-all duration-300">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 002 2h2a2 2 0 002-2z"/></svg>
                </div>
                <div>
                    <h4 class="font-bold text-gray-800 text-sm group-hover:text-indigo-600 transition-colors">Riwayat Konsultasi</h4>
                    <p class="text-xs text-gray-400 mt-0.5">Lihat semua data konsultasi</p>
                </div>
            </div>
        </a>
    </div>

    <!-- Tips & Keamanan -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div class="bg-gradient-to-br from-amber-50 to-orange-50/60 border border-amber-200/60 p-4 rounded-xl flex items-start gap-3.5">
            <div class="p-2 bg-amber-100 rounded-lg text-amber-700">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <h4 class="font-bold text-amber-900 text-sm">Tips Manajemen Data</h4>
                <p class="text-xs text-amber-800/90 mt-1 leading-relaxed">
                    Pastikan bobot nilai pada menu <strong>Basis Pengetahuan</strong> dievaluasi berkala demi menjaga akurasi hasil diagnosis Teorema Bayes.
                </p>
            </div>
        </div>

        <div class="bg-gradient-to-br from-indigo-50 to-blue-50/60 border border-indigo-200/60 p-4 rounded-xl flex items-start gap-3.5">
            <div class="p-2 bg-indigo-100 rounded-lg text-indigo-700">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
            </div>
            <div>
                <h4 class="font-bold text-indigo-900 text-sm">Keamanan & Log</h4>
                <p class="text-xs text-indigo-800/90 mt-1 leading-relaxed">
                    Aktivitas admin dicatat otomatis oleh sistem. Selalu gunakan akun personal dan hindari membagikan kredensial login utama.
                </p>
            </div>
        </div>
    </div>
</div>
<!-- ===== TAMBAHKAN CSS INI UNTUK PERBAIKAN SPASI ===== -->
<style>
    /* Perbaikan jarak untuk dashboard */
    .space-y-8 {
        padding-top: 5rem !important;
        padding-bottom: 10rem !important;
    }
    
    /* Tambahan jarak pada card statistik */
    .grid.grid-cols-1.sm\:grid-cols-2.lg\:grid-cols-4.gap-6 {
        margin-top: 1.5rem !important;
        margin-bottom: 1.5rem !important;
    }
    
    /* Responsif */
    @media (max-width: 640px) {
        .space-y-8 {
            padding-top: 5.5rem !important;
            padding-bottom: 12rem !important;
        }
    }
</style>
@endsection