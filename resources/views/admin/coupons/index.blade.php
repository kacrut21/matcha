@extends('layouts.admin')

@section('title', 'Master Kupon')

@section('content')
@if(session('success'))
    <div class="mb-5 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 rounded-r-xl shadow-sm">
        <div class="flex items-center gap-3">
            <i class="fas fa-check-circle"></i>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
    </div>
@endif

<div class="bg-white rounded-2xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-100 overflow-hidden">
    <div class="px-4 md:px-6 py-5 border-b border-gray-50 flex flex-col md:flex-row justify-between items-start md:items-center gap-4 bg-white">
        <div>
            <h3 class="font-bold text-gray-800 text-lg">Master Kupon</h3>
            <p class="text-xs text-gray-400 mt-1">Atur potongan transaksi dari data master, termasuk default hari Jumat.</p>
        </div>
        <button onclick="openCouponModal('add')" class="w-full md:w-auto bg-gray-900 text-white px-5 py-3 md:py-2.5 rounded-xl text-sm font-bold hover:bg-gray-800 transition-all active:scale-95 shadow-lg flex justify-center items-center gap-2">
            <i class="fas fa-ticket text-xs"></i> Tambah Kupon
        </button>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="text-[11px] font-bold text-gray-400 uppercase tracking-widest bg-gray-50/50">
                    <th class="py-4 px-6 whitespace-nowrap">Nama Kupon</th>
                    <th class="py-4 px-6 whitespace-nowrap">Nominal</th>
                    <th class="py-4 px-6 whitespace-nowrap">Tipe Diskon</th>
                    <th class="py-4 px-6 whitespace-nowrap">Auto Pilih</th>
                    <th class="py-4 px-6 whitespace-nowrap text-center">Status</th>
                    <th class="py-4 px-6 whitespace-nowrap text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($coupons as $coupon)
                    <tr class="group hover:bg-green-50/30 transition-colors duration-200">
                        <td class="py-4 px-6 whitespace-nowrap font-bold text-gray-700">{{ $coupon->name }}</td>
                        <td class="py-4 px-6 whitespace-nowrap text-sm font-bold text-red-500">Rp {{ number_format($coupon->amount, 0, ',', '.') }}</td>
                        <td class="py-4 px-6 whitespace-nowrap">
                            <span class="px-3 py-1 rounded-full text-[10px] font-bold {{ $coupon->discount_type === 'per_item' ? 'bg-purple-100 text-purple-600' : 'bg-blue-100 text-blue-600' }}">
                                {{ $coupon->discount_type === 'per_item' ? 'PER CUP' : 'PER TRANSAKSI' }}
                            </span>
                        </td>
                        <td class="py-4 px-6 whitespace-nowrap text-sm text-gray-500">{{ $coupon->auto_apply_day_label }}</td>
                        <td class="py-4 px-6 whitespace-nowrap text-center">
                            <span class="px-3 py-1 rounded-full text-[10px] font-bold {{ $coupon->is_active ? 'bg-green-100 text-green-600' : 'bg-gray-100 text-gray-500' }}">
                                {{ $coupon->is_active ? 'AKTIF' : 'NONAKTIF' }}
                            </span>
                        </td>
                        <td class="py-4 px-6 whitespace-nowrap">
                            <div class="flex justify-end gap-2">
                                <button type="button" data-coupon='@json($coupon)' onclick="editCoupon(JSON.parse(this.dataset.coupon))" class="w-8 h-8 flex items-center justify-center rounded-lg bg-blue-50 text-blue-500 hover:bg-blue-500 hover:text-white transition-all shadow-sm">
                                    <i class="fas fa-edit text-xs"></i>
                                </button>
                                <form action="{{ route('admin.coupons.destroy', $coupon) }}" method="POST" class="inline" onsubmit="return confirm('Hapus kupon ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-8 h-8 flex items-center justify-center rounded-lg bg-red-50 text-red-500 hover:bg-red-500 hover:text-white transition-all shadow-sm">
                                        <i class="fas fa-trash-alt text-xs"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-10 text-center text-sm text-gray-400">Belum ada kupon tersimpan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div id="couponModal" class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm items-center justify-center z-50 transition-all duration-300" style="display: none;">
    <div class="bg-white rounded-3xl w-full max-w-md p-8 shadow-2xl transform transition-all">
        <div class="flex justify-between items-center mb-8">
            <h3 id="couponModalTitle" class="font-bold text-xl text-gray-800">Tambah Kupon</h3>
            <button onclick="closeCouponModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <form id="couponForm" method="POST">
            @csrf
            <div id="couponMethodField"></div>

            <div class="space-y-5">
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Nama Kupon</label>
                    <input type="text" name="name" id="couponName" class="w-full bg-gray-50 border border-gray-100 rounded-2xl p-4 outline-none" placeholder="Misal: Jumat Berkah" required>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Nominal Potongan</label>
                    <input type="number" name="amount" id="couponAmount" min="0" class="w-full bg-gray-50 border border-gray-100 rounded-2xl p-4 outline-none" placeholder="5000" required>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Tipe Potongan</label>
                    <select name="discount_type" id="couponDiscountType" class="w-full bg-gray-50 border border-gray-100 rounded-2xl p-4 outline-none" required>
                        <option value="per_transaction">Per Transaksi (flat)</option>
                        <option value="per_item">Per Cup (x jumlah pesanan)</option>
                    </select>
                    <p class="text-[11px] text-gray-400 mt-1.5" id="discountTypeHint">Potongan berlaku 1x untuk keseluruhan transaksi.</p>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Auto Pilih Saat Kasir</label>
                    <select name="auto_apply_day" id="couponAutoApplyDay" class="w-full bg-gray-50 border border-gray-100 rounded-2xl p-4 outline-none">
                        <option value="">Tidak otomatis</option>
                        <option value="5">Setiap Jumat</option>
                    </select>
                </div>
                <label class="flex items-center gap-3 rounded-2xl bg-gray-50 border border-gray-100 p-4 cursor-pointer">
                    <input type="checkbox" name="is_active" id="couponIsActive" value="1" class="rounded border-gray-300 text-green-600 focus:ring-green-500" checked>
                    <span class="text-sm font-medium text-gray-700">Kupon aktif dan bisa dipakai di kasir</span>
                </label>
            </div>

            <div class="mt-10 flex gap-3">
                <button type="button" onclick="closeCouponModal()" class="flex-1 py-4 rounded-2xl text-gray-500 font-bold hover:bg-gray-50 transition-colors">Batal</button>
                <button type="submit" class="flex-1 bg-green-600 text-white rounded-2xl font-bold hover:bg-green-700 shadow-lg shadow-green-100 transition-all active:scale-95">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openCouponModal(mode) {
        const modal = document.getElementById('couponModal');
        modal.style.display = 'flex';

        if (mode === 'add') {
            document.getElementById('couponModalTitle').innerText = 'Tambah Kupon';
            document.getElementById('couponForm').action = "{{ route('admin.coupons.store') }}";
            document.getElementById('couponMethodField').innerHTML = '';
            document.getElementById('couponForm').reset();
            document.getElementById('couponIsActive').checked = true;
            document.getElementById('couponDiscountType').value = 'per_transaction';
            updateDiscountTypeHint();
        }
    }

    function editCoupon(coupon) {
        const modal = document.getElementById('couponModal');
        modal.style.display = 'flex';

        document.getElementById('couponModalTitle').innerText = 'Edit Kupon';
        document.getElementById('couponForm').action = "{{ route('admin.coupons.update', ':id') }}".replace(':id', coupon.id);
        document.getElementById('couponMethodField').innerHTML = '<input type="hidden" name="_method" value="PUT">';
        document.getElementById('couponName').value = coupon.name;
        document.getElementById('couponAmount').value = coupon.amount;
        document.getElementById('couponDiscountType').value = coupon.discount_type || 'per_transaction';
        document.getElementById('couponAutoApplyDay').value = coupon.auto_apply_day ?? '';
        document.getElementById('couponIsActive').checked = !!coupon.is_active;
        updateDiscountTypeHint();
    }

    function closeCouponModal() {
        document.getElementById('couponModal').style.display = 'none';
    }

    function updateDiscountTypeHint() {
        const type = document.getElementById('couponDiscountType').value;
        const hint = document.getElementById('discountTypeHint');
        if (type === 'per_item') {
            hint.innerText = 'Potongan dikalikan jumlah cup. Misal: Rp 5.000 × 3 cup = Rp 15.000.';
        } else {
            hint.innerText = 'Potongan berlaku 1x untuk keseluruhan transaksi.';
        }
    }

    document.getElementById('couponDiscountType')?.addEventListener('change', updateDiscountTypeHint);
</script>
@endsection
