@extends('layouts.admin')

@section('title', 'Data Dokter')

@section('content')
<div class="p-6" x-data="{ 
    showModal: {{ $errors->any() ? 'true' : 'false' }},
    editMode: false,
    showDeleteModal: false,
    deleteId: null,
    deleteName: '',
    showSuccessModal: false,
    successMessage: '',
    successTitle: '',
    
    openModal(edit = false, data = null) {
        this.showModal = true;
        this.editMode = edit;
        const form = document.getElementById('dokterForm');
        
        if (edit && data) {
            form.action = '/admin/data/dokter/' + data.id;
            form.querySelector('input[name=_method]').value = 'PUT';
            form.querySelector('input[name=nama]').value = data.nama || '';
            form.querySelector('input[name=spesialisasi]').value = data.spesialisasi || '';
            form.querySelector('input[name=no_telp]').value = data.no_telp || '';
            form.querySelector('textarea[name=alamat]').value = data.alamat || '';
        } else {
            form.action = '{{ route('admin.data.dokter.store') }}';
            form.querySelector('input[name=_method]').value = 'POST';
            form.reset();
        }
    },
    
    closeModal() {
        this.showModal = false;
        document.getElementById('dokterForm').reset();
    },
    
    openDeleteModal(id, name) {
        this.deleteId = id;
        this.deleteName = name;
        this.showDeleteModal = true;
    },
    
    closeDeleteModal() {
        this.showDeleteModal = false;
        this.deleteId = null;
        this.deleteName = '';
    },
    
    confirmDelete() {
        if (this.deleteId) {
            document.getElementById('delete-form-' + this.deleteId).submit();
            this.showDeleteModal = false;
        }
    },
    
    showSuccess(title, message) {
        this.successTitle = title;
        this.successMessage = message;
        this.showSuccessModal = true;
        setTimeout(() => {
            this.showSuccessModal = false;
        }, 3000);
    }
}">
    
    <!-- Header -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h3 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                    <span class="bg-gradient-to-r from-indigo-500 to-purple-600 p-2 rounded-xl text-white text-lg">👨‍⚕️</span>
                    Data Dokter
                </h3>
                <p class="text-gray-500 text-sm mt-1">Kelola data dokter dan pakar yang terdaftar dalam sistem</p>
            </div>
            <button @click="openModal(false)" 
                    class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-5 py-2.5 rounded-xl hover:shadow-lg hover:shadow-indigo-200 transition-all duration-300 flex items-center gap-2 hover:-translate-y-0.5">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Tambah Dokter
            </button>
        </div>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 flex items-center gap-4 hover:shadow-md transition-all duration-300 hover:-translate-y-1">
            <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center text-indigo-600 text-2xl">
                👨‍⚕️
            </div>
            <div>
                <p class="text-xs text-gray-400 font-semibold uppercase tracking-wider">Total Dokter</p>
                <p class="text-2xl font-bold text-gray-800">{{ $dokters->count() }}</p>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 flex items-center gap-4 hover:shadow-md transition-all duration-300 hover:-translate-y-1">
            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center text-green-600 text-2xl">
                ✅
            </div>
            <div>
                <p class="text-xs text-gray-400 font-semibold uppercase tracking-wider">Aktif</p>
                <p class="text-2xl font-bold text-gray-800">{{ $dokters->where('status', 'aktif')->count() ?? $dokters->count() }}</p>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 flex items-center gap-4 hover:shadow-md transition-all duration-300 hover:-translate-y-1">
            <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center text-purple-600 text-2xl">
                📋
            </div>
            <div>
                <p class="text-xs text-gray-400 font-semibold uppercase tracking-wider">Spesialisasi</p>
                <p class="text-2xl font-bold text-gray-800">{{ $dokters->pluck('spesialisasi')->unique()->count() }}</p>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 flex items-center gap-4 hover:shadow-md transition-all duration-300 hover:-translate-y-1">
            <div class="w-12 h-12 bg-amber-100 rounded-xl flex items-center justify-center text-amber-600 text-2xl">
                📞
            </div>
            <div>
                <p class="text-xs text-gray-400 font-semibold uppercase tracking-wider">Kontak</p>
                <p class="text-2xl font-bold text-gray-800">{{ $dokters->count() }}</p>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden transition-all duration-300 hover:shadow-md">
        <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
            <h4 class="font-semibold text-gray-700">Daftar Dokter</h4>
            <span class="text-xs text-gray-400 bg-white px-3 py-1 rounded-full shadow-sm">{{ $dokters->count() }} data</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3.5 text-xs font-bold text-gray-500 uppercase tracking-wider">#</th>
                        <th class="px-6 py-3.5 text-xs font-bold text-gray-500 uppercase tracking-wider">Nama Dokter</th>
                        <th class="px-6 py-3.5 text-xs font-bold text-gray-500 uppercase tracking-wider">Spesialisasi</th>
                        <th class="px-6 py-3.5 text-xs font-bold text-gray-500 uppercase tracking-wider">No. Telp</th>
                        <th class="px-6 py-3.5 text-xs font-bold text-gray-500 uppercase tracking-wider">Alamat</th>
                        <th class="px-6 py-3.5 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($dokters as $item)
                    <tr class="hover:bg-indigo-50/30 transition-all duration-200 group">
                        <td class="px-6 py-4 text-sm text-gray-400 font-medium">{{ $loop->iteration }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <span class="w-9 h-9 rounded-full bg-gradient-to-br from-indigo-500 to-purple-500 text-white flex items-center justify-center text-xs font-bold shadow-md shadow-indigo-200">
                                    {{ Str::upper(Str::substr($item->nama, 0, 1)) }}
                                </span>
                                <span class="text-sm font-semibold text-gray-800">{{ $item->nama }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 bg-indigo-50 text-indigo-700 rounded-full text-xs font-medium border border-indigo-100">
                                {{ $item->spesialisasi }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $item->no_telp }}</td>
                        <td class="px-6 py-4 text-sm text-gray-500 max-w-[180px] truncate" title="{{ $item->alamat }}">
                            {{ $item->alamat ?: '-' }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center gap-1">
                                <button @click="openModal(true, {{ json_encode($item) }})" 
                                        class="p-2 text-indigo-600 hover:bg-indigo-50 rounded-lg transition-all duration-200 hover:scale-110" title="Edit">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                </button>
                                <button @click="openDeleteModal({{ $item->id }}, '{{ $item->nama }}')" 
                                        class="p-2 text-red-500 hover:bg-red-50 rounded-lg transition-all duration-200 hover:scale-110" title="Hapus">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                                <form id="delete-form-{{ $item->id }}" 
                                      action="{{ route('admin.data.dokter.destroy', $item->id) }}" 
                                      method="POST" 
                                      style="display: none;">
                                    @csrf 
                                    @method('DELETE')
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-16 text-center">
                            <div class="text-6xl mb-4">📭</div>
                            <p class="text-gray-500 font-medium">Belum ada data dokter</p>
                            <p class="text-gray-400 text-sm mt-1">Klik tombol <span class="font-semibold text-indigo-600">"Tambah Dokter"</span> untuk menambahkan</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Form -->
    <div x-show="showModal" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4" 
         x-cloak>
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg p-6 max-h-[90vh] overflow-y-auto" @click.away="closeModal()">
            <div class="flex items-center justify-between border-b border-gray-200 pb-4 mb-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white text-xl" 
                         x-text="editMode ? '✏️' : '➕'">
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-800" x-text="editMode ? 'Edit Data Dokter' : 'Tambah Dokter Baru'"></h3>
                        <p class="text-xs text-gray-500" x-text="editMode ? 'Ubah informasi dokter' : 'Isi data dokter baru'"></p>
                    </div>
                </div>
                <button @click="closeModal()" class="p-2 hover:bg-gray-100 rounded-lg transition">
                    <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <form id="dokterForm" action="" method="POST">
                @csrf
                <input type="hidden" name="_method" value="POST">
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nama Dokter <span class="text-red-500">*</span></label>
                        <input type="text" name="nama" placeholder="Masukkan nama dokter" 
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition outline-none text-sm" required>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Spesialisasi <span class="text-red-500">*</span></label>
                        <input type="text" name="spesialisasi" placeholder="Contoh: Psikolog Anak, Dokter Anak" 
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition outline-none text-sm" required>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">No. Telepon <span class="text-red-500">*</span></label>
                        <input type="text" name="no_telp" placeholder="Contoh: 081234567890" 
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition outline-none text-sm" required>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Alamat</label>
                        <textarea name="alamat" placeholder="Masukkan alamat lengkap" 
                                  class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition outline-none text-sm" rows="3"></textarea>
                    </div>
                </div>

                @if($errors->any())
                <div class="mt-4 p-3 bg-red-50 border border-red-200 rounded-xl text-red-700 text-sm">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <div class="mt-6 flex gap-3 pt-4 border-t border-gray-200">
                    <button type="button" @click="closeModal()" 
                            class="flex-1 px-4 py-2.5 border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 transition font-medium text-sm">
                        Batal
                    </button>
                    <button type="submit" 
                            class="flex-1 px-4 py-2.5 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-xl hover:shadow-lg hover:shadow-indigo-200 transition-all duration-300 font-medium text-sm">
                        💾 Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Delete -->
    <div x-show="showDeleteModal" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4" 
         x-cloak>
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-6" @click.away="closeDeleteModal()">
            <div class="text-center">
                <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4 animate-pulse">
                    <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-gray-900 mb-2">Konfirmasi Hapus</h3>
                <p class="text-sm text-gray-500 mb-2">
                    Apakah Anda yakin ingin menghapus data dokter:
                </p>
                <p class="text-sm font-semibold text-gray-800 mb-6" x-text="deleteName"></p>
                <div class="flex gap-3">
                    <button @click="closeDeleteModal()" 
                            class="flex-1 px-4 py-2.5 border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 transition font-medium text-sm">
                        Batal
                    </button>
                    <button @click="confirmDelete()" 
                            class="flex-1 px-4 py-2.5 bg-red-600 text-white rounded-xl hover:bg-red-700 transition font-medium text-sm shadow-md shadow-red-200">
                        Ya, Hapus
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Success -->
    <div x-show="showSuccessModal" 
         x-transition:enter="transition ease-out duration-500"
         x-transition:enter-start="opacity-0 scale-50"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-300"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-50"
         class="fixed inset-0 z-[999] flex items-center justify-center bg-black/60 backdrop-blur-sm" 
         x-cloak>
        <div class="bg-white rounded-3xl shadow-2xl max-w-sm w-full mx-4 p-8 text-center">
            <div class="relative mx-auto w-24 h-24 mb-4">
                <div class="absolute inset-0 bg-gradient-to-r from-green-400 to-emerald-500 rounded-full animate-ping opacity-25"></div>
                <div class="relative w-24 h-24 bg-gradient-to-r from-green-400 to-emerald-500 rounded-full flex items-center justify-center shadow-2xl shadow-green-200">
                    <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="4" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
            </div>
            
            <h3 class="text-2xl font-extrabold text-gray-800 mb-2" x-text="successTitle"></h3>
            <p class="text-gray-500 text-sm" x-text="successMessage"></p>
            
            <button @click="showSuccessModal = false" 
                    class="mt-6 px-6 py-2.5 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 transition font-medium text-sm shadow-md shadow-indigo-200">
                OK
            </button>
        </div>
    </div>

    <!-- Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            function showSuccessModal(title, message) {
                const appData = document.querySelector('[x-data]');
                if (appData && appData.__x) {
                    const data = appData.__x.$data;
                    if (data && typeof data.showSuccess === 'function') {
                        data.showSuccess(title, message);
                        return true;
                    }
                }
                return false;
            }

            @if(session('success'))
                setTimeout(function() {
                    const shown = showSuccessModal('Berhasil!', '{{ session('success') }}');
                    if (!shown) {
                        alert('{{ session('success') }}');
                    }
                }, 300);
            @endif

            @if(session('error'))
                setTimeout(function() {
                    const shown = showSuccessModal('Gagal!', '{{ session('error') }}');
                    if (!shown) {
                        alert('{{ session('error') }}');
                    }
                }, 300);
            @endif

            @if(session('toast'))
                setTimeout(function() {
                    const toast = {{ Js::from(session('toast')) }};
                    const shown = showSuccessModal(toast.title, toast.message);
                    if (!shown) {
                        alert(toast.message);
                    }
                }, 300);
            @endif

            setTimeout(function() {
                document.querySelectorAll('.bg-green-50, .bg-red-50, .bg-amber-50, .bg-blue-50').forEach(function(el) {
                    if (!el.closest('[x-data]')) {
                        el.remove();
                    }
                });
            }, 500);
        });
    </script>

    <style>
        [x-cloak] { display: none !important; }
    </style>
    
</div>
<!-- ===== TAMBAHKAN CSS INI UNTUK MEMPERKECIL LATAR ===== -->
<style>
    /* Perkecil latar halaman data dokter */
    .p-6 {
   
        padding-top: 3.5rem !important;
    }
    

</style>
@endsection
