@extends('layouts.admin')

@section('title', 'Basis Pengetahuan (Rule Base)')

@section('content')
<div class="pt-20 space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8 animate-fade-in">
        <div>
            <h3 class="text-3xl font-bold text-gray-800 flex items-center gap-3">
                <span class="bg-gradient-to-br from-indigo-500 to-purple-600 p-2.5 rounded-xl text-white text-xl shadow-lg shadow-indigo-200">
                    🧠
                </span>
                Basis Pengetahuan
            </h3>
            <p class="text-gray-500 text-sm mt-1 ml-1">Kelola bobot hubungan antara penyakit dan gejala (Rule Base)</p>
        </div>
        <button id="open-modal-btn" 
                class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-6 py-2.5 rounded-xl hover:shadow-lg hover:shadow-indigo-200 transition-all duration-300 flex items-center gap-2 hover:-translate-y-0.5 font-medium animate-fade-in">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Tambah Rule
        </button>
    </div>

    <!-- Statistik Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-8 animate-fade-in">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 flex items-center gap-4 hover:shadow-md hover:-translate-y-1 transition-all duration-300">
            <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-xl flex items-center justify-center text-white text-xl shadow-lg shadow-indigo-200">
                📋
            </div>
            <div>
                <p class="text-xs text-gray-400 font-semibold uppercase tracking-wider">Total Rule</p>
                <p class="text-2xl font-bold text-gray-800">{{ $rules->count() }}</p>
            </div>
        </div>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 flex items-center gap-4 hover:shadow-md hover:-translate-y-1 transition-all duration-300">
            <div class="w-12 h-12 bg-gradient-to-br from-emerald-500 to-green-600 rounded-xl flex items-center justify-center text-white text-xl shadow-lg shadow-emerald-200">
                🏷️
            </div>
            <div>
                <p class="text-xs text-gray-400 font-semibold uppercase tracking-wider">Penyakit</p>
                <p class="text-2xl font-bold text-gray-800">{{ $penyakits->count() }}</p>
            </div>
        </div>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 flex items-center gap-4 hover:shadow-md hover:-translate-y-1 transition-all duration-300">
            <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center text-white text-xl shadow-lg shadow-purple-200">
                📊
            </div>
            <div>
                <p class="text-xs text-gray-400 font-semibold uppercase tracking-wider">Gejala</p>
                <p class="text-2xl font-bold text-gray-800">{{ $gejalas->count() }}</p>
            </div>
        </div>
    </div>

    <!-- Tabel -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden transition-all duration-300 hover:shadow-md animate-fade-in">
        <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
            <h4 class="font-semibold text-gray-700">Daftar Rule</h4>
            <span class="text-xs text-gray-400 bg-gray-50 px-3 py-1 rounded-full">{{ $rules->count() }} data</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gradient-to-r from-gray-50 to-gray-100/50">
                        <th class="px-6 py-3.5 text-xs font-bold text-gray-500 uppercase tracking-wider">#</th>
                        <th class="px-6 py-3.5 text-xs font-bold text-gray-500 uppercase tracking-wider">Penyakit</th>
                        <th class="px-6 py-3.5 text-xs font-bold text-gray-500 uppercase tracking-wider">Gejala</th>
                        <th class="px-6 py-3.5 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">Bobot (P(G|H))</th>
                        <th class="px-6 py-3.5 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">Tingkat</th>
                        <th class="px-6 py-3.5 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @php
                        $sortedRules = $rules->sortBy('penyakit_id');
                        $lastPenyakitId = null;
                    @endphp
                    @forelse($sortedRules as $rule)
                        @php
                            $currentPenyakitId = $rule->penyakit->id ?? null;
                            $isNewPenyakit = ($lastPenyakitId !== $currentPenyakitId);
                            $lastPenyakitId = $currentPenyakitId;
                        @endphp

                        {{-- Jika penyakit berganti, tampilkan baris header grup penyakit --}}
                        @if($isNewPenyakit && $currentPenyakitId)
                            <tr class="bg-indigo-50/60 border-t-2 border-indigo-200">
                                <td colspan="6" class="px-6 py-3 text-sm font-bold text-indigo-800">
                                    <span class="inline-flex items-center gap-2">
                                        <span class="w-2 h-2 bg-indigo-500 rounded-full"></span>
                                        {{ $rule->penyakit->nama_penyakit ?? 'Penyakit Tidak Diketahui' }}
                                        <span class="text-xs font-normal text-gray-500 ml-2">({{ $rule->penyakit->kode_penyakit ?? '' }})</span>
                                    </span>
                                </td>
                            </tr>
                        @endif

                        {{-- Baris rule --}}
                        <tr class="hover:bg-indigo-50/30 transition-all duration-200 group">
                            <td class="px-6 py-4 text-sm text-gray-400 font-medium">{{ $loop->iteration }}</td>
                            {{-- Kolom penyakit dikosongkan agar tidak berulang --}}
                            <td class="px-6 py-4 text-sm text-gray-500"></td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <span class="text-sm text-gray-700">{{ $rule->gejala->nama_gejala ?? 'Tidak ada' }}</span>
                                    <span class="text-xs text-gray-400 bg-gray-100 px-2 py-0.5 rounded-full">
                                        {{ $rule->gejala->kode_gejala ?? '' }}
                                    </span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="px-3 py-1 bg-indigo-100 text-indigo-700 rounded-full text-xs font-bold border border-indigo-200">
                                    {{ number_format($rule->bobot, 2) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                @php
                                    $bobot = $rule->bobot ?? 0;
                                    if ($bobot >= 0.75) {
                                        $label = 'Sangat Kuat';
                                        $color = 'text-red-600';
                                    } elseif ($bobot >= 0.50) {
                                        $label = 'Kuat';
                                        $color = 'text-amber-600';
                                    } elseif ($bobot >= 0.25) {
                                        $label = 'Sedang';
                                        $color = 'text-blue-600';
                                    } else {
                                        $label = 'Lemah';
                                        $color = 'text-gray-400';
                                    }
                                @endphp
                                <span class="text-xs font-semibold {{ $color }}">{{ $label }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-1">
                                    <button onclick="openEditModal({{ $rule->id }}, {{ $rule->penyakit_id }}, {{ $rule->gejala_id }}, {{ $rule->bobot }})" 
                                            class="p-2 text-indigo-600 hover:bg-indigo-50 rounded-lg transition-all duration-200 hover:scale-110" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </button>
                                    <button onclick="openDeleteModal({{ $rule->id }}, '{{ $rule->penyakit->nama_penyakit ?? 'Unknown' }}', '{{ $rule->gejala->nama_gejala ?? 'Unknown' }}')" 
                                            class="p-2 text-red-500 hover:bg-red-50 rounded-lg transition-all duration-200 hover:scale-110" title="Hapus">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                    <form id="delete-form-{{ $rule->id }}" 
                                          action="{{ route('admin.rules.destroy', $rule->id) }}" 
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
                                <p class="text-gray-500 font-medium">Belum ada rule</p>
                                <p class="text-gray-400 text-sm mt-1">Klik tombol <span class="font-semibold text-indigo-600">"Tambah Rule"</span> untuk menambahkan</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ===== MODAL TAMBAH / EDIT ===== -->
<div id="modal-rule" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden items-center justify-center">
    <div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full mx-4 p-6 max-h-[90vh] overflow-y-auto transition-all scale-95 opacity-0 modal-enter">
        <div class="flex items-center justify-between border-b border-gray-200 pb-4 mb-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center text-white text-xl" id="modal-icon">➕</div>
                <div>
                    <h3 class="text-lg font-bold text-gray-800" id="modal-title">Tambah Rule</h3>
                    <p class="text-xs text-gray-500" id="modal-subtitle">Tambahkan aturan baru</p>
                </div>
            </div>
            <button onclick="closeModal()" class="p-2 hover:bg-gray-100 rounded-lg transition text-gray-500 hover:text-gray-700">✕</button>
        </div>

        <form id="form-rule" action="{{ route('admin.rules.store') }}" method="POST">
            @csrf
            <div id="method-field"></div>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Penyakit <span class="text-red-500">*</span></label>
                    <select name="penyakit_id" id="penyakit_id" class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition outline-none text-sm" required>
                        <option value="">-- Pilih Penyakit --</option>
                        @foreach($penyakits as $p)
                            <option value="{{ $p->id }}">{{ $p->kode_penyakit }} - {{ $p->nama_penyakit }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Gejala <span class="text-red-500">*</span></label>
                    <select name="gejala_id" id="gejala_id" class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition outline-none text-sm" required>
                        <option value="">-- Pilih Gejala --</option>
                        @foreach($gejalas as $g)
                            <option value="{{ $g->id }}">{{ $g->kode_gejala }} - {{ $g->nama_gejala }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Bobot (P(G|H)) <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <input type="number" name="bobot" id="bobot" step="0.01" min="0" max="1" class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition outline-none text-sm" placeholder="0.00 - 1.00" required>
                        <span class="absolute right-4 top-1/2 -translate-y-1/2 text-xs text-gray-400">(0-1)</span>
                    </div>
                    <div class="mt-1 flex items-center gap-2">
                        <input type="range" id="bobot-slider" class="flex-1 accent-indigo-600" min="0" max="1" step="0.01" value="0.50">
                        <span id="bobot-value" class="text-sm font-bold text-indigo-600 min-w-[40px] text-center">0.50</span>
                    </div>
                </div>
                <div class="flex gap-3 pt-4 border-t border-gray-200">
                    <button type="button" onclick="closeModal()" class="flex-1 px-4 py-2.5 border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 transition font-medium text-sm">Batal</button>
                    <button type="submit" class="flex-1 px-4 py-2.5 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-xl hover:shadow-lg hover:shadow-indigo-200 transition-all duration-300 font-medium text-sm">💾 Simpan</button>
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
            <p class="text-sm text-gray-500 mb-2">Apakah Anda yakin ingin menghapus rule:</p>
            <p class="text-sm font-semibold text-gray-800 mb-6">
                <span id="delete-penyakit" class="text-indigo-600"></span> → <span id="delete-gejala"></span>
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
        // ===== MODAL =====
        const modal = document.getElementById('modal-rule');
        const deleteModal = document.getElementById('modal-delete');
        const cancelDelete = document.getElementById('cancel-delete');
        const form = document.getElementById('form-rule');

        // Slider
        const slider = document.getElementById('bobot-slider');
        const valueDisplay = document.getElementById('bobot-value');
        const bobotInput = document.getElementById('bobot');

        if (slider && valueDisplay && bobotInput) {
            slider.addEventListener('input', function() {
                const val = parseFloat(this.value).toFixed(2);
                valueDisplay.textContent = val;
                bobotInput.value = val;
            });
            bobotInput.addEventListener('input', function() {
                let val = parseFloat(this.value);
                if (isNaN(val)) val = 0;
                if (val < 0) val = 0;
                if (val > 1) val = 1;
                slider.value = val;
                valueDisplay.textContent = val.toFixed(2);
            });
        }

        // Buka modal tambah
        document.getElementById('open-modal-btn').addEventListener('click', function() {
            form.reset();
            form.action = "{{ route('admin.rules.store') }}";
            document.getElementById('method-field').innerHTML = '';
            document.getElementById('modal-title').textContent = 'Tambah Rule';
            document.getElementById('modal-subtitle').textContent = 'Tambahkan aturan baru';
            document.getElementById('modal-icon').textContent = '➕';
            slider.value = 0.50;
            valueDisplay.textContent = '0.50';
            bobotInput.value = 0.50;
            showModal(modal);
        });

        // Fungsi animasi modal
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

        window.closeModal = function() {
            hideModal(modal);
        };

        // Tutup modal klik di luar
        modal.addEventListener('click', function(e) {
            if (e.target === this) hideModal(this);
        });
        deleteModal.addEventListener('click', function(e) {
            if (e.target === this) hideModal(this);
        });

        // Cancel delete
        if (cancelDelete) {
            cancelDelete.addEventListener('click', function() {
                hideModal(deleteModal);
            });
        }

        // ===== OPEN EDIT MODAL =====
        window.openEditModal = function(id, p_id, g_id, bobot) {
            form.action = `/admin/rules/${id}`;
            document.getElementById('method-field').innerHTML = '<input type="hidden" name="_method" value="PUT">';
            document.getElementById('penyakit_id').value = p_id;
            document.getElementById('gejala_id').value = g_id;
            document.getElementById('bobot').value = bobot;
            document.getElementById('modal-title').textContent = 'Edit Rule';
            document.getElementById('modal-subtitle').textContent = 'Ubah aturan yang ada';
            document.getElementById('modal-icon').textContent = '✏️';
            slider.value = bobot;
            valueDisplay.textContent = parseFloat(bobot).toFixed(2);
            showModal(modal);
        };

        // ===== OPEN DELETE MODAL =====
        window.openDeleteModal = function(id, penyakit, gejala) {
            document.getElementById('delete-form').action = `/admin/rules/${id}`;
            document.getElementById('delete-penyakit').textContent = penyakit;
            document.getElementById('delete-gejala').textContent = gejala;
            showModal(deleteModal);
        };

        // ===== NOTIFIKASI =====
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