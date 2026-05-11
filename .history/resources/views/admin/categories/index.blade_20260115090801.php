@extends('layouts.admin')

@section('title', 'Master Kategori Biaya')

@section('content')
@if(session('success'))
    <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-xl border border-green-200">
        <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-xl border border-red-200">
        <i class="fas fa-exclamation-circle mr-2"></i> {{ session('error') }}
    </div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

    <div class="lg:col-span-1">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 sticky top-24">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-10 h-10 bg-green-50 text-green-600 rounded-lg flex items-center justify-center">
                    <i class="fas fa-plus"></i>
                </div>
                <h3 class="font-bold text-gray-800 text-lg">Tambah Kategori</h3>
            </div>

            <form action="{{ route('admin.categories.store') }}" method="POST">
                @csrf
                <div class="mb-5">
                    <label class="block text-sm font-semibold text-gray-600 mb-2">Nama Kategori</label>
                    <input type="text" name="name"
                           placeholder="Misal: Bahan Baku, Gaji, Listrik"
                           class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent outline-none transition-all"
                           required>
                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="w-full bg-gray-900 text-white py-4 rounded-xl font-bold hover:bg-gray-800 active:scale-95 transition-all shadow-lg">
                    Simpan Kategori
                </button>
            </form>
        </div>
    </div>

    <div class="lg:col-span-2">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 min-h-[400px]">
            <div class="flex justify-between items-center mb-6">
                <h3 class="font-bold text-gray-800 text-lg">Daftar Kategori Terdaftar</h3>
                <span class="text-xs font-medium text-gray-400 bg-gray-50 px-3 py-1 rounded-full border">
                    Total: {{ $categories->count() }} Kategori
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-xs font-bold text-gray-400 uppercase tracking-wider border-b">
                            <th class="pb-4 px-2">Nama Kategori</th>
                            <th class="pb-4 px-2 text-center">Dibuat Pada</th>
                            <th class="pb-4 px-2 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm text-gray-600">
                        @forelse($categories as $cat)
                        <tr class="border-b last:border-0 hover:bg-gray-50/50 transition-colors group">
                            <td class="py-4 px-2">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 bg-gray-100 text-gray-400 rounded-full flex items-center justify-center text-xs group-hover:bg-green-100 group-hover:text-green-600 transition-colors">
                                        <i class="fas fa-tag"></i>
                                    </div>
                                    <span class="font-bold text-gray-800">{{ $cat->name }}</span>
                                </div>
                            </td>
                            <td class="py-4 px-2 text-center text-gray-400">
                                {{ $cat->created_at ? $cat->created_at->format('d/m/Y') : '-' }}
                            </td>
                            <td class="py-4 px-2 text-right">
                                <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST" onsubmit="return confirm('Hapus kategori ini? Data yang terkait mungkin akan terpengaruh.')">
                                    @csrf @method('DELETE')
                                    <button class="w-9 h-9 flex items-center justify-center rounded-lg bg-red-50 text-red-500 hover:bg-red-500 hover:text-white transition-all shadow-sm">
                                        <i class="fas fa-trash-alt text-xs"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="py-20 text-center">
                                <div class="flex flex-col items-center">
                                    <i class="fas fa-tags text-4xl text-gray-100 mb-3"></i>
                                    <p class="text-gray-400">Belum ada kategori ditambahkan.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection
