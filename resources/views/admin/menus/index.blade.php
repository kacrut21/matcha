@extends('layouts.admin')

@section('title', 'Manajemen Menu')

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
    <div class="px-4 md:px-6 py-5 border-b border-gray-50 flex flex-col md:flex-row justify-between items-start md:items-center gap-4 bg-white">
        <div>
            <h3 class="font-bold text-gray-800 text-lg">Daftar Menu Matcha</h3>
            <p class="text-xs text-gray-400 mt-1">Kelola produk, harga, dan ketersediaan menu</p>
        </div>
        <button onclick="openModal('add')" class="w-full md:w-auto bg-gray-900 text-white px-5 py-3 md:py-2.5 rounded-xl text-sm font-bold hover:bg-gray-800 transition-all active:scale-95 shadow-lg flex justify-center items-center gap-2">
            <i class="fas fa-plus-circle text-xs"></i> Tambah Menu
        </button>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="text-[11px] font-bold text-gray-400 uppercase tracking-widest bg-gray-50/50">
                    <th class="py-4 px-6 text-center whitespace-nowrap">Gambar</th>
                    <th class="py-4 px-6 whitespace-nowrap">Nama Menu</th>
                    <th class="py-4 px-6 whitespace-nowrap">Harga Jual</th>
                    <th class="py-4 px-6 text-gray-300 whitespace-nowrap">HPP</th>
                    <th class="py-4 px-6 text-center whitespace-nowrap">Status</th>
                    <th class="py-4 px-6 text-right whitespace-nowrap">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($menus as $menu)
                <tr class="group hover:bg-green-50/30 transition-colors duration-200">
                    <td class="py-4 px-6 whitespace-nowrap">
                        <div class="flex justify-center">
                            @if($menu->gambar)
                            <img src="{{ asset('storage/menu/'.$menu->gambar) }}" class="w-12 h-12 rounded-xl object-cover shadow-sm border border-gray-100">
                            @else
                            <div class="w-12 h-12 bg-gray-100 rounded-xl flex items-center justify-center text-[10px] text-gray-400 border border-dashed border-gray-200">
                                <i class="fas fa-image mb-1"></i>
                            </div>
                            @endif
                        </div>
                    </td>
                    <td class="py-4 px-6 whitespace-nowrap">
                        <span class="font-bold text-gray-700 block">{{ $menu->name }}</span>
                        <span class="text-[10px] text-gray-400 italic">Urutan: {{ $menu->urut }}</span>
                    </td>
                    <td class="py-4 px-6 whitespace-nowrap">
                        <span class="font-bold text-green-600">Rp {{ number_format($menu->selling_price, 0, ',','.') }}</span>
                    </td>
                    <td class="py-4 px-6 whitespace-nowrap">
                        <span class="text-sm text-gray-400 font-medium">Rp {{ number_format($menu->cost_price, 0, ',','.') }}</span>
                    </td>
                    <td class="py-4 px-6 text-center whitespace-nowrap">
                        <span class="px-3 py-1 rounded-full text-[10px] font-bold tracking-wide {{ $menu->is_active ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600' }}">
                            {{ $menu->is_active ? 'AKTIF' : 'NON-AKTIF' }}
                        </span>
                    </td>
                    <td class="py-4 px-6 whitespace-nowrap">
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('admin.menus.recipe', $menu->id) }}"
                                class="w-8 h-8 flex items-center justify-center rounded-lg bg-amber-50 text-amber-600 hover:bg-amber-500 hover:text-white transition-all shadow-sm"
                                title="Atur Resep Bahan">
                                <i class="fas fa-mortar-pestle text-xs"></i>
                            </a>
                            <button onclick="editMenu({{ $menu }})"
                                class="w-8 h-8 flex items-center justify-center rounded-lg bg-blue-50 text-blue-500 hover:bg-blue-500 hover:text-white transition-all shadow-sm"
                                title="Edit Menu">
                                <i class="fas fa-edit text-xs"></i>
                            </button>

                            <form action="{{ route('admin.menus.destroy', $menu->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus menu ini?')">
                                @csrf @method('DELETE')
                                <button type="submit"
                                    class="w-8 h-8 flex items-center justify-center rounded-lg bg-red-50 text-red-500 hover:bg-red-500 hover:text-white transition-all shadow-sm"
                                    title="Hapus Menu">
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

<div id="menuModal" class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm hidden flex items-center justify-center z-50 transition-all duration-300">
    <div class="bg-white rounded-3xl w-full max-w-lg p-8 shadow-2xl overflow-y-auto max-h-[90vh]">
        <div class="flex justify-between items-center mb-8">
            <h3 id="modalTitle" class="font-bold text-xl text-gray-800">Tambah Menu</h3>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <form id="menuForm" method="POST" enctype="multipart/form-data">
            @csrf
            <div id="methodField"></div>

            <div class="space-y-5">
                <div>
                    <label class="block text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-2">Nama Menu</label>
                    <input type="text" name="name" id="inputName" class="w-full bg-gray-50 border border-gray-100 rounded-2xl p-4 focus:ring-2 focus:ring-green-500 focus:bg-white outline-none transition-all placeholder-gray-300" placeholder="Misal: Matcha Cloud Cream" required>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-2">Harga Jual (Rp)</label>
                        <input type="number" name="selling_price" id="inputSelling" class="w-full bg-gray-50 border border-gray-100 rounded-2xl p-4 focus:ring-2 focus:ring-green-500 focus:bg-white outline-none transition-all" required>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-2">HPP / Modal (Rp)</label>
                        <input type="number" name="cost_price" id="inputCost" class="w-full bg-gray-50 border border-gray-100 rounded-2xl p-4 focus:ring-2 focus:ring-green-500 focus:bg-white outline-none transition-all" required>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 border-t border-gray-50 pt-5">
                    <div>
                        <label class="block text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-2">Urutan Tampil</label>
                        <input type="number" name="urut" id="inputUrut" class="w-full bg-gray-50 border border-gray-100 rounded-2xl p-4 focus:ring-2 focus:ring-green-500 focus:bg-white outline-none transition-all" value="0">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-2">Upload Foto</label>
                        <input type="file" name="gambar" class="text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-green-50 file:text-green-700 hover:file:bg-green-100">
                    </div>
                </div>

                <div class="bg-gray-50 p-4 rounded-2xl flex items-center gap-3">
                    <input type="checkbox" name="is_active" id="inputActive" value="1" checked class="w-5 h-5 text-green-600 rounded-lg border-gray-300 focus:ring-green-500">
                    <label for="inputActive" class="text-sm font-bold text-gray-700">Aktifkan Menu (Muncul di Kasir)</label>
                </div>
            </div>

            <div class="mt-10 flex gap-3">
                <button type="button" onclick="closeModal()" class="flex-1 py-4 rounded-2xl text-gray-500 font-bold hover:bg-gray-50 transition-colors">Batal</button>
                <button type="submit" class="flex-1 bg-green-600 text-white rounded-2xl font-bold hover:bg-green-700 shadow-lg shadow-green-100 transition-all active:scale-95">Simpan Menu</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModal(mode) {
        const modal = document.getElementById('menuModal');
        modal.classList.remove('hidden');
        if (mode === 'add') {
            document.getElementById('modalTitle').innerText = 'Tambah Menu';
            document.getElementById('menuForm').action = "{{ route('admin.menus.store') }}";
            document.getElementById('methodField').innerHTML = '';
            document.getElementById('menuForm').reset();
        }
    }

    function editMenu(menu) {
        const modal = document.getElementById('menuModal');
        modal.classList.remove('hidden');
        document.getElementById('modalTitle').innerText = 'Edit Menu';

        let url = "{{ route('admin.menus.update', ':id') }}";
        url = url.replace(':id', menu.id);
        document.getElementById('menuForm').action = url;

        document.getElementById('methodField').innerHTML = '<input type="hidden" name="_method" value="PUT">';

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
