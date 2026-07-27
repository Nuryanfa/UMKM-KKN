# Test Plan Document
# Sistem Informasi UMKM Desa

**Versi:** 1.0
**Status:** Draft
**Tanggal:** 2026-07-24
**Penyusun:** Tim KKN

---

## 1. Tujuan Pengujian

Dokumen ini mendefinisikan strategi, ruang lingkup, skenario, dan kriteria keberhasilan pengujian untuk Sistem Informasi UMKM Desa. Pengujian dilakukan menggunakan dua metode utama:

- **Black-Box Testing** — Menguji perilaku sistem dari sisi pengguna (input/output) tanpa melihat kode internal.
- **White-Box Testing** — Menguji logika internal kode menggunakan PHPUnit (Unit Test & Feature Test).

---

## 2. Ruang Lingkup Pengujian

| Modul | Black-Box | White-Box |
|---|---|---|
| Autentikasi Admin | ✅ | ✅ |
| CRUD Kategori | ✅ | ✅ |
| CRUD UMKM | ✅ | ✅ |
| CRUD Produk | ✅ | ✅ |
| CRUD Banner | ✅ | - |
| CRUD Galeri | ✅ | - |
| Pengaturan Website | ✅ | - |
| Halaman Publik | ✅ | - |
| Upload Foto | ✅ | ✅ |
| Pencarian Produk | ✅ | - |

---

## 3. Black-Box Testing

### 3.1 Metode yang Digunakan

- **Equivalence Partitioning (EP)** — Membagi input menjadi kelas valid dan tidak valid.
- **Boundary Value Analysis (BVA)** — Menguji nilai batas minimum dan maksimum.
- **State Transition Testing** — Menguji perubahan status (aktif/nonaktif, tersedia/habis).
- **Use Case Testing** — Menguji alur lengkap dari sudut pandang pengguna.

---

### 3.2 Skenario: Modul Autentikasi

**TC-AUTH-001 — Login dengan kredensial valid**

| Item | Detail |
|---|---|
| ID | TC-AUTH-001 |
| Nama | Login Admin Berhasil |
| Precondition | Admin sudah terdaftar di database |
| Input | Email: `admin@umkm.com`, Password: `admin123` |
| Expected Result | Redirect ke `/admin`, session aktif |
| Tipe | Equivalence Partitioning (Valid) |
| Status | ⬜ Belum diuji |

**TC-AUTH-002 — Login dengan password salah**

| Item | Detail |
|---|---|
| ID | TC-AUTH-002 |
| Nama | Login Gagal - Password Salah |
| Input | Email: `admin@umkm.com`, Password: `salah123` |
| Expected Result | Tetap di halaman login, muncul pesan error |
| Tipe | EP (Invalid) |
| Status | ⬜ Belum diuji |

**TC-AUTH-003 — Login dengan email tidak terdaftar**

| Item | Detail |
|---|---|
| ID | TC-AUTH-003 |
| Nama | Login Gagal - Email Tidak Ada |
| Input | Email: `tidakada@umkm.com`, Password: `apasaja` |
| Expected Result | Pesan error, tidak masuk dashboard |
| Tipe | EP (Invalid) |
| Status | ⬜ Belum diuji |

**TC-AUTH-004 — Login dengan field kosong**

| Item | Detail |
|---|---|
| ID | TC-AUTH-004 |
| Nama | Validasi Field Wajib |
| Input | Email: kosong, Password: kosong |
| Expected Result | Pesan validasi "field wajib diisi" |
| Tipe | BVA (Minimum) |
| Status | ⬜ Belum diuji |

**TC-AUTH-005 — Akses halaman admin tanpa login**

| Item | Detail |
|---|---|
| ID | TC-AUTH-005 |
| Nama | Proteksi Middleware |
| Input | Akses URL `/admin` langsung tanpa login |
| Expected Result | Redirect ke `/login` |
| Tipe | Use Case |
| Status | ⬜ Belum diuji |

---

### 3.3 Skenario: Modul Produk (Admin)

**TC-PROD-001 — Tambah produk dengan data lengkap valid**

| Item | Detail |
|---|---|
| ID | TC-PROD-001 |
| Input | Nama: "Keripik Singkong", Harga: 15000, UMKM: valid, Kategori: valid |
| Expected Result | Produk tersimpan, muncul di daftar produk, flash "Berhasil" |
| Tipe | EP (Valid) |
| Status | ⬜ Belum diuji |

**TC-PROD-002 — Tambah produk tanpa nama produk**

| Item | Detail |
|---|---|
| ID | TC-PROD-002 |
| Input | Nama: kosong, Harga: 15000 |
| Expected Result | Pesan validasi "nama produk wajib diisi" |
| Tipe | EP (Invalid) |
| Status | ⬜ Belum diuji |

**TC-PROD-003 — Tambah produk dengan harga negatif**

| Item | Detail |
|---|---|
| ID | TC-PROD-003 |
| Input | Nama: "Produk A", Harga: -5000 |
| Expected Result | Pesan validasi "harga tidak boleh negatif" |
| Tipe | BVA (Below Minimum) |
| Status | ⬜ Belum diuji |

**TC-PROD-004 — Tambah produk dengan harga nol**

| Item | Detail |
|---|---|
| ID | TC-PROD-004 |
| Input | Harga: 0 |
| Expected Result | Produk tersimpan (harga 0 = tampil "Hubungi Kami") atau validasi error |
| Tipe | BVA (Minimum Boundary) |
| Status | ⬜ Belum diuji |

**TC-PROD-005 — Upload foto produk format valid**

| Item | Detail |
|---|---|
| ID | TC-PROD-005 |
| Input | File: `foto.jpg`, Ukuran: 500KB |
| Expected Result | Foto tersimpan di storage, thumbnail tampil di form |
| Tipe | EP (Valid) |
| Status | ⬜ Belum diuji |

**TC-PROD-006 — Upload foto produk melebihi 2MB**

| Item | Detail |
|---|---|
| ID | TC-PROD-006 |
| Input | File: `foto_besar.jpg`, Ukuran: 3MB |
| Expected Result | Pesan error "ukuran file maksimal 2MB" |
| Tipe | BVA (Above Maximum) |
| Status | ⬜ Belum diuji |

**TC-PROD-007 — Upload file bukan gambar (format tidak valid)**

| Item | Detail |
|---|---|
| ID | TC-PROD-007 |
| Input | File: `dokumen.pdf` atau `script.php` |
| Expected Result | Pesan error "format file tidak didukung" |
| Tipe | EP (Invalid) |
| Status | ⬜ Belum diuji |

**TC-PROD-008 — Upload foto tepat 2MB**

| Item | Detail |
|---|---|
| ID | TC-PROD-008 |
| Input | File: `foto.jpg`, Ukuran: tepat 2048KB |
| Expected Result | Foto berhasil disimpan |
| Tipe | BVA (Exact Maximum) |
| Status | ⬜ Belum diuji |

**TC-PROD-009 — Hapus produk**

| Item | Detail |
|---|---|
| ID | TC-PROD-009 |
| Input | Klik hapus pada produk yang ada |
| Expected Result | Produk tidak tampil di daftar, soft deleted di database |
| Tipe | Use Case |
| Status | ⬜ Belum diuji |

**TC-PROD-010 — Toggle stok status**

| Item | Detail |
|---|---|
| ID | TC-PROD-010 |
| Input | Klik toggle stok dari "Tersedia" ke "Habis" |
| Expected Result | Status berubah, di halaman publik tampil label "Stok Habis" |
| Tipe | State Transition |
| Status | ⬜ Belum diuji |

---

### 3.4 Skenario: Modul UMKM (Admin)

**TC-UMKM-001 — Tambah UMKM dengan data lengkap**

| Item | Detail |
|---|---|
| ID | TC-UMKM-001 |
| Input | Nama: "Keripik Bu Sari", Pemilik: "Sari", WhatsApp: "08123456789" |
| Expected Result | UMKM tersimpan, muncul di daftar |
| Tipe | EP (Valid) |
| Status | ⬜ Belum diuji |

**TC-UMKM-002 — Tambah UMKM tanpa nomor WhatsApp**

| Item | Detail |
|---|---|
| ID | TC-UMKM-002 |
| Input | Nama: "UMKM A", WhatsApp: kosong |
| Expected Result | Pesan validasi "nomor WhatsApp wajib diisi" |
| Tipe | EP (Invalid) |
| Status | ⬜ Belum diuji |

**TC-UMKM-003 — Hapus UMKM yang masih memiliki produk**

| Item | Detail |
|---|---|
| ID | TC-UMKM-003 |
| Input | Hapus UMKM yang memiliki produk terdaftar |
| Expected Result | UMKM soft deleted, produk masih ada di database (orphan check) |
| Tipe | State Transition |
| Status | ⬜ Belum diuji |

---

### 3.5 Skenario: Halaman Publik

**TC-PUB-001 — Pencarian produk dengan kata kunci valid**

| Item | Detail |
|---|---|
| ID | TC-PUB-001 |
| Input | Keyword: "keripik" |
| Expected Result | Tampil daftar produk yang nama-nya mengandung "keripik" |
| Tipe | Use Case |
| Status | ⬜ Belum diuji |

**TC-PUB-002 — Pencarian produk dengan keyword tidak ditemukan**

| Item | Detail |
|---|---|
| ID | TC-PUB-002 |
| Input | Keyword: "xyzabc123" |
| Expected Result | Tampil pesan "Produk tidak ditemukan" |
| Tipe | EP (No Result) |
| Status | ⬜ Belum diuji |

**TC-PUB-003 — Klik tombol pesan via WhatsApp**

| Item | Detail |
|---|---|
| ID | TC-PUB-003 |
| Input | Klik tombol WA di halaman detail produk |
| Expected Result | Membuka WhatsApp dengan pesan template: "Halo, saya tertarik dengan produk [nama_produk]..." |
| Tipe | Use Case |
| Status | ⬜ Belum diuji |

**TC-PUB-004 — Tampilan di layar mobile (320px)**

| Item | Detail |
|---|---|
| ID | TC-PUB-004 |
| Input | Buka website di browser dengan lebar 320px |
| Expected Result | Konten tidak overflow, navigasi berfungsi, gambar proporsional |
| Tipe | BVA (Minimum Width) |
| Status | ⬜ Belum diuji |

**TC-PUB-005 — Filter produk by kategori**

| Item | Detail |
|---|---|
| ID | TC-PUB-005 |
| Input | Klik kategori "Makanan" di halaman produk |
| Expected Result | Hanya tampil produk dengan kategori "Makanan" |
| Tipe | Use Case |
| Status | ⬜ Belum diuji |

---

### 3.6 Skenario: Pengaturan Website

**TC-SET-001 — Ganti nama website**

| Item | Detail |
|---|---|
| ID | TC-SET-001 |
| Input | Nama Website: "UMKM Desa Makmur Jaya" |
| Expected Result | Nama baru tampil di tab browser dan header website |
| Tipe | Use Case |
| Status | ⬜ Belum diuji |

**TC-SET-002 — Upload logo baru**

| Item | Detail |
|---|---|
| ID | TC-SET-002 |
| Input | Upload file logo.png (400KB) |
| Expected Result | Logo baru tampil di navbar publik dan admin |
| Tipe | EP (Valid) |
| Status | ⬜ Belum diuji |

---

## 4. White-Box Testing (PHPUnit)

### 4.1 Struktur Test Files

```
tests/
├── Unit/
│   ├── Models/
│   │   ├── ProductTest.php       ← uji relasi model & slug generation
│   │   └── UmkmTest.php
│   └── Helpers/
│       └── SettingHelperTest.php ← uji fungsi setting()
└── Feature/
    ├── Auth/
    │   └── LoginTest.php         ← uji autentikasi & middleware
    ├── Admin/
    │   ├── ProductTest.php       ← uji CRUD produk
    │   ├── UmkmTest.php          ← uji CRUD UMKM
    │   ├── CategoryTest.php      ← uji CRUD kategori
    │   └── SettingTest.php       ← uji pengaturan website
    └── Public/
        └── PublicPageTest.php    ← uji halaman publik dapat diakses
```

### 4.2 Contoh Skenario Unit Test

#### LoginTest.php
```php
// WT-AUTH-001: Admin dapat login dengan kredensial valid
public function test_admin_can_login_with_valid_credentials()

// WT-AUTH-002: Login gagal jika password salah
public function test_login_fails_with_wrong_password()

// WT-AUTH-003: Middleware redirect ke login jika tidak terautentikasi
public function test_unauthenticated_user_redirected_to_login()

// WT-AUTH-004: Admin berhasil logout
public function test_admin_can_logout()
```

#### ProductTest.php (Feature)
```php
// WT-PROD-001: Admin dapat tambah produk valid
public function test_admin_can_create_product()

// WT-PROD-002: Validasi gagal jika nama kosong
public function test_product_creation_fails_without_name()

// WT-PROD-003: Validasi file upload — hanya jpg/png/webp diterima
public function test_product_image_must_be_image_type()

// WT-PROD-004: Validasi file upload — max 2MB
public function test_product_image_max_size_2mb()

// WT-PROD-005: Admin dapat mengedit produk miliknya
public function test_admin_can_update_product()

// WT-PROD-006: Admin dapat soft delete produk
public function test_admin_can_delete_product()

// WT-PROD-007: Produk yang dihapus tidak tampil di publik
public function test_deleted_product_not_visible_on_public()
```

#### PublicPageTest.php
```php
// WT-PUB-001: Homepage dapat diakses tanpa login (HTTP 200)
public function test_homepage_is_accessible()

// WT-PUB-002: Halaman daftar produk dapat diakses
public function test_products_page_is_accessible()

// WT-PUB-003: Halaman detail produk dengan slug valid
public function test_product_detail_page_accessible_with_valid_slug()

// WT-PUB-004: Halaman detail produk dengan slug tidak ada (HTTP 404)
public function test_product_detail_returns_404_for_invalid_slug()

// WT-PUB-005: Halaman admin tidak dapat diakses tanpa login
public function test_admin_dashboard_requires_login()
```

### 4.3 Cara Menjalankan Test

```bash
# Jalankan semua test
php artisan test

# Jalankan test spesifik
php artisan test --filter=LoginTest

# Jalankan dengan coverage report
php artisan test --coverage

# Target coverage minimal untuk produksi: 70%
```

---

## 5. Kriteria Kelulusan (Pass/Fail Criteria)

### Kriteria Lulus (Go to Production):
| Kriteria | Target |
|---|---|
| Semua TC Must Have lulus Black-Box | 100% |
| Semua WT Feature Test lulus | 100% |
| Tidak ada bug Severity 1 (Critical) | 0 bug |
| Bug Severity 2 (Major) | Maksimal 2 bug dengan workaround |
| Halaman terbuka < 3 detik | Semua halaman publik |
| Tampilan responsif di 320px, 768px, 1280px | Lulus semua breakpoint |

### Severity Level Bug:
| Level | Keterangan | Contoh |
|---|---|---|
| S1 - Critical | Sistem tidak bisa digunakan | Login tidak bisa, data hilang |
| S2 - Major | Fitur utama tidak berfungsi | Upload foto gagal, CRUD error |
| S3 - Minor | Fitur kurang optimal | Tampilan sedikit bergeser |
| S4 - Trivial | Kosmetik | Typo, warna kurang sesuai |

---

## 6. Lingkungan Pengujian

| Lingkungan | Detail |
|---|---|
| OS | Windows 10/11 |
| Web Server | Laragon (Apache + MySQL) |
| PHP | 8.1+ |
| Browser | Chrome (utama), Firefox, Safari Mobile |
| Resolusi | 320px, 768px, 1280px, 1920px |
| Perangkat | Laptop + HP Android (simulasi pengguna desa) |

---

*Dokumen ini harus dilengkapi status setiap skenario setelah pengujian dilakukan.*
