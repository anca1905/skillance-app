<?php
session_start();
require_once __DIR__ . '/tutorials_data.php';

$userId = $_SESSION['user_id'] ?? null;
$userName = $_SESSION['user_name'] ?? 'Tamu Mahasiswa';
$userEmail = $_SESSION['user_email'] ?? '';
$userType = $_SESSION['user_type'] ?? 'student';
$avatarUrl = $_SESSION['user_photo'] ?? ('https://ui-avatars.com/api/?name=' . urlencode($userName) . '&background=0d2e5c&color=fff');
$isLoggedIn = !empty($userId);

// Get initial active path from query string or default to 'frontend'
$validPaths = ['frontend', 'backend', 'fullstack', 'python', 'java', 'cpp', 'mobile', 'uiux', 'qa', 'git', 'laravel', 'devops', 'data_analytics', 'ai_engineering', 'cybersecurity'];
$activePath = $_GET['path'] ?? 'frontend';
if (!in_array($activePath, $validPaths)) {
    $activePath = 'frontend';
}

// Master SEO Configuration
$seoTitle = 'Roadmap Belajar Koding & Jalur Karir Developer 2026 - Skillance Academy';
$seoDesc = 'Alur dan panduan kurikulum belajar (learning path) terstruktur dari pemula hingga siap kerja: Frontend, Backend, Fullstack, Mobile App Flutter, Python, dan UI/UX Design.';
$seoKeywords = 'roadmap belajar koding, roadmap web developer, belajar frontend, belajar backend, fullstack developer indonesia, roadmap flutter, skillance academy';
$seoOgImage = 'https://academy.skillance.cloud/assets/img/og-roadmap.png';
$seoCanonical = 'https://academy.skillance.cloud/roadmap.php';
$seoType = 'website';
$seoBreadcrumbs = [
    ['name' => 'Beranda', 'url' => 'https://academy.skillance.cloud/index.php'],
    ['name' => 'Roadmap Belajar', 'url' => 'https://academy.skillance.cloud/roadmap.php']
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- MASTER ENTERPRISE SEO & OPEN GRAPH -->
    <?php include __DIR__ . '/includes/seo_meta.php'; ?>
    
    <!-- Google Fonts & Bootstrap 5 -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Fira+Code:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --navy: #0d2e5c;
            --navy-dark: #071a35;
            --gold: #fca311;
            --w3-green: #04AA6D;
            --w3-green-hover: #038d5a;
            --cyan-accent: #00758f;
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
            background-color: rgba(255, 255, 255, 0.12);
        }

        /* Hero Section */
        .roadmap-hero {
            background: linear-gradient(135deg, #071a35 0%, #0d2e5c 60%, #00758f 100%);
            color: white;
            padding: 60px 0 50px;
            position: relative;
            overflow: hidden;
        }
        .roadmap-hero::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: radial-gradient(circle at 80% 20%, rgba(252, 163, 17, 0.15) 0%, transparent 60%);
            pointer-events: none;
        }

        /* Path Switcher Tabs (Always Single Row with Horizontal Scroll) */
        .path-nav-container {
            background: #ffffff;
            border-radius: 16px;
            padding: 8px 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.06);
            border: 1px solid #e2e8f0;
            margin-top: -30px;
            position: relative;
            z-index: 10;
            display: flex !important;
            flex-wrap: nowrap !important;
            overflow-x: auto !important;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: thin;
            scrollbar-color: #cbd5e1 transparent;
            gap: 10px !important;
        }
        .path-nav-container::-webkit-scrollbar {
            height: 6px;
        }
        .path-nav-container::-webkit-scrollbar-track {
            background: transparent;
        }
        .path-nav-container::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 6px;
        }
        .path-nav-container::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        .path-tab-btn {
            border: none;
            background: transparent;
            padding: 10px 18px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 0.9rem;
            color: #475569;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 10px;
            flex: 0 0 auto !important;
            white-space: nowrap;
            justify-content: center;
            cursor: pointer;
        }
        .path-tab-btn:hover {
            color: var(--navy);
            background-color: #f1f5f9;
        }
        .path-tab-btn.active {
            background: var(--navy);
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(13, 46, 92, 0.25);
        }
        .path-tab-btn.active .path-icon {
            color: var(--gold);
        }
        .path-tab-btn.active small {
            color: #cbd5e1 !important;
        }

        /* Progress Card */
        .progress-box {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 20px 24px;
            margin-bottom: 30px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }

        /* Timeline Step Cards */
        .timeline-container {
            position: relative;
            padding-left: 50px;
        }
        .timeline-container::before {
            content: '';
            position: absolute;
            left: 20px;
            top: 15px;
            bottom: 30px;
            width: 4px;
            background: linear-gradient(180deg, #04AA6D 0%, #00758f 50%, #cbd5e1 100%);
            border-radius: 4px;
        }

        .timeline-step {
            position: relative;
            margin-bottom: 35px;
        }
        .timeline-node {
            position: absolute;
            left: -50px;
            top: 20px;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: #ffffff;
            border: 4px solid #04AA6D;
            color: var(--navy);
            font-weight: 800;
            font-size: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 0 0 6px rgba(4, 170, 109, 0.15);
            z-index: 2;
        }
        .timeline-step.completed .timeline-node {
            background: #04AA6D;
            color: #ffffff;
            border-color: #04AA6D;
        }

        .step-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 24px 28px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.04);
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        }
        .step-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(0,0,0,0.07);
            border-color: #cbd5e1;
        }

        .step-badge {
            font-size: 0.75rem;
            font-weight: 700;
            padding: 5px 12px;
            border-radius: 20px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .skill-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 8px 12px;
            border-radius: 8px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            margin-bottom: 8px;
            font-size: 0.88rem;
            line-height: 1.5;
            transition: background 0.15s;
        }
        .skill-item:hover {
            background: #f1f5f9;
        }
        .skill-checkbox {
            margin-top: 3px;
            width: 17px;
            height: 17px;
            cursor: pointer;
            accent-color: #04AA6D;
        }

        /* Action Buttons */
        .btn-course-action {
            background-color: var(--w3-green);
            color: #ffffff;
            font-weight: 700;
            font-size: 0.85rem;
            padding: 8px 18px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
            border: none;
        }
        .btn-course-action:hover {
            background-color: var(--w3-green-hover);
            color: #ffffff;
            transform: translateY(-1px);
        }

        .project-highlight {
            background: #fffdf5;
            border: 1px solid #fde68a;
            border-radius: 10px;
            padding: 14px 18px;
            margin-top: 15px;
        }


        /* Mobile & Touch Ergonomics */
        .course-subnav {
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
        }
        .course-subnav::-webkit-scrollbar {
            display: none;
        }

        @media (max-width: 991px) {
            .path-nav-container {
                flex-wrap: nowrap !important;
                overflow-x: auto !important;
                -webkit-overflow-scrolling: touch;
                scrollbar-width: none;
                padding: 8px 10px;
                margin-top: -20px;
                border-radius: 14px;
                gap: 8px !important;
            }
            .path-nav-container::-webkit-scrollbar {
                display: none;
            }
            .path-tab-btn {
                flex: 0 0 auto !important;
                white-space: nowrap;
                padding: 10px 16px;
                font-size: 0.85rem;
                border-radius: 10px;
            }
        }

        @media (max-width: 768px) {
            .roadmap-hero {
                padding: 40px 0 50px !important;
            }
            .roadmap-hero h1 {
                font-size: 1.65rem !important;
                line-height: 1.3;
            }
            .roadmap-hero p.lead {
                font-size: 0.95rem !important;
            }
            .timeline-container {
                padding-left: 36px;
            }
            .timeline-container::before {
                left: 14px;
                top: 10px;
                width: 3px;
            }
            .timeline-node {
                left: -36px;
                top: 14px;
                width: 32px;
                height: 32px;
                font-size: 0.82rem;
                border-width: 3px;
                box-shadow: 0 0 0 4px rgba(4, 170, 109, 0.15);
            }
            .step-card {
                padding: 16px 14px;
                border-radius: 12px;
            }
            .step-card h3 {
                font-size: 1.15rem;
            }
            .step-badge {
                font-size: 0.68rem;
                padding: 3px 8px;
            }
            .skill-item {
                font-size: 0.82rem;
                padding: 7px 10px;
                gap: 8px;
            }
            .skill-checkbox {
                width: 16px;
                height: 16px;
                margin-top: 2px;
            }
            .btn-course-action {
                width: 100%;
                justify-content: center;
                margin-top: 10px;
                padding: 10px 16px;
            }
            .progress-box {
                padding: 16px 14px;
                border-radius: 12px;
            }
            .project-highlight {
                padding: 12px 14px;
            }
        }

        @media (max-width: 576px) {
            .academy-navbar {
                padding-top: 10px !important;
                padding-bottom: 10px !important;
            }
            .navbar-brand span {
                font-size: 1.05rem !important;
            }
            .navbar-brand small {
                display: none !important;
            }
            .top-hub-bar {
                font-size: 0.72rem;
            }
            .roadmap-hero .badge {
                font-size: 0.75rem;
            }
        }

        @media print {
            .academy-navbar, .top-hub-bar, .course-subnav, .path-nav-container, .btn-print-hide {
                display: none !important;
            }
            .roadmap-hero {
                background: none !important;
                color: black !important;
                padding: 10px 0 !important;
            }
            .timeline-container::before {
                background: #000 !important;
            }
            .step-card {
                box-shadow: none !important;
                border: 1px solid #ccc !important;
                page-break-inside: avoid;
            }
        }
    </style>
</head>
<body>

    <?php
    $activeNav = 'roadmap';
    $showSubnav = true;
    include __DIR__ . '/includes/navbar.php';
    ?>

    <!-- HERO HEADER -->
    <section class="roadmap-hero">
        <div class="container text-center">
            <span class="badge bg-white bg-opacity-10 text-gold px-3 py-2 rounded-pill fw-bold mb-3 border border-warning border-opacity-25">
                <i class="fa-solid fa-compass me-1"></i> Panduan Alur Belajar Terstruktur (Learning Path)
            </span>
            <h1 class="display-5 fw-bold font-heading mb-3 text-white">Roadmap Karier & Keahlian Digital</h1>
            <p class="lead mx-auto mb-4" style="max-width: 760px; color: #cbd5e1; line-height: 1.8; font-size: 1.05rem;">
                Jangan bingung harus mulai belajar dari mana! Ikuti kurikulum bertahap resmi dari <strong>Skillance Academy</strong> yang telah disusun sistematis dari tingkat pemula, menengah, hingga mahir dan siap terjun ke industri.
            </p>
            <div class="d-flex justify-content-center gap-2">
                <button onclick="window.print()" class="btn btn-sm btn-outline-light rounded-pill px-3 py-2 fw-semibold btn-print-hide">
                    <i class="fa-solid fa-print me-1"></i> Cetak / Simpan PDF
                </button>
                <button onclick="resetChecklist()" class="btn btn-sm btn-outline-warning rounded-pill px-3 py-2 fw-semibold btn-print-hide">
                    <i class="fa-solid fa-rotate-left me-1"></i> Reset Progress
                </button>
            </div>
        </div>
    </section>

    <!-- MAIN ROADMAP CONTAINER -->
    <main class="container py-4">
        
        <!-- PATH SWITCHER TABS -->
        <div class="path-nav-container d-flex flex-nowrap gap-2 mb-4">
            <button class="path-tab-btn <?= ($activePath === 'frontend') ? 'active' : '' ?>" onclick="switchPath('frontend')">
                <i class="fa-brands fa-html5 fs-5 path-icon text-warning"></i>
                <div class="text-start">
                    <div class="fw-bold" style="font-size: 0.95rem;">Frontend Developer</div>
                    <small class="d-none d-md-block opacity-75" style="font-size: 0.75rem;">HTML, CSS, JS, jQuery</small>
                </div>
            </button>
            <button class="path-tab-btn <?= ($activePath === 'backend') ? 'active' : '' ?>" onclick="switchPath('backend')">
                <i class="fa-solid fa-server fs-5 path-icon text-info"></i>
                <div class="text-start">
                    <div class="fw-bold" style="font-size: 0.95rem;">Backend Developer</div>
                    <small class="d-none d-md-block opacity-75" style="font-size: 0.75rem;">PHP, SQL, Database, API</small>
                </div>
            </button>
            <button class="path-tab-btn <?= ($activePath === 'fullstack') ? 'active' : '' ?>" onclick="switchPath('fullstack')">
                <i class="fa-solid fa-layer-group fs-5 path-icon text-primary"></i>
                <div class="text-start">
                    <div class="fw-bold" style="font-size: 0.95rem;">Fullstack Developer</div>
                    <small class="d-none d-md-block opacity-75" style="font-size: 0.75rem;">End-to-End Web App</small>
                </div>
            </button>
            <button class="path-tab-btn <?= ($activePath === 'python') ? 'active' : '' ?>" onclick="switchPath('python')">
                <i class="fa-brands fa-python fs-5 path-icon text-warning"></i>
                <div class="text-start">
                    <div class="fw-bold" style="font-size: 0.95rem;">Python & AI Developer</div>
                    <small class="d-none d-md-block opacity-75" style="font-size: 0.75rem;">Python, Data, ML & AI</small>
                </div>
            </button>
            <button class="path-tab-btn <?= ($activePath === 'java') ? 'active' : '' ?>" onclick="switchPath('java')">
                <i class="fa-brands fa-java fs-5 path-icon text-danger"></i>
                <div class="text-start">
                    <div class="fw-bold" style="font-size: 0.95rem;">Java Enterprise Developer</div>
                    <small class="d-none d-md-block opacity-75" style="font-size: 0.75rem;">Java 21, OOP, Spring Boot</small>
                </div>
            </button>
            <button class="path-tab-btn <?= ($activePath === 'cpp') ? 'active' : '' ?>" onclick="switchPath('cpp')">
                <i class="fa-solid fa-code fs-5 path-icon text-info"></i>
                <div class="text-start">
                    <div class="fw-bold" style="font-size: 0.95rem;">C++ Systems & Game Dev</div>
                    <small class="d-none d-md-block opacity-75" style="font-size: 0.75rem;">C++20, STL, Pointers, Unreal Engine</small>
                </div>
            </button>
            <button class="path-tab-btn <?= ($activePath === 'mobile') ? 'active' : '' ?>" onclick="switchPath('mobile')">
                <i class="fa-solid fa-mobile-screen-button fs-5 path-icon text-success"></i>
                <div class="text-start">
                    <div class="fw-bold" style="font-size: 0.95rem;">Mobile Developer</div>
                    <small class="d-none d-md-block opacity-75" style="font-size: 0.75rem;">Flutter & Dart Cross-Platform</small>
                </div>
            </button>
            <button class="path-tab-btn <?= ($activePath === 'uiux') ? 'active' : '' ?>" onclick="switchPath('uiux')">
                <i class="fa-solid fa-bezier-curve fs-5 path-icon text-danger"></i>
                <div class="text-start">
                    <div class="fw-bold" style="font-size: 0.95rem;">UI/UX Designer</div>
                    <small class="d-none d-md-block opacity-75" style="font-size: 0.75rem;">Figma, Wireframing, UX</small>
                </div>
            </button>
            <button class="path-tab-btn <?= ($activePath === 'qa') ? 'active' : '' ?>" onclick="switchPath('qa')">
                <i class="fa-solid fa-vial-circle-check fs-5 path-icon text-success"></i>
                <div class="text-start">
                    <div class="fw-bold" style="font-size: 0.95rem;">QA &amp; Test Engineer</div>
                    <small class="d-none d-md-block opacity-75" style="font-size: 0.75rem;">Manual, API, Playwright</small>
                </div>
            </button>
            <button class="path-tab-btn <?= ($activePath === 'git') ? 'active' : '' ?>" onclick="switchPath('git')">
                <i class="fa-brands fa-git-alt fs-5 path-icon text-warning"></i>
                <div class="text-start">
                    <div class="fw-bold" style="font-size: 0.95rem;">Git &amp; GitHub</div>
                    <small class="d-none d-md-block opacity-75" style="font-size: 0.75rem;">Branch, Conflict, PR</small>
                </div>
            </button>
            <button class="path-tab-btn <?= ($activePath === 'laravel') ? 'active' : '' ?>" onclick="switchPath('laravel')">
                <i class="fa-brands fa-laravel fs-5 path-icon text-danger"></i>
                <div class="text-start">
                    <div class="fw-bold" style="font-size: 0.95rem;">Laravel &amp; Express API</div>
                    <small class="d-none d-md-block opacity-75" style="font-size: 0.75rem;">MVC, Sanctum, REST API</small>
                </div>
            </button>
            <button class="path-tab-btn <?= ($activePath === 'devops') ? 'active' : '' ?>" onclick="switchPath('devops')">
                <i class="fa-solid fa-server fs-5 path-icon text-info"></i>
                <div class="text-start">
                    <div class="fw-bold" style="font-size: 0.95rem;">DevOps &amp; VPS</div>
                    <small class="d-none d-md-block opacity-75" style="font-size: 0.75rem;">Linux, Docker, Nginx SSL</small>
                </div>
            </button>
            <button class="path-tab-btn <?= ($activePath === 'data_analytics') ? 'active' : '' ?>" onclick="switchPath('data_analytics')">
                <i class="fa-solid fa-chart-line fs-5 path-icon text-success"></i>
                <div class="text-start">
                    <div class="fw-bold" style="font-size: 0.95rem;">Data Analytics &amp; BI</div>
                    <small class="d-none d-md-block opacity-75" style="font-size: 0.75rem;">Excel, SQL, Pandas, Looker</small>
                </div>
            </button>
            <button class="path-tab-btn <?= ($activePath === 'ai_engineering') ? 'active' : '' ?>" onclick="switchPath('ai_engineering')">
                <i class="fa-solid fa-robot fs-5 path-icon text-primary"></i>
                <div class="text-start">
                    <div class="fw-bold" style="font-size: 0.95rem;">AI Engineering</div>
                    <small class="d-none d-md-block opacity-75" style="font-size: 0.75rem;">LLM API, RAG, Agents</small>
                </div>
            </button>
            <button class="path-tab-btn <?= ($activePath === 'cybersecurity') ? 'active' : '' ?>" onclick="switchPath('cybersecurity')">
                <i class="fa-solid fa-shield-halved fs-5 path-icon text-danger"></i>
                <div class="text-start">
                    <div class="fw-bold" style="font-size: 0.95rem;">Cybersecurity OWASP</div>
                    <small class="d-none d-md-block opacity-75" style="font-size: 0.75rem;">SQLi, XSS, Auth, Hardening</small>
                </div>
            </button>
        </div>

        <!-- PROGRESS BAR SUMMARY -->
        <div class="progress-box">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-2">
                <div>
                    <h5 class="fw-bold text-navy mb-1" id="pathTitle">Jalur Frontend Web Developer</h5>
                    <p class="text-muted small mb-0" id="pathDescription">Menguasai pembangunan antarmuka web interaktif yang modern, estetik, dan responsif.</p>
                </div>
                <div class="text-end mt-2 mt-md-0">
                    <span class="fs-4 fw-bold text-navy" id="progressPercentage">0%</span>
                    <small class="d-block text-muted" id="progressCount">0 dari 0 materi terselesaikan</small>
                </div>
            </div>
            <div class="progress" style="height: 10px; background-color: #e2e8f0; border-radius: 99px;">
                <div class="progress-bar" id="progressBarFill" role="progressbar" style="width: 0%; background: linear-gradient(90deg, #04AA6D, #00758f); border-radius: 99px;"></div>
            </div>
        </div>

        <!-- PATH 1: FRONTEND DEVELOPER -->
        <section id="path-frontend" class="roadmap-path-section" style="<?= ($activePath === 'frontend') ? '' : 'display:none;' ?>">
            <div class="timeline-container">

                <!-- Step 1: HTML5 -->
                <div class="timeline-step">
                    <div class="timeline-node">1</div>
                    <div class="step-card">
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                            <div>
                                <span class="step-badge bg-warning-subtle text-warning-emphasis me-2">Tahap 1: Fondasi</span>
                                <span class="text-muted small"><i class="fa-regular fa-clock me-1"></i> Estimasi: 2 Minggu</span>
                            </div>
                            <a href="learn.php?c=html" class="btn-course-action">
                                <i class="fa-brands fa-html5"></i> Buka Materi HTML (90 Topik) &raquo;
                            </a>
                        </div>
                        <h4 class="fw-bold text-navy mb-2">HTML5: Struktur & Semantik Dokumen Web</h4>
                        <p class="text-muted small mb-3">
                            Fondasi mutlak setiap halaman web. Anda akan mempelajari bagaimana menyusun kerangka dokumen yang bersih, mudah diindeks mesin pencari (SEO), dan ramah aksesibilitas.
                        </p>
                        <h6 class="fw-bold text-navy small mb-2"><i class="fa-solid fa-list-check me-1 text-primary"></i> Target Kompetensi & Checklist:</h6>
                        <div class="row g-2">
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="fe_html_elements">
                                    <span>Elemen dasar: tag heading, paragraf, list, link, tabel, dan gambar</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="fe_html_forms">
                                    <span>Pembuatan form interaktif: input, validation, radio, checkbox, select</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="fe_html_semantic">
                                    <span>Tag semantik modern: <code>&lt;header&gt;</code>, <code>&lt;nav&gt;</code>, <code>&lt;main&gt;</code>, <code>&lt;article&gt;</code>, <code>&lt;footer&gt;</code></span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="fe_html_multimedia">
                                    <span>Integrasi multimedia audio, video, dan canvas grafis</span>
                                </label>
                            </div>
                        </div>
                        <div class="project-highlight">
                            <small class="fw-bold text-warning-emphasis d-block mb-1"><i class="fa-solid fa-diagram-project me-1"></i> Proyek Praktik Milestone:</small>
                            <span class="small text-secondary">Membangun halaman portofolio biodata pribadi semantik lengkap dengan tabel riwayat dan form kontak.</span>
                        </div>
                    </div>
                </div>

                <!-- Step 2: CSS3 -->
                <div class="timeline-step">
                    <div class="timeline-node">2</div>
                    <div class="step-card">
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                            <div>
                                <span class="step-badge bg-info-subtle text-info-emphasis me-2">Tahap 2: Tampilan & Layout</span>
                                <span class="text-muted small"><i class="fa-regular fa-clock me-1"></i> Estimasi: 3 Minggu</span>
                            </div>
                            <a href="learn.php?c=css" class="btn-course-action">
                                <i class="fa-brands fa-css3-alt"></i> Buka Materi CSS (125 Topik) &raquo;
                            </a>
                        </div>
                        <h4 class="fw-bold text-navy mb-2">CSS3: Tata Letak Modern & Desain Responsif</h4>
                        <p class="text-muted small mb-3">
                            Mengubah kerangka mentah HTML menjadi antarmuka yang memukau secara visual, rapi di berbagai ukuran layar (mobile, tablet, desktop), serta kaya animasi halus.
                        </p>
                        <h6 class="fw-bold text-navy small mb-2"><i class="fa-solid fa-list-check me-1 text-primary"></i> Target Kompetensi & Checklist:</h6>
                        <div class="row g-2">
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="fe_css_boxmodel">
                                    <span>CSS Box Model: margin, padding, border, box-sizing, and outline</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="fe_css_flexbox">
                                    <span>CSS Flexbox: justify-content, align-items, flex-direction, gap</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="fe_css_grid">
                                    <span>CSS Grid 2D: grid-template-columns, grid-areas, responsive autofill</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="fe_css_responsive">
                                    <span>Media Queries & Desain Mobile-First (@media screen)</span>
                                </label>
                            </div>
                        </div>
                        <div class="project-highlight">
                            <small class="fw-bold text-warning-emphasis d-block mb-1"><i class="fa-solid fa-diagram-project me-1"></i> Proyek Praktik Milestone:</small>
                            <span class="small text-secondary">Membangun landing page bisnis responsif yang otomatis menyesuaikan tata letak pada layar HP dan laptop.</span>
                        </div>
                    </div>
                </div>

                <!-- Step 3: JavaScript -->
                <div class="timeline-step">
                    <div class="timeline-node">3</div>
                    <div class="step-card">
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                            <div>
                                <span class="step-badge bg-warning-subtle text-warning-emphasis me-2">Tahap 3: Logika Interaktivitas</span>
                                <span class="text-muted small"><i class="fa-regular fa-clock me-1"></i> Estimasi: 4 Minggu</span>
                            </div>
                            <a href="learn.php?c=javascript" class="btn-course-action">
                                <i class="fa-brands fa-js"></i> Buka Materi JS (49 Topik) &raquo;
                            </a>
                        </div>
                        <h4 class="fw-bold text-navy mb-2">JavaScript ES6+: Logika Pemrograman & DOM</h4>
                        <p class="text-muted small mb-3">
                            Memberikan nyawa dan kecerdasan interaksi pada website. Menangani kalkulasi, reaksi klik pengguna, validasi dinamis, dan manipulasi elemen Model Objek Dokumen (DOM).
                        </p>
                        <h6 class="fw-bold text-navy small mb-2"><i class="fa-solid fa-list-check me-1 text-primary"></i> Target Kompetensi & Checklist:</h6>
                        <div class="row g-2">
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="fe_js_fundamentals">
                                    <span>Variabel (let/const), Tipe Data, Operator, Kondisi if/switch, Looping</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="fe_js_functions">
                                    <span>Fungsi & Arrow Function, Parameter, Return Value, Scope</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="fe_js_dom">
                                    <span>Manipulasi DOM: <code>querySelector</code>, <code>addEventListener</code>, innerHTML</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="fe_js_async">
                                    <span>Asinkron & API: JSON, Fetch API, Async/Await, Promise handling</span>
                                </label>
                            </div>
                        </div>
                        <div class="project-highlight">
                            <small class="fw-bold text-warning-emphasis d-block mb-1"><i class="fa-solid fa-diagram-project me-1"></i> Proyek Praktik Milestone:</small>
                            <span class="small text-secondary">Aplikasi To-Do List interaktif dengan filter status dan penyimpanan lokal di browser (LocalStorage).</span>
                        </div>
                    </div>
                </div>

                <!-- Step 4: jQuery -->
                <div class="timeline-step">
                    <div class="timeline-node">4</div>
                    <div class="step-card">
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                            <div>
                                <span class="step-badge bg-primary-subtle text-primary-emphasis me-2">Tahap 4: Efisiensi DOM</span>
                                <span class="text-muted small"><i class="fa-regular fa-clock me-1"></i> Estimasi: 1-2 Minggu</span>
                            </div>
                            <a href="learn.php?c=jquery" class="btn-course-action">
                                <i class="fa-solid fa-bolt"></i> Buka Materi jQuery (46 Topik) &raquo;
                            </a>
                        </div>
                        <h4 class="fw-bold text-navy mb-2">jQuery: Animasi Cepat & Manajemen Event</h4>
                        <p class="text-muted small mb-3">
                            Mempersingkat puluhan baris kode JavaScript menjadi 1 baris ekspresif. Sangat krusial untuk membuat efek slider, modal dialog, accordion, dan AJAX server cepat.
                        </p>
                        <h6 class="fw-bold text-navy small mb-2"><i class="fa-solid fa-list-check me-1 text-primary"></i> Target Kompetensi & Checklist:</h6>
                        <div class="row g-2">
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="fe_jq_selectors">
                                    <span>Sintaks <code>$('selector').action()</code> dan event ready</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="fe_jq_effects">
                                    <span>Efek transisi bawaan: hide/show, slideDown, fadeIn, animate, chaining</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="fe_jq_traversing">
                                    <span>DOM Traversing: parent, children, siblings, filtering eq()</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="fe_jq_ajax">
                                    <span>jQuery AJAX: method <code>load()</code>, <code>$.get()</code>, dan <code>$.post()</code></span>
                                </label>
                            </div>
                        </div>
                        <div class="project-highlight">
                            <small class="fw-bold text-warning-emphasis d-block mb-1"><i class="fa-solid fa-diagram-project me-1"></i> Proyek Praktik Milestone:</small>
                            <span class="small text-secondary">Komponen Dashboard Admin Interaktif: Tab Switcher, Modal Konfirmasi, dan Live Search Filter.</span>
                        </div>
                    </div>
                </div>

                <!-- Step 5: Framework & Tooling -->
                <div class="timeline-step">
                    <div class="timeline-node">5</div>
                    <div class="step-card">
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                            <div>
                                <span class="step-badge bg-success-subtle text-success-emphasis me-2">Tahap 5: Ekosistem Industri</span>
                                <span class="text-muted small"><i class="fa-regular fa-clock me-1"></i> Estimasi: 2 Minggu</span>
                            </div>
                            <span class="badge bg-light text-secondary border px-3 py-2 fw-semibold">Modern Tooling</span>
                        </div>
                        <h4 class="fw-bold text-navy mb-2">CSS Framework, Git & Kolaborasi GitHub</h4>
                        <p class="text-muted small mb-3">
                            Mempersiapkan kode untuk standar industri menggunakan framework CSS Bootstrap 5 / Tailwind CSS, manajemen versi kode dengan Git, dan portofolio live di GitHub.
                        </p>
                        <h6 class="fw-bold text-navy small mb-2"><i class="fa-solid fa-list-check me-1 text-primary"></i> Target Kompetensi & Checklist:</h6>
                        <div class="row g-2">
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="fe_tooling_bootstrap">
                                    <span>Bootstrap 5: Grid 12 kolom, Navbar, Card, Modal, Offcanvas</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="fe_tooling_git">
                                    <span>Git: init, add, commit, branch, merge, push/pull ke GitHub</span>
                                </label>
                            </div>
                        </div>
                        <div class="project-highlight">
                            <small class="fw-bold text-warning-emphasis d-block mb-1"><i class="fa-solid fa-trophy me-1"></i> Portofolio Akhir Frontend:</small>
                            <span class="small text-secondary">Aplikasi Web Katalog Produk Interaktif yang terhubung ke REST API publik dengan live demo di GitHub Pages / Vercel.</span>
                        </div>
                    </div>
                </div>

                <!-- Step 6: Vue.js 3 & SPA -->
                <div class="timeline-step">
                    <div class="timeline-node">6</div>
                    <div class="step-card">
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                            <div>
                                <span class="step-badge bg-success-subtle text-success-emphasis me-2">Tahap 6: Frontend Framework & SPA</span>
                                <span class="text-muted small"><i class="fa-regular fa-clock me-1"></i> Estimasi: 3 Minggu</span>
                            </div>
                            <a href="learn.php?c=vue" class="btn-course-action">
                                <i class="fa-brands fa-vuejs"></i> Buka Materi Vue.js (56 Topik) &raquo;
                            </a>
                        </div>
                        <h4 class="fw-bold text-navy mb-2">Vue.js 3: Reaktivitas, Komponen & Single Page Apps (SPA)</h4>
                        <p class="text-muted small mb-3">
                            Membangun aplikasi web generasi baru berbasis komponen reaktif deklaratif dengan Vue 3, Single File Components (.vue), Composition API, Vite build tool, dan perutean Vue Router.
                        </p>
                        <h6 class="fw-bold text-navy small mb-2"><i class="fa-solid fa-list-check me-1 text-success"></i> Target Kompetensi & Checklist:</h6>
                        <div class="row g-2 mb-3">
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="fe_vue_reactivity">
                                    <span>Reaktivitas: Directives (v-model, v-bind, v-for, v-if), Computed & Watch</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="fe_vue_components">
                                    <span>Komponen Modular: Props, $emit, Named Slots, & Scoped CSS</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="fe_vue_composition">
                                    <span>Vue 3 Composition API: ref(), reactive(), Vite Toolchain, & SFC</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="fe_vue_routing">
                                    <span>Vue Router, Dynamic Navigation, & REST API Data Fetching</span>
                                </label>
                            </div>
                        </div>
                        <div class="project-highlight">
                            <small class="fw-bold text-warning-emphasis d-block mb-1"><i class="fa-solid fa-trophy me-1"></i> Portofolio Mahir Frontend SPA:</small>
                            <span class="small text-secondary">Aplikasi Web Single Page Application (SPA) E-Commerce / Dashboard Interaktif dengan Vue 3, Pinia / Composition State, dan REST API integration.</span>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <!-- PATH 2: BACKEND DEVELOPER -->
        <section id="path-backend" class="roadmap-path-section" style="<?= ($activePath === 'backend') ? '' : 'display:none;' ?>">
            <div class="timeline-container">

                <!-- Step 1: PHP -->
                <div class="timeline-step">
                    <div class="timeline-node">1</div>
                    <div class="step-card">
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                            <div>
                                <span class="step-badge bg-primary-subtle text-primary-emphasis me-2">Tahap 1: Server Logic</span>
                                <span class="text-muted small"><i class="fa-regular fa-clock me-1"></i> Estimasi: 4 Minggu</span>
                            </div>
                            <a href="learn.php?c=php" class="btn-course-action">
                                <i class="fa-brands fa-php"></i> Buka Materi PHP (117 Topik) &raquo;
                            </a>
                        </div>
                        <h4 class="fw-bold text-navy mb-2">PHP 8: Logika Sisi Server & Pemrosesan Formulir</h4>
                        <p class="text-muted small mb-3">
                            Bahasa server paling populer yang menggerakkan lebih dari 75% website di dunia. Memproses data dari pengguna, mengelola sesi login, dan menghasilkan HTML dinamis.
                        </p>
                        <h6 class="fw-bold text-navy small mb-2"><i class="fa-solid fa-list-check me-1 text-primary"></i> Target Kompetensi & Checklist:</h6>
                        <div class="row g-2">
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="be_php_syntax">
                                    <span>Sintaks PHP, Variabel, String manipulation, Tipe Data, Operator</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="be_php_arrays">
                                    <span>Array Terindeks, Array Asosiatif, Multidimensi, dan foreach loop</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="be_php_forms">
                                    <span>Pemrosesan Form: $_GET, $_POST, sanitasi input, validasi email/password</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="be_php_auth">
                                    <span>Autentikasi: $_SESSION, Cookies, password_hash & password_verify</span>
                                </label>
                            </div>
                        </div>
                        <div class="project-highlight">
                            <small class="fw-bold text-warning-emphasis d-block mb-1"><i class="fa-solid fa-diagram-project me-1"></i> Proyek Praktik Milestone:</small>
                            <span class="small text-secondary">Sistem Login & Registrasi Pengguna aman dengan enkripsi password Bcrypt dan proteksi Session.</span>
                        </div>
                    </div>
                </div>

                <!-- Step 2: SQL & MySQL -->
                <div class="timeline-step">
                    <div class="timeline-node">2</div>
                    <div class="step-card">
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                            <div>
                                <span class="step-badge bg-info-subtle text-info-emphasis me-2">Tahap 2: Database Management</span>
                                <span class="text-muted small"><i class="fa-regular fa-clock me-1"></i> Estimasi: 3 Minggu</span>
                            </div>
                            <a href="learn.php?c=sql" class="btn-course-action">
                                <i class="fa-solid fa-database"></i> Buka Materi SQL (82 Topik) &raquo;
                            </a>
                        </div>
                        <h4 class="fw-bold text-navy mb-2">SQL & MySQL: Arsitektur Basis Data Relasional</h4>
                        <p class="text-muted small mb-3">
                            Jantung dari setiap aplikasi yang menyimpan informasi. Mempelajari query data, merancang skema relasi antartabel, dan mengoptimalkan performa indeks.
                        </p>
                        <h6 class="fw-bold text-navy small mb-2"><i class="fa-solid fa-list-check me-1 text-primary"></i> Target Kompetensi & Checklist:</h6>
                        <div class="row g-2">
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="be_sql_crud">
                                    <span>Perintah CRUD Dasar: SELECT, INSERT INTO, UPDATE, DELETE</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="be_sql_clause">
                                    <span>Klausa & Filter: WHERE, ORDER BY, GROUP BY, HAVING, LIMIT</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="be_sql_joins">
                                    <span>Relasi Tabel: INNER JOIN, LEFT JOIN, RIGHT JOIN, Primary & Foreign Key</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="be_sql_pdo">
                                    <span>Koneksi PHP Data Objects (PDO) & Prepared Statements (Cegah SQL Injection)</span>
                                </label>
                            </div>
                        </div>
                        <div class="project-highlight">
                            <small class="fw-bold text-warning-emphasis d-block mb-1"><i class="fa-solid fa-diagram-project me-1"></i> Proyek Praktik Milestone:</small>
                            <span class="small text-secondary">Perancangan Basis Data Toko Online lengkap dengan relasi tabel Pelanggan, Produk, Pesanan, dan Pembayaran.</span>
                        </div>
                    </div>
                </div>

                <!-- Step 3: OOP & Architecture -->
                <div class="timeline-step">
                    <div class="timeline-node">3</div>
                    <div class="step-card">
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                            <div>
                                <span class="step-badge bg-warning-subtle text-warning-emphasis me-2">Tahap 3: Desain Pola & API</span>
                                <span class="text-muted small"><i class="fa-regular fa-clock me-1"></i> Estimasi: 3 Minggu</span>
                            </div>
                            <span class="badge bg-light text-secondary border px-3 py-2 fw-semibold">OOP & REST API</span>
                        </div>
                        <h4 class="fw-bold text-navy mb-2">PHP OOP & Arsitektur RESTful API</h4>
                        <p class="text-muted small mb-3">
                            Menulis kode yang modular dan mudah dirawat dengan Object-Oriented Programming (OOP) serta membangun backend berbasis API JSON untuk dikonsumsi web atau mobile.
                        </p>
                        <h6 class="fw-bold text-navy small mb-2"><i class="fa-solid fa-list-check me-1 text-primary"></i> Target Kompetensi & Checklist:</h6>
                        <div class="row g-2">
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="be_oop_principles">
                                    <span>Konsep OOP: Class, Object, Encapsulation, Inheritance, Polymorphism</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="be_rest_api">
                                    <span>REST API Endpoints: GET, POST, PUT, DELETE dengan format respons JSON</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="be_api_auth">
                                    <span>Token-based Authentication: JWT (JSON Web Token) / API Keys</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="be_security">
                                    <span>Keamanan Backend: CSRF protection, XSS filtering, CORS policy, Rate limiting</span>
                                </label>
                            </div>
                        </div>
                        <div class="project-highlight">
                            <small class="fw-bold text-warning-emphasis d-block mb-1"><i class="fa-solid fa-diagram-project me-1"></i> Proyek Praktik Milestone:</small>
                            <span class="small text-secondary">RESTful API CRUD Manajemen Pengguna dan Produk dengan otentikasi token JWT.</span>
                        </div>
                    </div>
                </div>

                <!-- Step 4: Server Deployment -->
                <div class="timeline-step">
                    <div class="timeline-node">4</div>
                    <div class="step-card">
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                            <div>
                                <span class="step-badge bg-success-subtle text-success-emphasis me-2">Tahap 4: Cloud & Deployment</span>
                                <span class="text-muted small"><i class="fa-regular fa-clock me-1"></i> Estimasi: 2 Minggu</span>
                            </div>
                            <span class="badge bg-light text-secondary border px-3 py-2 fw-semibold">Cloud Production</span>
                        </div>
                        <h4 class="fw-bold text-navy mb-2">Cloud VPS Deployment: Linux, Nginx & SSL</h4>
                        <p class="text-muted small mb-3">
                            Menghubungkan kode lokal Anda ke server produksi publik agar bisa diakses oleh siapa saja di seluruh dunia dengan performa tinggi dan keamanan SSL HTTPS.
                        </p>
                        <h6 class="fw-bold text-navy small mb-2"><i class="fa-solid fa-list-check me-1 text-primary"></i> Target Kompetensi & Checklist:</h6>
                        <div class="row g-2">
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="be_deploy_linux">
                                    <span>Navigasi Terminal Linux Ubuntu/Debian: SSH, user permission, systemctl</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="be_deploy_nginx">
                                    <span>Konfigurasi Web Server Nginx / Apache & FastCGI PHP-FPM</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="be_deploy_ssl">
                                    <span>Pemasangan Domain, DNS Record A/CNAME, & Sertifikat SSL Let's Encrypt</span>
                                </label>
                            </div>
                        </div>
                        <div class="project-highlight">
                            <small class="fw-bold text-warning-emphasis d-block mb-1"><i class="fa-solid fa-trophy me-1"></i> Portofolio Akhir Backend:</small>
                            <span class="small text-secondary">REST API Layanan Microservice E-Commerce yang ter-deploy langsung di Cloud Server VPS ber-domain aktif.</span>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <!-- PATH 3: FULLSTACK DEVELOPER -->
        <section id="path-fullstack" class="roadmap-path-section" style="<?= ($activePath === 'fullstack') ? '' : 'display:none;' ?>">
            <div class="timeline-container">

                <div class="timeline-step">
                    <div class="timeline-node">1</div>
                    <div class="step-card">
                        <span class="step-badge bg-primary-subtle text-primary-emphasis mb-2 d-inline-block">Fase 1: Client Layer</span>
                        <h4 class="fw-bold text-navy mb-2">Penguasaan Frontend Komprehensif</h4>
                        <p class="text-muted small mb-3">Membangun tampilan antarmuka yang responsif dan interaktif dengan HTML5, CSS3, JavaScript ES6+, dan jQuery.</p>
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            <a href="learn.php?c=html" class="btn btn-sm btn-outline-navy rounded-pill px-3"><i class="fa-brands fa-html5 text-warning me-1"></i> HTML (90)</a>
                            <a href="learn.php?c=css" class="btn btn-sm btn-outline-navy rounded-pill px-3"><i class="fa-brands fa-css3-alt text-info me-1"></i> CSS (125)</a>
                            <a href="learn.php?c=javascript" class="btn btn-sm btn-outline-navy rounded-pill px-3"><i class="fa-brands fa-js text-warning me-1"></i> JS (49)</a>
                            <a href="learn.php?c=jquery" class="btn btn-sm btn-outline-navy rounded-pill px-3"><i class="fa-solid fa-bolt text-primary me-1"></i> jQuery (46)</a>
                        </div>
                        <label class="skill-item">
                            <input type="checkbox" class="skill-checkbox" data-skill="fs_frontend_ready">
                            <span>Mampu merancang antarmuka responsif dan menangani event aksi pengguna secara dinamis</span>
                        </label>
                    </div>
                </div>

                <div class="timeline-step">
                    <div class="timeline-node">2</div>
                    <div class="step-card">
                        <span class="step-badge bg-info-subtle text-info-emphasis mb-2 d-inline-block">Fase 2: Server & Data Layer</span>
                        <h4 class="fw-bold text-navy mb-2">Penguasaan Backend & Basis Data</h4>
                        <p class="text-muted small mb-3">Membangun logika bisnis sisi server dengan PHP 8 dan merancang skema relasi basis data menggunakan SQL & MySQL.</p>
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            <a href="learn.php?c=php" class="btn btn-sm btn-outline-navy rounded-pill px-3"><i class="fa-brands fa-php text-primary me-1"></i> PHP (117)</a>
                            <a href="learn.php?c=sql" class="btn btn-sm btn-outline-navy rounded-pill px-3"><i class="fa-solid fa-database text-info me-1"></i> SQL (82)</a>
                        </div>
                        <label class="skill-item">
                            <input type="checkbox" class="skill-checkbox" data-skill="fs_backend_ready">
                            <span>Mampu membuat query SQL relasional dan memproses data dengan PHP PDO berkeamanan tinggi</span>
                        </label>
                    </div>
                </div>

                <div class="timeline-step">
                    <div class="timeline-node">3</div>
                    <div class="step-card">
                        <span class="step-badge bg-success-subtle text-success-emphasis mb-2 d-inline-block">Fase 3: Integrasi End-to-End</span>
                        <h4 class="fw-bold text-navy mb-2">Integrasi AJAX, Arsitektur MVC & Live Deployment</h4>
                        <p class="text-muted small mb-3">Menghubungkan antarmuka klien ke API backend secara mulus menggunakan AJAX/Fetch dan men-deploy aplikasi secara penuh ke VPS Cloud.</p>
                        <div class="project-highlight">
                            <small class="fw-bold text-warning-emphasis d-block mb-1"><i class="fa-solid fa-trophy me-1"></i> Portofolio Akhir Fullstack:</small>
                            <span class="small text-secondary">Aplikasi SaaS Freelance Marketplace Lengkap (seperti Skillance) dengan sistem autentikasi, transaksi saldo, dan posting lowongan kerja secara real-time.</span>
                        </div>
                        <label class="skill-item mt-2">
                            <input type="checkbox" class="skill-checkbox" data-skill="fs_fullstack_project">
                            <span>Berhasil membangun dan meluncurkan proyek web fullstack end-to-end ke internet</span>
                        </label>
                    </div>
                </div>

            </div>
        </section>


        <!-- PATH: PYTHON, DATA SCIENCE & AI DEVELOPER -->
        <section id="path-python" class="roadmap-path-section" style="<?= ($activePath === 'python') ? '' : 'display:none;' ?>">
            <div class="timeline-container">

                <!-- Step 1: Python Core -->
                <div class="timeline-step">
                    <div class="timeline-node">1</div>
                    <div class="step-card">
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                            <div>
                                <span class="step-badge bg-primary-subtle text-primary-emphasis me-2">Tahap 1: Fondasi Bahasa</span>
                                <span class="text-muted small"><i class="fa-regular fa-clock me-1"></i> Estimasi: 3 Minggu</span>
                            </div>
                            <a href="learn.php?c=python" class="btn-course-action">
                                <i class="fa-brands fa-python"></i> Buka Materi Python (166 Topik) &raquo;
                            </a>
                        </div>
                        <h4 class="fw-bold text-navy mb-2">Python 3.12: Sintaks, Kontrol Alur & Struktur Data</h4>
                        <p class="text-muted small mb-3">
                            Mempelajari fondasi bahasa pemrograman terpopuler di dunia. Dari variabel, operator, percabangan if/match, looping, fungsi modular, hingga struktur data built-in (List, Tuple, Set, Dict).
                        </p>
                        <h6 class="fw-bold text-navy small mb-2"><i class="fa-solid fa-list-check me-1 text-primary"></i> Target Kompetensi & Checklist:</h6>
                        <div class="row g-2">
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="py_core_syntax">
                                    <span>Sintaks Indentasi, Variabel, Tipe Data Primitif, Casting, F-Strings</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="py_core_collections">
                                    <span>Koleksi Data: List, Tuple, Set, Dictionary, Slicing & Comprehension</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="py_core_functions">
                                    <span>Fungsi `def`, Parameter Default, `*args`, `**kwargs`, Lambda & Scope</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="py_core_modules">
                                    <span>Modul Standar: `math`, `datetime`, `json`, `re`, `random`, PIP & VirtualEnv</span>
                                </label>
                            </div>
                        </div>
                        <div class="project-highlight">
                            <small class="fw-bold text-warning-emphasis d-block mb-1"><i class="fa-solid fa-diagram-project me-1"></i> Proyek Praktik Milestone:</small>
                            <span class="small text-secondary">Aplikasi Command Line Interface (CLI) Manajemen Kontak & Keuangan Pribadi dengan penyimpanan file JSON.</span>
                        </div>
                    </div>
                </div>

                <!-- Step 2: OOP & File Handling -->
                <div class="timeline-step">
                    <div class="timeline-node">2</div>
                    <div class="step-card">
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                            <div>
                                <span class="step-badge bg-info-subtle text-info-emphasis me-2">Tahap 2: OOP & Files</span>
                                <span class="text-muted small"><i class="fa-regular fa-clock me-1"></i> Estimasi: 2 Minggu</span>
                            </div>
                            <a href="learn.php?c=python&p=py_oop" class="btn-course-action">
                                <i class="fa-solid fa-cube"></i> Buka Materi OOP &raquo;
                            </a>
                        </div>
                        <h4 class="fw-bold text-navy mb-2">Pemrograman Berorientasi Objek & Penanganan File</h4>
                        <p class="text-muted small mb-3">
                            Menulis kode berstandar enterprise dengan prinsip Class, Objek, Enkapsulasi, Pewarisan (Inheritance), Magic Dunder Methods, Exception Handling, dan manipulasi berkas (I/O).
                        </p>
                        <h6 class="fw-bold text-navy small mb-2"><i class="fa-solid fa-list-check me-1 text-primary"></i> Target Kompetensi & Checklist:</h6>
                        <div class="row g-2">
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="py_oop_classes">
                                    <span>Class, Objek, `__init__()`, `self`, `@property`, dan `@staticmethod`</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="py_oop_inheritance">
                                    <span>Pewarisan Class (Inheritance), fungsi `super()`, dan Polimorfisme</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="py_oop_files">
                                    <span>Operasi File I/O: blok `with open()`, mode `'r'`, `'w'`, `'a'`, penanganan CSV</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="py_oop_exceptions">
                                    <span>Manajemen Error: `try`, `except`, `else`, `finally`, Custom Exceptions</span>
                                </label>
                            </div>
                        </div>
                        <div class="project-highlight">
                            <small class="fw-bold text-warning-emphasis d-block mb-1"><i class="fa-solid fa-diagram-project me-1"></i> Proyek Praktik Milestone:</small>
                            <span class="small text-secondary">Sistem Perbankan OOP dengan rekening nasabah, transfer dana terenkripsi, dan pencatatan mutasi transaksi otomatis ke file log.</span>
                        </div>
                    </div>
                </div>

                <!-- Step 3: DSA -->
                <div class="timeline-step">
                    <div class="timeline-node">3</div>
                    <div class="step-card">
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                            <div>
                                <span class="step-badge bg-warning-subtle text-warning-emphasis me-2">Tahap 3: Algoritma & DSA</span>
                                <span class="text-muted small"><i class="fa-regular fa-clock me-1"></i> Estimasi: 3 Minggu</span>
                            </div>
                            <a href="learn.php?c=python&p=py_dsa_intro" class="btn-course-action">
                                <i class="fa-solid fa-network-wired"></i> Buka Materi DSA (20 Topik) &raquo;
                            </a>
                        </div>
                        <h4 class="fw-bold text-navy mb-2">Struktur Data & Algoritma (DSA)</h4>
                        <p class="text-muted small mb-3">
                            Memahami efisiensi memori dan waktu eksekusi (Big-O Notation) serta implementasi struktur data fundamental untuk menyelesaikan tantangan koding teknis wawancara kerja.
                        </p>
                        <h6 class="fw-bold text-navy small mb-2"><i class="fa-solid fa-list-check me-1 text-primary"></i> Target Kompetensi & Checklist:</h6>
                        <div class="row g-2">
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="py_dsa_linear">
                                    <span>Struktur Linear: Stacks (LIFO), Queues (FIFO), Singly & Doubly Linked Lists</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="py_dsa_trees">
                                    <span>Pohon & Graf: Binary Trees, Binary Search Trees (BST), AVL Trees, Graphs</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="py_dsa_searching">
                                    <span>Algoritma Pencarian: Linear Search O(n) vs Binary Search O(log n)</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="py_dsa_sorting">
                                    <span>Algoritma Pengurutan: Bubble, Insertion, Merge Sort, Quick Sort O(n log n)</span>
                                </label>
                            </div>
                        </div>
                        <div class="project-highlight">
                            <small class="fw-bold text-warning-emphasis d-block mb-1"><i class="fa-solid fa-diagram-project me-1"></i> Proyek Praktik Milestone:</small>
                            <span class="small text-secondary">Mesin Pencari Kamus Cepat berbasis Hash Table dan Binary Search Tree dengan benchmark waktu eksekusi.</span>
                        </div>
                    </div>
                </div>

                <!-- Step 4: Data Analysis & Visualization -->
                <div class="timeline-step">
                    <div class="timeline-node">4</div>
                    <div class="step-card">
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                            <div>
                                <span class="step-badge bg-primary-subtle text-primary-emphasis me-2">Tahap 4: Data & Visualisasi</span>
                                <span class="text-muted small"><i class="fa-regular fa-clock me-1"></i> Estimasi: 3 Minggu</span>
                            </div>
                            <a href="learn.php?c=python&p=py_mod_numpy" class="btn-course-action">
                                <i class="fa-solid fa-chart-line"></i> Buka NumPy & Matplotlib &raquo;
                            </a>
                        </div>
                        <h4 class="fw-bold text-navy mb-2">Manipulasi Data & Visualisasi Grafik 2D</h4>
                        <p class="text-muted small mb-3">
                            Menganalisis kumpulan data besar dengan pustaka komputasi numerik NumPy dan Pandas, lalu memvisualisasikan wawasan tren bisnis melalui diagram Matplotlib.
                        </p>
                        <h6 class="fw-bold text-navy small mb-2"><i class="fa-solid fa-list-check me-1 text-primary"></i> Target Kompetensi & Checklist:</h6>
                        <div class="row g-2">
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="py_data_numpy">
                                    <span>NumPy: Komputasi Array N-Dimensi, Operasi Matriks, Vektorisasi</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="py_data_pandas">
                                    <span>Pandas: DataFrame, Series, Data Cleaning, Filter Kondisi, Agregasi GroupBy</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="py_data_matplotlib">
                                    <span>Matplotlib: Plot Garis, Scatter Plot, Bar Chart, Histogram, Pie Chart</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="py_data_styling">
                                    <span>Kustomisasi Visual: Subplot grid, Legend, Grid line, Marker warna</span>
                                </label>
                            </div>
                        </div>
                        <div class="project-highlight">
                            <small class="fw-bold text-warning-emphasis d-block mb-1"><i class="fa-solid fa-diagram-project me-1"></i> Proyek Praktik Milestone:</small>
                            <span class="small text-secondary">Exploratory Data Analysis (EDA) Data Transaksi E-Commerce dengan visualisasi grafik demografi pelanggan.</span>
                        </div>
                    </div>
                </div>

                <!-- Step 5: Machine Learning -->
                <div class="timeline-step">
                    <div class="timeline-node">5</div>
                    <div class="step-card">
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                            <div>
                                <span class="step-badge bg-success-subtle text-success-emphasis me-2">Tahap 5: AI & Machine Learning</span>
                                <span class="text-muted small"><i class="fa-regular fa-clock me-1"></i> Estimasi: 4 Minggu</span>
                            </div>
                            <a href="learn.php?c=python&p=py_ml_getstarted" class="btn-course-action">
                                <i class="fa-solid fa-brain"></i> Buka Machine Learning (23 Topik) &raquo;
                            </a>
                        </div>
                        <h4 class="fw-bold text-navy mb-2">Machine Learning & Pemodelan Prediktif</h4>
                        <p class="text-muted small mb-3">
                            Mengajarkan komputer menemukan pola tersembunyi dari data historis untuk memprediksi hasil masa depan menggunakan Scikit-Learn dan algoritma kecerdasan buatan.
                        </p>
                        <h6 class="fw-bold text-navy small mb-2"><i class="fa-solid fa-list-check me-1 text-primary"></i> Target Kompetensi & Checklist:</h6>
                        <div class="row g-2">
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="py_ml_preprocessing">
                                    <span>Pra-pemrosesan Data: Train/Test Split (80/20), Feature Scaling, Encoding</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="py_ml_regression">
                                    <span>Algoritma Regresi: Linear Regression, Polynomial Regression, Multi-Regression</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="py_ml_classification">
                                    <span>Klasifikasi: Logistic Regression, Decision Tree, Random Forest, KNN</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="py_ml_evaluation">
                                    <span>Evaluasi Model: Confusion Matrix, K-Fold Cross Validation, Kurva AUC-ROC</span>
                                </label>
                            </div>
                        </div>
                        <div class="project-highlight">
                            <small class="fw-bold text-warning-emphasis d-block mb-1"><i class="fa-solid fa-trophy me-1"></i> Proyek Portofolio Utama:</small>
                            <span class="small text-secondary">Model Prediksi Harga Rumah atau Deteksi Risiko Kredit Nasabah dengan skor akurasi di atas 85%.</span>
                        </div>
                    </div>
                </div>

                <!-- Step 6: Database & Web Integration -->
                <div class="timeline-step">
                    <div class="timeline-node">6</div>
                    <div class="step-card">
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                            <div>
                                <span class="step-badge bg-primary-subtle text-primary-emphasis me-2">Tahap 6: Basis Data & Web</span>
                                <span class="text-muted small"><i class="fa-regular fa-clock me-1"></i> Estimasi: 3 Minggu</span>
                            </div>
                            <a href="learn.php?c=python&p=py_mysql_getstarted" class="btn-course-action">
                                <i class="fa-solid fa-database"></i> Buka MySQL & MongoDB &raquo;
                            </a>
                        </div>
                        <h4 class="fw-bold text-navy mb-2">Integrasi Basis Data (MySQL/MongoDB) & REST API</h4>
                        <p class="text-muted small mb-3">
                            Menghubungkan model Python ke basis data SQL relasional dan NoSQL dokumen, serta membungkusnya menjadi layanan REST API menggunakan Django atau FastAPI.
                        </p>
                        <h6 class="fw-bold text-navy small mb-2"><i class="fa-solid fa-list-check me-1 text-primary"></i> Target Kompetensi & Checklist:</h6>
                        <div class="row g-2">
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="py_db_mysql">
                                    <span>MySQL Connector: CRUD, Prepared Statements, Foreign Key Joins</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="py_db_mongodb">
                                    <span>PyMongo NoSQL: Koleksi BSON, Query Operators, Aggregation Pipeline</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="py_web_django">
                                    <span>Framework Web Django: MTV Architecture, ORM Models, Admin Panel</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="py_cert_complete">
                                    <span>Mengikuti Evaluasi Ujian Sertifikasi Kompetensi Python Skillance</span>
                                </label>
                            </div>
                        </div>
                        <div class="project-highlight">
                            <small class="fw-bold text-warning-emphasis d-block mb-1"><i class="fa-solid fa-certificate me-1"></i> Portofolio Akhir Python & AI:</small>
                            <span class="small text-secondary">Aplikasi Web SaaS Dashboard Analitik Prediktif AI lengkap dengan endpoint REST API dan integrasi database aktif.</span>
                        </div>
                    </div>
                </div>

            </div>
        </section>


        <!-- PATH: JAVA ENTERPRISE DEVELOPER -->
        <section id="path-java" class="roadmap-path-section" style="<?= ($activePath === 'java') ? '' : 'display:none;' ?>">
            <div class="timeline-container">

                <!-- Step 1: Java Core -->
                <div class="timeline-step">
                    <div class="timeline-node">1</div>
                    <div class="step-card">
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                            <div>
                                <span class="step-badge bg-primary-subtle text-primary-emphasis me-2">Tahap 1: Sintaks & Fondasi</span>
                                <span class="text-muted small"><i class="fa-regular fa-clock me-1"></i> Estimasi: 3 Minggu</span>
                            </div>
                            <a href="learn.php?c=java" class="btn-course-action">
                                <i class="fa-brands fa-java"></i> Buka Materi Java (118 Topik) &raquo;
                            </a>
                        </div>
                        <h4 class="fw-bold text-navy mb-2">Java 21 LTS: Tipe Data, Kontrol Alur & Array</h4>
                        <p class="text-muted small mb-3">
                            Mempelajari fondasi bahasa pemrograman berorientasi objek yang tangguh dan bertipe statis kuat (Strongly-Typed). Memahami kompilasi bytecode JVM, tipe data primitif, percabangan if/switch modern, perulangan, dan manipulasi array.
                        </p>
                        <h6 class="fw-bold text-navy small mb-2"><i class="fa-solid fa-list-check me-1 text-primary"></i> Target Kompetensi & Checklist:</h6>
                        <div class="row g-2">
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="java_core_syntax">
                                    <span>Struktur Class Java, method main(), Tipe Data Primitif, Casting</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="java_core_strings">
                                    <span>Manipulasi String, Immutability, StringBuilder, Math API</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="java_core_control">
                                    <span>Logika Percabangan: if-else, Switch Expressions Java 14+, Ternary</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="java_core_arrays">
                                    <span>Perulangan for, while, for-each, Array 1D & Multidimensi</span>
                                </label>
                            </div>
                        </div>
                        <div class="project-highlight">
                            <small class="fw-bold text-warning-emphasis d-block mb-1"><i class="fa-solid fa-diagram-project me-1"></i> Proyek Praktik Milestone:</small>
                            <span class="small text-secondary">Aplikasi Konsol Java Manajemen Nilai Akademik Mahasiswa lengkap dengan kalkulasi IPK dan predikat kelulusan.</span>
                        </div>
                    </div>
                </div>

                <!-- Step 2: OOP Murni -->
                <div class="timeline-step">
                    <div class="timeline-node">2</div>
                    <div class="step-card">
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                            <div>
                                <span class="step-badge bg-info-subtle text-info-emphasis me-2">Tahap 2: OOP & Desain Objek</span>
                                <span class="text-muted small"><i class="fa-regular fa-clock me-1"></i> Estimasi: 3 Minggu</span>
                            </div>
                            <a href="learn.php?c=java&p=java_oop" class="btn-course-action">
                                <i class="fa-solid fa-cube"></i> Buka Materi OOP &raquo;
                            </a>
                        </div>
                        <h4 class="fw-bold text-navy mb-2">Pemrograman Berorientasi Objek Murni (OOP)</h4>
                        <p class="text-muted small mb-3">
                            Java adalah bahasa OOP sejati. Kuasai pembuatan Class, Objek, Konstruktor, Enkapsulasi data dengan private fields & getters/setters, Pewarisan (Inheritance), Polimorfisme Overriding, Abstract Classes, dan Interfaces.
                        </p>
                        <h6 class="fw-bold text-navy small mb-2"><i class="fa-solid fa-list-check me-1 text-primary"></i> Target Kompetensi & Checklist:</h6>
                        <div class="row g-2">
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="java_oop_encapsulation">
                                    <span>Enkapsulasi: Access Modifiers, Constructor Overloading, `this`</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="java_oop_inheritance">
                                    <span>Pewarisan: kata kunci `extends`, method overriding, kata kunci `super`</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="java_oop_abstraction">
                                    <span>Abstraksi: Abstract Class vs Interface, kata kunci `implements`</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="java_oop_advanced">
                                    <span>Polimorfisme Dinamis, Inner Classes, Anonymous Classes, dan Enum</span>
                                </label>
                            </div>
                        </div>
                        <div class="project-highlight">
                            <small class="fw-bold text-warning-emphasis d-block mb-1"><i class="fa-solid fa-diagram-project me-1"></i> Proyek Praktik Milestone:</small>
                            <span class="small text-secondary">Sistem Reservasi Kamar Hotel Berbasis OOP dengan hierarki tipe kamar, penghitungan tarif diskon, dan faktur cetak.</span>
                        </div>
                    </div>
                </div>

                <!-- Step 3: Exception & I/O -->
                <div class="timeline-step">
                    <div class="timeline-node">3</div>
                    <div class="step-card">
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                            <div>
                                <span class="step-badge bg-warning-subtle text-warning-emphasis me-2">Tahap 3: Error & Berkas</span>
                                <span class="text-muted small"><i class="fa-regular fa-clock me-1"></i> Estimasi: 2 Minggu</span>
                            </div>
                            <a href="learn.php?c=java&p=java_errors" class="btn-course-action">
                                <i class="fa-solid fa-triangle-exclamation"></i> Buka Exception & I/O &raquo;
                            </a>
                        </div>
                        <h4 class="fw-bold text-navy mb-2">Penanganan Error & Java I/O Streams</h4>
                        <p class="text-muted small mb-3">
                            Membangun aplikasi enterprise yang tahan banting (resilient) dengan penanganan perkecualian checked vs unchecked, try-with-resources otomatis, dan membaca/menulis berkas teks dan biner melalui Stream buffer.
                        </p>
                        <h6 class="fw-bold text-navy small mb-2"><i class="fa-solid fa-list-check me-1 text-primary"></i> Target Kompetensi & Checklist:</h6>
                        <div class="row g-2">
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="java_io_exceptions">
                                    <span>Try-Catch-Finally, Throw/Throws, Custom Exception Class</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="java_io_resources">
                                    <span>Manajemen Resource Otomatis: Blok `try-with-resources`</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="java_io_streams">
                                    <span>Character Streams: BufferedReader & BufferedWriter untuk file teks</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="java_io_binary">
                                    <span>Byte Streams: FileInputStream & FileOutputStream untuk berkas biner</span>
                                </label>
                            </div>
                        </div>
                        <div class="project-highlight">
                            <small class="fw-bold text-warning-emphasis d-block mb-1"><i class="fa-solid fa-diagram-project me-1"></i> Proyek Praktik Milestone:</small>
                            <span class="small text-secondary">Aplikasi Pengolah File Log Server: Membaca jutaan baris log dan menyaring error secara otomatis ke file rekapitulasi.</span>
                        </div>
                    </div>
                </div>

                <!-- Step 4: Collections Framework -->
                <div class="timeline-step">
                    <div class="timeline-node">4</div>
                    <div class="step-card">
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                            <div>
                                <span class="step-badge bg-primary-subtle text-primary-emphasis me-2">Tahap 4: Collections Framework</span>
                                <span class="text-muted small"><i class="fa-regular fa-clock me-1"></i> Estimasi: 3 Minggu</span>
                            </div>
                            <a href="learn.php?c=java&p=java_data_structures" class="btn-course-action">
                                <i class="fa-solid fa-database"></i> Buka Java Collections &raquo;
                            </a>
                        </div>
                        <h4 class="fw-bold text-navy mb-2">Java Collections Framework (JCF)</h4>
                        <p class="text-muted small mb-3">
                            Standar struktur data industri Java: Memahami kapan menggunakan ArrayList vs LinkedList, HashSet vs TreeSet untuk keunikan, dan HashMap vs TreeMap untuk pemetaan kunci-nilai berefisiensi tinggi.
                        </p>
                        <h6 class="fw-bold text-navy small mb-2"><i class="fa-solid fa-list-check me-1 text-primary"></i> Target Kompetensi & Checklist:</h6>
                        <div class="row g-2">
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="java_jcf_lists">
                                    <span>List Hierarchy: ArrayList, LinkedList, Operasi CRUD & Sorting</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="java_jcf_sets">
                                    <span>Set Hierarchy: HashSet O(1), TreeSet O(log n), LinkedHashSet</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="java_jcf_maps">
                                    <span>Map Hierarchy: HashMap, TreeMap, LinkedHashMap, Iterator</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="java_jcf_generics">
                                    <span>Java Generics `<T>`, Comparable, dan Comparator Kustom</span>
                                </label>
                            </div>
                        </div>
                        <div class="project-highlight">
                            <small class="fw-bold text-warning-emphasis d-block mb-1"><i class="fa-solid fa-diagram-project me-1"></i> Proyek Praktik Milestone:</small>
                            <span class="small text-secondary">Sistem Manajemen Inventaris Barang Toko dengan pencarian instan berbasis HashMap dan pengurutan harga stok.</span>
                        </div>
                    </div>
                </div>

                <!-- Step 5: Advanced Java -->
                <div class="timeline-step">
                    <div class="timeline-node">5</div>
                    <div class="step-card">
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                            <div>
                                <span class="step-badge bg-success-subtle text-success-emphasis me-2">Tahap 5: Fitur Modern & Konkurensi</span>
                                <span class="text-muted small"><i class="fa-regular fa-clock me-1"></i> Estimasi: 3 Minggu</span>
                            </div>
                            <a href="learn.php?c=java&p=java_wrapper_classes" class="btn-course-action">
                                <i class="fa-solid fa-bolt"></i> Buka Java Advanced &raquo;
                            </a>
                        </div>
                        <h4 class="fw-bold text-navy mb-2">Java Advanced: Lambda, Stream API & Multithreading</h4>
                        <p class="text-muted small mb-3">
                            Memodernisasi gaya koding dengan pemrograman fungsional: Ekspresi Lambda, method reference `::`, pipeline pengolahan data Stream API (`filter`, `map`, `reduce`), kelas `Optional<T>`, dan eksekusi paralel Thread & Concurrency.
                        </p>
                        <h6 class="fw-bold text-navy small mb-2"><i class="fa-solid fa-list-check me-1 text-primary"></i> Target Kompetensi & Checklist:</h6>
                        <div class="row g-2">
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="java_adv_lambda">
                                    <span>Ekspresi Lambda `() -> {}` dan Functional Interfaces</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="java_adv_streams">
                                    <span>Stream API: Operasi deklaratif filter, map, collect, reduce</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="java_adv_optional">
                                    <span>Pencegahan Null: Penggunaan `Optional<T>` dan Anotasi Java</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="java_adv_threads">
                                    <span>Multithreading: Thread class, Runnable, ExecutorService dasar</span>
                                </label>
                            </div>
                        </div>
                        <div class="project-highlight">
                            <small class="fw-bold text-warning-emphasis d-block mb-1"><i class="fa-solid fa-diagram-project me-1"></i> Proyek Praktik Milestone:</small>
                            <span class="small text-secondary">Aplikasi Pengunduh Data Multithread Asinkron dengan rekapitulasi data menggunakan Stream API.</span>
                        </div>
                    </div>
                </div>

                <!-- Step 6: Enterprise & Spring Boot -->
                <div class="timeline-step">
                    <div class="timeline-node">6</div>
                    <div class="step-card">
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                            <div>
                                <span class="step-badge bg-primary-subtle text-primary-emphasis me-2">Tahap 6: Enterprise Backend</span>
                                <span class="text-muted small"><i class="fa-regular fa-clock me-1"></i> Estimasi: 4 Minggu</span>
                            </div>
                            <a href="learn.php?c=java&p=java_server" class="btn-course-action">
                                <i class="fa-solid fa-server"></i> Buka Java Server & Projects &raquo;
                            </a>
                        </div>
                        <h4 class="fw-bold text-navy mb-2">Java Enterprise: Spring Boot & RESTful Microservices</h4>
                        <p class="text-muted small mb-3">
                            Standar tertinggi backend enterprise global: Membangun RESTful API dengan Spring Boot, Dependency Injection (Inversion of Control), koneksi database relasional melalui Spring Data JPA / Hibernate, dan rilis ke Cloud.
                        </p>
                        <h6 class="fw-bold text-navy small mb-2"><i class="fa-solid fa-list-check me-1 text-primary"></i> Target Kompetensi & Checklist:</h6>
                        <div class="row g-2">
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="java_ent_springboot">
                                    <span>Spring Boot: `@RestController`, `@GetMapping`, `@PostMapping`</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="java_ent_jpa">
                                    <span>Spring Data JPA: Entitas `@Entity`, Repository CRUD, Relasi MySQL</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="java_ent_security">
                                    <span>Autentikasi & Keamanan: Spring Security & JWT Token Auth</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="java_cert_complete">
                                    <span>Ujian Evaluasi Sertifikasi Kompetensi Java Developer Skillance</span>
                                </label>
                            </div>
                        </div>
                        <div class="project-highlight">
                            <small class="fw-bold text-warning-emphasis d-block mb-1"><i class="fa-solid fa-trophy me-1"></i> Portofolio Akhir Java Enterprise:</small>
                            <span class="small text-secondary">RESTful API E-Commerce Microservices berbasis Spring Boot, MySQL Database, dan autentikasi token JWT yang siap deploy ke VPS Cloud.</span>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <!-- PATH: C++ SYSTEMS & GAME DEVELOPER -->
        <section id="path-cpp" class="roadmap-path-section" style="<?= ($activePath === 'cpp') ? '' : 'display:none;' ?>">
            <div class="timeline-container">

                <!-- Step 1: Fondasi Bahasa C++20 -->
                <div class="timeline-step">
                    <div class="timeline-node">1</div>
                    <div class="step-card">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div>
                                <span class="step-badge bg-primary-subtle text-primary-emphasis mb-2 d-inline-block">Tahap 1: Fondasi Kompilasi</span>
                                <span class="text-muted small"><i class="fa-regular fa-clock me-1"></i> Estimasi: 3 Minggu</span>
                            </div>
                            <a href="learn.php?c=cpp" class="btn-course-action">
                                <i class="fa-solid fa-code"></i> Buka Materi C++ (80 Topik) &raquo;
                            </a>
                        </div>
                        <h4 class="fw-bold text-navy mb-2">Fondasi C++20, Kompilasi & Manajemen Dasar</h4>
                        <p class="text-muted small mb-3">
                            Memahami arsitektur bahasa kompilasi berkinerja tinggi, struktur fungsi <code>main()</code>, preprocessor <code>#include</code>, variabel strongly-typed, kontrol alur logika, dan input/output stream konsol.
                        </p>
                        <h6 class="fw-bold text-navy small mb-2"><i class="fa-solid fa-list-check me-1 text-primary"></i> Target Kompetensi & Checklist:</h6>
                        <div class="row g-2 mb-3">
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="cpp_fund_syntax">
                                    <span>Sintaks C++20, Stream I/O, Variabel, Konstanta & Operators</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="cpp_fund_control">
                                    <span>Kontrol Alur: If-Else, Switch Case, For & While Loop</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="cpp_fund_arrays">
                                    <span>Array Kontigu, Manipulasi std::string, & Structs</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="cpp_fund_functions">
                                    <span>Modularitas Fungsi, Overloading, Scope, & Lambda Expression</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Step 2: Pointer & Memori Dinamis -->
                <div class="timeline-step">
                    <div class="timeline-node">2</div>
                    <div class="step-card">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div>
                                <span class="step-badge bg-info-subtle text-info-emphasis mb-2 d-inline-block">Tahap 2: Manajemen Memori</span>
                                <span class="text-muted small"><i class="fa-regular fa-clock me-1"></i> Estimasi: 3 Minggu</span>
                            </div>
                            <a href="learn.php?c=cpp&p=cpp_pointers" class="btn-course-action">
                                <i class="fa-solid fa-microchip"></i> Buka Materi Pointers C++ &raquo;
                            </a>
                        </div>
                        <h4 class="fw-bold text-navy mb-2">Pointers, Referensi & Alokasi Heap (RAII)</h4>
                        <p class="text-muted small mb-3">
                            Kekuatan sejati C++: Mengendalikan alamat memori secara langsung, efisiensi passing referensi, alokasi memori heap dinamis, pencegahan memory leak, dan Modern Smart Pointers.
                        </p>
                        <h6 class="fw-bold text-navy small mb-2"><i class="fa-solid fa-list-check me-1 text-info"></i> Target Kompetensi & Checklist:</h6>
                        <div class="row g-2 mb-3">
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="cpp_mem_pointers">
                                    <span>Pointers: Operator Alamat (&), Dereferensi (*), & Nullptr</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="cpp_mem_references">
                                    <span>Referensi (&) & Pass-by-Const-Reference Efisien</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="cpp_mem_heap">
                                    <span>Alokasi Heap: Operator new/delete & Debugging Leak</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="cpp_mem_smart">
                                    <span>Smart Pointers Modern: std::unique_ptr & std::shared_ptr</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Step 3: Pemrograman Berorientasi Objek Murni -->
                <div class="timeline-step">
                    <div class="timeline-node">3</div>
                    <div class="step-card">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div>
                                <span class="step-badge bg-warning-subtle text-warning-emphasis mb-2 d-inline-block">Tahap 3: Arsitektur OOP</span>
                                <span class="text-muted small"><i class="fa-regular fa-clock me-1"></i> Estimasi: 4 Minggu</span>
                            </div>
                            <a href="learn.php?c=cpp&p=cpp_oop" class="btn-course-action">
                                <i class="fa-solid fa-cubes"></i> Buka Materi OOP C++ &raquo;
                            </a>
                        </div>
                        <h4 class="fw-bold text-navy mb-2">OOP Murni, Dynamic Polymorphism & Generik Templates</h4>
                        <p class="text-muted small mb-3">
                            Membangun abstraksi game engine dan arsitektur modular dengan Class, Enkapsulasi, Member Initializer List, Virtual Destructors, Dynamic Dispatch, dan Generic Programming dengan Templates.
                        </p>
                        <h6 class="fw-bold text-navy small mb-2"><i class="fa-solid fa-list-check me-1 text-warning"></i> Target Kompetensi & Checklist:</h6>
                        <div class="row g-2 mb-3">
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="cpp_oop_classes">
                                    <span>Class, Constructors, Initializer List, & Destructors</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="cpp_oop_encaps">
                                    <span>Enkapsulasi, Access Specifiers, & Friend Functions</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="cpp_oop_polymorph">
                                    <span>Pewarisan, Virtual Functions, Override, & Pure Virtual Class</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="cpp_oop_templates">
                                    <span>Generic Programming: Function & Class Templates</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Step 4: STL Containers & Proyek Capstone -->
                <div class="timeline-step">
                    <div class="timeline-node">4</div>
                    <div class="step-card">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div>
                                <span class="step-badge bg-success-subtle text-success-emphasis mb-2 d-inline-block">Tahap 4: STL & Capstone</span>
                                <span class="text-muted small"><i class="fa-regular fa-clock me-1"></i> Estimasi: 4 Minggu</span>
                            </div>
                            <a href="learn.php?c=cpp&p=cpp_data_structures" class="btn-course-action">
                                <i class="fa-solid fa-layer-group"></i> Buka Materi STL C++ &raquo;
                            </a>
                        </div>
                        <h4 class="fw-bold text-navy mb-2">Standard Template Library (STL), Algoritma & Proyek Sistem</h4>
                        <p class="text-muted small mb-3">
                            Menguasai seluruh struktur data produksi STL (Vector, Map, Set, Deque, Stack), algoritma IntroSort, evaluasi kompleksitas O(log n), serta penyelesaian Proyek Capstone dan Evaluasi Sertifikasi C++ Developer.
                        </p>
                        <h6 class="fw-bold text-navy small mb-2"><i class="fa-solid fa-list-check me-1 text-success"></i> Target Kompetensi & Checklist:</h6>
                        <div class="row g-2 mb-3">
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="cpp_stl_containers">
                                    <span>Sequence Containers: std::vector, std::deque, & std::list</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="cpp_stl_maps">
                                    <span>Associative Containers: std::map, std::unordered_map, std::set</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="cpp_stl_algo">
                                    <span>STL Algorithms: std::sort, binary_search, & accumulate</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="skill-item">
                                    <input type="checkbox" class="skill-checkbox" data-skill="cpp_capstone_cert">
                                    <span>Proyek Capstone Manajemen Data & Sertifikasi C++ Developer</span>
                                </label>
                            </div>
                        </div>
                        <div class="project-highlight">
                            <small class="fw-bold text-warning-emphasis d-block mb-1"><i class="fa-solid fa-trophy me-1"></i> Portofolio Akhir C++ Systems:</small>
                            <span class="small text-secondary">Aplikasi CLI High-Performance Manajemen Data & Ranking Siswa berbasis C++20, STL Vector, File Persistence I/O, dan Lambda Sorting teroptimasi.</span>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <!-- PATH 4: MOBILE APP DEVELOPER -->
        <section id="path-mobile" class="roadmap-path-section" style="<?= ($activePath === 'mobile') ? '' : 'display:none;' ?>">
            <div class="timeline-container">

                <div class="timeline-step">
                    <div class="timeline-node">1</div>
                    <div class="step-card">
                        <span class="step-badge bg-info-subtle text-info-emphasis mb-2 d-inline-block">Tahap 1: Fondasi Bahasa & Setup</span>
                        <h4 class="fw-bold text-navy mb-2">Instalasi Flutter & Pemrograman Dart 3</h4>
                        <p class="text-muted small mb-3">Setup Flutter SDK, Flutter Doctor, Android Studio Emulator, serta penguasaan bahasa Dart berorientasi objek dengan Sound Null Safety.</p>
                        <label class="skill-item">
                            <input type="checkbox" class="skill-checkbox" data-skill="mob_dart_oop">
                            <span>Sintaks Dart, Sound Null Safety, Koleksi (List, Map), OOP Virtual, Asynchronous Future/Streams</span>
                        </label>
                        <div class="mt-2">
                            <a href="learn.php?c=flutter&p=flutter_install" class="btn btn-sm btn-outline-navy rounded-pill fw-semibold" style="border-color: #0d2e5c; color: #0d2e5c; font-size: 0.8rem;">
                                <i class="fa-solid fa-graduation-cap me-1 text-warning"></i> Pelajari Modul Dart & Setup &raquo;
                            </a>
                        </div>
                    </div>
                </div>

                <div class="timeline-step">
                    <div class="timeline-node">2</div>
                    <div class="step-card">
                        <span class="step-badge bg-primary-subtle text-primary-emphasis mb-2 d-inline-block">Tahap 2: Antarmuka & Desain Modern</span>
                        <h4 class="fw-bold text-navy mb-2">Widget Catalog, Material 3 & Layout Responsif</h4>
                        <p class="text-muted small mb-3">Membangun antarmuka cross-platform dengan prinsip "Everything is a Widget", aturan box constraints, animasi halus, dan dark mode Material 3.</p>
                        <label class="skill-item">
                            <input type="checkbox" class="skill-checkbox" data-skill="mob_flutter_widgets">
                            <span>StatelessWidget, StatefulWidget, Scaffold, Column, Row, Stack, ListView.builder, Form Validation, Animasi Hero</span>
                        </label>
                        <div class="mt-2">
                            <a href="learn.php?c=flutter&p=flutter_ui_intro" class="btn btn-sm btn-outline-navy rounded-pill fw-semibold" style="border-color: #0d2e5c; color: #0d2e5c; font-size: 0.8rem;">
                                <i class="fa-solid fa-cube me-1 text-primary"></i> Pelajari Widget & UI Design &raquo;
                            </a>
                        </div>
                    </div>
                </div>

                <div class="timeline-step">
                    <div class="timeline-node">3</div>
                    <div class="step-card">
                        <span class="step-badge bg-success-subtle text-success-emphasis mb-2 d-inline-block">Tahap 3: State & Data Backend</span>
                        <h4 class="fw-bold text-navy mb-2">BLoC / Riverpod, REST API & Offline SQLite</h4>
                        <p class="text-muted small mb-3">Mengelola alur data aplikasi skala enterprise dengan BLoC/Riverpod, konsumsi HTTP RESTful API via Dio, dan arsitektur data lokal Offline-First.</p>
                        <label class="skill-item">
                            <input type="checkbox" class="skill-checkbox" data-skill="mob_state_api">
                            <span>BLoC Architecture, Riverpod, Dio HTTP Client, SharedPreferences, SQLite & Hive Local Storage</span>
                        </label>
                        <div class="mt-2">
                            <a href="learn.php?c=flutter&p=flutter_app_architecture" class="btn btn-sm btn-outline-navy rounded-pill fw-semibold" style="border-color: #0d2e5c; color: #0d2e5c; font-size: 0.8rem;">
                                <i class="fa-solid fa-sitemap me-1 text-success"></i> Pelajari BLoC & REST API &raquo;
                            </a>
                        </div>
                    </div>
                </div>

                <div class="timeline-step">
                    <div class="timeline-node">4</div>
                    <div class="step-card">
                        <span class="step-badge bg-warning-subtle text-warning-emphasis mb-2 d-inline-block">Tahap 4: AI & Rilis Produksi</span>
                        <h4 class="fw-bold text-navy mb-2">Integrasi Gemini AI & Google Play Deployment</h4>
                        <p class="text-muted small mb-3">Membangun fitur aplikasi cerdas dengan Google Generative AI (Gemini SDK), performa tinggi dengan Impeller Engine, dan perilisan Android App Bundle (.aab) ke Google Play Store.</p>
                        <div class="project-highlight">
                            <small class="fw-bold text-warning-emphasis d-block mb-1"><i class="fa-solid fa-trophy me-1"></i> Portofolio Akhir Mobile:</small>
                            <span class="small text-secondary">Aplikasi Mobile AI E-Commerce lengkap dengan asisten belanja Gemini multimodal, autentikasi biometrik, dan sinkronisasi offline-first.</span>
                        </div>
                        <label class="skill-item mt-2">
                            <input type="checkbox" class="skill-checkbox" data-skill="mob_project_complete">
                            <span>Kompilasi berkas Android App Bundle (.aab) & sertifikat release signing JKS</span>
                        </label>
                        <div class="d-flex flex-wrap gap-2 mt-3">
                            <a href="learn.php?c=flutter&p=flutter_ai_apps" class="btn btn-sm btn-outline-navy rounded-pill fw-semibold" style="border-color: #0d2e5c; color: #0d2e5c; font-size: 0.8rem;">
                                <i class="fa-solid fa-brain me-1 text-warning"></i> Pelajari AI Flutter &raquo;
                            </a>
                            <a href="exam.php?track=mobile" class="btn btn-sm btn-warning rounded-pill fw-bold text-navy" style="font-size: 0.8rem;">
                                <i class="fa-solid fa-award me-1"></i> Ambil Ujian Sertifikasi SKPI &raquo;
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <!-- PATH 5: UI/UX DESIGNER -->
        <section id="path-uiux" class="roadmap-path-section" style="<?= ($activePath === 'uiux') ? '' : 'display:none;' ?>">
            <div class="timeline-container">

                <div class="timeline-step">
                    <div class="timeline-node">1</div>
                    <div class="step-card">
                        <span class="step-badge bg-danger-subtle text-danger-emphasis mb-2 d-inline-block">Tahap 1: Riset & Konsep</span>
                        <h4 class="fw-bold text-navy mb-2">Design Thinking & Riset Pengguna</h4>
                        <p class="text-muted small mb-3">Memahami kebutuhan pengguna melalui empati, merumuskan Problem Statement, membuat User Persona, dan memetakan Information Architecture.</p>
                        <label class="skill-item">
                            <input type="checkbox" class="skill-checkbox" data-skill="uiux_research">
                            <span>User Interview, Empathy Map, Persona, User Journey Map, Information Architecture, Card Sorting</span>
                        </label>
                        <div class="mt-2">
                            <a href="learn.php?c=uiux&p=uiux_intro" class="btn btn-sm btn-outline-navy rounded-pill fw-semibold" style="border-color: #0d2e5c; color: #0d2e5c; font-size: 0.8rem;">
                                <i class="fa-solid fa-graduation-cap me-1 text-danger"></i> Pelajari Riset & Design Thinking &raquo;
                            </a>
                        </div>
                    </div>
                </div>

                <div class="timeline-step">
                    <div class="timeline-node">2</div>
                    <div class="step-card">
                        <span class="step-badge bg-primary-subtle text-primary-emphasis mb-2 d-inline-block">Tahap 2: Desain Visual & Figma</span>
                        <h4 class="fw-bold text-navy mb-2">Figma Mastery, Auto-Layout & Design Tokens</h4>
                        <p class="text-muted small mb-3">Merancang antarmuka pixel-perfect menggunakan 8-point grid, Auto-Layout, Component Sets, Variants, dan Design System Tokens.</p>
                        <label class="skill-item">
                            <input type="checkbox" class="skill-checkbox" data-skill="uiux_figma">
                            <span>8-Point Grid, Auto-Layout (Shift+A), Component Variants, Color Tokens, Smart Animate Prototyping</span>
                        </label>
                        <div class="mt-2">
                            <a href="learn.php?c=uiux&p=uiux_auto_layout" class="btn btn-sm btn-outline-navy rounded-pill fw-semibold" style="border-color: #0d2e5c; color: #0d2e5c; font-size: 0.8rem;">
                                <i class="fa-brands fa-figma me-1 text-primary"></i> Pelajari Figma & Auto-Layout &raquo;
                            </a>
                        </div>
                    </div>
                </div>

                <div class="timeline-step">
                    <div class="timeline-node">3</div>
                    <div class="step-card">
                        <span class="step-badge bg-success-subtle text-success-emphasis mb-2 d-inline-block">Tahap 3: Validasi & Handoff</span>
                        <h4 class="fw-bold text-navy mb-2">Usability Testing & Developer Handoff</h4>
                        <p class="text-muted small mb-3">Menguji prototipe ke calon pengguna dengan metrik SUS, serta serah terima aset dan token presisi via Figma Dev Mode.</p>
                        <div class="project-highlight">
                            <small class="fw-bold text-warning-emphasis d-block mb-1"><i class="fa-solid fa-trophy me-1"></i> Portofolio Akhir UI/UX:</small>
                            <span class="small text-secondary">Studi kasus UI/UX lengkap (Case Study) desain aplikasi mobile/web interaktif yang siap dipamerkan di Behance dan LinkedIn.</span>
                        </div>
                        <label class="skill-item mt-2">
                            <input type="checkbox" class="skill-checkbox" data-skill="uiux_case_study">
                            <span>Menyelesaikan Case Study UI/UX komprehensif dari riset hingga prototipe final</span>
                        </label>
                        <div class="d-flex flex-wrap gap-2 mt-3">
                            <a href="learn.php?c=uiux&p=uiux_usability_testing" class="btn btn-sm btn-outline-navy rounded-pill fw-semibold" style="border-color: #0d2e5c; color: #0d2e5c; font-size: 0.8rem;">
                                <i class="fa-solid fa-clipboard-check me-1 text-success"></i> Pelajari Usability & Dev Mode &raquo;
                            </a>
                            <a href="exam.php?track=uiux" class="btn btn-sm btn-warning rounded-pill fw-bold text-navy" style="font-size: 0.8rem;">
                                <i class="fa-solid fa-award me-1"></i> Ambil Ujian Sertifikasi UI/UX &raquo;
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <!-- PATH 6: QA & SOFTWARE TEST ENGINEER -->
        <section id="path-qa" class="roadmap-path-section" style="<?= ($activePath === 'qa') ? '' : 'display:none;' ?>">
            <div class="timeline-container">

                <div class="timeline-step">
                    <div class="timeline-node">1</div>
                    <div class="step-card">
                        <span class="step-badge bg-success-subtle text-success-emphasis mb-2 d-inline-block">Tahap 1: Fondasi ISTQB &amp; Manual Testing</span>
                        <h4 class="fw-bold text-navy mb-2">Mindset QA, STLC, Test Design (EP/BVA) &amp; Bug Reporting</h4>
                        <p class="text-muted small mb-3">Pahami perbedaan QA vs QC vs Testing, 7 Prinsip Pengujian ISTQB, Equivalence Partitioning, Boundary Value Analysis, serta menulis Bug Report berstandar Jira (Severity vs Priority).</p>
                        <label class="skill-item">
                            <input type="checkbox" class="skill-checkbox" data-skill="qa_manual_istqb">
                            <span>SDLC vs STLC, Testing Pyramid, Test Plan, Equivalence Partitioning, Boundary Value Analysis &amp; Bug Lifecycle</span>
                        </label>
                        <div class="mt-2">
                            <a href="learn.php?c=qa&p=qa_intro" class="btn btn-sm btn-outline-navy rounded-pill fw-semibold" style="border-color: #0d2e5c; color: #0d2e5c; font-size: 0.8rem;">
                                <i class="fa-solid fa-vial-circle-check me-1 text-success"></i> Pelajari Fondasi &amp; Manual QA &raquo;
                            </a>
                        </div>
                    </div>
                </div>

                <div class="timeline-step">
                    <div class="timeline-node">2</div>
                    <div class="step-card">
                        <span class="step-badge bg-primary-subtle text-primary-emphasis mb-2 d-inline-block">Tahap 2: Unit Test, TDD/BDD &amp; API Testing</span>
                        <h4 class="fw-bold text-navy mb-2">Unit Testing (AAA), Gherkin BDD &amp; REST API Postman</h4>
                        <p class="text-muted small mb-3">Kuasai pola Arrange-Act-Assert, siklus Red-Green-Refactor (TDD), spesifikasi Gherkin (Given-When-Then), serta validasi status HTTP, schema JSON &amp; Newman CLI untuk API.</p>
                        <label class="skill-item">
                            <input type="checkbox" class="skill-checkbox" data-skill="qa_unit_api">
                            <span>AAA Unit Test &amp; Mocking, Red-Green-Refactor TDD, BDD Gherkin, Postman Pre-request/Tests &amp; JSON Schema</span>
                        </label>
                        <div class="mt-2">
                            <a href="learn.php?c=qa&p=qa_api_fundamentals" class="btn btn-sm btn-outline-navy rounded-pill fw-semibold" style="border-color: #0d2e5c; color: #0d2e5c; font-size: 0.8rem;">
                                <i class="fa-solid fa-plug-circle-check me-1 text-primary"></i> Pelajari Unit Test &amp; API Testing &raquo;
                            </a>
                        </div>
                    </div>
                </div>

                <div class="timeline-step">
                    <div class="timeline-node">3</div>
                    <div class="step-card">
                        <span class="step-badge bg-info-subtle text-info-emphasis mb-2 d-inline-block">Tahap 3: E2E Web Automation</span>
                        <h4 class="fw-bold text-navy mb-2">Playwright Automation, Page Object Model &amp; Regression</h4>
                        <p class="text-muted small mb-3">Bangun skrip automasi browser modern anti-flaky menggunakan Playwright Auto-Wait, pola Page Object Model (POM), Smoke vs Regression Suite, serta Visual Snapshot Diff.</p>
                        <label class="skill-item">
                            <input type="checkbox" class="skill-checkbox" data-skill="qa_e2e_playwright">
                            <span>Auto-Waiting Locator (getByRole/getByTestId), Page Object Model, Network Intercept &amp; Regression Visual Diff</span>
                        </label>
                        <div class="mt-2">
                            <a href="learn.php?c=qa&p=qa_playwright_e2e" class="btn btn-sm btn-outline-navy rounded-pill fw-semibold" style="border-color: #0d2e5c; color: #0d2e5c; font-size: 0.8rem;">
                                <i class="fa-solid fa-robot me-1 text-info"></i> Pelajari Playwright &amp; POM &raquo;
                            </a>
                        </div>
                    </div>
                </div>

                <div class="timeline-step">
                    <div class="timeline-node">4</div>
                    <div class="step-card">
                        <span class="step-badge bg-warning-subtle text-warning-emphasis mb-2 d-inline-block">Tahap 4: Non-Functional &amp; Quality Gates</span>
                        <h4 class="fw-bold text-navy mb-2">Performance k6, Security OWASP, A11y &amp; CI/CD Gates</h4>
                        <p class="text-muted small mb-3">Ukur ketahanan beban dengan k6 Load/Stress Test, cegah celah OWASP Top 10 (SQLi/XSS/IDOR), audit aksesibilitas WCAG 2.1 AA, dan otomasi Quality Gate di GitHub Actions.</p>
                        <div class="project-highlight">
                            <small class="fw-bold text-warning-emphasis d-block mb-1"><i class="fa-solid fa-trophy me-1"></i> Portofolio Akhir QA Engineer:</small>
                            <span class="small text-secondary">Pipeline Quality Assurance end-to-end untuk aplikasi e-commerce: Test Plan, Newman API Suite, Playwright POM E2E, &amp; k6 Threshold di CI/CD.</span>
                        </div>
                        <label class="skill-item mt-2">
                            <input type="checkbox" class="skill-checkbox" data-skill="qa_nonfunc_cicd">
                            <span>k6 p95 Latency &amp; Error Rate, OWASP IDOR/XSS Check, WCAG Contrast &amp; GitHub Actions Quality Gate</span>
                        </label>
                        <div class="d-flex flex-wrap gap-2 mt-3">
                            <a href="learn.php?c=qa&p=qa_cicd_quality_gate" class="btn btn-sm btn-outline-navy rounded-pill fw-semibold" style="border-color: #0d2e5c; color: #0d2e5c; font-size: 0.8rem;">
                                <i class="fa-solid fa-shield-halved me-1 text-success"></i> Pelajari Security &amp; CI/CD Gates &raquo;
                            </a>
                            <a href="exam.php?track=qa" class="btn btn-sm btn-warning rounded-pill fw-bold text-navy" style="font-size: 0.8rem;">
                                <i class="fa-solid fa-award me-1"></i> Ambil Ujian Sertifikasi QA &raquo;
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <?php
        $extraRoadmaps = [
            'git' => [
                ['badge' => 'Tahap 1: Dasar & Staging', 'title' => 'Konfigurasi Git, Add & Commit Rapi', 'desc' => 'Memahami 3 area Git (Working Dir, Staging, Repo) dan penulisan pesan commit konvensional.', 'skill' => 'rm_git_1', 'items' => 'git init, git status, git add, git commit & git diff', 'url' => 'learn.php?c=git&p=git_staging_commit'],
                ['badge' => 'Tahap 2: Branch & Conflict', 'title' => 'Branching, Merge Conflict & Revert/Stash', 'desc' => 'Bekerja aman paralel dengan feature branch, menyelesaikan marker <<<<<<< ======= >>>>>>>, dan rollback aman.', 'skill' => 'rm_git_2', 'items' => 'git switch -c, resolusi conflict, git stash & git revert', 'url' => 'learn.php?c=git&p=git_merge_conflict'],
                ['badge' => 'Tahap 3: Kolaborasi Tim', 'title' => 'GitHub Pull Request, .gitignore & CI Actions', 'desc' => 'Melakukan Code Review PR, menjaga rahasia .env tetap terproteksi, dan otomasi workflow GitHub Actions.', 'skill' => 'rm_git_3', 'items' => 'Pull Request, Branch Protection, .gitignore & CI workflows', 'url' => 'learn.php?c=git&p=git_pull_request', 'exam' => 'exam.php?track=git'],
            ],
            'laravel' => [
                ['badge' => 'Tahap 1: MVC & Eloquent', 'title' => 'Routing, Blade Security & Migration Eloquent', 'desc' => 'Membangun skema tabel berversi, relasi hasMany/belongsTo, dan query anti N+1.', 'skill' => 'rm_lrv_1', 'items' => 'MVC Laravel 11, Blade {{ }}, Migration & Eager Loading', 'url' => 'learn.php?c=laravel&p=laravel_migration_eloquent'],
                ['badge' => 'Tahap 2: API & Auth', 'title' => 'Validation, RBAC Middleware & Sanctum REST API', 'desc' => 'Mengamankan rute berdasarkan role user dan membentuk JSON API Resource siap mobile/SPA.', 'skill' => 'rm_lrv_2', 'items' => 'Form Validation 422, Middleware Role, Sanctum Token & Resource', 'url' => 'learn.php?c=laravel&p=laravel_rest_api_sanctum'],
                ['badge' => 'Tahap 3: Produksi & Node.js', 'title' => 'Cache Redis, Queue, Feature Test & Express.js', 'desc' => 'Optimasi kecepatan API, uji otomatis `php artisan test`, serta pembanding backend Express.js.', 'skill' => 'rm_lrv_3', 'items' => 'Cache::remember, Queue Job, RefreshDatabase & Express Middleware', 'url' => 'learn.php?c=laravel&p=laravel_vs_express_deploy', 'exam' => 'exam.php?track=laravel'],
            ],
            'devops' => [
                ['badge' => 'Tahap 1: Linux & SSH', 'title' => 'Terminal Linux CLI, Permission chmod & SSH Key', 'desc' => 'Mengelola server Ubuntu VPS, kepemilikan user `www`, dan login SSH bebas brute-force.', 'skill' => 'rm_dvo_1', 'items' => 'df -h, free -m, tail -f, chmod 755/600 & SSH Keys', 'url' => 'learn.php?c=devops&p=devops_permissions_ssh'],
                ['badge' => 'Tahap 2: Nginx & Docker', 'title' => 'Nginx Reverse Proxy, SSL HTTPS & Docker Compose', 'desc' => 'Menghubungkan domain dengan Certbot Let\'s Encrypt serta menjalankan stack multi-container.', 'skill' => 'rm_dvo_2', 'items' => 'nginx -t, Certbot SSL, Dockerfile & Docker Compose Volumes', 'url' => 'learn.php?c=devops&p=devops_dockerfile_compose'],
                ['badge' => 'Tahap 3: Otomasi & Ops', 'title' => 'CI/CD Pipeline, UFW Firewall & Backup 3-2-1', 'desc' => 'Menjadwalkan backup database otomatis, memantau CPU/log, dan checklist go-live produksi.', 'skill' => 'rm_dvo_3', 'items' => 'GitHub Actions Secrets, UFW, Logrotate & Restore Testing', 'url' => 'learn.php?c=devops&p=devops_deploy_checklist', 'exam' => 'exam.php?track=devops'],
            ],
            'data_analytics' => [
                ['badge' => 'Tahap 1: Excel & Cleaning', 'title' => 'Rumus Bisnis Excel (SUMIFS, XLOOKUP, Pivot) & Cleaning', 'desc' => 'Mengolah data penjualan & keuangan kantor dengan rumus otomatis bebas error `#N/A`.', 'skill' => 'rm_da_1', 'items' => 'SUMIFS, COUNTIFS, XLOOKUP, PivotTable & TRIM Cleaning', 'url' => 'learn.php?c=data_analytics&p=da_excel_pivot_lookup'],
                ['badge' => 'Tahap 2: SQL & Pandas', 'title' => 'SQL Analytics (CASE WHEN, Window Function) & Pandas', 'desc' => 'Segmentasi pelanggan, ranking Top-N, analisis cohort, serta eksplorasi Python Pandas.', 'skill' => 'rm_da_2', 'items' => 'CASE WHEN, ROW_NUMBER() OVER, Pandas DataFrame & Median/IQR', 'url' => 'learn.php?c=data_analytics&p=da_sql_kpi_cohort'],
                ['badge' => 'Tahap 3: BI Dashboard', 'title' => 'Visualisasi Data, Looker Studio / Power BI & Storytelling', 'desc' => 'Menyusun dashboard KPI eksekutif dan rekomendasi bisnis berbasis RFM & Conversion Funnel.', 'skill' => 'rm_da_3', 'items' => 'Scorecard KPI, Looker Studio/DAX, Data Storytelling & RFM', 'url' => 'learn.php?c=data_analytics&p=da_capstone_dashboard', 'exam' => 'exam.php?track=data_analytics'],
            ],
            'ai_engineering' => [
                ['badge' => 'Tahap 1: LLM & Prompting', 'title' => 'Token, Temperature, Few-Shot & JSON Structured Output', 'desc' => 'Mengendalikan respons model Gemini/GPT menjadi format JSON valid siap pakai di aplikasi.', 'skill' => 'rm_ai_1', 'items' => 'Token Mechanics, Temperature, Chain-of-Thought & JSON Schema', 'url' => 'learn.php?c=ai_engineering&p=ai_structured_output'],
                ['badge' => 'Tahap 2: Backend & RAG', 'title' => 'API Proxy Aman, Embeddings & RAG Anti-Halusinasi', 'desc' => 'Membangun chatbot berbasis dokumen PDF/SOP memakai Semantic Search & Chunk Overlap.', 'skill' => 'rm_ai_2', 'items' => 'Server-side API Key, SSE Streaming, Vector Search & Chunking', 'url' => 'learn.php?c=ai_engineering&p=ai_rag_architecture'],
                ['badge' => 'Tahap 3: Agents & Safety', 'title' => 'Function Calling, Workflow Otomasi & AI Cost Guardrails', 'desc' => 'Menghubungkan AI ke database aman, mencegah Prompt Injection, dan menekan biaya token via caching.', 'skill' => 'rm_ai_3', 'items' => 'Tool Use aman, Prompt Injection Defense, Model Routing & Cache', 'url' => 'learn.php?c=ai_engineering&p=ai_cost_latency', 'exam' => 'exam.php?track=ai_engineering'],
            ],
            'cybersecurity' => [
                ['badge' => 'Tahap 1: OWASP & SQLi', 'title' => 'CIA Triad, OWASP Top 10 & SQL Injection Prevention', 'desc' => 'Menutup celah injeksi database mutlak memakai Prepared Statements dan Whitelist dinamis.', 'skill' => 'rm_sec_1', 'items' => 'Defense-in-Depth, OWASP A01-A03, PDO Prepared & Whitelist', 'url' => 'learn.php?c=cybersecurity&p=sec_sql_injection'],
                ['badge' => 'Tahap 2: Auth & Access', 'title' => 'XSS Escaping, Anti-CSRF, IDOR & Session Hardening', 'desc' => 'Melindungi sesi login (`HttpOnly`, `session_regenerate_id`), menutup IDOR, dan hashing Bcrypt/Argon2.', 'skill' => 'rm_sec_2', 'items' => 'htmlspecialchars, hash_equals CSRF, RBAC Server-Side & password_hash', 'url' => 'learn.php?c=cybersecurity&p=sec_idor_access_control'],
                ['badge' => 'Tahap 3: Hardening & Audit', 'title' => 'Upload Aman Anti-Webshell, Security Headers & Secrets', 'desc' => 'Memblokir akses `.env`/`.git` di Nginx, validasi MIME upload, CSP/HSTS, dan respons insiden.', 'skill' => 'rm_sec_3', 'items' => 'finfo MIME Upload, SSRF Guard, HSTS/CSP & Key Rotation', 'url' => 'learn.php?c=cybersecurity&p=sec_incident_hardening', 'exam' => 'exam.php?track=cybersecurity'],
            ],
        ];
        foreach ($extraRoadmaps as $rKey => $rStages): ?>
        <section id="path-<?= $rKey ?>" class="roadmap-path-section" style="<?= ($activePath === $rKey) ? '' : 'display:none;' ?>">
            <div class="timeline-container">
                <?php foreach ($rStages as $sIdx => $st): ?>
                    <div class="timeline-step">
                        <div class="timeline-node"><?= ($sIdx + 1) ?></div>
                        <div class="step-card">
                            <span class="step-badge bg-primary-subtle text-primary-emphasis mb-2 d-inline-block"><?= htmlspecialchars($st['badge']) ?></span>
                            <h4 class="fw-bold text-navy mb-2"><?= htmlspecialchars($st['title']) ?></h4>
                            <p class="text-muted small mb-3"><?= htmlspecialchars($st['desc']) ?></p>
                            <label class="skill-item">
                                <input type="checkbox" class="skill-checkbox" data-skill="<?= htmlspecialchars($st['skill']) ?>">
                                <span><?= htmlspecialchars($st['items']) ?></span>
                            </label>
                            <div class="d-flex flex-wrap gap-2 mt-3">
                                <a href="<?= htmlspecialchars($st['url']) ?>" class="btn btn-sm btn-outline-navy rounded-pill fw-semibold" style="border-color: #0d2e5c; color: #0d2e5c; font-size: 0.8rem;">
                                    <i class="fa-solid fa-graduation-cap me-1 text-warning"></i> Pelajari Modul &raquo;
                                </a>
                                <?php if (!empty($st['exam'])): ?>
                                    <a href="<?= htmlspecialchars($st['exam']) ?>" class="btn btn-sm btn-warning rounded-pill fw-bold text-navy" style="font-size: 0.8rem;">
                                        <i class="fa-solid fa-award me-1"></i> Ambil Ujian Sertifikasi &raquo;
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endforeach; ?>

    </main>

    <?php include __DIR__ . '/includes/footer.php'; ?>

    <!-- INTERACTIVE ROADMAP SCRIPT -->
    <script>
        const pathData = {
            frontend: {
                title: "Jalur Frontend Web Developer",
                desc: "Menguasai pembangunan antarmuka web interaktif yang modern, estetik, dan responsif."
            },
            backend: {
                title: "Jalur Backend Web Developer",
                desc: "Membangun logika bisnis sisi server, relasi basis data SQL, dan RESTful API berkeamanan tinggi."
            },
            fullstack: {
                title: "Jalur Fullstack Web Developer",
                desc: "Mengintegrasikan antarmuka frontend, logika backend, database, hingga live cloud deployment."
            },
            python: {
                title: "Jalur Python, Data Science & AI Developer",
                desc: "Menguasai fondasi Python 3.12, OOP, Algoritma DSA, Manipulasi Data, Matplotlib, hingga Machine Learning prediktif."
            },
            java: {
                title: "Jalur Java Enterprise & Backend Developer",
                desc: "Menguasai Java 21 LTS, OOP murni, Collections Framework, I/O Streams, Multithreading, hingga arsitektur Spring Boot."
            },
            cpp: {
                title: "Jalur C++ Systems & Game Developer",
                desc: "Menguasai standar modern C++20, alokasi memori manual, pointer, OOP polimorfik, Standard Template Library (STL), dan fondasi game engine."
            },
            mobile: {
                title: "Jalur Mobile App Developer (Flutter & Dart)",
                desc: "Membangun aplikasi mobile cross-platform Android dan iOS dari satu basis kode."
            },
            uiux: {
                title: "Jalur UI/UX Designer",
                desc: "Merancang pengalaman pengguna (UX) dan antarmuka visual (UI) modern menggunakan Figma."
            },
            qa: {
                title: "Jalur QA & Software Test Engineer",
                desc: "Menjaga kualitas perangkat lunak dari Manual Testing ISTQB, API Postman, Playwright E2E hingga CI/CD Quality Gates."
            },
            git: {
                title: "Jalur Git, GitHub & Kolaborasi Tim",
                desc: "Menguasai version control, branching, penyelesaian merge conflict, dan alur Pull Request profesional."
            },
            laravel: {
                title: "Jalur Laravel 11, REST API & Express.js",
                desc: "Membangun aplikasi web & API modern dengan arsitektur MVC, Eloquent ORM, Sanctum, Queue, dan Express.js."
            },
            devops: {
                title: "Jalur DevOps Dasar, Linux, Docker & VPS Nginx",
                desc: "Mengelola server Linux Ubuntu, Reverse Proxy Nginx + SSL HTTPS, Docker Compose, CI/CD, dan keamanan VPS."
            },
            data_analytics: {
                title: "Jalur Data Analytics & Business Intelligence",
                desc: "Mengubah data mentah bisnis menjadi wawasan lewat Excel lanjutan, SQL Analytics, Python Pandas, dan dashboard BI."
            },
            ai_engineering: {
                title: "Jalur AI Engineering & Otomasi Workflow LLM",
                desc: "Merancang prompt terstruktur JSON, integrasi API Gemini/OpenAI aman, arsitektur RAG, dan Tool Calling."
            },
            cybersecurity: {
                title: "Jalur Cybersecurity Dasar & Secure Coding (OWASP)",
                desc: "Mengamankan autentikasi, SQL/XSS/CSRF, IDOR, upload file, serta server hardening berstandar OWASP."
            }
        };

        let currentActivePath = '<?= $activePath ?>';

        function switchPath(pathKey) {
            currentActivePath = pathKey;
            
            // Update tabs
            document.querySelectorAll('.path-tab-btn').forEach(btn => btn.classList.remove('active'));
            event.currentTarget.classList.add('active');
            try { event.currentTarget.scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' }); } catch(e){}

            // Hide all sections, show active
            document.querySelectorAll('.roadmap-path-section').forEach(sec => sec.style.display = 'none');
            const targetSec = document.getElementById('path-' + pathKey);
            if (targetSec) targetSec.style.display = 'block';

            // Update title & desc
            if (pathData[pathKey]) {
                document.getElementById('pathTitle').textContent = pathData[pathKey].title;
                document.getElementById('pathDescription').textContent = pathData[pathKey].desc;
            }

            // Update URL without reload
            window.history.replaceState(null, null, '?path=' + pathKey);

            // Recalculate progress for this path
            updatePathProgress();
        }

        function updatePathProgress() {
            const activeSection = document.getElementById('path-' + currentActivePath);
            if (!activeSection) return;

            const checkboxes = activeSection.querySelectorAll('.skill-checkbox');
            const total = checkboxes.length;
            let checked = 0;

            checkboxes.forEach(cb => {
                const key = 'skillance_roadmap_' + cb.dataset.skill;
                if (localStorage.getItem(key) === 'true') {
                    cb.checked = true;
                    checked++;
                    // Mark step card if all checked
                    const card = cb.closest('.timeline-step');
                    if (card) card.classList.add('has-progress');
                } else {
                    cb.checked = false;
                }
            });

            const percent = total > 0 ? Math.round((checked / total) * 100) : 0;
            document.getElementById('progressBarFill').style.width = percent + '%';
            document.getElementById('progressPercentage').textContent = percent + '%';
            document.getElementById('progressCount').textContent = checked + ' dari ' + total + ' kompetensi terselesaikan';
        }

        // Attach event listener to all checkboxes
        document.querySelectorAll('.skill-checkbox').forEach(cb => {
            cb.addEventListener('change', function() {
                const key = 'skillance_roadmap_' + this.dataset.skill;
                if (this.checked) {
                    localStorage.setItem(key, 'true');
                } else {
                    localStorage.removeItem(key);
                }
                updatePathProgress();
            });
        });

        function resetChecklist() {
            if (confirm('Apakah Anda yakin ingin mereset seluruh kemajuan checklist belajar pada jalur ini?')) {
                const activeSection = document.getElementById('path-' + currentActivePath);
                if (activeSection) {
                    activeSection.querySelectorAll('.skill-checkbox').forEach(cb => {
                        localStorage.removeItem('skillance_roadmap_' + cb.dataset.skill);
                        cb.checked = false;
                    });
                }
                updatePathProgress();
            }
        }

        // Horizontal mouse wheel scrolling for path-nav-container on desktop
        const pathNav = document.querySelector('.path-nav-container');
        if (pathNav) {
            pathNav.addEventListener('wheel', (e) => {
                if (e.deltaY !== 0) {
                    e.preventDefault();
                    pathNav.scrollLeft += e.deltaY;
                }
            }, { passive: false });
        }

        // Initial progress calculation on page load & center active tab
        document.addEventListener('DOMContentLoaded', () => {
            updatePathProgress();
            const activeTab = document.querySelector('.path-tab-btn.active');
            if (activeTab && pathNav) {
                try {
                    activeTab.scrollIntoView({ behavior: 'instant', inline: 'center', block: 'nearest' });
                } catch(e) {}
            }
        });
    </script>
<?php include_once __DIR__ . '/includes/spotlight_modal.php'; ?>
<script src="assets/js/spotlight.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
