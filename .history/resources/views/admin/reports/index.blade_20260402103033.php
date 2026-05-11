@extends('layouts.admin')
@section('title', 'Executive Summary')

@section('content')
<div class="bg-white p-4 rounded-2xl mb-6 border border-gray-100 shadow-sm flex flex-wrap items-center justify-between gap-4">
    <div class="flex items-center gap-2">
        <div class="w-2 h-8 bg-green-500 rounded-full"></div>
        <div>
            <h3 class="font-bold text-gray-800 text-sm">Laporan Performa MatchaBoy</h3>
            <p class="text-[10px] text-gray-400 font-medium uppercase tracking-wider">{{ date('d M Y', strtotime($startDate)) }} - {{ date('d M Y', strtotime($endDate)) }}</p>
        </div>
    </div>

    <div class="flex items-center gap-3">
        <form action="{{ route('admin.reports.index') }}" method="GET" class="flex items-center gap-2">
            <input type="date" name="start_date" value="{{ $startDate }}" class="text-xs border-gray-100 rounded-xl bg-gray-50 p-2 outline-none focus:ring-2 focus:ring-green-500">
            <input type="date" name="end_date" value="{{ $endDate }}" onchange="this.form.submit()" class="text-xs border-gray-100 rounded-xl bg-gray-50 p-2 outline-none focus:ring-2 focus:ring-green-500">
        </form>

        <a href="{{ route('admin.reports.export', ['start_date' => $startDate, 'end_date' => $endDate]) }}"
            class="bg-green-600 text-white px-4 py-2 rounded-xl text-xs font-bold shadow-lg hover:bg-green-700 transition flex items-center gap-2">
            <i class="fas fa-file-excel"></i> Export Excel
        </a>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="bg-white p-5 rounded-3xl border border-gray-100 shadow-sm flex flex-col justify-between group hover:border-green-200 transition-all">
        <div>
            <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest mb-1 text-green-600">Total Net Revenue</p>
            <h2 class="text-xl font-black text-gray-800">Rp {{ number_format($revenue, 0, ',', '.') }}</h2>
        </div>
        <div class="mt-4 grid grid-cols-3 gap-1 border-t border-gray-50 pt-3">
            <div><p class="text-[6px] font-black text-blue-500 uppercase">QRIS</p><p class="text-[9px] font-bold text-gray-700">{{ number_format($qrisRevenue, 0, ',', '.') }}</p></div>
            <div class="border-l border-gray-100 pl-1"><p class="text-[6px] font-black text-green-500 uppercase">Cash</p><p class="text-[9px] font-bold text-gray-700">{{ number_format($cashRevenue, 0, ',', '.') }}</p></div>
            <div class="border-l border-gray-100 pl-1"><p class="text-[6px] font-black text-orange-500 uppercase">Shopee</p><p class="text-[9px] font-bold text-gray-700">{{ number_format($shopeeRevenue, 0, ',', '.') }}</p></div>
        </div>
    </div>

    <div class="bg-white p-5 rounded-3xl border border-gray-100 shadow-sm flex flex-col justify-between hover:border-orange-200">
        <div><p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest mb-1">Fee Admin Shopee</p><h2 class="text-xl font-black text-orange-600">Rp {{ number_format($totalShopeeFees, 0, ',', '.') }}</h2></div>
        <div class="mt-4 pt-3 border-t border-gray-50 flex items-center justify-between"><p class="text-[8px] text-gray-400 italic">Total potongan aplikasi</p><i class="fas fa-percentage text-orange-100 text-xs"></i></div>
    </div>

    <div class="bg-white p-5 rounded-3xl border border-gray-100 shadow-sm flex flex-col justify-between hover:border-red-200">
        <div><p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest mb-1">Total Potongan Kupon</p><h2 class="text-xl font-black text-red-600">Rp {{ number_format($totalCouponDiscounts, 0, ',', '.') }}</h2></div>
        <div class="mt-4 pt-3 border-t border-gray-50 flex items-center justify-between"><p class="text-[8px] text-gray-400 italic">Diambil dari transaksi offline</p><i class="fas fa-ticket text-red-100 text-xs"></i></div>
    </div>

    <div class="bg-white p-5 rounded-3xl border border-gray-100 shadow-sm flex flex-col justify-between hover:border-red-200">
        <div><p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest mb-1">Total Pengeluaran</p><h2 class="text-xl font-black text-red-600">Rp {{ number_format($totalExpense, 0, ',', '.') }}</h2></div>
        <div class="mt-4 pt-3 border-t border-gray-50 flex items-center justify-between"><p class="text-[8px] text-gray-400 italic">Operasional & Gaji</p><i class="fas fa-wallet text-red-100 text-xs"></i></div>
    </div>

    <div class="bg-white p-5 rounded-3xl border-2 border-blue-50 shadow-md flex flex-col justify-between">
        <div>
            <div class="flex justify-between items-start mb-1"><p class="text-[9px] font-bold text-blue-500 uppercase tracking-widest">Net Profit</p></div>
            <h2 class="text-xl font-black text-blue-700">Rp {{ number_format($netProfit, 0, ',', '.') }}</h2>
        </div>
        <div class="mt-4 pt-3 border-t border-blue-100"><p class="text-[8px] text-gray-400 italic">Keuntungan setelah biaya</p></div>
    </div>
</div>

<div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="p-6 border-b border-gray-50 flex justify-between items-center">
        <h4 class="font-bold text-gray-800 flex items-center gap-2 uppercase text-xs tracking-widest"><i class="fas fa-list text-blue-500"></i> Log Transaksi (Per Cup)</h4>
        <span class="text-[10px] font-bold bg-gray-100 text-gray-500 px-3 py-1 rounded-full uppercase">{{ $transactionDetails->count() }} Cup Terjual</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50/50 border-b border-gray-100">
                    <th class="p-4 text-[10px] font-black text-gray-400 uppercase">Waktu</th>
                    <th class="p-4 text-[10px] font-black text-gray-400 uppercase">Pelanggan</th>
                    <th class="p-4 text-[10px] font-black text-gray-400 uppercase">Menu</th>
                    <th class="p-4 text-[10px] font-black text-gray-400 uppercase text-center">Metode</th>
                    <th class="p-4 text-[10px] font-black text-gray-400 uppercase text-right">Harga</th>
                    <th class="p-4 text-[10px] font-black text-gray-400 uppercase text-right">Potongan</th>
                    <th class="p-4 text-[10px] font-black text-gray-400 uppercase text-right">Total Net</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($transactionDetails as $detail)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="p-4"><p class="text-xs font-bold text-gray-700">{{ date('H:i', strtotime($detail->transaction_date)) }}</p></td>
                    <td class="p-4"><span class="text-xs font-bold text-gray-700">{{ $detail->pembeli }}</span></td>
                    <td class="p-4 text-xs font-medium text-gray-600">{{ $detail->variant }}</td>
                    <td class="p-4 text-center">
                        <span class="px-2 py-1 rounded-lg text-[9px] font-black {{ $detail->source == 'shopee' ? 'bg-orange-50 text-orange-600 border border-orange-100' : ($detail->payment_method == 'QRIS' ? 'bg-blue-50 text-blue-600' : 'bg-green-50 text-green-600') }}">
                            {{ $detail->source == 'shopee' ? 'SHOPEE' : $detail->payment_method }}
                        </span>
                    </td>
                    <td class="p-4 text-xs font-bold text-gray-700 text-right">{{ number_format($detail->harga_asli, 0, ',', '.') }}</td>
                    <td class="p-4 text-right">
                        @if($detail->potongan_label > 0)
                            <span class="text-[10px] font-black {{ $detail->tipe_potongan == 'admin' ? 'text-orange-500' : 'text-red-500' }}">
                                -{{ number_format($detail->potongan_label, 0, ',', '.') }}
                            </span>
                            <p class="text-[7px] font-bold uppercase {{ $detail->tipe_potongan == 'admin' ? 'text-gray-400' : 'text-green-500' }}">
                                {{ $detail->potongan_name }}
                            </p>
                        @else
                            <span class="text-xs text-gray-300">-</span>
                        @endif
                    </td>
                    <td class="p-4 text-xs font-black text-gray-800 text-right">{{ number_format($detail->total_akhir, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr><td colspan="7" class="p-8 text-center text-xs text-gray-400">Belum ada data</td></tr>
                @endforelse
            </tbody>
            <tfoot class="bg-gray-50/80 border-t-2 border-gray-100">
                <tr><td colspan="6" class="p-2 text-right text-[9px] font-bold text-gray-400 uppercase">Total Cash</td><td class="p-2 text-right text-xs font-black text-gray-700">Rp {{ number_format($cashRevenue, 0, ',', '.') }}</td></tr>
                <tr><td colspan="6" class="p-2 text-right text-[9px] font-bold text-gray-400 uppercase">Total QRIS</td><td class="p-2 text-right text-xs font-black text-gray-700">Rp {{ number_format($qrisRevenue, 0, ',', '.') }}</td></tr>
                <tr><td colspan="6" class="p-2 text-right text-[9px] font-bold text-gray-400 uppercase text-orange-600">Total Shopee (Net)</td><td class="p-2 text-right text-xs font-black text-orange-600">Rp {{ number_format($shopeeRevenue, 0, ',', '.') }}</td></tr>
                <tr class="bg-green-50"><td colspan="6" class="p-4 text-right text-[11px] font-black text-green-700 uppercase">Grand Total (Net)</td><td class="p-4 text-right text-sm font-black text-green-700">Rp {{ number_format($cashRevenue + $qrisRevenue + $shopeeRevenue, 0, ',', '.') }}</td></tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection
