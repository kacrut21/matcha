@extends('layouts.admin')
@section('title', 'Manajemen Menu')

@section('content')
<div class="bg-white rounded-xl shadow-sm p-6">
    <div class="flex justify-between mb-6">
        <h3 class="font-bold text-gray-700">Daftar Menu</h3>
        <button onclick="openModal('add')" class="bg-green-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-green-700">
            + Tambah Menu
        </button>
    </div>

    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="text-sm text-gray-500 border-b">
                <th class="py-3">Gambar</th>
                <th class="py-3">Nama</th>
                <th class="py-3">Harga Jual</th>
                <th class="py-3">HPP</th>
                <th class="py-3">Status</th>
                <th class="py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="text-sm text-gray-700">
            @foreach($menus as $menu)
            <tr class="border-b hover:bg-gray-50">
                <td class="py-3">
                    @if($menu->gambar)
                        <img src="{{ asset('storage/menu/'.$menu->gambar) }}" class="w-10 h-10 rounded object-cover">
                    @else
                        <div class="w-10 h-10 bg-gray-200 rounded flex items-center justify-center text-xs">No img</div>
                    @endif
                </td>
                <td class="py-3 font-bold">{{ $menu->name }}</td>
                <td class="py-3">Rp {{ number_format($menu->selling_price, 0, ',','.') }}</td>
                <td class="py-3 text-gray-500">Rp {{ number_format($menu->cost_price, 0, ',','.') }}</td>
                <td class="py-3">
                    <span class="px-2 py-1 rounded text-xs font-bold {{ $menu->is_active ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600' }}">
                        {{ $menu->is_active ? 'Aktif' : 'Non-Aktif' }}
                    </span>
                </td>
                <td class="py-3 text-right space-x-2">
                    <button onclick="editMenu({{ $menu }})" class="text-blue-600 hover:underline">Edit</button>
                    <form action="{{ route('admin.menus.destroy', $menu->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus menu ini?')">
                        @csrf @method('DELETE')
                        <button class="text-red-600 hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div id="menuModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">
    <div class="bg-white rounded-xl w-full max-w-lg p-6">
        <h3 id="modalTitle" class="font-bold text-lg mb-4">Tambah Menu</h3>

        <form id="menuForm" method="POST" enctype="multipart/form-data">
            @csrf
            <div id="methodField"></div> <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Nama Menu</label>
                    <input type="text" name="name" id="inputName" class="w-full border rounded-lg p-2 mt-1" required>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Harga Jual</label>
                        <input type="number" name="selling_price" id="inputSelling" class="w-full border rounded-lg p-2 mt-1" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">HPP (Modal)</label>
                        <input type="number" name="cost_price" id="inputCost" class="w-full border rounded-lg p-2 mt-1" required>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Urutan</label>
                    <input type="number" name="urut" id="inputUrut" class="w-full border rounded-lg p-2 mt-1" value="0">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Gambar</label>
                    <input type="file" name="gambar" class="w-full border rounded-lg p-2 mt-1 text-sm">
                </div>
                <div class="flex items-center gap-2">
                    <input type="checkbox" name="is_active" id="inputActive" value="1" checked class="w-4 h-4 text-green-600 rounded">
                    <label for="inputActive" class="text-sm font-medium text-gray-700">Menu Aktif (Tampil di Kasir)</label>
                </div>
            </div>

            <div class="mt-6 flex justify-end gap-3">
                <button type="button" onclick="closeModal()" class="px-4 py-2 border rounded-lg text-gray-600 hover:bg-gray-50">Batal</button>
                <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModal(mode) {
        document.getElementById('menuModal').classList.remove('hidden');
        if(mode === 'add') {
            document.getElementById('modalTitle').innerText = 'Tambah Menu';
            document.getElementById('menuForm').action = "{{ route('admin.menus.store') }}";
            document.getElementById('methodField').innerHTML = '';
            document.getElementById('menuForm').reset();
        }
    }

    function editMenu(menu) {
        document.getElementById('menuModal').classList.remove('hidden');
        document.getElementById('modalTitle').innerText = 'Edit Menu';
        // Set URL update (butuh ID)
        let url = "{{ route('admin.menus.update', ':id') }}";
        url = url.replace(':id', menu.id);
        document.getElementById('menuForm').action = url;

        // Tambahkan Method PUT
        document.getElementById('methodField').innerHTML = '<input type="hidden" name="_method" value="PUT">';

        // Isi Value
        document.getElementById('inputName').value = menu.name;
        document.getElementById('inputSelling').value = menu.selling_price;
        document.getElementById('inputCost').value = menu.cost_price;
        document.getElementById('inputUrut').value = menu.urut;
        document.getElementById('inputActive').checked = menu.is_active == 1;
    }

    function closeModal() {
        document.getElementById('menuModal').classList.add('hidden');
    }
</script>
@endsection
