@extends('layouts.admin')

@section('title', 'Data Pasien')

@section('content')
<div class="p-6" x-data="{ modalOpen: false, editMode: false }">
    <div class="flex justify-between items-center mb-6">
        <h3 class="text-2xl font-bold text-gray-800">Data Anak</h3>
        <button @click="modalOpen = true; editMode = false; $refs.form.reset(); document.getElementById('form').action='{{ route('admin.data.pasien.store') }}'" 
                class="bg-indigo-600 text-white px-5 py-2.5 rounded-lg hover:bg-indigo-700 transition">
            + Tambah Anak
        </button>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-6 py-4 text-xs font-bold uppercase">ID</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase">Orang Tua</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase">Nama Anak</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase">Usia</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase">Jenis Kelamin</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @foreach($anaks as $item)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 font-medium text-gray-600">{{ $item->id }}</td>
                    <td class="px-6 py-4">{{ $item->user->name ?? 'Tidak Ada' }}</td>
                    <td class="px-6 py-4">{{ $item->nama_anak }}</td>
                    <td class="px-6 py-4">{{ $item->usia }}</td>
                    <td class="px-6 py-4">{{ $item->jenis_kelamin }}</td>
                    <td class="px-6 py-4 flex gap-2">
                        <button type="button" @click="editMode = true; modalOpen = true; 
                                document.getElementById('user_id').value='{{ $item->user_id }}';
                                document.getElementById('nama_anak').value='{{ $item->nama_anak }}';
                                document.getElementById('usia').value='{{ $item->usia }}';
                                document.getElementById('jenis_kelamin').value='{{ $item->jenis_kelamin }}';
                                document.getElementById('form').action='{{ route('admin.data.pasien.update', $item->id) }}'"
                                class="text-blue-600 font-bold hover:underline">Edit</button>
                        
                        <form action="{{ route('admin.data.pasien.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                            @csrf 
                            @method('DELETE')
                            <button type="submit" class="text-red-600 font-bold hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Modal -->
    <div x-show="modalOpen" class="fixed inset-0 bg-black/50 flex items-center justify-center p-4 z-50" x-cloak>
        <div class="bg-white rounded-xl p-6 w-full max-w-md" @click.away="modalOpen = false">
            <h3 class="text-lg font-bold mb-4" x-text="editMode ? 'Edit Data Anak' : 'Tambah Data Anak'"></h3>
            
            <form id="form" x-ref="form" action="{{ route('admin.data.pasien.store') }}" method="POST">
                @csrf
                <template x-if="editMode"><input type="hidden" name="_method" value="PUT"></template>
                
                <label class="block text-sm font-medium mb-1">Orang Tua</label>
                <select name="user_id" id="user_id" class="w-full mb-3 border rounded p-2" required>
                    <option value="">-- Pilih Orang Tua --</option>
                    @foreach(\App\Models\User::where('role', 'user')->get() as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>

                <label class="block text-sm font-medium mb-1">Nama Anak</label>
                <input type="text" name="nama_anak" id="nama_anak" class="w-full mb-3 border rounded p-2" required>
                
                <label class="block text-sm font-medium mb-1">Usia (Tahun)</label>
                <input type="number" name="usia" id="usia" class="w-full mb-3 border rounded p-2" required>
                
                <label class="block text-sm font-medium mb-1">Jenis Kelamin</label>
                <select name="jenis_kelamin" id="jenis_kelamin" class="w-full mb-3 border rounded p-2">
                    <option value="L">Laki-laki</option>
                    <option value="P">Perempuan</option>
                </select>
                
                <div class="flex justify-end gap-2 mt-4">
                    <button type="button" @click="modalOpen = false" class="px-4 py-2 bg-gray-200 rounded">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection