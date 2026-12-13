<?php
require_once __DIR__ . '/config/config.php';

$projects = [
    [
        'id' => 'sidesa',
        'title' => 'Sistem Informasi Desa Mandiri & Layanan Surat Warga (SIDESA)',
        'category' => 'laravel-blade',
        'badge' => 'Paling Populer',
        'badge_color' => 'bg-danger',
        'desc' => 'Panduan lengkap membangun portal kependudukan desa modern dengan layanan permohonan surat online warga, statistik APBDes interaktif, dan notifikasi WhatsApp berbasis Laravel 10 dan HTML/Blade standar industri.',
        'tech' => ['Laravel 10', 'Blade (HTML5)', 'Bootstrap 5', 'JavaScript', 'MySQL'],
        'pages' => '185 Halaman PDF',
        'price_old' => 'Rp 199.000',
        'price_now' => 'Rp 79.000',
        'suitable_for' => 'Skripsi / Tugas Akhir & Proyek Freelance ke Pemerintah Desa (Pemdes)',
        'features' => [
            'Permohonan surat warga online mandiri via NIK & kode unik',
            'Tracking status pengajuan surat realtime (Diajukan, Diproses, Selesai)',
            'Export otomatis surat format resmi PDF dengan Tanda Tangan Digital & QR Code',
            'Visualisasi infografis APBDes dan data demografi kependudukan',
            'Dashboard aparatur desa untuk manajemen data penduduk & arsip',
            'Frontend HTML5 & Bootstrap 5 (Blade Template murni tanpa framework rumit)'
        ],
        'chapters' => [
            'Bab 1: Analisis Kebutuhan Sistem Informasi Desa & Skema Relasi Database (ERD)',
            'Bab 2: Setup Laravel 10, Blade Template Engine, dan Desain UI Responsif HTML5 & Bootstrap 5',
            'Bab 3: Pembuatan Sistem Otentikasi Bertingkat (Admin Desa, Petugas, Warga)',
            'Bab 4: Modul Manajemen Kependudukan, Kartu Keluarga, dan Mutasi Warga',
            'Bab 5: Pembangunan Layanan Permohonan Surat Mandiri & Generator PDF',
            'Bab 6: Pembangunan Infografis APBDes Interaktif dengan Chart.js',
            'Bab 7: Integrasi WhatsApp Gateway untuk Notifikasi Surat Selesai',
            'Bab 8: Deployment ke VPS Ubuntu & Live Domain Production'
        ]
    ],
    [
        'id' => 'pos-kasir',
        'title' => 'Sistem Kasir Pintar (Point of Sale) & Cetak Struk Bluetooth Thermal',
        'category' => 'fullstack',
        'badge' => 'Praktis UMKM',
        'badge_color' => 'bg-success',
        'desc' => 'Membangun aplikasi kasir modern untuk toko retail dan cafe dengan scanner barcode USB/webcam, cetak struk thermal otomatis, dan laporan laba rugi.',
        'tech' => ['PHP 8.3', 'Laravel 11', 'MySQL', 'Alpine.js', 'Web Bluetooth'],
        'pages' => '150 Halaman PDF',
        'price_old' => 'Rp 179.000',
        'price_now' => 'Rp 69.000',
        'suitable_for' => 'Jual Software ke Pemilik Toko/Cafe & Portofolio Freelance',
        'features' => [
            'Kasir kilat dengan shortcut keyboard & dukungan scanner barcode',
            'Cetak struk thermal 58mm/80mm via Web Bluetooth tanpa preview dialog',
            'Manajemen inventaris, multi-kategori, dan peringatan stok menipis',
            'Laporan penjualan harian, mingguan, bulanan, dan margin laba bersih',
            'Mendukung multi-kasir dan rekap kas tutup buku harian (Shift Kasir)',
            'Dukungan transaksi tunai, QRIS, dan transfer bank'
        ],
        'chapters' => [
            'Bab 1: Konsep Arsitektur Aplikasi Kasir (POS) & Manajemen Transaksi Cepat',
            'Bab 2: Skema Database Relasional: Produk, Varian, Transaksi, dan Detail Penjualan',
            'Bab 3: Implementasi Frontend Kasir Cepat dengan Alpine.js & Tailwind CSS',
            'Bab 4: Integrasi Barcode Scanner Hardware & Kamera Web Browser',
            'Bab 5: Pemrograman Direct Printing Thermal Printer (ESC/POS & Web Bluetooth)',
            'Bab 6: Modul Manajemen Stok, Laporan Margin Laba, dan Export Excel/PDF',
            'Bab 7: Pengujian Transaksi Stres-Test dan Deployment Kasir Lokal/Cloud'
        ]
    ],
    [
        'id' => 'sarpras-kampus',
        'title' => 'Sistem Peminjaman Sarana Prasarana & Booking Ruangan Kampus',
        'category' => 'fullstack',
        'badge' => 'Favorit Skripsi',
        'badge_color' => 'bg-warning text-dark',
        'desc' => 'Aplikasi peminjaman ruangan dan perlengkapan kampus dengan kalender interaktif, validasi jadwal bentrok otomatis, dan alur persetujuan bertingkat.',
        'tech' => ['Laravel 11', 'Bootstrap 5', 'MySQL', 'FullCalendar.js', 'DomPDF'],
        'pages' => '140 Halaman PDF',
        'price_old' => 'Rp 149.000',
        'price_now' => 'Rp 59.000',
        'suitable_for' => 'Tugas Akhir / Skripsi Teknik Informatika & Sistem Informasi',
        'features' => [
            'Kalender jadwal peminjaman ruangan realtime (FullCalendar)',
            'Deteksi dan pencegahan bentrok jadwal pemakaian sarana secara otomatis',
            'Alur persetujuan bertingkat (Mahasiswa -> Pembina Ormawa -> BAAK/Sarpras)',
            'Cetak otomatis surat izin peminjaman resmi ber-QR Code',
            'Pelaporan utilisasi sarana kampus bulanan',
            'Disertai Diagram UML lengkap (Use Case, Activity, Sequence, ERD)'
        ],
        'chapters' => [
            'Bab 1: Analisis Kebutuhan Sistem Akademik & Standar Skripsi Informatika',
            'Bab 2: Desain Diagram UML (Use Case, Activity, Sequence, Class Diagram) & ERD',
            'Bab 3: Setup Project Laravel & Autentikasi Multi-Role (Mahasiswa, Dosen, Sarpras)',
            'Bab 4: Integrasi FullCalendar.js untuk Visualisasi Jadwal Ruangan Realtime',
            'Bab 5: Logika Algoritma Pengecekan Bentrok Waktu Peminjaman',
            'Bab 6: Sistem Workflow Approval Bertingkat & Notifikasi Email/WA',
            'Bab 7: Generator Surat Izin Peminjaman Format PDF Resmi'
        ]
    ],
    [
        'id' => 'ecommerce-payment',
        'title' => 'Toko Online UMKM Terintegrasi Payment Gateway (Midtrans Snap) & RajaOngkir',
        'category' => 'api-payment',
        'badge' => 'Standar Industri',
        'badge_color' => 'bg-primary',
        'desc' => 'Membangun platform e-commerce dengan checkout otomatis, integrasi QRIS, Virtual Account bank, kurir otomatis se-Indonesia, dan verifikasi webhook.',
        'tech' => ['Laravel 11', 'Vue.js 3', 'Midtrans Snap API', 'RajaOngkir API', 'Webhook'],
        'pages' => '165 Halaman PDF',
        'price_old' => 'Rp 229.000',
        'price_now' => 'Rp 89.000',
        'suitable_for' => 'Portofolio Profesional Siap Kerja & Klien Toko Online UMKM',
        'features' => [
            'Integrasi Midtrans Snap: QRIS (GoPay/ShopeePay), Virtual Account BCA, BRI, Mandiri',
            'Perhitungan ongkos kirim otomatis via RajaOngkir API (JNE, SiCepat, J&T, POS)',
            'Verifikasi status pembayaran instan via Webhook asynchronous',
            'Keranjang belanja reaktif dengan Vue.js 3 & Pinia Store',
            'Manajemen pesanan, input nomor resi, dan notifikasi status pesanan',
            'Panduan lengkap migrasi dari Sandbox ke Production'
        ],
        'chapters' => [
            'Bab 1: Fondasi Arsitektur E-Commerce Modern & Siklus Pembayaran Digital',
            'Bab 2: Setup Database Produk, Kategori, Order, dan Payment Log',
            'Bab 3: Pembuatan Keranjang Belanja Interaktif dengan Vue.js 3',
            'Bab 4: Integrasi RajaOngkir API untuk Cek Ongkir Otomatis Antar Kota',
            'Bab 5: Implementasi Midtrans Snap API (QRIS & Virtual Account)',
            'Bab 6: Pengolahan Webhook Notification & Pembaruan Status Pesanan',
            'Bab 7: Manajemen Pesanan Admin, Input Resi, dan Notifikasi Email'
        ]
    ],
    [
        'id' => 'qa-automation-kit',
        'title' => 'QA & Software Testing Portfolio Kit (Playwright POM + Postman + Test Plan)',
        'category' => 'qa-security',
        'badge' => 'Karir QA Ready',
        'badge_color' => 'bg-success',
        'desc' => 'Starter kit portofolio QA Engineer lengkap: E2E Automation Playwright pola Page Object Model, Postman API Collection + Newman CI, k6 Load Test script, serta dokumen IEEE Test Plan & Bug Report Template.',
        'tech' => ['Playwright TS', 'Page Object Model', 'Postman/Newman', 'k6 Load Test', 'IEEE Test Plan'],
        'pages' => '95 Halaman + Repo ZIP',
        'price_old' => 'Rp 129.000',
        'price_now' => 'Rp 49.000',
        'suitable_for' => 'Portofolio Melamar Kerja QA Engineer / SDET & Audit Tugas Akhir',
        'features' => [
            'Struktur Playwright Page Object Model (POM) siap dijalankan',
            'Koleksi API Testing Postman lengkap dengan JSON Schema assertion',
            'Template resmi IEEE-829 Test Plan, Test Case Matrix & Bug Report',
            'Skrip Performance Load Test k6 beserta contoh threshold CI/CD GitHub Actions',
            'Checklist audit keamanan OWASP Top 10 untuk aplikasi web & API'
        ],
        'chapters' => [
            'Bab 1: Setup Proyek Playwright TypeScript & Page Object Model',
            'Bab 2: Penulisan E2E Test Anti-Flaky dengan Web-First Assertions',
            'Bab 3: API Test Suite & Newman CLI Automation',
            'Bab 4: Penyusunan Dokumen IEEE Test Plan & Traceability Matrix',
            'Bab 5: Load Testing dengan k6 & Integrasi Quality Gate CI/CD'
        ]
    ],
    [
        'id' => 'laravel-api-starter',
        'title' => 'Laravel 11 SaaS & REST API Boilerplate + UML/ERD & QA Checklist',
        'category' => 'laravel-blade',
        'badge' => 'Best Value Dev',
        'badge_color' => 'bg-info text-dark',
        'desc' => 'Fondasi backend Laravel 11 siap pakai lengkap dengan Sanctum Bearer Auth, Role-Based Access Control (Admin/Keuangan/Partner), Diagram UML/ERD, OpenAPI Spec, dan PHPUnit Feature Tests.',
        'tech' => ['Laravel 11', 'Sanctum Auth', 'Eloquent Anti N+1', 'UML/ERD', 'PHPUnit Test'],
        'pages' => '130 Halaman + Boilerplate ZIP',
        'price_old' => 'Rp 149.000',
        'price_now' => 'Rp 59.000',
        'suitable_for' => 'Proyek Freelance Backend, Skripsi Sistem Informasi & Integrasi Mobile Flutter',
        'features' => [
            'Autentikasi API Sanctum + Rate Limiting login anti brute-force',
            'Middleware RBAC multi-role siap kustomisasi',
            'Optimasi Eager Loading & Redis Cache untuk query cepat',
            'Dilengkapi dokumentasi Diagram UML/ERD & Feature Test otomatis',
            'Panduan deployment produksi ke VPS Nginx + HTTPS Let\'s Encrypt'
        ],
        'chapters' => [
            'Bab 1: Arsitektur Clean Laravel 11 & Skema ERD Multi-Role',
            'Bab 2: Implementasi Sanctum Token Auth & RBAC Middleware',
            'Bab 3: Pembangunan Endpoint CRUD & JsonResource Standar Industri',
            'Bab 4: Penulisan Automated Feature Test dengan RefreshDatabase',
            'Bab 5: Optimasi Cache, Queue & Deployment Produksi VPS'
        ]
    ]
];

$adminWa = "6282291700778"; // Nomor WhatsApp Skillance untuk pemesanan langsung

// Master SEO Configuration
$seoTitle = 'Katalog E-Book & Project Kit Siap Pakai - Skillance Academy';
$seoDesc = 'Koleksi source code sistem informasi dan e-book panduan implementasi aplikasi siap pakai (SIDESA, Point of Sale Kasir, Toko Online) untuk tugas akhir/skripsi dan portofolio profesional.';
$seoKeywords = 'project kit laravel, ebook skripsi koding, source code sistem informasi desa, source code pos kasir, toko online midtrans, skillance academy';
$seoOgImage = 'https://academy.skillance.cloud/assets/img/og-projects.png';
$seoCanonical = 'https://academy.skillance.cloud/projects.php';
$seoType = 'product';
$seoBreadcrumbs = [
    ['name' => 'Beranda', 'url' => 'https://academy.skillance.cloud/index.php'],
    ['name' => 'E-Book & Proyek', 'url' => 'https://academy.skillance.cloud/projects.php']
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- MASTER ENTERPRISE SEO & OPEN GRAPH -->
    <?php include __DIR__ . '/includes/seo_meta.php'; ?>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
    <script>
    function checkInvoiceVerification() {
        const invInput = document.getElementById('inputCheckInvoice');
        if (!invInput || !invInput.value) return;
        const inv = invInput.value.trim();
        const btnWrap = document.getElementById('zipButtonWrapper');

        btnWrap.innerHTML = `<button class="btn btn-secondary w-100 py-2.5 rounded-3" disabled><i class="fa-solid fa-spinner fa-spin me-1"></i> Memeriksa status invoice...</button>`;

        fetch('api/order_status.php?action=check&invoice=' + encodeURIComponent(inv))
            .then(res => res.json())
            .then(res => {
                if (res && res.status === 'verified') {
                    btnWrap.innerHTML = `
                        <div class="alert alert-success py-2 px-3 small mb-2 rounded-3 text-center">
                            <i class="fa-solid fa-circle-check text-success me-1"></i> <strong>Pembayaran Terverifikasi!</strong> Akses unduhan Anda telah aktif seumur hidup.
                        </div>
                        <a href="${res.data.download_url || 'downloads/sidesa-bundle-master.zip'}" download="sidesa-bundle-master.zip" class="btn btn-success w-100 fw-bold py-2.5 rounded-3 shadow-sm d-flex align-items-center justify-content-center gap-2">
                            <i class="fa-solid fa-download fs-5"></i>
                            <span>Download File ZIP Langsung (Full Source Code & E-Book)</span>
                        </a>
                    `;
                } else {
                    btnWrap.innerHTML = `
                        <div class="alert alert-warning py-2 px-3 small mb-2 rounded-3 text-start">
                            <i class="fa-solid fa-clock text-warning me-1"></i> <strong>Menunggu Konfirmasi Admin:</strong> Pembayaran No. Invoice <code>${inv}</code> sedang dalam antrean verifikasi Admin (Maksimal 1x24 Jam).
                        </div>
                        <button type="button" class="btn btn-secondary w-100 fw-bold py-2.5 rounded-3 disabled opacity-75" disabled>
                            <i class="fa-solid fa-lock text-warning me-1"></i> Unduhan ZIP Terkunci (Menunggu Konfirmasi Admin 1x24 Jam)
                        </button>
                    `;
                }
            })
            .catch(() => {
                btnWrap.innerHTML = `
                    <button type="button" class="btn btn-secondary w-100 fw-bold py-2.5 rounded-3 disabled opacity-75" disabled>
                        <i class="fa-solid fa-lock text-warning me-1"></i> Unduhan ZIP Terkunci (Menunggu Konfirmasi Admin 1x24 Jam)
                    </button>
                `;
            });
    }
</script>
    
    <style>
        :root {
            --navy: #0d2e5c;
            --navy-dark: #071a35;
            --gold: #fca311;
            --gold-dark: #d97706;
            --w3-green: #04AA6D;
            --w3-green-hover: #038d5a;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
            margin: 0;
            padding: 0;
        }

        .font-heading {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
        }

        /* Top Hub Bar */
        .top-hub-bar {
            background-color: var(--navy-dark);
            color: #cbd5e1;
            font-size: 0.78rem;
            padding: 7px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        /* Navbar */
        
        /* Modern Clean Academy Navbar */
        .academy-navbar {
            background-color: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            position: sticky;
            top: 0;
            z-index: 1020;
        }

        .nav-menu-link {
            color: #475569;
            font-weight: 600;
            font-size: 0.88rem;
            padding: 8px 14px;
            border-radius: 8px;
            text-decoration: none;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .nav-menu-link:hover {
            color: #0d2e5c;
            background-color: #f1f5f9;
        }

        .nav-menu-link.active {
            color: #0d2e5c;
            font-weight: 700;
            background-color: #f1f5f9;
        }

        @media (max-width: 1199.98px) {
            .nav-menu-link {
                display: flex;
                padding: 10px 14px;
                border-radius: 8px;
            }
        }

        .academy-navbar {
            background-color: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            position: sticky;
            top: 0;
            z-index: 1020;
        }

        /* Subnav */
        .course-subnav {
            background-color: var(--navy);
            overflow-x: auto;
            white-space: nowrap;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
        }
        .course-subnav::-webkit-scrollbar {
            display: none;
        }
        .course-nav-item {
            display: inline-block;
            padding: 10px 18px;
            color: #cbd5e1;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            transition: all 0.2s;
        }
        .course-nav-item:hover, .course-nav-item.active {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.1);
        }

        /* Projects Hero */
        .projects-hero {
            background: linear-gradient(135deg, #071a35 0%, #0d2e5c 60%, #00758f 100%);
            color: white;
            padding: 60px 0 50px;
            text-align: center;
            position: relative;
        }

        /* Project Cards UI/UX Redesign */
        .project-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            height: 100%;
            transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.25s ease, border-color 0.25s ease;
            box-shadow: 0 4px 16px rgba(0,0,0,0.04);
        }
        .project-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 36px rgba(13, 46, 92, 0.12);
            border-color: #cbd5e1;
        }

        .project-header-cover {
            background: linear-gradient(135deg, #071a35 0%, #0d2e5c 100%);
            padding: 24px 26px;
            color: white;
            position: relative;
            border-bottom: 3px solid #fca311;
        }

        .suitable-box {
            background: #fffdf5;
            border: 1px solid #fde68a;
            border-radius: 10px;
            padding: 10px 14px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }

        .tech-pill {
            background: #f1f5f9;
            color: #1e293b;
            font-size: 0.76rem;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 6px;
            border: 1px solid #e2e8f0;
            display: inline-block;
        }

        .feature-list {
            margin: 0;
            padding: 0;
        }
        .feature-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            font-size: 0.85rem;
            color: #475569;
            margin-bottom: 8px;
            line-height: 1.5;
        }
        .feature-item i {
            margin-top: 3px;
            font-size: 0.9rem;
            flex-shrink: 0;
        }

        .price-old {
            text-decoration: line-through;
            font-size: 0.84rem;
            color: #94a3b8;
            font-weight: 600;
        }
        .price-current {
            font-size: 1.55rem;
            font-weight: 800;
            color: var(--navy);
            line-height: 1.1;
        }

        .btn-order-wa {
            background-color: #25D366;
            color: #ffffff;
            font-weight: 700;
            font-size: 0.88rem;
            padding: 10px 18px;
            border-radius: 10px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            transition: all 0.2s;
            border: none;
            box-shadow: 0 2px 8px rgba(37, 211, 102, 0.25);
        }
        .btn-order-wa:hover {
            background-color: #1ebe5d;
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(37, 211, 102, 0.35);
        }

        .btn-detail-action {
            background-color: #ffffff;
            color: var(--navy);
            border: 1px solid #cbd5e1;
            font-weight: 700;
            font-size: 0.88rem;
            padding: 10px 14px;
            border-radius: 10px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            transition: all 0.2s;
        }
        .btn-detail-action:hover {
            background-color: #f1f5f9;
            border-color: var(--navy);
            color: var(--navy);
        }

        .btn-sample-pdf {
            background-color: #fff1f2;
            border: 1px dashed #f43f5e;
            color: #e11d48;
            font-weight: 700;
            font-size: 0.84rem;
            padding: 9px 14px;
            border-radius: 10px;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            transition: all 0.2s;
            width: 100%;
        }
        .btn-sample-pdf:hover {
            background-color: #ffe4e6;
            border-color: #e11d48;
            color: #be123c;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(225, 29, 72, 0.15);
        }

        /* Filter Tabs */
        .filter-btn {
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #475569;
            font-weight: 700;
            font-size: 0.85rem;
            padding: 8px 18px;
            border-radius: 30px;
            transition: all 0.2s;
        }
        .filter-btn:hover, .filter-btn.active {
            background: var(--navy);
            color: #ffffff;
            border-color: var(--navy);
        }

        /* Mobile Adjustments */
        @media (max-width: 768px) {
            .projects-hero {
                padding: 40px 15px 35px;
            }
            .projects-hero h1 {
                font-size: 1.7rem;
            }
            .project-card {
                margin-bottom: 20px;
            }
        }
        @media (max-width: 576px) {
            .project-header-cover {
                padding: 18px 16px;
            }
            .project-card .p-4 {
                padding: 18px 16px !important;
            }
            .price-current {
                font-size: 1.35rem;
            }
            .btn-order-wa, .btn-detail-action {
                font-size: 0.82rem;
                padding: 8px 12px;
            }
        }
    </style>
</head>
<body>

    <?php
    $activeNav = 'projects';
    $showSubnav = false;
    include __DIR__ . '/includes/navbar.php';
    ?>

    <!-- PROJECTS HERO -->
    <header class="projects-hero">
        <div class="container">
            <span class="badge bg-white bg-opacity-10 text-gold px-3 py-2 rounded-pill fw-bold mb-3 border border-warning border-opacity-25">
                <i class="fa-solid fa-code me-1"></i> Project-Based Learning & Case Study
            </span>
            <h1 class="display-6 fw-bold font-heading mb-3 text-white">Katalog E-Book & Project Kit Industri</h1>
            <p class="lead mx-auto mb-4" style="max-width: 720px; color: #cbd5e1; font-size: 1rem; line-height: 1.8;">
                Bosan hanya belajar sintaks teori? Dapatkan buku panduan langkah demi langkah membangun aplikasi nyata dari nol hingga online. Disertai <strong>Full Source Code siap pakai</strong> untuk bekal skripsi, portofolio kerja, atau dijual langsung ke klien!
            </p>

            <div class="d-flex flex-wrap justify-content-center gap-3">
                <div class="badge bg-white bg-opacity-10 px-3 py-2 rounded-pill border border-white border-opacity-25">
                    <i class="fa-solid fa-check text-warning me-1"></i> 100% Full Source Code Bebas Lisensi
                </div>
                <div class="badge bg-white bg-opacity-10 px-3 py-2 rounded-pill border border-white border-opacity-25">
                    <i class="fa-solid fa-check text-warning me-1"></i> Modul PDF Rinci & Bergambar
                </div>
                <div class="badge bg-white bg-opacity-10 px-3 py-2 rounded-pill border border-white border-opacity-25">
                    <i class="fa-solid fa-check text-warning me-1"></i> Bantuan Konsultasi Instalasi
                </div>
            </div>
        </div>
    </header>

    <main class="container py-5">

        <!-- PORTAL AKSES & DOWNLOAD OTOMATIS INVOICE LUNAS -->
        <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white" style="border-left: 5px solid #04AA6D !important;">
            <div class="row g-3 align-items-center">
                <div class="col-lg-6">
                    <span class="badge bg-success-subtle text-success fw-bold rounded-pill px-2 py-1 mb-1">
                        <i class="fa-solid fa-bolt me-1"></i> Akses Unduhan Otomatis Pasca-Bayar
                    </span>
                    <h5 class="fw-bold text-navy mb-1">Sudah Punya Nomor Invoice Lunas? Unduh Paket Anda di Sini</h5>
                    <p class="small text-muted mb-0">Begitu pembayaran dikonfirmasi lunas (status <code>verified</code>), tautan download ZIP berisi <strong>Starter Code + Panduan PDF + UML/ERD + QA Test Plan</strong> otomatis terbuka.</p>
                </div>
                <div class="col-lg-6">
                    <div class="input-group">
                        <input type="text" id="portalCheckInvoiceInput" class="form-control font-monospace text-uppercase" placeholder="Masukkan No. Invoice (cth: INV-2026-1234)">
                        <button type="button" onclick="checkPortalAutoDownload()" class="btn btn-success fw-bold px-4" style="background:#04AA6D;">
                            <i class="fa-solid fa-download me-1"></i> Cek &amp; Unduh ZIP
                        </button>
                    </div>
                    <div id="portalDownloadResult" class="mt-2 small"></div>
                </div>
            </div>
        </div>
        
        <!-- FILTER CHIPS -->
        <div class="d-flex flex-wrap justify-content-center gap-2 mb-5">
            <button class="filter-btn active" onclick="filterProjects('all', this)">Semua Kit Proyek</button>
            <button class="filter-btn" onclick="filterProjects('laravel-blade', this)">Laravel &amp; Blade</button>
            <button class="filter-btn" onclick="filterProjects('fullstack', this)">Fullstack PHP &amp; MySQL</button>
            <button class="filter-btn" onclick="filterProjects('api-payment', this)">API &amp; Payment Gateway</button>
            <button class="filter-btn" onclick="filterProjects('qa-security', this)">QA &amp; Portfolio Kit</button>
        </div>

        <!-- PROJECT GRID -->
        <div class="row g-4" id="projectGrid">
            <?php foreach ($projects as $idx => $p): 
                $waMsg = urlencode("Halo Tim Skillance Academy! Saya tertarik ingin memesan Project Kit: *" . $p['title'] . "* seharga " . $p['price_now'] . ". Mohon info cara akses dan pembayaran. Terima kasih!");
                $waUrl = "https://wa.me/{$adminWa}?text={$waMsg}";
            ?>
                <div class="col-lg-6 project-item" data-category="<?= htmlspecialchars($p['category']) ?>">
                    <div class="project-card">
                        
                        <!-- COVER HEADER -->
                        <div class="project-header-cover">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge <?= $p['badge_color'] ?> px-3 py-1 rounded-pill fw-bold" style="font-size: 0.75rem;">
                                    <i class="fa-solid fa-star me-1"></i> <?= $p['badge'] ?>
                                </span>
                                <span class="badge bg-white bg-opacity-10 text-white border border-white border-opacity-25 px-3 py-1 rounded-pill" style="font-size: 0.74rem;">
                                    <i class="fa-solid fa-file-pdf text-danger me-1"></i> <?= $p['pages'] ?>
                                </span>
                            </div>
                            <h4 class="fw-bold text-white font-heading mb-2" style="font-size: 1.25rem; line-height: 1.4;">
                                <?= htmlspecialchars($p['title']) ?>
                            </h4>
                            <p class="small mb-0" style="color: #cbd5e1; line-height: 1.6;">
                                <?= htmlspecialchars($p['desc']) ?>
                            </p>
                        </div>

                        <!-- CARD BODY (STRICT VERTICAL STACK WITH FLEX-COLUMN) -->
                        <div class="p-4 d-flex flex-column flex-grow-1 justify-content-between">
                            <div>
                                <!-- SUITABLE FOR ALERT BOX -->
                                <div class="suitable-box mb-3">
                                    <i class="fa-solid fa-bullseye text-warning fs-5 mt-1"></i>
                                    <div>
                                        <strong class="d-block text-dark" style="font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.5px;">Rekomendasi Terbaik Untuk:</strong>
                                        <span class="text-secondary" style="font-size: 0.85rem; line-height: 1.5;"><?= htmlspecialchars($p['suitable_for']) ?></span>
                                    </div>
                                </div>

                                <!-- TECH STACK PILLS -->
                                <div class="mb-3">
                                    <span class="text-uppercase text-muted fw-bold d-block mb-2" style="font-size: 0.72rem; letter-spacing: 0.6px;">Tech Stack Utama:</span>
                                    <div class="d-flex flex-wrap gap-1">
                                        <?php foreach ($p['tech'] as $t): ?>
                                            <span class="tech-pill"><?= htmlspecialchars($t) ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                </div>

                                <!-- TOP FEATURES CHECKLIST -->
                                <div class="mb-2">
                                    <span class="text-uppercase text-muted fw-bold d-block mb-2" style="font-size: 0.72rem; letter-spacing: 0.6px;">Fitur Unggulan Sistem:</span>
                                    <ul class="feature-list list-unstyled mb-0">
                                        <?php foreach (array_slice($p['features'], 0, 4) as $ft): ?>
                                            <li class="feature-item">
                                                <i class="fa-solid fa-circle-check text-success"></i>
                                                <span><?= htmlspecialchars($ft) ?></span>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            </div>

                            <!-- CARD FOOTER & PRICING -->
                            <div class="pt-3 mt-3 border-top">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div>
                                        <div class="d-flex align-items-center gap-2 mb-1">
                                            <span class="price-old"><?= $p['price_old'] ?></span>
                                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle fw-bold rounded-pill px-2 py-0" style="font-size: 0.7rem;">HEMAT 60%</span>
                                        </div>
                                        <div class="price-current font-heading text-navy">
                                            <?= $p['price_now'] ?>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-1 fw-bold small">
                                            <i class="fa-solid fa-infinity me-1"></i> Akses Selamanya
                                        </span>
                                        <small class="d-block text-muted mt-1" style="font-size: 0.72rem;">Full Source Code + PDF</small>
                                    </div>
                                </div>

                                <!-- INSTANT QRIS CHECKOUT BUTTON -->
                                <button type="button" class="btn btn-gold w-100 fw-bold py-2 rounded-3 mb-2 shadow-sm d-flex align-items-center justify-content-center gap-2" onclick="openInstantQrisModal('<?= $p['id'] ?>', '<?= htmlspecialchars($p['title'], ENT_QUOTES) ?>', '<?= $p['price_now'] ?>')">
                                    <i class="fa-solid fa-qrcode text-navy fs-5"></i> <span>Bayar via QRIS (Scan & Konfirmasi WA)</span>
                                </button>

                                <!-- BUTTON SAMPLE BAB 1 GRATIS (PDF) -->
                                <button type="button" class="btn btn-sample-pdf mb-2" data-bs-toggle="modal" data-bs-target="#sampleModal-<?= $p['id'] ?>">
                                    <i class="fa-solid fa-file-pdf fs-6 text-danger me-1"></i> Download Sample Bab 1 & Daftar Isi Gratis
                                </button>

                                <div class="row g-2">
                                    <div class="col-sm-5 col-12">
                                        <button class="btn btn-detail-action w-100" data-bs-toggle="modal" data-bs-target="#modal-<?= $p['id'] ?>">
                                            <i class="fa-solid fa-list-ul"></i> Detail & Bab
                                        </button>
                                    </div>
                                    <div class="col-sm-7 col-12">
                                        <a href="<?= $waUrl ?>" target="_blank" class="btn btn-order-wa w-100">
                                            <i class="fa-brands fa-whatsapp fs-5"></i> Dapatkan Kit & Code
                                        </a>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- DETAIL MODAL FOR THIS PROJECT -->
                <div class="modal fade" id="modal-<?= $p['id'] ?>" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
                            <div class="modal-header text-white" style="background: linear-gradient(135deg, #071a35 0%, #0d2e5c 100%);">
                                <div>
                                    <span class="badge <?= $p['badge_color'] ?> px-2 py-1 rounded-pill small mb-1"><?= $p['badge'] ?></span>
                                    <h5 class="modal-title fw-bold font-heading text-white"><?= htmlspecialchars($p['title']) ?></h5>
                                </div>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body p-4">
                                <h6 class="fw-bold text-navy mb-2"><i class="fa-solid fa-circle-info text-warning me-1"></i> Ringkasan Studi Kasus:</h6>
                                <p class="text-muted small" style="line-height: 1.7;"><?= htmlspecialchars($p['desc']) ?></p>

                                <h6 class="fw-bold text-navy mb-2 mt-4"><i class="fa-solid fa-list-check text-success me-1"></i> Seluruh Fitur yang Dibangun:</h6>
                                <ul class="list-group list-group-flush mb-4 small">
                                    <?php foreach ($p['features'] as $ft): ?>
                                        <li class="list-group-item px-0 d-flex align-items-center gap-2">
                                            <i class="fa-solid fa-check text-success"></i> <?= htmlspecialchars($ft) ?>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>

                                <h6 class="fw-bold text-navy mb-2"><i class="fa-solid fa-book text-primary me-1"></i> Daftar Bab & Kurikulum E-Book:</h6>
                                <div class="bg-light p-3 rounded-3 border mb-4">
                                    <ol class="mb-0 small text-dark ps-3" style="line-height: 1.8;">
                                        <?php foreach ($p['chapters'] as $ch): ?>
                                            <li class="fw-semibold mb-1"><?= htmlspecialchars($ch) ?></li>
                                        <?php endforeach; ?>
                                    </ol>
                                </div>

                                <div class="p-3 rounded-3 bg-warning bg-opacity-10 border border-warning border-opacity-50 small mb-3">
                                    <strong><i class="fa-solid fa-box-open me-1 text-warning"></i> Apa Saja yang Anda Dapatkan?</strong>
                                    <ul class="mb-0 mt-1 ps-3">
                                        <li>File E-Book PDF Lengkap (<?= $p['pages'] ?>) beresolusi tinggi dan siap cetak.</li>
                                        <li>Full Source Code Project lengkap siap jalankan (GitHub Repository).</li>
                                        <li>Database Seeder & SQL siap import.</li>
                                        <li>Lisensi penggunaan komersial tanpa batas untuk skripsi atau dijual ke klien.</li>
                                        <li>Konsultasi jika mengalami kendala instalasi di komputer lokal.</li>
                                    </ul>
                                </div>

                                <!-- SAMPLE CALLOUT IN DETAIL MODAL -->
                                <div class="p-3 rounded-3 bg-danger bg-opacity-10 border border-danger border-opacity-25 d-flex flex-wrap justify-content-between align-items-center gap-2">
                                    <div>
                                        <h6 class="fw-bold text-danger mb-1" style="font-size: 0.88rem;"><i class="fa-solid fa-file-pdf me-1"></i> Ingin Baca Contohnya Dulu?</h6>
                                        <p class="text-muted small mb-0" style="font-size: 0.78rem;">Dapatkan Sampel Gratis Bab 1 & Daftar Isi Lengkap berformat PDF siap cetak.</p>
                                    </div>
                                    <button type="button" class="btn btn-danger btn-sm rounded-pill px-3 fw-bold" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#sampleModal-<?= $p['id'] ?>">
                                        Buka Sampel Gratis &raquo;
                                    </button>
                                </div>
                            </div>
                            <div class="modal-footer bg-light justify-content-between p-3">
                                <div>
                                    <span class="price-old d-block" style="font-size: 0.8rem;"><?= $p['price_old'] ?></span>
                                    <strong class="text-navy fs-5 font-heading"><?= $p['price_now'] ?></strong>
                                </div>
                                <div class="d-flex gap-2">
                                    <button type="button" class="btn btn-secondary btn-sm rounded-pill px-3" data-bs-dismiss="modal">Tutup</button>
                                    <a href="<?= $waUrl ?>" target="_blank" class="btn btn-order-wa btn-sm px-4">
                                        <i class="fa-brands fa-whatsapp fs-5"></i> Beli Sekarang via WA
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- SAMPLE DOWNLOAD & LEAD CAPTURE MODAL -->
                <div class="modal fade" id="sampleModal-<?= $p['id'] ?>" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
                            <div class="modal-header text-white" style="background: linear-gradient(135deg, #071a35 0%, #0d2e5c 100%);">
                                <div>
                                    <span class="badge bg-danger text-white px-2 py-1 rounded-pill small mb-1">
                                        <i class="fa-solid fa-file-pdf me-1"></i> FREE PREVIEW PDF
                                    </span>
                                    <h5 class="modal-title fw-bold font-heading text-white fs-6">Unduh Sampel Bab 1 & Daftar Isi Gratis</h5>
                                </div>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body p-4">
                                <div class="d-flex align-items-center gap-3 p-3 rounded-3 bg-light border mb-3">
                                    <div class="bg-danger bg-opacity-10 text-danger rounded-3 p-2 fs-3 text-center d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                        <i class="fa-solid fa-book-open"></i>
                                    </div>
                                    <div>
                                        <strong class="d-block text-navy small fw-bold"><?= htmlspecialchars($p['title']) ?></strong>
                                        <span class="text-muted small" style="font-size: 0.75rem;">Bab 1 Lengkap, Analisis Kebutuhan, & Skema Database ERD</span>
                                    </div>
                                </div>

                                <p class="text-muted small mb-3" style="line-height: 1.6;">
                                    Silakan isi data berikut untuk menerima sampel bab gratis (PDF). Dokumen dapat Anda baca langsung di browser dan di-download/dicetak:
                                </p>

                                <!-- STEP 1: FORM PENGISIAN DATA & REQUEST VERIFIKASI WA -->
                                <form id="lead-form-<?= $p['id'] ?>" onsubmit="requestWaOtp(event, '<?= $p['id'] ?>', '<?= addslashes($p['title']) ?>')">
                                    <div class="mb-3">
                                        <label class="form-label small fw-bold text-navy">Nama Lengkap Anda <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-white"><i class="fa-regular fa-user text-muted"></i></span>
                                            <input type="text" name="full_name" id="name-<?= $p['id'] ?>" class="form-control" placeholder="Contoh: Muhammad Farhan" required>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label small fw-bold text-navy">Nomor WhatsApp Aktif <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-white"><i class="fa-brands fa-whatsapp text-success"></i></span>
                                            <input type="tel" name="whatsapp" id="wa-<?= $p['id'] ?>" class="form-control" placeholder="Contoh: 081234567890" oninput="liveCheckWa('<?= $p['id'] ?>', this.value)" required>
                                        </div>
                                        <div id="wa-feedback-<?= $p['id'] ?>" class="mt-1" style="font-size: 0.72rem;">
                                            <span class="text-muted">Untuk verifikasi akses dan pengiriman link update serta voucher mahasiswa.</span>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label small fw-bold text-navy">Alamat Email <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-white"><i class="fa-regular fa-envelope text-muted"></i></span>
                                            <input type="email" name="email" id="email-<?= $p['id'] ?>" class="form-control" placeholder="nama@email.com" required>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label small fw-bold text-navy">Status / Profesi</label>
                                        <select name="profession" id="prof-<?= $p['id'] ?>" class="form-select small">
                                            <option value="Mahasiswa Tingkat Akhir (Skripsi)">Mahasiswa Tingkat Akhir (Sedang Skripsi/TA)</option>
                                            <option value="Mahasiswa Baru / Menengah">Mahasiswa Semester 1 - 6</option>
                                            <option value="Freelancer Web Developer">Freelancer Web Developer</option>
                                            <option value="Programmer / Junior Engineer">Programmer / Junior Engineer</option>
                                            <option value="Dosen / Pengajar">Dosen / Tenaga Pendidik</option>
                                        </select>
                                    </div>

                                    <div class="form-check mb-4">
                                        <input class="form-check-input" type="checkbox" id="agree-<?= $p['id'] ?>" checked required>
                                        <label class="form-check-label small text-muted" for="agree-<?= $p['id'] ?>" style="font-size: 0.76rem;">
                                            Saya setuju menerima sampel bab gratis dan informasi diskon modul Skillance Academy.
                                        </label>
                                    </div>

                                    <button type="submit" class="btn btn-danger w-100 fw-bold py-2 rounded-pill shadow-sm" id="btn-submit-<?= $p['id'] ?>">
                                        <i class="fa-brands fa-whatsapp me-1"></i> Verifikasi WhatsApp & Buka Dokumen Sampel &raquo;
                                    </button>
                                </form>

                                <!-- STEP 2: VERIFIKASI KODE OTP WHATSAPP -->
                                <div id="otp-step-<?= $p['id'] ?>" class="d-none text-center py-2">
                                    <div class="alert alert-success border-0 shadow-xs p-3 text-start mb-3 rounded-3" style="font-size: 0.8rem; background: #ecfdf5; border-left: 4px solid #10b981 !important;">
                                        <div class="fw-bold text-success mb-1"><i class="fa-solid fa-paper-plane me-1"></i> Kode Verifikasi Telah Dikirim!</div>
                                        <div class="text-secondary" id="otp-target-msg-<?= $p['id'] ?>">
                                            Kode 4-digit telah dikirim ke nomor WhatsApp Anda. Masukkan kode di bawah untuk membuka dokumen:
                                        </div>
                                        <div id="otp-dev-notice-<?= $p['id'] ?>" class="badge bg-warning text-dark mt-2 p-2 d-none"></div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label small fw-bold text-navy">Masukkan 4-Digit Kode Verifikasi</label>
                                        <input type="text" id="otp-code-<?= $p['id'] ?>" class="form-control text-center fs-3 fw-bold font-monospace mx-auto" style="letter-spacing: 8px; max-width: 220px;" maxlength="4" placeholder="••••" required>
                                    </div>

                                    <button type="button" class="btn btn-success w-100 fw-bold py-2 rounded-pill shadow-sm mb-2" id="btn-verify-otp-<?= $p['id'] ?>" onclick="submitWaOtp('<?= $p['id'] ?>', '<?= addslashes($p['title']) ?>')">
                                        <i class="fa-solid fa-check-circle me-1"></i> Konfirmasi & Download Sampel Bab 1 &raquo;
                                    </button>

                                    <button type="button" class="btn btn-link btn-sm text-muted text-decoration-none" onclick="backToStep1('<?= $p['id'] ?>')">
                                        <i class="fa-solid fa-arrow-left me-1"></i> Ganti Nomor / Kirim Ulang
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            <?php endforeach; ?>
        </div>
        <!-- SPECIAL BUNDLE PROMO BANNER -->
        <div class="p-4 p-md-5 rounded-4 text-white mt-5 shadow-lg position-relative overflow-hidden" style="background: linear-gradient(135deg, #0d2e5c 0%, #071a35 70%, #04AA6D 100%);">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <span class="badge bg-gold text-navy fw-bold px-3 py-2 rounded-pill mb-2 text-uppercase" style="background-color: #fca311 !important; color: #071a35 !important;">
                        <i class="fa-solid fa-gem me-1"></i> Paket All-In-One Developer Pack
                    </span>
                    <h2 class="display-6 fw-bold font-heading mb-2">Ingin Menguasai Seluruh 4 Kit Proyek Sekaligus?</h2>
                    <p class="text-white-50 mb-3" style="font-size: 0.95rem; line-height: 1.7;">
                        Dapatkan seluruh 4 E-Book Panduan, 4 Full Source Code, database seeder, serta <strong>Akses Komunitas Skillance VIP</strong> dengan harga bundling super hemat!
                    </p>
                    <div class="d-flex flex-wrap gap-3 align-items-center">
                        <span class="text-decoration-line-through text-white-50 fs-5">Rp 756.000</span>
                        <span class="display-6 fw-bold text-gold font-heading">Rp 199.000</span>
                        <span class="badge bg-danger text-white px-3 py-2 rounded-pill">HEMAT RP 557.000</span>
                    </div>
                </div>
                <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
                    <?php 
                    $waBundleMsg = urlencode("Halo Tim Skillance Academy! Saya tertarik ingin mengambil *Paket Bundling All-In-One (4 Kit Proyek)* seharga Rp 199.000. Mohon panduan pembayarannya. Terima kasih!");
                    $waBundleUrl = "https://wa.me/{$adminWa}?text={$waBundleMsg}";
                    ?>
                    <a href="<?= $waBundleUrl ?>" target="_blank" class="btn btn-warning btn-lg fw-bold px-4 py-3 rounded-pill text-navy shadow">
                        <i class="fa-brands fa-whatsapp me-2 fs-5"></i> Klaim Paket Bundling &raquo;
                    </a>
                </div>
            </div>
        </div>

    </main>

    <?php include __DIR__ . '/includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function filterProjects(cat, btnEl) {
            document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
            btnEl.classList.add('active');

            const items = document.querySelectorAll('.project-item');
            items.forEach(it => {
                if (cat === 'all' || it.getAttribute('data-category') === cat) {
                    it.style.display = 'block';
                } else {
                    it.style.display = 'none';
                }
            });
        }

        function liveCheckWa(productId, value) {
            const feedback = document.getElementById('wa-feedback-' + productId);
            if (!feedback) return;

            let clean = value.replace(/[^0-9]/g, '');
            if (clean.startsWith('0')) clean = '62' + clean.substring(1);
            else if (clean.startsWith('8')) clean = '62' + clean;

            if (clean.length < 5) {
                feedback.innerHTML = '<span class="text-muted">Untuk verifikasi akses dan pengiriman link update serta voucher mahasiswa.</span>';
                return;
            }

            // Check dummy / repeating patterns
            const suffix = clean.substring(5);
            if (/^(.)\1+$/.test(suffix) || /(12345|54321|998877|9988|7766|112233|00000)/.test(suffix)) {
                feedback.innerHTML = '<span class="text-danger fw-bold"><i class="fa-solid fa-triangle-exclamation me-1"></i> Terindikasi nomor acak/palsu. Mohon masukkan nomor WhatsApp aktif Anda.</span>';
                return;
            }

            const prefix3 = clean.substring(2, 5); // 812, 822, 852
            const operators = {
                'Telkomsel': ['811','812','813','821','822','823','851','852','853'],
                'Indosat Ooredoo': ['814','815','816','855','856','857','858'],
                'XL Axiata': ['817','818','819','859','877','878'],
                'Axis': ['831','832','833','838'],
                'Tri (3)': ['895','896','897','898','899'],
                'Smartfren': ['881','882','883','884','885','886','887','888','889']
            };

            let matched = null;
            for (const [op, prefixes] of Object.entries(operators)) {
                if (prefixes.includes(prefix3)) {
                    matched = op;
                    break;
                }
            }

            if (clean.length >= 11 && clean.length <= 14 && matched) {
                feedback.innerHTML = `<span class="badge bg-success-subtle text-success border border-success-subtle"><i class="fa-solid fa-circle-check me-1"></i> ${matched} - Format nomor valid</span>`;
            } else if (clean.length > 14) {
                feedback.innerHTML = '<span class="text-danger"><i class="fa-solid fa-triangle-exclamation me-1"></i> Nomor terlalu panjang (maksimal 13 digit).</span>';
            } else {
                feedback.innerHTML = '<span class="text-muted">Masukkan 10-13 digit nomor HP WhatsApp aktif...</span>';
            }
        }

        function requestWaOtp(event, productId, productTitle) {
            event.preventDefault();
            const submitBtn = document.getElementById('btn-submit-' + productId);
            const originalText = submitBtn.innerHTML;

            const name = document.getElementById('name-' + productId).value.trim();
            const wa = document.getElementById('wa-' + productId).value.trim();

            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i> Mengirim Kode Verifikasi WA...';

            fetch('api/send_wa_otp.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    whatsapp: wa,
                    full_name: name,
                    product_id: productId
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    // Switch to Step 2
                    document.getElementById('lead-form-' + productId).classList.add('d-none');
                    const step2 = document.getElementById('otp-step-' + productId);
                    step2.classList.remove('d-none');

                    document.getElementById('otp-target-msg-' + productId).innerText = 
                        `Kode 4-digit telah dikirimkan ke WhatsApp ${data.phone} (${data.operator}).`;

                    const noticeEl = document.getElementById('otp-dev-notice-' + productId);
                    if (data.simulation_otp) {
                        noticeEl.classList.remove('d-none');
                        noticeEl.innerText = `Kode OTP Anda: ${data.simulation_otp} (Otomatis dibuat untuk verifikasi)`;
                        document.getElementById('otp-code-' + productId).value = data.simulation_otp;
                    } else {
                        noticeEl.classList.add('d-none');
                    }
                } else {
                    alert(data.message || 'Gagal mengirim kode verifikasi.');
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;
                }
            })
            .catch(err => {
                console.error(err);
                alert('Terjadi kesalahan jaringan saat mengirim kode verifikasi.');
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            });
        }

        function submitWaOtp(productId, productTitle) {
            const btn = document.getElementById('btn-verify-otp-' + productId);
            const originalText = btn.innerHTML;
            const otp = document.getElementById('otp-code-' + productId).value.trim();
            const name = document.getElementById('name-' + productId).value.trim();
            const wa = document.getElementById('wa-' + productId).value.trim();
            const email = document.getElementById('email-' + productId).value.trim();
            const prof = document.getElementById('prof-' + productId).value;

            if (!otp || otp.length < 4) {
                alert('Mohon masukkan 4-digit kode verifikasi WhatsApp yang telah dikirim.');
                return;
            }

            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i> Memverifikasi Kode...';

            fetch('api/verify_wa_otp.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    whatsapp: wa,
                    otp: otp,
                    full_name: name,
                    email: email,
                    profession: prof,
                    product_id: productId,
                    product_title: productTitle
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success && data.preview_url) {
                    const modalEl = document.getElementById('sampleModal-' + productId);
                    const modalInstance = bootstrap.Modal.getInstance(modalEl);
                    if (modalInstance) {
                        modalInstance.hide();
                    }
                    window.location.href = data.preview_url;
                } else {
                    alert(data.message || 'Verifikasi kode gagal.');
                    btn.disabled = false;
                    btn.innerHTML = originalText;
                }
            })
            .catch(err => {
                console.error(err);
                alert('Terjadi gangguan saat memverifikasi kode.');
                btn.disabled = false;
                btn.innerHTML = originalText;
            });
        }

        function backToStep1(productId) {
            document.getElementById('otp-step-' + productId).classList.add('d-none');
            document.getElementById('lead-form-' + productId).classList.remove('d-none');
            const submitBtn = document.getElementById('btn-submit-' + productId);
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fa-brands fa-whatsapp me-1"></i> Verifikasi WhatsApp & Buka Dokumen Sampel &raquo;';
        }
    </script>
<?php include_once __DIR__ . '/includes/spotlight_modal.php'; ?>
<script src="assets/js/spotlight.js"></script>

    <!-- MASTER MODAL INSTANT QRIS CHECKOUT -->
    <div class="modal fade" id="qrisCheckoutModal" tabindex="-1" aria-labelledby="qrisModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="modal-header bg-navy text-white py-3 px-4" style="background: #0d2e5c;">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fa-solid fa-qrcode text-warning fs-5"></i>
                        <h5 class="modal-title fw-bold font-heading mb-0 fs-6 text-white" id="qrisModalLabel">Pembayaran Instan QRIS</h5>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body p-4 text-center" id="qrisModalBody">
                    <!-- Product Summary Header -->
                    <div class="bg-light p-3 rounded-3 text-start mb-3 border">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="badge bg-navy-subtle text-navy fw-bold" style="font-size: 0.72rem;">INVOICE DIGITAL</span>
                            <span class="small text-muted font-monospace" id="qrisInvoiceNo">INV-2026-XXXX</span>
                        </div>
                        <h6 class="fw-bold text-navy mb-1" id="qrisProductTitle">Judul E-Book & Project Kit</h6>
                        <div class="d-flex justify-content-between align-items-baseline mt-2 pt-2 border-top">
                            <small class="text-muted">Total Tagihan:</small>
                            <span class="fw-bold fs-5 text-danger" id="qrisProductPrice">Rp 79.000</span>
                        </div>
                    </div>

                    <!-- QRIS Barcode Box -->
                    <div class="p-3 bg-white rounded-3 border shadow-sm mx-auto d-inline-block mb-3 position-relative" style="max-width: 330px;">
                        <div class="d-flex justify-content-between align-items-center mb-2 px-1">
                            <span class="fw-bold text-navy" style="font-size: 0.82rem; letter-spacing: 0.5px;"><i class="fa-solid fa-qrcode text-danger me-1"></i> QRIS STANDAR NASIONAL</span>
                            <span class="badge bg-danger text-white px-2 py-1" style="font-size: 0.68rem; font-weight: 700;">GPN</span>
                        </div>
                        <div class="p-2 border rounded-2 bg-light text-center">
                            <img id="qrisBarcodeImg" src="assets/img/qris_official.jpg" alt="Official QRIS Skillance" class="img-fluid rounded shadow-xs" style="max-width: 260px; height: auto;">
                        </div>
                        <div class="small text-muted mt-2 font-monospace" style="font-size: 0.75rem;">
                            NMID: <strong class="text-dark">ID1026634363422</strong> &bull; A01
                        </div>
                        <div class="mt-2">
                            <a href="assets/img/qris_official.jpg" download="QRIS-Pembayaran-Skillance.jpg" class="btn btn-sm btn-outline-secondary rounded-pill px-3 py-1" style="font-size: 0.72rem;">
                                <i class="fa-solid fa-download me-1"></i> Simpan Gambar QRIS
                            </a>
                        </div>
                    </div>

                    <!-- Countdown & Instructions -->
                    <div class="mb-3">
                        <div class="small text-muted mb-1">Selesaikan pembayaran dalam:</div>
                        <div class="fs-5 fw-bold font-monospace text-warning bg-navy-dark py-1 px-3 rounded-pill d-inline-block" id="qrisTimer" style="background: #071a35; color: #fca311;">
                            14:59
                        </div>
                    </div>

                    <div class="alert alert-secondary py-2 px-3 small text-muted mb-3 text-start" style="font-size: 0.78rem;">
                        <div class="fw-bold text-navy mb-1"><i class="fa-solid fa-mobile-screen-button me-1 text-primary"></i> Petunjuk Pembayaran:</div>
                        <ol class="mb-0 ps-3" style="line-height: 1.6;">
                            <li>Buka aplikasi m-banking (<strong>BCA, BRI, Mandiri, BNI, BSI</strong>) atau e-wallet (<strong>GoPay, OVO, DANA, ShopeePay</strong>).</li>
                            <li>Pilih menu <strong>Scan / Bayar QRIS</strong> dan arahkan kamera ke barcode di atas (atau simpan gambar lalu unggah dari galeri).</li>
                            <li>Masukkan nominal sesuai total tagihan di atas.</li>
                            <li>Setelah transfer berhasil, klik tombol <strong>Kirim Bukti Pembayaran ke WhatsApp</strong> di bawah untuk mendapatkan link download paket proyek.</li>
                        </ol>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-grid gap-2">
                        <a href="#" id="btnFallbackWa" target="_blank" class="btn btn-success btn-lg fw-bold py-3 rounded-pill shadow-sm d-flex align-items-center justify-content-center gap-2">
                            <i class="fa-brands fa-whatsapp fs-4"></i> Kirim Bukti Transfer ke WhatsApp Admin &raquo;
                        </a>
                        <div class="alert alert-warning py-2 px-3 small text-dark mb-0 rounded-3 text-start mt-1" style="font-size: 0.78rem;">
                            <i class="fa-solid fa-circle-exclamation text-warning me-1"></i> <strong>Verifikasi Pembayaran:</strong> Setelah scan & transfer via QRIS, kirimkan tangkapan layar bukti bayar ke WhatsApp Admin di atas untuk validasi resmi.
                        </div>
                    </div>

                    <!-- PILIHAN AKSES SETELAH PEMBAYARAN (MENUNGGU KONFIRMASI ADMIN 1X24 JAM) -->
                    <div class="mt-3 pt-3 border-top text-start">
                        <div class="small fw-bold text-navy mb-2">
                            <i class="fa-solid fa-box-archive text-primary me-1"></i> Opsi 1: Download File ZIP Langsung Setelah Pembayaran
                        </div>

                        <!-- Status Notice 1x24 Jam -->
                        <div class="alert alert-secondary py-2.5 px-3 small text-muted mb-2 rounded-3 border" style="font-size: 0.78rem; line-height: 1.6;">
                            <div class="fw-bold text-navy mb-1">
                                <i class="fa-solid fa-clock-rotate-left text-warning me-1"></i> Status: Menunggu Konfirmasi Admin (Maksimal 1x24 Jam)
                            </div>
                            Setelah Anda scan & transfer via QRIS, notifikasi otomatis masuk ke WhatsApp Admin (<strong>0822-9170-0778</strong>). Admin akan memverifikasi mutasi dalam 1x24 jam kerja, lalu tautan unduhan File ZIP di bawah ini akan otomatis aktif.
                        </div>

                        <!-- Cek Status Invoice -->
                        <div class="input-group input-group-sm mb-2">
                            <input type="text" id="inputCheckInvoice" class="form-control" placeholder="Nomor Invoice..." readonly>
                            <button class="btn btn-outline-navy fw-bold px-3" type="button" onclick="checkInvoiceVerification()">
                                <i class="fa-solid fa-rotate me-1"></i> Cek Status Verifikasi
                            </button>
                        </div>

                        <!-- Container Tombol Download (Terkunci Sebelum Diverifikasi) -->
                        <div id="zipButtonWrapper">
                            <button type="button" class="btn btn-secondary w-100 fw-bold py-2.5 rounded-3 disabled opacity-75" id="btnLockedZip" disabled>
                                <i class="fa-solid fa-lock text-warning me-1"></i> Unduhan ZIP Terkunci (Menunggu Konfirmasi Admin 1x24 Jam)
                            </button>
                        </div>

                        <small class="text-muted d-block text-center mt-1" style="font-size: 0.72rem;">
                            <i class="fa-solid fa-shield-halved text-success me-1"></i> Notifikasi konfirmasi & file backup juga akan dikirimkan langsung ke nomor WhatsApp Anda.
                        </small>
                    </div>
                </div>

                <div class="modal-footer bg-light py-2 px-4 justify-content-between">
                    <small class="text-muted"><i class="fa-solid fa-shield-halved text-success me-1"></i> Pembayaran Aman 256-bit Enkripsi</small>
                    <button type="button" class="btn btn-sm btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- QRIS CHECKOUT LOGIC SCRIPT -->
    <script>
    let qrisCountdownInterval = null;
    let currentKitId = '';
    let currentKitTitle = '';

    function openInstantQrisModal(kitId, title, price) {
        currentKitId = kitId;
        currentKitTitle = title;

        const randomInv = 'INV-2026-' + Math.floor(1000 + Math.random() * 9000);
        document.getElementById('qrisInvoiceNo').innerText = randomInv;
        document.getElementById('qrisProductTitle').innerText = title;
        document.getElementById('qrisProductPrice').innerText = price;



        // Official QRIS Image
        document.getElementById('qrisBarcodeImg').src = 'assets/img/qris_official.jpg';

        // Direct WhatsApp Confirmation Link with Complete Invoice Details (1x24h notice)
        const waText = encodeURIComponent(`Halo Admin Skillance (0822-9170-0778), saya telah melakukan pembayaran QRIS untuk pembelian project kit:

📦 *${title}*
🧾 No Invoice: *${randomInv}*
💰 Nominal Tagihan: *${price}*
🏛️ Merchant Tujuan: ID1026634363422 (Skillance Store)

Berikut saya lampirkan tangkapan layar bukti transfernya. Mohon dikonfirmasi pembayarannya dalam 1x24 jam ya min untuk membuka akses unduhan File ZIP. Terima kasih!`);
        document.getElementById('btnFallbackWa').href = `https://api.whatsapp.com/send?phone=6282291700778&text=${waText}`;

        // Set Invoice input for checking
        const invInput = document.getElementById('inputCheckInvoice');
        if (invInput) invInput.value = randomInv;

        // Reset locked download button
        const btnWrap = document.getElementById('zipButtonWrapper');
        if (btnWrap) {
            btnWrap.innerHTML = `
                <button type="button" class="btn btn-secondary w-100 fw-bold py-2.5 rounded-3 disabled opacity-75" id="btnLockedZip" disabled>
                    <i class="fa-solid fa-lock text-warning me-1"></i> Unduhan ZIP Terkunci (Menunggu Konfirmasi Admin 1x24 Jam)
                </button>
            `;
        }

        // Register pending order in database
        fetch('api/order_status.php?action=register', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                invoice_no: randomInv,
                product_id: kitId,
                product_title: title,
                nominal: parseInt(price.replace(/[^0-9]/g, '')) || 79000,
                download_url: 'download_kit.php?invoice=' + encodeURIComponent(randomInv)
            })
        }).catch(() => {});

        // Start Countdown Timer (15 Minutes)
        startQrisTimer(15 * 60);

        // Show Modal
        const modal = new bootstrap.Modal(document.getElementById('qrisCheckoutModal'));
        modal.show();
    }

    function checkPortalAutoDownload() {
        const inp = document.getElementById('portalCheckInvoiceInput');
        const out = document.getElementById('portalDownloadResult');
        const inv = (inp?.value || '').trim();
        if (!inv) return;
        out.innerHTML = '<span class="text-primary"><i class="fa-solid fa-spinner fa-spin me-1"></i> Memeriksa status invoice...</span>';
        fetch('api/order_status.php?action=check&invoice=' + encodeURIComponent(inv))
            .then(r => r.json())
            .then(res => {
                if (res.status === 'verified' && res.data && res.data.download_url) {
                    out.innerHTML = `<div class="alert alert-success py-2 px-3 mb-0 d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <span><i class="fa-solid fa-circle-check me-1"></i> <strong>${res.data.product_title || inv}</strong> siap diunduh!</span>
                        <a href="${res.data.download_url}" class="btn btn-sm btn-success fw-bold rounded-pill px-3"><i class="fa-solid fa-file-zipper me-1"></i> Download ZIP Sekarang</a>
                    </div>`;
                } else {
                    out.innerHTML = `<div class="alert alert-warning py-2 px-3 mb-0"><i class="fa-solid fa-clock me-1"></i> ${res.message || 'Invoice masih pending verifikasi admin.'}</div>`;
                }
            })
            .catch(() => {
                out.innerHTML = '<span class="text-danger">Gagal terhubung ke server pengecekan.</span>';
            });
    }

    function startQrisTimer(durationSeconds) {
        if (qrisCountdownInterval) clearInterval(qrisCountdownInterval);
        let remaining = durationSeconds;
        const timerEl = document.getElementById('qrisTimer');

        qrisCountdownInterval = setInterval(() => {
            const minutes = Math.floor(remaining / 60);
            const seconds = remaining % 60;
            timerEl.innerText = `${minutes < 10 ? '0' : ''}${minutes}:${seconds < 10 ? '0' : ''}${seconds}`;
            remaining--;
            if (remaining < 0) {
                clearInterval(qrisCountdownInterval);
                timerEl.innerText = "KEDALUWARSA";
                timerEl.classList.remove('text-warning');
                timerEl.classList.add('text-danger');
            }
        }, 1000);
    }

    </script>

</body>
</html>
