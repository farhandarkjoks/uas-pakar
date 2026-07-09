@extends('layouts.admin')

@section('title', 'Laporan Sistem')

@section('content')
<div class="p-6 pt-8">
    
    <!-- Header Section -->
    <div class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <div class="flex items-center gap-3 mb-2">
                <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-2xl flex items-center justify-center text-white shadow-lg shadow-indigo-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-3xl font-bold text-gray-900">Laporan Sistem</h3>
                    <p class="text-gray-500 text-sm mt-0.5">Ringkasan data sistem pakar deteksi dini disleksia</p>
                </div>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <div class="text-right hidden md:block">
                <p class="text-xs text-gray-500">Periode Laporan</p>
                <p class="text-sm font-semibold text-gray-700">{{ now()->format('d F Y') }}</p>
            </div>
            <a href="{{ route('admin.laporan.pdf') }}" target="_blank"
               class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-red-500 to-red-600 text-white rounded-xl hover:shadow-lg hover:shadow-red-200 transition-all duration-300 font-medium text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Unduh PDF
            </a>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <!-- Total User -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-all duration-300">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center text-white shadow-lg shadow-blue-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
                <span class="text-xs font-medium text-gray-400 bg-gray-50 px-2 py-1 rounded-lg">Aktif</span>
            </div>
            <div>
                <p class="text-sm text-gray-500 mb-1">Total User Terdaftar</p>
                <p class="text-3xl font-bold text-gray-900">{{ number_format($totalUser) }}</p>
                <p class="text-xs text-gray-400 mt-2">Pengguna sistem dengan role user</p>
            </div>
        </div>

        <!-- Total Anak -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-all duration-300">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-xl flex items-center justify-center text-white shadow-lg shadow-emerald-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <span class="text-xs font-medium text-gray-400 bg-gray-50 px-2 py-1 rounded-lg">Pasien</span>
            </div>
            <div>
                <p class="text-sm text-gray-500 mb-1">Total Data Anak</p>
                <p class="text-3xl font-bold text-gray-900">{{ number_format($totalAnak) }}</p>
                <p class="text-xs text-gray-400 mt-2">Anak yang terdaftar dalam sistem</p>
            </div>
        </div>

        <!-- Total Konsultasi -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-all duration-300">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center text-white shadow-lg shadow-purple-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                    </svg>
                </div>
                <span class="text-xs font-medium text-gray-400 bg-gray-50 px-2 py-1 rounded-lg">Konsultasi</span>
            </div>
            <div>
                <p class="text-sm text-gray-500 mb-1">Total Konsultasi</p>
                <p class="text-3xl font-bold text-gray-900">{{ number_format($totalKonsultasi) }}</p>
                <p class="text-xs text-gray-400 mt-2">Riwayat deteksi dini yang dilakukan</p>
            </div>
        </div>
    </div>

    <!-- Distribusi Hasil Diagnosa -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h4 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/>
                    </svg>
                    Distribusi Hasil Diagnosa
                </h4>
                <p class="text-sm text-gray-500 mt-1">Persentase hasil deteksi dini berdasarkan tingkat risiko</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Risiko Rendah -->
            <div class="bg-gradient-to-br from-green-50 to-emerald-50 rounded-xl p-5 border border-green-100 hover:shadow-md transition-all">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-10 h-10 bg-green-500 rounded-lg flex items-center justify-center text-white">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <span class="text-2xl font-bold text-green-700">{{ round(($distribusi['rendah'] / max($totalKonsultasi,1)) * 100, 1) }}%</span>
                </div>
                <p class="text-sm text-gray-600 mb-1">Risiko Rendah</p>
                <p class="text-3xl font-bold text-green-700">{{ $distribusi['rendah'] }}</p>
                <p class="text-xs text-gray-500 mt-2">dari {{ $totalKonsultasi }} konsultasi</p>
                <div class="mt-3 w-full bg-green-200 rounded-full h-2 overflow-hidden">
                    <div class="h-2 bg-green-500 rounded-full transition-all duration-1000" style="width: {{ round(($distribusi['rendah'] / max($totalKonsultasi,1)) * 100, 1) }}%"></div>
                </div>
            </div>

            <!-- Risiko Sedang -->
            <div class="bg-gradient-to-br from-amber-50 to-yellow-50 rounded-xl p-5 border border-amber-100 hover:shadow-md transition-all">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-10 h-10 bg-amber-500 rounded-lg flex items-center justify-center text-white">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <span class="text-2xl font-bold text-amber-700">{{ round(($distribusi['sedang'] / max($totalKonsultasi,1)) * 100, 1) }}%</span>
                </div>
                <p class="text-sm text-gray-600 mb-1">Risiko Sedang</p>
                <p class="text-3xl font-bold text-amber-700">{{ $distribusi['sedang'] }}</p>
                <p class="text-xs text-gray-500 mt-2">dari {{ $totalKonsultasi }} konsultasi</p>
                <div class="mt-3 w-full bg-amber-200 rounded-full h-2 overflow-hidden">
                    <div class="h-2 bg-amber-500 rounded-full transition-all duration-1000" style="width: {{ round(($distribusi['sedang'] / max($totalKonsultasi,1)) * 100, 1) }}%"></div>
                </div>
            </div>

            <!-- Risiko Tinggi -->
            <div class="bg-gradient-to-br from-red-50 to-rose-50 rounded-xl p-5 border border-red-100 hover:shadow-md transition-all">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-10 h-10 bg-red-500 rounded-lg flex items-center justify-center text-white">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <span class="text-2xl font-bold text-red-700">{{ round(($distribusi['tinggi'] / max($totalKonsultasi,1)) * 100, 1) }}%</span>
                </div>
                <p class="text-sm text-gray-600 mb-1">Risiko Tinggi</p>
                <p class="text-3xl font-bold text-red-700">{{ $distribusi['tinggi'] }}</p>
                <p class="text-xs text-gray-500 mt-2">dari {{ $totalKonsultasi }} konsultasi</p>
                <div class="mt-3 w-full bg-red-200 rounded-full h-2 overflow-hidden">
                    <div class="h-2 bg-red-500 rounded-full transition-all duration-1000" style="width: {{ round(($distribusi['tinggi'] / max($totalKonsultasi,1)) * 100, 1) }}%"></div>
                </div>
            </div>

            <!-- Lainnya -->
            <div class="bg-gradient-to-br from-gray-50 to-slate-50 rounded-xl p-5 border border-gray-100 hover:shadow-md transition-all">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-10 h-10 bg-gray-500 rounded-lg flex items-center justify-center text-white">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h.01M12 12h.01M19 12h.01M6 12a1 1 0 11-2 0 1 1 0 012 0zm7 0a1 1 0 11-2 0 1 1 0 012 0zm7 0a1 1 0 11-2 0 1 1 0 012 0z"/>
                        </svg>
                    </div>
                    <span class="text-2xl font-bold text-gray-700">{{ round(($distribusi['lainnya'] / max($totalKonsultasi,1)) * 100, 1) }}%</span>
                </div>
                <p class="text-sm text-gray-600 mb-1">Lainnya</p>
                <p class="text-3xl font-bold text-gray-700">{{ $distribusi['lainnya'] }}</p>
                <p class="text-xs text-gray-500 mt-2">dari {{ $totalKonsultasi }} konsultasi</p>
                <div class="mt-3 w-full bg-gray-200 rounded-full h-2 overflow-hidden">
                    <div class="h-2 bg-gray-500 rounded-full transition-all duration-1000" style="width: {{ round(($distribusi['lainnya'] / max($totalKonsultasi,1)) * 100, 1) }}%"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- 10 Konsultasi Terbaru -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h4 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    10 Konsultasi Terbaru
                </h4>
                <p class="text-sm text-gray-500 mt-1">Riwayat deteksi dini yang paling baru dilakukan</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">No</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">User</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Nama Anak</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Hasil Diagnosa</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Probabilitas</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Tanggal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($konsultasiTerbaru as $k)
                        @php
                            $namaPenyakit = $k->penyakit->nama_penyakit ?? $k->kesimpulan ?? 'Tidak ada data';
                            $warna = 'gray';
                            if (str_contains($namaPenyakit, 'Ringan') || str_contains($k->kesimpulan ?? '', 'Rendah')) {
                                $warna = 'green';
                            } elseif (str_contains($namaPenyakit, 'Sedang') || str_contains($k->kesimpulan ?? '', 'Sedang')) {
                                $warna = 'amber';
                            } elseif (str_contains($namaPenyakit, 'Berat') || str_contains($k->kesimpulan ?? '', 'Tinggi')) {
                                $warna = 'red';
                            }
                        @endphp
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $loop->iteration }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 bg-gradient-to-br from-blue-400 to-cyan-500 rounded-full flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                                        {{ strtoupper(substr($k->anak->user->name ?? 'U', 0, 1)) }}
                                    </div>
                                    <span class="text-sm font-medium text-gray-900">{{ $k->anak->user->name ?? '-' }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-700">{{ $k->anak->nama_anak ?? '-' }}</td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-semibold
                                    {{ $warna === 'red' ? 'bg-red-50 text-red-700 border border-red-200' : '' }}
                                    {{ $warna === 'amber' ? 'bg-amber-50 text-amber-700 border border-amber-200' : '' }}
                                    {{ $warna === 'green' ? 'bg-green-50 text-green-700 border border-green-200' : '' }}
                                    {{ $warna === 'gray' ? 'bg-gray-50 text-gray-600 border border-gray-200' : '' }}">
                                    <span class="w-2 h-2 rounded-full
                                        {{ $warna === 'red' ? 'bg-red-500' : '' }}
                                        {{ $warna === 'amber' ? 'bg-amber-500' : '' }}
                                        {{ $warna === 'green' ? 'bg-green-500' : '' }}
                                        {{ $warna === 'gray' ? 'bg-gray-400' : '' }}"></span>
                                    {{ $namaPenyakit }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="text-lg font-bold
                                    {{ ($k->hasil_bayes ?? 0) >= 75 ? 'text-red-600' : (($k->hasil_bayes ?? 0) >= 40 ? 'text-amber-600' : 'text-green-600') }}">
                                    {{ number_format($k->hasil_bayes ?? 0, 0) }}%
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2 text-sm text-gray-600">
                                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    {{ $k->created_at->format('d M Y, H:i') }}
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center gap-3">
                                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center">
                                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                    </div>
                                    <p class="text-gray-500 text-sm">Belum ada data konsultasi</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Rekomendasi & Insight -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Rekomendasi Sistem -->
        <div class="bg-gradient-to-br from-amber-50 to-orange-50 rounded-2xl border border-amber-200 p-6">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 bg-gradient-to-br from-amber-500 to-orange-500 rounded-xl flex items-center justify-center text-white shadow-lg shadow-amber-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                    </svg>
                </div>
                <div>
                    <h4 class="text-lg font-bold text-amber-900">Rekomendasi Sistem</h4>
                    <p class="text-xs text-amber-700">Saran berdasarkan analisis data</p>
                </div>
            </div>
            <ul class="space-y-3">
                @foreach($rekomendasi as $r)
                    <li class="flex items-start gap-3 text-amber-800 text-sm">
                        <svg class="w-5 h-5 text-amber-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                        <span class="leading-relaxed">{{ $r }}</span>
                    </li>
                @endforeach
            </ul>
        </div>

        <!-- Info Laporan -->
        <div class="bg-gradient-to-br from-indigo-50 to-purple-50 rounded-2xl border border-indigo-200 p-6">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-purple-500 rounded-xl flex items-center justify-center text-white shadow-lg shadow-indigo-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <h4 class="text-lg font-bold text-indigo-900">Informasi Laporan</h4>
                    <p class="text-xs text-indigo-700">Detail tentang laporan ini</p>
                </div>
            </div>
            <div class="space-y-3 text-sm">
                <div class="flex items-start gap-3 text-indigo-800">
                    <svg class="w-5 h-5 text-indigo-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span class="leading-relaxed">Laporan ini digenerate secara otomatis berdasarkan data terkini dalam sistem</span>
                </div>
                <div class="flex items-start gap-3 text-indigo-800">
                    <svg class="w-5 h-5 text-indigo-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span class="leading-relaxed">Data konsultasi dianalisis menggunakan metode Teorema Bayes untuk akurasi deteksi</span>
                </div>
                <div class="flex items-start gap-3 text-indigo-800">
                    <svg class="w-5 h-5 text-indigo-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span class="leading-relaxed">Unduh PDF untuk dokumentasi dan arsip laporan sistem</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer Info -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <div class="flex flex-col md:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-gray-100 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-gray-900">Laporan Terakhir Digenerate</p>
                    <p class="text-xs text-gray-500">{{ now()->format('d F Y, H:i:s') }} WIB</p>
                </div>
            </div>
            <div class="flex items-center gap-2 text-xs text-gray-500">
                <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                <span>Sistem Aktif</span>
            </div>
        </div>
    </div>

</div>
@endsection