@extends('layouts.app')

@section('content')
<div class="bg-white px-4 py-3 shadow-sm sticky top-0 z-30 border-b border-gray-100">
    <div class="flex justify-between items-center">
        <h1 class="text-xl font-bold text-gray-800">Biaya Operasional</h1>
        <p class="text-xs text-gray-400">{{ $periodLabel }}</p>
    </div>
</div>

<div class="p-4 pb-24">
    <form method="GET" action="{{ route('pengeluaran.index') }}" class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 mb-6 space-y-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label class="block text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Dari Tanggal</label>
                <input type="date" name="start_date" value="{{ $filterStartDate }}" class="w-full p-2.5 text-sm bg-gray-50 border border-gray-100 rounded-xl outline-none focus:ring-2 focus:ring-red-500">
            </div>
            <div>
                <label class="block text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Sampai Tanggal</label>
                <input type="date" name="end_date" value="{{ $filterEndDate }}" class="w-full p-2.5 text-sm bg-gray-50 border border-gray-100 rounded-xl outline-none focus:ring-2 focus:ring-red-500">
            </div>
        </div>

        <div class="flex flex-wrap gap-2">
            <button type="submit" class="bg-red-600 text-white px-4 py-2.5 rounded-xl text-sm font-bold shadow-lg shadow-red-100 hover:bg-red-700 transition-all">Terapkan Filter</button>
            <a href="{{ route('pengeluaran.index', ['start_date' => now()->startOfMonth()->format('Y-m-d'), 'end_date' => now()->endOfMonth()->format('Y-m-d')]) }}" class="px-4 py-2.5 rounded-xl text-sm font-bold bg-gray-100 text-gray-600 hover:bg-gray-200 transition-all">Bulan Ini</a>
            <a href="{{ route('pengeluaran.index', ['start_date' => now()->subMonthNoOverflow()->startOfMonth()->format('Y-m-d'), 'end_date' => now()->subMonthNoOverflow()->endOfMonth()->format('Y-m-d')]) }}" class="px-4 py-2.5 rounded-xl text-sm font-bold bg-gray-100 text-gray-600 hover:bg-gray-200 transition-all">Bulan Lalu</a>
            <a href="{{ route('pengeluaran.index') }}" class="px-4 py-2.5 rounded-xl text-sm font-bold bg-white border border-gray-200 text-gray-500 hover:bg-gray-50 transition-all">Reset</a>
        </div>
    </form>

    <div class="bg-gradient-to-r from-red-500 to-red-600 rounded-2xl p-6 text-white shadow-lg mb-6">
        <p class="text-red-100 text-sm mb-1">Total Pengeluaran Periode Terpilih</p>
        <h2 class="text-3xl font-bold">Rp {{ number_format($totalExpense, 0, ',', '.') }}</h2>
        <p class="text-red-100 text-xs mt-2">{{ $periodLabel }}</p>
    </div>

    <h3 class="font-bold text-gray-700 mb-3">Riwayat Transaksi</h3>

    @if($expenses->isEmpty())
    <div class="text-center py-10 text-gray-400 bg-white rounded-xl border border-dashed">
        <i class="fas fa-receipt text-3xl mb-2"></i>
        <p class="text-sm">Belum ada pengeluaran pada periode ini.</p>
    </div>
    @else
    <div class="space-y-3">
        @foreach($expenses as $item)
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-red-50 flex items-center justify-center text-red-500">
                    <i class="fas fa-shopping-bag"></i>
                </div>
                <div>
                    <h4 class="font-bold text-gray-800 text-sm">{{ $item->description }}</h4>
                    <p class="text-xs text-gray-400">{{ $item->category->name ?? 'Umum' }} • {{ date('d M', strtotime($item->expense_date)) }}</p>
                </div>
            </div>
            <div class="text-right">
                <p class="font-bold text-red-600 text-sm">- Rp {{ number_format($item->amount, 0, ',', '.') }}</p>
                <form action="{{ route('pengeluaran.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus data ini?')" class="inline">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-xs text-gray-300 hover:text-red-500 mt-1"><i class="fas fa-trash"></i></button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>

<button onclick="openModal()" class="fixed bottom-24 right-4 bg-gray-900 text-white w-14 h-14 rounded-full shadow-2xl flex items-center justify-center text-2xl active:scale-90 transition-transform z-40">
    <i class="fas fa-plus"></i>
</button>

<div id="modal-add" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-black bg-opacity-50 transition-opacity" onclick="closeModal()"></div>

    <div class="absolute bottom-12 left-0 right-0 bg-white rounded-t-[2rem] p-5 pb-10 md:pb-6 shadow-2xl transform transition-transform duration-300 translate-y-full max-h-[95vh] overflow-y-auto" id="modal-content">

        <div class="w-10 h-1 bg-gray-200 rounded-full mx-auto mb-4 md:hidden"></div>

        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold text-gray-800">Catat Pengeluaran</h3>
            <button onclick="closeModal()" class="text-gray-400 p-1"><i class="fas fa-times text-lg"></i></button>
        </div>

        <form action="{{ route('pengeluaran.store') }}" method="POST">
            @csrf

            <div class="space-y-3">
                <div>
                    <label class="block text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Kategori</label>
                    <select name="category_id" class="w-full p-2.5 text-sm bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-red-500 outline-none" required>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Keterangan</label>
                    <input type="text" name="description" placeholder="Contoh: Beli Susu, Token Listrik" class="w-full p-2.5 text-sm bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-red-500 outline-none" required>
                </div>

                <div class="bg-red-50 p-3 rounded-xl border border-red-100">
                    <label class="block text-[10px] font-bold text-red-400 uppercase tracking-widest mb-1">Nominal (Rp)</label>
                    <input type="text"
                        name="amount"
                        id="amount-input"
                        placeholder="0"
                        class="w-full bg-transparent p-0 text-xl font-black text-red-600 focus:outline-none placeholder-red-200"
                        required
                        autocomplete="off">
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Tanggal</label>
                    <input type="datetime-local" name="expense_date" value="{{ date('Y-m-d\TH:i') }}" class="w-full p-2.5 text-sm bg-gray-50 border border-gray-100 rounded-xl outline-none focus:ring-2 focus:ring-red-500" required>
                </div>
            </div>

            <button type="submit" class="w-full mt-6 bg-red-600 text-white py-3.5 rounded-xl font-bold text-base shadow-lg shadow-red-100 hover:bg-red-700 active:scale-95 transition-all">
                SIMPAN PENGELUARAN
            </button>
        </form>
    </div>
</div>

<script>
    function openModal() {
        const modal = document.getElementById('modal-add');
        const content = document.getElementById('modal-content');
        modal.classList.remove('hidden');
        setTimeout(() => content.classList.remove('translate-y-full'), 10);
    }

    function closeModal() {
        const modal = document.getElementById('modal-add');
        const content = document.getElementById('modal-content');
        content.classList.add('translate-y-full');
        setTimeout(() => modal.classList.add('hidden'), 300);
    }

    const amountInput = document.getElementById('amount-input');

    amountInput.addEventListener('input', function(e) {
        // 1. Ambil value asli & buang semua karakter selain angka
        let value = this.value.replace(/\D/g, '');

        // 2. Format jadi rupiah (kasih titik tiap 3 angka)
        // Regex ini otomatis nambah titik
        this.value = value.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    });
</script>
@endsection
