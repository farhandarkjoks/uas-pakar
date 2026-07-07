@extends('layouts.admin')

@section('title', 'Data Penyakit')

@section('content')
<div class="p-6 pb-20" x-data="{ 
    showModal: {{ $errors->any() ? 'true' : 'false' }},
    editMode: false,
    isSubmitting: false,
    openModal(edit = false, data = null) {
        this.showModal = true;
        this.editMode = edit;
        const form = document.getElementById('penyakitForm');
        if (edit && data) {
            form.action = '/admin/penyakit/' + data.id;
            form.querySelector('input[name=_method]').value = 'PUT';
            form.querySelector('input[name=kode_penyakit]').value = data.kode_penyakit;
            form.querySelector('input[name=nama_penyakit]').value = data.nama_penyakit;
            form.querySelector('textarea[name=deskripsi]').value = data.deskripsi || '';
            form.querySelector('textarea[name=solusi]').value = data.solusi || '';
        } else {
            form.action = '{{ route('admin.penyakit.store') }}';
            form.querySelector('input[name=_method]').value = 'POST';
            form.reset();
        }
    },
    closeModal() {
        this.showModal = false;
    }
}">
    
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <div class="animate-fade-in">
            <h3 class="text-2xl font-bold text-gray-800 flex items-center gap-3">
                <span class="bg-gradient-to-br from-indigo-500 to-purple-600 p-2.5 rounded-xl text-white text-xl shadow-lg shadow-indigo-200">
                    🏥
                </span>
                Data Penyakit
            </h3>
            <p class="text-gray-500 text-sm mt-1">Kelola jenis penyakit / tingkat kecanduan yang terdaftar di sistem</p>
        </div>
        <button @click="openModal(false)" 
                class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-6 py-2.5 rounded-xl hover:shadow-lg hover:shadow-indigo-200 transition-all duration-300 flex items-center gap-2 hover:-translate-y-0.5 font-medium whitespace-nowrap">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Tambah Penyakit
        </button>
    </div>

    <!-- Tabel -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden transition-all duration-300 hover:shadow-md mb-12">
        <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
            <h4 class="font-semibold text-gray-700">Daftar Penyakit</h4>
            <span class="text-xs text-gray-400 bg-gray-50 px-3 py-1 rounded-full">{{ $penyakits->count() }} data</span>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gradient-to-r from-gray-50 to-gray-100/50">
                        <th class="px-6 py-3.5 text-xs font-bold text-gray-500 uppercase tracking-wider">Kode</th>
                        <th class="px-6 py-3.5 text-xs font-bold text-gray-500 uppercase tracking-wider">Nama Penyakit</th>
                        <th class="px-6 py-3.5 text-xs font-bold text-gray-500 uppercase tracking-wider">Deskripsi</th>
                        <th class="px-6 py-3.5 text-xs font-bold text-gray-500 uppercase tracking-wider">Solusi</th>
                        <th class="px-6 py-3.5 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($penyakits as $item)
                    <tr class="hover:bg-indigo-50/30 transition-all duration-200 group">
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 bg-indigo-100 text-indigo-700 rounded-full text-xs font-bold border border-indigo-200">
                                {{ $item->kode_penyakit }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-sm font-semibold text-gray-800">{{ $item->nama_penyakit }}</span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500 max-w-[200px] truncate" title="{{ $item->deskripsi }}">
                            {{ $item->deskripsi ?: '-' }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500 max-w-[200px] truncate" title="{{ $item->solusi }}">
                            {{ $item->solusi ?: '-' }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center gap-1">
                                <button @click="openModal(true, {{ json_encode($item) }})" 
                                        class="p-2 text-indigo-600 hover:bg-indigo-50 rounded-lg transition-all duration-200 hover:scale-110" title="Edit">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                </button>
                                <button onclick="confirmDelete({{ $item->id }}, '{{ $item->nama_penyakit }}')" 
                                        class="p-2 text-red-500 hover:bg-red-50 rounded-lg transition-all duration-200 hover:scale-110" title="Hapus">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                                <form id="delete-form-{{ $item->id }}" 
                                      action="{{ route('admin.penyakit.destroy', $item->id) }}" 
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
                        <td colspan="5" class="px-6 py-16 text-center">
                            <div class="text-6xl mb-4">📭</div>
                            <p class="text-gray-500 font-medium">Belum ada data penyakit</p>
                            <p class="text-gray-400 text-sm mt-1">Klik tombol <span class="font-semibold text-indigo-600">"Tambah Penyakit"</span> untuk menambahkan</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Spacer tambahan di dalam tabel -->
        <div class="h-4"></div>
    </div>

    <!-- ===== MODAL FORM ===== -->
    <div x-show="showModal" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4" 
         x-cloak>
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg p-6 max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between border-b border-gray-200 pb-4 mb-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white text-xl">
                        <span x-text="editMode ? '✏️' : '➕'"></span>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-800" x-text="editMode ? 'Edit Penyakit' : 'Tambah Penyakit Baru'"></h3>
                        <p class="text-xs text-gray-500" x-text="editMode ? 'Ubah informasi penyakit' : 'Isi data penyakit baru'"></p>
                    </div>
                </div>
                <button @click="closeModal()" class="p-2 hover:bg-gray-100 rounded-lg transition">
                    <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <form id="penyakitForm" action="" method="POST" @submit="isSubmitting = true">
                @csrf
                <input type="hidden" name="_method" value="POST">
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Kode Penyakit <span class="text-red-500">*</span></label>
                        <input type="text" name="kode_penyakit" placeholder="Contoh: P01" 
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition outline-none text-sm" required>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nama Penyakit <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_penyakit" placeholder="Contoh: Disleksia Visual" 
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition outline-none text-sm" required>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Deskripsi</label>
                        <textarea name="deskripsi" placeholder="Deskripsi penyakit" 
                                  class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition outline-none text-sm" rows="3"></textarea>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Solusi / Penanganan</label>
                        <textarea name="solusi" placeholder="Solusi untuk penyakit ini" 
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
                    <button type="submit" :disabled="isSubmitting" 
                            class="flex-1 px-4 py-2.5 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-xl hover:shadow-lg hover:shadow-indigo-200 transition-all duration-300 font-medium text-sm flex items-center justify-center gap-2">
                        <span x-show="isSubmitting" class="animate-spin w-4 h-4 border-2 border-white border-t-transparent rounded-full"></span>
                        <span x-text="isSubmitting ? 'Menyimpan...' : (editMode ? '✏️ Update' : '💾 Simpan')"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- SweetAlert2 + Notifikasi -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmDelete(id, name) {
        Swal.fire({
            title: 'Konfirmasi Hapus',
            html: `Apakah Anda yakin ingin menghapus data penyakit:<br><strong>${name}</strong>?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            showClass: {
                popup: 'animate__animated animate__fadeInDown'
            },
            hideClass: {
                popup: 'animate__animated animate__fadeOutUp'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        @if(session('success'))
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
                showClass: {
                    popup: 'animate__animated animate__bounceIn'
                },
                hideClass: {
                    popup: 'animate__animated animate__bounceOut'
                }
            });
        @endif

        @if(session('error'))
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
                showClass: {
                    popup: 'animate__animated animate__headShake'
                },
                hideClass: {
                    popup: 'animate__animated animate__bounceOut'
                }
            });
        @endif
    });
</script>
<!-- ===== TAMBAHKAN CSS INI UNTUK PERBAIKAN SPASI ===== -->
<style>
    /* Perbaiki posisi konten utama agar tidak kepotong navbar */
    .p-6 {
        padding-top: 5rem !important;
        padding-bottom: 12rem !important;
    }
    
    /* Tambahan untuk container tabel */
    .bg-white.rounded-2xl {
        margin-bottom: 6rem !important;
    }
    
    /* Responsif untuk mobile */
    @media (max-width: 768px) {
        .p-6 {
            padding-bottom: 15rem !important;
            padding-top: 5.5rem !important;
        }
    }
</style>

<style>
    [x-cloak] { display: none !important; }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in {
        animation: fadeIn 0.5s ease-out forwards;
    }
    .animate-fade-in:nth-child(2) { animation-delay: 0.1s; }
    .animate-fade-in:nth-child(3) { animation-delay: 0.2s; }
    .animate-fade-in:nth-child(4) { animation-delay: 0.3s; }
    
</style>
@endsection