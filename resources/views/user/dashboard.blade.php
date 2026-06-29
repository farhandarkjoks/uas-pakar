<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Wali / Guru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            
            {{-- Statistik Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 flex items-center justify-between transition hover:shadow-md">
                    <div>
                        <p class="text-sm text-gray-500 font-semibold uppercase tracking-wider">Anak Didaftarkan</p>
                        <h3 class="text-3xl font-bold text-gray-800 mt-1">{{ $totalAnak }} <span class="text-lg font-medium text-gray-500">Anak</span></h3>
                    </div>
                    <div class="p-4 bg-indigo-50 text-indigo-600 rounded-2xl text-2xl">👶</div>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 flex items-center justify-between transition hover:shadow-md">
                    <div>
                        <p class="text-sm text-gray-500 font-semibold uppercase tracking-wider">Total Tes Dilakukan</p>
                        <h3 class="text-3xl font-bold text-gray-800 mt-1">{{ $totalKonsultasi }} <span class="text-lg font-medium text-gray-500">Tes</span></h3>
                    </div>
                    <div class="p-4 bg-emerald-50 text-emerald-600 rounded-2xl text-2xl">📋</div>
                </div>
            </div>

            {{-- Call to Action --}}
            <div class="bg-gradient-to-r from-indigo-700 to-indigo-900 p-8 rounded-2xl shadow-lg text-white flex flex-col md:flex-row items-center justify-between gap-6">
                <div>
                    <h3 class="text-xl font-bold">Deteksi Dini Disleksia</h3>
                    <p class="text-indigo-100 mt-1 max-w-xl">Gunakan modul kuesioner berbasis Teorema Bayes untuk mendeteksi indikasi disleksia pada anak sejak dini secara akurat.</p>
                </div>
                <a href="{{ route('user.konsultasi.index') }}" class="bg-white text-indigo-900 px-6 py-3 rounded-xl font-bold hover:bg-indigo-50 transition shadow-sm whitespace-nowrap">
                    🎯 Mulai Konsultasi
                </a>
            </div>

            {{-- Tabel Riwayat --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="p-6 border-b border-gray-100">
                    <h3 class="text-lg font-bold text-gray-800">Riwayat Konsultasi Terakhir</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-gray-50 text-gray-600 uppercase text-xs font-semibold">
                            <tr>
                                <th class="py-4 px-6">Nama Anak</th>
                                <th class="py-4 px-6">Tanggal</th>
                                <th class="py-4 px-6">Skor Bayes</th>
                                <th class="py-4 px-6">Kesimpulan</th>
                                <th class="py-4 px-6 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($riwayatTerakhir as $riwayat)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="py-4 px-6 font-medium text-gray-900">{{ $riwayat->anak->nama }}</td>
                                <td class="py-4 px-6 text-gray-500 text-sm">{{ $riwayat->created_at->format('d M Y, H:i') }}</td>
                                <td class="py-4 px-6 font-bold text-indigo-600">{{ number_format($riwayat->hasil_bayes, 2) }}%</td>
                                <td class="py-4 px-6">
                                    <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wide {{ $riwayat->hasil_bayes >= 75 ? 'bg-red-100 text-red-800' : ($riwayat->hasil_bayes >= 40 ? 'bg-amber-100 text-amber-800' : 'bg-green-100 text-green-800') }}">
                                        {{ $riwayat->kesimpulan }}
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-center">
                                    <a href="{{ route('user.konsultasi.show', $riwayat->id) }}" class="text-indigo-600 hover:text-indigo-900 font-semibold text-sm">Detail</a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-gray-400">Belum ada riwayat konsultasi.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>