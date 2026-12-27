# LAPORAN UJIAN AKHIR SEMESTER (UAS)
**Mata Kuliah:** Praktik Interaksi Manusia dan Komputer  
**Semester:** III (Tiga)  
**Program Studi:** Teknik Informatika  
**Dosen Pengampu:** Arifin Noor Asyikin  

---

## IDENTITAS MAHASISWA
*   **Nama:** [MASUKKAN NAMA ANDA]
*   **NIM:** [MASUKKAN NIM ANDA]
*   **Absen Nomor:** 5
*   **Proyek Nomor:** 5 (Sekolah Tinggi Bisnis Nusantara - Inkubator Bisnis)

---

## 1. PENDAHULUAN
### 1.1 Judul Proyek
**Portal Sekolah Tinggi Bisnis Nusantara: Modul Inkubator Bisnis & Produk Mahasiswa.**

### 1.2 Deskripsi Proyek
Proyek ini adalah pengembangan portal institusi pendidikan tinggi (Sekolah Tinggi Bisnis Nusantara) yang difokuskan pada pengelolaan inkubator bisnis mahasiswa. Sistem ini memungkinkan kampus untuk mendata startup mahasiswa, memamerkan produk-produk inovatif mereka, serta mengelola program inkubasi secara terorganisir.

### 1.3 Tujuan
*   Memberikan platform bagi mahasiswa untuk memamerkan startup dan produk mereka.
*   Memudahkan administrasi kampus dalam memantau perkembangan startup binaan.
*   Memberikan informasi publik mengenai fasilitas, berita, dan pengumuman kampus.

---

## 2. ANALISIS INTERAKSI MANUSIA DAN KOMPUTER (IMK)
### 2.1 Prinsip Desain
Sistem ini dirancang dengan memperhatikan prinsip-prinsip IMK:
*   **User Control & Freedom:** Navigasi yang konsisten memudahkan pengguna berpindah antar halaman (Beranda, Startups, Produk).
*   **Consistency:** Menggunakan design system yang seragam (Tailwind CSS) dengan palet warna Deep Teal (#0F4C5C) dan Amber Accent (#F4A261).
*   **Visibility of System Status:** Penggunaan badge status (Aktif, Inkubasi, Selesai) memberikan informasi instan mengenai status startup/program.
*   **Aesthetic and Minimalist Design:** Tampilan bersih dengan fokus pada konten produk dan informasi penting.

### 2.2 Target Pengguna
*   **Mahasiswa:** Ingin melihat produk rekan mereka atau mendaftarkan startup.
*   **Calon Mahasiswa:** Melihat prestasi startup mahasiswa sebagai daya tarik kampus.
*   **Admin Kampus:** Mengelola data master startups, produk, dan berita.

---

## 3. ARSITEKTUR TEKNIS
### 3.1 Stack Teknologi
*   **Framework:** Laravel 13 (PHP 8.6)
*   **Frontend:** Blade Templating, Tailwind CSS (via CDN), Alpine.js (untuk interaktivitas modal/drawer).
*   **Database:** SQLite (Lokal), PostgreSQL Supabase (Produksi).
*   **Deployment:** Vercel.

### 3.2 Skema Database (Eloquent Models)
1.  **User:** Autentikasi Admin dengan role-based access control.
2.  **StudyProgram:** Data program studi (TI, SI, Akuntansi, Manajemen).
3.  **Startup:** Profil bisnis mahasiswa (Logo, Deskripsi, Status).
4.  **Product:** Katalog produk dari masing-masing startup (Harga, Gambar).
5.  **IncubationProgram:** Jadwal dan mentor program pembinaan.
6.  **News & Announcement:** Informasi terkini kampus.
7.  **Facility:** Sarana dan prasarana penunjang.

---

## 4. FITUR UTAMA
*   **Public Portal:** Landing page dinamis, katalog startup & produk, detail startup.
*   **Admin Dashboard:** Statistik ringkas jumlah startup dan produk.
*   **CRUD Management:** Pengelolaan data startup, produk (dengan upload gambar), dan program inkubasi.
*   **Authentication:** Sistem login aman bagi administrator.
*   **Responsive Design:** Optimal di perangkat Mobile (360px) hingga Desktop (1366px).

---

## 5. TAMPILAN SISTEM (SCREENSHOTS)
*(Silakan lampirkan tangkapan layar berikut dalam dokumen PDF final Anda)*
1.  Halaman Beranda (Home)
2.  Halaman Daftar Startup Mahasiswa
3.  Halaman Detail Startup & Produknya
4.  Halaman Login Admin
5.  Dashboard Admin & Form Kelola Data

---

## 6. PENUTUP
Proyek ini telah memenuhi seluruh kriteria penugasan UAS IMK Project 5, mencakup fungsionalitas front-end yang responsif dan back-end yang dinamis menggunakan Laravel. Seluruh kode sumber dikelola secara aman tanpa mengekspos API Key atau .env ke publik.

---

**Tautan Penting:**
*   **Website Online:** [URL Vercel Anda]
*   **Repositori GitHub:** [URL GitHub Anda]
*   **Video Simulasi:** [URL YouTube Anda]
