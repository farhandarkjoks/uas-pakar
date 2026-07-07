<x-app-layout>
    <div class="py-12" x-data="{ openModal: false }">
        <div class="max-w-6xl mx-auto px-4">
            
            <div class="flex justify-between items-center mb-8">
                <h2 class="text-2xl font-bold text-gray-800">Data Anak</h2>
                <button @click="openModal = true" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-xl shadow-md transition-all duration-200 flex items-center gap-2">
                    <span>+</span> Tambah Anak
                </button>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="p-5 font-semibold text-gray-600">Nama</th>
                            <th class="p-5 font-semibold text-gray-600">Usia</th>
                            <th class="p-5 font-semibold text-gray-600">Jenis Kelamin</th>
                            <th class="p-5 font-semibold text-gray-600 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($anaks as $anak)
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="p-5 font-medium text-gray-900">{{ $anak->nama_anak }}</td>
                            <td class="p-5 text-gray-600">{{ $anak->usia }} Tahun</td>
                            <td class="p-5 text-gray-600">{{ $anak->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                            <td class="p-5 text-center flex justify-center gap-3">
                                <a href="{{ route('user.anak.show', $anak->id) }}" class="text-indigo-600 hover:text-indigo-800 font-medium transition">Detail</a>
                                <form action="{{ route('user.anak.destroy', $anak->id) }}" method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700 font-medium transition" onclick="return confirm('Yakin ingin menghapus data anak ini?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div x-show="openModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4" x-cloak>
                <div @click.away="openModal = false" class="bg-white rounded-2xl p-8 max-w-lg w-full shadow-2xl">
                    <h3 class="text-xl font-bold mb-6 text-gray-800">Tambah Data Anak</h3>
                    <form action="{{ route('user.anak.store') }}" method="POST">
                        @csrf
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Nama Lengkap</label>
                                <input type="text" name="nama_anak" class="w-full rounded-xl border-gray-300 focus:ring-indigo-500 focus:border-indigo-500" required>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-1">Usia</label>
                                    <input type="number" name="usia" class="w-full rounded-xl border-gray-300 focus:ring-indigo-500 focus:border-indigo-500" required>
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-1">Jenis Kelamin</label>
                                    <select name="jenis_kelamin" class="w-full rounded-xl border-gray-300 focus:ring-indigo-500">
                                        <option value="L">Laki-laki</option>
                                        <option value="P">Perempuan</option>
                                    </select>
                                </div>
                            </div>
                            <div class="pt-4 flex gap-3">
                                <button type="submit" class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white py-3 rounded-xl font-bold transition">Simpan Data</button>
                                <button type="button" @click="openModal = false" class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 py-3 rounded-xl font-bold transition">Batal</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>