<nav class="bg-white border-b border-gray-200 fixed top-0 right-0 left-0 h-16 z-40 transition-all duration-300"
     :class="sidebarOpen ? 'lg:pl-64' : 'lg:pl-20'">
    <div class="px-4 sm:px-6 lg:px-8 h-full">
        <div class="flex justify-between items-center h-full">
            
            <div class="flex items-center gap-3">
                @auth
                    @if(auth()->user()->role === 'admin')
                        <button @click="sidebarOpen = !sidebarOpen" 
                                type="button"
                                class="p-2 rounded-lg text-gray-500 hover:bg-gray-100 hover:text-gray-700 transition focus:outline-none mr-2">
                            <svg x-show="sidebarOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"></path>
                            </svg>
                            <svg x-show="!sidebarOpen" style="display: none;" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                            </svg>
                        </button>
                    @endif
                @endauth

                @auth
                    @if(auth()->user()->role !== 'admin')
                        <span class="text-lg font-bold text-gray-800">
                            Sistem Pakar Disleksia
                        </span>
                        <span class="ml-2 px-2 py-0.5 bg-green-100 text-green-700 text-xs rounded-full">User</span>
                    @else
                        <span x-show="!sidebarOpen" style="display: none;" class="text-lg font-bold text-gray-800 transition-opacity duration-300">
                            Sistem Pakar Disleksia
                        </span>
                    @endif
                @endauth
                @guest
                    <span class="text-lg font-bold text-gray-800">
                        Sistem Pakar Disleksia
                    </span>
                @endguest
            </div>

            @auth
                @if(auth()->user()->role === 'user')
                    <div class="hidden md:flex items-center gap-6">
                        <a href="{{ route('user.dashboard') }}" 
                           class="text-gray-600 hover:text-indigo-600 transition text-sm font-medium {{ request()->routeIs('user.dashboard') ? 'text-indigo-600 font-semibold' : '' }}">
                             Dashboard
                        </a>
                        <a href="{{ route('user.konsultasi.create') }}" 
                           class="text-gray-600 hover:text-indigo-600 transition text-sm font-medium {{ request()->routeIs('user.konsultasi.create') ? 'text-indigo-600 font-semibold' : '' }}">
                             Mulai Tes / Konsultasi
                        </a>
                        <a href="{{ route('user.konsultasi.index') }}" 
                           class="text-gray-600 hover:text-indigo-600 transition text-sm font-medium {{ request()->routeIs('user.konsultasi.index') ? 'text-indigo-600 font-semibold' : '' }}">
                             Riwayat Tes
                        </a>
                        <a href="{{ route('user.anak.index') }}" 
                           class="text-gray-600 hover:text-indigo-600 transition text-sm font-medium {{ request()->routeIs('user.anak.*') ? 'text-indigo-600 font-semibold' : '' }}">
                             Profil Anak
                        </a>
                    </div>
                @endif
            @endauth

            <div class="flex items-center gap-3 ml-auto">
                @guest
                    @if (Route::has('login'))
                        <a href="{{ route('login') }}" 
                           class="px-4 py-2 text-indigo-600 hover:text-indigo-800 transition text-sm font-medium">
                             Login
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" 
                               class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition text-sm font-medium">
                                 Register
                            </a>
                        @endif
                    @endif
                @endguest

                @auth
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" 
                                class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-gray-100 transition">
                            <span class="w-8 h-8 rounded-full flex items-center justify-center font-semibold text-sm 
                                {{ auth()->user()->role === 'admin' ? 'bg-indigo-600 text-white' : 'bg-indigo-100 text-indigo-600' }}">
                                {{ Str::upper(Str::substr(auth()->user()->name, 0, 1)) }}
                            </span>
                            <span class="text-sm font-medium text-gray-700 hidden sm:inline">
                                {{ auth()->user()->name }}
                            </span>
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>

                        <div x-show="open" @click.away="open = false" 
                             style="display: none;"
                             class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-100 py-1 z-50">
                            <div class="px-4 py-2 border-b border-gray-100">
                                <p class="text-sm font-medium text-gray-800 truncate">{{ auth()->user()->name }}</p>
                                <p class="text-xs text-gray-500 truncate">{{ auth()->user()->email }}</p>
                                <span class="text-xs {{ auth()->user()->role === 'admin' ? 'text-indigo-600' : 'text-green-600' }} font-medium">
                                    {{ ucfirst(auth()->user()->role) }}
                                </span>
                            </div>
                            
                            <a href="{{ route('profile.edit') }}" 
                               class="block px-4 py-2 text-sm text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 transition">
                                <span class="mr-2">⚙️</span> Edit Profil
                            </a>
                            
                            <button type="button" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition logout-trigger-btn">
                                <span class="mr-2">🚪</span> Logout
                            </button>
                        </div>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</nav>

@auth
    @if(auth()->user()->role === 'admin')
        <aside id="admin-sidebar" 
               class="fixed top-0 left-0 h-screen bg-white text-gray-800 z-50 shadow-lg border-r border-gray-200 flex flex-col transition-all duration-300"
               :class="sidebarOpen ? 'w-64' : 'w-20'">
            
            <div class="flex items-center h-16 border-b border-gray-200 shrink-0" :class="sidebarOpen ? 'px-6 justify-between' : 'justify-center px-2'">
                <span x-show="sidebarOpen" class="text-sm font-bold text-gray-800 whitespace-nowrap">Pusat Control</span>
                <span x-show="!sidebarOpen" style="display: none;" class="text-xs font-black text-indigo-600 bg-indigo-50 p-1.5 rounded">PC</span>
            </div>
            
            <div class="p-4 border-b border-gray-200 overflow-hidden">
                <div class="flex items-center" :class="sidebarOpen ? 'gap-3' : 'justify-center'">
                    <span class="w-10 h-10 bg-indigo-600 rounded-full flex items-center justify-center font-bold text-lg text-white shrink-0">
                        {{ Str::upper(Str::substr(auth()->user()->name, 0, 1)) }}
                    </span>
                    <div x-show="sidebarOpen" class="whitespace-nowrap">
                        <p class="font-semibold text-sm text-gray-800 truncate max-w-[140px]">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-gray-500 truncate max-w-[140px]">{{ auth()->user()->email }}</p>
                        <span class="text-xs text-indigo-600 font-medium">Admin</span>
                    </div>
                </div>
            </div>
            
            <nav class="p-4 space-y-1 flex-1 overflow-y-auto">
                <p x-show="sidebarOpen" class="text-xs text-gray-400 uppercase tracking-wider font-semibold mb-3">Menu Utama</p>
                
                <a href="{{ route('admin.dashboard') }}" 
                   class="flex items-center py-3 rounded-lg transition-all duration-200 {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-600 text-white' : 'text-gray-600 hover:bg-indigo-50 hover:text-indigo-600' }}"
                   :class="sidebarOpen ? 'px-4 gap-3' : 'justify-center px-0'"
                   title="Dashboard">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                    </svg>
                    <span x-show="sidebarOpen" class="text-sm font-medium whitespace-nowrap">Dashboard</span>
                </a>
                
                <a href="{{ route('admin.gejala.index') }}" 
                   class="flex items-center py-3 rounded-lg transition-all duration-200 {{ request()->routeIs('admin.gejala.*') ? 'bg-indigo-600 text-white' : 'text-gray-600 hover:bg-indigo-50 hover:text-indigo-600' }}"
                   :class="sidebarOpen ? 'px-4 gap-3' : 'justify-center px-0'"
                   title="Manajemen Gejala">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                    </svg>
                    <span x-show="sidebarOpen" class="text-sm font-medium whitespace-nowrap">Manajemen Gejala</span>
                </a>
                
                <a href="#" 
                   class="flex items-center py-3 rounded-lg transition-all duration-200 text-gray-600 hover:bg-indigo-50 hover:text-indigo-600"
                   :class="sidebarOpen ? 'px-4 gap-3' : 'justify-center px-0'"
                   title="Basis Pengetahuan">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                    <span x-show="sidebarOpen" class="text-sm font-medium whitespace-nowrap">Basis Pengetahuan</span>
                </a>
                
               <a href="{{ route('admin.riwayat.index') }}"
                   class="flex items-center py-3 rounded-lg transition-all duration-200 {{ request()->routeIs('admin.riwayat.*') ? 'bg-indigo-600 text-white' : 'text-gray-600 hover:bg-indigo-50 hover:text-indigo-600' }}"
                   :class="sidebarOpen ? 'px-4 gap-3' : 'justify-center px-0'"
                   title="Riwayat Konsultasi">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <span x-show="sidebarOpen" class="text-sm font-medium whitespace-nowrap">Riwayat Konsultasi</span>
                </a>
                
                <a href="{{ route('admin.users.index') }}" 
                   class="flex items-center py-3 rounded-lg transition-all duration-200 {{ request()->routeIs('admin.users.*') ? 'bg-indigo-600 text-white' : 'text-gray-600 hover:bg-indigo-50 hover:text-indigo-600' }}"
                   :class="sidebarOpen ? 'px-4 gap-3' : 'justify-center px-0'"
                   title="Manajemen User">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                    <span x-show="sidebarOpen" class="text-sm font-medium whitespace-nowrap">Manajemen User</span>
                </a>
                
                <hr class="border-gray-200 my-4">
                
                <a href="{{ route('profile.edit') }}" 
                   class="flex items-center py-3 rounded-lg transition-all duration-200 text-gray-600 hover:bg-indigo-50 hover:text-indigo-600"
                   :class="sidebarOpen ? 'px-4 gap-3' : 'justify-center px-0'"
                   title="Pengaturan Akun">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    <span x-show="sidebarOpen" class="text-sm font-medium whitespace-nowrap">Pengaturan Akun</span>
                </a>
            </nav>
            
            <div class="border-t border-gray-200 p-4 space-y-3">
                <form method="POST" action="{{ route('logout') }}" class="block" id="logout-form">
                    @csrf
                    <button type="button"
                            class="w-full flex items-center py-3 rounded-lg transition-all duration-200 text-red-600 hover:bg-red-50 hover:text-red-700 logout-trigger-btn"
                            :class="sidebarOpen ? 'px-4 gap-3' : 'justify-center px-0'"
                            title="Logout">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                        </svg>
                        <span x-show="sidebarOpen" class="text-sm font-medium whitespace-nowrap">Logout</span>
                    </button>
                </form>

                <div class="text-center text-xs text-gray-400 pt-1 truncate">
                    <span x-show="sidebarOpen">v1.1.1 | Sistem Pakar</span>
                    <span x-show="!sidebarOpen" style="display: none;">v1.1</span>
                </div>
            </div>

            <button @click="sidebarOpen = !sidebarOpen" 
                    type="button"
                    class="absolute top-1/2 -right-3.5 -translate-y-1/2 bg-white text-gray-500 hover:text-indigo-600 w-7 h-7 rounded-full border border-gray-200 flex items-center justify-center shadow-md hover:shadow-lg transition-all duration-300 z-50 focus:outline-none">
                <svg class="w-4 h-4 transition-transform duration-300" 
                     :class="sidebarOpen ? 'rotate-0' : 'rotate-180'" 
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </button>
        </aside>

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
                        <button id="cancel-logout" class="px-6 py-2.5 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition font-medium">Batal</button>
                        <button id="confirm-logout" class="px-6 py-2.5 bg-red-600 text-white rounded-lg hover:bg-red-700 transition font-medium">Ya, Logout</button>
                    </div>
                </div>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const logoutTriggers = document.querySelectorAll('.logout-trigger-btn');
                const logoutModal = document.getElementById('logout-modal');
                const cancelBtn = document.getElementById('cancel-logout');
                const confirmBtn = document.getElementById('confirm-logout');
                const logoutForm = document.getElementById('logout-form');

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
                if (confirmBtn && logoutForm) {
                    confirmBtn.addEventListener('click', function() {
                        logoutForm.submit();
                    });
                }
            });
        </script>
    @endif
@endauth