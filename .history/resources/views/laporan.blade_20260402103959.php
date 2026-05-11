@extends('layouts.app')

@section('content')
<div class="bg-white/80 backdrop-blur-md px-4 py-4 shadow-sm sticky top-0 z-30 border-b border-gray-100">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-xl font-bold text-gray-800">Laporan Keuangan</h1>
            <p class="text-xs text-gray-400 mt-0.5">Pantau performa bisnismu</p>
        </div>
    </div>
</div>

<div class="p-4 pb-24 space-y-6">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
        <div class="bg-white p-4 rounded-2xl shadow-[0_4px_20px_-10px_rgba(0,0,0,0.1)] border border-gray-50 flex items-center justify-between group">
            <div>
                <p class="text-xs font-medium text-gray-400 uppercase tracking-wide mb-1">Pemasukan</p>
                <h3 class="text-xl font-bold text-gray-800">Rp {{ number_format($totalOmset, 0, ',', '.') }}</h3>
            </div>
            <div class="w-10 h-10 rounded-full bg-green-50 text-green-600 flex items-center justify-center text-lg">
                <i class="fas fa-arrow-down transform rotate-45"></i>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl shadow-[0_4px_20px_-10px_rgba(0,0,0,0.1)] border border-gray-50 flex items-center justify-between group">
            <div>
                <p class="text-xs font-medium text-gray-400 uppercase tracking-wide mb-1">Pengeluaran</p>
                <h3 class="text-xl font-bold text-gray-800">Rp {{ number_format($totalKeluar, 0, ',', '.') }}</h3>
            </div>
            <div class="w-10 h-10 rounded-full bg-red-50 text-red-600 flex items-center justify-center text-lg">
                <i class="fas fa-arrow-up transform rotate-45"></i>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl shadow-[0_4px_20px_-10px_rgba(0,0,0,0.1)] border border-gray-50 flex items-center justify-between group relative overflow-hidden">
            <div class="absolute right-0 top-0 w-16 h-16 bg-blue-50 rounded-bl-full -mr-2 -mt-2 z-0"></div>
            <div class="z-10">
                <p class="text-xs font-medium text-gray-400 uppercase tracking-wide mb-1">Profit Bersih</p>
                <h3 class="text-xl font-bold text-blue-600">Rp {{ number_format($labaBersih, 0, ',', '.') }}</h3>
            </div>
            <div class="z-10 w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center text-lg">
                <i class="fas fa-wallet"></i>
            </div>
        </div>
    </div>

    <div>
        <div class="flex justify-between items-end mb-4">
            <h3 class="font-bold text-gray-700 text-lg">Riwayat Transaksi</h3>
            <span class="text-xs text-gray-400 bg-gray-100 px-2 py-1 rounded-md">{{ $transactions->count() }} Transaksi</span>
        </div>

        @if($transactions->isEmpty())
        <div class="flex flex-col items-center justify-center py-12 text-gray-400 bg-white rounded-2xl border-2 border-dashed border-gray-100">
            <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mb-3">
                <i class="fas fa-receipt text-2xl text-gray-300"></i>
            </div>
            <p class="text-sm font-medium">Belum ada transaksi hari ini.</p>
        </div>
        @else
        <div class="space-y-4">
            @foreach($transactions as $trx)
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow duration-200">
                <div class="p-4 flex justify-between items-start">
                    <div class="flex items-center gap-3">
                        <div class="relative">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center text-gray-600 font-bold text-sm shadow-inner">
                                {{ substr($trx->pembeli, 0, 1) }}
                            </div>
                            @if($trx->member_id)
                            <div class="absolute -top-1 -right-1 bg-yellow-400 text-white w-4 h-4 rounded-full flex items-center justify-center border-2 border-white">
                                <i class="fas fa-crown text-[8px]"></i>
                            </div>
                            @endif
                        </div>
                        <div>
                            <div class="flex items-center gap-1.5">
                                <h4 class="font-bold text-gray-800 text-sm leading-tight">{{ $trx->pembeli }}</h4>
                                @if($trx->member_id)
                                <span class="bg-yellow-100 text-yellow-700 text-[8px] font-black px-1.5 py-0.5 rounded-md flex items-center gap-0.5">
                                    <i class="fas fa-crown"></i> MEMBER
                                </span>
                                @endif
                            </div>
                            <p class="text-[10px] text-gray-400 font-medium mt-0.5">
                                {{ date('d M Y • H:i', strtotime($trx->transaction_date)) }}
                            </p>
                        </div>
                    </div>

                    <div class="flex gap-2">
                        <form action="{{ route('laporan.destroy', $trx->id) }}" method="POST" onsubmit="return confirm('Hapus transaksi ini? Tindakan ini tidak bisa dibatalkan.')">
                            @csrf @method('DELETE')
                            <button type="submit" class="bg-red-50 text-red-500 w-8 h-8 rounded-lg flex items-center justify-center active:scale-95 transition-transform hover:bg-red-100">
                                <i class="fas fa-trash-alt text-xs"></i>
                            </button>
                        </form>

                        <button type="button" data-transaction='@json($trx)' onclick="showDetail(JSON.parse(this.dataset.transaction))" class="bg-blue-50 text-blue-600 px-3 py-1.5 rounded-lg text-xs font-bold flex items-center gap-1 active:scale-95 transition-transform hover:bg-blue-100">
                            <i class="fas fa-print"></i> Cetak
                        </button>
                    </div>
                </div>

                <div class="bg-gray-50/80 px-4 py-3 border-y border-dashed border-gray-200">
                    <ul class="space-y-2">
                        @foreach($trx->items as $item)
                        <li class="flex flex-col text-xs text-gray-600">
                            <div class="flex justify-between">
                                <span class="font-bold text-gray-700">{{ $item->menu->name ?? 'Item Terhapus' }} <span class="text-gray-400 text-[10px]">x{{ $item->quantity }}</span></span>
                                <span class="font-bold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                            </div>

                            @if($item->addons && count($item->addons) > 0)
                            <div class="flex flex-wrap gap-1 mt-1">
                                @foreach($item->addons as $addon)
                                <span class="text-[9px] bg-white border border-gray-200 text-gray-500 px-1.5 py-0.5 rounded-md">
                                    + {{ $addon->name }} ({{ $addon->price > 0 ? 'Rp '.number_format($addon->price, 0, ',', '.') : 'FREE' }})
                                </span>
                                @endforeach
                            </div>
                            @endif
                        </li>
                        @endforeach
                    </ul>

                    @if(($trx->discount_amount ?? 0) > 0)
                    <div class="mt-3 pt-3 border-t border-dashed border-gray-200 flex items-center justify-between">
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-wider text-red-500">Potongan Kupon</p>
                            <p class="text-xs text-gray-500">{{ $trx->coupon_name ?? 'Kupon Promo' }}</p>
                        </div>
                        <span class="text-sm font-black text-red-500">-Rp {{ number_format($trx->discount_amount, 0, ',', '.') }}</span>
                    </div>
                    @endif
                </div>

                <div class="p-3 px-4 flex justify-between items-center bg-white">
                    <span class="text-[10px] font-bold px-2 py-1 rounded-md uppercase tracking-wider
                            @if($trx->source == 'shopee')
                                bg-orange-50 text-orange-600 border border-orange-100
                            @elseif($trx->payment_method == 'QRIS')
                                bg-blue-50 text-blue-600
                            @else
                                bg-green-50 text-green-600
                            @endif">
                        {{ $trx->source == 'shopee' ? 'SHOPEE' : $trx->payment_method }}
                    </span>

                    <div class="text-right">
                        <span class="text-xs text-gray-400 mr-1">Total</span>
                        <span class="text-base font-bold text-gray-800">Rp {{ number_format($trx->total_amount, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</div>

<div id="modal-struk" class="fixed inset-0 z-50 items-center justify-center p-4" style="display: none;">
    <div class="absolute inset-0 bg-black bg-opacity-60 backdrop-blur-sm transition-opacity" onclick="closeStruk()"></div>
    <div class="bg-white w-full max-w-sm rounded-2xl shadow-2xl relative z-10 overflow-hidden transform scale-100 transition-transform">
        <div class="bg-gray-800 p-4 text-white text-center relative">
            <div class="w-12 h-1 bg-gray-600 rounded-full mx-auto mb-3"></div>
            <h3 class="font-bold text-lg">Struk Digital</h3>
            <p class="text-xs opacity-70 mt-1" id="struk-date">-</p>
        </div>

        <div class="p-6 bg-white max-h-[60vh] overflow-y-auto font-mono text-sm border-b-4 border-gray-100 border-dashed" id="struk-content">
        </div>

        <div class="p-4 bg-gray-50 grid grid-cols-2 gap-3">
            <button onclick="closeStruk()" class="py-3 rounded-xl border border-gray-200 font-bold text-gray-600 text-sm hover:bg-gray-100 transition">Tutup</button>
            <button onclick="printStruk()" class="py-3 rounded-xl bg-green-600 text-white font-bold text-sm shadow-lg hover:bg-green-700 active:scale-95 transition flex items-center justify-center gap-2">
                <i class="fas fa-print"></i> Cetak
            </button>
        </div>
    </div>
</div>

<script>
    let currentTrx = null;

    function showDetail(trx) {
        currentTrx = trx;
        const modal = document.getElementById('modal-struk');

        document.getElementById('struk-date').innerText = new Date(trx.transaction_date).toLocaleString('id-ID');

        let html = `
            <div class="text-center mb-6">
                <h2 class="font-bold text-xl text-gray-800 tracking-tight">MatchaBoy</h2>
                <p class="text-xs text-gray-400 mt-1">Jl. Matcha No. 1, Bandung</p>
            </div>

            <div class="flex justify-between text-xs text-gray-500 mb-4 pb-4 border-b border-dashed border-gray-200">
                <div class="flex flex-col">
                    <span>Pelanggan</span>
                    <div class="flex items-center gap-1">
                        <span class="font-bold text-gray-800 text-sm">${trx.pembeli}</span>
                        ${trx.member_id ? '<i class="fas fa-crown text-[10px] text-yellow-500"></i>' : ''}
                    </div>
                </div>
                <div class="flex flex-col text-right">
                    <span>ID Transaksi</span>
                    <span class="font-mono text-gray-800">#${trx.transaction_code.substr(-4)}</span>
                </div>
            </div>

            <div class="space-y-4 mb-6">
        `;

        trx.items.forEach(item => {
            html += `
                <div class="flex flex-col">
                    <div class="flex justify-between items-start">
                        <div class="w-2/3">
                            <div class="font-bold text-gray-700 text-sm">${item.menu ? item.menu.name : 'Item Terhapus'}</div>
                            <div class="text-[10px] text-gray-400 mt-0.5">${item.quantity} x Rp ${new Intl.NumberFormat('id-ID').format(item.price)}</div>
                        </div>
                        <div class="font-bold text-gray-800 text-sm">
                            Rp ${new Intl.NumberFormat('id-ID').format(item.subtotal)}
                        </div>
                    </div>
            `;

            if (item.addons && item.addons.length > 0) {
                item.addons.forEach(addon => {
                    html += `
                        <div class="flex justify-between text-[10px] text-blue-600 italic">
                            <span>+ ${addon.name}</span>
                            <span>${addon.price > 0 ? 'Rp ' + new Intl.NumberFormat('id-ID').format(addon.price) : 'FREE'}</span>
                        </div>
                    `;
                });
            }

            html += `</div>`;
        });

        html += `
            </div>
        `;

        if ((Number(trx.discount_amount) || 0) > 0) {
            html += `
                <div class="border-t border-dashed border-gray-200 pt-4 mt-4 space-y-1">
                    <div class="flex justify-between text-xs text-gray-500">
                        <span>Kupon</span>
                        <span>${trx.coupon_name || 'Kupon Promo'}</span>
                    </div>
                    <div class="flex justify-between text-sm font-bold text-red-500">
                        <span>Potongan</span>
                        <span>-Rp ${new Intl.NumberFormat('id-ID').format(Number(trx.discount_amount) || 0)}</span>
                    </div>
                </div>
            `;
        }

        html += `
            <div class="border-t border-dashed border-gray-200 pt-4 space-y-2">
                <div class="flex justify-between font-bold text-lg text-gray-900">
                    <span>Total</span>
                    <span>Rp ${new Intl.NumberFormat('id-ID').format(trx.total_amount)}</span>
                </div>
                <div class="flex justify-between text-xs text-gray-500 pt-1">
                    <span>Metode Bayar</span>
                    <span>${trx.payment_method}</span>
                </div>
            </div>

            <div class="text-center mt-8 pt-4 border-t border-gray-100">
                <p class="text-[10px] text-gray-400 tracking-widest uppercase">FinCreative Brand Agency</p>
            </div>
        `;

        document.getElementById('struk-content').innerHTML = html;
        modal.style.display = 'flex';
    }

    function closeStruk() {
        document.getElementById('modal-struk').style.display = 'none';
    }

    function printStruk() {
        const content = document.getElementById('struk-content').innerHTML;
        const printWindow = window.open('', '', 'width=350,height=600');
        printWindow.document.write(`
            <html>
                <head>
                    <title>Cetak Struk</title>
                    <style>
                        body { font-family: 'Courier New', monospace; padding: 20px; font-size: 12px; color: #333; }
                        .text-center { text-align: center; }
                        .text-right { text-align: right; }
                        .flex { display: flex; justify-content: space-between; }
                        .justify-between { justify-content: space-between; }
                        .mb-6 { margin-bottom: 15px; }
                        .space-y-4 > * + * { margin-top: 10px; }
                        .border-b { border-bottom: 1px dashed #ccc; }
                        .border-t { border-top: 1px dashed #ccc; }
                        .font-bold { font-weight: bold; }
                        .text-blue-600 { color: #2563eb; }
                        .italic { font-style: italic; }
                    </style>
                </head>
                <body onload="window.print();window.close();">
                    ${content}
                </body>
            </html>
        `);
        printWindow.document.close();
    }
</script>
@endsection
