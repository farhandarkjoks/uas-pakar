@extends('layouts.admin')

@section('title', 'Riwayat Konsultasi')

@section('content')
<div class="p-6" x-data="{ modalOpen: false, riwayatDetail: null, loading: false }">
    <div class="flex justify-between items-center mb-6">
        <h3 class="text-2xl font-bold text-gray-800">Riwayat Konsultasi</h3>
    </div>

    @if(session('success'))
        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                    <tr>
                        <th class="px-6 py-3">User (Orang Tua)</th>
                        <th class="px-6 py-3">Nama Anak</th>
                        <th class="px-6 py-3">Kesimpulan</th>
                        <th class="px-6 py-3">Tanggal</th>
                        <th class="px-6 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($riwayats as $riwayat)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-6 py-4">{{ $riwayat->user?->name ?? 'User Tidak Diketahui' }}</td>
                            <td class="px-6 py-4">{{ $riwayat->anak?->nama_anak ?? '-' }}</td>
                            <td class="px-6 py-4 font-medium text-indigo-600">{{ $riwayat->kesimpulan }}</td>
                            <td class="px-6 py-4">{{ $riwayat->created_at->format('d M Y, H:i') }}</td>
                            <td class="px-6 py-4 flex justify-center gap-2">
                                <button @click="loading = true; fetch(`/admin/riwayat/{{ $riwayat->id }}`)
                                    .then(res => res.json())
                                    .then(data => { riwayatDetail = data.data; modalOpen = true; loading = false; })" 
                                    class="px-3 py-1 bg-blue-100 text-blue-600 rounded hover:bg-blue-200">
                                    Detail
                                </button>
                                
                                <form action="{{ route('admin.riwayat.destroy', $riwayat->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="px-3 py-1 bg-red-100 text-red-600 rounded hover:bg-red-200">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-center text-gray-400">Tidak ada data riwayat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 border-t border-gray-200">
            {{ $riwayats->links() }}
        </div>
    </div>

    <!-- Modal Detail -->
    <div x-show="modalOpen" class="fixed inset-0 bg-black/50 flex items-center justify-center p-4 z-50" x-cloak>
        <div class="bg-white rounded-xl p-6 w-full max-w-lg max-h-[80vh] overflow-y-auto" @click.away="modalOpen = false">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold">Detail Konsultasi</h3>
                <button @click="modalOpen = false" class="text-gray-500 hover:text-black text-2xl">&times;</button>
            </div>
            
            <template x-if="riwayatDetail">
                <div class="space-y-3">
                    <p><strong>User:</strong> <span x-text="riwayatDetail.user?.name"></span></p>
                    <p><strong>Anak:</strong> <span x-text="riwayatDetail.anak?.nama_anak"></span></p>
                    <p><strong>Kesimpulan:</strong> <span x-text="riwayatDetail.kesimpulan"></span></p>
                    
                    <h4 class="font-bold mt-4 border-b pb-1">Gejala yang Dipilih:</h4>
                    <ul class="list-disc pl-5 text-sm">
                        <template x-for="detail in riwayatDetail.details" :key="detail.id">
                            <li x-text="detail.gejala?.nama_gejala"></li>
                        </template>
                    </ul>

                    <h4 class="font-bold mt-4 border-b pb-1">Solusi/Keterangan:</h4>
                    <p class="text-sm bg-gray-50 p-3 rounded" x-text="riwayatDetail.keterangan || 'Tidak ada keterangan'"></p>
                </div>
            </template>

            <button @click="modalOpen = false" class="mt-6 w-full bg-gray-800 text-white py-2 rounded hover:bg-gray-700">Tutup</button>
        </div>
    </div>
</div>
<!-- ===== TAMBAHKAN CSS INI UNTUK PERBAIKAN SPASI ===== -->
<style>
    /* Riwayat konsultasi spacing fix */
    .p-6 {
        padding-top: 5rem !important;
        padding-bottom: 12rem !important;
    }
    
    .bg-white.rounded-xl.shadow-sm {
        margin-bottom: 6rem !important;
    }
    
    /* Responsif */
    @media (max-width: 640px) {
        .p-6 {
            padding-top: 5.5rem !important;
            padding-bottom: 15rem !important;
        }
    }
</style>
@endsection