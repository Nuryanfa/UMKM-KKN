# System Design Document (SDD)
# Sistem Informasi UMKM Desa

**Versi:** 1.0
**Status:** Draft
**Tanggal:** 2026-07-24
**Penyusun:** Tim KKN

---

## 1. Ringkasan Sistem

Sistem Informasi UMKM Desa adalah aplikasi web berbasis **katalog digital** yang berfungsi sebagai media promosi resmi seluruh UMKM dalam satu desa. Sistem dirancang menggunakan pendekatan **monolitik sederhana** (Laravel + Blade) agar mudah di-deploy di shared hosting dan mudah dipelihara oleh administrator non-IT.

**Paradigma Sistem:**
> Bukan marketplace. Bukan e-commerce. Ini adalah **katalog digital + direktori UMKM** dengan pemesanan melalui WhatsApp.

---

## 2. Arsitektur Sistem

### 2.1 Arsitektur Tingkat Tinggi

```
┌─────────────────────────────────────────┐
│               INTERNET                  │
└───────────────────┬─────────────────────┘
                    │ HTTPS (SSL Let's Encrypt)
┌───────────────────▼─────────────────────┐
│           SHARED HOSTING (cPanel)        │
│  ┌──────────────────────────────────┐   │
│  │        Apache Web Server         │   │
│  └───────────────┬──────────────────┘   │
│  ┌───────────────▼──────────────────┐   │
│  │   Laravel 11 (PHP 8.1+)          │   │
│  │   Routes → Middleware             │   │
│  │   Controllers → Models            │   │
│  │   Blade Views + Assets            │   │
│  └───────────────┬──────────────────┘   │
│  ┌───────────────▼──────────────────┐   │
│  │         MySQL Database           │   │
│  └──────────────────────────────────┘   │
│  ┌──────────────────────────────────┐   │
│  │  Storage (Foto Produk/Galeri)    │   │
│  └──────────────────────────────────┘   │
└─────────────────────────────────────────┘
```

### 2.2 Layer Arsitektur Aplikasi

```
PRESENTATION LAYER  → Blade Views (public + admin)
       ↕
APPLICATION LAYER   → Controllers (PublicController, Admin/*)
       ↕
DATA LAYER          → Models (Eloquent ORM)
       ↕
DATABASE LAYER      → MySQL (8 tabel utama)
```

---

## 3. Entity Relationship Diagram (ERD)

### 3.1 Relasi Antar Tabel

```
categories ──1──────N── umkms ──1──────N── products
                                              │
                                              └──1──N── product_images

banners       (standalone)
galleries     (standalone)
settings      (key-value store)
users         (admin login)
```

### 3.2 Detail Kolom Per Tabel

#### Tabel: `users`
| Kolom | Tipe | Constraint | Keterangan |
|---|---|---|---|
| id | BIGINT UNSIGNED | PK | - |
| name | VARCHAR(100) | NOT NULL | Nama admin |
| email | VARCHAR(150) | UNIQUE | Email login |
| password | VARCHAR(255) | NOT NULL | Bcrypt hash |
| role | ENUM('admin','superadmin') | default: admin | - |
| is_active | BOOLEAN | default: 1 | Status akun |
| remember_token | VARCHAR(100) | NULLABLE | - |
| created_at | TIMESTAMP | NULLABLE | - |
| updated_at | TIMESTAMP | NULLABLE | - |

#### Tabel: `categories`
| Kolom | Tipe | Constraint | Keterangan |
|---|---|---|---|
| id | BIGINT UNSIGNED | PK | - |
| nama | VARCHAR(100) | NOT NULL | Makanan, Kerajinan, dll |
| slug | VARCHAR(120) | UNIQUE | URL-friendly name |
| deskripsi | TEXT | NULLABLE | - |
| icon | VARCHAR(255) | NULLABLE | Emoji atau path ikon |
| is_active | BOOLEAN | default: 1 | - |
| urutan | SMALLINT | default: 0 | Urutan tampil |
| created_at | TIMESTAMP | NULLABLE | - |
| updated_at | TIMESTAMP | NULLABLE | - |

#### Tabel: `umkms`
| Kolom | Tipe | Constraint | Keterangan |
|---|---|---|---|
| id | BIGINT UNSIGNED | PK | - |
| category_id | BIGINT UNSIGNED | FK → categories.id | Kategori usaha |
| nama_umkm | VARCHAR(150) | NOT NULL | Nama UMKM/toko |
| slug | VARCHAR(160) | UNIQUE | URL-friendly |
| pemilik | VARCHAR(100) | NOT NULL | Nama pemilik |
| deskripsi | TEXT | NULLABLE | Profil singkat |
| telepon | VARCHAR(20) | NULLABLE | - |
| whatsapp | VARCHAR(20) | NOT NULL | Nomor WA order |
| alamat | TEXT | NULLABLE | - |
| foto_umkm | VARCHAR(255) | NULLABLE | Path foto profil |
| maps_embed | TEXT | NULLABLE | Google Maps embed URL |
| status | ENUM('aktif','nonaktif') | default: aktif | - |
| created_at | TIMESTAMP | NULLABLE | - |
| updated_at | TIMESTAMP | NULLABLE | - |
| deleted_at | TIMESTAMP | NULLABLE | Soft Delete |

#### Tabel: `products`
| Kolom | Tipe | Constraint | Keterangan |
|---|---|---|---|
| id | BIGINT UNSIGNED | PK | - |
| umkm_id | BIGINT UNSIGNED | FK → umkms.id | Pemilik produk |
| category_id | BIGINT UNSIGNED | FK → categories.id | Kategori produk |
| nama_produk | VARCHAR(200) | NOT NULL | - |
| slug | VARCHAR(220) | UNIQUE | URL-friendly |
| deskripsi | TEXT | NULLABLE | - |
| harga | DECIMAL(12,0) | NULLABLE | NULL = "Hubungi Kami" |
| satuan | VARCHAR(30) | NULLABLE | ikat, kg, pcs, dll |
| stok_status | ENUM('tersedia','habis') | default: tersedia | - |
| foto_produk | VARCHAR(255) | NULLABLE | Foto utama |
| is_featured | BOOLEAN | default: 0 | Produk unggulan |
| is_active | BOOLEAN | default: 1 | Status tampil |
| urutan | SMALLINT | default: 0 | - |
| created_at | TIMESTAMP | NULLABLE | - |
| updated_at | TIMESTAMP | NULLABLE | - |
| deleted_at | TIMESTAMP | NULLABLE | Soft Delete |

#### Tabel: `product_images`
| Kolom | Tipe | Constraint | Keterangan |
|---|---|---|---|
| id | BIGINT UNSIGNED | PK | - |
| product_id | BIGINT UNSIGNED | FK → products.id, CASCADE | - |
| path | VARCHAR(255) | NOT NULL | Path gambar tambahan |
| urutan | SMALLINT | default: 0 | - |
| created_at | TIMESTAMP | NULLABLE | - |
| updated_at | TIMESTAMP | NULLABLE | - |

#### Tabel: `banners`
| Kolom | Tipe | Constraint | Keterangan |
|---|---|---|---|
| id | BIGINT UNSIGNED | PK | - |
| judul | VARCHAR(150) | NULLABLE | Teks overlay |
| deskripsi | VARCHAR(255) | NULLABLE | Subtext |
| foto | VARCHAR(255) | NOT NULL | Path gambar |
| link_url | VARCHAR(255) | NULLABLE | Link klik banner |
| is_active | BOOLEAN | default: 1 | - |
| urutan | SMALLINT | default: 0 | - |
| created_at | TIMESTAMP | NULLABLE | - |
| updated_at | TIMESTAMP | NULLABLE | - |

#### Tabel: `galleries`
| Kolom | Tipe | Constraint | Keterangan |
|---|---|---|---|
| id | BIGINT UNSIGNED | PK | - |
| judul | VARCHAR(150) | NULLABLE | Judul foto |
| keterangan | TEXT | NULLABLE | Caption foto |
| foto | VARCHAR(255) | NOT NULL | Path gambar |
| urutan | SMALLINT | default: 0 | - |
| is_active | BOOLEAN | default: 1 | - |
| created_at | TIMESTAMP | NULLABLE | - |
| updated_at | TIMESTAMP | NULLABLE | - |

#### Tabel: `settings`
| Kolom | Tipe | Constraint | Keterangan |
|---|---|---|---|
| id | BIGINT UNSIGNED | PK | - |
| key | VARCHAR(100) | UNIQUE | Nama config |
| value | TEXT | NULLABLE | Nilai config |
| type | VARCHAR(20) | default: text | text/image/textarea/url |
| label | VARCHAR(100) | NULLABLE | Label di form admin |
| updated_at | TIMESTAMP | NULLABLE | - |

**Daftar Key Settings Bawaan:**

| Key | Label | Type |
|---|---|---|
| nama_website | Nama Website | text |
| deskripsi_website | Deskripsi Singkat | textarea |
| logo | Logo Website | image |
| favicon | Favicon | image |
| hero_title | Judul Hero Section | text |
| hero_subtitle | Subjudul Hero | text |
| tentang_kami | Teks Tentang Kami | textarea |
| foto_tentang | Foto Tentang Kami | image |
| alamat | Alamat | textarea |
| telepon | Telepon | text |
| email | Email | text |
| whatsapp | WhatsApp Utama | text |
| maps_embed | Google Maps Embed | textarea |
| facebook | Link Facebook | url |
| instagram | Link Instagram | url |
| footer_text | Teks Footer | text |

---

## 4. Database Indexing Strategy

```sql
-- Index untuk pencarian & filter produk
ALTER TABLE products ADD INDEX idx_products_search (nama_produk, is_active);
ALTER TABLE products ADD INDEX idx_products_filter (umkm_id, category_id, is_active);
ALTER TABLE products ADD INDEX idx_products_featured (is_featured, is_active);

-- Index untuk UMKM
ALTER TABLE umkms ADD INDEX idx_umkms_status (status, category_id);

-- Index untuk tampilan berurut
ALTER TABLE banners ADD INDEX idx_banners_active (is_active, urutan);
ALTER TABLE galleries ADD INDEX idx_galleries_active (is_active, urutan);
ALTER TABLE categories ADD INDEX idx_categories_active (is_active, urutan);
```

---

## 5. Struktur Folder Laravel

```
UMKM-Web/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── PublicController.php        ← semua halaman publik
│   │   │   └── Admin/
│   │   │       ├── DashboardController.php
│   │   │       ├── ProductController.php
│   │   │       ├── UmkmController.php
│   │   │       ├── CategoryController.php
│   │   │       ├── BannerController.php
│   │   │       ├── GalleryController.php
│   │   │       └── SettingController.php
│   │   ├── Middleware/
│   │   │   └── IsAdmin.php                 ← proteksi route admin
│   │   └── Requests/
│   │       ├── StoreProductRequest.php
│   │       └── StoreUmkmRequest.php
│   ├── Models/
│   │   ├── User.php
│   │   ├── Category.php
│   │   ├── Umkm.php
│   │   ├── Product.php
│   │   ├── ProductImage.php
│   │   ├── Banner.php
│   │   ├── Gallery.php
│   │   └── Setting.php
│   └── Helpers/
│       └── SettingHelper.php               ← helper: setting('nama_website')
├── database/
│   ├── migrations/                         ← 8 migration files
│   └── seeders/
│       ├── DatabaseSeeder.php
│       ├── UserSeeder.php
│       ├── CategorySeeder.php
│       ├── SettingSeeder.php
│       └── DemoDataSeeder.php
├── resources/
│   └── views/
│       ├── layouts/
│       │   ├── public.blade.php
│       │   └── admin.blade.php
│       ├── public/
│       │   ├── home.blade.php
│       │   ├── products/
│       │   ├── umkm/
│       │   ├── gallery.blade.php
│       │   ├── about.blade.php
│       │   └── contact.blade.php
│       └── admin/
│           ├── dashboard.blade.php
│           ├── products/
│           ├── umkm/
│           ├── categories/
│           ├── banners/
│           ├── galleries/
│           └── settings/
└── storage/
    └── app/public/
        ├── products/
        ├── umkm/
        ├── banners/
        ├── gallery/
        └── settings/
```

---

## 6. URL & Routes Design

### Halaman Publik

| Method | URL | Nama Route |
|---|---|---|
| GET | `/` | public.home |
| GET | `/produk` | public.products |
| GET | `/produk/{slug}` | public.products.show |
| GET | `/umkm` | public.umkms |
| GET | `/umkm/{slug}` | public.umkms.show |
| GET | `/galeri` | public.gallery |
| GET | `/tentang-kami` | public.about |
| GET | `/kontak` | public.contact |

### Dashboard Admin

| Method | URL | Nama Route |
|---|---|---|
| GET | `/admin` | admin.dashboard |
| GET/POST | `/admin/produk` | admin.products.index / store |
| GET/PUT/DELETE | `/admin/produk/{id}` | admin.products.edit / update / destroy |
| GET/POST | `/admin/umkm` | admin.umkm.index / store |
| GET/PUT/DELETE | `/admin/umkm/{id}` | admin.umkm.edit / update / destroy |
| GET/POST | `/admin/kategori` | admin.categories.* |
| GET/POST | `/admin/banner` | admin.banners.* |
| GET/POST | `/admin/galeri` | admin.galleries.* |
| GET/POST | `/admin/pengaturan` | admin.settings.index / update |

### Auth

| Method | URL | Keterangan |
|---|---|---|
| GET | `/login` | Halaman login |
| POST | `/login` | Proses login |
| POST | `/logout` | Proses logout |

---

## 7. Alur Sistem (Flow)

### Alur Pengunjung

```
Buka Website
    → Homepage (Banner + Produk Unggulan + UMKM)
    → Cari Produk / Browse Kategori
    → Detail Produk (Foto, Harga, Deskripsi)
    → Klik "Pesan via WhatsApp"
    → Chat langsung dengan penjual
```

### Alur Admin

```
Buka /login → Input email+password
    → Middleware IsAdmin → Dashboard
    → Kelola Produk/UMKM/Banner/Galeri/Pengaturan
    → Upload foto → Validasi (2MB, jpg/png/webp)
    → Simpan → Flash message "Berhasil"
```

---

## 8. Keamanan Sistem

| Aspek | Implementasi |
|---|---|
| Autentikasi | Laravel Auth bawaan (email + bcrypt) |
| Otorisasi | Middleware IsAdmin melindungi `/admin/*` |
| CSRF | Token CSRF aktif di seluruh form |
| Input Validation | Form Request khusus per modul |
| File Upload | MIME type: jpg/png/webp, max 2MB, nama file UUID |
| Session | Disimpan di database, bukan file |
| Produksi | APP_DEBUG=false, APP_ENV=production |

---

## 9. Teknologi Stack

| Komponen | Teknologi |
|---|---|
| Backend | Laravel 11 (PHP 8.1+) |
| Frontend | Blade + Tailwind CSS 3.x |
| Database | MySQL 8.0+ |
| Storage | Local Disk (cPanel) |
| Hosting | Shared Hosting + cPanel |
| SSL | Let's Encrypt |
| Version Control | Git + GitHub |

> Tidak menggunakan Livewire, Inertia, Vue, atau React untuk menjaga kompatibilitas maksimal dengan shared hosting dan kemudahan maintenance.

---

*Dokumen ini menjadi acuan teknis utama selama pengembangan.*
