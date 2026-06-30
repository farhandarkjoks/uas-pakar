<section>
    <header class="mb-6">
        <h2 class="text-lg font-bold text-gray-900">
            {{ __('Informasi Tambahan') }}
        </h2>
        <p class="mt-1 text-sm text-gray-500">
            {{ __("Lengkapi data untuk profil profesional atau kontak Anda.") }}
        </p>
    </header>

    <div class="space-y-5">
        @if(auth()->user()->role === 'admin')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <x-input-label for="no_sip" :value="__('Nomor SIP')" />
                    <x-text-input id="no_sip" name="no_sip" type="text" class="mt-1 block w-full rounded-xl" :value="old('no_sip', auth()->user()->profile?->no_sip)" placeholder="Contoh: 123/SIP/2026" />
                </div>
                <div>
                    <x-input-label for="spesialisasi" :value="__('Spesialisasi')" />
                    <x-text-input id="spesialisasi" name="spesialisasi" type="text" class="mt-1 block w-full rounded-xl" :value="old('spesialisasi', auth()->user()->profile?->spesialisasi)" placeholder="Contoh: Psikolog Anak" />
                </div>
            </div>
        @else
            <div class="space-y-4">
                <div>
                    <x-input-label for="alamat" :value="__('Alamat Lengkap')" />
                    <x-text-input id="alamat" name="alamat" type="text" class="mt-1 block w-full rounded-xl" :value="old('alamat', auth()->user()->profile?->alamat)" placeholder="Masukkan alamat domisili" />
                </div>
                <div>
                    <x-input-label for="no_hp" :value="__('Nomor HP')" />
                    <x-text-input id="no_hp" name="no_hp" type="text" class="mt-1 block w-full rounded-xl" :value="old('no_hp', auth()->user()->profile?->no_hp)" placeholder="Contoh: 0812xxxx" />
                </div>
            </div>
        @endif
        
        </div>
</section>