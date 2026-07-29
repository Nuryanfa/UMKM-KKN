# Konteks Proyek Lengkap: Marketplace UMKM Desa Mandiri (Village UMKM Marketplace)

*Dokumen ini merupakan sumber kebenaran (Source of Truth) dan rangkuman teknis yang sangat mendetail mengenai arsitektur, fungsionalitas, status, dan riwayat pengembangan proyek Marketplace UMKM Desa Mandiri. Dokumen ini dirancang untuk orientasi developer, dokumentasi internal, dan panduan untuk pengembangan selanjutnya.*

---

## 1. Pendahuluan & Latar Belakang Proyek

**Marketplace UMKM Desa Mandiri** adalah sebuah platform digitalisasi (Katalog Online) yang dibangun untuk mempromosikan, mengelola, dan menjual produk-produk dari berbagai Usaha Mikro, Kecil, dan Menengah (UMKM) yang ada di sebuah desa. 

**Tujuan Utama:**
- **Pemberdayaan Ekonomi**: Memberikan etalase digital bagi UMKM lokal yang sebelumnya kesulitan mendapatkan pasar di luar desa.
- **Sentralisasi Transaksi**: Mengingat literasi digital UMKM di desa mungkin beragam, platform ini merancang sistem **Checkout Terpusat**. Pembeli tidak menghubungi puluhan UMKM yang berbeda, melainkan keranjang belanja akan dirangkum dan diteruskan melalui satu pintu, yaitu **WhatsApp Admin Desa**.
- **Modernisasi**: Menyediakan *user interface* (UI) yang modern, premium, dan menyaingi marketplace *mainstream* dengan sentuhan estetika alam/desa.

---

## 2. Arsitektur Sistem & Stack Teknologi

Sistem dibangun menggunakan pola arsitektur **MVC (Model-View-Controller)** yang disediakan oleh kerangka kerja (framework) yang tangguh.

- **Bahasa Pemrograman**: PHP 8.1+
- **Kerangka Kerja (Framework)**: Laravel 10.50.2
- **Database**: MySQL / MariaDB (Relasional)
- **Frontend / Styling**: 
  - Laravel Blade Templating Engine.
  - Tailwind CSS (Pendekatan *Utility-First*).
  - Vanilla CSS (Custom classes di `index.css` untuk animasi spesifik dan efek *glassmorphism*).
- **Pengelolaan State Keranjang**: Laravel Session (Tanpa autentikasi pembeli; tamu bisa langsung belanja).
- **Infrastruktur / Environment**: Laragon (Windows), Apache/Nginx, Composer.

---

## 3. Fitur Utama & Realisasi Teknis (Rincian Mendalam)

### 3.1. Sisi Publik / Frontend (Pengunjung & Pembeli)

Sisi publik tidak mengharuskan pengguna (pembeli) untuk mendaftar atau login. Semua pengunjung dianggap sebagai tamu (*guest*) demi meminimalkan hambatan (*friction*) dalam proses berbelanja.

#### A. Halaman Beranda (Landing Page)
- **File Controller**: `App\Http\Controllers\Public\HomeController`
- **File View**: `resources/views/home.blade.php`
- **Spesifikasi Teknis**:
  - **Hero Section Dinamis**: Menggunakan gambar latar besar dengan *typography* kuat. Terintegrasi dengan efek *Header/Navbar* transparan yang akan memunculkan *solid background blur* saat halaman di-scroll ke bawah (JavaScript *scroll event listener*).
  - **Kategori Navigasi**: Ditampilkan menggunakan bentuk visual *card* atau ikon untuk akses cepat.
  - **Produk Unggulan (Featured Products)**: Hanya menampilkan produk dari database di mana flag `is_featured = 1` dan `is_active = 1`.
  - **Dampak Sosial (Dampak Kami)**: Bagian narasi visual (gambar & angka) untuk menanamkan aspek *social-enterprise*.

#### B. Katalog Produk & Pencarian
- **File Controller**: `App\Http\Controllers\Public\KatalogController`
- **Spesifikasi Teknis**:
  - URL mendukung query string seperti `?search=kopi&category=minuman`.
  - Model `Product` mengambil data (Eager Loading) relasi `category` dan `umkm` untuk mencegah N+1 Query Problem.
  - Halaman daftar produk menggunakan *Grid System* yang responsif (1 kolom di mobile, 3-4 kolom di desktop).
  - Dilengkapi *pagination* dari Laravel.

#### C. Detail Produk
- Menampilkan deskripsi lengkap, harga, informasi UMKM asal (toko pembuat), status ketersediaan (Stok), dan tombol **"Tambah ke Keranjang"**. 
- Terdapat interaksi pemilihan jumlah barang (Quantity picker `+` dan `-`).

#### D. Sistem Keranjang Belanja (Shopping Cart)
- **File Controller**: `App\Http\Controllers\Public\CartController`
- **Mekanisme**: Keranjang disimpan di dalam `Session` Laravel. Array session mencakup `product_id`, `quantity`, `price`, dan `name`.
- **Fitur Tersedia**: Menambah barang (`POST /keranjang/tambah`), mengubah jumlah (`POST /keranjang/update`), menghapus barang (`POST /keranjang/hapus`), dan melihat isi keranjang (`GET /keranjang`).

#### E. Alur Checkout & Integrasi WhatsApp (Core Business Flow)
- **Form Checkout**: Meminta data *Nama Lengkap, Nomor WhatsApp, Alamat Lengkap, dan Catatan* dari pembeli (`GET /keranjang/checkout`).
- **Processing (`POST /keranjang/checkout`)**:
  1. Validasi Input.
  2. Kalkulasi ulang *Subtotal* berdasarkan isi Session.
  3. Menyimpan data ke tabel `orders` dengan status *default* **"Baru"** dan menautkannya dengan session ID pengunjung.
  4. Menyimpan rincian per item ke tabel `order_items`.
  5. Mengosongkan keranjang belanja (`session()->forget('cart')`).
  6. **Redirect**: Sistem merakit *string* pesan (menyatukan detail pembeli, item, dan total harga) lalu melakukan *URL Encoding*. Pembeli diarahkan (*HTTP Redirect*) ke:
     `https://api.whatsapp.com/send/?phone={No_WA_Admin}&text={Pesan_Terformat}`.

### 3.2. Sisi Panel Admin (Pengelola Desa)

Panel Admin bersifat terpusat. Hanya ada satu peran (Role) utama saat ini yaitu `admin` yang dapat masuk dan mengelola konten seluruh platform.

#### A. Autentikasi & Proteksi Keamanan
- **File Middleware**: `App\Http\Middleware\RoleMiddleware`
- Sistem login konvensional menggunakan guard `web`.
- *RoleMiddleware* akan mengecek dua hal:
  1. Apakah `Auth::user()->is_active` bernilai `true`? (Jika tidak, *force logout* dan munculkan pesan error "Akun dinonaktifkan").
  2. Apakah `Auth::user()->role` memiliki *string* `'admin'`? (Jika bukan, kembalikan HTTP 403 Forbidden).

#### B. Dashboard & Analitik
- **File Controller**: `App\Http\Controllers\Admin\DashboardController`
- **File View**: `resources/views/admin/dashboard.blade.php`
- Mengambil dan merangkum metrik *real-time*:
  - *Total Produk Aktif* (`Product::where('is_active', true)->count()`).
  - *Total UMKM Aktif*.
  - *Pesanan Baru* (Order dengan `status = 'Baru'`).
  - *Pendapatan / Transaksi Selesai Bulan Ini* (memanfaatkan ekstensi `Carbon` PHP).
- Menyediakan tabel cepat *Pesanan Terbaru* untuk memantau trafik transaksi hari ini.

#### C. Modul CRUD (Create, Read, Update, Delete)
Saat ini, proyek telah merampungkan UI untuk halaman **Daftar (Index)** dari setiap modul CRUD berikut, lengkap dengan desain Tailwind CSS, fitur pencarian, dan penanda status.

1. **Kelola Pesanan (Order Management)**
   - View: `admin/orders/index.blade.php`.
   - Menampilkan tabel pesanan dari checkout pembeli. Dilengkapi pemformatan Badge Warna untuk status (Baru [Biru/Hijau], Diproses [Kuning], Selesai [Hijau Gelap], Batal [Merah]).
2. **Kelola Produk (Product Management)**
   - View: `admin/products/index.blade.php`.
   - Menampilkan gambar mini (*thumbnail*), harga, nama toko (relasi ke UMKM), dan status penayangan.
3. **Kelola Kategori (Category Management)**
   - View: `admin/categories/index.blade.php`.
   - Memungkinkan admin mengelompokkan produk (contoh: Pertanian, Kerajinan, Makanan) beserta urutan tayangnya (Ordering).
4. **Kelola Banner (Banner Management)**
   - View: `admin/banners/index.blade.php`.
   - Modul untuk mengganti gambar *slider* atau *hero section* di halaman beranda sewaktu-waktu.
5. **Kelola UMKM (UMKM Management)**
   - View: `admin/umkms/index.blade.php`.
   - Entitas inti (Profile Toko). Memuat data pemilik, nomor WA pemilik, serta logo UMKM.

---

## 4. Struktur Database Lengkap (Skema Relasional)

Berikut adalah cetak biru (blueprint) database yang telah ter-deploy di MySQL:

| Tabel | Deskripsi & Kolom Penting | Relasi |
| :--- | :--- | :--- |
| **`users`** | Kredensial admin platform.<br>Kolom: `id`, `name`, `email`, `password`, `phone`, `role` (VARCHAR), `is_active` (BOOLEAN). | - |
| **`categories`** | Kategori klasifikasi produk/UMKM.<br>Kolom: `id`, `name`, `slug`, `icon`, `urutan`, `is_active`. | `hasMany(Products)`, `hasMany(Umkms)` |
| **`umkms`** | Identitas Pemilik Usaha.<br>Kolom: `id`, `user_id` (nullable), `category_id`, `nama_umkm`, `nama_pemilik`, `slug`, `deskripsi`, `whatsapp`, `logo_url`, `status` ('aktif', 'nonaktif'). | `belongsTo(Category)`, `hasMany(Products)` |
| **`products`** | Data barang dagangan.<br>Kolom: `id`, `umkm_id`, `category_id`, `nama_produk`, `slug`, `deskripsi`, `harga` (DECIMAL), `satuan`, `stok_status` ('tersedia', 'habis'), `foto_produk`, `is_featured`, `is_active`. | `belongsTo(Umkm)`, `belongsTo(Category)` |
| **`banners`** | Gambar promosi landing page.<br>Kolom: `id`, `title`, `image_path`, `urutan`, `is_active`. | - |
| **`orders`** | Keranjang yang telah di-*checkout*.<br>Kolom: `id`, `session_id`, `name` (Pembeli), `whatsapp`, `address`, `notes`, `subtotal`, `status` (VARCHAR 'Baru', 'Diproses', dll), `created_at`. | `hasMany(OrderItems)` |
| **`order_items`** | Rincian barang dalam satu `order`.<br>Kolom: `id`, `order_id`, `product_id`, `nama_produk`, `harga_satuan`, `jumlah`, `subtotal`. | `belongsTo(Order)` |

---

## 5. UI/UX & Desain Sistem

Aplikasi ini berpegang teguh pada prinsip *Design System* dari desain purwarupa **"Stitch"**.
- **Palet Warna**:
  - `primary` (Hijau Tua): Digunakan untuk tombol utama, *brand header*, CTA.
  - `soft-beige` (Beige / Krem Muda): Digunakan secara luas untuk latar belakang *body* dan latar belakang input teks untuk memberikan kesan hangat/organik.
  - `surface-container`: Putih bersih untuk *Card*, Panel Tabel, Modal.
  - Teks menggunakan kontras rasio tinggi (`text-on-background` / abu-abu arang sangat pekat).
- **Komponen Visual**:
  - *Pill/Badges*: Indikator status berbentuk kapsul bundar.
  - *Border Radius*: Konsisten menggunakan `rounded-xl` pada kontainer utama dan `rounded-lg` pada input/tombol.
  - *Shadows*: Bayangan halus (*soft ambient shadow*) untuk memisahkan konten dengan latar (tanpa border yang tajam).
- **Tipografi**: Menggunakan ukuran font standar *body* dan *headline* yang terkalibrasi (*font-body-md*, *font-headline-md*).

---

## 6. Riwayat Pemecahan Masalah (Bug Fixes & Technical Debt Resolved)

Selama pengujian End-to-End Test, sistem sempat menemui dua kendala teknis (Exception) yang kini telah berhasil diperbaiki permanen:

1. **Database Truncation pada `orders.status` (Error 1265)**:
   - *Masalah*: Migrasi awal membuat kolom `status` pada tabel `orders` menggunakan tipe data `ENUM('pending', 'processing', 'completed', 'cancelled')`. Namun aplikasi (Controller) diprogram untuk memasukkan string Bahasa Indonesia yaitu `"Baru"`. Hal ini memicu Exception MySQL *Data Truncated*.
   - *Solusi*: Telah dieksekusi perintah SQL `ALTER TABLE orders MODIFY COLUMN status VARCHAR(255) DEFAULT 'Baru'` untuk membuat kolom status lebih fleksibel (menampung string apa saja seperti Baru, Diproses, Selesai).
2. **HTTP 403 Unauthorized Access pada Admin**:
   - *Masalah*: Akun admin berhasil terautentikasi (login berhasil), namun saat diarahkan ke halaman `/admin/orders` selalu dicegat oleh layar 403.
   - *Solusi*: Terdapat dua akar masalah. (1) Kolom `role` secara keliru hilang dari tabel `users`, telah ditambahkan lewat migrasi paksa `ALTER TABLE`. (2) Flag `is_active` dari *seeder* bernilai `false` (0). Kedua nilai ini telah disesuaikan di database sehingga admin dapat masuk secara wajar.

---

## 7. Roadmap & Pekerjaan Tersisa (Backlog / Next Steps)

Meskipun sistem pondasi dan struktur navigasinya sudah berdiri secara kokoh, ada beberapa bagian (khususnya *write-operations* admin) yang masih membutuhkan implementasi:

- **[PRIORITAS TINGGI] Implementasi Form Create & Edit (Admin)**:
  - Menyelesaikan *View Form* (`admin/products/form.blade.php`, `admin/categories/form.blade.php`, dll).
  - Menyambungkan form submission ke proses upload gambar sungguhan via `Storage::disk('public')` milik Laravel.
- **[PRIORITAS MENENGAH] Manajemen Aksi Order**:
  - Di halaman *Kelola Pesanan*, membuat halaman khusus "Detail Pesanan" (Show Order) untuk admin merubah status pesanan dari "Baru" menjadi "Diproses" atau "Dibatalkan".
- **[PRIORITAS MENENGAH] Pengayaan Halaman Publik**:
  - Menyelesaikan halaman Direktori UMKM per spesifik entitas (`/umkm/{slug}`).
- **[PRIORITAS RENDAH] Optimasi Frontend**:
  - Penyesuaian akhir (*fine-tuning*) *responsive mobile* (Tailwind `md:`, `lg:` breakpoints).
  - Integrasi Notifikasi *SweetAlert2* atau *Toast* untuk sukses/error.

---
*Dokumen ini terakhir diperbarui pada 28 Juli 2026.* 
*Penyusun: Antigravity AI (IDE Backend & Frontend Developer Agent).*
