<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    </head>
    <body class="font-sans antialiased bg-gray-100">
        
        <div class="min-h-screen">
            
            <!-- Navbar User -->
            @include('layouts.navuser')

            <main class="pt-16">
                @isset($header)
                    <header class="bg-white shadow-sm border-b border-gray-200">
                        <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </header>
                @endisset

                <div class="py-6 px-4 sm:px-6 lg:px-8">
                    {{ $slot }}
                </div>
            </main>
        </div>

        <div id="toast" class="fixed top-20 right-4 z-[9999] hidden">
            <div id="toast-content" class="bg-white rounded-xl shadow-2xl border p-4 min-w-[320px] max-w-md flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div id="toast-icon" class="w-8 h-8 rounded-full flex items-center justify-center"></div>
                    <div>
                        <p id="toast-title" class="text-sm font-semibold text-gray-800"></p>
                        <p id="toast-message" class="text-xs text-gray-500"></p>
                    </div>
                </div>
                <button onclick="closeToast()" class="text-gray-400 hover:text-gray-600 transition ml-4">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
        </div>

        <script>
            function showToast(type, title, message) {
                const toast = document.getElementById('toast');
                const toastContent = document.getElementById('toast-content');
                const toastIcon = document.getElementById('toast-icon');
                
                if (type === 'success') {
                    toastIcon.className = 'w-8 h-8 rounded-full flex items-center justify-center bg-green-100 text-green-600';
                    toastIcon.innerHTML = `<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>`;
                    toastContent.className = 'bg-white rounded-xl shadow-2xl border border-green-200 p-4 min-w-[320px] max-w-md flex items-center justify-between';
                } else {
                    toastIcon.className = 'w-8 h-8 rounded-full flex items-center justify-center bg-red-100 text-red-600';
                    toastIcon.innerHTML = `<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>`;
                    toastContent.className = 'bg-white rounded-xl shadow-2xl border border-red-200 p-4 min-w-[320px] max-w-md flex items-center justify-between';
                }

                document.getElementById('toast-title').textContent = title;
                document.getElementById('toast-message').textContent = message;
                toast.classList.remove('hidden');
                toast.style.display = 'flex';

                setTimeout(closeToast, 4000);
            }

            function closeToast() {
                const toast = document.getElementById('toast');
                toast.classList.add('hidden');
                toast.style.display = 'none';
            }

            document.addEventListener('DOMContentLoaded', function () {
                @if(session('success'))
                    showToast('success', 'Berhasil!', "{!! addslashes(session('success')) !!}");
                @endif
                @if(session('error'))
                    showToast('error', 'Gagal!', "{!! addslashes(session('error')) !!}");
                @endif
            });
        </script>

        <style>
            [x-cloak] { display: none !important; }
            #toast { animation: slideDown 0.3s ease-in-out; }
            @keyframes slideDown {
                from { opacity: 0; transform: translateY(-20px); }
                to { opacity: 1; transform: translateY(0); }
            }
        </style>
    </body>
</html>