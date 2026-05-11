@extends('layouts.app')

@section('content')
<div class="bg-white px-4 py-3 shadow-sm sticky top-0 z-30 border-b border-gray-100">
    <div class="flex justify-between items-center mb-2">
        <div>
            <h1 class="text-xl font-bold text-gray-800">Input Order Shopee</h1>
            <p class="text-xs text-gray-400">Untuk Laporan Penjualan Online</p>
        </div>
    </div>
</div>
<div class="p-4 mb-20" x-data="shopeeOrder()">
    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded-xl mb-4 text-sm font-bold shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-50 text-red-700 p-4 rounded-2xl mb-4 border border-red-100 shadow-sm">
            <p class="text-sm font-bold mb-2">Data order belum valid.</p>
            <ul class="text-sm space-y-1 list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('shopee.store') }}" method="POST" class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
        @csrf

        <div class="mb-6">
            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-2">Nama Pembeli / No. Order</label>
            <input type="text" name="pembeli" placeholder="Contoh: Shopee - Kak Anton" class="w-full p-3 bg-gray-50 border border-gray-100 rounded-xl text-sm focus:ring-2 focus:ring-orange-500 outline-none" required>
        </div>

        <div class="mb-6">
            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-2">Item yang Terjual</label>
            <template x-for="(item, index) in items" :key="index">
                <div class="flex gap-2 mb-3 items-center">
                    <div class="flex-1">
                        <select :name="`items[${index}][menu_item_id]`" class="w-full p-3 bg-gray-50 border border-gray-100 rounded-xl text-sm outline-none" required>
                            <option value="">-- Pilih Menu --</option>
                            @foreach($menuItems as $menu)
                                <option value="{{ $menu->id }}">{{ $menu->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="w-20">
                        <input type="number" :name="`items[${index}][quantity]`" placeholder="Qty" class="w-full p-3 bg-gray-50 border border-gray-100 rounded-xl text-sm text-center outline-none" required min="1">
                    </div>
                    <button type="button" @click="removeItem(index)" class="text-red-400 p-2" x-show="items.length > 1">
                        <i class="fas fa-times-circle"></i>
                    </button>
                </div>
            </template>
            <button type="button" @click="addItem()" class="mt-1 text-[11px] font-bold text-green-600 flex items-center gap-1 hover:underline">
                <i class="fas fa-plus"></i> TAMBAH MENU LAIN
            </button>
        </div>

        <hr class="my-6 border-dashed border-gray-200">

        <div class="grid grid-cols-2 gap-4 mb-6">
            <div>
                <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2 text-blue-600">Subtotal Aplikasi</label>
                <input type="number" x-model="gross" name="gross_amount" placeholder="19000" class="w-full p-3 bg-blue-50 border border-blue-50 rounded-xl text-sm font-bold outline-none text-blue-700" required>
            </div>
            <div>
                <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2 text-green-600">Diterima (Net)</label>
                <input type="number" x-model="net" name="net_received" placeholder="10758" class="w-full p-3 bg-green-50 border border-green-50 rounded-xl text-sm font-bold outline-none text-green-700" required>
            </div>
        </div>

        <div class="bg-gray-50 p-3 rounded-xl mb-6 border border-gray-100 flex justify-between items-center">
            <span class="text-[10px] font-bold text-gray-400 uppercase">Potongan Otomatis:</span>
            <span class="text-sm font-bold text-red-500" x-text="new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(gross - net)"></span>
        </div>

        <button type="submit" class="w-full bg-orange-500 hover:bg-orange-600 text-white font-bold py-4 rounded-2xl shadow-lg shadow-orange-200 transition-all flex items-center justify-center gap-2">
            <i class="fas fa-check-circle"></i> SIMPAN ORDER ONLINE
        </button>
    </form>
</div>

<script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
<script>
    function shopeeOrder() {
        return {
            items: [{ menu_item_id: '', quantity: 1 }],
            gross: 0,
            net: 0,
            addItem() {
                this.items.push({ menu_item_id: '', quantity: 1 });
            },
            removeItem(index) {
                this.items.splice(index, 1);
            }
        }
    }
</script>
@endsection
