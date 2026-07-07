<x-app-layout>
    <div class="py-12 px-4">
        <div class="max-w-3xl mx-auto">
            <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
                
                <!-- Header -->
                <div class="text-center mb-10">
                    <div class="text-6xl mb-4">📊</div>
                    <h2 class="text-3xl font-extrabold text-gray-800">Hasil Diagnosa</h2>
                    <p class="text-gray-500 mt-2">Analisis deteksi dini untuk anak: 
                        {{-- Menggunakan optional untuk mencegah error jika anak tidak ditemukan --}}
                        <span class="font-bold text-emerald-600">{{ $konsultasi->anak->nama_anak ?? 'Anak tidak ditemukan' }}</span>
                    </p>
                </div>
                
                <!-- Skor -->
                <div class="flex justify-center mb-8">
                    <div class="bg-emerald-50 border border-emerald-100 p-8 rounded-3xl text-center w-full max-w-sm">
                        <p class="text-sm font-semibold text-emerald-700 uppercase tracking-wider">Tingkat Probabilitas</p>
                        <div class="text-5xl font-black text-emerald-600 mt-2">{{ number_format($konsultasi->hasil_bayes, 2) }}%</div>
                    </div>
                </div>

                <!-- Kesimpulan -->
                <div class="mb-6">
                    <p class="text-center text-gray-600 mb-2">Kesimpulan Analisis:</p>
                    <div class="bg-gray-50 p-6 rounded-2xl border border-gray-100 text-center">
                        <span class="text-xl font-bold text-gray-800">{{ $konsultasi->kesimpulan }}</span>
                    </div>
                </div>

                <!-- Keterangan Waktu (Data baru dari database) -->
                <p class="text-center text-xs text-gray-400 mb-8 italic">{{ $konsultasi->keterangan }}</p>

                <!-- Solusi -->
                <div class="bg-blue-50 border border-blue-100 p-6 rounded-2xl mb-10">
                    <h3 class="font-bold text-blue-900 flex items-center gap-2 mb-3">
                        <span>💡</span> Saran Tindakan
                    </h3>
                    <p class="text-blue-800 leading-relaxed text-sm">
                        {{ $solusi }}
                    </p>
                </div>

                <!-- Footer Action -->
                <div class="flex flex-col gap-3">
                    <a href="{{ route('user.dashboard') }}" class="w-full bg-emerald-600 text-white py-4 rounded-2xl font-bold hover:bg-emerald-700 transition text-center shadow-lg shadow-emerald-100">
                        Kembali ke Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>