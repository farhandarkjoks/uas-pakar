<x-app-layout>
    <div class="py-12" x-data="{ 
        openEditModal: false,
        loading: false
    }">
        <div class="max-w-4xl mx-auto px-4">

            <!-- Breadcrumb & Back Button -->
            <div class="flex items-center gap-3 mb-6">
                <a href="{{ route('user.anak.index') }}" 
                   class="inline-flex items-center gap-2 text-indigo-600 hover:text-indigo-800 font-medium transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Kembali
                </a>
                <span class="text-gray-300">|</span>
                <span class="text-sm text-gray-500">Detail Anak</span>
            </div>

            <!-- Detail Card -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden transition-shadow duration-300 hover:shadow-md">
                <!-- Header -->
                <div class="px-6 py-5 border-b border-gray-100 bg-gray-50/30 flex items-center gap-3">
                    <div class="w-12 h-12 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 text-xl font-bold">
                        {{ strtoupper(substr($anak->nama_anak, 0, 1)) }}
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-800">{{ $anak->nama_anak }}</h2>
                        <p class="text-sm text-gray-500">Detail data anak</p>
                    </div>
                </div>

                <!-- Body -->
                <div class="p-6 space-y-6">
                    <!-- Informasi Dasar -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="bg-gray-50 rounded-xl p-5 border border-gray-100">
                            <p class="text-xs text-gray-500 font-medium uppercase tracking-wider">Nama Lengkap</p>
                            <p class="text-base font-semibold text-gray-800 mt-1.5">{{ $anak->nama_anak }}</p>
                        </div>
                        <div class="bg-gray-50 rounded-xl p-5 border border-gray-100">
                            <p class="text-xs text-gray-500 font-medium uppercase tracking-wider">Usia</p>
                            <p class="text-base font-semibold text-gray-800 mt-1.5">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-sm font-medium bg-blue-50 text-blue-700 border border-blue-200">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    {{ $anak->usia }} Tahun
                                </span>
                            </p>
                        </div>
                    </div>

                    <!-- Jenis Kelamin -->
                    <div class="bg-gray-50 rounded-xl p-5 border border-gray-100">
                        <p class="text-xs text-gray-500 font-medium uppercase tracking-wider">Jenis Kelamin</p>
                        <p class="text-base font-semibold text-gray-800 mt-1.5">
                            @if($anak->jenis_kelamin == 'L')
                                <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full text-sm font-medium bg-sky-50 text-sky-700 border border-sky-200">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                    Laki-laki
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full text-sm font-medium bg-pink-50 text-pink-700 border border-pink-200">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                    Perempuan
                                </span>
                            @endif
                        </p>
                    </div>

                    <!-- Tanggal dibuat -->
                    <div class="bg-gray-50 rounded-xl p-5 border border-gray-100">
                        <p class="text-xs text-gray-500 font-medium uppercase tracking-wider">Terdaftar Sejak</p>
                        <p class="text-base font-semibold text-gray-800 mt-1.5">
                            {{ $anak->created_at ? \Carbon\Carbon::parse($anak->created_at)->translatedFormat('d F Y, H:i') : '-' }}
                        </p>
                    </div>
                </div>

                <!-- Footer Actions -->
                <div class="border-t border-gray-100 px-6 py-4 bg-gray-50/30 flex flex-wrap gap-3">
                    <a href="{{ route('user.anak.index') }}" 
                       class="inline-flex items-center gap-2 px-5 py-2.5 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition font-medium">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Kembali
                    </a>

                    <!-- Tombol Edit -> buka modal -->
                    <button @click="openEditModal = true" 
                            class="inline-flex items-center gap-2 px-5 py-2.5 bg-amber-600 text-white rounded-xl hover:bg-amber-700 transition shadow-sm hover:shadow-md font-medium">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                        </svg>
                        Edit Data
                    </button>

                    <!-- Tombol Hapus -->
                    <button type="button" 
                            onclick="confirmDelete('{{ route('user.anak.destroy', $anak->id) }}')"
                            class="inline-flex items-center gap-2 px-5 py-2.5 bg-red-600 text-white rounded-xl hover:bg-red-700 transition shadow-sm hover:shadow-md font-medium">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        Hapus Data
                    </button>
                </div>
            </div>

            <!-- ===== MODAL EDIT ===== -->
            <div x-show="openEditModal" 
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
                 class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm p-4" 
                 x-cloak>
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

                    <form action="{{ route('user.anak.update', $anak->id) }}" method="POST" 
                          @submit="loading = true">
                        @csrf
                        @method('PUT')

                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                                <input type="text" name="nama_anak" 
                                       class="w-full rounded-xl border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 shadow-sm @error('nama_anak') border-red-500 @enderror" 
                                       value="{{ old('nama_anak', $anak->nama_anak) }}" 
                                       required placeholder="Masukkan nama anak">
                                @error('nama_anak')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-1">Usia (Tahun) <span class="text-red-500">*</span></label>
                                    <input type="number" name="usia" 
                                           class="w-full rounded-xl border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 shadow-sm @error('usia') border-red-500 @enderror" 
                                           value="{{ old('usia', $anak->usia) }}" 
                                           required placeholder="Contoh: 5" min="0">
                                    @error('usia')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-1">Jenis Kelamin <span class="text-red-500">*</span></label>
                                    <select name="jenis_kelamin" 
                                            class="w-full rounded-xl border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 shadow-sm @error('jenis_kelamin') border-red-500 @enderror">
                                        <option value="L" {{ old('jenis_kelamin', $anak->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                        <option value="P" {{ old('jenis_kelamin', $anak->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan</option>
                                    </select>
                                    @error('jenis_kelamin')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="pt-4 flex gap-3">
                                <button type="submit" 
                                        class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white py-3 rounded-xl font-bold transition shadow-md hover:shadow-lg flex items-center justify-center gap-2"
                                        :disabled="loading">
                                    <svg x-show="loading" class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    <span x-text="loading ? 'Menyimpan...' : 'Perbarui Data'"></span>
                                </button>
                                <button type="button" 
                                        @click="openEditModal = false" 
                                        class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 py-3 rounded-xl font-bold transition">
                                    Batal
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Form DELETE (untuk SweetAlert) -->
            <form id="delete-form" action="{{ route('user.anak.destroy', $anak->id) }}" method="POST" style="display:none;">
                @csrf
                @method('DELETE')
            </form>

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
                    const form = document.getElementById('delete-form');
                    if (form) {
                        form.submit();
                    } else {
                        // Fallback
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
        .animate-spin { animation: spin 1s linear infinite; }
        @keyframes spin { to { transform: rotate(360deg); } }
    </style>
</x-app-layout>