@extends('layouts.admin')
@section('title', 'Atur Resep: ' . $menu->name)

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.menus.index') }}" class="text-gray-400 hover:text-gray-600 flex items-center gap-2 text-sm">
        <i class="fas fa-arrow-left"></i> Kembali ke Manajemen Menu
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="lg:col-span-1">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <h3 class="font-bold text-gray-800 mb-6">Tambah Bahan ke Resep</h3>
            <form action="{{ route('admin.menus.recipe.store', $menu->id) }}" method="POST">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Pilih Bahan Baku</label>
                        <select name="ingredient_id" class="w-full bg-gray-50 border border-gray-100 rounded-xl p-3 outline-none focus:ring-2 focus:ring-green-500" required>
                            <option value="">-- Pilih Bahan --</option>
                            @foreach($ingredients as $ing)
                                <option value="{{ $ing->id }}">{{ $ing->name }} ({{ $ing->unit }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Jumlah (Takaran)</label>
                        <input type="number" name="amount" class="w-full bg-gray-50 border border-gray-100 rounded-xl p-3 outline-none focus:ring-2 focus:ring-green-500" placeholder="Misal: 20" required>
                    </div>
                    <button type="submit" class="w-full bg-gray-900 text-white py-4 rounded-xl font-bold hover:bg-gray-800 transition shadow-lg">
                        Tambahkan ke Resep
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="lg:col-span-2">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <h3 class="font-bold text-gray-800 mb-6 text-lg">Resep untuk: {{ $menu->name }}</h3>
            <table class="w-full text-left">
                <thead>
                    <tr class="text-[11px] font-bold text-gray-400 uppercase tracking-widest border-b">
                        <th class="pb-4">Nama Bahan</th>
                        <th class="pb-4">Takaran</th>
                        <th class="pb-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($recipes as $recipe)
                    <tr>
                        <td class="py-4 font-bold text-gray-700">{{ $recipe->name }}</td>
                        <td class="py-4 text-gray-600">{{ $recipe->amount }} {{ $recipe->unit }}</td>
                        <td class="py-4 text-right">
                            <form action="{{ route('admin.recipe.destroy', $recipe->id) }}" method="POST" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-400 hover:text-red-600 transition">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="py-10 text-center text-gray-400 italic">Resep belum diatur.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
