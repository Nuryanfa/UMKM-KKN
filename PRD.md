# Product Requirements Document (PRD)

## Sistem Informasi UMKM Desa

**Versi:** 1.0 (MVP KKN)
**Status:** Draft
**Project Owner:** Tim KKN
**System Owner (Setelah Serah Terima):** Karang Taruna / Pengelola UMKM Desa

---

# 1. Latar Belakang

Desa memiliki berbagai pelaku UMKM yang menghasilkan produk lokal berkualitas, namun promosi dan pemasaran masih dilakukan secara konvensional melalui WhatsApp, media sosial pribadi, atau penjualan langsung.

Belum terdapat media digital resmi yang menjadi pusat informasi seluruh UMKM desa sehingga masyarakat kesulitan menemukan informasi produk maupun pelaku usaha.

Melalui Program KKN, dikembangkan sebuah **Sistem Informasi UMKM Desa** yang bertujuan menjadi media promosi digital yang mudah digunakan, murah dalam operasional, dan dapat dikelola secara mandiri oleh Karang Taruna maupun pengelola UMKM setelah KKN selesai.

---

# 2. Tujuan Produk

## Tujuan Utama

Membangun platform digital UMKM desa yang:

* Menampilkan seluruh produk UMKM
* Menjadi media promosi resmi desa
* Mempermudah masyarakat menghubungi penjual
* Mudah dikelola oleh admin non-IT
* Dapat terus digunakan setelah KKN selesai

---

# 3. Scope Project

## In Scope (Versi 1.0)

✅ Landing Page

✅ Profil UMKM Desa

✅ Daftar UMKM

✅ Daftar Produk

✅ Detail Produk

✅ Kategori Produk

✅ Search Produk

✅ Banner Promosi

✅ Galeri

✅ Kontak

✅ Dashboard Admin

✅ CRUD Produk

✅ CRUD UMKM

✅ CRUD Kategori

✅ CRUD Banner

✅ CRUD Galeri

✅ Pengaturan Website

---

## Out of Scope

❌ Checkout

❌ Midtrans

❌ Keranjang

❌ Wishlist

❌ Voucher

❌ Ongkir

❌ Tracking

❌ Invoice

❌ Status Pembayaran

❌ Riwayat Transaksi

❌ Marketplace

---

# 4. Target User

## Pengunjung

Masyarakat umum

Calon pembeli

Wisatawan

---

## Admin

Karang Taruna

Pengelola UMKM

---

## Super Admin

Ketua Karang Taruna (opsional)

---

# 5. Permasalahan yang Diselesaikan

Saat ini

* Produk sulit ditemukan
* Promosi belum terpusat
* Belum ada katalog resmi
* Informasi UMKM tersebar
* Belum memiliki identitas digital

Website akan menjadi pusat informasi seluruh UMKM desa.

---

# 6. Business Goal

Website mampu meningkatkan

* Visibilitas UMKM
* Branding Desa
* Branding Produk
* Kemudahan Promosi
* Kemudahan Pengelolaan Produk

---

# 7. Success Criteria

Website berhasil apabila:

✅ Admin dapat belajar menggunakan sistem ≤ 1 jam

✅ Admin dapat menambah produk tanpa bantuan programmer

✅ Website tetap berjalan setelah KKN selesai

✅ Hosting dikelola oleh Karang Taruna

✅ Seluruh akun dimiliki organisasi

---

# 8. User Persona

## Admin

Umur

20-40 tahun

Kemampuan IT

Dasar

Perangkat

HP dan Laptop

Tujuan

Mengelola produk

Mengganti banner

Mengelola galeri

---

## Pengunjung

Umur

Semua

Perangkat

Mayoritas HP

Tujuan

Melihat produk

Menghubungi penjual

---

# 9. Arsitektur Sistem

```
Internet

↓

Shared Hosting

↓

Laravel

↓

Blade

↓

Business Logic

↓

MySQL

↓

Storage
```

---

# 10. Modul Sistem

## Modul Homepage

Menampilkan

* Banner
* Produk Terbaru
* Produk Unggulan
* Tentang UMKM
* CTA Hubungi Kami

---

## Modul UMKM

Menampilkan

* Profil UMKM
* Pemilik
* Kontak
* Produk yang dimiliki

---

## Modul Produk

Menampilkan

* Foto
* Harga
* Deskripsi
* Kategori
* Tombol WhatsApp

---

## Modul Galeri

Dokumentasi

Kegiatan

UMKM

Produk

---

## Modul Pengaturan

Mengubah

Logo

Alamat

WhatsApp

Email

Maps

Footer

Hero

---

# 11. Dashboard Admin

Dashboard

```
Dashboard

├── Produk

├── UMKM

├── Kategori

├── Banner

├── Galeri

└── Pengaturan
```

---

# 12. Database

```
users

categories

umkms

products

product_images

banners

galleries

settings
```

---

# 13. Relasi Database

```
Category

1

↓

N

Product

N

↓

1

UMKM
```

---

# 14. Alur Pengunjung

```
Masuk Website

↓

Cari Produk

↓

Lihat Detail

↓

Klik WhatsApp

↓

Chat Penjual
```

---

# 15. Alur Admin

```
Login

↓

Dashboard

↓

Produk

↓

Tambah Produk

↓

Upload Foto

↓

Simpan
```

---

# 16. Halaman Website

## Publik

* Beranda
* Produk
* UMKM
* Tentang
* Galeri
* Kontak

---

## Admin

* Dashboard
* Produk
* UMKM
* Banner
* Galeri
* Pengaturan

---

# 17. Non Functional Requirement

## Performance

Halaman terbuka kurang dari 3 detik

---

## Availability

24 Jam

---

## Security

Password menggunakan Hash (bcrypt)

Validasi Input

CSRF Protection Laravel

---

## Responsive

Desktop

Tablet

Mobile

---

## Backup

Minimal satu kali setiap bulan (atau sebelum perubahan besar) melalui cPanel atau phpMyAdmin.

---

## Usability

Admin baru mampu menggunakan website maksimal dalam waktu 1 jam setelah pelatihan.

---

# 18. Teknologi

Backend

Laravel

Frontend

Blade

Bootstrap / Tailwind

Database

MySQL

Hosting

Shared Hosting + cPanel

SSL

Let's Encrypt

---

# 19. Deployment

```
GitHub

↓

Local Development

↓

Testing

↓

Shared Hosting

↓

Production
```

---

# 20. Ownership

Website

↓

Karang Taruna

Hosting

↓

Karang Taruna

Domain

↓

Karang Taruna

Email

↓

Karang Taruna

Database

↓

Karang Taruna

Mahasiswa KKN hanya bertindak sebagai pengembang dan fasilitator implementasi.

---

# 21. Handover Package

* Source Code
* Database
* Buku Panduan Pengguna
* Buku Panduan Administrator
* Video Tutorial (opsional)
* Dokumen Akun Hosting & Domain
* SOP Backup
* SOP Perpanjangan Hosting
* Berita Acara Serah Terima

---

# 22. Roadmap

## Versi 1.0 (KKN)

* Landing Page
* UMKM
* Produk
* Dashboard
* WhatsApp Order
* Hosting
* Training

---

## Versi 1.1

* Berita Desa
* Artikel UMKM
* FAQ
* Produk Unggulan
* Statistik Pengunjung

---

## Versi 2.0

* Wisata Desa
* BUMDes
* Bank Sampah
* Agenda Desa
* Event UMKM

---

# 23. Risiko Proyek dan Mitigasi

| Risiko                            | Dampak                       | Mitigasi                                                            |
| --------------------------------- | ---------------------------- | ------------------------------------------------------------------- |
| Admin jarang memperbarui produk   | Website terlihat tidak aktif | Pelatihan admin dan penunjukan penanggung jawab yang jelas          |
| Hosting/domain tidak diperpanjang | Website tidak dapat diakses  | Semua akun menggunakan email organisasi dan dibuat SOP perpanjangan |
| Pergantian pengurus Karang Taruna | Akses hilang                 | Dokumen kredensial dan serah terima organisasi                      |
| Foto produk kurang baik           | Minat pembeli menurun        | Panduan sederhana pengambilan foto produk                           |
| Data produk tidak lengkap         | Informasi kurang bermanfaat  | Form standar pengumpulan data UMKM                                  |

# 24. Prinsip Pengembangan (Engineering Principles)

Dokumen ini menjadi "kompas" selama pengembangan. Setiap fitur baru harus memenuhi prinsip berikut:

1. **Sederhana lebih baik daripada kompleks.**
2. **Semua konfigurasi penting harus dapat diubah melalui dashboard.**
3. **Tidak ada fitur yang membutuhkan kemampuan teknis untuk operasional harian.**
4. **Website harus tetap dapat digunakan setelah tim KKN selesai bertugas.**
5. **Setiap fitur baru harus menjawab kebutuhan nyata hasil observasi.**
6. **Prioritaskan kemudahan penggunaan dibanding jumlah fitur.**
7. **Seluruh kepemilikan akun digital berada pada organisasi (Karang Taruna/UMKM), bukan individu mahasiswa.**

---

## Catatan sebagai System Analyst

Saya ingin memberikan satu rekomendasi terakhir yang menurut saya akan sangat meningkatkan kualitas proyek ini.

Saya menyarankan **PRD ini tidak dijadikan dokumen yang "mati"**. Jadikan sebagai acuan selama pengembangan dengan menambahkan dua dokumen pendamping:

1. **System Design Document (SDD)** — berisi ERD, struktur folder Laravel, alur modul, dan desain teknis.
2. **Product Backlog** — daftar fitur yang diprioritaskan (Must Have, Should Have, Could Have) lengkap dengan status pengerjaannya.

Dengan kombinasi **PRD + SDD + Product Backlog**, proyek KKN ini akan mengikuti praktik pengembangan perangkat lunak yang digunakan di industri. Selain membantu tim selama KKN, dokumentasi tersebut juga akan menjadi bukti bahwa proyek dikembangkan secara terstruktur, mulai dari analisis kebutuhan, perancangan, implementasi, hingga serah terima. Ini akan menjadi nilai tambah yang kuat untuk portofolio maupun pengalaman profesionalmu.
