@extends('layouts.admin')

@section('title', 'Manajemen User')

@section('content')
@if(session('success'))
<div id="success-alert" class="pt-20">
    <div class="flex items-center justify-between p-4 mb-4 text-sm text-green-700 bg-green-100 rounded-xl border border-green-200 shadow-sm transition-all duration-500 ease-in-out transform">
        <div class="flex items-center">
            <span class="mr-2">✅</span>
            {{ session('success') }}
        </div>
        <button onclick="document.getElementById('success-alert').style.display='none'" class="ml-4 text-green-700 hover:text-green-900 font-bold">✕</button>
    </div>
</div>
@endif

<div class="{{ session('success') ? 'pt-4' : 'pt-20' }} space-y-6">
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h2 class="text-xl font-semibold text-gray-800">Manajemen Pengguna</h2>
                <p class="text-xs text-gray-500 mt-1">Kelola data akun administrator dan pengguna sistem</p>
            </div>
            <button id="open-modal-btn" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition duration-150 shadow-md shadow-indigo-200 hover:shadow-lg">
                ➕ Tambah User
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 text-gray-600 text-xs uppercase tracking-wider border-b border-gray-100">
                        <th class="py-3 px-4 font-semibold">Nama</th>
                        <th class="py-3 px-4 font-semibold">Email</th>
                        <th class="py-3 px-4 font-semibold">Role</th>
                        <th class="py-3 px-4 font-semibold">Tanggal Terdaftar</th>
                        <th class="py-3 px-4 text-center font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-gray-700 divide-y divide-gray-100">
                    @forelse($users as $user)
                    <tr class="hover:bg-gray-50/70 transition duration-150">
                        <td class="py-3.5 px-4 font-medium text-gray-900">{{ $user->name }}</td>
                        <td class="py-3.5 px-4 text-gray-600">{{ $user->email }}</td>
                        <td class="py-3.5 px-4">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $user->role === 'admin' ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700' }}">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-gray-500">{{ $user->created_at->format('d M Y') }}</td>
                        <td class="py-3.5 px-4 text-center">
                            <div class="flex justify-center space-x-2">
                                <button onclick="openEditModal({{ $user->id }})" class="text-blue-600 hover:text-blue-800 text-sm font-medium">Edit</button>
                                <span class="text-gray-300">|</span>
                                <button onclick="openDeleteModal({{ $user->id }}, '{{ $user->name }}')" class="text-red-600 hover:text-red-800 text-sm font-medium">Hapus</button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="py-8 text-center text-gray-400 italic">Belum ada data user.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $users->links() }}</div>
    </div>
</div>

<div id="modal-user" class="fixed inset-0 bg-black/50 z-50 {{ $errors->any() ? 'flex' : 'hidden' }} items-center justify-center">
    <div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full mx-4 p-6">
        <div class="flex items-center justify-between border-b border-gray-200 pb-4 mb-4">
            <h3 class="text-lg font-bold text-gray-800">Tambah User Baru</h3>
            <button id="close-modal-btn" class="p-2 hover:bg-gray-100 rounded-lg transition">✕</button>
        </div>

        @if ($errors->any())
        <div class="mb-4 p-3 bg-red-50 border border-red-200 text-red-600 text-xs rounded-lg">
            <ul class="list-disc pl-4">
                @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="name" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none text-sm" required>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none text-sm" required>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Role</label>
                    <select name="role" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none text-sm" required>
                        <option value="user">User / Pasien</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Password <span class="text-gray-400 font-normal">(Min. 8 karakter)</span></label>
                    <input type="password" name="password" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none text-sm" required>
                </div>
                <div class="flex gap-3 pt-4 border-t">
                    <button type="button" id="cancel-modal-btn" class="flex-1 py-2 border rounded-lg text-sm font-medium hover:bg-gray-50">Batal</button>
                    <button type="submit" class="flex-1 py-2 bg-indigo-600 text-white rounded-lg text-sm font-medium hover:bg-indigo-700 shadow-md">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div id="modal-edit-user" class="fixed inset-0 bg-black/50 z-50 hidden items-center justify-center">
    <div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full mx-4 p-6">
        <div class="flex items-center justify-between border-b border-gray-200 pb-4 mb-4">
            <h3 class="text-lg font-bold text-gray-800">Edit Data User</h3>
            <button id="close-edit-btn" class="p-2 hover:bg-gray-100 rounded-lg transition">✕</button>
        </div>
        <form action="" method="POST" id="form-edit-user">
            @csrf @method('PUT')
            <div class="space-y-4">
                <div><label class="block text-sm font-semibold text-gray-700 mb-1">Nama</label><input type="text" id="edit_name" name="name" class="w-full px-4 py-2 border rounded-lg text-sm" required></div>
                <div><label class="block text-sm font-semibold text-gray-700 mb-1">Email</label><input type="email" id="edit_email" name="email" class="w-full px-4 py-2 border rounded-lg text-sm" required></div>
                <div><label class="block text-sm font-semibold text-gray-700 mb-1">Role</label><select id="edit_role" name="role" class="w-full px-4 py-2 border rounded-lg text-sm" required><option value="user">User</option><option value="admin">Admin</option></select></div>
                <div><label class="block text-sm font-semibold text-gray-700 mb-1">Password Baru <span class="text-xs text-gray-400">(Kosongkan jika tidak diganti)</span></label><input type="password" name="password" class="w-full px-4 py-2 border rounded-lg text-sm"></div>
                <div class="flex gap-3 pt-4 border-t"><button type="button" id="cancel-edit-btn" class="flex-1 py-2 border rounded-lg text-sm font-medium">Batal</button><button type="submit" class="flex-1 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium">Update</button></div>
            </div>
        </form>
    </div>
</div>

<div id="modal-delete" class="fixed inset-0 bg-black/50 z-50 hidden items-center justify-center">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full mx-4 p-6 text-center">
        <h3 class="text-lg font-bold text-gray-900 mb-2">Konfirmasi Hapus</h3>
        <p class="text-sm text-gray-500 mb-4">Yakin hapus user <span id="delete-username" class="font-bold text-red-600"></span>?</p>
        <div class="flex gap-3 justify-center">
            <button id="cancel-delete" class="px-6 py-2 border rounded-lg text-sm font-medium">Batal</button>
            <form id="delete-form" action="" method="POST" class="inline">@csrf @method('DELETE') <button type="submit" class="px-6 py-2 bg-red-600 text-white rounded-lg text-sm font-medium">Hapus</button></form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('modal-user');
        document.getElementById('open-modal-btn').addEventListener('click', () => modal.classList.replace('hidden', 'flex'));
        const closeModal = () => modal.classList.replace('flex', 'hidden');
        document.getElementById('close-modal-btn').addEventListener('click', closeModal);
        document.getElementById('cancel-modal-btn').addEventListener('click', closeModal);
        document.getElementById('close-edit-btn').addEventListener('click', () => document.getElementById('modal-edit-user').classList.replace('flex', 'hidden'));
        document.getElementById('cancel-edit-btn').addEventListener('click', () => document.getElementById('modal-edit-user').classList.replace('flex', 'hidden'));
        document.getElementById('cancel-delete').addEventListener('click', () => document.getElementById('modal-delete').classList.replace('flex', 'hidden'));
    });

    function openEditModal(id) {
        fetch(`/admin/users/${id}/edit`).then(res => res.json()).then(data => {
            if(data.success) {
                document.getElementById('edit_name').value = data.user.name;
                document.getElementById('edit_email').value = data.user.email;
                document.getElementById('edit_role').value = data.user.role;
                document.getElementById('form-edit-user').action = `/admin/users/${id}`;
                document.getElementById('modal-edit-user').classList.replace('hidden', 'flex');
            }
        });
    }

    function openDeleteModal(id, name) {
        document.getElementById('delete-form').action = `/admin/users/${id}`;
        document.getElementById('delete-username').textContent = name;
        document.getElementById('modal-delete').classList.replace('hidden', 'flex');
    }
</script>
@endsection