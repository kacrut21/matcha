@extends('layouts.app')

@section('content')
<div class="bg-white px-4 py-3 shadow-sm sticky top-0 z-30 border-b border-gray-100">
    <div class="flex justify-between items-center mb-2">
        <div>
            <h1 class="text-xl font-bold text-gray-800">Kasir MatchaBoy</h1>
            <p class="text-xs text-gray-400">{{ date('d M Y') }} • <span id="clock">00:00</span></p>
        </div>
        <div class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold flex items-center">
            <div class="w-2 h-2 bg-green-500 rounded-full mr-2 animate-pulse"></div> Online
        </div>
    </div>

    @if(($lowStockCount ?? 0) > 0)
        <div class="mt-3 rounded-2xl border border-amber-200 bg-gradient-to-r from-amber-50 to-orange-50 px-4 py-3 shadow-sm">
            <div class="flex items-start gap-3">
                <div class="w-9 h-9 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center shrink-0">
                    <i class="fas fa-triangle-exclamation"></i>
                </div>
                <div class="min-w-0">
                    <p class="text-[11px] font-black uppercase tracking-[0.18em] text-amber-600">Stok Menipis</p>
                    <p class="text-sm font-bold text-gray-800 mt-0.5">{{ $lowStockCount }} bahan perlu dicek sebelum jualan lanjut.</p>
                    <p class="text-xs text-gray-600 mt-1 leading-relaxed">
                        {{ $lowStockIngredients->take(4)->map(fn ($item) => $item->name . ' (' . rtrim(rtrim(number_format((float) $item->stock, 2, '.', ''), '0'), '.') . ' ' . $item->unit . ')')->implode(', ') }}{{ $lowStockCount > 4 ? ', dan lainnya.' : '.' }}
                    </p>
                </div>
            </div>
        </div>
    @endif
</div>

<div class="p-4 pb-32 grid grid-cols-2 gap-4">
    @foreach($menus as $menu)
    <div class="bg-white p-3 rounded-2xl shadow-[0_2px_8px_rgba(0,0,0,0.05)] border border-transparent hover:border-green-400 transition-all duration-200 flex flex-col h-full group">

        <div class="flex-1 flex flex-col">
            <h3 class="font-bold text-gray-800 text-sm leading-snug mb-1 line-clamp-2">{{ $menu->name }}</h3>
            <div class="mt-auto flex justify-between items-end">
                <div class="text-green-600 font-bold text-sm">
                    Rp {{ number_format($menu->selling_price, 0, ',', '.') }}
                </div>
            </div>
        </div>

        <div class="mt-3" id="menu-action-{{ $menu->id }}">

            <button onclick="updateQty({{ $menu->id }}, '{{ $menu->name }}', {{ $menu->selling_price }}, 1)"
                class="btn-add w-full bg-green-50 text-green-700 py-2.5 rounded-xl font-bold text-xs hover:bg-green-600 hover:text-white active:scale-95 transition-all flex justify-center items-center gap-2">
                <i class="fas fa-plus"></i> Tambah
            </button>

            <div class="btn-qty hidden w-full flex justify-between items-center bg-green-600 rounded-xl p-1 shadow-md animate-fade-in">
                <button onclick="updateQty({{ $menu->id }}, '{{ $menu->name }}', {{ $menu->selling_price }}, -1)"
                    class="w-8 h-8 bg-white text-green-600 rounded-lg flex items-center justify-center font-bold active:scale-90 transition hover:bg-red-50 hover:text-red-500">
                    <i class="fas fa-minus"></i>
                </button>

                <span class="text-white font-bold text-sm qty-display">0</span>

                <button onclick="updateQty({{ $menu->id }}, '{{ $menu->name }}', {{ $menu->selling_price }}, 1)"
                    class="w-8 h-8 bg-white text-green-600 rounded-lg flex items-center justify-center font-bold active:scale-90 transition">
                    <i class="fas fa-plus"></i>
                </button>
            </div>

        </div>
    </div>
    @endforeach
</div>

<div class="fixed bottom-24 left-4 right-4 z-40 transition-transform duration-300 transform translate-y-20 opacity-0" id="floating-cart">
    <button onclick="openCheckoutModal()" class="w-full bg-gray-900 text-white p-4 rounded-2xl shadow-2xl flex justify-between items-center active:bg-gray-800">
        <div class="flex items-center gap-3">
            <div class="bg-green-500 text-white w-10 h-10 flex items-center justify-center rounded-full font-bold text-sm shadow-lg" id="cart-count">0</div>
            <div class="flex flex-col items-start">
                <span class="text-xs text-gray-400">Total Pesanan</span>
                <span class="font-bold text-lg leading-none" id="cart-total">Rp 0</span>
            </div>
        </div>
        <div class="flex items-center gap-2 font-semibold text-sm">
            Checkout <i class="fas fa-arrow-right"></i>
        </div>
    </button>
</div>

<div id="checkout-modal" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-black bg-opacity-50 transition-opacity" onclick="closeCheckoutModal()"></div>

    <div class="absolute bottom-12 left-0 right-0 bg-white rounded-t-[2rem] p-5 pb-8 md:pb-6 shadow-2xl transform transition-transform duration-300 translate-y-full max-h-[95vh] overflow-y-auto" id="checkout-content">

        <div class="w-10 h-1 bg-gray-200 rounded-full mx-auto mb-4 md:hidden"></div>

        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold text-gray-800">Pembayaran</h3>
            <button onclick="closeCheckoutModal()" class="text-gray-400 p-1"><i class="fas fa-times text-lg"></i></button>
        </div>

        <div class="mb-4 relative">
            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Data Pelanggan</label>
            <div class="flex gap-2">
                <div class="relative flex-1">
                    <input type="text" id="customer-name" onkeyup="searchMember(this.value)" autocomplete="off" placeholder="Masukkan Nama..." class="w-full p-3 bg-gray-50 border rounded-xl focus:ring-2 focus:ring-green-500 outline-none text-sm">

                    <div id="member-badge" class="hidden absolute right-3 top-2.5 bg-green-500 text-white px-2 py-1 rounded-lg text-[9px] font-black items-center gap-1 shadow-sm shadow-green-200">
                        <i class="fas fa-crown"></i> MEMBER
                    </div>

                    <div id="member-results" class="hidden absolute left-0 right-0 top-full mt-1 bg-white border border-gray-100 rounded-xl shadow-xl z-[60] overflow-hidden">
                    </div>
                </div>
            </div>
        </div>
        <input type="hidden" id="selected-member-id" name="member_id">

        <div class="mb-4">
            <label class="block text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-2">Kupon</label>
            <select id="coupon-select" onchange="applyCoupon()" class="w-full p-3 bg-gray-50 border border-gray-100 rounded-xl text-sm outline-none focus:ring-2 focus:ring-green-500">
                <option value="">Tanpa potongan</option>
                @foreach($coupons as $coupon)
                    <option value="{{ $coupon->id }}" {{ (int) ($defaultCouponId ?? 0) === (int) $coupon->id ? 'selected' : '' }}>
                        {{ $coupon->name }} - Rp {{ number_format($coupon->amount, 0, ',', '.') }}
                    </option>
                @endforeach
            </select>
            <p class="text-[11px] text-gray-400 mt-2" id="coupon-hint">
                {{ $defaultCouponId ? 'Kupon default hari ini sudah dipilih otomatis.' : 'Default tanpa potongan. Pilih kupon jika diperlukan.' }}
            </p>
        </div>

        <div class="bg-gray-50 px-4 py-3 rounded-xl mb-4 border border-gray-100 space-y-2">
            <div class="flex justify-between items-center text-sm">
                <span class="text-gray-500">Subtotal</span>
                <span class="font-bold text-gray-700" id="modal-subtotal">Rp 0</span>
            </div>
            <div class="flex justify-between items-center text-sm">
                <span class="text-red-500">Potongan</span>
                <span class="font-bold text-red-500" id="modal-discount">Rp 0</span>
            </div>
        </div>

        <div class="bg-green-50 px-4 py-3 rounded-xl mb-4 flex justify-between items-center border border-green-100">
            <span class="text-green-800 text-sm font-medium">Total Tagihan</span>
            <span class="text-xl font-extrabold text-green-700" id="modal-total">Rp 0</span>
        </div>

        <div class="mb-4">
            <label class="block text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-2">Metode Bayar</label>
            <div class="grid grid-cols-2 gap-2">
                <button onclick="setPaymentMethod('QRIS')" id="btn-qris" class="payment-opt p-2.5 rounded-xl border-2 border-gray-100 font-bold text-gray-500 hover:bg-blue-50 transition-all flex items-center justify-center gap-2 text-sm">
                    <i class="fas fa-qrcode text-xs"></i> QRIS
                </button>
                <button onclick="setPaymentMethod('Cash')" id="btn-cash" class="payment-opt p-2.5 rounded-xl border-2 border-gray-100 font-bold text-gray-500 hover:bg-green-50 transition-all flex items-center justify-center gap-2 text-sm">
                    <i class="fas fa-money-bill-wave text-xs"></i> Tunai
                </button>
            </div>
        </div>

        <div id="cash-section" class="hidden mb-4 animate-fade-in space-y-2">
            <div class="flex items-center gap-2 bg-gray-50 p-2 rounded-xl border border-gray-100">
                <span class="text-[10px] font-bold text-gray-400 uppercase px-2">Uang</span>
                <input type="number" id="cash-amount" oninput="calculateChange()" class="flex-1 bg-transparent p-1 text-lg font-bold focus:outline-none" placeholder="0">
            </div>
            <div class="flex justify-between items-center bg-orange-50 px-4 py-2.5 rounded-xl border border-orange-100">
                <span class="text-[11px] font-bold text-orange-800 uppercase">Kembali</span>
                <span class="text-lg font-black text-orange-600" id="change-display">Rp 0</span>
            </div>
        </div>

        <button onclick="processTransaction()" id="btn-submit" class="w-full bg-green-600 text-white py-3.5 rounded-xl font-bold text-base shadow-lg shadow-green-100 hover:bg-green-700 active:scale-95 transition-all disabled:opacity-50">
            KONFIRMASI BAYAR
        </button>
    </div>
</div>

<div id="customize-modal" class="fixed inset-0 z-[60] hidden">
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="closeCustomizeModal()"></div>
    <div class="absolute bottom-0 left-0 right-0 bg-white rounded-t-[2rem] p-6 pb-10 shadow-2xl transform transition-transform duration-300 translate-y-full" id="customize-content">
        <div class="w-10 h-1 bg-gray-200 rounded-full mx-auto mb-6"></div>

        <div class="mb-6">
            <h3 id="cust-menu-name" class="text-xl font-bold text-gray-800">Custom Menu</h3>
            <p id="cust-menu-price" class="text-green-600 font-bold">Rp 0</p>
        </div>

        <div class="space-y-6 max-h-[60vh] overflow-y-auto pr-2">
            <div id="addon-categories-container" class="space-y-6"></div>
        </div>

        <button onclick="confirmCustomize()" class="w-full bg-gray-900 text-white py-4 rounded-2xl font-bold mt-8 shadow-xl active:scale-95 transition-all">
            TAMBAH KE KERANJANG - <span id="cust-total-display">Rp 0</span>
        </button>
    </div>
</div>

<script>
    // ==========================================
    // 1. VARIABEL GLOBAL
    // ==========================================
    let cart = [];
    let selectedMethod = '';
    let isMember = false;
    const availableCoupons = @json($coupons);

    // ==========================================
    // LOGIKA BARU: CUSTOMIZATION & ADDONS
    // ==========================================
    let currentCustomizingItem = null;
    const allAddons = @json($addons); // Pastikan $addons dikirim dari controller kasir

    function updateQty(id, name, price, change) {
        if (change > 0) {
            // Jika tambah baru, buka modal kustomisasi dulu
            openCustomizeModal(id, name, price);
        } else {
            // Jika kurang, cari item terakhir yang sama id-nya di cart
            let lastIndex = -1;
            for (let i = cart.length - 1; i >= 0; i--) {
                if (cart[i].id === id) {
                    lastIndex = i;
                    break;
                }
            }
            if (lastIndex !== -1) {
                cart.splice(lastIndex, 1);
            }
            updateCardUI(id);
            updateFloatingCart();
        }
    }

    function openCustomizeModal(id, name, price) {
        currentCustomizingItem = {
            id,
            name,
            price,
            selectedAddons: []
        };
        document.getElementById('cust-menu-name').innerText = name;
        document.getElementById('cust-menu-price').innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(price);

        renderAddons(name); // Kirim nama menu untuk cek logic Free Swap

        const modal = document.getElementById('customize-modal');
        const content = document.getElementById('customize-content');
        modal.classList.remove('hidden');
        setTimeout(() => content.classList.remove('translate-y-full'), 10);
        calculateCustTotal();
    }

    function renderAddons(menuName) {
        const container = document.getElementById('addon-categories-container');
        container.innerHTML = '';

        // Grouping addons by category
        const categories = {
            'susu': 'Pilihan Susu',
            'matcha_base': 'Matcha Base',
            'sweetener': 'Pemanis',
            'topping': 'Topping Cookies'
        };

        // Cek apakah menu ini mengandung kata "Cookies" (Logic Free Swap)
        const isCookiesMenu = menuName.toLowerCase().includes('cookies');

        Object.keys(categories).forEach(catKey => {
            const filtered = allAddons.filter(a => a.category === catKey);
            if (filtered.length > 0) {
                let html = `<div><label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-3">${categories[catKey]}</label><div class="grid grid-cols-1 gap-2">`;

                filtered.forEach(addon => {
                    // LOGIC: Jika menu Cookies, maka Cookies pertama FREE
                    let displayPrice = addon.price;
                    if (isCookiesMenu && addon.category === 'topping') {
                        displayPrice = 0; // Tampilan visual saja, logic di calculate
                    }

                    html += `
                    <button onclick="toggleAddon(${addon.id}, '${catKey}')" id="addon-${addon.id}" class="addon-btn flex justify-between items-center p-3 rounded-xl border-2 border-gray-100 transition-all text-sm font-medium text-gray-600">
                        <span>${addon.name}</span>
                        <span class="text-xs font-bold ${displayPrice === 0 ? 'text-green-500' : 'text-gray-400'}">
                            ${displayPrice === 0 ? 'FREE' : '+Rp ' + new Intl.NumberFormat('id-ID').format(displayPrice)}
                        </span>
                    </button>
                `;
                });
                html += `</div></div>`;
                container.innerHTML += html;
            }
        });
    }

    function toggleAddon(addonId, category) {
        const addon = allAddons.find(a => a.id === addonId);

        // Cari apakah item ini sudah ada di daftar pilihan
        const index = currentCustomizingItem.selectedAddons.findIndex(a => a.id === addonId);

        if (['susu', 'matcha_base', 'sweetener'].includes(category)) {
            // --- LOGIC UNCHECK UNTUK PILIHAN TUNGGAL ---
            if (index > -1) {
                // Jika diklik lagi item yang sama, hapus pilihannya (uncheck)
                currentCustomizingItem.selectedAddons.splice(index, 1);
            } else {
                // Jika pilih item baru di kategori yang sama, hapus pilihan lama dulu
                currentCustomizingItem.selectedAddons = currentCustomizingItem.selectedAddons.filter(a => a.category !== category);
                currentCustomizingItem.selectedAddons.push(addon);
            }
        } else {
            // --- LOGIC UNTUK TOPPING (BISA BANYAK) ---
            if (index > -1) {
                currentCustomizingItem.selectedAddons.splice(index, 1);
            } else {
                currentCustomizingItem.selectedAddons.push(addon);
            }
        }

        // --- UPDATE UI BUTTONS ---
        // 1. Bersihkan semua class aktif dulu
        document.querySelectorAll('.addon-btn').forEach(btn => {
            btn.classList.remove('border-green-500', 'bg-green-50', 'text-green-700');
            btn.classList.add('border-gray-100');
        });

        // 2. Pasang class aktif hanya untuk yang ada di list selectedAddons
        currentCustomizingItem.selectedAddons.forEach(a => {
            const btn = document.getElementById(`addon-${a.id}`);
            if (btn) {
                btn.classList.add('border-green-500', 'bg-green-50', 'text-green-700');
                btn.classList.remove('border-gray-100');
            }
        });

        calculateCustTotal();
    }

    function calculateCustTotal() {
        let addonTotal = 0;
        const isCookiesMenu = currentCustomizingItem.name.toLowerCase().includes('cookies');
        let freeCookiesUsed = false;

        currentCustomizingItem.selectedAddons.forEach(addon => {
            // Logic Free Swap: Cookies pertama Rp 0 jika menu Cookies
            if (isCookiesMenu && addon.category === 'topping' && !freeCookiesUsed) {
                addonTotal += 0;
                freeCookiesUsed = true;
            } else {
                addonTotal += addon.price;
            }
        });

        const total = currentCustomizingItem.price + addonTotal;
        document.getElementById('cust-total-display').innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(total);
    }

    function confirmCustomize() {
        // Tambahkan item yang sudah dikustom ke cart
        cart.push({
            ...currentCustomizingItem,
            qty: 1,
            uniqueKey: Date.now() // Biar bisa bedain Matcha Latte (Oat) vs Matcha Latte (Fresh)
        });

        closeCustomizeModal();
        updateCardUI(currentCustomizingItem.id);
        updateFloatingCart();
    }

    function closeCustomizeModal() {
        const modal = document.getElementById('customize-modal');
        const content = document.getElementById('customize-content');
        content.classList.add('translate-y-full');
        setTimeout(() => modal.classList.add('hidden'), 300);
    }

    // Update UpdateCardUI agar menghitung total qty dari ID yang sama
    function updateCardUI(id) {
        const container = document.getElementById(`menu-action-${id}`);
        if (!container) return;

        const btnAdd = container.querySelector('.btn-add');
        const btnQty = container.querySelector('.btn-qty');
        const qtyDisplay = container.querySelector('.qty-display');

        let totalQty = cart.filter(i => i.id === id).length;

        if (totalQty > 0) {
            btnAdd.classList.add('hidden');
            btnQty.classList.remove('hidden');
            qtyDisplay.innerText = totalQty;
        } else {
            btnAdd.classList.remove('hidden');
            btnQty.classList.add('hidden');
        }
    }

    // Fungsi Update Floating Cart Bawah
    function updateFloatingCart() {
        let totalQty = cart.length; // Karena sekarang tiap baris kustom dianggap 1 unit unik
        let totalPrice = calculateNetTotal();

        const cartBar = document.getElementById('floating-cart');

        if (totalQty > 0) {
            cartBar.classList.remove('translate-y-20', 'opacity-0');
            document.getElementById('cart-count').innerText = totalQty;
            document.getElementById('cart-total').innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(totalPrice);
        } else {
            cartBar.classList.add('translate-y-20', 'opacity-0');
        }
    }

    // ==========================================
    // 3. LOGIKA MODAL CHECKOUT
    // ==========================================

    function openCheckoutModal() {
        const modal = document.getElementById('checkout-modal');
        const content = document.getElementById('checkout-content');

        applyCoupon();

        modal.classList.remove('hidden');
        setTimeout(() => content.classList.remove('translate-y-full'), 10);
    }

    function closeCheckoutModal() {
        const modal = document.getElementById('checkout-modal');
        const content = document.getElementById('checkout-content');
        content.classList.add('translate-y-full');
        setTimeout(() => modal.classList.add('hidden'), 300);
    }

    function toggleMember() {
        isMember = !isMember;
        const btn = document.getElementById('btn-member');
        if (isMember) {
            btn.classList.replace('bg-gray-100', 'bg-green-100');
            btn.classList.replace('text-gray-500', 'text-green-700');
            btn.innerText = '✓ Member';
        } else {
            btn.classList.replace('bg-green-100', 'bg-gray-100');
            btn.classList.replace('text-green-700', 'text-gray-500');
            btn.innerText = 'Bukan Member';
        }
    }

    function setPaymentMethod(method) {
        selectedMethod = method;

        document.querySelectorAll('.payment-opt').forEach(btn => {
            btn.classList.remove('border-green-500', 'bg-green-50', 'text-green-700', 'border-blue-500', 'bg-blue-50', 'text-blue-700');
            btn.classList.add('border-gray-200', 'text-gray-500');
        });

        if (method === 'Cash') {
            const btn = document.getElementById('btn-cash');
            btn.classList.remove('border-gray-200', 'text-gray-500');
            btn.classList.add('border-green-500', 'bg-green-50', 'text-green-700');
            document.getElementById('cash-section').classList.remove('hidden');
        } else {
            const btn = document.getElementById('btn-qris');
            btn.classList.remove('border-gray-200', 'text-gray-500');
            btn.classList.add('border-blue-500', 'bg-blue-50', 'text-blue-700');
            document.getElementById('cash-section').classList.add('hidden');
        }
    }

    function calculateChange() {
        let totalTagihan = calculateNetTotal();

        // 2. Ambil nominal uang yang diterima
        let received = parseInt(document.getElementById('cash-amount').value) || 0;

        // 3. Hitung Selisih
        let change = received - totalTagihan;

        // 4. Update Tampilan Kembalian
        document.getElementById('change-display').innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.max(0, change));

        // 5. Validasi Tombol Bayar
        const btnSubmit = document.getElementById('btn-submit');
        if (selectedMethod === 'Cash' && change < 0) {
            btnSubmit.disabled = true;
            btnSubmit.classList.add('opacity-50');
            btnSubmit.innerText = 'Uang Kurang!';
        } else {
            btnSubmit.disabled = false;
            btnSubmit.classList.remove('opacity-50');
            btnSubmit.innerText = 'KONFIRMASI BAYAR';
        }
    }

    // ==========================================
    // 4. SUBMIT TRANSAKSI KE LARAVEL
    // ==========================================
    function processTransaction() {
        if (!selectedMethod) {
            Swal.fire({
                icon: 'warning',
                title: 'Oops...',
                text: 'Pilih metode pembayaran dulu, Bro!',
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000
            });
            return;
        }

        const btnSubmit = document.getElementById('btn-submit');
        btnSubmit.disabled = true;
        btnSubmit.innerText = 'Memproses...';

        let totalPrice = calculateNetTotal();

        let cashReceived = selectedMethod === 'Cash' ? parseInt(document.getElementById('cash-amount').value) : 0;

        // Ambil Nama Pembeli
        let customerName = document.getElementById('customer-name').value || 'Umum';

        // --- AMBIL MEMBER ID DARI INPUT HIDDEN ---
        let memberId = document.getElementById('selected-member-id').value || null;
        let selectedCoupon = getSelectedCoupon();

        const payload = {
            pembeli: customerName,
            member_id: memberId, // SEKARANG SUDAH TERKIRIM KE BACKEND
            coupon_id: selectedCoupon ? selectedCoupon.id : null,
            total_amount: totalPrice,
            payment_method: selectedMethod,
            cash_received: cashReceived,
            items: cart.map(item => {
                let addonTotal = item.selectedAddons.reduce((s, a) => s + a.price, 0);
                if (item.name.toLowerCase().includes('cookies')) {
                    let hasTopping = item.selectedAddons.find(a => a.category === 'topping');
                    if (hasTopping) addonTotal = Math.max(0, addonTotal - 2000);
                }

                return {
                    menu_item_id: item.id,
                    quantity: 1,
                    price: item.price,
                    subtotal: item.price + addonTotal, // Ini subtotal final per cup
                    addons: item.selectedAddons // Sertakan data addon-nya
                };
            }),
            _token: '{{ csrf_token() }}'
        };

        fetch('{{ route("kasir.store") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify(payload)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    closeCheckoutModal();

                    // Modifikasi pesan sukses jika dia member
                    let successMessage = data.change > 0 ?
                        'Kembalian: Rp ' + new Intl.NumberFormat('id-ID').format(data.change) :
                        'Terima kasih!';

                    if (memberId) {
                        successMessage += ' (+10 Poin Berhasil Ditambahkan)';
                    }

                    Swal.fire({
                        title: 'Transaksi Berhasil!',
                        text: successMessage,
                        icon: 'success',
                        timer: 2000,
                        showConfirmButton: false,
                        timerProgressBar: true
                    }).then(() => {
                        window.location.href = "{{ route('laporan.index') }}";
                    });

                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: data.message
                    });
                    btnSubmit.disabled = false;
                    btnSubmit.innerText = 'COBA LAGI';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Terjadi kesalahan sistem'
                });
                btnSubmit.disabled = false;
            });
    }

    // Jam Realtime
    setInterval(() => {
        const now = new Date();
        const el = document.getElementById('clock');
        if (el) el.innerText = now.toLocaleTimeString('id-ID', {
            hour: '2-digit',
            minute: '2-digit'
        });
    }, 1000);

    let debounceTimer;

    function searchMember(query) {
        clearTimeout(debounceTimer);
        const resultsDiv = document.getElementById('member-results');
        const badge = document.getElementById('member-badge');

        if (query.length < 3) {
            resultsDiv.classList.add('hidden');
            badge.classList.add('hidden');
            document.getElementById('selected-member-id').value = '';
            return;
        }

        // Kasih delay biar nggak beratin server (Debounce)
        debounceTimer = setTimeout(() => {
            fetch(`/api/check-member?query=${query}`)
                .then(res => res.json())
                .then(data => {
                    if (data.exists) {
                        resultsDiv.classList.remove('hidden');
                        resultsDiv.innerHTML = `
                        <div onclick="selectMember('${data.id}', '${data.name}')" class="p-3 hover:bg-green-50 cursor-pointer flex justify-between items-center border-b border-gray-50 last:border-0">
                            <div>
                                <p class="text-sm font-bold text-gray-800">${data.name}</p>
                            </div>
                            <span class="text-[10px] font-bold text-green-600 bg-green-100 px-2 py-1 rounded-full">${data.points} Poin</span>
                        </div>
                    `;
                    } else {
                        resultsDiv.classList.add('hidden');
                    }
                });
        }, 300);
    }

    function selectMember(id, name) {
        document.getElementById('customer-name').value = name;
        document.getElementById('selected-member-id').value = id;
        document.getElementById('member-results').classList.add('hidden');
        document.getElementById('member-badge').classList.remove('hidden');
        document.getElementById('member-badge').classList.add('flex');
    }

    function calculateItemTotal(item) {
        let addonTotal = item.selectedAddons.reduce((sum, addon) => sum + addon.price, 0);

        if (item.name.toLowerCase().includes('cookies')) {
            let hasTopping = item.selectedAddons.find(addon => addon.category === 'topping');
            if (hasTopping) {
                addonTotal = Math.max(0, addonTotal - 2000);
            }
        }

        return item.price + addonTotal;
    }

    function calculateCartSubtotal() {
        return cart.reduce((sum, item) => sum + calculateItemTotal(item), 0);
    }

    function getSelectedCoupon() {
        const couponId = parseInt(document.getElementById('coupon-select')?.value || 0, 10);
        if (!couponId) {
            return null;
        }

        return availableCoupons.find(coupon => coupon.id === couponId) || null;
    }

    function calculateDiscountAmount() {
        const subtotal = calculateCartSubtotal();
        const coupon = getSelectedCoupon();

        if (!coupon) {
            return 0;
        }

        return Math.min(Number(coupon.amount), subtotal);
    }

    function calculateNetTotal() {
        return calculateCartSubtotal() - calculateDiscountAmount();
    }

    function applyCoupon() {
        const subtotal = calculateCartSubtotal();
        const discount = calculateDiscountAmount();
        const total = subtotal - discount;
        const coupon = getSelectedCoupon();

        document.getElementById('modal-subtotal').innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(subtotal);
        document.getElementById('modal-discount').innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(discount);
        document.getElementById('modal-total').innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(total);

        const couponHint = document.getElementById('coupon-hint');
        if (coupon) {
            couponHint.innerText = `${coupon.name} aktif. Potongan Rp ${new Intl.NumberFormat('id-ID').format(discount)}.`;
        } else {
            couponHint.innerText = 'Default tanpa potongan. Pilih kupon jika diperlukan.';
        }

        calculateChange();
        updateFloatingCart();
    }
</script>

@endsection
