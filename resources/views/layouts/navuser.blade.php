<nav class="bg-white border-b border-gray-200 fixed top-0 right-0 left-0 h-16 z-40 transition-all duration-300 shadow-sm">
    <div class="px-4 sm:px-6 lg:px-8 h-full">
        <div class="flex justify-between items-center h-full">
<!-- Logo Kiri -->
<a href="{{ route('user.dashboard') }}" class="flex items-center gap-2.5 group">
    <div class="w-8 h-8 bg-gradient-to-br from-indigo-500 to-teal-400 rounded-lg flex items-center justify-center shadow-md shadow-indigo-200 group-hover:scale-105 transition duration-300">
        <i class="fas fa-user-md text-white text-sm"></i>
    </div>
    <span class="text-lg font-bold tracking-tight">
        <span class="text-indigo-600">Deteksi</span><span class="text-teal-500">Disleksia</span>
    </span>
</a>

            <!-- Menu User - Tengah -->
            <div class="hidden md:flex items-center gap-1">
                <a href="{{ route('user.dashboard') }}" 
                   class="px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200 hover:bg-indigo-50 hover:text-indigo-700 {{ request()->routeIs('user.dashboard') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600' }}">
                    Dashboard
                </a>
                <a href="{{ route('user.konsultasi.index') }}" 
                   class="px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200 hover:bg-indigo-50 hover:text-indigo-700 {{ request()->routeIs('user.konsultasi.index') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600' }}">
                    Konsultasi
                </a>
                <a href="{{ route('user.riwayat.index') }}" 
                   class="px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200 hover:bg-indigo-50 hover:text-indigo-700 {{ request()->routeIs('user.riwayat.index') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600' }}">
                    Riwayat Deteksi
                </a>
                <a href="{{ route('user.anak.index') }}" 
                   class="px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200 hover:bg-indigo-50 hover:text-indigo-700 {{ request()->routeIs('user.anak.*') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600' }}">
                    Profil Anak
                </a>
                <!-- ===== TAMBAHAN: TENTANG PAKAR ===== -->
                <a href="{{ route('user.tentang-pakar') }}" 
                   class="px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200 hover:bg-indigo-50 hover:text-indigo-700 {{ request()->routeIs('user.tentang-pakar') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600' }}">
                    Tentang Pakar
                </a>
            </div>

            <!-- Right Section - Profile Dropdown -->
            <div class="flex items-center gap-3">
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" 
                            class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-indigo-50 transition-all duration-200 group">
                        <span class="w-8 h-8 rounded-full flex items-center justify-center font-semibold text-sm bg-indigo-100 text-indigo-600">
                            {{ Str::upper(Str::substr(auth()->user()->name, 0, 1)) }}
                        </span>
                        <span class="text-sm font-medium text-gray-700 hidden sm:inline group-hover:text-indigo-600 transition">
                            {{ auth()->user()->name }}
                        </span>
                        <svg class="w-4 h-4 text-gray-400 group-hover:text-indigo-600 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>

                    <div x-show="open" @click.away="open = false" 
                         style="display: none;"
                         class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-xl border border-gray-100 py-1 z-50">
                        <div class="px-4 py-3 border-b border-gray-100">
                            <p class="text-sm font-semibold text-gray-800 truncate">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-gray-500 truncate">{{ auth()->user()->email }}</p>
                            <span class="text-xs text-green-600 font-medium">User</span>
                        </div>
                        
                        <a href="{{ route('profile.edit') }}" 
                           class="flex items-center gap-2 px-4 py-2.5 text-sm text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 transition">
                            <span>⚙️</span> Edit Profil
                        </a>
                        
                        <button type="button" class="flex items-center gap-2 w-full text-left px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 transition logout-trigger-btn">
                            <span>🚪</span> Logout
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>

<!-- ===== MODAL LOGOUT ===== -->
<div id="logout-modal" class="fixed inset-0 bg-black/50 z-[100] hidden items-center justify-center">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full mx-4 p-6">
        <div class="text-center">
            <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
            </div>
            <h3 class="text-lg font-bold text-gray-900 mb-2">Konfirmasi Logout</h3>
            <p class="text-sm text-gray-500 mb-6">Apakah Anda yakin ingin keluar dari sistem?</p>
            <div class="flex gap-3 justify-center">
                <button id="cancel-logout" class="px-6 py-2.5 border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 transition font-medium">Batal</button>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="px-6 py-2.5 bg-red-600 text-white rounded-xl hover:bg-red-700 transition font-medium shadow-md shadow-red-200">Ya, Logout</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- ===== SCRIPT LOGOUT ===== -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const logoutTriggers = document.querySelectorAll('.logout-trigger-btn');
        const logoutModal = document.getElementById('logout-modal');
        const cancelBtn = document.getElementById('cancel-logout');

        if (logoutTriggers.length > 0 && logoutModal) {
            logoutTriggers.forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    logoutModal.classList.remove('hidden');
                    logoutModal.classList.add('flex');
                });
            });
        }

        if (cancelBtn && logoutModal) {
            cancelBtn.addEventListener('click', function() {
                logoutModal.classList.add('hidden');
                logoutModal.classList.remove('flex');
            });
        }

        if (logoutModal) {
            logoutModal.addEventListener('click', function(e) {
                if (e.target === this) {
                    logoutModal.classList.add('hidden');
                    logoutModal.classList.remove('flex');
                }
            });
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && logoutModal && !logoutModal.classList.contains('hidden')) {
                logoutModal.classList.add('hidden');
                logoutModal.classList.remove('flex');
            }
        });
    });
</script>

<style>
    [x-cloak] { display: none !important; }
</style>