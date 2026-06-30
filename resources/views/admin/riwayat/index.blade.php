<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Riwayat Konsultasi
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    @if(session('success'))
                        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3">User</th>
                                    <th class="px-6 py-3">Nama Anak</th>
                                    <th class="px-6 py-3">Kesimpulan</th>
                                    <th class="px-6 py-3">Tanggal</th>
                                    <th class="px-6 py-3 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($riwayats as $riwayat)
                                    <tr class="border-b hover:bg-gray-50">
                                        <td class="px-6 py-4">{{ $riwayat->user->name }}</td>
                                        <td class="px-6 py-4">{{ $riwayat->anak->nama_lengkap ?? '-' }}</td>
                                        <td class="px-6 py-4 font-medium text-indigo-600">{{ $riwayat->kesimpulan }}</td>
                                        <td class="px-6 py-4">{{ $riwayat->created_at->format('d M Y, H:i') }}</td>
                                        <td class="px-6 py-4 flex justify-center gap-2">
                                            <a href="{{ route('admin.riwayat.show', $riwayat->id) }}" class="px-3 py-1 bg-blue-100 text-blue-600 rounded hover:bg-blue-200">Detail</a>
                                            
                                            <form action="{{ route('admin.riwayat.destroy', $riwayat->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="px-3 py-1 bg-red-100 text-red-600 rounded hover:bg-red-200">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-4 text-center">Tidak ada data riwayat.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $riwayats->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>