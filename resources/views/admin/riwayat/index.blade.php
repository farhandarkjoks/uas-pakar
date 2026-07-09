@extends('layouts.admin')

@section('title', 'Riwayat Konsultasi')

@section('content')
<div class="p-6 pt-12" x-data="{ 
    modalOpen: false, 
    riwayatDetail: null, 
    loading: false,
    error: null,
    fetchDetail(id) {
        this.loading = true;
        this.error = null;
        fetch(`/admin/riwayat/${id}`)
            .then(res => {
                if (!res.ok) {
                    return res.json().then(err => { throw new Error(err.message || 'Terjadi kesalahan server'); });
                }
                return res.json();
            })
            .then(data => {
                this.riwayatDetail = data;
                this.modalOpen = true;
                this.loading = false;
            })
            .catch(err => {
                console.error('Gagal fetch detail:', err);
                this.error = err.message;
                this.loading = false;
                alert('Gagal memuat detail konsultasi: ' + err.message);
            });
    }
}">
    <!-- Header -->
    <div class="mb-8">
        <h3 class="text-3xl font-bold text-gray-900">Riwayat Konsultasi</h3>
        <p class="text-gray-500 mt-1">Daftar semua konsultasi deteksi dini disleksia</p>
    </div>

    <!-- Flash Messages -->
    @if(session('success'))
        <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl flex items-center gap-3">
            <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span class="flex-1">{{ session('success') }}</span>
            <button type="button" onclick="this.parentElement.remove()" class="text-green-500 hover:text-green-700">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl flex items-center gap-3">
            <svg class="w-5 h-5 text-red-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span class="flex-1">{{ session('error') }}</span>
            <button type="button" onclick="this.parentElement.remove()" class="text-red-500 hover:text-red-700">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    @endif

    <!-- Table Card -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">No</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">User</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Nama Anak</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Hasil Diagnosa</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Probabilitas</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Tanggal</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($riwayats as $riwayat)
                        @php
                            $namaPenyakit = $riwayat->penyakit->nama_penyakit ?? $riwayat->kesimpulan ?? 'Tidak ada data';
                            $warna = 'gray';
                            if (str_contains($namaPenyakit, 'Ringan') || str_contains($riwayat->kesimpulan ?? '', 'Rendah')) {
                                $warna = 'green';
                            } elseif (str_contains($namaPenyakit, 'Sedang') || str_contains($riwayat->kesimpulan ?? '', 'Sedang')) {
                                $warna = 'amber';
                            } elseif (str_contains($namaPenyakit, 'Berat') || str_contains($riwayat->kesimpulan ?? '', 'Tinggi')) {
                                $warna = 'red';
                            }
                        @endphp
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $loop->iteration }}</td>
                            <td class="px-6 py-4">
                                @if($riwayat->anak && $riwayat->anak->user)
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 bg-gradient-to-br from-indigo-400 to-purple-500 rounded-full flex items-center justify-center text-white text-xs font-bold">
                                            {{ strtoupper(substr($riwayat->anak->user->name, 0, 1)) }}
                                        </div>
                                        <span class="text-sm font-medium text-gray-900">{{ $riwayat->anak->user->name }}</span>
                                    </div>
                                @else
                                    <span class="text-sm text-gray-400 italic">User tidak diketahui</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-700">{{ $riwayat->anak?->nama_anak ?? '-' }}</td>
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
                                <div class="inline-flex items-center gap-2">
                                    <span class="text-lg font-bold
                                        {{ ($riwayat->hasil_bayes ?? 0) >= 75 ? 'text-red-600' : (($riwayat->hasil_bayes ?? 0) >= 40 ? 'text-amber-600' : 'text-green-600') }}">
                                        {{ number_format($riwayat->hasil_bayes ?? 0, 0) }}%
                                    </span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    {{ $riwayat->created_at->format('d M Y, H:i') }}
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    <button @click="fetchDetail({{ $riwayat->id }})" 
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-indigo-50 text-indigo-600 rounded-lg hover:bg-indigo-100 transition text-xs font-medium">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        Detail
                                    </button>
                                    
                                    <form action="{{ route('admin.riwayat.destroy', $riwayat->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition text-xs font-medium">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center gap-3">
                                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center">
                                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                    </div>
                                    <p class="text-gray-500 text-sm">Belum ada data riwayat konsultasi</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($riwayats->hasPages())
            <div class="px-6 py-4 border-t border-gray-100 bg-gray-50">
                {{ $riwayats->links() }}
            </div>
        @endif
    </div>

    <!-- ===== MODAL DETAIL ===== -->
    <div x-show="modalOpen" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center p-4 z-50" 
         x-cloak>
        
        <div x-show="modalOpen"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="bg-white rounded-2xl shadow-2xl w-full max-w-3xl max-h-[90vh] overflow-hidden" 
             @click.away="modalOpen = false">
            
            <!-- Modal Header -->
            <div class="sticky top-0 bg-gradient-to-r from-indigo-600 to-purple-600 px-6 py-5 text-white z-10">
                <div class="flex justify-between items-center">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold">Detail Konsultasi</h3>
                            <p class="text-indigo-100 text-xs mt-0.5">Informasi lengkap hasil deteksi dini</p>
                        </div>
                    </div>
                    <button @click="modalOpen = false" class="p-2 hover:bg-white/20 rounded-lg transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Modal Body -->
            <div class="overflow-y-auto max-h-[calc(90vh-140px)]">
                <!-- Loading State -->
                <div x-show="loading" class="flex flex-col justify-center items-center py-20 gap-4">
                    <div class="w-12 h-12 border-4 border-indigo-200 border-t-indigo-600 rounded-full animate-spin"></div>
                    <p class="text-gray-500 text-sm">Memuat detail...</p>
                </div>

                <!-- Error State -->
                <div x-show="error" class="p-8">
                    <div class="bg-red-50 border border-red-200 rounded-xl p-6 text-center">
                        <svg class="w-12 h-12 text-red-500 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <p class="text-red-700 font-semibold mb-1">Gagal memuat detail</p>
                        <p class="text-red-600 text-sm" x-text="error"></p>
                    </div>
                </div>

                <!-- Content -->
                <template x-if="riwayatDetail && !loading && !error">
                    <div class="p-6 space-y-6">
                        
                        <!-- Info User & Anak -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl p-4 border border-blue-100">
                                <div class="flex items-center gap-2 mb-2">
                                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                    <p class="text-xs text-blue-600 font-semibold uppercase tracking-wider">User (Orang Tua)</p>
                                </div>
                                <p class="text-base font-bold text-gray-900" x-text="riwayatDetail.anak?.user?.name || 'User tidak diketahui'"></p>
                            </div>
                            <div class="bg-gradient-to-br from-purple-50 to-pink-50 rounded-xl p-4 border border-purple-100">
                                <div class="flex items-center gap-2 mb-2">
                                    <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <p class="text-xs text-purple-600 font-semibold uppercase tracking-wider">Nama Anak</p>
                                </div>
                                <p class="text-base font-bold text-gray-900" x-text="riwayatDetail.anak?.nama_anak || '-'"></p>
                            </div>
                        </div>

                        <!-- Hasil Diagnosa Card -->
                        <div class="bg-white rounded-xl border-2 border-gray-200 overflow-hidden">
                            <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-5 py-3 border-b border-gray-200">
                                <h4 class="text-sm font-bold text-gray-700 flex items-center gap-2">
                                    <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    Hasil Diagnosa
                                </h4>
                            </div>
                            <div class="p-5">
                                <div class="flex items-start justify-between gap-4 mb-4">
                                    <div class="flex-1">
                                        <p class="text-xs text-gray-500 font-medium mb-1">Tingkat Disleksia</p>
                                        <p class="text-2xl font-bold text-gray-900" x-text="riwayatDetail.penyakit?.nama_penyakit || riwayatDetail.kesimpulan || '-'"></p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-xs text-gray-500 font-medium mb-1">Probabilitas</p>
                                        <p class="text-3xl font-bold" 
                                           :class="(riwayatDetail.hasil_bayes || 0) >= 75 ? 'text-red-600' : ((riwayatDetail.hasil_bayes || 0) >= 40 ? 'text-amber-600' : 'text-green-600')"
                                           x-text="(riwayatDetail.hasil_bayes || 0) + '%'">
                                        </p>
                                    </div>
                                </div>
                                
                                <!-- Progress Bar -->
                                <div class="relative">
                                    <div class="flex justify-between text-xs text-gray-500 mb-2">
                                        <span>Rendah</span>
                                        <span>Sedang</span>
                                        <span>Tinggi</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-3 overflow-hidden">
                                        <div class="h-3 rounded-full transition-all duration-1000 ease-out relative" 
                                             :style="'width: ' + (riwayatDetail.hasil_bayes || 0) + '%'"
                                             :class="(riwayatDetail.hasil_bayes || 0) >= 75 ? 'bg-gradient-to-r from-red-400 to-red-600' : ((riwayatDetail.hasil_bayes || 0) >= 40 ? 'bg-gradient-to-r from-amber-400 to-amber-600' : 'bg-gradient-to-r from-green-400 to-green-600')">
                                            <div class="absolute inset-0 bg-white/20 animate-pulse"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Gejala yang Dipilih -->
                        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                            <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-5 py-3 border-b border-gray-200">
                                <h4 class="text-sm font-bold text-gray-700 flex items-center gap-2">
                                    <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                    </svg>
                                    Gejala yang Dipilih
                                    <span class="ml-auto text-xs font-normal text-gray-500" x-text="'(' + (riwayatDetail.details?.length || 0) + ' gejala)'"></span>
                                </h4>
                            </div>
                            <div class="p-5">
                                <template x-if="riwayatDetail.details && riwayatDetail.details.length > 0">
                                    <div class="space-y-2">
                                        <template x-for="(detail, index) in riwayatDetail.details" :key="detail.id">
                                            <div class="flex items-start gap-3 p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                                                <div class="w-6 h-6 bg-indigo-100 text-indigo-600 rounded-full flex items-center justify-center text-xs font-bold flex-shrink-0" x-text="index + 1"></div>
                                                <p class="text-sm text-gray-700 flex-1" x-text="detail.gejala?.nama_gejala || 'Gejala tidak diketahui'"></p>
                                            </div>
                                        </template>
                                    </div>
                                </template>
                                <div x-show="!riwayatDetail.details || riwayatDetail.details.length === 0" class="text-center py-8">
                                    <svg class="w-12 h-12 text-gray-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                                    </svg>
                                    <p class="text-gray-400 text-sm">Tidak ada gejala yang dipilih</p>
                                </div>
                            </div>
                        </div>

                        <!-- Saran Tindakan -->
                        <div x-data="{ solusi: riwayatDetail.penyakit?.solusi || riwayatDetail.keterangan || '' }" class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                            <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-5 py-3 border-b border-gray-200">
                                <h4 class="text-sm font-bold text-gray-700 flex items-center gap-2">
                                    <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    Saran Tindakan
                                </h4>
                            </div>
                            <div class="p-5">
                                <template x-if="solusi">
                                    <div class="bg-blue-50 border-l-4 border-blue-500 rounded-r-lg p-4">
                                        <div class="flex items-start gap-3">
                                            <svg class="w-5 h-5 text-blue-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                                            </svg>
                                            <p class="text-blue-900 text-sm leading-relaxed" x-text="solusi"></p>
                                        </div>
                                    </div>
                                </template>
                                <div x-show="!solusi" class="text-center py-8">
                                    <svg class="w-12 h-12 text-gray-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <p class="text-gray-400 text-sm">Tidak ada saran untuk diagnosa ini</p>
                                </div>
                            </div>
                        </div>

                        <!-- Timestamp -->
                        <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                            <div class="flex items-center gap-2 text-xs text-gray-500">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span x-text="new Date(riwayatDetail.created_at).toLocaleString('id-ID', { day: 'numeric', month: 'long', year: 'numeric', hour: '2-digit', minute: '2-digit' })"></span>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Modal Footer -->
            <div class="sticky bottom-0 bg-gray-50 border-t border-gray-200 px-6 py-4 flex justify-end">
                <button @click="modalOpen = false" 
                        class="px-6 py-2.5 bg-white border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 transition font-medium text-sm shadow-sm">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>
@endsection