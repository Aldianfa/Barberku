# Implementation Plan - Barber Management System (BMS) (Fullstack Monolith)

This plan outlines the step-by-step creation of the **Barber Management System (BMS)** using **Laravel 11**, **Livewire**, **MySQL**, and **Tailwind CSS v4**.

Since this is a monolithic fullstack application (without API JSON wrappers), our Services will directly interact with Eloquent/SQL and return raw PHP types (Models, Collections, arrays, or DTOs) directly to the Livewire views.

---

## 1. Design System & UX Spec
To achieve a **simple, informative, and "medium bulky"** interface:
- **Palette**:
  - Backgrounds: Soft greys (`bg-neutral-50` to `bg-neutral-200`).
  - Accents/Primary: Crimson Red (`text-red-600`, `bg-red-600`, hover states).
  - Body Text: Charcoal dark grey (`text-neutral-800`).
- **"Medium Bulky" Aesthetics**:
  - Boxy cards and buttons with solid borders (`border-2 border-neutral-900`).
  - Retro/Flat solid offsets for shadows (`shadow-[4px_4px_0px_0px_rgba(0,0,0,0.15)]` or similar neo-brutalism design).
  - Rounded borders (`rounded-xl`) to soften the retro look.
  - Sidebar and header layouts that are highly visible and legible.
- **Interactive Micro-animations**:
  - Hover states showing physical depression of buttons (translate-y, outline changes).

---

## 2. Architecture: Service-Repository Pattern (Monolith)
Following the `medicare-backend-monolith` pattern, but adapted for fullstack monolithic Livewire (returning raw data instead of `JsonResponse`):
1. **Contracts**: Interface contracts under `app/Contract/...`.
2. **Services**: Service classes implementing the contracts under `app/Services/...`, returning models, collections, arrays, or throwing standard PHP exceptions on errors.
3. **Binding**: Register bindings in `AppServiceProvider` so Livewire components resolve interfaces automatically.
4. **Livewire Controllers**: Access services directly via dependency injection and bind results to Blade views.

---

## 3. Step-by-Step Implementation Steps

### Step 1: Base Foundations, Auth & Theme setup
- **Auth & Routing**:
  - [NEW] `AuthContract.php` & `AuthService.php` to handle login and logout logic.
  - Configure routes for Login and Dashboard under standard Laravel `auth` and `guest` middlewares.
- **Livewire & Views**:
  - [NEW] Livewire Login Component (`App\Livewire\Auth\Login.php` and its blade view) - A simple, informative, medium-bulky login form utilizing soft grey background and red accent colors.
  - [NEW] Layout blade file (`app.blade.php`) - Dashboard layout with sidebar navigation, header, notification banners, using soft grey and red theme.
- **Provider Binding**:
  - [NEW] [AppServiceProvider.php](file:///c:/laragon/www/BarberKu/app/Providers/AppServiceProvider.php) - Bind contracts to services.

### Step 2: Customer & Membership Module
- **Contracts & Services**:
  - `CustomerContract.php` & `CustomerService.php`
  - `MembershipContract.php` & `MembershipService.php`
- **Livewire Components**:
  - Customer profile list/details, visit history, hair preference notes.
  - Membership purchase, status checker, visit-limit validations.

### Step 3: Service & Product Catalog Module
- **Contracts & Services**:
  - `ServiceCatalogContract.php` & `ServiceCatalogService.php`
  - `ProductCatalogContract.php` & `ProductCatalogService.php`
- **Livewire Components**:
  - Service management (CRUD categorizations and active flags).
  - Product inventory management (SKU tracker, stock warnings).

### Step 4: Employee & Work Schedule Module
- **Contracts & Services**:
  - `EmployeeContract.php` & `EmployeeService.php`
- **Livewire Components**:
  - Barber roster details, specialties, active roles setup.

### Step 5: Booking Management Module (MVP Core)
- **Contracts & Services**:
  - `BookingContract.php` & `BookingService.php` (Includes scheduling validations to prevent barber double-booking).
- **Livewire Components**:
  - Booking timeline/calendar schedule grid.
  - Appointment maker form (Walk-in vs future reservation, select date, time slots, service, notes).

### Step 6: Point of Sale (POS) & Billing Module (POS Core)
- **Contracts & Services**:
  - `POSContract.php` & `POSService.php` (Sale processing, discount computations, stock reduction, invoice numbering).
- **Livewire Components**:
  - Transaction checkout grid (Select client/walk-in, add services & retail products, compute tax/membership discount).
  - Receipt viewer & PDF generator.

### Step 7: Dashboard & Analytics Module
- **Contracts & Services**:
  - `ReportContract.php` & `ReportService.php` (Summaries calculation).
- **Livewire Components**:
  - Real-time revenue indicator charts, barber utilization stats, recent operations feed.

---

## 4. Pre-Launch Expansion Modules (5 Key Features)

### Feature 1: Modul Pengaturan Bisnis & QRIS (Settings UI)
- **Goal**: Memberikan antarmuka visual bagi Owner untuk mengubah info outlet, jam operasional, template struk, serta upload QRIS statis.
- **Database Changes**:
  - Pastikan kolom `settings` mencakup: `shop_name`, `address`, `phone`, `qris_image_path`, `header_text`, `footer_text`, `opening_time`, `closing_time`.
- **Contracts & Services**:
  - `SettingContract.php` & `SettingService.php` untuk mengambil dan memperbarui konfigurasi sistem/toko.
- **Livewire Components**:
  - [NEW] `App\Livewire\Settings\Index.php` & Blade View: Form neo-brutalisme red-accent untuk mengupdate profil, mengunggah QRIS, dan menyetel teks struk.
- **POS & Receipt Updates**:
  - Menampilkan QRIS popup di modal pembayaran kasir jika memilih pembayaran QRIS/E-Wallet.
  * Teks header/footer struk mengambil langsung dari database setting aktif.

### Feature 2: Sistem Komisi Barber (Barber Commission)
- **Goal**: Otomatisasi perhitungan bagi hasil pendapatan dengan barber demi memangkas kerja manual pembukuan bulanan Owner.
- **Database Changes**:
  - Tambahkan kolom di tabel `services`: `commission_type` (percentage / flat), `commission_value` (decimal/integer).
  - Tambahkan kolom di tabel `sale_items`: `barber_id`, `commission_earned` (menyimpan komisi real-time saat transaksi selesai).
- **Contracts & Services**:
  - Update `EmployeeService.php` atau buat `CommissionService.php` untuk menghitung total komisi barber per periode tanggal tertentu.
- **Livewire Components**:
  - Update halaman Detail Barber/Staf agar Owner dapat menyetel komisi per layanan.
  - [NEW] Halaman laporan komisi barber di menu `Reports` untuk mempermudah penggajian bulanan.

### Feature 3: Pencatatan Pengeluaran (Expense Tracker)
- **Goal**: Memungkinkan Owner memantau pengeluaran operasional agar sistem dapat menghitung keuntungan bersih (Net Profit) secara akurat.
- **Database Changes**:
  - [NEW] `expenses` table: `id`, `branch_id`, `amount`, `category`, `description`, `expense_date`, `created_by`.
- **Contracts & Services**:
  - [NEW] `ExpenseContract.php` & `ExpenseService.php` untuk CRUD transaksi pengeluaran.
- **Livewire Components**:
  - [NEW] `App\Livewire\Expenses\Index.php` & Blade View: Halaman pencatatan pengeluaran (tambah, edit, hapus, filter kategori).
- **Dashboard & Report Updates**:
  - Perbarui grafik pendapatan di Dashboard & Laporan Keuangan untuk mengurangi revenue kotor dengan total pengeluaran untuk menghasilkan nominal Keuntungan Bersih (Net Profit).

### Feature 4: Peringatan Stok Rendah (Low Stock Alerts)
- **Goal**: Mencegah kehabisan stok produk retail penting dengan memberikan notifikasi visual langsung di dashboard kasir.
- **Database Changes**:
  - Memastikan kolom `products` memiliki `minimum_stock` (sudah ada di migrasi).
- **Contracts & Services**:
  - Update `ProductCatalogService.php` untuk memuat produk yang berada di bawah minimum stock.
- **Livewire Components**:
  - [NEW] Komponen kecil/badge notifikasi stok rendah di Sidebar atau Dashboard utama.
  - Menandai baris produk dengan warna merah tipis (`bg-red-50 text-red-600`) pada tabel inventaris produk jika stok di bawah minimum.

### Feature 5: Sistem Poin Pelanggan (Loyalty Points System)
- **Goal**: Meningkatkan retensi pelanggan dengan skema perolehan poin tiap kali bertransaksi yang dapat ditukar dengan layanan gratis/diskon.
- **Database Changes**:
  - Tambahkan kolom di tabel `customers`: `loyalty_points` (integer, default 0).
  - [NEW] `loyalty_settings` atau kolom di `settings`: `points_per_amount` (misal 1 poin per Rp50.000 belanja), `points_redeem_value` (nilai poin saat ditukar).
  - [NEW] `loyalty_transactions` table: `id`, `customer_id`, `sale_id`, `points_earned`, `points_spent`, `transaction_type` (earn/redeem).
- **Contracts & Services**:
  - Update `CustomerService.php` atau buat `LoyaltyService.php` untuk menangani penambahan poin saat transaksi lunas di POS dan pengurangan poin saat penukaran.
- **POS Integration**:
  - Pada halaman POS, kasir dapat memilih opsi potong harga menggunakan poin pelanggan yang terpilih.

---

## 5. Verification Plan

### Automated Tests
- Buat Unit/Feature Test baru untuk memvalidasi:
  - Perhitungan komisi tersimpan dengan benar di `sale_items` saat checkout POS diselesaikan.
  - Pengurangan poin saat penukaran poin loyalitas di transaksi POS.
  - Query penarikan produk di bawah limit minimum stock.
- Run `php artisan test` untuk memastikan seluruh test lolos tanpa error.

### Manual Verification
- Uji coba proses checkout POS menggunakan metode QRIS, pastikan pop-up gambar QRIS muncul di layar kasir.
- Tambahkan pengeluaran baru lalu verifikasi apakah bagan/angka Net Profit di dashboard berkurang secara otomatis.
