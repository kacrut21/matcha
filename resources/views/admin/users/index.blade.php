@extends('layouts.admin')

@section('title', 'Manajemen User Admin')

@section('content')
@if(session('success'))
<div class="mb-5 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 rounded-r-xl shadow-sm">
    <span class="font-medium">{{ session('success') }}</span>
</div>
@endif

@if($errors->any())
<div class="mb-5 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-r-xl shadow-sm">
    <span class="font-medium">{{ $errors->first() }}</span>
</div>
@endif

<div class="mb-5 p-4 bg-blue-50 border border-blue-100 text-blue-800 rounded-2xl">
    <div class="font-bold text-sm mb-1">Hak akses</div>
    <div class="text-sm">`Executive` bisa akses seluruh panel admin. `Staff` hanya bisa melihat stok bahan dan mengelola database member.</div>
</div>

<div class="bg-white rounded-2xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-100 overflow-hidden">
    <div class="px-4 md:px-6 py-5 border-b border-gray-50 flex flex-col md:flex-row justify-between items-start md:items-center gap-4 bg-white">
        <div>
            <h3 class="font-bold text-gray-800 text-lg">Daftar User Admin</h3>
            <p class="text-xs text-gray-400 mt-1">Kelola akun executive dan staff tanpa lewat seeder</p>
        </div>
        <button onclick="openModal('add')" class="w-full md:w-auto bg-gray-900 text-white px-5 py-3 md:py-2.5 rounded-xl text-sm font-bold hover:bg-gray-800 transition-all active:scale-95 shadow-lg flex justify-center items-center gap-2">
            <i class="fas fa-user-plus text-xs"></i> Tambah User
        </button>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="text-[11px] font-bold text-gray-400 uppercase tracking-widest bg-gray-50/50">
                    <th class="py-4 px-6 whitespace-nowrap">Nama</th>
                    <th class="py-4 px-6 whitespace-nowrap">Email</th>
                    <th class="py-4 px-6 whitespace-nowrap">Role</th>
                    <th class="py-4 px-6 whitespace-nowrap">Status</th>
                    <th class="py-4 px-6 text-right whitespace-nowrap">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($users as $user)
                <tr class="hover:bg-green-50/30 transition-colors">
                    <td class="py-4 px-6 whitespace-nowrap font-bold text-gray-700">{{ $user->name }}</td>
                    <td class="py-4 px-6 whitespace-nowrap text-sm text-gray-500">{{ $user->email }}</td>
                    <td class="py-4 px-6 whitespace-nowrap">
                        <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase {{ $user->role === 'executive' ? 'bg-amber-100 text-amber-700' : 'bg-blue-100 text-blue-700' }}">
                            {{ $user->role }}
                        </span>
                    </td>
                    <td class="py-4 px-6 whitespace-nowrap text-xs text-gray-400">
                        {{ $user->id === auth()->id() ? 'Sedang dipakai' : 'Aktif' }}
                    </td>
                    <td class="py-4 px-6 whitespace-nowrap text-right">
                        <div class="flex justify-end gap-2">
                            <button type="button" data-user='@json($user)' onclick="editUser(JSON.parse(this.dataset.user))" class="w-8 h-8 flex items-center justify-center rounded-lg bg-blue-50 text-blue-500 hover:bg-blue-500 hover:text-white transition-all shadow-sm">
                                <i class="fas fa-edit text-xs"></i>
                            </button>
                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline" onsubmit="return confirm('Hapus user admin ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="w-8 h-8 flex items-center justify-center rounded-lg bg-red-50 text-red-500 hover:bg-red-500 hover:text-white transition-all shadow-sm" {{ $user->id === auth()->id() ? 'disabled' : '' }}>
                                    <i class="fas fa-trash-alt text-xs"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div id="userModal" class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm hidden items-center justify-center z-50 transition-all duration-300 p-4">
    <div class="bg-white rounded-3xl w-full max-w-md p-8 shadow-2xl overflow-y-auto max-h-[90vh]">
        <div class="flex justify-between items-center mb-8">
            <h3 id="modalTitle" class="font-bold text-xl text-gray-800">Tambah User Admin</h3>
            <button type="button" onclick="closeModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <form id="userForm" method="POST">
            @csrf
            <div id="methodField"></div>
            <div class="space-y-5">
                <div>
                    <label class="block text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-2">Nama</label>
                    <input type="text" name="name" id="inputName" class="w-full bg-gray-50 border border-gray-100 rounded-2xl p-4 focus:ring-2 focus:ring-green-500 outline-none" required>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-2">Email</label>
                    <input type="email" name="email" id="inputEmail" class="w-full bg-gray-50 border border-gray-100 rounded-2xl p-4 focus:ring-2 focus:ring-green-500 outline-none" required>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-2">Role</label>
                    <select name="role" id="inputRole" class="w-full bg-gray-50 border border-gray-100 rounded-2xl p-4 focus:ring-2 focus:ring-green-500 outline-none">
                        <option value="executive">Executive</option>
                        <option value="staff">Staff</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-2">Password</label>
                    <input type="password" name="password" id="inputPassword" class="w-full bg-gray-50 border border-gray-100 rounded-2xl p-4 focus:ring-2 focus:ring-green-500 outline-none" required>
                    <p id="passwordHint" class="text-[10px] text-gray-400 mt-2">Minimal 8 karakter.</p>
                </div>
            </div>

            <div class="mt-10 flex gap-3">
                <button type="button" onclick="closeModal()" class="flex-1 py-4 rounded-2xl text-gray-500 font-bold hover:bg-gray-50 transition-colors text-sm">Batal</button>
                <button type="submit" class="flex-1 bg-green-600 text-white rounded-2xl font-bold hover:bg-green-700 shadow-lg shadow-green-100 transition-all active:scale-95 text-sm">Simpan User</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModal(mode) {
        const modal = document.getElementById('userModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');

        if (mode === 'add') {
            document.getElementById('modalTitle').innerText = 'Tambah User Admin';
            document.getElementById('userForm').action = "{{ route('admin.users.store') }}";
            document.getElementById('methodField').innerHTML = '';
            document.getElementById('userForm').reset();
            document.getElementById('inputPassword').required = true;
            document.getElementById('passwordHint').innerText = 'Minimal 8 karakter.';
        }
    }

    function editUser(user) {
        openModal('edit');
        document.getElementById('modalTitle').innerText = 'Edit User Admin';
        document.getElementById('userForm').action = "{{ route('admin.users.update', ':id') }}".replace(':id', user.id);
        document.getElementById('methodField').innerHTML = '<input type="hidden" name="_method" value="PUT">';
        document.getElementById('inputName').value = user.name;
        document.getElementById('inputEmail').value = user.email;
        document.getElementById('inputRole').value = user.role;
        document.getElementById('inputPassword').value = '';
        document.getElementById('inputPassword').required = false;
        document.getElementById('passwordHint').innerText = 'Kosongkan jika tidak ingin mengganti password.';
    }

    function closeModal() {
        const modal = document.getElementById('userModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endsection
