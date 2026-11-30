<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\ArticleCategory;
use App\Models\Category;
use App\Models\Portfolio;
use App\Models\Service;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Administrator Awal
        $admin = User::updateOrCreate(
            ['email' => 'admin@cuahd3v.test'],
            [
                'name' => 'CUAHD3V Administrator',
                'password' => Hash::make('Password123!'),
                'role' => 'admin',
                'bio' => 'Full-Stack Web Developer, IT Support Specialist, dan Konsultan Teknis Digital & Akademik di CUAHD3V.',
                'is_active' => true,
            ]
        );

        // 2. Pengaturan Global Website
        $settings = [
            ['key' => 'site_name', 'value' => 'CUAHD3V', 'group' => 'general'],
            ['key' => 'site_tagline', 'value' => 'DIGITAL SERVICES & CREATIVE SOLUTIONS', 'group' => 'general'],
            ['key' => 'site_description', 'value' => 'Solusi Digital, Akademik & Teknologi untuk individu, mahasiswa, organisasi, dan bisnis.', 'group' => 'general'],
            ['key' => 'hero_headline', 'value' => 'Solusi Digital, Akademik & Teknologi untuk Kebutuhan Anda.', 'group' => 'general'],
            ['key' => 'hero_subheadline', 'value' => 'Kami membantu individu, mahasiswa, organisasi, dan bisnis dalam mengembangkan kebutuhan teknologi, layanan komputer, serta kebutuhan akademik dengan hasil yang rapi, profesional, dan sesuai kebutuhan.', 'group' => 'general'],
            ['key' => 'contact_email', 'value' => 'hello@cuahd3v.test', 'group' => 'contact'],
            ['key' => 'contact_whatsapp', 'value' => '6281234567890', 'group' => 'contact'],
            ['key' => 'contact_address', 'value' => 'Kota Jayapura, Papua, Indonesia', 'group' => 'contact'],
            ['key' => 'social_github', 'value' => 'https://github.com/cuahd3v', 'group' => 'social'],
            ['key' => 'social_instagram', 'value' => 'https://instagram.com/cuahd3v', 'group' => 'social'],
            ['key' => 'social_linkedin', 'value' => 'https://linkedin.com/in/cuahd3v', 'group' => 'social'],
            ['key' => 'about_vision', 'value' => 'Menjadi mitra solusi digital, teknologi informasi, dan pendampingan teknis akademik yang tepercaya, rapi, dan berdampak nyata.', 'group' => 'profile'],
            ['key' => 'about_mission', 'value' => 'Menghadirkan layanan pengembangan web modern, perawatan perangkat komputer yang andal, serta pendampingan penulisan dan pengolahan data yang menjunjung tinggi integritas.', 'group' => 'profile'],
            ['key' => 'footer_text', 'value' => 'CUAHD3V — Digital Services & Creative Solutions. Dibangun dengan standar kualitas rekayasa perangkat lunak modern.', 'group' => 'general'],
        ];

        foreach ($settings as $item) {
            Setting::setValue($item['key'], $item['value'], $item['group']);
        }

        // 3. Kategori Layanan & Layanan Awal
        $categoriesData = [
            [
                'code' => '01',
                'name' => 'Layanan Teknologi & Komputer',
                'description' => 'Instalasi sistem operasi, perangkat lunak kerja, pemeliharaan berkala, optimasi performa, hingga pemulihan data laptop dan PC.',
                'sort_order' => 1,
                'services' => [
                    [
                        'title' => 'Instalasi Windows 10 / 11 & Software Standar Kerja',
                        'short_description' => 'Instalasi ulang Windows bersih dan stabil lengkap dengan driver resmi serta paket Microsoft Office.',
                        'description' => "Layanan instalasi sistem operasi Windows 10 maupun Windows 11 secara bersih (clean install) untuk mengatasi sistem lambat, error, atau perangkat baru.\n\nSudah termasuk instalasi driver perangkat keras resmi, Microsoft Office, browser, PDF reader, serta konfigurasi keamanan dasar agar laptop langsung siap digunakan untuk kuliah maupun pekerjaan kantor.",
                        'price_label' => 'Mulai Rp 100.000',
                        'price_numeric' => 100000,
                        'work_process' => "1. Pengecekan kondisi harddisk/SSD dan backup data penting.\n2. Proses instalasi Windows & driver perangkat.\n3. Instalasi aplikasi produktivitas dan uji stabilitas.",
                        'is_featured' => true,
                    ],
                    [
                        'title' => 'Troubleshooting, Optimasi Performa & Pemulihan Data',
                        'short_description' => 'Diagnosis kerusakan sistem, pembersihan bloatware, percepatan booting, dan penyelamatan data terhapus.',
                        'description' => 'Penanganan kendala laptop lambat, gagal booting, error sistem, maupun pemulihan file penting yang tidak sengaja terhapus atau terformat pada media penyimpanan.',
                        'price_label' => 'Konsultasi Harga',
                        'price_numeric' => null,
                        'work_process' => "1. Analisis masalah perangkat lunak/keras.\n2. Eksekusi perbaikan atau recovery data.\n3. Verifikasi hasil bersama klien.",
                        'is_featured' => false,
                    ],
                ],
            ],
            [
                'code' => '02',
                'name' => 'Website Development',
                'description' => 'Perancangan dan pengembangan website responsif, cepat, dan aman menggunakan teknologi web modern dan Laravel.',
                'sort_order' => 2,
                'services' => [
                    [
                        'title' => 'Pembuatan Website Company Profile & Organisasi',
                        'short_description' => 'Website profesional untuk perusahaan, instansi, sekolah, kampus, komunitas, dan gereja.',
                        'description' => "Membangun identitas digital yang kredibel dengan desain bersih, responsif di seluruh perangkat, serta dilengkapi panel admin untuk mengelola berita, galeri, dan profil organisasi secara mandiri.",
                        'price_label' => 'Mulai Rp 1.500.000',
                        'price_numeric' => 1500000,
                        'work_process' => "1. Diskusi kebutuhan & struktur halaman.\n2. Perancangan UI/UX dan pengembangan sistem.\n3. Pengujian, revisi, dan deployment ke domain.",
                        'is_featured' => true,
                    ],
                    [
                        'title' => 'Website Custom Berbasis Laravel & Toko Online',
                        'short_description' => 'Pengembangan aplikasi web khusus dengan arsitektur Laravel, integrasi database, dan checkout digital.',
                        'description' => 'Solusi pengembangan website custom sesuai alur bisnis spesifik Anda menggunakan framework Laravel, database MySQL, serta integrasi pemesanan WhatsApp maupun payment gateway.',
                        'price_label' => 'Konsultasi Harga',
                        'price_numeric' => null,
                        'work_process' => "1. Analisis kebutuhan sistem & database.\n2. Pengembangan backend dan antarmuka.\n3. Uji coba fungsi (UAT) dan serah terima.",
                        'is_featured' => true,
                    ],
                ],
            ],
            [
                'code' => '03',
                'name' => 'Aplikasi & Sistem Informasi',
                'description' => 'Sistem informasi berbasis web untuk efisiensi pencatatan data, administrasi, absensi, dan operasional.',
                'sort_order' => 3,
                'services' => [
                    [
                        'title' => 'Sistem Informasi Akademik, Absensi & Manajemen Data',
                        'short_description' => 'Aplikasi terintegrasi database untuk mengelola data anggota, absensi, inventaris, dan laporan otomatis.',
                        'description' => 'Digitalisasi pencatatan manual menjadi sistem berbasis web yang terstruktur dengan hak akses bertingkat (admin, operator, pimpinan) serta fitur ekspor laporan PDF/Excel.',
                        'price_label' => 'Konsultasi Harga',
                        'price_numeric' => null,
                        'work_process' => "1. Pemetaan alur kerja & struktur database.\n2. Pembuatan modul aplikasi & hak akses.\n3. Pelatihan penggunaan untuk operator.",
                        'is_featured' => true,
                    ],
                ],
            ],
            [
                'code' => '04',
                'name' => 'Layanan Akademik',
                'description' => 'Pendampingan penyusunan karya ilmiah, perbaikan tata bahasa, formatting dokumen sesuai pedoman, dan visualisasi data.',
                'sort_order' => 4,
                'services' => [
                    [
                        'title' => 'Pendampingan Penyusunan Skripsi, Proposal & Karya Ilmiah',
                        'short_description' => 'Bimbingan teknis struktur penulisan, metodologi, pengolahan data penelitian, dan presentasi sidang.',
                        'description' => "Layanan konsultasi dan pendampingan teknis bagi mahasiswa dalam menyusun proposal penelitian, skripsi, maupun makalah ilmiah.\n\nFokus kami meliputi perbaikan kerangka berpikir, konsistensi kutipan/daftar pustaka, pengolahan serta visualisasi data penelitian, dan penyusunan slide presentasi yang sistematis—dengan tetap menjunjung tinggi orisinalitas dan etika akademik.",
                        'price_label' => 'Konsultasi Harga',
                        'price_numeric' => null,
                        'work_process' => "1. Konsultasi topik, pedoman kampus, dan progres naskah.\n2. Pendampingan struktur, data, dan tata tulis.\n3. Review akhir & persiapan slide presentasi.",
                        'is_featured' => true,
                    ],
                    [
                        'title' => 'Editing, Formatting Dokumen & Layout Naskah',
                        'short_description' => 'Perapian margin, penomoran halaman otomatis, daftar isi otomatis, dan standar tata bahasa baku.',
                        'description' => 'Merapikan dokumen akademik maupun laporan resmi sesuai standar PUEBI dan pedoman penulisan institusi agar siap cetak dan bebas kesalahan format.',
                        'price_label' => 'Mulai Rp 75.000',
                        'price_numeric' => 75000,
                        'work_process' => "1. Pengiriman draf dokumen & panduan format.\n2. Proses layouting, daftar isi otomatis, dan proofreading.\n3. Pengiriman file siap cetak (.docx & .pdf).",
                        'is_featured' => false,
                    ],
                ],
            ],
            [
                'code' => '05',
                'name' => 'Design & Digital Services',
                'description' => 'Desain identitas visual, materi publikasi acara, presentasi profesional, dan editing foto berkualitas.',
                'sort_order' => 5,
                'services' => [
                    [
                        'title' => 'Desain Logo, Poster, Banner & Konten Promosi Digital',
                        'short_description' => 'Visual komunikatif dan modern untuk kebutuhan branding usaha, acara organisasi, dan media sosial.',
                        'description' => 'Pembuatan desain grafis yang rapi, tipografi terbaca jelas, dan selaras dengan karakter brand atau tema kegiatan Anda, siap untuk kebutuhan cetak resolusi tinggi maupun unggahan media sosial.',
                        'price_label' => 'Mulai Rp 100.000',
                        'price_numeric' => 100000,
                        'work_process' => "1. Pengumpulan brief, teks, dan referensi warna.\n2. Pembuatan konsep desain awal.\n3. Revisi minor dan pengiriman file final.",
                        'is_featured' => false,
                    ],
                ],
            ],
        ];

        $createdCategories = [];
        foreach ($categoriesData as $catData) {
            $services = $catData['services'];
            unset($catData['services']);

            $category = Category::updateOrCreate(
                ['slug' => Str::slug($catData['name'])],
                $catData
            );
            $createdCategories[$catData['code']] = $category;

            foreach ($services as $index => $srv) {
                Service::updateOrCreate(
                    ['slug' => Str::slug($srv['title'])],
                    array_merge($srv, [
                        'category_id' => $category->id,
                        'status' => 'published',
                        'sort_order' => $index + 1,
                    ])
                );
            }
        }

        // 4. Contoh Portofolio Awal
        Portfolio::updateOrCreate(
            ['slug' => 'sistem-informasi-absensi-sekolah-berbasis-web'],
            [
                'category_id' => $createdCategories['03']->id,
                'title' => 'Sistem Informasi Absensi Sekolah Berbasis Web',
                'client_name' => 'Institusi Pendidikan Dasar',
                'short_description' => 'Aplikasi pencatatan kehadiran siswa dan guru dengan hak akses multi-role serta rekap laporan bulanan otomatis.',
                'description' => 'Sistem informasi berbasis Laravel yang dirancang untuk menggantikan pencatatan absensi manual. Mendukung manajemen kelas, jadwal pelajaran, rekap kehadiran harian/bulanan, dan dashboard statistik kepala sekolah.',
                'technologies' => 'Laravel 11, Tailwind CSS, MySQL, Alpine.js',
                'project_date' => '2026-09-15',
                'is_featured' => true,
                'status' => 'published',
            ]
        );

        Portfolio::updateOrCreate(
            ['slug' => 'platform-katalog-produk-umkm-lokal'],
            [
                'category_id' => $createdCategories['02']->id,
                'title' => 'Platform Katalog Produk & Pemesanan UMKM Lokal',
                'client_name' => 'UMKM Kerajinan & Kopi Lokal',
                'short_description' => 'Website etalase digital ringan dengan manajemen stok produk dan integrasi pemesanan langsung ke WhatsApp.',
                'description' => 'Website e-commerce yang dioptimalkan untuk kecepatan akses perangkat mobile, dilengkapi katalog kategori, kalkulasi keranjang belanja otomatis, dan format pesan order terstruktur ke WhatsApp penjual.',
                'technologies' => 'HTML5, CSS3, JavaScript, Laravel, MySQL',
                'project_date' => '2026-08-20',
                'is_featured' => true,
                'status' => 'published',
            ]
        );

        // 5. Kategori Artikel & Artikel Awal
        $catLaravel = ArticleCategory::updateOrCreate(
            ['slug' => 'tutorial-laravel'],
            ['name' => 'Tutorial Laravel', 'description' => 'Panduan praktis pengembangan web modern menggunakan framework Laravel.']
        );

        $catTips = ArticleCategory::updateOrCreate(
            ['slug' => 'tips-komputer'],
            ['name' => 'Tips Komputer', 'description' => 'Perawatan, optimasi performa, dan pemecahan masalah komputer serta laptop.']
        );

        Article::updateOrCreate(
            ['slug' => 'panduan-struktur-mvc-laravel-untuk-aplikasi-skala-menengah'],
            [
                'article_category_id' => $catLaravel->id,
                'user_id' => $admin->id,
                'title' => 'Panduan Struktur MVC Laravel untuk Aplikasi Skala Menengah',
                'excerpt' => 'Memahami pemisahan tanggung jawab antara Model, View, Controller, dan Form Request agar kode tetap bersih dan mudah dirawat.',
                'content' => "Arsitektur Model-View-Controller (MVC) pada Laravel membantu pengembang memisahkan logika bisnis, akses database, dan tampilan antarmuka secara terstruktur.\n\nDengan memanfaatkan Eloquent ORM pada layer Model, Form Request untuk validasi input, serta Blade Component pada layer View, aplikasi web menjadi jauh lebih aman, terukur, dan mudah dikembangkan di masa depan.",
                'status' => 'published',
                'published_at' => now()->subDays(3),
            ]
        );

        Article::updateOrCreate(
            ['slug' => '5-langkah-merawat-performa-laptop-windows-agar-tetap-cepat'],
            [
                'article_category_id' => $catTips->id,
                'user_id' => $admin->id,
                'title' => '5 Langkah Merawat Performa Laptop Windows Agar Tetap Cepat',
                'excerpt' => 'Kebiasaan sederhana dalam mengelola startup apps, penyimpanan SSD, dan pembaruan driver untuk menjaga kestabilan sistem.',
                'content' => "Performa laptop yang menurun sering kali disebabkan oleh menumpuknya aplikasi yang berjalan otomatis saat startup, kapasitas penyimpanan sistem yang hampir penuh, serta driver perangkat yang usang.\n\nLakukan pembersihan berkala pada file sementara, sisakan minimal 20% ruang kosong pada drive C, dan pastikan ventilasi pendingin bebas debu agar suhu prosesor tetap optimal.",
                'status' => 'published',
                'published_at' => now()->subDay(),
            ]
        );
    }
}