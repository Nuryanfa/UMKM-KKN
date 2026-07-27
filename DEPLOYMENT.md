# Deployment & Handover Guide
# Sistem Informasi UMKM Desa

**Versi:** 1.0
**Status:** Draft
**Tanggal:** 2026-07-24
**Penyusun:** Tim KKN

---

## Bagian A — Panduan Deployment (Developer)

Panduan ini untuk tim KKN yang melakukan deployment ke shared hosting.

---

### A.1 Prasyarat Sebelum Deploy

Pastikan hal-hal berikut sudah tersedia:
- [ ] Akun shared hosting aktif (Niagahoster / Rumahweb / IDCloudHost / dll)
- [ ] Domain sudah diarahkan ke hosting (DNS Propagation selesai)
- [ ] PHP 8.1+ tersedia di hosting
- [ ] MySQL tersedia di hosting
- [ ] Akses cPanel
- [ ] SSL Let's Encrypt sudah diaktifkan di cPanel

---

### A.2 Langkah Deployment

#### Step 1: Persiapkan File Lokal
```bash
# Di komputer lokal, pastikan semua selesai
php artisan test                     # Pastikan semua test lulus
php artisan config:clear
php artisan cache:clear
php artisan view:clear

# Buat arsip project (kecualikan folder yang tidak perlu)
# Kecualikan: node_modules/, .git/, storage/app/public/
```

#### Step 2: Upload File ke Hosting
1. Login ke cPanel hosting
2. Buka **File Manager**
3. Upload seluruh file project ke folder `public_html/` (atau subdomain folder)
4. Pastikan folder `public/` Laravel menjadi root yang diakses domain

> **Catatan Shared Hosting:** Pada shared hosting dengan cPanel, struktur folder harus disesuaikan:
> - Isi folder `public/` Laravel → pindahkan ke `public_html/`
> - File Laravel lainnya (app, bootstrap, config, dll) → simpan **satu level di atas** `public_html/`

#### Step 3: Buat Database di cPanel
1. Buka **MySQL Databases** di cPanel
2. Buat database baru → contoh: `namacpanel_umkm`
3. Buat user MySQL baru dengan password kuat
4. Tambahkan user ke database dengan **All Privileges**
5. Catat: nama database, username, password

#### Step 4: Konfigurasi `.env` di Hosting
1. Upload atau edit file `.env` di root project
2. Sesuaikan nilai berikut:
```env
APP_NAME="UMKM Desa [Nama Desa]"
APP_ENV=production
APP_KEY=                        # akan di-generate
APP_DEBUG=false                 # WAJIB false
APP_URL=https://namadomain.com

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=namacpanel_umkm    # nama database yang dibuat
DB_USERNAME=namacpanel_user    # username MySQL
DB_PASSWORD=passwordkuat123    # password MySQL

SESSION_DRIVER=database
FILESYSTEM_DISK=local
```

#### Step 5: Generate Key & Jalankan Migrasi
Gunakan **Terminal SSH** atau **cPanel Terminal**:
```bash
php artisan key:generate
php artisan migrate --force
php artisan db:seed --force
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

#### Step 6: Tes Production
1. Buka domain di browser
2. Pastikan homepage tampil normal
3. Buka `/login` → coba login dengan akun admin
4. Uji tambah produk dan upload foto
5. Cek tampilan di HP (mode mobile)

---

### A.3 Troubleshooting Umum

| Masalah | Solusi |
|---|---|
| Error 500 setelah deploy | Cek `storage/logs/laravel.log`, pastikan `APP_DEBUG=false` dan `APP_KEY` sudah di-generate |
| Foto tidak tampil | Jalankan ulang `php artisan storage:link`, cek permission folder `storage/` (755) |
| Halaman admin tidak bisa diakses | Pastikan session berjalan, cek tabel `sessions` di database |
| Database connection error | Periksa kembali nilai DB_HOST, DB_DATABASE, DB_USERNAME, DB_PASSWORD di `.env` |
| URL tidak ditemukan (404) | Pastikan file `.htaccess` di `public_html/` ada dan mod_rewrite aktif |

---

### A.4 Checklist Post-Deployment

- [ ] Homepage tampil dengan benar
- [ ] Login admin berhasil
- [ ] Tambah produk berhasil (termasuk upload foto)
- [ ] Tampilan responsif di HP
- [ ] Pengaturan website dapat diubah dan langsung tampil
- [ ] URL menggunakan HTTPS (SSL aktif)
- [ ] Logo dan favicon tampil
- [ ] Tombol WhatsApp berfungsi

---

## Bagian B — SOP Operasional (Untuk Karang Taruna)

Panduan ini untuk admin Karang Taruna yang mengelola website sehari-hari.

---

### B.1 Cara Login Admin

1. Buka browser (Chrome / Firefox)
2. Ketik alamat website + `/login`
   - Contoh: `https://umkm-desaanda.com/login`
3. Masukkan Email dan Password yang sudah diberikan
4. Klik tombol **"Login"**
5. Anda akan masuk ke halaman **Dashboard**

> **⚠️ Penting:** Jangan bagikan Email dan Password ke sembarang orang.

---

### B.2 Cara Tambah Produk Baru

1. Login ke dashboard admin
2. Klik menu **"Produk"** di sidebar kiri
3. Klik tombol **"Tambah Produk"**
4. Isi formulir:
   - **Nama Produk** *(wajib)* — contoh: "Keripik Singkong Original"
   - **UMKM** *(wajib)* — pilih nama toko/UMKM dari daftar
   - **Kategori** *(wajib)* — pilih kategori yang sesuai
   - **Harga** — isi harga, atau kosongkan jika "Hubungi Kami"
   - **Satuan** — contoh: kg, pcs, ikat, bungkus
   - **Deskripsi** — penjelasan singkat produk
   - **Foto Produk** — klik "Pilih File", pilih foto dari HP/laptop
5. Klik tombol **"Simpan"**
6. Produk akan langsung tampil di website

> **📸 Tips Foto:** Gunakan foto dengan pencahayaan baik, latar putih atau bersih, format JPG atau PNG, ukuran file di bawah 2MB.

---

### B.3 Cara Tambah UMKM Baru

1. Klik menu **"UMKM"** di sidebar
2. Klik tombol **"Tambah UMKM"**
3. Isi formulir:
   - **Nama UMKM** *(wajib)* — nama toko/usaha
   - **Nama Pemilik** *(wajib)*
   - **Nomor WhatsApp** *(wajib)* — nomor aktif pemilik
   - **Kategori Usaha** *(wajib)*
   - **Alamat** — alamat lokasi usaha
   - **Deskripsi** — profil singkat UMKM
   - **Foto UMKM** — foto logo atau foto toko
4. Klik **"Simpan"**

---

### B.4 Cara Ganti Banner Website

1. Klik menu **"Banner"** di sidebar
2. Untuk tambah banner baru → klik **"Tambah Banner"**
3. Upload foto banner (disarankan ukuran landscape: 1200 x 450 pixel)
4. Isi judul dan deskripsi jika perlu
5. Klik **"Simpan"**
6. Untuk mengatur urutan → ubah angka urutan pada masing-masing banner

---

### B.5 Cara Ubah Pengaturan Website

1. Klik menu **"Pengaturan"** di sidebar
2. Halaman pengaturan berisi semua konfigurasi website:
   - Nama Website
   - Logo
   - Informasi Kontak (telepon, email, WhatsApp)
   - Teks Tentang Kami
   - Link Media Sosial
3. Ubah nilai yang diinginkan
4. Klik tombol **"Simpan Pengaturan"**
5. Perubahan langsung tampil di website publik

---

## Bagian C — SOP Backup Database

Lakukan backup **minimal 1 kali per bulan** atau sebelum melakukan perubahan besar.

### C.1 Cara Backup via cPanel

1. Login ke cPanel hosting
2. Cari dan buka menu **"MySQL Databases"** atau **"phpMyAdmin"**
3. Di phpMyAdmin → pilih database `namacpanel_umkm`
4. Klik tab **"Export"**
5. Pilih format **SQL**
6. Klik **"Go"** → file `.sql` akan terunduh
7. Simpan file tersebut di tempat aman (Google Drive / folder komputer)

### C.2 Cara Backup File & Foto

1. Di cPanel → buka **File Manager**
2. Klik kanan folder project → pilih **"Compress"** (format .zip)
3. Unduh file zip tersebut
4. Simpan di Google Drive atau hard disk eksternal

### C.3 Jadwal Backup yang Disarankan

| Frekuensi | Kondisi |
|---|---|
| Setiap bulan | Backup rutin |
| Sebelum tambah banyak produk | Backup manual |
| Sebelum perpanjang hosting | Backup manual |
| Setelah pelatihan admin baru | Backup manual |

---

## Bagian D — SOP Perpanjangan Hosting & Domain

> ⚠️ Jika hosting/domain tidak diperpanjang, website **tidak dapat diakses** oleh siapapun.

### D.1 Jadwal & Cara Cek Masa Aktif

1. Login ke panel hosting (Niagahoster / Rumahweb / dll) menggunakan **email organisasi**
2. Cek menu **"My Products"** atau **"Layanan Saya"**
3. Perhatikan tanggal kadaluarsa domain dan hosting
4. **Rekomendasi:** Perpanjang **30 hari sebelum** tanggal kadaluarsa

### D.2 Prosedur Perpanjangan

1. Login ke akun hosting dengan email organisasi (milik Karang Taruna)
2. Pilih layanan yang akan diperpanjang
3. Klik **"Perpanjang"**
4. Pilih periode perpanjangan (disarankan: 1 tahun)
5. Lakukan pembayaran
6. Simpan bukti pembayaran

### D.3 Estimasi Biaya Tahunan (Referensi)

| Layanan | Estimasi Biaya/Tahun |
|---|---|
| Domain `.com` | Rp 150.000 – 200.000 |
| Domain `.id` | Rp 350.000 – 500.000 |
| Shared Hosting (Basic) | Rp 250.000 – 500.000 |
| **Total Estimasi** | **Rp 400.000 – 700.000/tahun** |

*Harga dapat berubah. Selalu cek harga terkini di website penyedia.*

---

## Bagian E — Berita Acara Serah Terima

```
BERITA ACARA SERAH TERIMA
SISTEM INFORMASI UMKM DESA [NAMA DESA]

Pada hari _________, tanggal _________ bulan _________ tahun _________,
telah dilaksanakan serah terima Sistem Informasi UMKM Desa dari
Tim KKN [Nama Universitas] kepada Karang Taruna Desa [Nama Desa].

Yang menyerahkan:
Nama      : ________________________________
NIM       : ________________________________
Jabatan   : Ketua Tim KKN
TTD       : ________________________________

Yang menerima:
Nama      : ________________________________
Jabatan   : ________________________________ (Karang Taruna)
TTD       : ________________________________

Mengetahui:
Nama      : ________________________________
Jabatan   : Kepala Desa / DPL
TTD       : ________________________________

Daftar yang diserahkan:
[ ] Source Code (GitHub / Flash Disk)
[ ] Akun Hosting (email + password)
[ ] Akun Domain (email + password)
[ ] Akun Admin Website (email + password)
[ ] Panduan Pengguna (dokumen ini)
[ ] Video Tutorial (opsional)
[ ] Dokumen PRD, SDD
[ ] SOP Backup
[ ] SOP Perpanjangan Hosting
[ ] Backup Database (file .sql)
```

---

*Dokumen ini menjadi panduan resmi operasional dan serah terima website UMKM Desa.*
