<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\IncubationProgram;
use App\Models\News;
use App\Models\Product;
use App\Models\Startup;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin user
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@stbnusantara.ac.id',
            'password' => bcrypt('password'),
        ]);

        // Study Programs
        $ti = StudyProgram::create([
            'name' => 'Teknik Informatika',
            'slug' => 'teknik-informatika',
            'description' => 'Program studi yang mempelajari pengembangan sistem informasi, perangkat lunak, dan jaringan komputer.',
            'degree' => 'S.T.',
        ]);
        $si = StudyProgram::create([
            'name' => 'Sistem Informasi',
            'slug' => 'sistem-informasi',
            'description' => 'Program studi yang mempelajari pengelolaan sistem informasi untuk mendukung kebutuhan bisnis dan organisasi.',
            'degree' => 'S.Kom.',
        ]);
        $ak = StudyProgram::create([
            'name' => 'Akuntansi',
            'slug' => 'akuntansi',
            'description' => 'Program studi yang mempelajari pelaporan keuangan, audit, dan manajemen akuntansi bisnis.',
            'degree' => 'S.E.',
        ]);
        $mk = StudyProgram::create([
            'name' => 'Manajemen',
            'slug' => 'manajemen',
            'description' => 'Program studi yang mempelajari manajemen operasi bisnis, pemasaran, dan strategi bisnis.',
            'degree' => 'S.E.',
        ]);

        // Startups (incubator)
        $s1 = Startup::create([
            'name' => 'EduNusa Digital',
            'slug' => 'edunusa-digital',
            'description' => 'Platform edukasi online untuk siswa SMA yang ingin melanjutkan ke perguruan tinggi.',
            'logo' => '/images/stitch/image_1.png',
            'study_program_id' => $ti->id,
            'status' => 'aktif',
            'founded_at' => '2025-01-15',
        ]);
        $s2 = Startup::create([
            'name' => 'Warung Digital',
            'slug' => 'warung-digital',
            'description' => 'Aplikasi manajemen inventaris dan pemesanan untuk warung kecil dan pedagang keliling.',
            'logo' => '/images/stitch/image_2.png',
            'study_program_id' => $si->id,
            'status' => 'aktif',
            'founded_at' => '2025-03-10',
        ]);
        $s3 = Startup::create([
            'name' => 'GreenKost',
            'slug' => 'greenkost',
            'description' => 'Platform pencarian kost ramah lingkungan bagi mahasiswa.',
            'logo' => '/images/stitch/image_3.png',
            'study_program_id' => $mk->id,
            'status' => 'inkubasi',
            'founded_at' => '2025-06-20',
        ]);
        $s4 = Startup::create([
            'name' => 'FinKu',
            'slug' => 'fin-ku',
            'description' => 'Aplikasi pencatat keuangan pribadi untuk mahasiswa.',
            'logo' => '/images/stitch/image_4.png',
            'study_program_id' => $ak->id,
            'status' => 'inkubasi',
            'founded_at' => '2025-08-05',
        ]);

        // Products
        Product::create([
            'startup_id' => $s1->id,
            'name' => 'EduNusa Academy',
            'slug' => 'edunusa-academy',
            'description' => 'Kursus online preparation untuk tes masuk perguruan tinggi.',
            'price' => 150000,
            'image' => '/images/stitch/image_5.png',
        ]);
        Product::create([
            'startup_id' => $s2->id,
            'name' => 'WarungPOS',
            'slug' => 'warungpos',
            'description' => 'Sistem kasir digital untuk warung kecil dengan laporan harian.',
            'price' => 250000,
            'image' => '/images/stitch/image_6.png',
        ]);
        Product::create([
            'startup_id' => $s3->id,
            'name' => 'GreenKost Match',
            'slug' => 'greenkost-match',
            'description' => 'Matching platform kost mahasiswa dengan pemilik kost.',
            'price' => 50000,
            'image' => '/images/stitch/image_7.png',
        ]);
        Product::create([
            'startup_id' => $s4->id,
            'name' => 'FinKu Lite',
            'slug' => 'fin-ku-lite',
            'description' => 'Aplikasi pencatat keuangan sederhana untuk mahasiswa.',
            'price' => 75000,
            'image' => '/images/stitch/image_8.png',
        ]);

        // Incubation Programs
        IncubationProgram::create([
            'name' => 'Program Inkubasi Semester Genap 2025/2026',
            'description' => 'Program inkubasi bagi startup mahasiswa dengan mentoring dari para profesional.',
            'mentor' => 'Bpk. Arifin Noor Asyikin',
            'start_date' => '2026-02-01',
            'end_date' => '2026-07-31',
            'status' => 'aktif',
        ]);
        IncubationProgram::create([
            'name' => 'Program Akselerasi Startup Mahasiswa',
            'description' => 'Program akselerasi untuk startup yang sudah siap meluncurkan produk ke pasar.',
            'mentor' => 'Ibu. Siti Rahayu',
            'start_date' => '2026-03-15',
            'end_date' => '2026-09-15',
            'status' => 'aktif',
        ]);

        // News
        News::create([
            'title' => 'PMB 2027 Dibuka, Daftar Sekarang!',
            'slug' => 'pmb-2027-dibuka',
            'content' => 'Pendaftaran Mahasiswa Baru (PMB) Tahun 2027 di Sekolah Tinggi Bisnis Nusantara sudah dibuka. Daftar sekarang melalui portal online kami.',
            'image' => '/images/stitch/image_1.png',
            'is_published' => true,
            'published_at' => now(),
        ]);
        News::create([
            'title' => 'Seminar Nasional Kewirausahaan Mahasiswa 2026',
            'slug' => 'seminar-kewirausahaan-2026',
            'content' => 'Hadiri seminar nasional kewirausahaan mahasiswa tahun 2026 dengan pembicara dari unicorn Indonesia.',
            'image' => '/images/stitch/image_2.png',
            'is_published' => true,
            'published_at' => now()->subDays(2),
        ]);
        News::create([
            'title' => 'Lomba Ide Bisnis Mahasiswa 2026',
            'slug' => 'lomba-ide-bisnis-2026',
            'content' => 'Ikuti lomba ide bisnis mahasiswa dengan hadiah pembiayaan awal hingga 50 juta rupiah.',
            'image' => '/images/stitch/image_3.png',
            'is_published' => true,
            'published_at' => now()->subDays(5),
        ]);

        // Announcements
        Announcement::create([
            'title' => 'Jadwal Ujian Akhir Semester Genap 2025/2026',
            'content' => 'Ujian Akhir Semester (UAS) Genap 2025/2026 akan dimulai pada tanggal 15 Desember 2026. Silakan lihat jadwal lengkap di papan pengumuman.',
            'is_published' => true,
            'published_at' => now(),
        ]);
        Announcement::create([
            'title' => 'Libur Nasional Hari Natal',
            'content' => 'Kampus libur pada tanggal 25 Desember 2026 untuk merayakan Hari Natal. Kegiatan kuliah dilanjutkan pada tanggal 26 Desember 2026.',
            'is_published' => true,
            'published_at' => now()->subDays(1),
        ]);

        // Facilities
        Facility::create([
            'name' => 'Perpustakaan Digital',
            'description' => 'Akses ribuan e-jurnal, e-book, dan basis data akademik secara online.',
            'image' => '/images/stitch/image_4.png',
            'location' => 'Gedung A, Lantai 2',
        ]);
        Facility::create([
            'name' => 'Lab Komputer',
            'description' => 'Laboratorium komputer dengan perangkat terbaru untuk praktikum pemrograman dan desain.',
            'image' => '/images/stitch/image_5.png',
            'location' => 'Gedung B, Lantai 1',
        ]);
        Facility::create([
            'name' => 'Auditorium Kampus',
            'description' => 'Auditorium dengan kapasitas 500 orang untuk seminar, kuliah tamu, dan acara kampus.',
            'image' => '/images/stitch/image_6.png',
            'location' => 'Gedung C, Lantai Dasar',
        ]);
        Facility::create([
            'name' => 'Kantin Mahasiswa',
            'description' => 'Kantin yang menyediakan makanan sehat dan terjangkau bagi semua civitas akademika.',
            'image' => '/images/stitch/image_7.png',
            'location' => 'Gedung D, Lantai 1',
        ]);
    }
}
