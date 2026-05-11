@extends('layouts.app') @section('content')
<div class="p-4 mb-20">
    <h2 class="text-xl font-bold mb-4 text-gray-800">Input Order Shopee</h2>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-4 text-sm font-bold">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('shopee.store') }}" method="POST" class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        @csrf

        <div class="mb-4">
            <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Pilih Menu Matcha</label>
            <select name="menu_item_id" class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-green-500" required>
                <option value="">-- Pilih Menu --</option>
                @foreach($menuItems as $menu)
                    <option value="{{ $menu->id }}">{{ $menu->name }} (Rp {{ number_format($menu->price, 0, ',', '.') }})</option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Jumlah (Qty)</label>
            <input type="number" name="quantity" value="1" min="1" class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl text-sm" required>
        </div>

        <hr class="my-6 border-dashed">

        <div class="mb-4">
            <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Total di Aplikasi Shopee (Gross)</label>
            <input type="number" name="gross_amount" placeholder="Contoh: 45000" class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-bold" required>
            <p class="text-[10px] text-gray-400 mt-1 italic">*Sesuai yang dibayar pelanggan di aplikasi</p>
        </div>

        <div class="mb-6">
            <label class="block text-xs font-bold text-gray-500 uppercase mb-2 text-red-500">Potongan Shopee (Biaya Admin)</label>
            <input type="number" name="platform_fee" placeholder="Contoh: 4000" class="w-full p-3 bg-gray-50 border border-red-100 rounded-xl text-sm text-red-600 font-bold" required>
        </div>

        <button type="submit" class="w-full bg-orange-500 hover:bg-orange-600 text-white font-bold py-4 rounded-xl shadow-lg transition-all flex items-center justify-center gap-2">
            <i class="fas fa-save"></i> SIMPAN & POTONG STOK
        </button>
    </form>
</div>
@endsection
