@extends('layouts.admin')

@section('title', 'Manajemen Gejala & Bobot Bayes')

@section('content')
<div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-semibold text-gray-800">Daftar Indikator Gejala</h2>
        <button id="open-modal-btn" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition duration-150 shadow-md shadow-indigo-200 hover:shadow-lg">
            ➕ Tambah Gejala
        </button>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 text-gray-600 text-xs uppercase tracking-wider border-b border-gray-100">
                    <th class="py-3 px-4 font-semibold">Kode</th>
                    <th class="py-3 px-4 font-semibold">Nama Indikator Gejala</th>
                    <th class="py-3 px-4 font-semibold">Bobot Pakar (P(G|H))</th>
                    <th class="py-3 px-4 text-center font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-sm text-gray-700 divide-y divide-gray-100">
                @forelse($gejalas as $gejala)
                <tr class="hover:bg-gray-50/70 transition duration-150">
                    <td class="py-3.5 px-4 font-bold text-indigo-600">{{ $gejala->kode_gejala }}</td>
                    <td class="py-3.5 px-4">{{ $gejala->nama_gejala }}</td>
                    <td class="py-3.5 px-4 font-medium">{{ $gejala->bobot }}</td>
                    <td class="py-3.5 px-4 text-center">
                        <div class="flex justify-center space-x-2">
                            <button onclick="openEditModal({{ $gejala->id }})" 
                                    class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                Edit
                            </button>
                            <span class="text-gray-300">|</span>
                            <button onclick="openDeleteModal({{ $gejala->id }}, '{{ $gejala->kode_gejala }}', '{{ $gejala->nama_gejala }}')" 
                                    class="text-red-600 hover:text-red-800 text-sm font-medium">
                                Hapus
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="py-8 text-center text-gray-400 italic">Belum ada data gejala. Silakan tambahkan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- ==================== TOAST NOTIFICATION ==================== -->
<div id="toast" class="fixed top-4 right-4 z-50 hidden">
    <div id="toast-content" class="bg-white rounded-xl shadow-2xl border p-4 min-w-[320px] max-w-md flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div id="toast-icon" class="w-8 h-8 rounded-full flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div>
                <p id="toast-title" class="text-sm font-semibold text-gray-800"></p>
                <p id="toast-message" class="text-xs text-gray-500"></p>
            </div>
        </div>
        <button onclick="closeToast()" class="text-gray-400 hover:text-gray-600 transition ml-4">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
    </div>
</div>

<!-- ==================== MODAL TAMBAH GEJALA ==================== -->
<div id="modal-gejala" class="fixed inset-0 bg-black/50 z-50 hidden items-center justify-center">
    <div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full mx-4 p-6 max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between border-b border-gray-200 pb-4 mb-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-indigo-100 rounded-xl flex items-center justify-center text-xl">➕</div>
                <div>
                    <h3 class="text-lg font-bold text-gray-800">Tambah Gejala Baru</h3>
                    <p class="text-xs text-gray-500">Isi data indikator gejala disleksia</p>
                </div>
            </div>
            <button id="close-modal-btn" class="p-2 hover:bg-gray-100 rounded-lg transition">
                <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <form action="{{ route('admin.gejala.store') }}" method="POST" id="form-gejala">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Kode Gejala <span class="text-red-500">*</span></label>
                    <input type="text" name="kode_gejala" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition outline-none text-sm" placeholder="Contoh: G001" required>
                    <p class="text-xs text-gray-400 mt-1">Maksimal 10 karakter, unik</p>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nama Indikator Gejala <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_gejala" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition outline-none text-sm" placeholder="Contoh: Kesulitan membaca kata" required>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Bobot Pakar (P(G|H)) <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <input type="number" id="bobot" name="bobot" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition outline-none text-sm" placeholder="0.00 - 1.00" step="0.01" min="0" max="1" required>
                        <span class="absolute right-4 top-1/2 -translate-y-1/2 text-xs text-gray-400">(0-1)</span>
                    </div>
                    <div class="mt-1 flex items-center gap-2">
                        <input type="range" id="bobot-slider" class="flex-1 accent-indigo-600" min="0" max="1" step="0.01" value="0.50">
                        <span id="bobot-value" class="text-sm font-bold text-indigo-600 min-w-[40px] text-center">0.50</span>
                    </div>
                </div>

                <div class="flex gap-3 pt-4 border-t border-gray-200">
                    <button type="button" id="cancel-modal-btn" class="flex-1 px-4 py-2.5 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition font-medium text-sm">Batal</button>
                    <button type="submit" class="flex-1 px-4 py-2.5 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition font-medium text-sm shadow-md shadow-indigo-200">💾 Simpan Gejala</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- ==================== MODAL EDIT GEJALA ==================== -->
<div id="modal-edit-gejala" class="fixed inset-0 bg-black/50 z-50 hidden items-center justify-center">
    <div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full mx-4 p-6 max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between border-b border-gray-200 pb-4 mb-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center text-xl">✏️</div>
                <div>
                    <h3 class="text-lg font-bold text-gray-800">Edit Gejala</h3>
                    <p class="text-xs text-gray-500">Ubah data indikator gejala disleksia</p>
                </div>
            </div>
            <button id="close-edit-modal-btn" class="p-2 hover:bg-gray-100 rounded-lg transition">
                <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <form action="" method="POST" id="form-edit-gejala">
            @csrf
            @method('PUT')
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Kode Gejala <span class="text-red-500">*</span></label>
                    <input type="text" id="edit_kode_gejala" name="kode_gejala" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition outline-none text-sm" required>
                    <p class="text-xs text-gray-400 mt-1">Maksimal 10 karakter, unik</p>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nama Indikator Gejala <span class="text-red-500">*</span></label>
                    <input type="text" id="edit_nama_gejala" name="nama_gejala" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition outline-none text-sm" required>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Bobot Pakar (P(G|H)) <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <input type="number" id="edit_bobot" name="bobot" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition outline-none text-sm" step="0.01" min="0" max="1" required>
                        <span class="absolute right-4 top-1/2 -translate-y-1/2 text-xs text-gray-400">(0-1)</span>
                    </div>
                    <div class="mt-1 flex items-center gap-2">
                        <input type="range" id="edit_bobot_slider" class="flex-1 accent-indigo-600" min="0" max="1" step="0.01">
                        <span id="edit_bobot_value" class="text-sm font-bold text-indigo-600 min-w-[40px] text-center">0.50</span>
                    </div>
                </div>

                <div class="flex gap-3 pt-4 border-t border-gray-200">
                    <button type="button" id="cancel-edit-modal-btn" class="flex-1 px-4 py-2.5 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition font-medium text-sm">Batal</button>
                    <button type="submit" class="flex-1 px-4 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium text-sm shadow-md shadow-blue-200">💾 Update Gejala</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- ==================== MODAL KONFIRMASI HAPUS ==================== -->
<div id="modal-delete" class="fixed inset-0 bg-black/50 z-50 hidden items-center justify-center">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full mx-4 p-6">
        <div class="text-center">
            <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
            </div>
            <h3 class="text-lg font-bold text-gray-900 mb-2">Konfirmasi Hapus</h3>
            <p class="text-sm text-gray-500 mb-2">
                Apakah Anda yakin ingin menghapus gejala:
            </p>
            <p class="text-sm font-semibold text-gray-800 mb-6" id="delete-gejala-info">
                <span id="delete-kode" class="text-indigo-600"></span> - <span id="delete-nama"></span>
            </p>
            <div class="flex gap-3 justify-center">
                <button id="cancel-delete" 
                        class="px-6 py-2.5 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition font-medium">
                    Batal
                </button>
                <form id="delete-form" action="" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="px-6 py-2.5 bg-red-600 text-white rounded-lg hover:bg-red-700 transition font-medium">
                        Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- ==================== SCRIPT ==================== -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // ===== MODAL TAMBAH =====
        const modal = document.getElementById('modal-gejala');
        const openBtn = document.getElementById('open-modal-btn');
        const closeBtn = document.getElementById('close-modal-btn');
        const cancelBtn = document.getElementById('cancel-modal-btn');
        const form = document.getElementById('form-gejala');
        const bobotInput = document.getElementById('bobot');
        const bobotSlider = document.getElementById('bobot-slider');
        const bobotValue = document.getElementById('bobot-value');

        // ===== MODAL EDIT =====
        const editModal = document.getElementById('modal-edit-gejala');
        const closeEditBtn = document.getElementById('close-edit-modal-btn');
        const cancelEditBtn = document.getElementById('cancel-edit-modal-btn');
        const editForm = document.getElementById('form-edit-gejala');
        const editBobot = document.getElementById('edit_bobot');
        const editSlider = document.getElementById('edit_bobot_slider');
        const editValue = document.getElementById('edit_bobot_value');

        // ===== MODAL DELETE =====
        const deleteModal = document.getElementById('modal-delete');
        const cancelDelete = document.getElementById('cancel-delete');

        // ===== TOAST =====
        const toast = document.getElementById('toast');
        const toastContent = document.getElementById('toast-content');
        const toastIcon = document.getElementById('toast-icon');
        const toastTitle = document.getElementById('toast-title');
        const toastMessage = document.getElementById('toast-message');

        // ===== BUKA MODAL TAMBAH =====
        if (openBtn) {
            openBtn.addEventListener('click', function() {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                document.body.style.overflow = 'hidden';
            });
        }

        // ===== TUTUP MODAL TAMBAH =====
        function closeModal() {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = '';
            form.reset();
            bobotSlider.value = '0.50';
            bobotValue.textContent = '0.50';
            bobotInput.value = '';
        }

        if (closeBtn) closeBtn.addEventListener('click', closeModal);
        if (cancelBtn) cancelBtn.addEventListener('click', closeModal);

        // ===== TUTUP MODAL EDIT =====
        function closeEditModal() {
            editModal.classList.add('hidden');
            editModal.classList.remove('flex');
            document.body.style.overflow = '';
        }

        if (closeEditBtn) closeEditBtn.addEventListener('click', closeEditModal);
        if (cancelEditBtn) cancelEditBtn.addEventListener('click', closeEditModal);

        // ===== TUTUP MODAL DELETE =====
        function closeDeleteModal() {
            deleteModal.classList.add('hidden');
            deleteModal.classList.remove('flex');
            document.body.style.overflow = '';
        }

        if (cancelDelete) cancelDelete.addEventListener('click', closeDeleteModal);

        // ===== TUTUP MODAL KLIK LUAR =====
        modal.addEventListener('click', function(e) {
            if (e.target === this) closeModal();
        });

        editModal.addEventListener('click', function(e) {
            if (e.target === this) closeEditModal();
        });

        deleteModal.addEventListener('click', function(e) {
            if (e.target === this) closeDeleteModal();
        });

        // ===== TUTUP DENGAN ESC =====
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                if (!modal.classList.contains('hidden')) closeModal();
                if (!editModal.classList.contains('hidden')) closeEditModal();
                if (!deleteModal.classList.contains('hidden')) closeDeleteModal();
            }
        });

        // ===== SLIDER BOBOT TAMBAH =====
        if (bobotSlider && bobotValue && bobotInput) {
            bobotSlider.addEventListener('input', function() {
                const value = parseFloat(this.value).toFixed(2);
                bobotValue.textContent = value;
                bobotInput.value = value;
            });

            bobotInput.addEventListener('input', function() {
                let value = parseFloat(this.value);
                if (isNaN(value)) value = 0;
                if (value < 0) value = 0;
                if (value > 1) value = 1;
                bobotSlider.value = value;
                bobotValue.textContent = value.toFixed(2);
            });
        }

        // ===== SLIDER BOBOT EDIT =====
        if (editSlider && editValue && editBobot) {
            editSlider.addEventListener('input', function() {
                const value = parseFloat(this.value).toFixed(2);
                editValue.textContent = value;
                editBobot.value = value;
            });

            editBobot.addEventListener('input', function() {
                let value = parseFloat(this.value);
                if (isNaN(value)) value = 0;
                if (value < 0) value = 0;
                if (value > 1) value = 1;
                editSlider.value = value;
                editValue.textContent = value.toFixed(2);
            });
        }

        // ===== SUBMIT FORM TAMBAH =====
        if (form) {
            form.addEventListener('submit', function(e) {
                const bobot = parseFloat(bobotInput.value);
                if (isNaN(bobot) || bobot < 0 || bobot > 1) {
                    e.preventDefault();
                    showToast('error', 'Gagal!', 'Bobot harus antara 0 dan 1');
                    return;
                }
            });
        }

        // ===== SUBMIT FORM EDIT =====
        if (editForm) {
            editForm.addEventListener('submit', function(e) {
                const bobot = parseFloat(editBobot.value);
                if (isNaN(bobot) || bobot < 0 || bobot > 1) {
                    e.preventDefault();
                    showToast('error', 'Gagal!', 'Bobot harus antara 0 dan 1');
                    return;
                }
            });
        }

        // ===== TAMPILKAN TOAST JIKA ADA SESSION =====
        @if(session('success'))
            showToast('success', 'Berhasil!', '{{ session('success') }}');
        @endif

        @if(session('error'))
            showToast('error', 'Gagal!', '{{ session('error') }}');
        @endif

        // ===== TAMPILKAN MODAL JIKA ADA ERROR =====
        @if ($errors->any())
            @if(session('edit_id'))
                editModal.classList.remove('hidden');
                editModal.classList.add('flex');
                document.body.style.overflow = 'hidden';
            @else
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                document.body.style.overflow = 'hidden';
            @endif
        @endif
    });

    // ===== FUNGSI TOAST =====
    function showToast(type, title, message) {
        const toast = document.getElementById('toast');
        const toastContent = document.getElementById('toast-content');
        const toastIcon = document.getElementById('toast-icon');
        const toastTitle = document.getElementById('toast-title');
        const toastMessage = document.getElementById('toast-message');

        if (type === 'success') {
            toastIcon.className = 'w-8 h-8 rounded-full flex items-center justify-center bg-green-100 text-green-600';
            toastIcon.innerHTML = `<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>`;
            toastContent.className = 'bg-white rounded-xl shadow-2xl border border-green-200 p-4 min-w-[320px] max-w-md flex items-center justify-between';
        } else {
            toastIcon.className = 'w-8 h-8 rounded-full flex items-center justify-center bg-red-100 text-red-600';
            toastIcon.innerHTML = `<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>`;
            toastContent.className = 'bg-white rounded-xl shadow-2xl border border-red-200 p-4 min-w-[320px] max-w-md flex items-center justify-between';
        }

        toastTitle.textContent = title;
        toastMessage.textContent = message;
        toast.classList.remove('hidden');
        toast.classList.add('flex');

        // Auto close setelah 4 detik
        setTimeout(function() {
            closeToast();
        }, 4000);
    }

    function closeToast() {
        const toast = document.getElementById('toast');
        toast.classList.add('hidden');
        toast.classList.remove('flex');
    }

    // ===== FUNGSI OPEN EDIT MODAL =====
    function openEditModal(id) {
        const editModal = document.getElementById('modal-edit-gejala');
        const editForm = document.getElementById('form-edit-gejala');
        
        editForm.action = `/admin/gejala/${id}`;
        
        document.getElementById('edit_kode_gejala').value = 'Loading...';
        document.getElementById('edit_nama_gejala').value = 'Loading...';
        document.getElementById('edit_bobot').value = '';
        
        editModal.classList.remove('hidden');
        editModal.classList.add('flex');
        document.body.style.overflow = 'hidden';
        
        fetch(`/admin/gejala/${id}/edit`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok: ' + response.status);
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                document.getElementById('edit_kode_gejala').value = data.gejala.kode_gejala;
                document.getElementById('edit_nama_gejala').value = data.gejala.nama_gejala;
                
                const bobot = parseFloat(data.gejala.bobot);
                document.getElementById('edit_bobot').value = bobot;
                document.getElementById('edit_bobot_slider').value = bobot;
                document.getElementById('edit_bobot_value').textContent = bobot.toFixed(2);
            } else {
                showToast('error', 'Gagal!', 'Gagal mengambil data gejala');
                closeEditModal();
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('error', 'Error!', 'Terjadi kesalahan saat mengambil data');
            closeEditModal();
        });
    }

    // ===== FUNGSI OPEN DELETE MODAL =====
    function openDeleteModal(id, kode, nama) {
        const deleteModal = document.getElementById('modal-delete');
        const deleteForm = document.getElementById('delete-form');
        
        deleteForm.action = `/admin/gejala/${id}`;
        document.getElementById('delete-kode').textContent = kode;
        document.getElementById('delete-nama').textContent = nama;
        
        deleteModal.classList.remove('hidden');
        deleteModal.classList.add('flex');
        document.body.style.overflow = 'hidden';
    }

    // ===== FUNGSI CLOSE EDIT MODAL (global) =====
    function closeEditModal() {
        const editModal = document.getElementById('modal-edit-gejala');
        editModal.classList.add('hidden');
        editModal.classList.remove('flex');
        document.body.style.overflow = '';
    }
</script>

<!-- ==================== STYLE ==================== -->
<style>
    #modal-gejala, #modal-edit-gejala, #modal-delete {
        animation: fadeIn 0.2s ease-in-out;
    }
    
    #modal-gejala .bg-white, #modal-edit-gejala .bg-white, #modal-delete .bg-white {
        animation: slideUp 0.3s ease-in-out;
    }

    #toast {
        animation: slideDown 0.3s ease-in-out;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    
    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(20px) scale(0.95);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>
@endsection