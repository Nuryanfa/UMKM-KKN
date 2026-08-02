# Product Backlog
# Sistem Informasi UMKM Desa

**Versi:** 1.0
**Status:** Active
**Terakhir Diperbarui:** 2026-08-01

---

## Keterangan Status

| Status | Keterangan |
|---|---|
| 📋 Backlog | Belum dikerjakan |
| 🔄 In Progress | Sedang dikerjakan |
| ✅ Done | Selesai & sudah diuji |
| ❌ Cancelled | Dibatalkan (keluar scope) |

## Keterangan Prioritas

| Prioritas | Keterangan |
|---|---|
| 🔴 Must Have | Wajib ada di versi 1.0 |
| 🟡 Should Have | Penting tapi bisa menyusul |
| 🟢 Could Have | Opsional, jika waktu cukup |

---

## EPIC 1 — Fondasi & Infrastruktur

| ID | Fitur | Prioritas | Status |
|---|---|---|---|
| F-001 | Setup project Laravel 11 baru (fresh install) | 🔴 Must Have | ✅ Done |
| F-002 | Konfigurasi database MySQL & `.env` | 🔴 Must Have | ✅ Done |
| F-003 | Buat semua migrasi database (8 tabel) | 🔴 Must Have | ✅ Done |
| F-004 | Buat seeder: User admin, kategori awal, settings default | 🔴 Must Have | ✅ Done |
| F-005 | Konfigurasi storage & symlink (`php artisan storage:link`) | 🔴 Must Have | ✅ Done |
| F-006 | Setup layout publik (Blade + Tailwind) | 🔴 Must Have | ✅ Done |
| F-007 | Setup layout admin dashboard (Blade + Tailwind) | 🔴 Must Have | ✅ Done |
| F-008 | Implementasi SettingHelper `setting('key')` | 🔴 Must Have | ✅ Done |
| F-009 | Setup GitHub repository & `.gitignore` | 🟡 Should Have | ✅ Done |

---

## EPIC 2 — Autentikasi Admin

| ID | Fitur | Prioritas | Status |
|---|---|---|---|
| A-001 | Halaman login admin (`/login`) | 🔴 Must Have | ✅ Done |
| A-002 | Proses autentikasi (email + password + bcrypt) | 🔴 Must Have | ✅ Done |
| A-003 | Middleware `IsAdmin` untuk proteksi route `/admin/*` | 🔴 Must Have | ✅ Done |
| A-004 | Fungsi logout | 🔴 Must Have | ✅ Done |
| A-005 | Redirect ke dashboard setelah login | 🔴 Must Have | ✅ Done |
| A-006 | Flash message error login gagal | 🔴 Must Have | ✅ Done |
| A-007 | Halaman ganti password admin | 🟡 Should Have | ✅ Done |
| A-008 | Rate limiting pada route login (mencegah brute force) | 🟡 Should Have | ✅ Done |

---

## EPIC 3 — Modul Kategori (Admin)

| ID | Fitur | Prioritas | Status |
|---|---|---|---|
| C-001 | Daftar kategori di admin | 🔴 Must Have | ✅ Done |
| C-002 | Tambah kategori (nama, icon, urutan) | 🔴 Must Have | ✅ Done |
| C-003 | Edit kategori | 🔴 Must Have | ✅ Done |
| C-004 | Hapus kategori (dengan validasi: tidak bisa hapus jika ada produk/UMKM) | 🔴 Must Have | ✅ Done |
| C-005 | Toggle aktif/nonaktif kategori | 🟡 Should Have | ✅ Done |
| C-006 | Urutkan kategori (drag & drop atau input urutan) | 🟢 Could Have | ✅ Done |

---

## EPIC 4 — Modul UMKM (Admin)

| ID | Fitur | Prioritas | Status |
|---|---|---|---|
| U-001 | Daftar UMKM di admin (dengan filter & pencarian) | 🔴 Must Have | ✅ Done |
| U-002 | Tambah UMKM (nama, pemilik, whatsapp, kategori, foto) | 🔴 Must Have | ✅ Done |
| U-003 | Edit UMKM | 🔴 Must Have | ✅ Done |
| U-004 | Hapus UMKM (Soft Delete) | 🔴 Must Have | ✅ Done |
| U-005 | Upload & preview foto UMKM (max 2MB, jpg/png/webp) | 🔴 Must Have | ✅ Done |
| U-006 | Slug otomatis dari nama UMKM | 🔴 Must Have | ✅ Done |
| U-007 | Toggle status aktif/nonaktif | 🔴 Must Have | ✅ Done |
| U-008 | Input Google Maps embed URL | 🟡 Should Have | ✅ Done |
| U-009 | Verifikasi UMKM (Trust Indicator) | 🔴 Must Have | ✅ Done |
| U-010 | Kisah Usaha / Storytelling | 🔴 Must Have | ✅ Done |

---

## EPIC 5 — Modul Produk (Admin)

| ID | Fitur | Prioritas | Status |
|---|---|---|---|
| P-001 | Daftar produk di admin (dengan filter UMKM & kategori) | 🔴 Must Have | ✅ Done |
| P-002 | Tambah produk (nama, deskripsi, harga, satuan, UMKM, kategori) | 🔴 Must Have | ✅ Done |
| P-003 | Edit produk | 🔴 Must Have | ✅ Done |
| P-004 | Hapus produk (Soft Delete) | 🔴 Must Have | ✅ Done |
| P-005 | Upload foto utama produk (max 2MB, UUID filename) | 🔴 Must Have | ✅ Done |
| P-006 | Slug otomatis dari nama produk | 🔴 Must Have | ✅ Done |
| P-007 | Toggle stok status (tersedia / habis) | 🔴 Must Have | ✅ Done |
| P-008 | Toggle produk unggulan (is_featured) | 🔴 Must Have | ✅ Done |
| P-009 | Toggle aktif/nonaktif produk | 🔴 Must Have | ✅ Done |
| P-010 | Upload multi-foto produk (galeri foto tambahan) | 🟡 Should Have | ✅ Done |
| P-011 | Input harga bisa dikosongkan (tampil "Hubungi Kami") | 🟡 Should Have | ✅ Done |

---

## EPIC 6 — Modul Banner (Admin)

| ID | Fitur | Prioritas | Status |
|---|---|---|---|
| B-001 | Daftar banner di admin | 🔴 Must Have | ✅ Done |
| B-002 | Tambah banner (foto, judul, link URL) | 🔴 Must Have | ✅ Done |
| B-003 | Edit banner | 🔴 Must Have | ✅ Done |
| B-004 | Hapus banner | 🔴 Must Have | ✅ Done |
| B-005 | Toggle aktif/nonaktif banner | 🔴 Must Have | ✅ Done |
| B-006 | Atur urutan banner | 🟡 Should Have | ✅ Done |

---

## EPIC 7 — Modul Galeri (Admin)

| ID | Fitur | Prioritas | Status |
|---|---|---|---|
| G-001 | Daftar galeri di admin | 🔴 Must Have | ✅ Done |
| G-002 | Tambah foto galeri (foto, judul, keterangan) | 🔴 Must Have | ✅ Done |
| G-003 | Edit galeri | 🔴 Must Have | ✅ Done |
| G-004 | Hapus galeri | 🔴 Must Have | ✅ Done |
| G-005 | Toggle aktif/nonaktif | 🟡 Should Have | ✅ Done |

---

## EPIC 8 — Modul Pengaturan Website (Admin)

| ID | Fitur | Prioritas | Status |
|---|---|---|---|
| S-001 | Form pengaturan satu halaman (semua setting key) | 🔴 Must Have | ✅ Done |
| S-002 | Ubah nama & deskripsi website | 🔴 Must Have | ✅ Done |
| S-003 | Upload & ganti logo + favicon | 🔴 Must Have | ✅ Done |
| S-004 | Ubah teks hero section (judul & subjudul) | 🔴 Must Have | ✅ Done |
| S-005 | Ubah teks "Tentang Kami" & foto | 🔴 Must Have | ✅ Done |
| S-006 | Ubah kontak (telepon, email, WhatsApp, alamat) | 🔴 Must Have | ✅ Done |
| S-007 | Ubah Google Maps embed | 🟡 Should Have | ✅ Done |
| S-008 | Ubah link media sosial (Instagram, Facebook) | 🟡 Should Have | ✅ Done |
| S-009 | Ubah teks footer | 🟡 Should Have | ✅ Done |

---

## EPIC 9 — Halaman Publik

| ID | Fitur | Prioritas | Status |
|---|---|---|---|
| PB-001 | Homepage (Banner, Produk Unggulan, Kategori, UMKM, CTA WA) | 🔴 Must Have | ✅ Done |
| PB-002 | Halaman daftar produk (semua produk, grid responsive) | 🔴 Must Have | ✅ Done |
| PB-003 | Filter produk by kategori | 🔴 Must Have | ✅ Done |
| PB-004 | Pencarian produk by nama | 🔴 Must Have | ✅ Done |
| PB-005 | Halaman detail produk (foto, harga, deskripsi, info UMKM) | 🔴 Must Have | ✅ Done |
| PB-006 | Tombol "Pesan via WhatsApp" di halaman detail produk | 🔴 Must Have | ✅ Done |
| PB-007 | Halaman daftar UMKM (direktori, card grid) | 🔴 Must Have | ✅ Done |
| PB-008 | Halaman profil UMKM (info + daftar produk UMKM) | 🔴 Must Have | ✅ Done |
| PB-009 | Halaman galeri foto | 🔴 Must Have | ✅ Done |
| PB-010 | Halaman tentang kami | 🔴 Must Have | ✅ Done |
| PB-011 | Halaman kontak (form + maps embed) | 🔴 Must Have | ✅ Done |
| PB-012 | Tampilan responsif (mobile-first) | 🔴 Must Have | ✅ Done |
| PB-013 | WhatsApp floating button di semua halaman | 🟡 Should Have | ✅ Done |
| PB-014 | Filter produk by UMKM | 🟡 Should Have | ✅ Done |
| PB-015 | Halaman 404 custom | 🟡 Should Have | ✅ Done |
| PB-016 | Meta tag SEO (title, description per halaman) | 🟡 Should Have | ✅ Done |
| PB-017 | Empty States yang Menarik | 🟡 Should Have | ✅ Done |
| PB-018 | Share & QR Code Produk/UMKM | 🟡 Should Have | ✅ Done |

---

## EPIC 10 — Dashboard Admin (Statistik)

| ID | Fitur | Prioritas | Status |
|---|---|---|---|
| D-001 | Statistik total produk, total UMKM, total kategori | 🔴 Must Have | ✅ Done |
| D-002 | Daftar pesanan terbaru di dashboard | 🟡 Should Have | ✅ Done |
| D-003 | Actionable Insights (To-Do Operasional) | 🔴 Must Have | ✅ Done |

---

## Versi 1.1 (Post-KKN)

| ID | Fitur | Prioritas | Catatan |
|---|---|---|---|
| V11-001 | Berita / Artikel Desa | 🟢 Could Have | Tambah tabel articles |
| V11-002 | FAQ (Tanya Jawab) | 🟢 Could Have | - |
| V11-003 | Statistik pengunjung (Google Analytics embed) | 🟢 Could Have | Script embed saja |
| V11-004 | Produk unggulan manual (pilih produk) | 🟢 Could Have | - |

---

## Versi 2.0 (Masa Depan)

| ID | Fitur | Catatan |
|---|---|---|
| V20-001 | Wisata Desa | Modul baru |
| V20-002 | BUMDes | Modul terpisah |
| V20-003 | Agenda/Event Desa | Modul kalender |
| V20-004 | Bank Sampah | Fitur komunitas |

---

*Backlog ini diperbarui otomatis setelah fitur selesai dikerjakan.*
