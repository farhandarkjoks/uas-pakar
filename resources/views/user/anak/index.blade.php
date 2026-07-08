<x-app-layout>
    <div class="py-12" x-data="{
        openModal: false,
        openEditModal: false,
        editData: {
            id: '',
            nama_anak: '',
            usia: '',
            jenis_kelamin: ''
        },
        setEditData(id, nama, usia, jenis) {
            this.editData.id = id;
            this.editData.nama_anak = nama;
            this.editData.usia = usia;
            this.editData.jenis_kelamin = jenis;
            this.openEditModal = true;
        }
    }">
        <div class="max-w-6xl mx-auto px-4">

            <!-- Header -->
            <div class="flex flex-wrap justify-between items-center mb-8 gap-4">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">Data Anak</h2>
                    <p class="text-sm text-gray-500 mt-1">Kelola data anak yang terdaftar</p>
                </div>
                <button @click="openModal = true" 
                        class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2.5 rounded-xl shadow-md hover:shadow-lg transition-all duration-200 flex items-center gap-2 font-medium">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    Tambah Anak
                </button>
            </div>

            <!-- Card Table -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden transition-shadow duration-300 hover:shadow-md">
                <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/30">
                    <span class="text-sm font-semibold text-gray-700">Daftar Anak</span>
                    <span class="text-xs text-gray-400 bg-white px-3 py-1 rounded-full shadow-sm border border-gray-100">
                        {{ $anaks->count() }} data
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-gray-50/50 border-b border-gray-100">
                            <tr>
                                <th class="px-6 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Nama</th>
                                <th class="px-6 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Usia</th>
                                <th class="px-6 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Jenis Kelamin</th>
                                <th class="px-6 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($anaks as $anak)
                            <tr class="hover:bg-indigo-50/30 transition-colors duration-200 group">
                                <td class="px-6 py-4 font-medium text-gray-900">
                                    <span class="inline-flex items-center gap-2">
                                        <span class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 text-xs font-bold">
                                            {{ strtoupper(substr($anak->nama_anak, 0, 1)) }}
                                        </span>
                                        {{ $anak->nama_anak }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-blue-50 text-blue-700 border border-blue-200">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        {{ $anak->usia }} Tahun
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    @if($anak->jenis_kelamin == 'L')
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-sky-50 text-sky-700 border border-sky-200">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                            Laki-laki
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-pink-50 text-pink-700 border border-pink-200">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                            Perempuan
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <!-- Tombol Detail -->
                                        <a href="{{ route('user.anak.show', $anak->id) }}" 
                                           class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg text-sm font-medium transition-all duration-200 hover:shadow-sm bg-indigo-50 text-indigo-600 hover:bg-indigo-100 hover:text-indigo-700">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                            Detail
                                        </a>
                                        <!-- Tombol Edit -> buka modal edit -->
                                        <button type="button"
                                                @click="setEditData(
                                                    '{{ $anak->id }}',
                                                    '{{ addslashes($anak->nama_anak) }}',
                                                    '{{ $anak->usia }}',
                                                    '{{ $anak->jenis_kelamin }}'
                                                )"
                                                class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg text-sm font-medium transition-all duration-200 hover:shadow-sm bg-amber-50 text-amber-600 hover:bg-amber-100 hover:text-amber-700">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                            Edit
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-6 py-16 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                                            </svg>
                                        </div>
                                        <p class="text-gray-500 font-medium">Belum ada data anak</p>
                                        <p class="text-gray-400 text-sm mt-1">Tambahkan data anak pertama Anda</p>
                                        <button @click="openModal = true" 
                                                class="inline-flex items-center gap-1.5 mt-4 text-indigo-600 hover:text-indigo-800 font-medium text-sm hover:underline transition">
                                            Tambah Anak
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pagination (jika controller menggunakan paginate) -->
            @if(method_exists($anaks, 'links'))
            <div class="mt-6">
                {{ $anaks->links() }}
            </div>
            @endif

            <!-- ===== MODAL TAMBAH ANAK ===== -->
            <div x-show="openModal" 
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
                 class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm p-4" x-cloak>
                <div @click.away="openModal = false" 
                     class="bg-white rounded-2xl p-8 max-w-lg w-full shadow-2xl">
                    <h3 class="text-xl font-bold mb-6 text-gray-800 flex items-center gap-2">
                        <span class="w-8 h-8 bg-indigo-100 rounded-lg flex items-center justify-center text-indigo-600 text-sm font-bold">+</span>
                        Tambah Data Anak
                    </h3>
                    <form action="{{ route('user.anak.store') }}" method="POST">
                        @csrf
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Nama Lengkap</label>
                                <input type="text" name="nama_anak" 
                                       class="w-full rounded-xl border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 shadow-sm" 
                                       required placeholder="Masukkan nama anak">
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-1">Usia (Tahun)</label>
                                    <input type="number" name="usia" 
                                           class="w-full rounded-xl border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 shadow-sm" 
                                           required placeholder="Contoh: 5">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-1">Jenis Kelamin</label>
                                    <select name="jenis_kelamin" 
                                            class="w-full rounded-xl border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
                                        <option value="L">Laki-laki</option>
                                        <option value="P">Perempuan</option>
                                    </select>
                                </div>
                            </div>
                            <div class="pt-4 flex gap-3">
                                <button type="submit" 
                                        class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white py-3 rounded-xl font-bold transition shadow-md hover:shadow-lg">
                                    Simpan Data
                                </button>
                                <button type="button" @click="openModal = false" 
                                        class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 py-3 rounded-xl font-bold transition">
                                    Batal
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- ===== MODAL EDIT ANAK (diperbaiki) ===== -->
            <div x-show="openEditModal" 
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
                 class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm p-4" x-cloak>
                <div @click.away="openEditModal = false" 
                     class="bg-white rounded-2xl p-8 max-w-lg w-full shadow-2xl">
                    <h3 class="text-xl font-bold mb-6 text-gray-800 flex items-center gap-2">
                        <span class="w-8 h-8 bg-amber-100 rounded-lg flex items-center justify-center text-amber-600 text-sm font-bold">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                            </svg>
                        </span>
                        Edit Data Anak
                    </h3>

                    <!-- PERBAIKAN: gunakan placeholder :id lalu replace dengan editData.id -->
                    <form :action="'{{ route('user.anak.update', ':id') }}'.replace(':id', editData.id)" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                                <input type="text" name="nama_anak" 
                                       class="w-full rounded-xl border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 shadow-sm" 
                                       required placeholder="Masukkan nama anak"
                                       x-model="editData.nama_anak">
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-1">Usia (Tahun) <span class="text-red-500">*</span></label>
                                    <input type="number" name="usia" 
                                           class="w-full rounded-xl border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 shadow-sm" 
                                           required placeholder="Contoh: 5" min="0"
                                           x-model="editData.usia">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-1">Jenis Kelamin <span class="text-red-500">*</span></label>
                                    <select name="jenis_kelamin" 
                                            class="w-full rounded-xl border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 shadow-sm"
                                            x-model="editData.jenis_kelamin">
                                        <option value="L">Laki-laki</option>
                                        <option value="P">Perempuan</option>
                                    </select>
                                </div>
                            </div>
                            <div class="pt-4 flex gap-3">
                                <button type="submit" 
                                        class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white py-3 rounded-xl font-bold transition shadow-md hover:shadow-lg">
                                    Perbarui Data
                                </button>
                                <button type="button" @click="openEditModal = false" 
                                        class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 py-3 rounded-xl font-bold transition">
                                    Batal
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>

    <!-- SweetAlert2 untuk Konfirmasi Hapus -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmDelete(deleteUrl) {
            Swal.fire({
                title: 'Yakin hapus?',
                text: "Data anak akan dihapus permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    const form = document.querySelector(`form[action="${deleteUrl}"]`);
                    if (form) {
                        form.submit();
                    } else {
                        const tempForm = document.createElement('form');
                        tempForm.method = 'POST';
                        tempForm.action = deleteUrl;
                        const csrf = document.createElement('input');
                        csrf.type = 'hidden';
                        csrf.name = '_token';
                        csrf.value = '{{ csrf_token() }}';
                        const method = document.createElement('input');
                        method.type = 'hidden';
                        method.name = '_method';
                        method.value = 'DELETE';
                        tempForm.appendChild(csrf);
                        tempForm.appendChild(method);
                        document.body.appendChild(tempForm);
                        tempForm.submit();
                    }
                }
            });
        }
    </script>

    <style>
        [x-cloak] { display: none !important; }
    </style>
</x-app-layout>