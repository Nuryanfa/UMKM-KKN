# SRS v1.2 - Architecture Revision
**Sistem Informasi UMKM Desa Mandiri**

## 1. Tujuan Revisi
Dokumen ini merupakan revisi terhadap SRS v1.0 untuk menyelaraskan implementasi sistem dengan hasil observasi lapangan, wawancara Karang Taruna, serta kebutuhan operasional UMKM Desa.
Revisi ini berfokus pada:
- Penyederhanaan business process
- Kemudahan maintenance
- Keberlanjutan pasca KKN
- Meminimalkan beban operasional admin
- Menyesuaikan kebiasaan transaksi masyarakat menggunakan WhatsApp

## 2. Filosofi Sistem
Website bukan marketplace seperti Shopee.
Website adalah **Platform Digital UMKM Desa yang mempertemukan pembeli dengan pelaku UMKM**, sedangkan Karang Taruna bertugas mengelola informasi dan konten platform.
Dengan filosofi ini maka:
Karang Taruna -> Mengelola Website
Bukan -> Mengelola Transaksi

## 3. Aktor Sistem
### A. Administrator (Karang Taruna)
Hak akses:
- Login
- Dashboard
- CRUD Produk
- CRUD UMKM
- CRUD Banner
- CRUD Kategori
- CRUD User Admin
- Melihat daftar pesanan
- Backup Database
*Administrator tidak ikut dalam transaksi pembelian.*

### B. UMKM
UMKM bukan User Login. UMKM adalah entitas bisnis.
Data UMKM meliputi: Nama, Logo, Foto, Deskripsi, Nomor WhatsApp, Google Maps, Alamat, Jam Operasional, Status Aktif.

### C. Pembeli
Pembeli tidak perlu akun.
Pembeli dapat:
- Melihat produk
- Mencari produk
- Menambahkan ke keranjang
- Checkout
- Menghubungi UMKM

## 4. Business Process Baru
### A. Onboarding UMKM
Admin Login -> Tambah UMKM -> Tambah Produk -> Publish -> Produk tampil di Website

### B. Pembelian Produk
Homepage -> Cari Produk -> Detail Produk -> Tambah Keranjang -> Checkout -> Isi Data Pembeli -> Generate Order -> Generate WhatsApp -> Chat ke UMKM

### C. Penanganan Pesanan
- Website hanya membuat data order.
- Website tidak menerima pembayaran.
- Website tidak menjadi customer service.
- Website tidak meneruskan chat.
- Seluruh komunikasi dilakukan antara **Pembeli -> UMKM**

## 5. Revisi Keranjang
**Sebelumnya:** Cart bersifat Multi Vendor.
**Revisi:** Satu Cart hanya boleh berisi produk dari satu UMKM. Jika user menambahkan produk dari UMKM lain maka sistem memberikan pilihan:
*Keranjang Anda berisi produk dari UMKM A. Apakah ingin:*
- Mengosongkan keranjang dan beralih ke UMKM B
- Tetap melanjutkan belanja di UMKM A
**Alasan:** Lebih sederhana, sesuai bisnis nyata, tidak perlu split checkout, tidak perlu multi WA.

## 6. Checkout
Checkout terdiri dari: Identitas Pembeli (Nama, Nomor HP, Alamat, Catatan).
Setelah submit: Website membuat Order -> Order Item -> Generate WhatsApp
**Format WA:**
```
Halo UMKM Rancamanyar
Saya ingin memesan:
• Keripik Pisang x2
• Kerupuk Seblak x1

Nama: [Nama]
Alamat: [Alamat]

Terima kasih.
```

## 7. Dashboard Admin
Dashboard menampilkan:
- Statistik: Total UMKM, Total Produk, Total Pesanan
- Produk Unggulan
- Order Terbaru
- Quick Action: Tambah (Produk, UMKM, Banner, Kategori)

## 8. Modul Sistem
**Frontend:** Homepage, Kategori, UMKM, Produk, Search, Cart, Checkout, Tentang, Kontak
**Backend:** Dashboard, Kategori, UMKM, Produk, Banner, Admin User, Order, Setting, Backup

## 9. Database (Core Tables)
- **users:** Hanya Admin. Tidak ada seller.
- **umkms:** id, nama, slug, deskripsi, alamat, maps, whatsapp, jam_operasional, logo, status
- **products:** id, umkm_id, category_id, nama, slug, harga, stok, status, foto, featured
- **orders:** id, order_code, name, phone, address, notes, status, subtotal, created_at
- **order_items:** id, order_id, product_id, quantity, price, subtotal

## 10. Status Order
Draft -> WA Generated -> Diproses UMKM -> Selesai
*Status hanya untuk pencatatan. Tidak otomatis.*

## 11. Yang Tidak Diimplementasikan
Tidak ada: Seller Login, Register UMKM, Buyer Login, Payment Gateway, Midtrans, RajaOngkir, Tracking, Invoice Pajak, Rating, Review, Voucher, Cashback, Live Chat, Multi Vendor Checkout. (Dialihkan ke Roadmap V2).

## 12. Prinsip Pengembangan
- Sederhana lebih baik daripada kompleks.
- Mengikuti proses bisnis desa, bukan memaksakan proses bisnis marketplace besar.
- Setiap fitur harus memiliki manfaat yang jelas bagi pengguna.
- Karang Taruna hanya mengelola platform, bukan transaksi.
- UMKM bertanggung jawab atas komunikasi, pembayaran, dan pengiriman kepada pembeli.
- Website menjadi jembatan digital antara masyarakat dan UMKM.
- Pengembangan dilakukan secara bertahap (MVP → V1.5 → V2).

## 13. Arsitektur Kode (Refactoring)
- **Controller** hanya menangani HTTP request dan response.
- **Service Layer** menangani seluruh logika bisnis (misal: `CartService`, `CheckoutService`, `OrderService`, `WhatsAppService`, `DashboardService`).
- **Domain-Driven Grouping:** Service dikelompokkan dalam folder per entitas/domain.

## 14. Business Rules
1. Satu keranjang hanya boleh berisi produk dari satu UMKM.
2. Produk nonaktif tidak dapat dipesan.
3. UMKM nonaktif tidak muncul di katalog.
4. Checkout hanya dapat dilakukan jika keranjang tidak kosong.
5. Nomor WhatsApp UMKM wajib tersedia sebelum produk dipublikasikan.
6. Produk wajib memiliki kategori.
7. Order tidak dapat diubah setelah WhatsApp berhasil dibuat.
8. Karang Taruna tidak menjadi pihak transaksi.
