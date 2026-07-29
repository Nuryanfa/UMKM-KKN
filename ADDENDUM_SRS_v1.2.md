# Addendum SRS v1.2 — Website UMKM Desa Rancamanyar

**Status:** Revisi resmi terhadap Addendum SRS v1.1
**Alasan revisi:** Implementasi frontend menggunakan desain sumber dari Google Stitch (native Tailwind CSS) melalui workflow Antigravity + Stitch MCP. Mempertahankan kesetiaan visual terhadap purwarupa dinilai lebih rasional secara engineering daripada reverse-engineer seluruh utility class ke ekuivalen Bootstrap 5.
**Prinsip pengambilan keputusan:** Pivot arsitektur didokumentasikan pada saat terjadi di kode, bukan ditunda ke akhir proyek — mencegah utang dokumentasi.

---

## 1. Pivot Resmi: Bootstrap 5 → Tailwind CSS

**Sebelumnya (SRS asli, Section 3 & Addendum v1.1):** Bootstrap 5 ditetapkan sebagai framework CSS utama.

**Sekarang:** **Tailwind CSS** menjadi **Primary Framework**. **Bootstrap 5 berstatus Legacy (deprecated)** — tidak dihapus paksa dari kode yang sudah ada, tetapi tidak dipakai lagi untuk pengembangan baru. Jika ditemukan halaman lama yang masih memakai class Bootstrap, migrasikan ke Tailwind saat halaman tersebut disentuh ulang (bukan proyek migrasi massal terpisah).

**Alasan:**
- Google Stitch (alat desain sumber project ini) native menghasilkan markup Tailwind, sehingga konversi ke Bootstrap membutuhkan reverse-engineering manual yang memakan waktu signifikan tanpa menambah nilai
- Kombinasi Tailwind + Blade Component Architecture (lihat Section 3) menghasilkan tingkat maintainability yang setara atau lebih baik dari rencana partial-based Bootstrap sebelumnya

**Dampak ke dokumen sebelumnya:**
- `prompt-desain-umkm-desa-rancamanyar.md`, `perbaikan-section-tengah-footer.md`, `prompt-halaman-lanjutan.md`, `style-guide-komponen.md`, `master-layout-system.md` — seluruh referensi class Bootstrap (`bg-primary`, `rounded-pill`, `shadow-soft`, dsb.) di file-file ini menjadi **referensi konsep/token warna**, bukan lagi syntax literal yang dipakai. Nilai desainnya (hijau `#1F4D2C`, krem `#FAF8F3`, radius besar, shadow lembut) tetap berlaku penuh — hanya implementasi class-nya beralih ke Tailwind.
- `master-layout-system.md` Langkah 1-2 (partial navbar/footer Blade) **tetap berlaku**, tapi kini dilengkapi (bukan digantikan) oleh Component Architecture di Section 3 addendum ini.

---

## 2. Update Tech Stack (Section 3 SRS Asli)

| Item | SRS Asli / Addendum v1.1 | Status Saat Ini |
|---|---|---|
| CSS Framework | Bootstrap 5 | **Tailwind CSS** (Bootstrap: legacy/deprecated) |
| Interaksi ringan | Alpine.js (opsional) | Tetap Alpine.js (opsional) — tidak berubah |
| Laravel Version | Laravel 12 | **Belum final** — saat ini environment development memakai 10.50.2, keputusan final ditangguhkan ke tahap pre-deployment setelah pengecekan kompatibilitas versi PHP di Shared Hosting target (AnymHost) |
| PHP Version | 8.2+ | **Belum final** — saat ini development memakai 8.1+, mengikuti keputusan Laravel Version di atas |

> **Catatan:** Laravel/PHP version sengaja TIDAK diputuskan di addendum ini karena bergantung pada hasil pengecekan environment hosting yang belum dilakukan — beda karakteristik dengan keputusan CSS yang sudah final dan tidak bergantung faktor eksternal apapun.

---

## 3. Arsitektur Baru: Blade Component Library

**Ditambahkan sebagai standar pengembangan UI**, melengkapi arsitektur partial (navbar/footer) yang sudah ditetapkan di `master-layout-system.md`.

Lokasi: `resources/views/components/`

| Komponen | Fungsi |
|---|---|
| `<x-button>` | Tombol dengan varian (primary, secondary, outline, danger) dan ukuran |
| `<x-input>` | Input teks/email/password dengan style Tailwind konsisten, mendukung error message dan old-value binding |
| `<x-select>` | Dropdown pilihan |
| `<x-card>` | Kontainer shadow untuk form dan tabel |
| `<x-badge>` | Label status (success/warning/info/danger) |
| `<x-modal>` | Dipakai sesuai kebutuhan (konfirmasi hapus, dsb.) |

**Prinsip maintainability yang dijaga:** perubahan warna primary atau radius di seluruh sistem cukup dilakukan dengan mengedit 1 file komponen (misal `button.blade.php`), tidak perlu menyisir tiap halaman satu per satu. Ini menggantikan kebutuhan mendeskripsikan ulang style tombol/badge/form di setiap prompt generate halaman baru — Component Architecture menegakkan konsistensi secara struktural di level kode, bukan lewat instruksi berulang.

**Status implementasi saat ini:** komponen dasar sudah dibuat dan sudah dipakai di modul Kelola Pesanan dan Kelola User. Modul Produk, Kategori, Banner, UMKM sedang/telah diintegrasikan menyusul.

---

## 4. Strategi CSS Production: Static Build Pre-Deployment

**Masalah yang dicegah:** Tailwind Play CDN / `@tailwindcss/browser` secara eksplisit dinyatakan Tailwind sendiri sebagai *not intended for production* — memuat seluruh utility library di browser tanpa purging, berdampak ke performa (bertentangan dengan target load time < 3 detik di Section 8 SRS asli), dan menampilkan warning di console produksi.

**Solusi yang disepakati:**

1. **Development (sekarang):** Boleh memakai Tailwind CDN/Play CDN untuk kecepatan iterasi.
2. **Pre-Deployment (sebelum serah terima ke desa):** Jalankan kompilasi Tailwind **satu kali** (via Tailwind CLI atau Vite build) untuk menghasilkan satu file CSS statis murni, contoh: `public/css/app.css`.
3. **Production (Shared Hosting AnymHost):** Server HANYA menerima file `.css` statis hasil build + Blade template. **Tidak ada Node.js, `npm run`, atau build tool apapun yang berjalan di sisi server.**
4. **Kustomisasi warna oleh Karang Taruna:** Palet warna diekstraksi ke **CSS Variables** (`:root { --color-primary: #1F4D2C; ... }`) di dalam file statis tersebut, sehingga perubahan warna dasar tidak memerlukan build ulang — cukup edit value CSS variable di file `.css` langsung lewat cPanel File Manager kalau perlu, tanpa command line.

**Penanggung jawab build:** Karena Karang Taruna tidak diharapkan menjalankan build tool (sesuai prinsip maintainability SRS asli), proses build CSS ini dilakukan **sekali oleh tim developer/KKN sebelum serah terima**, bukan proses berkelanjutan yang harus dijalankan berulang oleh pengelola desa. Kalau di masa depan desa ingin menambah halaman baru dengan style baru, opsinya: (a) developer lanjutan menjalankan build ulang manual, atau (b) styling baru dibatasi memakai class yang sudah ter-compile di file CSS statis yang ada.

---

## 5. Dampak ke Dokumen Lain

- `AGENT.md` (Antigravity) — sudah diperbarui, Tailwind sebagai Primary Framework, Bootstrap Legacy. **Selaras dengan addendum ini.**
- `style-guide-komponen.md` — perlu **direvisi ulang** class Bootstrap-nya menjadi Tailwind equivalent (token warna/radius/shadow tidak berubah, hanya syntax). Ditandai sebagai pekerjaan menyusul, bukan bagian dari addendum ini.
- Roadmap V1/V2/V3 di Addendum v1.1 **tidak berubah** — pivot ini murni soal implementasi CSS, tidak mengubah scope fitur.

---

## 6. Ringkasan Keputusan (untuk dilampirkan ke laporan KKN)

> Frontend proyek beralih dari Bootstrap 5 ke Tailwind CSS untuk menjaga kesetiaan visual terhadap purwarupa desain yang dihasilkan Google Stitch, didukung oleh implementasi Blade Component Architecture yang menjaga prinsip maintainability sesuai SRS asli. Untuk mencegah risiko performa dan kompleksitas operasional di Shared Hosting, CSS di-compile menjadi file statis satu kali sebelum serah terima ke Karang Taruna — tanpa memerlukan Node.js atau build tool apapun berjalan di server produksi. Keputusan versi final Laravel/PHP ditangguhkan hingga pengecekan environment hosting selesai dilakukan.
