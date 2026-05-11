@extends('layouts.admin')

@section('title', 'Manajemen Stok Bahan')

@section('content')
<div class="bg-white rounded-2xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-100 overflow-hidden">
    <div class="px-4 md:px-6 py-5 border-b border-gray-50 flex flex-col md:flex-row justify-between items-start md:items-center gap-4 bg-white">
        <div>
            <h3 class="font-bold text-gray-800 text-lg">Stok Bahan Baku</h3>
            <p class="text-xs text-gray-400 mt-1">Pantau ketersediaan bahan produksi MatchaBoy</p>
        </div>
        @if(auth()->user()?->isExecutive())
            <button onclick="openModal('add')" class="w-full md:w-auto bg-gray-900 text-white px-5 py-3 md:py-2.5 rounded-xl text-sm font-bold hover:bg-gray-800 transition-all active:scale-95 shadow-lg flex justify-center items-center gap-2">
                <i class="fas fa-plus-circle text-xs"></i> Tambah Bahan
            </button>
        @else
            <span class="px-4 py-2.5 rounded-xl bg-amber-50 text-amber-700 text-xs font-bold uppercase tracking-wider">Mode Lihat Saja</span>
        @endif
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="text-[11px] font-bold text-gray-400 uppercase tracking-widest bg-gray-50/50">
                    <th class="py-4 px-6 whitespace-nowrap">Nama Bahan</th>
                    <th class="py-4 px-6 whitespace-nowrap">Kategori Stok</th>
                    <th class="py-4 px-6 whitespace-nowrap">Stok Saat Ini</th>
                    <th class="py-4 px-6 whitespace-nowrap">Satuan</th>
                    <th class="py-4 px-6 whitespace-nowraptext-center">Status</th>
                    <th class="py-4 px-6 whitespace-nowrap text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($ingredients as $item)
                <tr class="group hover:bg-green-50/30 transition-colors">
                    <td class="py-4 px-6 font-bold text-gray-700 whitespace-nowrap">{{ $item->name }}</td>
                    <td class="py-4 px-6 text-gray-500 text-sm whitespace-nowrap uppercase">{{ str_replace('_', ' ', $item->inventory_category ?? 'other') }}</td>
                    <td class="py-4 px-6 whitespace-nowrap">
                        <span class="text-lg font-mono {{ $item->stock <= $item->min_stock ? 'text-red-600 font-bold' : 'text-gray-700' }}">
                            {{ $item->stock }}
                        </span>
                    </td>
                    <td class="py-4 px-6 text-gray-400 text-sm whitespace-nowrap">{{ $item->unit }}</td>
                    <td class="py-4 px-6 text-center whitespace-nowrap">
                        @if($item->stock <= $item->min_stock)
                            <span class="px-3 py-1 bg-red-100 text-red-600 rounded-full text-[10px] font-bold">STOK MENIPIS</span>
                        @else
                            <span class="px-3 py-1 bg-green-100 text-green-600 rounded-full text-[10px] font-bold">AMAN</span>
                        @endif
                    </td>
                    <td class="py-4 px-6 text-right space-x-2 whitespace-nowrap">
                        @if(auth()->user()?->isExecutive())
                            <button type="button" data-ingredient='@json($item)' onclick="editIngredient(JSON.parse(this.dataset.ingredient))" class="w-8 h-8 rounded-lg bg-blue-50 text-blue-500 hover:bg-blue-500 hover:text-white transition-all"><i class="fas fa-edit text-xs"></i></button>
                            <form action="{{ route('admin.ingredients.destroy', $item->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus bahan ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="w-8 h-8 rounded-lg bg-red-50 text-red-500 hover:bg-red-500 hover:text-white transition-all"><i class="fas fa-trash-alt text-xs"></i></button>
                            </form>
                        @else
                            <span class="text-xs text-gray-300">Read only</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@if(auth()->user()?->isExecutive())
    <div id="ingredientModal" class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm hidden items-center justify-center z-50 transition-all">
        <div class="bg-white rounded-3xl w-full max-w-md p-8 shadow-2xl">
            <h3 id="modalTitle" class="font-bold text-xl text-gray-800 mb-6">Tambah Bahan</h3>
            <form id="ingredientForm" method="POST">
                @csrf
                <div id="methodField"></div>
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Nama Bahan</label>
                        <input type="text" name="name" id="inputName" class="w-full bg-gray-50 border border-gray-100 rounded-2xl p-4 outline-none" placeholder="Misal: Susu UHT" required>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Stok Awal</label>
                            <input type="number" name="stock" id="inputStock" class="w-full bg-gray-50 border border-gray-100 rounded-2xl p-4 outline-none" required>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Satuan</label>
                            <select name="unit" id="inputUnit" class="w-full bg-gray-50 border border-gray-100 rounded-2xl p-4 outline-none">
                                <option value="Gram">Gram</option>
                                <option value="Liter">Liter</option>
                                <option value="Pcs">Pcs</option>
                                <option value="Botol">Botol</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Kategori Stok</label>
                        <select name="inventory_category" id="inputInventoryCategory" class="w-full bg-gray-50 border border-gray-100 rounded-2xl p-4 outline-none">
                            <option value="other">Lainnya / resep dasar</option>
                            <option value="susu">Susu</option>
                            <option value="matcha_base">Matcha Base</option>
                            <option value="sweetener">Pemanis</option>
                            <option value="topping">Topping</option>
                            <option value="cup">Cup / kemasan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Min. Stok (Peringatan)</label>
                        <input type="number" name="min_stock" id="inputMinStock" class="w-full bg-gray-50 border border-gray-100 rounded-2xl p-4 outline-none" required>
                    </div>
                </div>
                <div class="mt-8 flex gap-3">
                    <button type="button" onclick="closeModal()" class="flex-1 py-4 text-gray-500 font-bold hover:bg-gray-50 rounded-2xl">Batal</button>
                    <button type="submit" class="flex-1 bg-green-600 text-white rounded-2xl font-bold hover:bg-green-700 shadow-lg active:scale-95">Simpan</button>
                </div>
            </form>
        </div>
    </div>
@endif

<script>
    function openModal(mode) {
        document.getElementById('ingredientModal').classList.remove('hidden');
        document.getElementById('ingredientModal').classList.add('flex');
        if(mode === 'add') {
            document.getElementById('modalTitle').innerText = 'Tambah Bahan';
            document.getElementById('ingredientForm').action = "{{ route('admin.ingredients.store') }}";
            document.getElementById('methodField').innerHTML = '';
            document.getElementById('ingredientForm').reset();
        }
    }

    function editIngredient(item) {
        document.getElementById('ingredientModal').classList.remove('hidden');
        document.getElementById('ingredientModal').classList.add('flex');
        document.getElementById('modalTitle').innerText = 'Edit Stok';
        let url = "{{ route('admin.ingredients.update', ':id') }}";
        document.getElementById('ingredientForm').action = url.replace(':id', item.id);
        document.getElementById('methodField').innerHTML = '<input type="hidden" name="_method" value="PUT">';
        document.getElementById('inputName').value = item.name;
        document.getElementById('inputStock').value = item.stock;
        document.getElementById('inputUnit').value = item.unit;
        document.getElementById('inputInventoryCategory').value = item.inventory_category ?? 'other';
        document.getElementById('inputMinStock').value = item.min_stock;
    }

    function closeModal() {
        document.getElementById('ingredientModal').classList.add('hidden');
        document.getElementById('ingredientModal').classList.remove('flex');
    }
</script>
@endsection
