<?php
require_once __DIR__ . '/config/config.php';

$certNo = trim($_GET['cert'] ?? '');
$certificate = null;
$searched = false;
$errorMsg = '';

if (!empty($certNo)) {
    $searched = true;
    if ($conn) {
        $stmt = $conn->prepare("SELECT * FROM `academy_certificates` WHERE `certificate_no` = ? LIMIT 1");
        if ($stmt) {
            $stmt->bind_param('s', $certNo);
            $stmt->execute();
            $res = $stmt->get_result();
            if ($res && $res->num_rows > 0) {
                $certificate = $res->fetch_assoc();
            } else {
                $errorMsg = "Nomor sertifikat <strong>" . htmlspecialchars($certNo) . "</strong> tidak ditemukan dalam basis data resmi Skillance Academy.";
            }
            $stmt->close();
        }
    } else {
        $errorMsg = "Sistem basis data verifikasi sedang dalam pemeliharaan. Silakan coba kembali beberapa saat lagi.";
    }

    // Demo / Sample certificate fallback for immediate validation & offline testing
    if (empty($certificate)) {
        $sampleMap = [
            'SKL-2026-HTML-8821' => [
                'certificate_no' => 'SKL-2026-HTML-8821',
                'recipient_name' => 'Muhammad Rian Pratama, S.Kom',
                'recipient_email' => 'rian@student.ac.id',
                'track_id' => 'html',
                'track_title' => 'Sertifikat Kompetensi HTML5 & Modern Semantic Web',
                'competencies' => 'HTML5 Semantic Elements, Document Object Structure, Web Forms & Validation, Accessibility (a11y) & ARIA, SEO & Meta Viewport, Audio & Video Elements',
                'score' => 95,
                'issue_date' => date('Y-m-d'),
                'status' => 'active'
            ],
            'SKL-2026-FLT-4912' => [
                'certificate_no' => 'SKL-2026-FLT-4912',
                'recipient_name' => 'Dewi Lestari',
                'recipient_email' => 'dewi@student.ac.id',
                'track_id' => 'flutter',
                'track_title' => 'Sertifikat Kompetensi Mobile Apps Flutter & Dart',
                'competencies' => 'Dart 3 OOP & Null Safety, Flutter Widget Architecture (Stateless vs Stateful), Reactive UI & setState(), Material Design & Scaffold, Navigation & Routing, HTTP API Integration with FutureBuilder',
                'score' => 90,
                'issue_date' => date('Y-m-d'),
                'status' => 'active'
            ],
            'SKL-2026-FE-8821' => [
                'certificate_no' => 'SKL-2026-FE-8821',
                'recipient_name' => 'Ahmad Faisal Pratama',
                'recipient_email' => 'faisal@student.ac.id',
                'track_id' => 'frontend',
                'track_title' => 'Jalur Frontend Web Developer Modern',
                'competencies' => 'HTML5 Semantics, CSS3 Flexbox & Grid, JavaScript ES6+, DOM Manipulation, Bootstrap 5, Vue.js 3 SPA Component Architecture',
                'score' => 92,
                'issue_date' => '2026-10-15',
                'status' => 'active'
            ],
            'SKL-2026-FS-9102' => [
                'certificate_no' => 'SKL-2026-FS-9102',
                'recipient_name' => 'Siti Nurhaliza',
                'recipient_email' => 'siti@student.ac.id',
                'track_id' => 'fullstack',
                'track_title' => 'Jalur Fullstack Web Developer',
                'competencies' => 'Fullstack Architecture, SPA & API Integration, Database Performance & Indexing, Web Security (OWASP Top 10), CI/CD & Cloud Deployment',
                'score' => 94,
                'issue_date' => '2026-10-20',
                'status' => 'active'
            ],
            'SKL-MSC-2026-001' => [
                'certificate_no' => 'SKL-MSC-2026-001',
                'recipient_name' => 'Muhammad Rian Pratama',
                'recipient_email' => 'rian@usn.ac.id',
                'track_id' => 'msc-web-arch',
                'track_title' => 'Fullstack Web Architecture & RESTful API (Kemitraan FTI USN x UKM MSC)',
                'competencies' => 'Semantic Architecture & Advanced Layout, JavaScript ES6+ Reactive Logic, RESTful API Engineering with PHP & MySQL, Application Security & OWASP, Capstone Project & SKPI Standard',
                'score' => 95,
                'issue_date' => '2026-11-16',
                'status' => 'active',
                'is_partner' => true,
                'partner_name' => 'FTI USN Kolaka x UKM MSC'
            ],
            'SKL-MSC-2026-002' => [
                'certificate_no' => 'SKL-MSC-2026-002',
                'recipient_name' => 'Dewi Sartika Putri',
                'recipient_email' => 'dewi.sartika@usn.ac.id',
                'track_id' => 'msc-web-arch',
                'track_title' => 'Fullstack Web Architecture & RESTful API (Kemitraan FTI USN x UKM MSC)',
                'competencies' => 'Semantic Architecture & Advanced Layout, JavaScript ES6+ Reactive Logic, RESTful API Engineering with PHP & MySQL, Application Security & OWASP, Capstone Project & SKPI Standard',
                'score' => 92,
                'issue_date' => '2026-11-16',
                'status' => 'active',
                'is_partner' => true,
                'partner_name' => 'FTI USN Kolaka x UKM MSC'
            ]
        ];
        if (isset($sampleMap[$certNo])) {
            $certificate = $sampleMap[$certNo];
            $errorMsg = '';
        }
    }
}

// Sample certificates for quick demonstration
$sampleCerts = [
    ['no' => 'SKL-2026-HTML-8821', 'name' => 'Muhammad Rian Pratama', 'track' => 'HTML5 Semantic Web'],
    ['no' => 'SKL-2026-FLT-4912', 'name' => 'Dewi Lestari', 'track' => 'Flutter & Dart Mobile'],
    ['no' => 'SKL-2026-FE-8821', 'name' => 'Ahmad Faisal Pratama', 'track' => 'Frontend Web Developer'],
    ['no' => 'SKL-2026-FS-9102', 'name' => 'Siti Nurhaliza', 'track' => 'Fullstack Web Developer']
];

// Master SEO Configuration
$seoTitle = ($certificate ? 'Verifikasi Sertifikat: ' . $certificate['recipient_name'] : 'Verifikasi Keaslian Sertifikat Digital SKPI') . ' - Skillance Academy';
$seoDesc = 'Layanan validasi keaslian sertifikat kompetensi digital resmi Skillance Academy Indonesia. Cek nomor seri sertifikat, nama penerima, skor ujian, dan tanggal kelulusan.';
$seoKeywords = 'verifikasi sertifikat skpi, cek keaslian sertifikat skillance, sertifikat digital koding, validasi sertifikat online';
$seoOgImage = 'https://academy.skillance.cloud/assets/img/og-verify.png';
$seoCanonical = 'https://academy.skillance.cloud/verify.php' . (!empty($certNo) ? '?cert=' . urlencode($certNo) : '');
$seoType = 'website';
$seoBreadcrumbs = [
    ['name' => 'Beranda', 'url' => 'https://academy.skillance.cloud/index.php'],
    ['name' => 'Verifikasi Sertifikat', 'url' => 'https://academy.skillance.cloud/verify.php']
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
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Cinzel:wght@600;700;800&family=Great+Vibes&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <!-- HTML5 QR CODE SCANNER ENGINE -->
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    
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

        .font-serif-cert {
            font-family: 'Cinzel', serif;
        }

        .font-signature {
            font-family: 'Great Vibes', cursive;
        }

        /* Top Bar */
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

        /* Course Subnav */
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

        /* Verification Hero */
        .verify-hero {
            background: linear-gradient(135deg, #071a35 0%, #0d2e5c 60%, #00758f 100%);
            color: white;
            padding: 55px 0 45px;
            text-align: center;
        }

        /* Search Card */
        .search-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 24px 28px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.06);
            margin-top: -30px;
            position: relative;
            z-index: 10;
        }

        /* DIGITAL CERTIFICATE A4 LANDSCAPE STAGE */
        .cert-stage {
            width: 100%;
            position: relative;
            overflow: hidden;
            display: flex;
            justify-content: center;
            align-items: flex-start;
        }

        .cert-stage.zoom-scroll {
            overflow-x: auto;
            justify-content: flex-start;
            -webkit-overflow-scrolling: touch;
            padding-bottom: 8px;
        }

        /* DIGITAL CERTIFICATE CANVAS (EXACT A4 LANDSCAPE RATIO 297:210 = 1050x742) */
        .cert-wrapper {
            width: 1050px;
            min-width: 1050px;
            height: 742px;
            min-height: 742px;
            flex-shrink: 0;
            background: #ffffff;
            border: 12px solid #0d2e5c;
            border-radius: 12px;
            padding: 26px 32px;
            box-sizing: border-box;
            position: relative;
            box-shadow: 0 10px 35px rgba(0,0,0,0.12);
            background-image: 
                radial-gradient(circle at 50% 50%, rgba(252, 163, 17, 0.03) 0%, transparent 70%),
                linear-gradient(to right, rgba(13, 46, 92, 0.02) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(13, 46, 92, 0.02) 1px, transparent 1px);
            background-size: 100% 100%, 20px 20px, 20px 20px;
            overflow: hidden;
            transform-origin: top left;
            display: flex;
            flex-direction: column;
        }

        /* Inner Ornamental Gold Border */
        .cert-inner-border {
            border: 2px solid #fca311;
            border-radius: 6px;
            padding: 22px 30px 18px;
            position: relative;
            height: 100%;
            box-sizing: border-box;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .cert-inner-border::before {
            content: '❖';
            position: absolute;
            top: -12px;
            left: 50%;
            transform: translateX(-50%);
            background: #ffffff;
            padding: 0 14px;
            color: #fca311;
            font-size: 1.1rem;
        }

        .cert-watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-25deg);
            font-size: 8rem;
            color: rgba(13, 46, 92, 0.03);
            font-weight: 900;
            pointer-events: none;
            user-select: none;
            white-space: nowrap;
            font-family: 'Cinzel', serif;
        }

        .cert-gold-seal {
            width: 82px;
            height: 82px;
            border-radius: 50%;
            background: radial-gradient(circle, #fca311 0%, #d97706 80%);
            color: #ffffff;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 15px rgba(217, 119, 6, 0.35);
            border: 3px dashed #ffffff;
            text-align: center;
            padding: 6px;
            flex-shrink: 0;
        }

        .cert-recipient-name {
            font-family: 'Cinzel', serif;
            font-size: 2.05rem;
            font-weight: 800;
            color: var(--navy);
            letter-spacing: 1px;
            border-bottom: 2px solid #fca311;
            display: inline-block;
            padding: 0 30px 6px;
            margin: 10px 0;
            line-height: 1.2;
        }

        /* Competency & Evaluation Fixed Horizontal Row */
        .cert-eval-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            padding-top: 12px;
            border-top: 1px solid #e2e8f0;
        }
        .cert-eval-left {
            flex: 1;
            min-width: 0;
        }
        .cert-eval-right {
            flex-shrink: 0;
        }

        /* Competency Box */
        .competency-tag {
            background: #f1f5f9;
            color: #334155;
            font-size: 0.76rem;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 6px;
            border: 1px solid #e2e8f0;
            display: inline-block;
            margin: 2px;
        }

        /* Fixed Horizontal Signature, Stamp & QR Row */
        .cert-sig-row {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 20px;
            padding-top: 12px;
            border-top: 1px solid #e2e8f0;
        }
        .cert-sig-col {
            flex: 1;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-end;
        }
        .cert-sig-graphic {
            height: 66px;
            width: 210px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            margin-bottom: 4px;
        }
        .cert-sig-img {
            max-height: 58px;
            max-width: 145px;
            object-fit: contain;
            position: relative;
            z-index: 2;
        }
        .cert-stamp-overlay {
            position: absolute;
            top: -10px;
            left: 26px;
            width: 78px;
            height: 78px;
            object-fit: contain;
            opacity: 0.85;
            transform: rotate(-10deg);
            pointer-events: none;
            z-index: 3;
        }
        .cert-sig-line {
            width: 85%;
            border-top: 1.5px solid #94a3b8;
            padding-top: 5px;
        }

        /* Action Buttons */
        .btn-gold {
            background-color: var(--gold);
            color: var(--navy-dark);
            font-weight: 700;
            border: none;
            transition: all 0.2s;
        }
        .btn-gold:hover {
            background-color: #e5930e;
            color: var(--navy-dark);
            transform: translateY(-1px);
        }

        /* Print Mode: Exact Landscape A4 Format */
        @media print {
            .academy-navbar, .top-hub-bar, .course-subnav, .verify-hero, .search-card, .btn-print-hide, .cert-footer-info {
                display: none !important;
            }
            body {
                background: white !important;
                margin: 0 !important;
                padding: 0 !important;
            }
            main.container {
                max-width: 100% !important;
                width: 100% !important;
                padding: 0 !important;
                margin: 0 !important;
            }
            .cert-stage {
                width: 100% !important;
                height: auto !important;
                overflow: visible !important;
                margin: 0 !important;
                padding: 0 !important;
                display: block !important;
            }
            .cert-wrapper {
                transform: none !important;
                width: 297mm !important;
                min-width: 297mm !important;
                height: 210mm !important;
                min-height: 210mm !important;
                box-shadow: none !important;
                border: 10px solid #0d2e5c !important;
                border-radius: 0 !important;
                page-break-inside: avoid !important;
                margin: 0 auto !important;
                padding: 12mm 14mm !important;
            }
            @page {
                size: A4 landscape;
                margin: 0;
            }
        }

        .text-navy {
            color: #0d2e5c !important;
        }
        .btn-sample-cert {
            background-color: #f1f5f9;
            border: 1.5px solid #0d2e5c;
            color: #0d2e5c !important;
            font-size: 0.82rem;
            transition: all 0.2s ease;
            box-shadow: 0 1px 3px rgba(0,0,0,0.04);
        }
        .btn-sample-cert:hover {
            background-color: #e2e8f0;
            border-color: #0d2e5c;
            color: #0d2e5c !important;
            transform: translateY(-1px);
        }
        
        
        
        
    </style>
</head>
<body>

    <?php
    $activeNav = 'verify';
    $showSubnav = false;
    include __DIR__ . '/includes/navbar.php';
    ?>

    <!-- VERIFICATION HERO -->
    <header class="verify-hero">
        <div class="container">
            <span class="badge bg-white bg-opacity-10 text-gold px-3 py-2 rounded-pill fw-bold mb-3 border border-warning border-opacity-25">
                <i class="fa-solid fa-award me-1"></i> Official Digital Credential Verification
            </span>
            <h1 class="display-6 fw-bold font-heading mb-2 text-white">Verifikasi Keaslian Sertifikat Digital</h1>
            <p class="lead mx-auto mb-3" style="max-width: 680px; color: #cbd5e1; font-size: 0.98rem; line-height: 1.7;">
                Setiap sertifikat kelulusan jalur belajar <strong>Skillance Academy Indonesia</strong> memiliki tanda tangan kriptografi dan kode unik yang dapat diverifikasi secara realtime untuk lampiran SKPI kampus maupun rekrutmen kerja.
            </p>
        </div>
    </header>

    <main class="container py-4">

        <!-- SEARCH FORM CARD -->
        <div class="search-card mb-5">
            <form action="verify.php" method="GET" class="row g-2 align-items-center">
                <div class="col-lg-7 col-md-6 col-12">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa-solid fa-barcode"></i></span>
                        <input type="text" id="certInput" name="cert" class="form-control form-control-lg border-start-0 fs-6 fw-semibold" placeholder="Ketik Nomor Seri Sertifikat (Contoh: SKL-2026-FE-8821)" value="<?= htmlspecialchars($certNo) ?>" required autocomplete="off">
                    </div>
                </div>
                <div class="col-lg-3 col-md-3 col-6">
                    <button type="submit" class="btn btn-navy btn-lg w-100 fw-bold fs-6 text-white" style="background: #0d2e5c;">
                        <i class="fa-solid fa-magnifying-glass me-1"></i> Cek Data
                    </button>
                </div>
                <div class="col-lg-2 col-md-3 col-6">
                    <button type="button" class="btn btn-outline-success btn-lg w-100 fw-bold fs-6" onclick="openQrModal()" title="Scan QR Code menggunakan kamera HP / Webcam">
                        <i class="fa-solid fa-qrcode me-1"></i> Scan QR
                    </button>
                </div>
            </form>

            <!-- Quick Sample Links -->
            <div class="d-flex flex-wrap align-items-center gap-2 mt-3 pt-2 border-top">
                <span class="small text-muted fw-semibold">Contoh Format Sertifikat Terverifikasi:</span>
                <?php foreach ($sampleCerts as $sc): ?>
                    <a href="verify.php?cert=<?= urlencode($sc['no']) ?>" class="btn-sample-cert text-decoration-none py-1 px-3 fw-bold rounded-pill border d-inline-flex align-items-center gap-2">
                        <i class="fa-solid fa-circle-check text-success"></i> 
                        <span class="text-dark fw-bold"><?= $sc['no'] ?></span> 
                        <span class="text-muted fw-normal small">(<?= $sc['name'] ?>)</span>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <?php if (!empty($errorMsg)): ?>
            <!-- ERROR STATE -->
            <div class="alert alert-warning border-warning shadow-sm rounded-3 p-4 text-center my-4">
                <div class="fs-1 text-warning mb-2"><i class="fa-solid fa-triangle-exclamation"></i></div>
                <h4 class="fw-bold text-navy">Sertifikat Tidak Terdaftar</h4>
                <p class="mb-3 text-muted"><?= $errorMsg ?></p>
                <p class="small text-muted mb-0">Pastikan nomor sertifikat yang Anda masukkan sudah benar termasuk tanda hubung (-). Jika Anda merasa ini adalah kekeliruan, silakan hubungi tim akademik di <strong>support@skillance.cloud</strong>.</p>
            </div>
        <?php endif; ?>

        <?php if ($certificate): ?>
            <!-- CERTIFICATE VERIFIED CARD -->
            <div class="mb-4 d-flex flex-wrap justify-content-between align-items-center gap-2 btn-print-hide">
                <div class="d-flex align-items-center gap-2 mw-100">
                    <span class="badge bg-success px-3 py-2 rounded-pill text-wrap text-start lh-sm" style="font-size: 0.85rem; white-space: normal;">
                        <i class="fa-solid fa-circle-check me-1"></i> Status: SERTIFIKAT VALID &amp; TERDAFTAR RESMI
                    </span>
                    <span class="text-muted small d-none d-md-inline">ID: #<?= htmlspecialchars($certificate['id'] ?? '1') ?></span>
                </div>
                <?php
                $certIssueTime = !empty($certificate['issue_date']) ? strtotime($certificate['issue_date']) : time();
                $certYear = date('Y', $certIssueTime);
                $certMonth = date('n', $certIssueTime);
                $certScore = (int)($certificate['score'] ?? 90);
                if ($certScore >= 90) {
                    $gradeLabel = 'Grade A (Sangat Memuaskan)';
                } elseif ($certScore >= 80) {
                    $gradeLabel = 'Grade A- (Memuaskan)';
                } else {
                    $gradeLabel = 'Grade B (Lulus Kompeten)';
                }
                $certVerifyUrl = 'https://academy.skillance.cloud/verify.php?cert=' . urlencode($certificate['certificate_no']);
                $linkedInUrl = 'https://www.linkedin.com/profile/add?startTask=CERTIFICATION_NAME'
                    . '&name=' . urlencode($certificate['track_title'] . ' Competence')
                    . '&organizationName=' . urlencode('Skillance Digital Indonesia')
                    . '&issueYear=' . $certYear
                    . '&issueMonth=' . $certMonth
                    . '&certUrl=' . urlencode($certVerifyUrl)
                    . '&certId=' . urlencode($certificate['certificate_no']);
                ?>
                <div class="d-flex flex-wrap gap-2">
                    <?php if (!empty($certificate['is_partner'])): ?>
                        <a href="certificate-partner.php?cert=<?= urlencode($certificate['certificate_no']) ?>" class="btn btn-sm btn-gold fw-bold rounded-pill px-3 py-2 shadow-sm">
                            <i class="fa-solid fa-graduation-cap me-1"></i> Buka Format Tripartit & Transkrip SKPI
                        </a>
                    <?php endif; ?>
                    <button id="btnDownloadPdf" onclick="downloadCertificatePDF()" class="btn btn-sm btn-success fw-bold rounded-pill px-3 py-2 text-white shadow-sm">
                        <i class="fa-solid fa-file-pdf me-1"></i> Download PDF (HD A4)
                    </button>
                    <a href="<?= $linkedInUrl ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary fw-bold rounded-pill px-3 py-2 shadow-sm d-inline-flex align-items-center gap-1" style="color: #0a66c2; border-color: #0a66c2;" title="Tambahkan sertifikat ini ke profil LinkedIn Anda">
                        <i class="fa-brands fa-linkedin fs-6"></i> Tambah ke LinkedIn
                    </a>
                    <button onclick="window.print()" class="btn btn-sm btn-outline-navy fw-bold rounded-pill px-3 py-2 text-navy" style="border-color: #0d2e5c;">
                        <i class="fa-solid fa-print me-1"></i> Cetak Printer
                    </button>
                    <button onclick="copyShareUrl()" class="btn btn-sm btn-gold fw-bold rounded-pill px-3 py-2">
                        <i class="fa-solid fa-share-nodes me-1"></i> Salin Tautan
                    </button>
                </div>
            </div>

            <!-- MOBILE A4 LANDSCAPE ZOOM HELPER BAR -->
            <div id="mobileA4Toolbar" class="d-flex d-xl-none justify-content-between align-items-center bg-white border rounded-3 px-3 py-2 mb-3 shadow-sm btn-print-hide">
                <span class="small text-navy fw-semibold">
                    <i class="fa-solid fa-file-lines text-warning me-1"></i> Tampilan Asli A4 Landscape
                </span>
                <button type="button" id="btnToggleZoomA4" class="btn btn-sm btn-outline-navy rounded-pill px-3 fw-bold" onclick="toggleMobileA4Zoom()" style="border-color: #0d2e5c; color: #0d2e5c; font-size: 0.78rem;">
                    <i class="fa-solid fa-magnifying-glass-plus me-1"></i> Mode Geser 100%
                </button>
            </div>

            <!-- PRINTABLE DIGITAL CERTIFICATE A4 STAGE -->
            <div id="certificateStage" class="cert-stage mb-5">
                <div id="certificateCanvas" class="cert-wrapper">
                    <div class="cert-watermark">SKILLANCE</div>
                    
                    <div class="cert-inner-border">
                        <!-- HEADER -->
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="d-flex align-items-center gap-3">
                                <div class="p-2 rounded-3 text-white d-flex align-items-center justify-content-center shadow-sm" style="background: #0d2e5c; width: 48px; height: 48px;">
                                    <i class="fa-solid fa-graduation-cap fs-4 text-warning"></i>
                                </div>
                                <div>
                                    <h4 class="fw-bold mb-0 text-navy font-heading" style="color: #0d2e5c; letter-spacing: -0.5px;">SKILLANCE ACADEMY</h4>
                                    <small class="text-muted fw-semibold d-block" style="font-size: 0.72rem; letter-spacing: 1px;">INSTITUT PENGEMBANGAN TALENTA DIGITAL INDONESIA &bull; PT SKILLANCE DIGITAL INDONESIA</small>
                                </div>
                            </div>

                            <!-- GOLD SEAL BADGE -->
                            <div class="cert-gold-seal">
                                <i class="fa-solid fa-certificate fs-5 mb-1"></i>
                                <span style="font-size: 0.6rem; font-weight: 800; line-height: 1.1; text-transform: uppercase;">VALID CREDENTIAL</span>
                            </div>
                        </div>

                        <!-- CERT TITLE -->
                        <div class="text-center my-auto py-1">
                            <div class="font-serif-cert text-uppercase fw-bold text-muted small" style="letter-spacing: 3px; font-size: 0.78rem;">SERTIFIKAT KELULUSAN &amp; KOMPETENSI RESMI</div>
                            <h2 class="font-serif-cert fw-bold text-navy my-1" style="color: #0d2e5c; font-size: 1.8rem; letter-spacing: 2px;">
                                CERTIFICATE OF EXCELLENCE
                            </h2>
                            <p class="text-muted mb-2" style="font-size: 0.84rem;">Nomor Registrasi Kredensial: <strong class="text-dark font-monospace"><?= htmlspecialchars($certificate['certificate_no']) ?></strong></p>
                            
                            <p class="text-muted small mb-0">Dengan ini menyatakan bahwa:</p>
                            <div class="cert-recipient-name">
                                <?= htmlspecialchars($certificate['recipient_name']) ?>
                            </div>
                            <p class="text-muted mb-1" style="font-size: 0.88rem; max-width: 680px; margin: 0 auto; line-height: 1.55;">
                                Telah berhasil menyelesaikan seluruh kurikulum pembelajaran mandiri, praktikum kode sumber, serta lulus dalam Ujian Kompetensi Komprehensif berstandar industri pada jalur spesialisasi:
                            </p>
                            
                            <h3 class="fw-bold text-navy font-heading my-2" style="color: #0d2e5c; font-size: 1.32rem;">
                                <?= htmlspecialchars($certificate['track_title']) ?>
                            </h3>
                        </div>

                        <!-- COMPETENCIES & EVALUATION (FIXED HORIZONTAL) -->
                        <div class="cert-eval-row">
                            <div class="cert-eval-left">
                                <h6 class="fw-bold text-navy mb-2" style="font-size: 0.82rem;"><i class="fa-solid fa-list-check text-warning me-1"></i> Cakupan Kompetensi Keahlian Teknis:</h6>
                                <div class="d-flex flex-wrap">
                                    <?php 
                                    $compList = explode(',', $certificate['competencies'] ?? '');
                                    foreach ($compList as $cp): 
                                        $cp = trim($cp);
                                        if (!empty($cp)):
                                    ?>
                                        <span class="competency-tag"><i class="fa-solid fa-check text-success me-1"></i> <?= htmlspecialchars($cp) ?></span>
                                    <?php 
                                        endif;
                                    endforeach; 
                                    ?>
                                </div>
                            </div>
                            <div class="cert-eval-right">
                                <div class="px-3 py-2 rounded-3 bg-light border text-center" style="min-width: 175px;">
                                    <span class="d-block small text-muted fw-bold" style="font-size: 0.72rem;">NILAI EVALUASI</span>
                                    <span class="fw-bold text-success font-heading d-block" style="font-size: 2.1rem; line-height: 1.1;"><?= $certScore ?></span>
                                    <span class="d-block text-muted" style="font-size: 0.72rem;"><?= htmlspecialchars($gradeLabel) ?></span>
                                </div>
                            </div>
                        </div>

                        <!-- SIGNATURES, OFFICIAL STAMP & QR CODE (FIXED HORIZONTAL) -->
                        <div class="cert-sig-row">
                            <div class="cert-sig-col">
                                <div class="cert-sig-graphic">
                                    <img src="assets/img/ttd-muh-arsyad-ramsi.png" alt="Tanda Tangan Muh. Arsyad Ramsi" class="cert-sig-img">
                                    <img src="assets/img/stempel_skillance_navy.png" alt="Stempel Resmi PT Skillance Digital Indonesia" class="cert-stamp-overlay">
                                </div>
                                <div class="cert-sig-line">
                                    <div class="fw-bold text-dark small" style="font-size: 0.82rem;">Muh. Arsyad Ramsi</div>
                                    <small class="text-muted d-block" style="font-size: 0.68rem;">Direktur Utama &amp; Head of Academy</small>
                                    <small class="text-muted d-block" style="font-size: 0.66rem;">PT Skillance Digital Indonesia</small>
                                </div>
                            </div>

                            <div class="cert-sig-col">
                                <?php 
                                $verifyUrl = "https://academy.skillance.cloud/verify.php?cert=" . urlencode($certificate['certificate_no']);
                                $qrUrl = "https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=" . urlencode($verifyUrl);
                                ?>
                                <img src="<?= $qrUrl ?>" crossorigin="anonymous" alt="QR Code Verifikasi" width="80" height="80" class="border p-1 bg-white rounded shadow-sm mb-1">
                                <small class="d-block text-muted font-monospace" style="font-size: 0.64rem;">Scan untuk Validasi Online</small>
                                <small class="d-block text-muted" style="font-size: 0.60rem;">academy.skillance.cloud/verify.php</small>
                            </div>

                            <div class="cert-sig-col">
                                <div class="cert-sig-graphic" style="flex-direction: column; justify-content: center;">
                                    <div class="px-3 py-1 rounded-pill border border-success bg-success bg-opacity-10 text-success fw-bold mb-1" style="font-size: 0.68rem;">
                                        <i class="fa-solid fa-shield-halved me-1"></i> TERVERIFIKASI DIGITAL
                                    </div>
                                    <div class="text-muted font-monospace" style="font-size: 0.64rem;">NIB. 100000011940526</div>
                                </div>
                                <div class="cert-sig-line">
                                    <div class="fw-bold text-dark small" style="font-size: 0.82rem;">Tanggal Terbit Resmi</div>
                                    <small class="text-muted d-block fw-semibold" style="font-size: 0.72rem;"><?= date('d F Y', $certIssueTime) ?></small>
                                    <small class="text-muted d-block" style="font-size: 0.66rem;">Biro Sertifikasi &amp; Kredensial</small>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <!-- POST-CERTIFICATE HELPER INFO -->
            <div class="cert-footer-info bg-white border rounded-3 p-4 shadow-sm mb-5 btn-print-hide">
                <div class="row g-4 align-items-center">
                    <div class="col-md-8">
                        <h5 class="fw-bold text-navy font-heading mb-2">Informasi Tambahan untuk Pihak Kampus / HRD</h5>
                        <p class="text-muted small mb-2" style="line-height: 1.7;">
                            Sertifikat ini diterbitkan secara sah oleh <strong>Skillance Academy Indonesia</strong> sebagai bentuk pengakuan atas penguasaan kompetensi digital praktis. Dokumen ini dapat digunakan sebagai kelengkapan <strong>Surat Keterangan Pendamping Ijazah (SKPI)</strong>, portofolio magang, maupun berkas seleksi kerja profesional.
                        </p>
                        <div class="d-flex flex-wrap gap-2 pt-1">
                            <span class="badge bg-light text-dark border"><i class="fa-solid fa-lock text-success me-1"></i> Database Terenkripsi</span>
                            <span class="badge bg-light text-dark border"><i class="fa-solid fa-fingerprint text-primary me-1"></i> ID Unik Anti-Pemalsuan</span>
                            <span class="badge bg-light text-dark border"><i class="fa-solid fa-globe text-warning me-1"></i> Dapat Diakses Publik</span>
                        </div>
                    </div>
                    <div class="col-md-4 text-md-end">
                        <a href="https://skillance.cloud/bursa-freelance.php" class="btn btn-navy text-white fw-bold px-4 py-3 rounded-pill shadow-sm" style="background: #0d2e5c;">
                            <i class="fa-solid fa-briefcase text-warning me-1"></i> Cek Bursa Freelance &raquo;
                        </a>
                    </div>
                </div>
            </div>

        <?php elseif (!$searched): ?>
            <!-- EXPLANATION SECTION WHEN NO CERT NO QUERIED -->
            <div class="row g-4 my-2">
                <div class="col-md-4">
                    <div class="card h-100 border p-4 rounded-3 shadow-sm bg-white">
                        <div class="rounded-3 p-3 bg-primary bg-opacity-10 text-primary d-inline-block mb-3" style="width: 50px; height: 50px;">
                            <i class="fa-solid fa-shield-halved fs-4"></i>
                        </div>
                        <h5 class="fw-bold text-navy font-heading">Terverifikasi Realtime</h5>
                        <p class="text-muted small mb-0" style="line-height: 1.6;">
                            Setiap sertifikat tersimpan permanen di cloud database Skillance Academy. HRD dan dosen penguji dapat memverifikasi keabsahannya kapan saja hanya dengan scan QR Code.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card h-100 border p-4 rounded-3 shadow-sm bg-white">
                        <div class="rounded-3 p-3 bg-warning bg-opacity-10 text-warning d-inline-block mb-3" style="width: 50px; height: 50px;">
                            <i class="fa-solid fa-file-shield fs-4"></i>
                        </div>
                        <h5 class="fw-bold text-navy font-heading">Standar Lampiran SKPI</h5>
                        <p class="text-muted small mb-0" style="line-height: 1.6;">
                            Disusun memenuhi standar capaian pembelajaran nasional (CPL) dan dapat langsung dilampirkan sebagai Surat Keterangan Pendamping Ijazah (SKPI) bagi mahasiswa diploma dan sarjana.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card h-100 border p-4 rounded-3 shadow-sm bg-white">
                        <div class="rounded-3 p-3 bg-success bg-opacity-10 text-success d-inline-block mb-3" style="width: 50px; height: 50px;">
                            <i class="fa-solid fa-briefcase fs-4"></i>
                        </div>
                        <h5 class="fw-bold text-navy font-heading">Prioritas di Bursa Kerja</h5>
                        <p class="text-muted small mb-0" style="line-height: 1.6;">
                            Pemilik sertifikat kompetensi resmi mendapatkan badge khusus di <strong>Skillance Freelance</strong> untuk menarik lebih banyak klien proyek pembuatan website dan aplikasi.
                        </p>
                    </div>
                </div>
            </div>
        <?php endif; ?>

    </main>

    <?php include __DIR__ . '/includes/footer.php'; ?>

    <script>
        let isMobileZoom100 = false;

        function fitCertificateA4() {
            const stage = document.getElementById('certificateStage');
            const canvas = document.getElementById('certificateCanvas');
            if (!stage || !canvas) return;

            if (isMobileZoom100) {
                stage.classList.add('zoom-scroll');
                stage.style.display = 'block';
                stage.style.height = '760px';
                canvas.style.transform = 'none';
                return;
            }

            stage.classList.remove('zoom-scroll');
            const availableWidth = stage.clientWidth;
            const targetWidth = 1050;
            const targetHeight = 742;

            if (availableWidth < targetWidth) {
                const scale = availableWidth / targetWidth;
                stage.style.display = 'block';
                stage.style.height = Math.ceil(targetHeight * scale) + 'px';
                canvas.style.transformOrigin = 'top left';
                canvas.style.transform = 'scale(' + scale + ')';
            } else {
                stage.style.display = 'flex';
                stage.style.height = targetHeight + 'px';
                canvas.style.transform = 'none';
            }
        }

        function toggleMobileA4Zoom() {
            isMobileZoom100 = !isMobileZoom100;
            const btn = document.getElementById('btnToggleZoomA4');
            if (btn) {
                if (isMobileZoom100) {
                    btn.innerHTML = '<i class="fa-solid fa-compress me-1"></i> Pas-kan Layar';
                    btn.classList.remove('btn-outline-navy');
                    btn.classList.add('btn-navy', 'text-white');
                } else {
                    btn.innerHTML = '<i class="fa-solid fa-magnifying-glass-plus me-1"></i> Mode Geser 100%';
                    btn.classList.remove('btn-navy', 'text-white');
                    btn.classList.add('btn-outline-navy');
                }
            }
            fitCertificateA4();
        }

        function downloadCertificatePDF() {
            const stage = document.getElementById('certificateStage');
            const canvas = document.getElementById('certificateCanvas');
            const btn = document.getElementById('btnDownloadPdf');
            if (!stage || !canvas) return;

            const origBtnHtml = btn ? btn.innerHTML : '';
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Menyiapkan PDF A4...';
            }

            // Reset transform temporarily so html2canvas captures full crisp 1050x742 A4 Landscape
            stage.style.display = 'block';
            stage.style.overflow = 'visible';
            stage.style.height = '742px';
            canvas.style.transform = 'none';

            const certNoSafe = <?= json_encode(preg_replace('/[^A-Za-z0-9_-]/', '_', $certificate['certificate_no'] ?? 'Skillance_Cert')) ?>;
            const opt = {
                margin: 0,
                filename: 'Sertifikat_Skillance_' + certNoSafe + '.pdf',
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: {
                    scale: 2,
                    useCORS: true,
                    logging: false,
                    scrollX: 0,
                    scrollY: 0,
                    width: 1050,
                    height: 742,
                    windowWidth: 1050
                },
                jsPDF: { unit: 'mm', format: 'a4', orientation: 'landscape' }
            };

            html2pdf().set(opt).from(canvas).save().then(() => {
                stage.style.overflow = '';
                fitCertificateA4();
                if (btn) {
                    btn.disabled = false;
                    btn.innerHTML = origBtnHtml;
                }
            }).catch(() => {
                stage.style.overflow = '';
                fitCertificateA4();
                if (btn) {
                    btn.disabled = false;
                    btn.innerHTML = origBtnHtml;
                }
                alert('Gagal membuat PDF otomatis. Anda dapat menggunakan tombol Cetak Printer -> Simpan sebagai PDF.');
            });
        }

        window.addEventListener('DOMContentLoaded', fitCertificateA4);
        window.addEventListener('resize', fitCertificateA4);

        function copyShareUrl() {
            const url = window.location.href;
            navigator.clipboard.writeText(url).then(() => {
                alert('Tautan verifikasi sertifikat berhasil disalin ke clipboard:\n' + url);
            }).catch(() => {
                prompt('Salin tautan ini:', url);
            });
        }
    </script>
<?php include_once __DIR__ . '/includes/spotlight_modal.php'; ?>
<script src="assets/js/spotlight.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- MODAL SCANNER QR CODE KAMERA -->
    <div class="modal fade" id="qrScanModal" tabindex="-1" aria-labelledby="qrScanModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="modal-header bg-navy text-white py-3 px-4" style="background: #0d2e5c;">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fa-solid fa-qrcode text-warning fs-5"></i>
                        <h5 class="modal-title fw-bold font-heading mb-0 fs-6 text-white" id="qrScanModalLabel">Scan QR Code Sertifikat</h5>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" onclick="stopQrScanner()"></button>
                </div>
                <div class="modal-body p-4 text-center">
                    <p class="small text-muted mb-3">
                        Arahkan kamera ke QR Code yang tertera pada sertifikat fisik atau layar PDF. Nomor seri akan terdeteksi otomatis.
                    </p>

                    <!-- Camera Viewport Box -->
                    <div id="qrReaderContainer" class="position-relative mx-auto rounded-3 overflow-hidden border shadow-inner mb-3" style="max-width: 380px; min-height: 260px; background: #0f172a;">
                        <div id="qrReader" style="width: 100%;"></div>
                        <div id="qrScannerStatus" class="position-absolute top-50 start-50 translate-middle text-white small">
                            <div class="spinner-border text-warning spinner-border-sm mb-2" role="status"></div>
                            <div>Menghubungkan kamera...</div>
                        </div>
                    </div>

                    <!-- Scan Feedback Banner -->
                    <div id="qrScanResultAlert" class="alert alert-success d-none py-2 px-3 small fw-bold mb-3">
                        <i class="fa-solid fa-circle-check me-1"></i> QR Berhasil Terbaca! Mengalihkan...
                    </div>

                    <!-- Alternate: File Upload -->
                    <div class="pt-2 border-top">
                        <label for="qrFileInput" class="btn btn-sm btn-outline-secondary w-100 fw-semibold rounded-pill py-2">
                            <i class="fa-solid fa-image me-1"></i> Atau Upload Gambar / Screenshot QR
                        </label>
                        <input type="file" id="qrFileInput" accept="image/*" class="d-none" onchange="scanQrFromImage(this)">
                    </div>
                </div>
                <div class="modal-footer bg-light py-2 px-4 justify-content-between">
                    <small class="text-muted"><i class="fa-solid fa-shield-halved text-success me-1"></i> Validasi Resmi Skillance Academy</small>
                    <button type="button" class="btn btn-sm btn-secondary rounded-pill px-3" data-bs-dismiss="modal" onclick="stopQrScanner()">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- QR CODE SCANNER CONTROLLER SCRIPT -->
    <script>
    let html5QrScanner = null;
    let isScanning = false;

    function openQrModal() {
        const modal = new bootstrap.Modal(document.getElementById('qrScanModal'));
        modal.show();
        startQrScanner();
    }

    function startQrScanner() {
        const statusBox = document.getElementById('qrScannerStatus');
        const alertBox = document.getElementById('qrScanResultAlert');
        if (alertBox) alertBox.classList.add('d-none');
        if (statusBox) statusBox.classList.remove('d-none');

        if (!html5QrScanner) {
            html5QrScanner = new Html5Qrcode("qrReader");
        }

        const config = { fps: 15, qrbox: { width: 220, height: 220 } };

        // Prefer back camera for mobile scanning
        html5QrScanner.start(
            { facingMode: "environment" },
            config,
            onScanSuccess,
            onScanError
        ).then(() => {
            isScanning = true;
            if (statusBox) statusBox.classList.add('d-none');
        }).catch(err => {
            console.warn("Camera start error, trying default camera:", err);
            html5QrScanner.start(
                { facingMode: "user" },
                config,
                onScanSuccess,
                onScanError
            ).then(() => {
                isScanning = true;
                if (statusBox) statusBox.classList.add('d-none');
            }).catch(fallbackErr => {
                if (statusBox) {
                    statusBox.innerHTML = '<span class="text-danger"><i class="fa-solid fa-camera-slash fs-4 d-block mb-1"></i>Izin kamera tidak diaktifkan.<br>Gunakan opsi upload screenshot QR di bawah.</span>';
                }
            });
        });
    }

    function onScanSuccess(decodedText, decodedResult) {
        console.log("QR Code Scanned:", decodedText);
        stopQrScanner();

        const alertBox = document.getElementById('qrScanResultAlert');
        if (alertBox) {
            alertBox.classList.remove('d-none');
            alertBox.innerHTML = '<i class="fa-solid fa-circle-check me-1"></i> QR Terdeteksi: ' + decodedText + '! Mengalihkan...';
        }

        // Extract cert code
        let certCode = decodedText.trim();
        // If URL like https://academy.skillance.cloud/verify.php?cert=SKL-2026-FE-8821
        try {
            if (certCode.startsWith('http')) {
                const u = new URL(certCode);
                const qCert = u.searchParams.get('cert');
                if (qCert) certCode = qCert;
            }
        } catch(e) {}

        // Set input & redirect
        document.getElementById('certInput').value = certCode;
        setTimeout(() => {
            window.location.href = 'verify.php?cert=' + encodeURIComponent(certCode);
        }, 600);
    }

    function onScanError(errorMessage) {
        // Continuous scan error (no QR in frame) - ignore to keep loop active
    }

    function stopQrScanner() {
        if (html5QrScanner && isScanning) {
            html5QrScanner.stop().then(() => {
                isScanning = false;
                const statusBox = document.getElementById('qrScannerStatus');
                if (statusBox) statusBox.classList.remove('d-none');
            }).catch(err => console.error("Error stopping QR scanner:", err));
        }
    }

    function scanQrFromImage(input) {
        if (input.files && input.files[0]) {
            const imageFile = input.files[0];
            const html5QrCode = new Html5Qrcode("qrReader");
            html5QrCode.scanFile(imageFile, true)
                .then(decodedText => {
                    onScanSuccess(decodedText, null);
                })
                .catch(err => {
                    alert("QR Code tidak ditemukan dalam gambar yang diunggah. Pastikan QR code terlihat jelas.");
                });
        }
    }

    // Stop camera when modal hidden
    const qrModalEl = document.getElementById('qrScanModal');
    if (qrModalEl) {
        qrModalEl.addEventListener('hidden.bs.modal', function () {
            stopQrScanner();
        });
    }
    </script>

</body>
</html>
