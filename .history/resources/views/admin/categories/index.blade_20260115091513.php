@extends('layouts.admin')
@section('title', 'Master Kategori Biaya')

@section('content')
<div class="bg-white rounded-xl shadow-sm p-6">
    <div class="flex justify-between mb-6">
        <h3 class="font-bold text-gray-700 text-lg">Daftar Kategori Biaya</h3>
        <button onclick="openModal('add')" class="bg-green-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-green-700 transition shadow-md">
            + Tambah Kategori
        </button>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="text-sm text-gray-500 border-b">
                    <th class="py-3 px-2">ID</th>
                    <th class="py-3 px-2">Nama Kategori</th>
                    <th class="py-3 px-2 text-center">Dibuat Pada</th>
                    <th class="py-3 px-2 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-sm text-gray-700">
                @foreach($categories as $cat)
                <tr class="border-b hover:bg-gray-50 transition">
                    <td class="py-3 px-2 text-gray-400">#{{ $cat->id }}</td>
                    <td class="py-3 px-2 font-bold">{{ $cat->name }}</td>
                    <td class="py-3 px-2 text-center">
                        {{ $cat->created_at ? $cat->created_at->format('d/m/Y') : '-' }}
                    </td>
                    <td class="py-3 px-2 text-right space-x-3">
                        <button onclick="editCategory({{ $cat }})" class="text-blue-600 hover:underline">Edit</button>
                        <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus kategori ini?')">
                            @csrf @method('DELETE')
                            <button class="text-red-600 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div id="categoryModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50 transition-opacity">
    <div class="bg-white rounded-xl w-full max-w-md p-6 shadow-2xl">
        <h3 id="modalTitle" class="font-bold text-lg mb-6 text-gray-800">Tambah Kategori</h3>

        <form id="categoryForm" method="POST">
            @csrf
            <div id="methodField"></div>

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700">Nama Kategori</label>
                    <input type="text" name="name" id="inputName"
                           class="w-full border border-gray-200 rounded-lg p-3 mt-2 focus:ring-2 focus:ring-green-500 outline-none transition"
                           placeholder="Misal: Bahan Baku, Operasional" required>
                </div>
            </div>

            <div class="mt-8 flex justify-end gap-3">
                <button type="button" onclick="closeModal()" class="px-5 py-2.5 border rounded-lg text-gray-500 hover:bg-gray-50 font-medium">Batal</button>
                <button type="submit" class="px-5 py-2.5 bg-green-600 text-white rounded-lg hover:bg-green-700 font-bold shadow-lg">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModal(mode) {
        document.getElementById('categoryModal').classList.remove('hidden');
        if(mode === 'add') {
            document.getElementById('modalTitle').innerText = 'Tambah Kategori';
            document.getElementById('categoryForm').action = "{{ route('admin.categories.store') }}";
            document.getElementById('methodField').innerHTML = '';
            document.getElementById('categoryForm').reset();
        }
    }

    function editCategory(cat) {
        document.getElementById('categoryModal').classList.remove('hidden');
        document.getElementById('modalTitle').innerText = 'Edit Kategori';

        // Set URL update
        let url = "{{ route('admin.categories.update', ':id') }}";
        url = url.replace(':id', cat.id);
        document.getElementById('categoryForm').action = url;

        // Tambahkan Method PUT agar rute resource mengenali ini sebagai Update
        document.getElementById('methodField').innerHTML = '<input type="hidden" name="_method" value="PUT">';

        // Isi Value Nama
        document.getElementById('inputName').value = cat.name;
    }

    function closeModal() {
        document.getElementById('categoryModal').classList.add('hidden');
    }
</script>
@endsection
