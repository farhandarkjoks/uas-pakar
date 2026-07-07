@extends('layouts.admin')

@section('title', 'Manajemen Gejala')

@section('content')
<div class="pt-20 space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8 animate-fade-in">
        <div>
            <h3 class="text-3xl font-bold text-gray-800 flex items-center gap-3">
                <span class="bg-gradient-to-br from-indigo-500 to-purple-600 p-2.5 rounded-xl text-white text-xl shadow-lg shadow-indigo-200">
                    📋
                </span>
                Manajemen Gejala
            </h3>
            <p class="text-gray-500 text-sm mt-1 ml-1">Kelola daftar indikator gejala disleksia</p>
        </div>
        <button id="open-modal-btn" 
                class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-6 py-2.5 rounded-xl hover:shadow-lg hover:shadow-indigo-200 transition-all duration-300 flex items-center gap-2 hover:-translate-y-0.5 font-medium animate-fade-in">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Tambah Gejala
        </button>
    </div>


    <!-- Tabel -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden transition-all duration-300 hover:shadow-md animate-fade-in">
        <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
            <h4 class="font-semibold text-gray-700">Daftar Gejala</h4>
            <span class="text-xs text-gray-400 bg-gray-50 px-3 py-1 rounded-full">{{ $gejalas->count() }} data</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gradient-to-r from-gray-50 to-gray-100/50">
                        <th class="px-6 py-3.5 text-xs font-bold text-gray-500 uppercase tracking-wider">Kode</th>
                        <th class="px-6 py-3.5 text-xs font-bold text-gray-500 uppercase tracking-wider">Nama Gejala</th>
                        <th class="px-6 py-3.5 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($gejalas as $gejala)
                    <tr class="hover:bg-indigo-50/30 transition-all duration-200 group">
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 bg-indigo-100 text-indigo-700 rounded-full text-xs font-bold border border-indigo-200">
                                {{ $gejala->kode_gejala }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-sm font-semibold text-gray-800">{{ $gejala->nama_gejala }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center gap-1">
                                <button onclick="openEditModal({{ $gejala->id }})" 
                                        class="p-2 text-indigo-600 hover:bg-indigo-50 rounded-lg transition-all duration-200 hover:scale-110" title="Edit">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                </button>
                                <button onclick="openDeleteModal({{ $gejala->id }}, '{{ $gejala->kode_gejala }}', '{{ $gejala->nama_gejala }}')" 
                                        class="p-2 text-red-500 hover:bg-red-50 rounded-lg transition-all duration-200 hover:scale-110" title="Hapus">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                                <form id="delete-form-{{ $gejala->id }}" 
                                      action="{{ route('admin.gejala.destroy', $gejala->id) }}" 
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
                        <td colspan="3" class="px-6 py-16 text-center">
                            <div class="text-6xl mb-4">📭</div>
                            <p class="text-gray-500 font-medium">Belum ada data gejala</p>
                            <p class="text-gray-400 text-sm mt-1">Klik tombol <span class="font-semibold text-indigo-600">"Tambah Gejala"</span> untuk menambahkan</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ===== MODAL TAMBAH GEJALA ===== -->
<div id="modal-gejala" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden items-center justify-center">
    <div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full mx-4 p-6 max-h-[90vh] overflow-y-auto transition-all scale-95 opacity-0 modal-enter">
        <div class="flex items-center justify-between border-b border-gray-200 pb-4 mb-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center text-white text-xl">➕</div>
                <div>
                    <h3 class="text-lg font-bold text-gray-800">Tambah Gejala Baru</h3>
                    <p class="text-xs text-gray-500">Isi data indikator gejala disleksia</p>
                </div>
            </div>
            <button id="close-modal-btn" class="p-2 hover:bg-gray-100 rounded-lg transition text-gray-500 hover:text-gray-700">✕</button>
        </div>

        <form action="{{ route('admin.gejala.store') }}" method="POST" id="form-gejala">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Kode Gejala <span class="text-red-500">*</span></label>
                    <input type="text" name="kode_gejala" class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition outline-none text-sm" placeholder="Contoh: G001" required>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nama Indikator Gejala <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_gejala" class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition outline-none text-sm" placeholder="Contoh: Kesulitan membaca kata" required>
                </div>
                <div class="flex gap-3 pt-4 border-t border-gray-200">
                    <button type="button" id="cancel-modal-btn" class="flex-1 px-4 py-2.5 border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 transition font-medium text-sm">Batal</button>
                    <button type="submit" class="flex-1 px-4 py-2.5 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-xl hover:shadow-lg hover:shadow-indigo-200 transition-all duration-300 font-medium text-sm">💾 Simpan Gejala</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- ===== MODAL EDIT GEJALA ===== -->
<div id="modal-edit-gejala" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden items-center justify-center">
    <div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full mx-4 p-6 max-h-[90vh] overflow-y-auto transition-all scale-95 opacity-0 modal-enter">
        <div class="flex items-center justify-between border-b border-gray-200 pb-4 mb-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center text-white text-xl">✏️</div>
                <div>
                    <h3 class="text-lg font-bold text-gray-800">Edit Gejala</h3>
                    <p class="text-xs text-gray-500">Ubah data indikator gejala disleksia</p>
                </div>
            </div>
            <button id="close-edit-modal-btn" class="p-2 hover:bg-gray-100 rounded-lg transition text-gray-500 hover:text-gray-700">✕</button>
        </div>

        <form action="" method="POST" id="form-edit-gejala">
            @csrf
            @method('PUT')
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Kode Gejala <span class="text-red-500">*</span></label>
                    <input type="text" id="edit_kode_gejala" name="kode_gejala" class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition outline-none text-sm" required>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nama Indikator Gejala <span class="text-red-500">*</span></label>
                    <input type="text" id="edit_nama_gejala" name="nama_gejala" class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition outline-none text-sm" required>
                </div>
                <div class="flex gap-3 pt-4 border-t border-gray-200">
                    <button type="button" id="cancel-edit-modal-btn" class="flex-1 px-4 py-2.5 border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 transition font-medium text-sm">Batal</button>
                    <button type="submit" class="flex-1 px-4 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-xl hover:shadow-lg hover:shadow-blue-200 transition-all duration-300 font-medium text-sm">💾 Update Gejala</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- ===== MODAL DELETE ===== -->
<div id="modal-delete" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden items-center justify-center">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full mx-4 p-6 transition-all scale-95 opacity-0 modal-enter">
        <div class="text-center">
            <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4 animate-pulse">
                <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
            </div>
            <h3 class="text-lg font-bold text-gray-900 mb-2">Konfirmasi Hapus</h3>
            <p class="text-sm text-gray-500 mb-2">Apakah Anda yakin ingin menghapus gejala:</p>
            <p class="text-sm font-semibold text-gray-800 mb-6">
                <span id="delete-kode" class="text-indigo-600"></span> - <span id="delete-nama"></span>
            </p>
            <div class="flex gap-3 justify-center">
                <button id="cancel-delete" class="px-6 py-2.5 border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 transition font-medium">Batal</button>
                <form id="delete-form" action="" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-6 py-2.5 bg-red-600 text-white rounded-xl hover:bg-red-700 transition font-medium shadow-md shadow-red-200">Ya, Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- ===== SCRIPT ===== -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // ===== MODAL TAMBAH =====
        const modal = document.getElementById('modal-gejala');
        const openModalBtn = document.getElementById('open-modal-btn');
        const closeModalBtns = document.querySelectorAll('#close-modal-btn, #cancel-modal-btn');

        // ===== MODAL EDIT =====
        const editModal = document.getElementById('modal-edit-gejala');
        const closeEditBtns = document.querySelectorAll('#close-edit-modal-btn, #cancel-edit-modal-btn');

        // ===== MODAL DELETE =====
        const deleteModal = document.getElementById('modal-delete');
        const cancelDelete = document.getElementById('cancel-delete');

        // Fungsi untuk animasi modal masuk
        function showModal(el) {
            el.classList.remove('hidden');
            el.classList.add('flex');
            const content = el.querySelector('.bg-white');
            if (content) {
                setTimeout(() => {
                    content.classList.remove('scale-95', 'opacity-0');
                    content.classList.add('scale-100', 'opacity-100');
                }, 50);
            }
        }

        function hideModal(el) {
            const content = el.querySelector('.bg-white');
            if (content) {
                content.classList.remove('scale-100', 'opacity-100');
                content.classList.add('scale-95', 'opacity-0');
                setTimeout(() => {
                    el.classList.add('hidden');
                    el.classList.remove('flex');
                }, 200);
            } else {
                el.classList.add('hidden');
                el.classList.remove('flex');
            }
        }

        // Buka modal tambah
        if (openModalBtn) {
            openModalBtn.addEventListener('click', () => showModal(modal));
        }

        // Tutup modal tambah
        closeModalBtns.forEach(btn => {
            btn.addEventListener('click', () => hideModal(modal));
        });

        // Tutup modal edit
        closeEditBtns.forEach(btn => {
            btn.addEventListener('click', () => hideModal(editModal));
        });

        // Tutup modal delete
        if (cancelDelete) {
            cancelDelete.addEventListener('click', () => hideModal(deleteModal));
        }

        // Klik di luar modal untuk tutup
        [modal, editModal, deleteModal].forEach(el => {
            el.addEventListener('click', function(e) {
                if (e.target === this) hideModal(this);
            });
        });

        // ===== NOTIFIKASI DARI SESSION =====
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
                showClass: { popup: 'animate__animated animate__bounceIn' },
                hideClass: { popup: 'animate__animated animate__bounceOut' }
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
                showClass: { popup: 'animate__animated animate__headShake' },
                hideClass: { popup: 'animate__animated animate__bounceOut' }
            });
        @endif

        // ===== OPEN EDIT MODAL (AJAX) =====
        window.openEditModal = function(id) {
            const editForm = document.getElementById('form-edit-gejala');
            editForm.action = `/admin/gejala/${id}`;

            fetch(`/admin/gejala/${id}/edit`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(res => res.json())
            .then(data => {
                document.getElementById('edit_kode_gejala').value = data.gejala.kode_gejala;
                document.getElementById('edit_nama_gejala').value = data.gejala.nama_gejala;
                showModal(editModal);
            })
            .catch(err => {
                console.error('Gagal load data:', err);
                alert('Gagal mengambil data gejala');
            });
        };

        // ===== OPEN DELETE MODAL =====
        window.openDeleteModal = function(id, kode, nama) {
            document.getElementById('delete-form').action = `/admin/gejala/${id}`;
            document.getElementById('delete-kode').textContent = kode;
            document.getElementById('delete-nama').textContent = nama;
            showModal(deleteModal);
        };
    });
</script>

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