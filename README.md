# 🍵 MatchaBoy POS System

> Sistem Point of Sale (POS) lengkap untuk bisnis minuman matcha, dibangun dengan Laravel 12.

---

## 📋 Daftar Isi

- [Tentang Aplikasi](#tentang-aplikasi)
- [Tech Stack](#tech-stack)
- [Fitur Utama](#fitur-utama)
- [Arsitektur Sistem](#arsitektur-sistem)
- [Instalasi](#instalasi)
- [Struktur Database](#struktur-database)
- [Routing & API](#routing--api)
- [Hak Akses (Role)](#hak-akses-role)
- [Modul Aplikasi](#modul-aplikasi)

---

## Tentang Aplikasi

**MatchaBoy** adalah aplikasi POS berbasis web yang dirancang khusus untuk bisnis minuman matcha. Aplikasi ini mencakup pengelolaan kasir, inventori bahan baku, manajemen menu & resep, sistem member & poin, kupon diskon, pencatatan pengeluaran, integrasi order Shopee, laporan keuangan executive, dan chatbot pengecekan data.

**Database:** `math9527_matchaboy_db` (MySQL)
**Timezone:** `Asia/Jakarta`

---

## Tech Stack

| Layer | Teknologi |
|-------|-----------|
| **Framework** | Laravel 12 (PHP 8.2+) |
| **Database** | MySQL |
| **Frontend Admin** | Tailwind CSS (CDN), Font Awesome, Chart.js |
| **Frontend Kasir** | Blade Templates (standalone) |
| **Build Tool** | Vite 7 + Tailwind CSS v4 |
| **Queue** | Database Driver |
| **Cache** | Database Driver |
| **Session** | File Driver |

---

## Fitur Utama

### 🛒 Kasir (POS)
- Tampilan menu dengan gambar & harga
- Sistem add-on/topping (mode: **add** atau **replace**)
- Pembayaran **Cash** & **QRIS** dengan kalkulasi kembalian
- Pencarian & integrasi **Member** (auto +10 poin per transaksi)
- Aplikasi **kupon diskon** otomatis per hari (contoh: Jumat)
- Validasi resep bahan sebelum transaksi diproses
- **Auto-decrement stok** bahan baku saat transaksi berhasil
- Notifikasi stok bahan menipis (low stock alert)

### 📦 Manajemen Inventori
- CRUD bahan baku dengan kategori (`susu`, `matcha_base`, `sweetener`, `topping`, `cup`, `other`)
- Stok minimum & peringatan otomatis (low stock scope)
- Pemotongan stok otomatis berdasarkan resep menu
- Add-on dengan mode inventori: **add** (tambahan) atau **replace** (ganti bahan dasar)
- Restorasi stok otomatis saat transaksi dihapus

### 🍹 Manajemen Menu & Resep
- CRUD menu dengan gambar, harga jual, harga modal (HPP), urutan tampil, status aktif
- Pengaturan resep per menu (mapping menu → bahan baku + jumlah)
- CRUD add-on/topping dengan kategori, harga, cost price, dan mapping ke bahan baku

### 👥 Sistem Member
- Registrasi member (nama, telepon)
- Sistem poin loyalty (+10 poin per transaksi)
- Pencarian member di kasir (by nama/telepon)
- Activity log member (create, update, delete) dengan pencatatan siapa yang mengubah

### 🎫 Sistem Kupon
- CRUD kupon diskon (nama, nominal, status aktif)
- Auto-apply kupon berdasarkan hari (`auto_apply_day`, contoh: 5 = Jumat)
- Diskon teraplikasi di kasir dan tercatat di transaksi

### 🛍️ Integrasi Shopee
- Input order dari Shopee Food secara manual
- Kalkulasi otomatis: gross amount, net received, platform fee
- Pemotongan stok bahan baku sama seperti transaksi offline
- Source transaksi ditandai sebagai `shopee`

### 💰 Laporan Keuangan
- **Halaman Laporan Kasir** — ringkasan harian: omset, pengeluaran, laba bersih, detail per transaksi + addons
- **Executive Summary** (Admin) — revenue breakdown: Cash, QRIS, Shopee; HPP, expense, net profit; top 5 menu terlaris (Chart.js); filter rentang tanggal
- **Export Excel** (.xls) — rekap transaksi per cup dengan detail potongan
- **Dashboard Admin** — grafik 7 hari terakhir (pemasukan vs pengeluaran)

### 💸 Pencatatan Pengeluaran
- CRUD pengeluaran dengan kategori, deskripsi, nominal, tanggal, notes
- CRUD kategori pengeluaran (dengan proteksi hapus jika masih ada data terkait)
- Filter berdasarkan rentang tanggal

### 🤖 ChatBot (Check Data)
- Cek stok bahan baku dengan status (Aman/Wajib Beli)
- Cek penjualan hari ini (total cup & omset)
- Cek pengeluaran hari ini (total & rincian)

### 👨‍💼 Manajemen User Admin
- CRUD user admin dengan role: **executive** dan **staff**
- Proteksi: executive terakhir tidak bisa dihapus/diturunkan
- Proteksi: akun yang sedang login tidak bisa dihapus sendiri

---

## Arsitektur Sistem

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── KasirController.php         # POS & transaksi
│   │   ├── AdminAuthController.php     # Login/logout admin
│   │   ├── AdminUserController.php     # CRUD user admin
│   │   ├── MenuAdminController.php     # CRUD menu
│   │   ├── RecipeController.php        # Resep menu
│   │   ├── IngredientController.php    # CRUD bahan baku
│   │   ├── AddOnController.php         # CRUD topping/add-on
│   │   ├── ExpenseController.php       # CRUD pengeluaran
│   │   ├── ExpenseCategoryController.php # Kategori pengeluaran
│   │   ├── LaporanController.php       # Laporan kasir
│   │   ├── ReportController.php        # Executive summary + export
│   │   ├── MemberController.php        # CRUD member + log
│   │   ├── CouponController.php        # CRUD kupon
│   │   ├── ShopeeOrderController.php   # Input order Shopee
│   │   └── ChatBotController.php       # Chatbot cek data
│   └── Middleware/
│       └── EnsureUserRole.php          # Role-based access
├── Models/
│   ├── User.php                # User admin (executive/staff)
│   ├── MenuItem.php            # Menu minuman
│   ├── Ingredient.php          # Bahan baku
│   ├── AddOn.php               # Topping/add-on
│   ├── Transaction.php         # Header transaksi
│   ├── TransactionItem.php     # Detail item transaksi
│   ├── TransactionItemAddon.php # Add-on per item transaksi
│   ├── Member.php              # Data member
│   ├── MemberActivityLog.php   # Log aktivitas member
│   ├── Expense.php             # Pengeluaran
│   ├── ExpenseCategory.php     # Kategori pengeluaran
│   └── Coupon.php              # Kupon diskon
├── Services/
│   └── InventoryService.php    # Logic pemotongan/restorasi stok
└── Providers/
    └── AppServiceProvider.php  # View composer low stock alert
```

---

## Instalasi

### Prasyarat
- PHP 8.2+
- Composer
- Node.js & NPM
- MySQL

### Langkah Instalasi

```bash
# 1. Clone repository
git clone <repo-url> matchasans
cd matchasans

# 2. Install dependencies (otomatis via composer script)
composer setup

# ATAU manual:
composer install
cp .env.example .env
php artisan key:generate

# 3. Konfigurasi database di .env
# DB_DATABASE=math9527_matchaboy_db
# DB_USERNAME=root
# DB_PASSWORD=123456

# 4. Jalankan migrasi & seeder
php artisan migrate
php artisan db:seed --class=AdminUsersSeeder

# 5. Build frontend
npm install
npm run build

# 6. Jalankan server
php artisan serve
```

### Akun Default (Seeder)

| Role | Email | Password |
|------|-------|----------|
| Executive | `executive@matchaboy.local` | `password123` |
| Staff | `staff@matchaboy.local` | `password123` |

### Development Mode
```bash
composer dev
# Menjalankan: php artisan serve + queue:listen + pail + vite dev secara bersamaan
```

---

## Struktur Database

### Tabel Utama

| Tabel | Deskripsi |
|-------|-----------|
| `users` | User admin (name, email, password, role) |
| `menu_items` | Menu minuman (name, selling_price, cost_price, is_active, gambar, urut) |
| `ingredients` | Bahan baku (name, unit, inventory_category, stock, min_stock) |
| `menu_ingredients` | Resep: mapping menu → bahan baku (menu_item_id, ingredient_id, amount) |
| `add_ons` | Topping/add-on (name, category, price, cost_price, inventory_mode, ingredient_id, ingredient_amount) |
| `transactions` | Header transaksi (transaction_code, member_id, coupon_id, pembeli, total_amount, payment_method, cash_received, change_amount, source, gross_amount, platform_fee, discount_amount) |
| `transaction_items` | Detail item (transaction_id, menu_item_id, quantity, price, subtotal) |
| `transaction_item_addons` | Add-on per item (transaction_item_id, add_on_id, name, category, inventory_mode, ingredient_id, ingredient_amount, price) |
| `members` | Data member (name, phone, points) |
| `member_activity_logs` | Log aktivitas member (member_id, user_id, action, before_data, after_data) |
| `coupons` | Kupon diskon (name, amount, auto_apply_day, is_active) |
| `expenses` | Pengeluaran (category_id, description, amount, expense_date, notes) |
| `expense_categories` | Kategori pengeluaran (name) |

### Entity Relationship

```
menu_items ──1:N── menu_ingredients ──N:1── ingredients
menu_items ──1:N── transaction_items ──N:1── transactions
transaction_items ──1:N── transaction_item_addons
transactions ──N:1── members
transactions ──N:1── coupons
expenses ──N:1── expense_categories
member_activity_logs ──N:1── members
member_activity_logs ──N:1── users
```

### Inventory Category (Bahan Baku)
`other` | `susu` | `matcha_base` | `sweetener` | `topping` | `cup`

### Add-On Category
`topping` | `susu` | `matcha_base` | `sweetener`

### Add-On Inventory Mode
- **`add`** — Menambah pemotongan stok (topping tambahan)
- **`replace`** — Menggantikan bahan dasar dari resep (swap susu/base)

---

## Routing & API

### Public Routes

| Method | URI | Controller | Keterangan |
|--------|-----|------------|------------|
| GET | `/` | Closure | Landing page |
| GET | `/kasir` | KasirController@index | Halaman POS |
| POST | `/kasir/transaksi` | KasirController@store | Simpan transaksi |
| GET | `/api/check-member` | KasirController@checkMember | Cari member |
| GET | `/pengeluaran` | ExpenseController@index | Halaman pengeluaran |
| POST | `/pengeluaran` | ExpenseController@store | Simpan pengeluaran |
| DELETE | `/pengeluaran/{id}` | ExpenseController@destroy | Hapus pengeluaran |
| GET | `/laporan` | LaporanController@index | Halaman laporan kasir |
| DELETE | `/laporan/{id}` | LaporanController@destroy | Hapus transaksi + restore stok |
| GET | `/shopee` | ShopeeOrderController@index | Form input order Shopee |
| POST | `/shopee/store` | ShopeeOrderController@store | Simpan order Shopee |

### Auth Routes

| Method | URI | Keterangan |
|--------|-----|------------|
| GET | `/admin/login` | Halaman login |
| POST | `/admin/login` | Proses login |
| POST | `/admin/logout` | Logout |

### Admin Routes (Auth Required)

#### Executive Only

| Method | URI | Keterangan |
|--------|-----|------------|
| GET | `/admin/` | Redirect ke home (Executive → Reports, Staff → Ingredients) |
| CRUD | `/admin/menus` | Manajemen menu |
| CRUD | `/admin/categories` | Kategori pengeluaran |
| CRUD | `/admin/coupons` | Master kupon |
| CRUD | `/admin/users` | User admin |
| CRUD | `/admin/addons` | Topping & add-ons |
| POST/PUT/DELETE | `/admin/ingredients` | CUD bahan baku |
| GET/POST | `/admin/menus/{id}/recipe` | Resep menu |
| DELETE | `/admin/recipe/{id}` | Hapus resep |
| GET | `/admin/reports` | Executive summary |
| GET | `/admin/reports/export` | Export Excel |
| GET | `/admin/check-data` | Chatbot |
| POST | `/admin/chatbot/ask` | Tanya chatbot |

#### Executive + Staff

| Method | URI | Keterangan |
|--------|-----|------------|
| GET | `/admin/ingredients` | Lihat stok bahan |
| CRUD | `/admin/members` | Database member |

---

## Hak Akses (Role)

Sistem menggunakan middleware `EnsureUserRole` untuk kontrol akses.

### Executive
Akses penuh ke semua fitur admin: menu, kategori, kupon, user admin, add-on, resep, report, export, chatbot, stok bahan, dan member.

### Staff
Akses terbatas: hanya **lihat stok bahan** dan **kelola member**.

### Sidebar Navigation
- **Executive**: Master Data (Menu, Kategori Biaya, Kupon, User Admin) + Stok Bahan + Executive Summary + Database Member + Topping & Add-ons
- **Staff**: Stok Bahan + Database Member

---

## Modul Aplikasi

### 1. Modul Kasir (`KasirController`)
Flow transaksi:
1. Kasir memilih menu + add-on dari daftar
2. Sistem menerapkan kupon otomatis jika ada (`auto_apply_day`)
3. Input nama pembeli / cari member
4. Pilih metode pembayaran (Cash/QRIS)
5. Validasi: total sesuai, resep tersedia, uang cukup (Cash)
6. Simpan transaksi + items + addons dalam DB transaction
7. Potong stok bahan via `InventoryService`
8. Tambah 10 poin ke member (jika ada)

### 2. Modul Inventori (`InventoryService`)
Logic pemotongan stok:
- **Base recipe**: Potong stok sesuai resep `menu_ingredients`
- **Replace add-on**: Skip bahan dasar pada kategori yang sama, potong stok bahan pengganti
- **Add add-on**: Potong stok bahan tambahan di atas resep dasar
- **Restore**: Kembalikan semua stok saat transaksi dihapus

### 3. Modul Laporan
- **Kasir** (`LaporanController`): Daftar transaksi + detail item + addons, ringkasan omset/pengeluaran/laba
- **Executive** (`ReportController`): Breakdown per payment method + source, HPP calculation, expense total, net profit, top 5 menu chart, export Excel

### 4. Modul Shopee (`ShopeeOrderController`)
- Input manual: nama pembeli, subtotal aplikasi, nominal diterima
- Hitung fee otomatis: `platform_fee = gross_amount - net_received`
- Potong stok bahan sama seperti transaksi offline

### 5. Low Stock Alert (`AppServiceProvider`)
- View Composer di layout admin & kasir
- Query `Ingredient::lowStock()` = `stock <= min_stock`
- Tampilkan badge merah di sidebar + banner alert di admin

---

## 📄 Lisensi

Proyek ini bersifat privat untuk kebutuhan bisnis MatchaBoy.

---

> **Dokumentasi ini di-generate pada:** 11 Mei 2026
> **Laravel Version:** 12.x | **PHP:** 8.2+
