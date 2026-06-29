<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Anak') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-bold text-gray-800">Data Anak Anda</h3>
                    <a href="{{ route('user.anak.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-indigo-700">
                        + Tambah Anak
                    </a>
                </div>

                <!-- Tabel nanti di sini -->
                <div class="text-center py-10 text-gray-400 italic">
                    Belum ada data anak.
                </div>
            </div>
        </div>
    </div>
</x-app-layout>