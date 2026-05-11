@extends('layouts.admin')

@section('title', 'Master Kategori Biaya')

@section('content')
@if(session('success'))
    <div class="mb-5 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 rounded-r-xl shadow-sm animate-fade-in">
        <div class="flex items-center">
            <i class="fas fa-check-circle mr-3"></i>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
    </div>
@endif

<div class="bg-white rounded-2xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-100 overflow-hidden">
    <div class="px-6 py-5 border-b border-gray-50 flex justify-between items-center bg-white">
        <div>
            <h3 class="font-bold text-gray-800 text-lg">Daftar Kategori</h3>
            <p class="text-xs text-gray-400 mt-1">Kelola kategori untuk klasifikasi pengeluaran</p>
        </div>
        <button onclick="openModal('add')" class="bg-gray-900 text-white px-5 py-2.5 rounded-xl text-sm font-bold hover:bg-gray-800 transition-all active:scale-95 shadow-lg shadow-gray-200 flex items-center gap-2">
            <i class="fas fa-plus-circle text-xs"></i> Tambah Baru
        </button>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="text-[11px] font-bold text-gray-400 uppercase tracking-widest bg-gray-50/50">
                    <th class="py-4 px-6">ID</th>
                    <th class="py-4 px-6">Nama Kategori</th>
                    <th class="py-4 px-6 text-center">Tgl Terdaftar</th>
                    <th class="py-4 px-6 text-right">Tindakan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($categories as $cat)
                <tr class="group hover:bg-green-50/30 transition-colors duration-200">
                    <td class="py-4 px-6">
                        <span class="text-xs font-mono text-gray-400">#{{ $cat->id }}</span>
                    </td>
                    <td class="py-4 px-6">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg bg-gray-100 flex items-center justify-center text-gray-400 group-hover:bg-green-100 group-hover:text-green-600 transition-colors">
                                <i class="fas fa-tag text-[10px]"></i>
                            </div>
                            <span class="font-bold text-gray-700">{{ $cat->name }}</span>
                        </div>
                    </td>
                    <td class="py-4 px-6 text-center">
                        <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded-md">
                            {{ $cat->created_at ? $cat->created_at->format('d M Y') : '-' }}
                        </span>
                    </td>
                    <td class="py-4 px-6">
                        <div class="flex justify-end gap-2">
                            <button onclick="editCategory({{ $cat }})"
                                    class="w-8 h-8 flex items-center justify-center rounded-lg bg-blue-50 text-blue-500 hover:bg-blue-500 hover:text-white transition-all shadow-sm"
                                    title="Edit Kategori">
                                <i class="fas fa-edit text-xs"></i>
                            </button>

                            <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus kategori ini?')">
                                @csrf @method('DELETE')
                                <button type="submit"
                                        class="w-8 h-8 flex items-center justify-center rounded-lg bg-red-50 text-red-500 hover:bg-red-500 hover:text-white transition-all shadow-sm"
                                        title="Hapus Kategori">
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

<div id="categoryModal" class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm hidden flex items-center justify-center z-50 transition-all duration-300">
    <div class="bg-white rounded-3xl w-full max-w-md p-8 shadow-2xl transform transition-all">
        <div class="flex justify-between items-center mb-8">
            <h3 id="modalTitle" class="font-bold text-xl text-gray-800">Tambah Kategori</h3>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <form id="categoryForm" method="POST">
            @csrf
            <div id="methodField"></div>

            <div class="space-y-6">
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Nama Kategori</label>
                    <input type="text" name="name" id="inputName"
                           class="w-full bg-gray-50 border border-gray-100 rounded-2xl p-4 focus:ring-2 focus:ring-green-500 focus:bg-white outline-none transition-all placeholder-gray-300"
                           placeholder="Misal: Operasional Toko" required>
                </div>
            </div>

            <div class="mt-10 flex gap-3">
                <button type="button" onclick="closeModal()" class="flex-1 py-4 rounded-2xl text-gray-500 font-bold hover:bg-gray-50 transition-colors">Batal</button>
                <button type="submit" class="flex-1 bg-green-600 text-white rounded-2xl font-bold hover:bg-green-700 shadow-lg shadow-green-100 transition-all active:scale-95">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModal(mode) {
        const modal = document.getElementById('categoryModal');
        modal.classList.remove('hidden');
        if(mode === 'add') {
            document.getElementById('modalTitle').innerText = 'Tambah Kategori';
            document.getElementById('categoryForm').action = "{{ route('admin.categories.store') }}";
            document.getElementById('methodField').innerHTML = '';
            document.getElementById('categoryForm').reset();
        }
    }

    function editCategory(cat) {
        const modal = document.getElementById('categoryModal');
        modal.classList.remove('hidden');
        document.getElementById('modalTitle').innerText = 'Edit Kategori';

        let url = "{{ route('admin.categories.update', ':id') }}";
        url = url.replace(':id', cat.id);
        document.getElementById('categoryForm').action = url;
        document.getElementById('methodField').innerHTML = '<input type="hidden" name="_method" value="PUT">';
        document.getElementById('inputName').value = cat.name;
    }

    function closeModal() {
        document.getElementById('categoryModal').classList.add('hidden');
    }
</script>
@endsection
