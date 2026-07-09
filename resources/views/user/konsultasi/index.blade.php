<x-app-layout>
    <!-- ====== CDN ====== -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <div class="py-8 px-4 sm:px-6 lg:px-8" style="background: linear-gradient(135deg, #f6f9fc 0%, #e9f2f9 100%);">
        <div class="max-w-6xl mx-auto">
            
            <!-- ====== HEADER ====== -->
            <div class="relative overflow-hidden bg-gradient-to-r from-indigo-600 via-blue-600 to-teal-500 rounded-3xl shadow-2xl p-8 mb-10" data-aos="fade-down">
                <div class="absolute inset-0 opacity-10">
                    <div class="absolute top-0 right-0 w-64 h-64 bg-white rounded-full -translate-y-1/2 translate-x-1/2 animate-pulse"></div>
                    <div class="absolute bottom-0 left-0 w-48 h-48 bg-teal-300 rounded-full translate-y-1/2 -translate-x-1/2 animate-pulse" style="animation-delay: 1s;"></div>
                </div>
                <div class="relative flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
                    <div>
                        <h1 class="text-3xl font-bold text-white flex items-center gap-3">
                            <i class="fas fa-stethoscope text-3xl"></i>
                            Konsultasi / Diagnosa
                        </h1>
                        <p class="text-blue-100 mt-2 max-w-2xl">Isi data anak dan pilih gejala yang muncul untuk deteksi dini disleksia</p>
                    </div>
                    <div class="flex-shrink-0">
                        <span class="inline-flex items-center gap-2 bg-white/20 backdrop-blur-sm text-white px-5 py-2 rounded-full text-sm font-medium border border-white/30">
                            <i class="fas fa-clock"></i> Estimasi: 3-5 menit
                        </span>
                    </div>
                </div>
            </div>

            {{-- Menampilkan Error Validasi --}}
            @if ($errors->any())
                <div class="mb-6 p-5 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-2xl shadow-sm" data-aos="fade-up">
                    <div class="flex items-center gap-3">
                        <i class="fas fa-exclamation-circle text-red-500 text-xl"></i>
                        <ul class="list-disc list-inside text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <form action="{{ route('user.konsultasi.store') }}" method="POST" id="form-konsultasi">
                @csrf

                <!-- ====== STEP 1: DATA ANAK ====== -->
                <div class="bg-white rounded-3xl shadow-lg border border-gray-100 p-6 md:p-8 mb-8" data-aos="fade-up" data-aos-delay="100">
                    <div class="flex items-center gap-3 mb-6">
                        <span class="w-8 h-8 bg-indigo-100 rounded-full flex items-center justify-center text-indigo-600 font-bold text-sm">1</span>
                        <h2 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                            <i class="fas fa-child text-indigo-500"></i> Data Anak
                        </h2>
                    </div>

                    @if($anaks->count() > 0)
                        <div class="max-w-2xl">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Pilih Anak <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <select name="anak_id" id="anak_id" class="w-full px-4 py-3 pl-11 border border-gray-300 rounded-2xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition appearance-none bg-white" required>
                                    <option value="">-- Pilih Anak --</option>
                                    @foreach($anaks as $anak)
                                        <option value="{{ $anak->id }}" {{ old('anak_id') == $anak->id ? 'selected' : '' }}>
                                            {{ $anak->nama_anak }} ({{ $anak->usia ?? '-' }} tahun)
                                        </option>
                                    @endforeach
                                </select>
                                <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none"></i>
                                <i class="fas fa-user absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                            </div>
                        </div>

                        <div id="info-anak" class="mt-6 p-5 bg-gradient-to-r from-indigo-50 to-blue-50 rounded-2xl border border-indigo-100 hidden transition-all duration-300">
                            <div class="flex items-center gap-5">
                                <div class="w-14 h-14 rounded-full bg-indigo-200 flex items-center justify-center text-indigo-700 text-2xl font-bold shadow-inner" id="info-avatar">-</div>
                                <div>
                                    <p class="font-bold text-gray-800 text-lg" id="info-nama">-</p>
                                    <p class="text-gray-600 text-sm flex items-center gap-2" id="info-detail">
                                        <i class="fas fa-calendar-alt text-gray-400"></i> <span>-</span>
                                        <span class="w-1 h-1 bg-gray-300 rounded-full"></span>
                                        <i class="fas fa-venus-mars text-gray-400"></i> <span>-</span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="bg-amber-50 border border-amber-200 rounded-2xl p-5 flex flex-col md:flex-row items-center justify-between gap-4">
                            <div class="flex items-center gap-3">
                                <i class="fas fa-exclamation-triangle text-amber-500 text-2xl"></i>
                                <div>
                                    <p class="font-semibold text-amber-800">Data anak belum tersedia</p>
                                    <p class="text-amber-600 text-sm">Tambahkan profil anak terlebih dahulu untuk melanjutkan konsultasi.</p>
                                </div>
                            </div>
                            <a href="{{ route('user.anak.index') }}" class="inline-flex items-center gap-2 bg-amber-600 hover:bg-amber-700 text-white px-6 py-2.5 rounded-xl font-bold transition shadow-md whitespace-nowrap">
                                <i class="fas fa-plus-circle"></i> Tambah Anak
                            </a>
                        </div>
                        <!-- Select disabled -->
                        <div class="mt-4 max-w-2xl relative">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Pilih Anak <span class="text-red-500">*</span></label>
                            <select name="anak_id" id="anak_id" class="w-full px-4 py-3 pl-11 border border-gray-300 rounded-2xl bg-gray-100 cursor-not-allowed" disabled>
                                <option value="">-- Belum ada anak, tambahkan dulu --</option>
                            </select>
                            <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none"></i>
                            <i class="fas fa-user absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                            <p class="text-xs text-gray-400 mt-1">Silakan tambahkan anak terlebih dahulu melalui tombol di atas.</p>
                        </div>
                        <div id="info-anak" class="mt-6 hidden"></div>
                    @endif
                </div>

                <!-- ====== STEP 2: GEJALA (selalu tampil) ====== -->
                <div class="bg-white rounded-3xl shadow-lg border border-gray-100 p-6 md:p-8 mb-8" data-aos="fade-up" data-aos-delay="200">
                    <div class="flex items-center gap-3 mb-2">
                        <span class="w-8 h-8 bg-indigo-100 rounded-full flex items-center justify-center text-indigo-600 font-bold text-sm">2</span>
                        <h2 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                            <i class="fas fa-check-double text-indigo-500"></i> Checklist Gejala
                        </h2>
                    </div>
                    <p class="text-gray-500 mb-6">Pilih gejala yang diderita pada anak (bisa pilih lebih dari satu)</p>

                    @if($gejalas->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($gejalas as $gejala)
                                <label class="flex items-start gap-4 p-5 bg-gray-50 rounded-2xl hover:bg-indigo-50 transition-all cursor-pointer border-2 border-transparent hover:border-indigo-200 group" data-aos="fade-up" data-aos-delay="{{ $loop->index * 30 }}">
                                    <input type="checkbox" name="gejala[]" value="{{ $gejala->id }}" 
                                           class="mt-1 w-5 h-5 text-indigo-600 border-gray-300 rounded-lg focus:ring-indigo-500 transition" 
                                           {{ in_array($gejala->id, old('gejala', [])) ? 'checked' : '' }}>
                                    <span class="text-gray-800 font-medium leading-tight group-hover:text-indigo-700 transition flex items-center gap-2">
                                        <span class="inline-flex items-center justify-center w-6 h-6 bg-indigo-100 text-indigo-700 rounded-full text-xs font-bold">{{ $loop->iteration }}</span>
                                        {{ $gejala->nama_gejala }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                        <div class="mt-6 text-sm text-gray-500 flex items-center gap-2">
                            <i class="fas fa-info-circle"></i>
                            <span id="count-gejala">0</span> gejala dipilih
                        </div>
                    @else
                        <div class="bg-yellow-50 border border-yellow-200 rounded-2xl p-6 text-center">
                            <i class="fas fa-exclamation-triangle text-yellow-500 text-4xl mb-3"></i>
                            <p class="text-yellow-700 font-medium">Belum ada data gejala yang tersedia.</p>
                            <p class="text-yellow-600 text-sm">Silakan hubungi administrator untuk menambahkan gejala.</p>
                        </div>
                    @endif
                </div>

                <!-- ====== TOMBOL AKSI ====== -->
                <div class="flex flex-col sm:flex-row gap-4" data-aos="fade-up" data-aos-delay="300">
                    @if($anaks->count() > 0 && $gejalas->count() > 0)
                        <button type="submit" class="group flex-1 bg-gradient-to-r from-indigo-600 to-blue-600 text-white py-4 rounded-2xl font-bold text-lg hover:from-indigo-700 hover:to-blue-700 transition shadow-lg shadow-indigo-200 hover:shadow-xl hover:-translate-y-0.5 flex items-center justify-center gap-3">
                            <i class="fas fa-microscope text-xl"></i> Proses Diagnosa
                            <i class="fas fa-arrow-right transition-transform duration-300 group-hover:translate-x-1"></i>
                        </button>
                    @else
                        <button type="button" class="flex-1 bg-gray-400 text-white py-4 rounded-2xl font-bold text-lg cursor-not-allowed flex items-center justify-center gap-3" disabled>
                            <i class="fas fa-microscope text-xl"></i> Proses Diagnosa
                        </button>
                    @endif
                    <a href="{{ route('user.dashboard') }}" class="px-8 py-4 border border-gray-300 text-gray-700 rounded-2xl font-bold hover:bg-gray-50 transition text-center flex items-center justify-center gap-2">
                        <i class="fas fa-times"></i> Batal
                    </a>
                </div>
                @if($anaks->count() == 0)
                    <p class="text-xs text-amber-600 mt-2 flex items-center gap-1">
                        <i class="fas fa-info-circle"></i> Tambahkan anak terlebih dahulu untuk mengaktifkan tombol diagnosa.
                    </p>
                @elseif($gejalas->count() == 0)
                    <p class="text-xs text-amber-600 mt-2 flex items-center gap-1">
                        <i class="fas fa-info-circle"></i> Belum ada gejala, hubungi admin.
                    </p>
                @endif
            </form>

        </div>
    </div>

    <!-- ====== SCRIPT ====== -->
    @if($gejalas->count() > 0)
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // AOS
            AOS.init({
                duration: 700,
                once: true,
                easing: 'ease-in-out'
            });

            // ========== INFO ANAK ==========
            const anakSelect = document.getElementById('anak_id');
            const infoAnak = document.getElementById('info-anak');
            const infoNama = document.getElementById('info-nama');
            const infoDetail = document.getElementById('info-detail');
            const infoAvatar = document.getElementById('info-avatar');
            const anakData = @json($anaks);

            if (anakSelect && anakSelect.disabled === false) {
                anakSelect.addEventListener('change', function() {
                    const anak = anakData.find(a => a.id == this.value);
                    if (anak) {
                        infoNama.textContent = anak.nama_anak;
                        infoAvatar.textContent = anak.nama_anak.charAt(0).toUpperCase();
                        const gender = anak.jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan';
                        const iconGender = anak.jenis_kelamin === 'L' ? 'fa-mars' : 'fa-venus';
                        infoDetail.innerHTML = `
                            <i class="fas fa-calendar-alt text-gray-400"></i> ${anak.usia || '-'} tahun
                            <span class="w-1 h-1 bg-gray-300 rounded-full"></span>
                            <i class="fas ${iconGender} text-gray-400"></i> ${gender}
                        `;
                        infoAnak.classList.remove('hidden');
                        infoAnak.style.opacity = '0';
                        setTimeout(() => infoAnak.style.opacity = '1', 50);
                    } else {
                        infoAnak.classList.add('hidden');
                    }
                });

                if (anakSelect.value) anakSelect.dispatchEvent(new Event('change'));
            }

            // ========== COUNTER GEJALA ==========
            const checkboxes = document.querySelectorAll('input[name="gejala[]"]');
            const countSpan = document.getElementById('count-gejala');

            if (checkboxes.length > 0 && countSpan) {
                function updateCount() {
                    const checked = document.querySelectorAll('input[name="gejala[]"]:checked').length;
                    countSpan.textContent = checked;
                }

                checkboxes.forEach(cb => {
                    cb.addEventListener('change', updateCount);
                });
                updateCount();
            }
        });
    </script>
    @endif

    <!-- ====== STYLE ====== -->
    <style>
        @keyframes pulse-glow {
            0%, 100% { box-shadow: 0 0 0 0 rgba(99, 102, 241, 0.3); }
            50% { box-shadow: 0 0 20px 5px rgba(99, 102, 241, 0.1); }
        }
        button[type="submit"]:hover {
            animation: pulse-glow 1.5s infinite;
        }
        #info-anak {
            transition: opacity 0.3s ease-in-out;
        }
        .group:hover input[type="checkbox"] {
            transform: scale(1.1);
        }
        input[type="checkbox"] {
            transition: transform 0.2s ease;
        }
    </style>
</x-app-layout>