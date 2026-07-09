@extends('layouts.admin')

@section('title', 'Edit Profil Dokter')

@section('content')
<div class="p-6 min-h-screen bg-gray-50">
    <div class="max-w-4xl mx-auto">

        <!-- ===== HEADER DENGAN FOTO & UPLOAD ===== -->
        <div class="flex flex-col sm:flex-row items-center gap-5 mb-6 bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <!-- Foto Profil + Preview -->
            <div class="flex-shrink-0 relative group">
                <div class="w-28 h-28 rounded-full overflow-hidden border-4 border-indigo-100 shadow-lg shadow-indigo-100 bg-gray-100">
                    <img id="profile-preview" 
                         src="{{ $dokter->foto_url ?? asset('images/default-doctor.jpg') }}" 
                         alt="Foto Profil" 
                         class="w-full h-full object-cover transition-all duration-300">
                    
                    <!-- Loading overlay saat upload -->
                    <div id="upload-loading" class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden">
                        <svg class="animate-spin h-8 w-8 text-white" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    </div>
                </div>
                
                <!-- Badge upload -->
                <label for="foto_input" class="absolute bottom-0 right-0 bg-indigo-600 text-white rounded-full p-1.5 cursor-pointer hover:bg-indigo-700 transition shadow-md hover:scale-110 transform" title="Upload foto baru">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </label>
                
                <!-- Tombol hapus foto (hanya muncul jika ada foto) -->
                @if($dokter->foto)
                    <button type="button" id="delete-foto-btn" class="absolute top-0 right-0 bg-red-500 text-white rounded-full p-1 cursor-pointer hover:bg-red-600 transition shadow-md hover:scale-110 transform hidden" title="Hapus foto" onclick="deleteFoto()">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                @endif
            </div>

            <div class="flex-1 text-center sm:text-left">
                <h3 class="text-2xl font-bold text-gray-800">
                    {{ $dokter->nama ?? 'Edit Profil Dokter / Pakar' }}
                </h3>
                <p class="text-gray-500 text-sm">{{ $dokter->spesialisasi ?? 'Informasi ini akan tampil di halaman "Tentang Pakar"' }}</p>
                @if($dokter->tempat_kerja_sekarang)
                    <p class="text-sm text-gray-400 mt-1">
                        <i class="fas fa-hospital mr-1"></i> {{ $dokter->tempat_kerja_sekarang }}
                    </p>
                @endif
                <p class="text-xs text-gray-400 mt-2">
                    <span class="font-medium text-indigo-600">Klik ikon kamera</span> untuk mengganti foto profil
                </p>
            </div>

            <div class="flex-shrink-0">
                <span id="foto-status-badge" class="px-3 py-1 bg-green-50 text-green-700 rounded-full text-xs font-medium border border-green-200">
                    {{ $dokter->foto ? ' Foto terpasang' : 'Belum ada foto' }}
                </span>
            </div>
        </div>

        <!-- ===== NOTIFIKASI FLASH MESSAGE ===== -->
        @if(session('success'))
            <div class="mb-4 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl flex items-center gap-3 animate-shake">
                <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span class="flex-1">{{ session('success') }}</span>
                <button type="button" onclick="this.parentElement.remove()" class="text-green-500 hover:text-green-700">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-4 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl flex items-center gap-3 animate-shake">
                <svg class="w-5 h-5 text-red-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span class="flex-1">{{ session('error') }}</span>
                <button type="button" onclick="this.parentElement.remove()" class="text-red-500 hover:text-red-700">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        @endif

        @if(session('info'))
            <div class="mb-4 p-4 bg-blue-50 border border-blue-200 text-blue-700 rounded-xl flex items-center gap-3 animate-shake">
                <svg class="w-5 h-5 text-blue-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span class="flex-1">{{ session('info') }}</span>
                <button type="button" onclick="this.parentElement.remove()" class="text-blue-500 hover:text-blue-700">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        @endif

        <!-- ===== FORM EDIT ===== -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <form id="dokter-form" action="{{ route('admin.data.dokter.update', $dokter->id ?? 1) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <input type="hidden" name="id" value="{{ $dokter->id ?? '' }}">

                <!-- Input file foto (hidden) -->
                <input type="file" id="foto_input" name="foto" accept="image/jpeg,image/png,image/jpg,image/gif,image/webp,image/avif" class="hidden" onchange="handleFileSelect(event)">

                <!-- Error message untuk foto -->
                @error('foto')
                    <div class="mb-4 p-3 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        {{ $message }}
                    </div>
                @enderror

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Nama -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nama Lengkap <span class="text-red-500">*</span></label>
                        <input type="text" name="nama" value="{{ old('nama', $dokter->nama ?? '') }}" 
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition outline-none text-sm @error('nama') border-red-500 @enderror" required>
                        @error('nama')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Spesialisasi -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Spesialisasi <span class="text-red-500">*</span></label>
                        <input type="text" name="spesialisasi" value="{{ old('spesialisasi', $dokter->spesialisasi ?? '') }}" 
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition outline-none text-sm @error('spesialisasi') border-red-500 @enderror" required>
                        @error('spesialisasi')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- No. Telepon -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">No. Telepon <span class="text-red-500">*</span></label>
                        <input type="text" name="no_telp" value="{{ old('no_telp', $dokter->no_telp ?? '') }}" 
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition outline-none text-sm @error('no_telp') border-red-500 @enderror" required>
                        @error('no_telp')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Tempat Kerja Sekarang -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Tempat Kerja Sekarang</label>
                        <input type="text" name="tempat_kerja_sekarang" value="{{ old('tempat_kerja_sekarang', $dokter->tempat_kerja_sekarang ?? '') }}" 
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition outline-none text-sm @error('tempat_kerja_sekarang') border-red-500 @enderror" placeholder="RS / Klinik / Praktek Mandiri">
                        @error('tempat_kerja_sekarang')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Alamat -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Alamat</label>
                        <textarea name="alamat" rows="2" 
                                  class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition outline-none text-sm @error('alamat') border-red-500 @enderror">{{ old('alamat', $dokter->alamat ?? '') }}</textarea>
                        @error('alamat')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Sejarah Sekolah -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Riwayat Pendidikan (Sejarah Sekolah)
                            <span class="text-xs text-gray-400 font-normal ml-2" id="sejarah_sekolah-counter">0 karakter</span>
                        </label>
                        <textarea name="sejarah_sekolah" id="sejarah_sekolah" rows="4" 
                                  class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition outline-none text-sm @error('sejarah_sekolah') border-red-500 @enderror" 
                                  placeholder="S1 Psikologi - Universitas X (2010-2014)&#10;S2 Psikologi Anak - Universitas Y (2015-2017)&#10;Spesialisasi Klinis - ...">{{ old('sejarah_sekolah', $dokter->sejarah_sekolah ?? '') }}</textarea>
                        @error('sejarah_sekolah')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Riwayat Kerja -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Riwayat Kerja / Pengalaman
                            <span class="text-xs text-gray-400 font-normal ml-2" id="riwayat_kerja-counter">0 karakter</span>
                        </label>
                        <textarea name="riwayat_kerja" id="riwayat_kerja" rows="4" 
                                  class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition outline-none text-sm @error('riwayat_kerja') border-red-500 @enderror" 
                                  placeholder="...............">{{ old('riwayat_kerja', $dokter->riwayat_kerja ?? '') }}</textarea>
                        @error('riwayat_kerja')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Tentang Pakar -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Tentang Pakar <span class="text-gray-400 text-xs font-normal">(biografi / artikel)</span>
                            <span class="text-xs text-gray-400 font-normal ml-2" id="tentang-counter">0 karakter</span>
                        </label>
                        <textarea name="tentang" id="tentang" rows="6" 
                                  class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition outline-none text-sm @error('tentang') border-red-500 @enderror" 
                                  placeholder="Tuliskan biografi atau artikel tentang pakar. Bisa berisi latar belakang, pengalaman, prestasi, dll.&#10;&#10;Contoh:&#10;dr. Marte Robiul Sani adalah seorang dokter spesialis anak yang telah berkecimpung di dunia medis selama lebih dari 15 tahun. Beliau menyelesaikan pendidikan ...">{{ old('tentang', $dokter->tentang ?? '') }}</textarea>
                        <p class="text-xs text-gray-400 mt-1">Isi dengan beberapa paragraf yang akan tampil di halaman "Tentang Pakar" untuk user.</p>
                        @error('tentang')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mt-6 flex gap-3 pt-4 border-t border-gray-200">
                    <button type="submit" id="submit-btn" class="px-6 py-2.5 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-xl hover:shadow-lg transition font-medium text-sm flex items-center gap-2">
                        <svg id="submit-icon" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                        </svg>
                        <svg id="submit-loading" class="hidden animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span id="submit-text"> Perbarui Profil</span>
                    </button>
                    <a href="{{ route('admin.dashboard') }}" class="px-6 py-2.5 border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 transition font-medium text-sm">
                        Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ===== STYLES ===== -->
<style>
    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
        20%, 40%, 60%, 80% { transform: translateX(5px); }
    }
    
    .animate-shake {
        animation: shake 0.6s;
    }
    
    .file-info {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
</style>

<!-- ===== JAVASCRIPT ===== -->
<script>
    // ===== HANDLE FILE SELECT & PREVIEW =====
    function handleFileSelect(event) {
        const file = event.target.files[0];
        if (!file) return;

        // Validasi tipe file
        const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif', 'image/webp', 'image/avif'];
        if (!allowedTypes.includes(file.type)) {
            alert('Format file tidak didukung! Gunakan: JPEG, PNG, JPG, GIF, WebP, atau AVIF.');
            event.target.value = '';
            return;
        }

        // Validasi ukuran file (max 2MB)
        const maxSize = 2 * 1024 * 1024; // 2MB
        if (file.size > maxSize) {
            alert('Ukuran file terlalu besar! Maksimal 2MB.');
            event.target.value = '';
            return;
        }

        // Show loading
        document.getElementById('upload-loading').classList.remove('hidden');
        
        // Preview gambar
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('profile-preview');
            preview.src = e.target.result;
            
            // Hide loading setelah preview muncul
            setTimeout(() => {
                document.getElementById('upload-loading').classList.add('hidden');
            }, 500);
        };
        reader.readAsDataURL(file);

        // Update status badge
        const badge = document.getElementById('foto-status-badge');
        badge.textContent = '📸 Foto baru dipilih';
        badge.className = 'px-3 py-1 bg-blue-50 text-blue-700 rounded-full text-xs font-medium border border-blue-200';

        // Show delete button
        const deleteBtn = document.getElementById('delete-foto-btn');
        if (deleteBtn) {
            deleteBtn.classList.remove('hidden');
        }
    }

    // ===== DELETE FOTO =====
    function deleteFoto() {
        if (!confirm('Yakin ingin menghapus foto? Foto akan kembali ke default.')) {
            return;
        }

        // Reset input file
        document.getElementById('foto_input').value = '';
        
        // Reset preview ke default
        const preview = document.getElementById('profile-preview');
        preview.src = '{{ asset("images/default-doctor.jpg") }}';
        
        // Update status badge
        const badge = document.getElementById('foto-status-badge');
        badge.textContent = 'Belum ada foto';
        badge.className = 'px-3 py-1 bg-gray-50 text-gray-700 rounded-full text-xs font-medium border border-gray-200';

        // Hide delete button
        const deleteBtn = document.getElementById('delete-foto-btn');
        if (deleteBtn) {
            deleteBtn.classList.add('hidden');
        }

        // Show notification
        showNotification('Foto akan dihapus saat Anda menyimpan perubahan.', 'info');
    }

    // ===== SHOW NOTIFICATION =====
    function showNotification(message, type = 'info') {
        const colors = {
            success: { bg: 'bg-green-50', border: 'border-green-200', text: 'text-green-700', icon: 'text-green-500' },
            error: { bg: 'bg-red-50', border: 'border-red-200', text: 'text-red-700', icon: 'text-red-500' },
            info: { bg: 'bg-blue-50', border: 'border-blue-200', text: 'text-blue-700', icon: 'text-blue-500' }
        };

        const color = colors[type] || colors.info;
        
        const notification = document.createElement('div');
        notification.className = `fixed top-4 right-4 p-4 ${color.bg} border ${color.border} ${color.text} rounded-xl flex items-center gap-3 shadow-lg animate-shake z-50 max-w-md`;
        notification.innerHTML = `
            <svg class="w-5 h-5 ${color.icon} flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span class="flex-1">${message}</span>
            <button type="button" onclick="this.parentElement.remove()" class="${color.text} hover:opacity-70">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        `;
        
        document.body.appendChild(notification);
        
        // Auto remove after 5 seconds
        setTimeout(() => {
            if (notification.parentElement) {
                notification.remove();
            }
        }, 5000);
    }

    // ===== FORM SUBMIT HANDLER =====
    document.getElementById('dokter-form').addEventListener('submit', function(e) {
        // Confirm before submit
        if (!confirm('Yakin ingin menyimpan perubahan?')) {
            e.preventDefault();
            return;
        }

        // Show loading state
        const submitBtn = document.getElementById('submit-btn');
        const submitIcon = document.getElementById('submit-icon');
        const submitLoading = document.getElementById('submit-loading');
        const submitText = document.getElementById('submit-text');

        submitBtn.disabled = true;
        submitBtn.classList.add('opacity-75', 'cursor-not-allowed');
        submitIcon.classList.add('hidden');
        submitLoading.classList.remove('hidden');
        submitText.textContent = 'Menyimpan...';
    });

    // ===== CHARACTER COUNTER =====
    function updateCounter(textareaId, counterId) {
        const textarea = document.getElementById(textareaId);
        const counter = document.getElementById(counterId);
        
        if (textarea && counter) {
            const updateCount = () => {
                counter.textContent = `${textarea.value.length} karakter`;
            };
            
            textarea.addEventListener('input', updateCount);
            updateCount(); // Initial count
        }
    }

    // ===== INITIALIZATION =====
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize character counters
        updateCounter('sejarah_sekolah', 'sejarah_sekolah-counter');
        updateCounter('riwayat_kerja', 'riwayat_kerja-counter');
        updateCounter('tentang', 'tentang-counter');

        // Show delete button if foto exists
        @if($dokter->foto)
            document.getElementById('delete-foto-btn').classList.remove('hidden');
        @endif

        // Auto-hide flash messages after 5 seconds
        setTimeout(() => {
            const flashMessages = document.querySelectorAll('.animate-shake');
            flashMessages.forEach(msg => {
                msg.style.transition = 'opacity 0.5s';
                msg.style.opacity = '0';
                setTimeout(() => msg.remove(), 500);
            });
        }, 5000);
    });
</script>

@endsection