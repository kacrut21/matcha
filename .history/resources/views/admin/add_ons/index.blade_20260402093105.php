@extends('layouts.admin')

@section('title', 'Manajemen Add-Ons')

@section('content')
@if(session('success'))
<div class="mb-5 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 rounded-r-xl shadow-sm animate-fade-in">
    <div class="flex items-center">
        <i class="fas fa-check-circle mr-3"></i>
        <span class="font-medium">{{ session('success') }}</span>
    </div>
</div>
@endif

@if($errors->any())
<div class="mb-5 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-r-xl shadow-sm">
    <div class="font-medium">Setup add-on belum valid.</div>
    <div class="text-sm mt-1">{{ $errors->first() }}</div>
</div>
@endif

<div class="mb-5 p-4 bg-blue-50 border border-blue-100 text-blue-800 rounded-2xl">
    <div class="font-bold text-sm mb-1">Panduan mapping stok</div>
    <div class="text-sm">Untuk `susu`, `matcha_base`, dan `sweetener`, pakai mode `Ganti bahan default` jika add-on itu menggantikan bahan dari resep dasar. Untuk `topping`, biasanya pakai mode `Tambah konsumsi`.</div>
</div>

<div class="bg-white rounded-2xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-100 overflow-hidden">
    <div class="px-4 md:px-6 py-5 border-b border-gray-50 flex flex-col md:flex-row justify-between items-start md:items-center gap-4 bg-white">
        <div>
            <h3 class="font-bold text-gray-800 text-lg">Daftar Tambahan (Add-Ons)</h3>
            <p class="text-xs text-gray-400 mt-1">Kelola topping, jenis susu, dan upgrade menu</p>
        </div>
        <button onclick="openModal('add')" class="w-full md:w-auto bg-gray-900 text-white px-5 py-3 md:py-2.5 rounded-xl text-sm font-bold hover:bg-gray-800 transition-all active:scale-95 shadow-lg flex justify-center items-center gap-2">
            <i class="fas fa-plus-circle text-xs"></i> Tambah Add-On
        </button>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="text-[11px] font-bold text-gray-400 uppercase tracking-widest bg-gray-50/50">
                    <th class="py-4 px-6">Nama Add-On</th>
                    <th class="py-4 px-6">Kategori</th>
                    <th class="py-4 px-6">Mapping Stok</th>
                    <th class="py-4 px-6">Harga Modal</th>
                    <th class="py-4 px-6">Harga Jual</th>
                    <th class="py-4 px-6 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($addons as $addon)
                <tr class="group hover:bg-green-50/30 transition-colors duration-200">
                    <td class="py-4 px-6 whitespace-nowrap font-bold text-gray-700">{{ $addon->name }}</td>
                    <td class="py-4 px-6 whitespace-nowrap">
                        <span class="px-3 py-1 bg-gray-100 text-gray-500 rounded-full text-[10px] font-bold uppercase">
                            {{ str_replace('_', ' ', $addon->category) }}
                        </span>
                    </td>
                    <td class="py-4 px-6 whitespace-nowrap text-sm text-gray-500">
                        @if($addon->ingredient_id)
                            <div class="font-bold text-gray-700">{{ $addon->inventory_mode === 'replace' ? 'Replace' : 'Add' }}</div>
                            <div>{{ $ingredients->firstWhere('id', $addon->ingredient_id)?->name ?? 'Bahan dihapus' }}
                                @if($addon->ingredient_amount)
                                    • {{ $addon->ingredient_amount }}
                                @endif
                            </div>
                        @else
                            <span class="text-gray-300">Belum dipetakan</span>
                        @endif
                    </td>
                    <td class="py-4 px-6 whitespace-nowrap font-bold text-red-500">
                        Rp {{ number_format($addon->cost_price, 0, ',','.') }}
                    </td>
                    <td class="py-4 px-6 whitespace-nowrap font-bold text-green-600">
                        {{ $addon->price == 0 ? 'FREE' : 'Rp '.number_format($addon->price, 0, ',','.') }}
                    </td>
                    <td class="py-4 px-6 whitespace-nowrap text-right">
                        <div class="flex justify-end gap-2">
                            <button type="button" data-addon='@json($addon)' onclick="editAddon(JSON.parse(this.dataset.addon))" class="w-8 h-8 flex items-center justify-center rounded-lg bg-blue-50 text-blue-500 hover:bg-blue-500 hover:text-white transition-all shadow-sm">
                                <i class="fas fa-edit text-xs"></i>
                            </button>
                            <form action="{{ route('admin.addons.destroy', $addon->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus add-on ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="w-8 h-8 flex items-center justify-center rounded-lg bg-red-50 text-red-500 hover:bg-red-500 hover:text-white transition-all shadow-sm">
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

<div id="addonModal" class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm hidden items-center justify-center z-50 p-4">
    <div class="bg-white rounded-3xl w-full max-w-md p-8 shadow-2xl overflow-y-auto max-h-[90vh]">
        <div class="flex justify-between items-center mb-8">
            <h3 id="modalTitle" class="font-bold text-xl text-gray-800">Tambah Add-On</h3>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <form id="addonForm" method="POST">
            @csrf
            <div id="methodField"></div>
            <div class="space-y-5">
                <div>
                    <label class="block text-[11px] font-bold text-gray-400 uppercase mb-2">Nama Tambahan</label>
                    <input type="text" name="name" id="inputName" class="w-full bg-gray-50 border border-gray-100 rounded-2xl p-4 focus:ring-2 focus:ring-green-500 outline-none" required>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-gray-400 uppercase mb-2">Kategori</label>
                    <select name="category" id="inputCategory" class="w-full bg-gray-50 border border-gray-100 rounded-2xl p-4 focus:ring-2 focus:ring-green-500 outline-none">
                        <option value="topping">Topping (Cookies, dll)</option>
                        <option value="susu">Pilihan Susu (Oatmilk, dll)</option>
                        <option value="matcha_base">Base Matcha (Ceremonial, dll)</option>
                        <option value="sweetener">Pemanis (Simple Syrup, dll)</option>
                    </select>
                    <p class="text-[11px] text-gray-400 mt-2" id="categoryHint">Kategori ini akan menentukan rekomendasi mode stok.</p>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[11px] font-bold text-gray-400 uppercase mb-2">Harga Jual (Rp)</label>
                        <input type="number" name="price" id="inputPrice" class="w-full bg-gray-50 border border-gray-100 rounded-2xl p-4 focus:ring-2 focus:ring-green-500 outline-none" required>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-gray-400 uppercase mb-2">Harga Modal (Rp)</label>
                        <input type="number" name="cost_price" id="inputCostPrice" class="w-full bg-gray-50 border border-gray-100 rounded-2xl p-4 focus:ring-2 focus:ring-green-500 outline-none" placeholder="0" required>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[11px] font-bold text-gray-400 uppercase mb-2">Mode Stok</label>
                        <select name="inventory_mode" id="inputInventoryMode" class="w-full bg-gray-50 border border-gray-100 rounded-2xl p-4 focus:ring-2 focus:ring-green-500 outline-none">
                            <option value="add">Tambah konsumsi</option>
                            <option value="replace">Ganti bahan default</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-gray-400 uppercase mb-2">Jumlah Bahan / Cup</label>
                        <input type="number" name="ingredient_amount" id="inputIngredientAmount" class="w-full bg-gray-50 border border-gray-100 rounded-2xl p-4 focus:ring-2 focus:ring-green-500 outline-none" placeholder="Kosong = ikut resep default">
                    </div>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-gray-400 uppercase mb-2">Bahan yang Dipotong</label>
                    <select name="ingredient_id" id="inputIngredientId" class="w-full bg-gray-50 border border-gray-100 rounded-2xl p-4 focus:ring-2 focus:ring-green-500 outline-none">
                        <option value="">-- Tidak terhubung ke stok --</option>
                        @foreach($ingredients as $ingredient)
                            <option value="{{ $ingredient->id }}">{{ $ingredient->name }} ({{ $ingredient->unit }})</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="mt-10 flex gap-3">
                <button type="button" onclick="closeModal()" class="flex-1 py-4 text-gray-500 font-bold hover:bg-gray-50 rounded-2xl">Batal</button>
                <button type="submit" class="flex-1 bg-green-600 text-white py-4 rounded-2xl font-bold shadow-lg shadow-green-100 active:scale-95">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function syncInventoryModeWithCategory() {
        const category = document.getElementById('inputCategory').value;
        const inventoryMode = document.getElementById('inputInventoryMode');
        const categoryHint = document.getElementById('categoryHint');

        if (category === 'topping') {
            inventoryMode.value = 'add';
            categoryHint.innerText = 'Topping biasanya menambah konsumsi bahan di luar resep dasar.';
            return;
        }

        inventoryMode.value = 'replace';
        categoryHint.innerText = 'Kategori ini biasanya mengganti bahan default dari resep dasar.';
    }

    function openModal(mode) {
        document.getElementById('addonModal').classList.remove('hidden');
        document.getElementById('addonModal').classList.add('flex');
        if (mode === 'add') {
            document.getElementById('modalTitle').innerText = 'Tambah Add-On';
            document.getElementById('addonForm').action = "{{ route('admin.addons.store') }}";
            document.getElementById('methodField').innerHTML = '';
            document.getElementById('addonForm').reset();
            syncInventoryModeWithCategory();
        }
    }
    function editAddon(addon) {
        openModal('edit');
        document.getElementById('modalTitle').innerText = 'Edit Add-On';
        let url = "{{ route('admin.addons.update', ':id') }}".replace(':id', addon.id);
        document.getElementById('addonForm').action = url;
        document.getElementById('methodField').innerHTML = '<input type="hidden" name="_method" value="PUT">';
        document.getElementById('inputName').value = addon.name;
        document.getElementById('inputCategory').value = addon.category;
        document.getElementById('inputPrice').value = addon.price;
        document.getElementById('inputCostPrice').value = addon.cost_price;
        document.getElementById('inputInventoryMode').value = addon.inventory_mode ?? 'add';
        document.getElementById('inputIngredientId').value = addon.ingredient_id ?? '';
        document.getElementById('inputIngredientAmount').value = addon.ingredient_amount ?? '';
        syncInventoryModeWithCategory();
    }
    function closeModal() {
        document.getElementById('addonModal').classList.add('hidden');
        document.getElementById('addonModal').classList.remove('flex');
    }

    document.getElementById('inputCategory').addEventListener('change', syncInventoryModeWithCategory);
</script>
@endsection
