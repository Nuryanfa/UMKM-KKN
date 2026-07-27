# Product Backlog
# Sistem Informasi UMKM Desa

**Versi:** 1.0
**Status:** Active
**Terakhir Diperbarui:** 2026-07-24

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
| F-001 | Setup project Laravel 11 baru (fresh install) | 🔴 Must Have | 📋 Backlog |
| F-002 | Konfigurasi database MySQL & `.env` | 🔴 Must Have | 📋 Backlog |
| F-003 | Buat semua migrasi database (8 tabel) | 🔴 Must Have | 📋 Backlog |
| F-004 | Buat seeder: User admin, kategori awal, settings default | 🔴 Must Have | 📋 Backlog |
| F-005 | Konfigurasi storage & symlink (`php artisan storage:link`) | 🔴 Must Have | 📋 Backlog |
| F-006 | Setup layout publik (Blade + Tailwind) | 🔴 Must Have | 📋 Backlog |
| F-007 | Setup layout admin dashboard (Blade + Tailwind) | 🔴 Must Have | 📋 Backlog |
| F-008 | Implementasi SettingHelper `setting('key')` | 🔴 Must Have | 📋 Backlog |
| F-009 | Setup GitHub repository & `.gitignore` | 🟡 Should Have | 📋 Backlog |

---

## EPIC 2 — Autentikasi Admin

| ID | Fitur | Prioritas | Status |
|---|---|---|---|
| A-001 | Halaman login admin (`/login`) | 🔴 Must Have | 📋 Backlog |
| A-002 | Proses autentikasi (email + password + bcrypt) | 🔴 Must Have | 📋 Backlog |
| A-003 | Middleware `IsAdmin` untuk proteksi route `/admin/*` | 🔴 Must Have | 📋 Backlog |
| A-004 | Fungsi logout | 🔴 Must Have | 📋 Backlog |
| A-005 | Redirect ke dashboard setelah login | 🔴 Must Have | 📋 Backlog |
| A-006 | Flash message error login gagal | 🔴 Must Have | 📋 Backlog |
| A-007 | Halaman ganti password admin | 🟡 Should Have | 📋 Backlog |
| A-008 | Rate limiting pada route login (mencegah brute force) | 🟡 Should Have | 📋 Backlog |

---

## EPIC 3 — Modul Kategori (Admin)

| ID | Fitur | Prioritas | Status |
|---|---|---|---|
| C-001 | Daftar kategori di admin | 🔴 Must Have | 📋 Backlog |
| C-002 | Tambah kategori (nama, icon, urutan) | 🔴 Must Have | 📋 Backlog |
| C-003 | Edit kategori | 🔴 Must Have | 📋 Backlog |
| C-004 | Hapus kategori (dengan validasi: tidak bisa hapus jika ada produk/UMKM) | 🔴 Must Have | 📋 Backlog |
| C-005 | Toggle aktif/nonaktif kategori | 🟡 Should Have | 📋 Backlog |
| C-006 | Urutkan kategori (drag & drop atau input urutan) | 🟢 Could Have | 📋 Backlog |

---

## EPIC 4 — Modul UMKM (Admin)

| ID | Fitur | Prioritas | Status |
|---|---|---|---|
| U-001 | Daftar UMKM di admin (dengan filter & pencarian) | 🔴 Must Have | 📋 Backlog |
| U-002 | Tambah UMKM (nama, pemilik, whatsapp, kategori, foto) | 🔴 Must Have | 📋 Backlog |
| U-003 | Edit UMKM | 🔴 Must Have | 📋 Backlog |
| U-004 | Hapus UMKM (Soft Delete) | 🔴 Must Have | 📋 Backlog |
| U-005 | Upload & preview foto UMKM (max 2MB, jpg/png/webp) | 🔴 Must Have | 📋 Backlog |
| U-006 | Slug otomatis dari nama UMKM | 🔴 Must Have | 📋 Backlog |
| U-007 | Toggle status aktif/nonaktif | 🔴 Must Have | 📋 Backlog |
| U-008 | Input Google Maps embed URL | 🟡 Should Have | 📋 Backlog |

---

## EPIC 5 — Modul Produk (Admin)

| ID | Fitur | Prioritas | Status |
|---|---|---|---|
| P-001 | Daftar produk di admin (dengan filter UMKM & kategori) | 🔴 Must Have | 📋 Backlog |
| P-002 | Tambah produk (nama, deskripsi, harga, satuan, UMKM, kategori) | 🔴 Must Have | 📋 Backlog |
| P-003 | Edit produk | 🔴 Must Have | 📋 Backlog |
| P-004 | Hapus produk (Soft Delete) | 🔴 Must Have | 📋 Backlog |
| P-005 | Upload foto utama produk (max 2MB, UUID filename) | 🔴 Must Have | 📋 Backlog |
| P-006 | Slug otomatis dari nama produk | 🔴 Must Have | 📋 Backlog |
| P-007 | Toggle stok status (tersedia / habis) | 🔴 Must Have | 📋 Backlog |
| P-008 | Toggle produk unggulan (is_featured) | 🔴 Must Have | 📋 Backlog |
| P-009 | Toggle aktif/nonaktif produk | 🔴 Must Have | 📋 Backlog |
| P-010 | Upload multi-foto produk (galeri foto tambahan) | 🟡 Should Have | 📋 Backlog |
| P-011 | Input harga bisa dikosongkan (tampil "Hubungi Kami") | 🟡 Should Have | 📋 Backlog |

---

## EPIC 6 — Modul Banner (Admin)

| ID | Fitur | Prioritas | Status |
|---|---|---|---|
| B-001 | Daftar banner di admin | 🔴 Must Have | 📋 Backlog |
| B-002 | Tambah banner (foto, judul, link URL) | 🔴 Must Have | 📋 Backlog |
| B-003 | Edit banner | 🔴 Must Have | 📋 Backlog |
| B-004 | Hapus banner | 🔴 Must Have | 📋 Backlog |
| B-005 | Toggle aktif/nonaktif banner | 🔴 Must Have | 📋 Backlog |
| B-006 | Atur urutan banner | 🟡 Should Have | 📋 Backlog |

---

## EPIC 7 — Modul Galeri (Admin)

| ID | Fitur | Prioritas | Status |
|---|---|---|---|
| G-001 | Daftar galeri di admin | 🔴 Must Have | 📋 Backlog |
| G-002 | Tambah foto galeri (foto, judul, keterangan) | 🔴 Must Have | 📋 Backlog |
| G-003 | Edit galeri | 🔴 Must Have | 📋 Backlog |
| G-004 | Hapus galeri | 🔴 Must Have | 📋 Backlog |
| G-005 | Toggle aktif/nonaktif | 🟡 Should Have | 📋 Backlog |

---

## EPIC 8 — Modul Pengaturan Website (Admin)

| ID | Fitur | Prioritas | Status |
|---|---|---|---|
| S-001 | Form pengaturan satu halaman (semua setting key) | 🔴 Must Have | 📋 Backlog |
| S-002 | Ubah nama & deskripsi website | 🔴 Must Have | 📋 Backlog |
| S-003 | Upload & ganti logo + favicon | 🔴 Must Have | 📋 Backlog |
| S-004 | Ubah teks hero section (judul & subjudul) | 🔴 Must Have | 📋 Backlog |
| S-005 | Ubah teks "Tentang Kami" & foto | 🔴 Must Have | 📋 Backlog |
| S-006 | Ubah kontak (telepon, email, WhatsApp, alamat) | 🔴 Must Have | 📋 Backlog |
| S-007 | Ubah Google Maps embed | 🟡 Should Have | 📋 Backlog |
| S-008 | Ubah link media sosial (Instagram, Facebook) | 🟡 Should Have | 📋 Backlog |
| S-009 | Ubah teks footer | 🟡 Should Have | 📋 Backlog |

---

## EPIC 9 — Halaman Publik

| ID | Fitur | Prioritas | Status |
|---|---|---|---|
| PB-001 | Homepage (Banner, Produk Unggulan, Kategori, UMKM, CTA WA) | 🔴 Must Have | 📋 Backlog |
| PB-002 | Halaman daftar produk (semua produk, grid responsive) | 🔴 Must Have | 📋 Backlog |
| PB-003 | Filter produk by kategori | 🔴 Must Have | 📋 Backlog |
| PB-004 | Pencarian produk by nama | 🔴 Must Have | 📋 Backlog |
| PB-005 | Halaman detail produk (foto, harga, deskripsi, info UMKM) | 🔴 Must Have | 📋 Backlog |
| PB-006 | Tombol "Pesan via WhatsApp" di halaman detail produk | 🔴 Must Have | 📋 Backlog |
| PB-007 | Halaman daftar UMKM (direktori, card grid) | 🔴 Must Have | 📋 Backlog |
| PB-008 | Halaman profil UMKM (info + daftar produk UMKM) | 🔴 Must Have | 📋 Backlog |
| PB-009 | Halaman galeri foto | 🔴 Must Have | 📋 Backlog |
| PB-010 | Halaman tentang kami | 🔴 Must Have | 📋 Backlog |
| PB-011 | Halaman kontak (form + maps embed) | 🔴 Must Have | 📋 Backlog |
| PB-012 | Tampilan responsif (mobile-first) | 🔴 Must Have | 📋 Backlog |
| PB-013 | WhatsApp floating button di semua halaman | 🟡 Should Have | 📋 Backlog |
| PB-014 | Filter produk by UMKM | 🟡 Should Have | 📋 Backlog |
| PB-015 | Halaman 404 custom | 🟡 Should Have | 📋 Backlog |
| PB-016 | Meta tag SEO (title, description per halaman) | 🟡 Should Have | 📋 Backlog |

---

## EPIC 10 — Dashboard Admin (Statistik)

| ID | Fitur | Prioritas | Status |
|---|---|---|---|
| D-001 | Statistik total produk, total UMKM, total kategori | 🔴 Must Have | 📋 Backlog |
| D-002 | Daftar produk terbaru di dashboard | 🟡 Should Have | 📋 Backlog |
| D-003 | Daftar UMKM terbaru di dashboard | 🟡 Should Have | 📋 Backlog |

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

*Backlog ini harus diperbarui setiap kali ada fitur selesai dikerjakan.*
