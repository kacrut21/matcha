<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Kasir V2 Mockup - MatchaBoy</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        * { -webkit-tap-highlight-color: transparent; }
        .cart-slide { transition: transform 0.35s cubic-bezier(0.4,0,0.2,1), opacity 0.3s ease; }
        .fade-in { animation: fadeIn 0.25s ease-out; }
        @keyframes fadeIn { from { opacity:0; transform:translateY(8px); } to { opacity:1; transform:translateY(0); } }
        @keyframes pop { 0% { transform:scale(0.9); } 50% { transform:scale(1.05); } 100% { transform:scale(1); } }
        .pop { animation: pop 0.25s ease-out; }
        .scrollbar-hide::-webkit-scrollbar { display: none; }
        .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="bg-gray-50 font-sans">

{{-- ===== HEADER ===== --}}
<div class="bg-white px-4 py-3 shadow-sm sticky top-0 z-30 border-b border-gray-100">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-xl font-bold text-gray-800">Kasir MatchaBoy <span class="text-[10px] bg-purple-100 text-purple-600 px-2 py-0.5 rounded-full font-black ml-1">V2 MOCKUP</span></h1>
            <p class="text-xs text-gray-400">Data dummy — tidak tersimpan ke database</p>
        </div>
        <a href="/kasir" class="text-xs text-gray-400 hover:text-gray-600 underline">← Kasir Asli</a>
    </div>
</div>

{{-- ===== MENU GRID ===== --}}
<div class="p-4 pb-4" id="menu-grid">
    <div class="grid grid-cols-2 gap-3" id="menu-container"></div>
</div>

{{-- ===== CART REVIEW PANEL (Bottom Sheet) ===== --}}
<div id="cart-panel" class="fixed bottom-0 left-0 right-0 z-40 cart-slide" style="transform: translateY(100%);">
    {{-- Collapsed Bar --}}
    <div id="cart-bar" onclick="toggleCartPanel()" class="bg-gray-900 text-white px-4 py-3 rounded-t-2xl shadow-2xl cursor-pointer flex justify-between items-center">
        <div class="flex items-center gap-3">
            <div class="bg-green-500 w-9 h-9 flex items-center justify-center rounded-full font-bold text-sm shadow-lg" id="cart-badge">0</div>
            <div>
                <span class="text-xs text-gray-400">Keranjang</span>
                <div class="font-bold text-lg leading-none" id="cart-bar-total">Rp 0</div>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <i class="fas fa-chevron-up text-gray-400 transition-transform duration-300" id="cart-chevron"></i>
        </div>
    </div>

    {{-- Expanded Cart --}}
    <div id="cart-body" class="bg-white border-t border-gray-100 max-h-[55vh] overflow-y-auto scrollbar-hide" style="display:none;">
        <div class="px-4 py-3 border-b border-gray-50 flex justify-between items-center">
            <h3 class="font-bold text-gray-700 text-sm">Detail Pesanan</h3>
            <button onclick="clearCart()" class="text-[10px] font-bold text-red-400 hover:text-red-600 uppercase tracking-wider">Hapus Semua</button>
        </div>
        <div id="cart-items" class="divide-y divide-gray-50"></div>
        <div class="p-4 space-y-2 bg-gray-50/50">
            <div class="flex justify-between text-sm"><span class="text-gray-500">Subtotal</span><span class="font-bold text-gray-700" id="cart-subtotal">Rp 0</span></div>
            <div class="flex justify-between text-sm"><span class="text-red-500">Potongan</span><span class="font-bold text-red-500" id="cart-discount">Rp 0</span></div>
            <div class="flex justify-between items-center bg-green-50 -mx-4 px-4 py-3 border-y border-green-100">
                <span class="text-green-800 text-sm font-medium">Total Tagihan</span>
                <span class="text-xl font-extrabold text-green-700" id="cart-total">Rp 0</span>
            </div>
        </div>
        <div class="p-4 pt-2">
            <button onclick="openCheckout()" class="w-full bg-green-600 text-white py-3.5 rounded-xl font-bold text-base shadow-lg shadow-green-100 hover:bg-green-700 active:scale-95 transition-all">
                <i class="fas fa-cash-register mr-2"></i> LANJUT BAYAR
            </button>
        </div>
    </div>
</div>

{{-- ===== CUSTOMIZE MODAL ===== --}}
<div id="customize-modal" class="fixed inset-0 z-[60] hidden">
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="closeCustomize()"></div>
    <div class="absolute bottom-0 left-0 right-0 bg-white rounded-t-[2rem] p-6 pb-10 shadow-2xl transform transition-transform duration-300 translate-y-full max-h-[80vh] overflow-y-auto" id="customize-content">
        <div class="w-10 h-1 bg-gray-200 rounded-full mx-auto mb-5"></div>
        <div class="mb-5">
            <h3 id="cust-name" class="text-xl font-bold text-gray-800"></h3>
            <p id="cust-price" class="text-green-600 font-bold"></p>
        </div>
        <div id="addon-container" class="space-y-5"></div>
        <button onclick="confirmCustomize()" class="w-full bg-gray-900 text-white py-4 rounded-2xl font-bold mt-6 shadow-xl active:scale-95 transition-all">
            TAMBAH KE KERANJANG — <span id="cust-total">Rp 0</span>
        </button>
    </div>
</div>

{{-- ===== CHECKOUT MODAL (Dummy) ===== --}}
<div id="checkout-modal" class="fixed inset-0 z-[70] hidden">
    <div class="absolute inset-0 bg-black/50" onclick="closeCheckout()"></div>
    <div class="absolute bottom-0 left-0 right-0 bg-white rounded-t-[2rem] p-5 pb-8 shadow-2xl transform transition-transform duration-300 translate-y-full max-h-[90vh] overflow-y-auto" id="checkout-content">
        <div class="w-10 h-1 bg-gray-200 rounded-full mx-auto mb-4"></div>
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold text-gray-800">Pembayaran</h3>
            <button onclick="closeCheckout()" class="text-gray-400"><i class="fas fa-times text-lg"></i></button>
        </div>
        <div class="mb-4">
            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Data Pelanggan</label>
            <input type="text" id="co-customer" placeholder="Masukkan Nama..." class="w-full p-3 bg-gray-50 border rounded-xl text-sm outline-none">
        </div>
        <div class="bg-gray-50 px-4 py-3 rounded-xl mb-4 border space-y-2">
            <div class="flex justify-between text-sm"><span class="text-gray-500">Subtotal</span><span class="font-bold" id="co-subtotal">Rp 0</span></div>
            <div class="flex justify-between text-sm"><span class="text-red-500">Potongan</span><span class="font-bold text-red-500">Rp 0</span></div>
        </div>
        <div class="bg-green-50 px-4 py-3 rounded-xl mb-4 flex justify-between items-center border border-green-100">
            <span class="text-green-800 text-sm font-medium">Total Tagihan</span>
            <span class="text-xl font-extrabold text-green-700" id="co-total">Rp 0</span>
        </div>
        <div class="mb-4">
            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Metode Bayar</label>
            <div class="grid grid-cols-2 gap-2">
                <button onclick="setPayment('QRIS')" id="pay-qris" class="pay-btn p-2.5 rounded-xl border-2 border-gray-100 font-bold text-gray-500 text-sm flex items-center justify-center gap-2"><i class="fas fa-qrcode text-xs"></i> QRIS</button>
                <button onclick="setPayment('Cash')" id="pay-cash" class="pay-btn p-2.5 rounded-xl border-2 border-gray-100 font-bold text-gray-500 text-sm flex items-center justify-center gap-2"><i class="fas fa-money-bill-wave text-xs"></i> Tunai</button>
            </div>
        </div>
        <button onclick="submitMockup()" class="w-full bg-green-600 text-white py-3.5 rounded-xl font-bold text-base shadow-lg hover:bg-green-700 active:scale-95 transition-all">KONFIRMASI BAYAR (DUMMY)</button>
    </div>
</div>

<script>
// ============================================
// DUMMY DATA
// ============================================
const MENUS = [
    { id:1, name:'Matcha Latte', price:15000 },
    { id:2, name:'Matcha Cookies Cream', price:18000 },
    { id:3, name:'Matcha Aren', price:16000 },
    { id:4, name:'Matcha Strawberry', price:17000 },
    { id:5, name:'Matcha Red Velvet', price:18000 },
    { id:6, name:'Matcha Taro', price:17000 },
];

const ADDONS = [
    { id:1, name:'Fresh Milk', category:'susu', price:0 },
    { id:2, name:'Oat Milk', category:'susu', price:3000 },
    { id:3, name:'Coconut Milk', category:'susu', price:2000 },
    { id:4, name:'Regular Matcha', category:'matcha_base', price:0 },
    { id:5, name:'Premium Uji', category:'matcha_base', price:5000 },
    { id:6, name:'Gula Aren', category:'sweetener', price:0 },
    { id:7, name:'Brown Sugar', category:'sweetener', price:2000 },
    { id:8, name:'Boba', category:'topping', price:3000 },
    { id:9, name:'Cookies Crumble', category:'topping', price:2000 },
    { id:10, name:'Cheese Foam', category:'topping', price:4000 },
];

const CATEGORIES = {
    susu: 'Pilihan Susu',
    matcha_base: 'Matcha Base',
    sweetener: 'Pemanis',
    topping: 'Topping'
};

let cart = [];
let cartOpen = false;
let custItem = null;
let selectedPayment = '';
const fmt = n => 'Rp ' + new Intl.NumberFormat('id-ID').format(n);

// ============================================
// RENDER MENU GRID
// ============================================
function renderMenus() {
    const c = document.getElementById('menu-container');
    c.innerHTML = MENUS.map(m => `
        <div class="bg-white p-3 rounded-2xl shadow-[0_2px_8px_rgba(0,0,0,0.05)] border border-transparent hover:border-green-400 transition-all flex flex-col">
            <div class="flex-1">
                <h3 class="font-bold text-gray-800 text-sm leading-snug mb-1">${m.name}</h3>
                <div class="text-green-600 font-bold text-sm">${fmt(m.price)}</div>
            </div>
            <div class="mt-3 grid grid-cols-2 gap-2">
                <button onclick="quickAdd(${m.id})" class="bg-green-50 text-green-700 py-2 rounded-xl font-bold text-xs hover:bg-green-600 hover:text-white active:scale-95 transition-all flex justify-center items-center gap-1.5">
                    <i class="fas fa-plus text-[10px]"></i> Quick
                </button>
                <button onclick="openCustomize(${m.id})" class="bg-gray-100 text-gray-600 py-2 rounded-xl font-bold text-xs hover:bg-gray-700 hover:text-white active:scale-95 transition-all flex justify-center items-center gap-1.5">
                    <i class="fas fa-sliders text-[10px]"></i> Custom
                </button>
            </div>
        </div>
    `).join('');
}

// ============================================
// QUICK ADD (Default — tanpa addon)
// ============================================
function quickAdd(menuId) {
    const m = MENUS.find(x => x.id === menuId);
    cart.push({ uid: Date.now(), menuId: m.id, name: m.name, price: m.price, addons: [], total: m.price });
    refreshCart();
    showToast(`${m.name} ditambahkan`);
}

// ============================================
// CUSTOMIZE MODAL
// ============================================
function openCustomize(menuId) {
    const m = MENUS.find(x => x.id === menuId);
    custItem = { menuId: m.id, name: m.name, price: m.price, selectedAddons: [] };
    document.getElementById('cust-name').innerText = m.name;
    document.getElementById('cust-price').innerText = fmt(m.price);
    renderAddonPicker();
    updateCustTotal();

    const modal = document.getElementById('customize-modal');
    const content = document.getElementById('customize-content');
    modal.classList.remove('hidden');
    setTimeout(() => content.classList.remove('translate-y-full'), 10);
}

function renderAddonPicker() {
    const c = document.getElementById('addon-container');
    c.innerHTML = '';
    Object.keys(CATEGORIES).forEach(cat => {
        const items = ADDONS.filter(a => a.category === cat);
        if (!items.length) return;
        let html = `<div><label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">${CATEGORIES[cat]}</label><div class="grid grid-cols-1 gap-2">`;
        items.forEach(a => {
            html += `<button onclick="toggleAddon(${a.id},'${cat}')" id="abtn-${a.id}" class="abtn flex justify-between items-center p-3 rounded-xl border-2 border-gray-100 text-sm font-medium text-gray-600 transition-all">
                <span>${a.name}</span>
                <span class="text-xs font-bold ${a.price===0?'text-green-500':'text-gray-400'}">${a.price===0?'FREE':'+'+fmt(a.price)}</span>
            </button>`;
        });
        html += '</div></div>';
        c.innerHTML += html;
    });
}

function toggleAddon(addonId, category) {
    const addon = ADDONS.find(a => a.id === addonId);
    const idx = custItem.selectedAddons.findIndex(a => a.id === addonId);

    if (['susu','matcha_base','sweetener'].includes(category)) {
        if (idx > -1) { custItem.selectedAddons.splice(idx,1); }
        else {
            custItem.selectedAddons = custItem.selectedAddons.filter(a => a.category !== category);
            custItem.selectedAddons.push(addon);
        }
    } else {
        if (idx > -1) custItem.selectedAddons.splice(idx,1);
        else custItem.selectedAddons.push(addon);
    }

    document.querySelectorAll('.abtn').forEach(b => {
        b.classList.remove('border-green-500','bg-green-50','text-green-700');
        b.classList.add('border-gray-100');
    });
    custItem.selectedAddons.forEach(a => {
        const b = document.getElementById(`abtn-${a.id}`);
        if(b) { b.classList.add('border-green-500','bg-green-50','text-green-700'); b.classList.remove('border-gray-100'); }
    });
    updateCustTotal();
}

function updateCustTotal() {
    const addonTotal = custItem.selectedAddons.reduce((s,a) => s+a.price, 0);
    document.getElementById('cust-total').innerText = fmt(custItem.price + addonTotal);
}

function confirmCustomize() {
    const addonTotal = custItem.selectedAddons.reduce((s,a) => s+a.price, 0);
    cart.push({
        uid: Date.now(),
        menuId: custItem.menuId,
        name: custItem.name,
        price: custItem.price,
        addons: [...custItem.selectedAddons],
        total: custItem.price + addonTotal
    });
    closeCustomize();
    refreshCart();
    showToast(`${custItem.name} (custom) ditambahkan`);
}

function closeCustomize() {
    const content = document.getElementById('customize-content');
    content.classList.add('translate-y-full');
    setTimeout(() => document.getElementById('customize-modal').classList.add('hidden'), 300);
}

// ============================================
// DUPLICATE ITEM (Fitur Kunci!)
// ============================================
function duplicateItem(uid) {
    const item = cart.find(i => i.uid === uid);
    if (!item) return;
    cart.push({ ...item, uid: Date.now(), addons: [...item.addons] });
    refreshCart();
    showToast(`${item.name} diduplikat!`);
}

// ============================================
// REMOVE ITEM
// ============================================
function removeItem(uid) {
    cart = cart.filter(i => i.uid !== uid);
    refreshCart();
}

function clearCart() {
    if (!cart.length) return;
    Swal.fire({ title:'Hapus semua?', icon:'warning', showCancelButton:true, confirmButtonText:'Ya, hapus', cancelButtonText:'Batal', confirmButtonColor:'#dc2626' })
    .then(r => { if(r.isConfirmed) { cart=[]; refreshCart(); }});
}

// ============================================
// CART PANEL
// ============================================
function refreshCart() {
    const panel = document.getElementById('cart-panel');
    const itemsDiv = document.getElementById('cart-items');
    const badge = document.getElementById('cart-badge');
    const barTotal = document.getElementById('cart-bar-total');

    if (cart.length === 0) {
        panel.style.transform = 'translateY(100%)';
        cartOpen = false;
        return;
    }

    panel.style.transform = 'translateY(0)';
    badge.innerText = cart.length;

    const subtotal = cart.reduce((s,i) => s+i.total, 0);
    barTotal.innerText = fmt(subtotal);
    document.getElementById('cart-subtotal').innerText = fmt(subtotal);
    document.getElementById('cart-discount').innerText = 'Rp 0';
    document.getElementById('cart-total').innerText = fmt(subtotal);

    // Group items by menuId+addons signature for display
    itemsDiv.innerHTML = cart.map((item, idx) => {
        const addonText = item.addons.length ? item.addons.map(a => a.name).join(', ') : 'Default';
        return `
        <div class="px-4 py-3 flex items-start gap-3 fade-in">
            <div class="w-8 h-8 rounded-lg bg-green-100 text-green-600 flex items-center justify-center font-bold text-xs shrink-0 mt-0.5">${idx+1}</div>
            <div class="flex-1 min-w-0">
                <p class="font-bold text-gray-800 text-sm truncate">${item.name}</p>
                <p class="text-[11px] text-gray-400 truncate">${addonText}</p>
                <p class="text-green-600 font-bold text-xs mt-0.5">${fmt(item.total)}</p>
            </div>
            <div class="flex items-center gap-1.5 shrink-0">
                <button onclick="duplicateItem(${item.uid})" title="Duplikat" class="w-8 h-8 rounded-lg bg-blue-50 text-blue-500 hover:bg-blue-500 hover:text-white flex items-center justify-center transition-all active:scale-90">
                    <i class="fas fa-copy text-xs"></i>
                </button>
                <button onclick="removeItem(${item.uid})" title="Hapus" class="w-8 h-8 rounded-lg bg-red-50 text-red-400 hover:bg-red-500 hover:text-white flex items-center justify-center transition-all active:scale-90">
                    <i class="fas fa-trash text-xs"></i>
                </button>
            </div>
        </div>`;
    }).join('');
}

function toggleCartPanel() {
    cartOpen = !cartOpen;
    const body = document.getElementById('cart-body');
    const chevron = document.getElementById('cart-chevron');
    if (cartOpen) {
        body.style.display = 'block';
        chevron.style.transform = 'rotate(180deg)';
    } else {
        body.style.display = 'none';
        chevron.style.transform = 'rotate(0)';
    }
}

// ============================================
// CHECKOUT (Dummy)
// ============================================
function openCheckout() {
    if (!cart.length) return;
    const subtotal = cart.reduce((s,i) => s+i.total, 0);
    document.getElementById('co-subtotal').innerText = fmt(subtotal);
    document.getElementById('co-total').innerText = fmt(subtotal);

    const modal = document.getElementById('checkout-modal');
    const content = document.getElementById('checkout-content');
    modal.classList.remove('hidden');
    setTimeout(() => content.classList.remove('translate-y-full'), 10);
}

function closeCheckout() {
    const content = document.getElementById('checkout-content');
    content.classList.add('translate-y-full');
    setTimeout(() => document.getElementById('checkout-modal').classList.add('hidden'), 300);
}

function setPayment(method) {
    selectedPayment = method;
    document.querySelectorAll('.pay-btn').forEach(b => {
        b.classList.remove('border-green-500','bg-green-50','text-green-700','border-blue-500','bg-blue-50','text-blue-700');
        b.classList.add('border-gray-100','text-gray-500');
    });
    const btn = document.getElementById(method==='QRIS'?'pay-qris':'pay-cash');
    const cls = method==='QRIS' ? ['border-blue-500','bg-blue-50','text-blue-700'] : ['border-green-500','bg-green-50','text-green-700'];
    btn.classList.remove('border-gray-100','text-gray-500');
    btn.classList.add(...cls);
}

function submitMockup() {
    if (!selectedPayment) {
        Swal.fire({ icon:'warning', title:'Pilih metode bayar dulu!', toast:true, position:'top-end', timer:2000, showConfirmButton:false });
        return;
    }
    closeCheckout();
    Swal.fire({
        title:'Transaksi Berhasil! (DUMMY)',
        text:`${cart.length} cup — ${fmt(cart.reduce((s,i)=>s+i.total,0))} via ${selectedPayment}`,
        icon:'success', timer:2500, showConfirmButton:false, timerProgressBar:true
    }).then(() => { cart=[]; selectedPayment=''; refreshCart(); });
}

// ============================================
// TOAST
// ============================================
function showToast(msg) {
    Swal.fire({ toast:true, position:'top', icon:'success', title:msg, showConfirmButton:false, timer:1200,
        customClass:{ popup:'!text-sm !py-2' } });
}

// ============================================
// INIT
// ============================================
renderMenus();
</script>
</body>
</html>
