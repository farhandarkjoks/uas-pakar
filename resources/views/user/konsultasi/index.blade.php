<x-app-layout>
    <div class="py-8 px-4 sm:px-6 lg:px-8">
        <div class="max-w-6xl mx-auto">
            
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-800 flex items-center gap-3">
                    <span class="bg-gradient-to-br from-emerald-500 to-teal-600 p-3 rounded-2xl text-white shadow-lg shadow-emerald-200">
                        🩺
                    </span>
                    Konsultasi / Diagnosa
                </h1>
                <p class="text-gray-500 mt-2 ml-1">Isi data anak dan pilih gejala yang muncul untuk deteksi dini disleksia</p>
            </div>

            {{-- Menampilkan Error Validasi --}}
            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-r-xl">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('user.konsultasi.store') }}" method="POST" id="form-konsultasi">
                @csrf

                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8 mb-8">
                    <h2 class="text-xl font-bold text-gray-800 flex items-center gap-2 mb-6">
                        <span class="text-2xl">👶</span> Data Anak
                    </h2>

                    @if($anaks->count() > 0)
                        <div class="max-w-2xl">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Pilih Anak <span class="text-red-500">*</span></label>
                            <select name="anak_id" id="anak_id" class="w-full px-4 py-3 border border-gray-300 rounded-2xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition" required>
                                <option value="">-- Pilih Anak --</option>
                                @foreach($anaks as $anak)
                                    <option value="{{ $anak->id }}" {{ old('anak_id') == $anak->id ? 'selected' : '' }}>
                                        {{ $anak->nama_anak }} ({{ $anak->usia ?? '-' }} tahun)
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div id="info-anak" class="mt-6 p-6 bg-emerald-50 rounded-2xl border border-emerald-100 hidden">
                            <div class="flex items-center gap-4">
                                <span class="text-4xl">👤</span>
                                <div>
                                    <p class="font-bold text-gray-800 text-lg" id="info-nama">-</p>
                                    <p class="text-gray-600" id="info-detail">-</p>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-12 bg-gray-50 rounded-2xl">
                            <div class="text-6xl mb-4">📭</div>
                            <p class="text-gray-600 font-medium">Belum ada data anak</p>
                            <a href="{{ route('user.anak.index') }}" class="inline-block mt-4 bg-emerald-600 text-white px-8 py-3 rounded-2xl font-bold hover:bg-emerald-700 transition">
                                Tambah Data Anak
                            </a>
                        </div>
                    @endif
                </div>

                @if($anaks->count() > 0)
                    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8 mb-8">
                        <h2 class="text-xl font-bold text-gray-800 flex items-center gap-2 mb-2">
                            <span class="text-2xl">✅</span> Checklist Gejala
                        </h2>
                        <p class="text-gray-500 mb-8">Pilih gejala yang muncul pada anak (bisa pilih lebih dari satu)</p>

                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($gejalas as $gejala)
                                <label class="flex items-start gap-4 p-5 bg-gray-50 rounded-2xl hover:bg-emerald-50 transition cursor-pointer border border-transparent hover:border-emerald-200">
                                    <input type="checkbox" name="gejala_ids[]" value="{{ $gejala->id }}" class="mt-1 w-5 h-5 text-emerald-600 border-gray-300 rounded focus:ring-emerald-500" {{ in_array($gejala->id, old('gejala_ids', [])) ? 'checked' : '' }}>
                                    <span class="text-gray-800 font-medium leading-tight">{{ $gejala->nama_gejala }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <button type="submit" class="flex-grow bg-emerald-600 text-white py-4 rounded-2xl font-bold text-lg hover:bg-emerald-700 transition shadow-lg shadow-emerald-200">
                            Proses Diagnosa
                        </button>
                        <a href="{{ route('user.dashboard') }}" class="px-10 py-4 border border-gray-200 text-gray-700 rounded-2xl font-bold hover:bg-gray-50 transition">
                            Batal
                        </a>
                    </div>
                @endif
            </form>
        </div>
    </div>

    @if($anaks->count() > 0)
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const anakSelect = document.getElementById('anak_id');
            const infoAnak = document.getElementById('info-anak');
            const infoNama = document.getElementById('info-nama');
            const infoDetail = document.getElementById('info-detail');
            const anakData = @json($anaks);

            anakSelect.addEventListener('change', function() {
                const anak = anakData.find(a => a.id == this.value);
                if (anak) {
                    infoNama.textContent = anak.nama_anak;
                    // Sesuaikan dengan nama field di tabel anak Anda
                    infoDetail.textContent = `${anak.usia} tahun, ${anak.jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan'}`;
                    infoAnak.classList.remove('hidden');
                } else {
                    infoAnak.classList.add('hidden');
                }
            });

            if (anakSelect.value) anakSelect.dispatchEvent(new Event('change'));
        });
    </script>
    @endif
</x-app-layout>