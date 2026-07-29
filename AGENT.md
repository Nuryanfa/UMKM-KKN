---
trigger: always_on
description: Tech stack wajib untuk project Desa Mandiri
---
# Tech Stack — JANGAN DIUBAH
Project ini WAJIB menggunakan:
- Laravel (Versi 10 atau 12 tergantung dukungan Shared Hosting final)
- Blade Template
- Alpine.js (opsional untuk interaksi ringan)

**UI Framework:**
- Primary: Tailwind CSS
- Legacy: Bootstrap 5 (deprecated)

Gunakan **Component Architecture** (Laravel Blade Components) untuk elemen UI berulang (seperti `<x-button>`, `<x-card>`). 
JANGAN scaffold React, Next.js, Vue, atau Flutter meskipun desain sumber dari Stitch. Semua kode HTML/CSS dari Stitch harus dikonversi manual ke syntax Blade (@include, @yield, {{ }}).

Alasan: hosting target adalah Shared Hosting dengan cPanel, dan sistem harus dikelola pasca-KKN oleh Karang Taruna tanpa build tool kompleks. Gunakan Tailwind CSS yang di-build secara statis untuk production.