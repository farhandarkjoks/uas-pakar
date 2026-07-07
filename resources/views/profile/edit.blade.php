<x-app-layout>
    <div class="py-8 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden mb-6">
                <div class="h-24 bg-gradient-to-r from-indigo-600 to-violet-600"></div>
                <div class="px-8 pb-6">
                    <div class="relative flex items-end -mt-12 justify-between">
                        <div class="flex items-center gap-6">
                            <div class="h-24 w-24 rounded-2xl bg-white p-1 shadow-md">
                                <div class="h-full w-full rounded-xl bg-indigo-100 flex items-center justify-center text-indigo-600 text-3xl font-bold uppercase">
                                    {{ Str::substr(auth()->user()->name, 0, 1) }}
                                </div>
                            </div>
                            <div class="mb-2">
                                <h1 class="text-2xl font-bold text-gray-900">{{ auth()->user()->name }}</h1>
                                <p class="text-gray-500 flex items-center gap-2 text-sm">
                                    <span class="w-2 h-2 rounded-full bg-green-500"></span>
                                    {{ auth()->user()->email }} 
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <form id="main-profile-form" method="post" action="{{ route('profile.update') }}" class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                @csrf
                @method('patch')

                <div class="lg:col-span-8 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                            <h3 class="font-bold text-gray-800 mb-4">Akun Dasar</h3>
                            @include('profile.partials.update-profile-information-form')
                        </div>
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                            <h3 class="font-bold text-gray-800 mb-4">Detail {{ auth()->user()->role == 'admin' ? 'Pakar' : 'Wali' }}</h3>
                            @include('profile.partials.update-role-information-form')
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                         @include('profile.partials.update-password-form')
                    </div>
                    
                    <div class="flex items-center justify-between bg-indigo-50 p-4 rounded-xl border border-indigo-100">
                        <span class="text-indigo-800 font-medium text-sm" id="status-text">Pastikan semua data sudah benar.</span>
                        <x-primary-button id="submit-btn" class="bg-indigo-600 hover:bg-indigo-700 transition">
                            {{ __('Simpan Semua Perubahan') }}
                        </x-primary-button>
                    </div>
                </div>

                <div class="lg:col-span-4 space-y-6">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                        <h4 class="font-bold text-gray-800 mb-4">Statistik Akun</h4>
                        <div class="space-y-4">
                            <div class="flex justify-between items-center">
                                <span class="text-gray-500 text-sm">Role</span>
                                <span class="text-indigo-600 font-bold text-xs uppercase bg-indigo-50 px-2 py-1 rounded">{{ auth()->user()->role }}</span>
                            </div>
                            <div class="flex justify-between border-t border-gray-100 pt-3">
                                <span class="text-gray-500 text-sm">Total Sesi</span>
                                <span class="font-bold text-gray-900 text-sm">{{ auth()->user()->konsultasis->count() }} Konsultasi</span>
                            </div>
                            <div class="flex justify-between border-t border-gray-100 pt-3">
                                <span class="text-gray-500 text-sm">Bergabung</span>
                                <span class="font-bold text-gray-900 text-sm">{{ auth()->user()->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-indigo-900 rounded-2xl p-6 text-white shadow-lg">
                        <h4 class="font-bold mb-2">Pusat Bantuan</h4>
                        <p class="text-indigo-200 text-xs mb-4">Ada kendala dengan akun Anda? Silakan hubungi admin untuk bantuan lebih lanjut.</p>
                        <a href="#" class="text-sm font-semibold text-white underline">Hubungi Support</a>
                    </div>

                    <div class="bg-white rounded-2xl shadow-sm border border-red-100 p-6">
                        <h4 class="font-bold text-red-600 mb-2">Zona Bahaya</h4>
                        <p class="text-xs text-gray-500 mb-4">Data akan terhapus permanen.</p>
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('main-profile-form').addEventListener('submit', function() {
            const btn = document.getElementById('submit-btn');
            const txt = document.getElementById('status-text');
            btn.disabled = true;
            btn.innerHTML = 'Menyimpan...';
            txt.innerText = 'Sedang memproses...';
        });
    </script>
</x-app-layout>

<!-- ===== FIX NAVBAR BERDASARKAN ROLE ===== -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const role = '{{ auth()->user()->role }}';
        
        // Ambil semua navbar
        const navs = document.querySelectorAll('nav');
        
        // Tampilkan semua navbar dulu
        navs.forEach(nav => {
            nav.style.display = '';
        });
        
        if (role === 'admin') {
            // Sembunyikan navbar yang ada menu user (Konsultasi, Riwayat Diagnosa, Profil Anak)
            navs.forEach(nav => {
                const text = nav.innerHTML;
                if (text.includes('Konsultasi') || 
                    text.includes('Riwayat Diagnosa') || 
                    text.includes('Profil Anak')) {
                    // Cek apakah ini navbar user (tidak ada menu admin)
                    if (!text.includes('Data Penyakit') && 
                        !text.includes('admin.dashboard') && 
                        !text.includes('Riwayat Konsultasi')) {
                        nav.style.display = 'none';
                    }
                }
            });
        } else {
            // Sembunyikan navbar yang ada menu admin
            navs.forEach(nav => {
                const text = nav.innerHTML;
                if (text.includes('Data Penyakit') || 
                    text.includes('admin.dashboard') || 
                    text.includes('Riwayat Konsultasi')) {
                    // Cek apakah ini navbar admin (tidak ada menu user)
                    if (!text.includes('Konsultasi') && 
                        !text.includes('Riwayat Diagnosa') && 
                        !text.includes('Profil Anak')) {
                        nav.style.display = 'none';
                    }
                }
            });
        }
    });
</script>