# LAPORAN UJIAN AKHIR SEMESTER (UAS)
## INTERAKSI MANUSIA DAN KOMPUTER

**Pengembangan Portal Sekolah Tinggi Bisnis Nusantara (Modul Inkubator Bisnis) Menggunakan Pendekatan AI-Driven UI Design & Laravel 13**

---

**Disusun Oleh:**

| | |
|---|---|
| Nama | Muhammad Faza Husnan |
| NIM | C030325024 |
| Absen | 5 |
| Kelas / Semester | Teknik Informatika 3B -- Semester III |
| Dosen Pengampu | Arifin Noor Asyikin, ST, MT |
| Tanggal Penyusunan | Desember 2026 |

---

## DAFTAR ISI RINGKAS

- **BAB I -- Pendahuluan:** Gambaran Umum Permasalahan, Sasaran Pengembangan, dan Perangkat yang Digunakan.
- **BAB II -- Metodologi & Spesifikasi Sistem:** Pendekatan UCD & RBAC, Rancangan Entitas Basis Data, serta Organisasi Direktori.
- **BAB III -- Proses Perancangan hingga Implementasi:** Iterasi Mockup Stitch, Integrasi MCP, Purwarupa Statis, dan Aplikasi Laravel 13.
- **BAB IV -- Verifikasi Antarmuka & Publikasi:** Pengujian Responsif Publik, Panel Pengelola Admin, dan Evaluasi Deployment.
- **BAB V -- Penutup:** Kesimpulan dan Saran Pengembangan Lanjutan.

---

## BAB I -- PENDAHULUAN

### 1.1 Gambaran Umum Permasalahan

Penyampaian informasi akademik dan pengelolaan kegiatan kewirausahaan mahasiswa di lingkungan perguruan tinggi membutuhkan antarmuka web yang terstruktur, cepat dipahami, serta ramah terhadap berbagai ukuran layar. Pada banyak situs institusi, informasi penting seperti profil startup mahasiswa, katalog produk, jadwal program inkubasi, maupun pengumuman sering kali tersaji kurang konsisten sehingga menyulitkan mahasiswa, calon mahasiswa, maupun dosen saat mengaksesnya melalui perangkat ponsel.

Pada proyek UAS mata kuliah Interaksi Manusia dan Komputer (IMK) ini, dikembangkan sebuah portal web resmi Sekolah Tinggi Bisnis Nusantara yang menitikberatkan pada pengelolaan **Inkubator Bisnis & Produk Mahasiswa**, sekaligus menyediakan ruang pengelolaan khusus bagi administrator. Seluruh proses dikerjakan mengikuti alur *User-Centered Design* (UCD) yang dipadukan dengan perangkat bantu AI modern mulai dari perancangan antarmuka hingga publikasi daring.

### 1.2 Sasaran Pengembangan

1. Menyusun antarmuka web yang memperhatikan kejelasan hierarki informasi, kontras warna yang nyaman dibaca, serta konsistensi komponen antarhalaman.
2. Melakukan perbaikan desain secara bertahap berdasarkan evaluasi keterbacaan pada layar sempit (mobile 360 px) dan layar lebar (desktop 1366 px).
3. Memanfaatkan integrasi konteks desain melalui Model Context Protocol (MCP) agar transisi dari rancangan visual ke kode berjalan akurat.
4. Membangun aplikasi web dinamis menggunakan Laravel 13 yang memisahkan akses publik (tanpa login) dengan ruang pengelolaan data (terautentikasi).
5. Memastikan aplikasi terhubung dengan basis data daring PostgreSQL (Supabase) dan dapat diakses publik melalui layanan cloud serverless.

### 1.3 Perangkat dan Lingkungan Pengembangan

| Kategori | Perangkat / Stack | Peran Utama |
|---|---|---|
| Desain Antarmuka | Google Stitch | Penyusunan mockup awal, iterasi revisi tata letak, pengelolaan token visual. |
| Integrasi & Kode | Antigravity IDE (MCP) & OpenCode CLI | Penarikan spesifikasi desain ke proyek lokal dan bantuan generasi kode modular. |
| Framework Web | Laravel 13, Blade, Tailwind CSS v4, Alpine.js | Pengembangan logika server, antarmuka responsif, dan filter data interaktif. |
| Penyimpanan Data | MySQL/SQLite (Lokal) & PostgreSQL (Supabase) | Manajemen tabel relasional untuk data startup, produk, dan informasi pendukung. |
| Publikasi & Uji | Vercel Serverless & Chrome DevTools | Penayangan aplikasi secara publik serta pengujian tampilan di berbagai resolusi. |

---

## BAB II -- METODOLOGI & SPESIFIKASI SISTEM

### 2.1 Pendekatan Perancangan dan Pemisahan Hak Akses

Sebelum menyusun kode program, seluruh ruang lingkup fitur dirumuskan terlebih dahulu dalam dokumen spesifikasi produk (PRD). Pendekatan ini bertujuan menjaga keselarasan antara hasil desain visual dan implementasi teknis. Sistem dibagi menjadi dua lingkup akses utama dengan standar tampilan yang ketat:

1. **Ruang Publik (Tanpa Login):** Pengunjung langsung dapat melihat beranda, katalog startup dan produk mahasiswa, halaman detail startup, program inkubasi, berita, pengumuman, fasilitas, serta halaman pendaftaran PKKMB 2027.
2. **Ruang Pengelola (Admin):** Dilindungi autentikasi dan pemeriksaan peran pengguna untuk melihat ringkasan statistik serta mengelola data startup, produk, program inkubasi, dan pendaftaran PKKMB (tambah, ubah, hapus).
3. **Standar Responsivitas:** Tata letak diuji ketat pada lebar layar ponsel (360 px) dan layar laptop (1366 px) agar bebas dari elemen terpotong maupun gulir horizontal.

### 2.2 Rancangan Entitas Basis Data

Struktur tabel dirancang menggunakan skema migrasi standar Laravel agar tidak bergantung pada satu dialek SQL tertentu, sehingga proses migrasi dan pengisian data awal berjalan mulus baik di lingkungan lokal maupun produksi.

| Entitas / Tabel | Atribut Kunci | Keterangan |
|---|---|---|
| User | Nama, email unik, kata sandi terenkripsi, peran (role). | Mengatur autentikasi dan otorisasi panel pengelola. |
| StudyProgram | Nama, slug, deskripsi, gelar. | Data program studi (TI, SI, Akuntansi, Manajemen). |
| Startup | Nama, slug, deskripsi, logo, status, program studi, tanggal berdiri. | Profil bisnis mahasiswa yang diinkubasi. |
| Product | Nama, slug, deskripsi, harga, gambar, startup. | Katalog produk dari masing-masing startup. |
| IncubationProgram | Nama, deskripsi, mentor, tanggal mulai/selesai, status. | Jadwal dan mentor program pembinaan. |
| News & Announcement | Slug, judul, ringkasan, isi konten, tanggal publikasi. | Informasi terkini dan pengumuman kampus. |
| Facility | Nama, deskripsi, gambar, lokasi. | Sarana dan prasarana penunjang. |
| PkkmbRegistration | Nama, NIM, program studi, nomor HP, email, status. | Data pendaftaran mahasiswa baru PKKMB 2027. |

### 2.3 Organisasi Direktori Proyek

```
STB-Nusantara/
├── design/          # Berkas hasil ekspor desain Stitch (HTML acuan & tokens)
├── docs/            # Dokumen PRD, arsip riwayat prompt, laporan UAS, outline video
├── src/html-prototype/  # Purwarupa statis HTML + Tailwind
└── laravel/ (app/)  # Aplikasi utama Laravel 13 (MVC, migrasi, view, test, vercel.json)
    ├── app/Http/Controllers/   # Controller publik & admin
    ├── app/Models/             # Eloquent models
    ├── resources/views/        # Blade templates
    ├── database/migrations/    # Schema
    └── routes/web.php          # Routing
```

---

## BAB III -- PROSES PERANCANGAN HINGGA IMPLEMENTASI

### 3.1 Iterasi Desain Antarmuka di Google Stitch

Tahap perancangan visual dimulai dari pembuatan rancangan dasar (*baseline*) yang mencakup navigasi atas, bagian pengantar utama, katalog startup dengan bilah penyaring, berita dan pengumuman, visi-misi, hingga catatan kaki. Setelah dievaluasi dari sisi kenyamanan baca, dilakukan dua tahap perbaikan lanjutan:

- **Penyempurnaan Tata Letak Mobile (Revisi 1):** Mengatur ulang kepadatan informasi pada kartu katalog startup dan menyederhanakan kontrol filter menjadi bilah ringkas agar tetap rapi pada layar 360 px.
- **Penambahan Layar Pendukung (Revisi 2):** Melengkapi rancangan dengan halaman detail startup (produk, status, program studi) serta kerangka tabel pengelolaan data bagi admin.

**Prinsip Penyusunan Prompt Desain:** Setiap instruksi desain disusun secara sistematis dengan menetapkan identitas serta tujuan portal, palet warna akademik (Deep Teal `#0F4C5C` dan Amber Accent `#F4A261` dengan angka tabular), urutan komponen dari atas ke bawah, serta batasan responsivitas pada resolusi 1366 px dan 360 px.

### 3.2 Penarikan Konteks Desain MCP dan Pembuatan Purwarupa

Rancangan yang telah disetujui kemudian dihubungkan ke Antigravity IDE melalui protokol remote MCP agar seluruh token warna, tipografi, dan berkas HTML layar dapat diekspor secara langsung ke folder `design/`. Sebelum masuk ke implementasi backend, dibuat purwarupa HTML + Tailwind statis terlebih dahulu di folder `src/html-prototype/` menggunakan OpenCode CLI guna memverifikasi tata letak serta interaksi filter ringan.

### 3.3 Implementasi Aplikasi Web Dinamis Laravel 13

Implementasi penuh pada framework Laravel 13 dikerjakan dalam dua tahap besar. Tahap pertama berfokus pada halaman publik, pembuatan migrasi serta data awal (seeder), dan integrasi filter sisi klien menggunakan Alpine.js agar pencarian berjalan tanpa memuat ulang halaman. Tahap kedua menambahkan mekanisme autentikasi admin, perlindungan rute dengan middleware, validasi input melalui Form Request (termasuk keunikan slug), dan skenario pengujian otomatis (Feature Test).

---

## BAB IV -- VERIFIKASI ANTARMUKA & PUBLIKASI

### 4.1 Hasil Tampilan Antarmuka Publik (Desktop & Mobile)

Pengujian visual dilakukan pada resolusi desktop (1366 px) dan mobile (360 px) untuk memastikan konsistensi hierarki teks, keterbacaan tombol aksi, serta fungsi menu lipat (drawer) pada layar sempit. Tampilan halaman publik dapat diakses langsung tanpa memerlukan login.

### 4.2 Hasil Tampilan Panel Pengelola (Admin)

Halaman pengelola terproteksi autentikasi menyediakan dashboard ringkasan jumlah startup, produk, dan program inkubasi. Pada menu pengelolaan, administrator dapat menyaring data secara instan dan melakukan operasi penambahan, penyuntingan, maupun penghapusan data. Panel admin juga mengelola data pendaftaran PKKMB 2027 secara dinamis.

### 4.3 Ringkasan Evaluasi IMK dan Catatan Deployment

Selain pemeriksaan tata letak dan uji otomatis, aplikasi dipublikasikan ke lingkungan serverless Vercel dengan basis data PostgreSQL Supabase (Session Pooler). Penyesuaian teknis selama publikasi mencakup pengalihan jalur penyimpanan sementara (cache dan compiled views) ke direktori `/tmp` karena sifat filesystem serverless yang read-only, serta pengelolaan seluruh kredensial melalui variabel lingkungan tanpa menyimpannya di repositori Git.

| Aspek yang Diuji | Indikator Keberhasilan | Status |
|---|---|---|
| Keterbacaan & Kontras | Hierarki judul jelas, angka harga dan tanggal mudah dipindai, kontras warna memadai. | Memenuhi kriteria |
| Responsivitas Layar | Tampilan adaptif pada lebar 360 px dan 1366 px tanpa elemen terpotong maupun gulir horizontal. | Memenuhi kriteria |
| Pemisahan Hak Akses | Halaman publik terbuka tanpa login; rute pengelolaan mewajibkan autentikasi peran admin. | Memenuhi kriteria |
| Kualitas & Keamanan Repo | Pengujian otomatis berjalan lulus serta tidak ada berkas rahasia yang tersimpan di Git. | Memenuhi kriteria |

---

## BAB V -- PENUTUP

### 5.1 Kesimpulan

Penerapan alur kerja desain antarmuka berbantuan AI yang dipadukan dengan evaluasi prinsip Interaksi Manusia dan Komputer terbukti mempercepat proses pengembangan dari rancangan visual hingga aplikasi web siap pakai. Dengan perumusan spesifikasi yang terarah, iterasi desain terukur, pemisahan hak akses publik dan pengelola, serta pengujian responsivitas yang konsisten, Portal Sekolah Tinggi Bisnis Nusantara dapat berjalan stabil dan nyaman digunakan pada perangkat desktop maupun mobile.

### 5.2 Saran Pengembangan

- Memperluas antarmuka pengelolaan data pada panel admin untuk seluruh entitas pendukung yang migrasi serta datanya sudah tersedia pada basis data.
- Menambahkan layanan penyimpanan berkas eksternal untuk pengelolaan dokumen panduan startup serta fitur ekspor rekapitulasi data.
- Melaksanakan uji ketergunaan (*usability testing*) langsung bersama mahasiswa dan dosen untuk memperoleh umpan balik terukur.

---

## TAUTAN PENTING

- **Website Online:** https://stb-nusantara.vercel.app/
- **Repositori GitHub:** https://github.com/fazasync/STB-Nusantara
- **Video Simulasi:** [Menyusul]

---

**Catatan:** Silakan lampirkan tangkapan layar (screenshots) berikut dalam dokumen PDF final:
1. Halaman Beranda (Home)
2. Halaman Daftar Startup Mahasiswa
3. Halaman Detail Startup & Produknya
4. Halaman Login Admin
5. Dashboard Admin & Form Kelola Data
6. Halaman Pendaftaran PKKMB 2027