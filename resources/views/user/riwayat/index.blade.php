<x-app-layout>
    <!-- ====== CDN ====== -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <div class="py-8 px-4 sm:px-6 lg:px-8" style="background: linear-gradient(135deg, #f6f9fc 0%, #e9f2f9 100%);"
         x-data="{ 
             openModal: false, 
             riwayat: null, 
             loading: false,
             hoveredId: null 
         }">
        <div class="max-w-7xl mx-auto">

            <!-- ====== HEADER ====== -->
            <div class="relative overflow-hidden bg-gradient-to-r from-indigo-600 via-blue-600 to-teal-500 rounded-3xl shadow-2xl p-8 mb-8" data-aos="fade-down">
                <div class="absolute inset-0 opacity-10">
                    <div class="absolute top-0 right-0 w-64 h-64 bg-white rounded-full -translate-y-1/2 translate-x-1/2 animate-pulse"></div>
                    <div class="absolute bottom-0 left-0 w-48 h-48 bg-teal-300 rounded-full translate-y-1/2 -translate-x-1/2 animate-pulse" style="animation-delay: 1s;"></div>
                </div>
                <div class="relative flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
                    <div>
                        <h1 class="text-3xl font-bold text-white flex items-center gap-3">
                            <i class="fas fa-clock-rotate-left text-3xl"></i>
                            Riwayat Konsultasi
                        </h1>
                        <p class="text-blue-100 mt-2">Daftar seluruh riwayat konsultasi yang telah Anda lakukan</p>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="inline-flex items-center gap-2 bg-white/20 backdrop-blur-sm text-white px-5 py-2 rounded-full text-sm font-medium border border-white/30">
                            <i class="fas fa-file-lines"></i> {{ $riwayats->count() }} data
                        </span>
                    </div>
                </div>
            </div>

            <!-- ====== TABEL RIWAYAT ====== -->
            <div class="bg-white rounded-3xl shadow-lg border border-gray-100 overflow-hidden" data-aos="fade-up" data-aos-delay="100">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-gray-50/80 border-b border-gray-100">
                            <tr>
                                <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                    <i class="fas fa-child mr-1"></i> Anak
                                </th>
                                <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                    <i class="fas fa-clipboard-check mr-1"></i> Hasil Diagnosa
                                </th>
                                <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                    <i class="fas fa-calendar-day mr-1"></i> Tanggal
                                </th>
                                <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider text-center">
                                    <i class="fas fa-cog mr-1"></i> Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($riwayats as $riwayat)
                            <tr class="transition-all duration-200 hover:bg-indigo-50/30 group"
                                @mouseenter="hoveredId = {{ $riwayat->id }}"
                                @mouseleave="hoveredId = null"
                                data-aos="fade-up" data-aos-delay="{{ $loop->index * 30 }}">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <span class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 text-xs font-bold">
                                            {{ strtoupper(substr($riwayat->anak->nama_anak ?? '?', 0, 1)) }}
                                        </span>
                                        <span class="font-medium text-gray-800">{{ $riwayat->anak->nama_anak ?? 'Data Tidak Ada' }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                        $namaPenyakit = $riwayat->penyakit->nama_penyakit ?? $riwayat->kesimpulan ?? 'Tidak ada data';
                                        $warna = 'gray';
                                        if (str_contains($namaPenyakit, 'Ringan')) {
                                            $warna = 'green';
                                        } elseif (str_contains($namaPenyakit, 'Sedang')) {
                                            $warna = 'amber';
                                        } elseif (str_contains($namaPenyakit, 'Berat')) {
                                            $warna = 'red';
                                        }
                                    @endphp
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium border
                                        {{ $warna === 'red' ? 'bg-red-50 text-red-700 border-red-200' : '' }}
                                        {{ $warna === 'amber' ? 'bg-amber-50 text-amber-700 border-amber-200' : '' }}
                                        {{ $warna === 'green' ? 'bg-green-50 text-green-700 border-green-200' : '' }}
                                        {{ $warna === 'gray' ? 'bg-gray-50 text-gray-600 border-gray-200' : '' }}">
                                        <span class="w-1.5 h-1.5 rounded-full inline-block
                                            {{ $warna === 'red' ? 'bg-red-500' : '' }}
                                            {{ $warna === 'amber' ? 'bg-amber-500' : '' }}
                                            {{ $warna === 'green' ? 'bg-green-500' : '' }}
                                            {{ $warna === 'gray' ? 'bg-gray-400' : '' }}"></span>
                                        {{ $namaPenyakit }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-gray-500 text-sm flex items-center gap-1">
                                        <i class="far fa-calendar-alt text-gray-400"></i> {{ $riwayat->created_at->format('d M Y, H:i') }}
                                    </span>
                                </td>
                                <!-- ====== AKSI: Detail + PDF ====== -->
                                <td class="px-6 py-4 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <!-- Tombol Detail -->
                                        <button type="button" 
                                            @click="loading = true; 
                                                    fetch('{{ route('user.riwayat.show', $riwayat->id) }}', { 
                                                        headers: {'X-Requested-With': 'XMLHttpRequest'} 
                                                    })
                                                    .then(res => res.json())
                                                    .then(data => { 
                                                        riwayat = data; 
                                                        openModal = true; 
                                                        loading = false; 
                                                    })"
                                            class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-medium 
                                                   transition-all duration-200 hover:shadow-md
                                                   hover:text-indigo-700"
                                            :class="hoveredId === {{ $riwayat->id }} ? 'bg-indigo-100 text-indigo-700 shadow-sm' : 'bg-indigo-50 text-indigo-600 hover:bg-indigo-100'">
                                            <i class="fas fa-eye"></i> Detail
                                        </button>
                                        <!-- Tombol PDF -->
                                        <a href="{{ route('user.riwayat.pdf', $riwayat->id) }}" 
                                           target="_blank"
                                           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-medium 
                                                  transition-all duration-200 hover:shadow-md
                                                  hover:text-emerald-700"
                                           :class="hoveredId === {{ $riwayat->id }} ? 'bg-emerald-100 text-emerald-700 shadow-sm' : 'bg-emerald-50 text-emerald-600 hover:bg-emerald-100'">
                                            <i class="fas fa-file-pdf"></i> PDF
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-6 py-16 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                                            <i class="fas fa-inbox text-gray-400 text-3xl"></i>
                                        </div>
                                        <p class="text-gray-500 font-medium">Belum ada riwayat konsultasi</p>
                                        <p class="text-gray-400 text-sm mt-1">Mulai konsultasi pertama Anda sekarang</p>
                                        <a href="{{ route('user.konsultasi.index') }}" 
                                           class="inline-flex items-center gap-2 mt-4 text-indigo-600 hover:text-indigo-800 font-medium text-sm hover:underline transition">
                                            <i class="fas fa-plus-circle"></i> Mulai Konsultasi
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- ====== PAGINATION ====== -->
            <div class="mt-6" data-aos="fade-up" data-aos-delay="200">
                {{ $riwayats->links() }}
            </div>

        </div>

        <!-- ====== MODAL DETAIL (tidak berubah) ====== -->
        <div x-show="openModal" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40 backdrop-blur-sm" 
             x-cloak>
            <div class="bg-white rounded-3xl shadow-2xl max-w-lg w-full max-h-[90vh] overflow-hidden" 
                 @click.away="openModal = false">
                
                <!-- Modal Header -->
                <div class="sticky top-0 bg-white border-b border-gray-100 px-6 py-4 flex justify-between items-center">
                    <h2 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                        <span class="w-8 h-8 bg-indigo-100 rounded-lg flex items-center justify-center text-indigo-600 text-sm font-bold">
                            <i class="fas fa-file-medical"></i>
                        </span>
                        Detail Diagnosa
                    </h2>
                    <button @click="openModal = false" 
                            class="p-2 hover:bg-gray-100 rounded-lg transition-all duration-200 hover:rotate-90">
                        <i class="fas fa-times text-gray-500"></i>
                    </button>
                </div>
                
                <!-- Modal Body -->
                <div class="p-6 overflow-y-auto max-h-[calc(90vh-130px)]">
                    <!-- Loading State -->
                    <div x-show="loading" class="flex justify-center items-center py-12">
                        <div class="w-10 h-10 border-4 border-indigo-200 border-t-indigo-600 rounded-full animate-spin"></div>
                    </div>

                    <!-- Content -->
                    <template x-if="riwayat && !loading">
                        <div class="space-y-5">
                            <!-- Informasi Anak & Tanggal -->
                            <div class="grid grid-cols-2 gap-4">
                                <div class="bg-gray-50 rounded-xl p-4 border border-gray-100">
                                    <p class="text-xs text-gray-500 font-medium uppercase tracking-wider">Nama Anak</p>
                                    <p class="text-sm font-semibold text-gray-800 mt-1.5" x-text="riwayat.anak?.nama_anak || '-'"></p>
                                </div>
                                <div class="bg-gray-50 rounded-xl p-4 border border-gray-100">
                                    <p class="text-xs text-gray-500 font-medium uppercase tracking-wider">Tanggal Konsultasi</p>
                                    <p class="text-sm font-semibold text-gray-800 mt-1.5" x-text="new Date(riwayat.created_at).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' })"></p>
                                </div>
                            </div>

                            <!-- Hasil Diagnosa dengan Progress Bar -->
                            <div class="bg-gradient-to-br from-indigo-50 via-indigo-50/50 to-white rounded-xl p-5 border border-indigo-100">
                                <p class="text-xs text-gray-500 font-medium uppercase tracking-wider">Hasil Diagnosa</p>
                                <div class="flex items-center justify-between mt-1.5">
                                    <p class="text-lg font-bold text-gray-800" 
                                       x-text="riwayat.penyakit?.nama_penyakit || riwayat.kesimpulan || '-'"></p>
                                    <span class="text-sm font-semibold text-indigo-600" x-text="(riwayat.hasil_bayes || 0) + '%'"></span>
                                </div>
                                <div class="mt-2 w-full bg-white/70 rounded-full h-2.5 overflow-hidden shadow-inner">
                                    <div class="bg-gradient-to-r from-indigo-500 via-indigo-600 to-purple-500 h-2.5 rounded-full transition-all duration-1000 ease-out" 
                                         :style="'width: ' + (riwayat.hasil_bayes || 0) + '%'"></div>
                                </div>
                                <p class="text-xs text-gray-400 mt-2">
                                    Tingkat probabilitas berdasarkan analisis gejala
                                </p>
                            </div>

                            <!-- Gejala yang Dipilih -->
                            <div>
                                <h3 class="font-semibold text-gray-800 text-sm mb-3 flex items-center gap-2">
                                    <span class="w-1 h-4 bg-indigo-500 rounded-full"></span>
                                    Gejala yang Dipilih
                                </h3>
                                <div class="flex flex-wrap gap-2">
                                    <template x-for="detail in riwayat.detail_konsultasi" :key="detail.id">
                                        <span class="px-3 py-1.5 bg-gray-100 text-gray-700 rounded-lg text-xs font-medium border border-gray-200 hover:bg-indigo-50 hover:border-indigo-200 transition-all duration-200">
                                            <span x-text="detail.gejala?.nama_gejala || 'Gejala tidak diketahui'"></span>
                                        </span>
                                    </template>
                                </div>
                            </div>

                            <!-- ====== SOLUSI ====== -->
                            <div x-data="{ solusi: riwayat.penyakit?.solusi || riwayat.solusi || '' }"
                                 x-show="solusi"
                                 x-transition:enter.delay.300ms
                                 class="bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200 rounded-xl p-4 mt-2 shadow-sm">
                                <h4 class="font-bold text-blue-800 flex items-center gap-2 text-sm">
                                    <i class="fas fa-lightbulb text-yellow-500"></i> 
                                    Saran Tindakan
                                </h4>
                                <p class="text-blue-700 text-sm leading-relaxed mt-1.5" 
                                   x-text="solusi">
                                </p>
                            </div>

                            <!-- Jika tidak ada solusi -->
                            <div x-data="{ solusi: riwayat.penyakit?.solusi || riwayat.solusi || '' }"
                                 x-show="!solusi"
                                 x-transition:enter.delay.300ms
                                 class="bg-gray-50 border border-gray-200 rounded-xl p-4 mt-2 text-center">
                                <p class="text-gray-400 text-sm">
                                    <i class="fas fa-info-circle mr-1"></i> Tidak ada saran untuk diagnosa ini
                                </p>
                            </div>
                        </div>
                    </template>
                </div>
                
                <!-- Modal Footer -->
                <div class="border-t border-gray-100 px-6 py-4 bg-gray-50/30">
                    <button @click="openModal = false" 
                            class="w-full bg-indigo-600 text-white py-2.5 rounded-xl hover:bg-indigo-700 transition-all duration-200 font-medium shadow-sm shadow-indigo-200 hover:shadow-md hover:-translate-y-0.5">
                        <i class="fas fa-times mr-2"></i> Tutup Detail
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- ====== SWEETALERT2 ====== -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @if(session('success'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session('success') }}',
                timer: 3000,
                timerProgressBar: true,
                showConfirmButton: true,
                confirmButtonColor: '#4f46e5',
                confirmButtonText: 'OK',
                position: 'center',
                backdrop: 'rgba(0,0,0,0.4)',
                showClass: { popup: 'animate__animated animate__bounceIn' },
                hideClass: { popup: 'animate__animated animate__bounceOut' }
            });
        });
    </script>
    @endif

    @if(session('error'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: '{{ session('error') }}',
                timer: 3000,
                timerProgressBar: true,
                showConfirmButton: true,
                confirmButtonColor: '#dc2626',
                confirmButtonText: 'OK',
                position: 'center',
                backdrop: 'rgba(0,0,0,0.4)',
                showClass: { popup: 'animate__animated animate__headShake' },
                hideClass: { popup: 'animate__animated animate__bounceOut' }
            });
        });
    </script>
    @endif

    <!-- ====== INIT AOS ====== -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            AOS.init({
                duration: 700,
                once: true,
                easing: 'ease-in-out'
            });
        });
    </script>

    <style>
        [x-cloak] { display: none !important; }
        @keyframes spin { to { transform: rotate(360deg); } }
        .animate-spin { animation: spin 1s linear infinite; }
        table tbody tr { transition: all 0.2s ease; }
    </style>
</x-app-layout>