<?php
session_start();
require_once __DIR__ . '/tutorials_data.php';
require_once __DIR__ . '/includes/challenge_engine.php';

$userId = $_SESSION['user_id'] ?? null;
$userName = $_SESSION['user_name'] ?? 'Tamu Mahasiswa';
$userEmail = $_SESSION['user_email'] ?? '';
$userType = $_SESSION['user_type'] ?? 'student';
$avatarUrl = $_SESSION['user_photo'] ?? ('https://ui-avatars.com/api/?name=' . urlencode($userName) . '&background=0d2e5c&color=fff');
$isLoggedIn = !empty($userId);

// Get current course & topic
$currentCourse = $_GET['c'] ?? 'html';
if (!isset($tutorials[$currentCourse])) {
    $currentCourse = 'html';
}

$courseData = $tutorials[$currentCourse];
$topics = $courseData['topics'];
$topicKeys = array_keys($topics);

$currentTopicKey = $_GET['p'] ?? $topicKeys[0];
if (!isset($topics[$currentTopicKey])) {
    $currentTopicKey = $topicKeys[0];
}

$currentTopic = $topics[$currentTopicKey];
$challengeData = getSkillanceChallenge($currentCourse, $currentTopicKey, $currentTopic);

// Determine Previous and Next topics
$currentIndex = array_search($currentTopicKey, $topicKeys);
$prevTopicKey = ($currentIndex > 0) ? $topicKeys[$currentIndex - 1] : null;
$nextTopicKey = ($currentIndex < count($topicKeys) - 1) ? $topicKeys[$currentIndex + 1] : null;

// SEO Metadata Configuration
$ogMap = [
    'flutter' => 'https://academy.skillance.cloud/assets/img/og-flutter.png',
    'uiux'    => 'https://academy.skillance.cloud/assets/img/og-uiux.png',
    'qa'      => 'https://academy.skillance.cloud/assets/img/og-learn.png',
    'git'     => 'https://academy.skillance.cloud/assets/img/og-learn.png',
    'laravel' => 'https://academy.skillance.cloud/assets/img/og-learn.png',
    'devops'  => 'https://academy.skillance.cloud/assets/img/og-learn.png',
    'data_analytics' => 'https://academy.skillance.cloud/assets/img/og-learn.png',
    'ai_engineering' => 'https://academy.skillance.cloud/assets/img/og-learn.png',
    'cybersecurity'  => 'https://academy.skillance.cloud/assets/img/og-learn.png',
];
$seoOgImage = $ogMap[$currentCourse] ?? 'https://academy.skillance.cloud/assets/img/og-learn.png';
$seoTitle = $currentTopic['title'] . ' - Tutorial ' . $courseData['name'] . ' | Skillance Academy';
$cleanSummary = !empty($currentTopic['summary']) ? strip_tags($currentTopic['summary']) : ('Pelajari materi ' . $currentTopic['title'] . ' pada kursus ' . $courseData['name'] . ' di Skillance Academy Indonesia.');
$seoDesc = mb_substr($cleanSummary, 0, 160);
$seoCanonical = 'https://academy.skillance.cloud/learn.php?c=' . urlencode($currentCourse) . '&p=' . urlencode($currentTopicKey);
$seoKeywords = 'tutorial ' . strtolower($courseData['name']) . ', belajar ' . strtolower($currentTopic['title']) . ', koding indonesia, modul skpi, skillance academy';
$seoType = 'article';
$seoBreadcrumbs = [
    ['name' => 'Beranda', 'url' => 'https://academy.skillance.cloud/index.php'],
    ['name' => $courseData['name'], 'url' => 'https://academy.skillance.cloud/learn.php?c=' . urlencode($currentCourse)],
    ['name' => $currentTopic['title'], 'url' => $seoCanonical]
];
$seoCustomSchemaJson = json_encode([
    '@type' => 'TechArticle',
    '@id' => $seoCanonical . '#article',
    'headline' => $currentTopic['title'] . ' - ' . $courseData['name'],
    'description' => $seoDesc,
    'url' => $seoCanonical,
    'image' => $seoOgImage,
    'datePublished' => '2026-01-01',
    'dateModified' => '2026-11-07',
    'author' => [
        '@type' => 'Person',
        'name' => 'Muh Arsyad Ramsi',
        'jobTitle' => 'Head of Curriculum & Technology'
    ],
    'publisher' => [
        '@id' => 'https://academy.skillance.cloud/#organization'
    ],
    'mainEntityOfPage' => [
        '@type' => 'WebPage',
        '@id' => $seoCanonical
    ],
    'about' => [
        '@type' => 'Course',
        'name' => $courseData['name'],
        'description' => 'Silabus dan kurikulum terstruktur ' . $courseData['name'] . ' Skillance Academy Indonesia'
    ]
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- MASTER ENTERPRISE SEO & OPEN GRAPH -->
    <?php include __DIR__ . '/includes/seo_meta.php'; ?>
    
    <!-- Google Fonts & Bootstrap -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Fira+Code:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/themes/prism.min.css">

    <style>
        :root {
            --navy: #0d2e5c;
            --navy-dark: #071a35;
            --gold: #fca311;
            --w3-green: #04AA6D;
            --w3-green-hover: #038d5a;
            --sidebar-bg: #f8fafc;
            --content-max-w: 880px;
        }

        .bg-opacity-10 { --bs-bg-opacity: 0.10 !important; }
        .bg-opacity-15 { --bs-bg-opacity: 0.15 !important; }
        .bg-opacity-20 { --bs-bg-opacity: 0.20 !important; }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, sans-serif;
            background-color: #ffffff;
            color: #1e293b;
            margin: 0;
            padding: 0;
        }

        /* Top Bar */
        .top-hub-bar {
            background-color: var(--navy-dark);
            color: #cbd5e1;
            font-size: 0.78rem;
            padding: 6px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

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

        /* Course Sub-Navbar (Skillance Modern Style) */
        .course-subnav {
            background-color: var(--navy);
            overflow-x: auto;
            white-space: nowrap;
            scrollbar-width: thin;
        }
        .course-subnav::-webkit-scrollbar {
            height: 4px;
        }
        .course-subnav::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.3);
        }
        .course-nav-link {
            display: inline-block;
            padding: 10px 18px;
            color: #cbd5e1;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            transition: all 0.2s;
        }
        .course-nav-link:hover {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.1);
        }
        .course-nav-link.active {
            color: var(--navy);
            background-color: var(--gold);
        }

        /* Layout Container */
        .learn-container {
            display: flex;
            min-height: calc(100vh - 120px);
        }

        /* Left Sidebar (Topics Menu) */
        .learn-sidebar {
            width: 260px;
            background-color: var(--sidebar-bg);
            border-right: 1px solid #e2e8f0;
            flex-shrink: 0;
            height: calc(100vh - 120px);
            position: sticky;
            top: 102px;
            overflow-y: auto;
            padding: 20px 0;
        }
        .sidebar-category-heading {
            padding: 12px 20px 6px 20px;
            font-size: 0.78rem;
            font-weight: 800;
            color: var(--navy);
            text-transform: uppercase;
            letter-spacing: 0.6px;
            background-color: #f1f5f9;
            border-top: 1px solid #e2e8f0;
            border-bottom: 1px solid #e2e8f0;
            margin-top: 10px;
            margin-bottom: 4px;
        }
        .sidebar-category-heading:first-of-type {
            border-top: none;
            margin-top: 0;
        }
        .sidebar-header {
            padding: 0 20px 12px 20px;
            font-size: 0.95rem;
            font-weight: 800;
            color: var(--navy);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 1px solid #e2e8f0;
            margin-bottom: 8px;
        }
        .topic-link {
            display: block;
            padding: 8px 20px;
            color: #475569;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
            transition: all 0.15s;
            border-left: 4px solid transparent;
        }
        .topic-link:hover {
            background-color: #e2e8f0;
            color: var(--navy);
        }
        .topic-link.active {
            background-color: #e0f2fe;
            color: var(--navy);
            border-left-color: var(--w3-green);
            font-weight: 700;
        }

        /* Main Content Area */
        .learn-content {
            flex-grow: 1;
            padding: 35px 40px;
            max-width: var(--content-max-w);
        }
        /* Mobile Topic Bar & Drawer */
        .mobile-topics-bar {
            background-color: var(--navy-dark);
            padding: 10px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            position: sticky;
            top: 56px;
            z-index: 1015;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.12);
        }
        .btn-toggle-sidebar {
            background: #0d2e5c;
            color: #ffffff;
            border: 1px solid rgba(252, 163, 17, 0.5);
            border-radius: 8px;
            padding: 7px 14px;
            font-size: 0.82rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            cursor: pointer;
            white-space: nowrap;
            transition: all 0.2s;
        }
        .btn-toggle-sidebar:hover {
            background: #1e3a8a;
            border-color: var(--gold);
        }
        .mobile-active-topic {
            color: #cbd5e1;
            font-size: 0.8rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 6px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .active-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background-color: #4ade80;
            flex-shrink: 0;
            display: inline-block;
        }
        .sidebar-backdrop {
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(15, 23, 42, 0.65);
            backdrop-filter: blur(3px);
            z-index: 2040;
            display: none;
            opacity: 0;
            transition: opacity 0.25s ease;
        }
        .sidebar-backdrop.show {
            display: block;
            opacity: 1;
        }
        .sidebar-mobile-header {
            display: none;
        }

        /* Mobile & Tablet Optimizations */
        @media (max-width: 991px) {
            .course-subnav {
                -webkit-overflow-scrolling: touch;
                scrollbar-width: none;
            }
            .course-subnav::-webkit-scrollbar {
                display: none;
            }
            .learn-sidebar {
                display: block !important;
                position: fixed !important;
                top: 0 !important;
                left: -320px !important;
                width: 300px !important;
                max-width: 85vw !important;
                height: 100vh !important;
                z-index: 2050 !important;
                background: #ffffff !important;
                box-shadow: 4px 0 25px rgba(0, 0, 0, 0.25) !important;
                transition: left 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
                padding-top: 0 !important;
                overflow-y: auto !important;
            }
            .learn-sidebar.open {
                left: 0 !important;
            }
            .sidebar-mobile-header {
                display: flex !important;
                background-color: #f8fafc;
            }
            .learn-content {
                padding: 20px 16px;
                max-width: 100%;
                overflow-x: hidden;
            }
            .topic-heading {
                font-size: 1.55rem;
                line-height: 1.3;
            }
            .nav-buttons-bar {
                gap: 8px;
            }
            .btn-w3-nav {
                flex: 1;
                justify-content: center;
                padding: 10px 14px;
                font-size: 0.82rem;
            }
            .skillance-code-box {
                padding: 14px;
                border-radius: 8px;
            }
            .btn-tryit {
                width: 100%;
                justify-content: center;
                padding: 12px 18px;
            }
            .completion-bar {
                flex-direction: column;
                gap: 12px;
                align-items: stretch !important;
                text-align: center;
            }
            .completion-bar button {
                width: 100%;
                justify-content: center;
            }
        }

        /* Nav Buttons Bar */
        .nav-buttons-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 20px 0 30px 0;
        }
        .btn-w3-nav {
            background-color: var(--w3-green);
            color: white;
            font-weight: 700;
            font-size: 0.85rem;
            padding: 8px 20px;
            border-radius: 6px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border: none;
            transition: background 0.2s;
        }
        .btn-w3-nav:hover {
            background-color: var(--w3-green-hover);
            color: white;
        }
        .btn-w3-nav.disabled {
            background-color: #cbd5e1;
            pointer-events: none;
        }

        /* Typography & Headings */
        .topic-heading {
            font-size: 2rem;
            font-weight: 800;
            color: var(--navy);
            margin-bottom: 12px;
        }
        .learn-content p {
            line-height: 1.8;
            font-size: 0.95rem;
            color: #334155;
        }
        .learn-content h4 {
            font-weight: 700;
            color: var(--navy);
            margin-top: 30px;
            margin-bottom: 15px;
            font-size: 1.25rem;
        }

        /* Skillance Code Example Box */
        .skillance-code-box {
            background-color: #f1f5f9;
            border-left: 5px solid var(--w3-green);
            padding: 20px;
            margin: 25px 0;
            border-radius: 0 10px 10px 0;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }
        .skillance-code-header {
            font-weight: 700;
            font-size: 1.05rem;
            color: var(--navy);
            margin-bottom: 12px;
        }
        .skillance-code-wrapper {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 16px;
            font-family: 'Fira Code', monospace;
            font-size: 0.88rem;
            line-height: 1.6;
            margin-bottom: 15px;
            overflow-x: auto;
            color: #0f172a;
        }
        .skillance-code-wrapper pre {
            background: transparent !important;
            padding: 0 !important;
            margin: 0 !important;
            border: none !important;
        }
        .skillance-code-wrapper code {
            font-family: 'Fira Code', monospace !important;
            background: transparent !important;
            text-shadow: none !important;
        }
        .btn-tryit {
            background-color: var(--w3-green);
            color: white;
            font-weight: 700;
            font-size: 0.88rem;
            padding: 10px 22px;
            border-radius: 6px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 2px 5px rgba(4, 170, 109, 0.2);
            transition: all 0.2s;
        }
        .btn-tryit:hover {
            background-color: var(--w3-green-hover);
            color: white;
            transform: translateY(-1px);
        }

        /* Quiz Box */
        .w3-quiz-box {
            background-color: #fffdf5;
            border: 1px solid #fde68a;
            border-radius: 10px;
            padding: 22px;
            margin: 30px 0;
        }
        .quiz-title {
            font-weight: 800;
            color: #78350f;
            font-size: 1rem;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Completion Bar */
        .completion-bar {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 35px 0;
        }

        /* Social Share Widget */
        .share-lesson-box {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 20px 24px;
            margin: 25px 0 35px 0;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }
        .btn-whatsapp {
            background-color: #25D366;
            color: #ffffff;
            border: none;
        }
        .btn-whatsapp:hover {
            background-color: #1eb857;
            color: #ffffff;
        }
        .btn-telegram {
            background-color: #229ED9;
            color: #ffffff;
            border: none;
        }
        .btn-telegram:hover {
            background-color: #1b85b8;
            color: #ffffff;
        }
        .btn-linkedin {
            background-color: #0A66C2;
            color: #ffffff;
            border: none;
        }
        .btn-linkedin:hover {
            background-color: #084e96;
            color: #ffffff;
        }
        .btn-x-twitter {
            background-color: #0f1419;
            color: #ffffff;
            border: none;
        }
        .btn-x-twitter:hover {
            background-color: #000000;
            color: #ffffff;
        }
        .btn-copy-link {
            background-color: #ffffff;
            color: #0d2e5c;
            border: 1px solid #cbd5e1;
        }
        .btn-copy-link:hover {
            background-color: #f1f5f9;
            color: #071a35;
        }
    </style>
</head>
<body>

    <?php
    $activeNav = 'learn';
    $showSubnav = true;
    $currentCourse = $currentCourse;
    include __DIR__ . '/includes/navbar.php';
    ?>

    <!-- MOBILE TOPIC TOGGLE BAR -->
    <div class="mobile-topics-bar d-lg-none">
        <button class="btn-toggle-sidebar" onclick="toggleSidebar(true)">
            <i class="fa-solid fa-bars me-2 text-warning"></i>
            <span>Daftar Materi (<?= count($topics) ?>)</span>
        </button>
        <div class="mobile-active-topic text-truncate">
            <span class="active-dot"></span>
            <span><?= htmlspecialchars($currentTopic['title']) ?></span>
        </div>
    </div>

    <!-- BACKDROP FOR MOBILE SIDEBAR -->
    <div id="sidebarBackdrop" class="sidebar-backdrop d-lg-none" onclick="toggleSidebar(false)"></div>

    <!-- MAIN LAYOUT -->
    <div class="learn-container">
        
        <!-- LEFT SIDEBAR: TOPIC LIST -->
        <aside id="learnSidebar" class="learn-sidebar">
            <div class="sidebar-mobile-header d-flex justify-content-between align-items-center p-3 border-bottom">
                <span class="fw-bold text-navy" style="font-size: 0.92rem;">
                    <i class="<?= $courseData['icon'] ?> me-2" style="color: <?= $courseData['color'] ?>;"></i>
                    <?= htmlspecialchars($courseData['name']) ?>
                </span>
                <button type="button" class="btn-close text-reset" onclick="toggleSidebar(false)" aria-label="Tutup"></button>
            </div>
            <div class="sidebar-header">
                <i class="<?= $courseData['icon'] ?> me-2" style="color: <?= $courseData['color'] ?>;"></i>
                <?= htmlspecialchars($courseData['name']) ?>
            </div>
            
            <!-- SOLOLEARN CERTIFICATE SIDEBAR BADGE -->
            <?php
            $freeCoursesList = ['html', 'css', 'javascript', 'php'];
            $isCurrentCourseFree = in_array($currentCourse, $freeCoursesList);
            ?>
            <div class="px-3 py-2 mx-2 my-2 rounded-3 text-center shadow-sm" style="background: linear-gradient(135deg, #0d2e5c, #071a35); border: 1px solid <?= $isCurrentCourseFree ? '#04AA6D' : 'rgba(252, 163, 17, 0.35)' ?>;">
                <div class="small fw-bold" style="font-size: 0.78rem; color: <?= $isCurrentCourseFree ? '#4ade80' : '#fca311' ?>;">
                    <i class="fa-solid fa-graduation-cap me-1"></i> Sertifikat Resmi <?= htmlspecialchars($courseData['short_name'] ?? $courseData['name']) ?>
                </div>
                <?php if ($isCurrentCourseFree): ?>
                    <div class="text-white-50 my-1" style="font-size: 0.72rem;">Klaim: <strong class="text-success">GRATIS</strong> (Wajib Ujian)</div>
                    <a href="exam.php?track=<?= urlencode($currentCourse) ?>" class="btn btn-success btn-sm w-100 fw-bold rounded-pill text-white py-1 shadow-xs" style="font-size: 0.74rem; background-color: #04AA6D !important;">
                        <i class="fa-solid fa-gift me-1"></i> Ujian & Klaim Gratis &raquo;
                    </a>
                <?php else: ?>
                    <div class="text-white-50 my-1" style="font-size: 0.72rem;">Khusus Mahasiswa: <strong class="text-warning">Rp 19.000</strong></div>
                    <a href="exam.php?track=<?= urlencode($currentCourse) ?>" class="btn btn-warning btn-sm w-100 fw-bold rounded-pill text-navy py-1" style="font-size: 0.74rem;">
                        Ambil Sertifikat &raquo;
                    </a>
                <?php endif; ?>
            </div>
            <nav>
                <?php if (!empty($courseData['categories'])): ?>
                    <?php foreach ($courseData['categories'] as $catName => $catTopics): ?>
                        <div class="sidebar-category-heading"><?= htmlspecialchars($catName) ?></div>
                        <?php foreach ($catTopics as $tKey => $top): ?>
                            <a href="learn.php?c=<?= urlencode($currentCourse) ?>&p=<?= urlencode($tKey) ?>" 
                               class="topic-link <?= ($tKey === $currentTopicKey) ? 'active' : '' ?>"
                               id="topic-link-<?= htmlspecialchars($tKey) ?>">
                                <?= htmlspecialchars($top['title']) ?>
                            </a>
                        <?php endforeach; ?>
                    <?php endforeach; ?>
                <?php else: ?>
                    <?php foreach ($topics as $tKey => $top): ?>
                        <a href="learn.php?c=<?= urlencode($currentCourse) ?>&p=<?= urlencode($tKey) ?>" 
                           class="topic-link <?= ($tKey === $currentTopicKey) ? 'active' : '' ?>"
                           id="topic-link-<?= htmlspecialchars($tKey) ?>">
                            <?= htmlspecialchars($top['title']) ?>
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </nav>
        </aside>

        <!-- MAIN READING CONTENT -->
        <main class="learn-content">
            
            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb" class="mb-2">
                <ol class="breadcrumb small text-muted">
                    <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none text-muted">Akademi</a></li>
                    <li class="breadcrumb-item"><a href="learn.php?c=<?= urlencode($currentCourse) ?>" class="text-decoration-none text-navy fw-semibold"><?= htmlspecialchars($courseData['name']) ?></a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($currentTopic['title']) ?></li>
                </ol>
            </nav>

            <h1 class="topic-heading mb-2"><?= htmlspecialchars($currentTopic['title']) ?></h1>

            <?php
            $rawLessonText = strip_tags(($currentTopic['content'] ?? '') . ' ' . ($currentTopic['explanation'] ?? ''));
            $lessonWordCount = str_word_count($rawLessonText);
            $estLessonMinutes = max(2, ceil($lessonWordCount / 140));
            ?>
            <!-- LESSON READING METADATA & FONT SIZE ADJUSTER -->
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 py-2 px-3 bg-light rounded-3 mb-3 border">
                <div class="d-flex align-items-center gap-2 small text-muted">
                    <span><i class="fa-regular fa-clock text-primary me-1"></i> Estimasi: <strong>~<?= $estLessonMinutes ?> menit</strong> baca</span>
                    <span class="text-black-50">&bull;</span>
                    <span><i class="fa-solid fa-layer-group text-warning me-1"></i> Modul <strong><?= htmlspecialchars($courseData['name']) ?></strong></span>
                    <?php if (!empty($currentTopic['quiz'])): ?>
                        <span class="text-black-50 d-none d-sm-inline">&bull;</span>
                        <span class="d-none d-sm-inline"><i class="fa-solid fa-circle-question text-success me-1"></i> Ada Kuis Singkat</span>
                    <?php endif; ?>
                </div>
                <div class="d-flex align-items-center gap-1 font-resizer-bar">
                    <button type="button" id="btnAudioNarrate" class="btn btn-sm btn-outline-primary rounded-pill px-2 py-0 d-inline-flex align-items-center gap-1" onclick="toggleAudioNarration()" title="Dengarkan narasi audio materi ini" style="font-size: 0.74rem;">
                        <i class="fa-solid fa-volume-high" id="audioIcon"></i> <span id="audioText">Dengarkan</span>
                    </button>
                    <span class="small text-muted ms-2 me-1 d-none d-sm-inline" style="font-size: 0.74rem;">Ukuran Teks:</span>
                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-2 py-0" onclick="adjustLessonFontSize('small')" title="Ukuran Teks Lebih Kecil" style="font-size: 0.74rem;">A-</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-2 py-0" onclick="adjustLessonFontSize('normal')" title="Ukuran Teks Standar" style="font-size: 0.74rem;">Normal</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-2 py-0" onclick="adjustLessonFontSize('large')" title="Ukuran Teks Lebih Besar" style="font-size: 0.74rem;">A+</button>
                </div>
            </div>

            <!-- Top Nav Buttons -->
            <div class="nav-buttons-bar d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <?php if ($prevTopicKey): ?>
                        <a href="learn.php?c=<?= urlencode($currentCourse) ?>&p=<?= urlencode($prevTopicKey) ?>" class="btn-w3-nav">
                            &laquo; Sebelumnya
                        </a>
                    <?php else: ?>
                        <span class="btn-w3-nav disabled">&laquo; Sebelumnya</span>
                    <?php endif; ?>

                    <?php if ($nextTopicKey): ?>
                        <a href="learn.php?c=<?= urlencode($currentCourse) ?>&p=<?= urlencode($nextTopicKey) ?>" class="btn-w3-nav ms-1">
                            Berikutnya &raquo;
                        </a>
                    <?php else: ?>
                        <span class="btn-w3-nav disabled ms-1">Berikutnya &raquo;</span>
                    <?php endif; ?>
                </div>

                <div class="d-flex flex-wrap align-items-center gap-2">
                    <a href="cheatsheet.php?c=<?= urlencode($currentCourse) ?>&p=<?= urlencode($currentTopicKey) ?>" target="_blank" class="btn btn-sm btn-outline-primary fw-bold rounded-pill px-3 py-1 shadow-sm d-inline-flex align-items-center gap-1" title="Unduh atau Cetak Rangkuman 1 Halaman (PDF)">
                        <i class="fa-solid fa-file-pdf text-danger"></i> <span>Cheat Sheet PDF</span>
                    </a>
                    <a href="exam.php?track=<?= urlencode($currentCourse) ?>" class="btn btn-sm <?= $isCurrentCourseFree ? 'btn-outline-success text-success' : 'btn-outline-warning text-dark' ?> fw-bold rounded-pill px-3 py-1 shadow-sm d-inline-flex align-items-center gap-1" style="<?= $isCurrentCourseFree ? 'background-color: #f0fdf4; border-color: #04AA6D;' : 'background-color: #fffbeb; border-color: #fca311;' ?>" title="<?= $isCurrentCourseFree ? 'Ujian & Klaim Sertifikat Resmi Gratis' : 'Ambil Ujian & Sertifikat Resmi SoloLearn-Style' ?>">
                        <i class="fa-solid fa-graduation-cap <?= $isCurrentCourseFree ? 'text-success' : 'text-warning' ?>"></i> <span>Sertifikat Kelulusan Resmi (<?= $isCurrentCourseFree ? 'Gratis' : 'Rp 19.000' ?>)</span>
                    </a>
                </div>
            </div>

            <hr class="text-muted my-3">

            <!-- Explanation Content -->
            <div class="article-body">
                <?= $currentTopic['content'] ?>
            </div>

            <!-- Skillance Interactive Code Example -->
            <?php if (!empty($currentTopic['example_code'])): ?>
                <?php
                    $prismLangMap = [
                        'html' => 'html',
                        'css' => 'css',
                        'javascript' => 'javascript',
                        'js' => 'javascript',
                        'php' => 'php',
                        'sql' => 'sql',
                        'python' => 'python',
                        'java' => 'java',
                        'cpp' => 'cpp',
                        'flutter' => 'dart',
                        'vue' => 'html',
                        'jquery' => 'javascript',
                        'qa' => 'html',
                        'git' => 'html',
                        'laravel' => 'html',
                        'devops' => 'html',
                        'data_analytics' => 'html',
                        'ai_engineering' => 'html',
                        'cybersecurity' => 'html',
                    ];
                    $codeLangClass = $prismLangMap[$currentCourse] ?? 'html';
                ?>
                <div class="skillance-code-box">
                    <div class="skillance-code-header">
                        <i class="fa-solid fa-code text-success me-2"></i><?= htmlspecialchars($currentTopic['example_title']) ?>:
                    </div>
                    <div class="skillance-code-wrapper">
                        <pre class="m-0"><code class="language-<?= $codeLangClass ?>"><?= htmlspecialchars($currentTopic['example_code']) ?></code></pre>
                    </div>
                    <a href="tryit.php?c=<?= urlencode($currentCourse) ?>&p=<?= urlencode($currentTopicKey) ?>" target="_blank" class="btn-tryit">
                        <i class="fa-solid fa-bolt"></i> Coba Sendiri (Try it Yourself) &raquo;
                    </a>
                </div>

                <?php if (!empty($currentTopic['explanation'])): ?>
                    <div class="mt-3">
                        <?= $currentTopic['explanation'] ?>
                    </div>
                <?php endif; ?>
            <?php endif; ?>

            <!-- Interactive Knowledge Check (Quiz) -->
            <?php if (!empty($currentTopic['quiz'])): ?>
                <div class="w3-quiz-box">
                    <div class="quiz-title">
                        <i class="fa-solid fa-circle-question text-warning fs-5"></i>
                        <span>Uji Pemahaman Singkat (Test Yourself):</span>
                    </div>
                    <p class="fw-semibold text-dark mb-3"><?= htmlspecialchars($currentTopic['quiz']['q']) ?></p>
                    
                    <div class="d-flex flex-column gap-2 mb-3" id="quizOptionGroup">
                        <?php foreach ($currentTopic['quiz']['options'] as $oIdx => $opt): ?>
                            <button type="button" class="btn btn-outline-secondary text-start p-2 rounded-2 quiz-btn" onclick="checkAnswer(<?= $oIdx ?>, <?= (int)$currentTopic['quiz']['answer'] ?>, '<?= htmlspecialchars(addslashes($currentTopic['quiz']['explanation'])) ?>', this)">
                                <strong><?= chr(65 + $oIdx) ?>.</strong> <?= htmlspecialchars($opt) ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                    <div id="quizResultMsg" class="small p-2 rounded-2" style="display:none;"></div>
                </div>
            <?php endif; ?>

            <!-- INTERACTIVE MINI-CHALLENGE + VERIFIKASI OTOMATIS -->
            <div class="card border-0 rounded-4 shadow-sm mb-4 overflow-hidden" id="miniChallengeCard" style="border: 1px solid #cbd5e1 !important;">
                <div class="px-4 py-3 d-flex flex-wrap justify-content-between align-items-center gap-2 text-white" style="background: linear-gradient(135deg, #071a35 0%, #0d2e5c 100%);">
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-warning text-dark fw-bold rounded-pill px-2 py-1"><i class="fa-solid fa-terminal me-1"></i> Mini-Challenge</span>
                        <h6 class="fw-bold mb-0 text-white"><?= htmlspecialchars($challengeData['title']) ?></h6>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-white bg-opacity-15 text-white border border-white border-opacity-25 rounded-pill px-2 py-1" style="font-size:0.72rem;">
                            Level: <?= htmlspecialchars($challengeData['difficulty']) ?>
                        </span>
                        <span id="challengeSolvedBadge" class="badge bg-success rounded-pill px-2 py-1" style="display:none; font-size:0.72rem;">
                            <i class="fa-solid fa-circle-check me-1"></i> Terverifikasi Lulus
                        </span>
                    </div>
                </div>
                <div class="p-4 bg-white">
                    <p class="small text-secondary mb-3" style="line-height: 1.65;">
                        <?= $challengeData['instructions'] ?>
                    </p>
                    <textarea id="challengeCodeInput" class="form-control font-monospace bg-dark text-light border-0 rounded-3 p-3 mb-3" rows="7" spellcheck="false" style="font-size: 0.85rem; line-height: 1.55;"><?= htmlspecialchars($challengeData['starter_code']) ?></textarea>
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <div class="d-flex flex-wrap gap-2">
                            <button type="button" id="btnVerifyChallenge" onclick="runChallengeVerification()" class="btn btn-success btn-sm fw-bold rounded-pill px-3 py-2 shadow-xs" style="background-color: #04AA6D !important;">
                                <i class="fa-solid fa-play me-1"></i> Verifikasi Jawaban Otomatis
                            </button>
                            <button type="button" onclick="toggleChallengeHint()" class="btn btn-outline-warning text-dark btn-sm fw-semibold rounded-pill px-3 py-2">
                                <i class="fa-regular fa-lightbulb me-1"></i> Petunjuk
                            </button>
                            <button type="button" onclick="showChallengeSolution()" class="btn btn-outline-secondary btn-sm fw-semibold rounded-pill px-3 py-2">
                                <i class="fa-solid fa-key me-1"></i> Lihat Solusi
                            </button>
                        </div>
                        <button type="button" onclick="resetChallengeCode()" class="btn btn-link btn-sm text-muted text-decoration-none p-0">
                            <i class="fa-solid fa-rotate-left me-1"></i> Reset Kode Awal
                        </button>
                    </div>
                    <div id="challengeHintBox" class="alert alert-warning border-0 small py-2 px-3 rounded-3 mb-2" style="display:none;">
                        <i class="fa-solid fa-lightbulb me-1"></i> <strong>Tips:</strong> <?= htmlspecialchars($challengeData['hint']) ?>
                    </div>
                    <div id="challengeOutputBox" class="rounded-3 p-3 small" style="display:none; background:#f8fafc; border:1px solid #e2e8f0;"></div>
                </div>
            </div>

            <!-- CATATAN PRIBADI BELAJAR SISWA -->
            <div class="user-notes-card mb-4 border rounded-3 p-3 bg-white shadow-xs">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fa-solid fa-pen-to-square text-primary"></i>
                        <h6 class="fw-bold text-navy mb-0" style="font-size: 0.92rem;">Catatan Pribadi Topik Ini</h6>
                        <span id="noteSavedBadge" class="badge bg-success-subtle text-success small" style="display:none; font-size: 0.7rem;">
                            <i class="fa-solid fa-check me-1"></i> Tersimpan Otomatis
                        </span>
                    </div>
                    <button type="button" class="btn btn-sm btn-link text-muted text-decoration-none p-0" onclick="toggleNotesCollapse()" style="font-size: 0.78rem;">
                        <span id="notesToggleText"><i class="fa-solid fa-chevron-up"></i> Sembunyikan</span>
                    </button>
                </div>
                <div id="notesCollapseArea">
                    <textarea id="lessonUserNotes" class="form-control form-control-sm border-light-subtle rounded-2 font-monospace" rows="3" placeholder="Tulis rangkuman penting, rumus koding, atau catatan belajar Anda di sini... (Otomatis tersimpan di browser Anda)"></textarea>
                    <div class="d-flex flex-wrap justify-content-between align-items-center mt-2 gap-2">
                        <small class="text-muted" style="font-size: 0.72rem;"><i class="fa-solid fa-lock me-1"></i> Catatan ini bersifat privat dan tersimpan aman di perangkat Anda.</small>
                        <div class="d-flex gap-1">
                            <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-2 py-0" onclick="copyMyNotes()" style="font-size: 0.72rem;">
                                <i class="fa-solid fa-copy me-1"></i> Salin
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-2 py-0" onclick="clearMyNotes()" style="font-size: 0.72rem;">
                                <i class="fa-solid fa-trash-can me-1"></i> Hapus
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Complete Module Check Bar -->
            <div class="completion-bar">
                <div>
                    <h6 class="fw-bold text-navy mb-1"><i class="fa-solid fa-circle-check text-success me-1"></i> Selesaikan Topik Ini</h6>
                    <small class="text-muted">Tandai modul selesai untuk mencatat progres akun Anda.</small>
                </div>
                <button type="button" class="btn btn-sm btn-outline-success fw-bold px-4 py-2 rounded-pill" id="btnMarkComplete" onclick="toggleProgress()">
                    <i class="fa-regular fa-square-check me-1"></i> Tandai Selesai
                </button>
            </div>

            <!-- Bagikan Materi Pembelajaran Ini -->
            <div class="share-lesson-box">
                <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <span class="badge bg-primary-subtle text-primary fw-bold px-2 py-1"><i class="fa-solid fa-share-nodes me-1"></i> Bagikan Materi</span>
                            <span class="badge bg-light text-muted border"><?= htmlspecialchars($courseData['name']) ?></span>
                        </div>
                        <h6 class="fw-bold text-navy mb-1"><?= htmlspecialchars($currentTopic['title']) ?></h6>
                        <p class="text-muted small mb-0">Bagikan modul pembelajaran ini kepada teman kampus, grup belajar, atau media sosial Anda.</p>
                    </div>
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <a href="https://api.whatsapp.com/send?text=<?= urlencode("Halo! Yuk belajar modul *" . $currentTopic['title'] . "* di " . $courseData['name'] . " - Skillance Academy:

" . $seoCanonical) ?>" 
                           target="_blank" rel="noopener noreferrer" 
                           class="btn btn-sm btn-whatsapp fw-semibold px-3 py-2 rounded-3 shadow-xs" title="Bagikan ke WhatsApp">
                            <i class="fa-brands fa-whatsapp fa-lg me-1"></i> WhatsApp
                        </a>
                        <a href="https://t.me/share/url?url=<?= urlencode($seoCanonical) ?>&text=<?= urlencode("Belajar " . $currentTopic['title'] . " di Skillance Academy") ?>" 
                           target="_blank" rel="noopener noreferrer" 
                           class="btn btn-sm btn-telegram fw-semibold px-3 py-2 rounded-3 shadow-xs" title="Bagikan ke Telegram">
                            <i class="fa-brands fa-telegram fa-lg me-1"></i> Telegram
                        </a>
                        <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= urlencode($seoCanonical) ?>" 
                           target="_blank" rel="noopener noreferrer" 
                           class="btn btn-sm btn-linkedin fw-semibold px-3 py-2 rounded-3 shadow-xs" title="Bagikan ke LinkedIn">
                            <i class="fa-brands fa-linkedin-in fa-lg me-1"></i> LinkedIn
                        </a>
                        <a href="https://twitter.com/intent/tweet?text=<?= urlencode("Belajar " . $currentTopic['title'] . " di Skillance Academy:") ?>&url=<?= urlencode($seoCanonical) ?>&hashtags=SkillanceAcademy,Koding" 
                           target="_blank" rel="noopener noreferrer" 
                           class="btn btn-sm btn-x-twitter fw-semibold px-3 py-2 rounded-3 shadow-xs" title="Bagikan ke X">
                            <i class="fa-brands fa-x-twitter fa-lg me-1"></i> X
                        </a>
                        <button type="button" class="btn btn-sm btn-copy-link fw-semibold px-3 py-2 rounded-3" 
                                onclick="copyLessonShareLink('<?= $seoCanonical ?>')" title="Salin Tautan">
                            <i class="fa-solid fa-link me-1"></i> <span id="copyLessonBtnText">Salin Tautan</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- UPSELL & MONETIZATION: PROJECT KIT RECOMMENDATION -->
            <div class="card border-0 rounded-4 shadow-xs p-4 mb-4 bg-light" style="border-left: 4px solid var(--gold) !important; background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                    <div>
                        <span class="badge bg-warning text-dark px-2 py-1 rounded-pill small fw-bold mb-2">
                            <i class="fa-solid fa-code text-danger me-1"></i> E-Book & Source Code Siap Pakai
                        </span>
                        <h6 class="fw-bold text-navy mb-1" style="font-size: 1rem;">Siap Bangun Proyek Skripsi atau Aplikasi Nyata?</h6>
                        <p class="text-secondary small mb-0" style="max-width: 550px; line-height: 1.6;">
                            Tingkatkan pemahaman Anda dari teori ke implementasi nyata. Dapatkan source code lengkap <strong>Website Desa Modern</strong>, <strong>Aplikasi Kasir POS</strong>, atau <strong>Toko Online Midtrans</strong> dengan lisensi komersial mulai Rp 49rb.
                        </p>
                    </div>
                    <a href="projects.php" target="_blank" class="btn btn-navy text-white btn-sm rounded-pill px-4 py-2 fw-bold shadow-sm flex-shrink-0 align-self-start align-self-md-center" style="background-color: #0d2e5c !important;">
                        <i class="fa-solid fa-laptop-code text-warning me-1"></i> Buka Project Kit &raquo;
                    </a>
                </div>
            </div>

            <!-- SOLOLEARN-STYLE CERTIFICATE CLAIM CARD (FEATURE: OFFICIAL CERTIFICATE PER COURSE) -->
            <div class="card border-0 rounded-4 shadow-sm mb-4 p-4 text-white position-relative overflow-hidden" style="background: linear-gradient(135deg, #071a35 0%, #0d2e5c 60%, #1e3a8a 100%); border-left: 5px solid <?= $isCurrentCourseFree ? '#04AA6D' : '#fca311' ?> !important;">
                <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 position-relative" style="z-index: 2;">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                            <span class="badge <?= $isCurrentCourseFree ? 'bg-success' : 'bg-warning text-dark' ?> px-3 py-1 rounded-pill fw-bold small shadow-sm">
                                <i class="fa-solid fa-graduation-cap me-1"></i> <?= $isCurrentCourseFree ? 'SERTIFIKAT KELULUSAN RESMI GRATIS' : 'SERTIFIKAT KELULUSAN RESMI' ?>
                            </span>
                            <span class="badge px-3 py-1 rounded-pill small fw-semibold" style="background-color: rgba(255, 255, 255, 0.18) !important; color: #ffffff !important; border: 1px solid rgba(255, 255, 255, 0.3) !important;">
                                <i class="fa-solid fa-bolt text-warning me-1"></i> Standar SoloLearn
                            </span>
                            <span class="badge bg-success bg-opacity-25 text-white border border-success border-opacity-50 px-2 py-1 rounded-pill small">
                                Materi Belajar 100% Gratis
                            </span>
                        </div>
                        <h4 class="fw-bold mb-2 text-white font-heading">
                            Ingin Mengantongi Sertifikat Resmi <?= htmlspecialchars($courseData['name']) ?>? <?= $isCurrentCourseFree ? '<span class="text-success">(100% Gratis)</span>' : '' ?>
                        </h4>
                        <p class="text-white-50 small mb-0" style="max-width: 620px; line-height: 1.7;">
                            <?php if ($isCurrentCourseFree): ?>
                                Materi tutorial dan Sertifikat Kelulusan Resmi untuk modul ini <strong>100% Bebas Biaya (Gratis)</strong>. Untuk mengklaim dan menerbitkan sertifikat ber-QR Code atas nama Anda, Anda <strong>wajib login</strong> dan lulus <strong>Ujian Evaluasi 15 Soal Acak (Bank 30 Soal - Free)</strong>.
                            <?php else: ?>
                                Materi tutorial ini sepenuhnya <strong>Gratis</strong> untuk dipelajari dan dipraktikkan kapan saja. Jika Anda ingin mendapatkan <strong>Sertifikat Kompetensi Digital Ber-QR Code Resmi</strong> untuk portofolio SKPI kampus dan CV kerja profesional, ikuti <strong>Ujian Evaluasi 15 Soal Acak</strong> dari bank soal terstandarisasi.
                            <?php endif; ?>
                        </p>
                    </div>
                    <div class="text-lg-end flex-shrink-0 bg-white bg-opacity-10 p-3 rounded-4 border border-white border-opacity-15">
                        <div class="small text-white-50 mb-1">Biaya Ujian & Administrasi SKPI:</div>
                        <div class="d-flex align-items-center justify-content-lg-end gap-2 mb-1">
                            <?php if ($isCurrentCourseFree): ?>
                                <span class="text-white-50 text-decoration-line-through small">Rp 49.000</span>
                                <span class="fs-4 fw-bold text-success font-heading">GRATIS</span>
                                <span class="badge bg-success rounded-pill small fw-bold">100% FREE</span>
                            <?php else: ?>
                                <span class="text-white-50 text-decoration-line-through small">Rp 49.000</span>
                                <span class="fs-4 fw-bold text-warning font-heading">Rp 19.000</span>
                                <span class="badge bg-danger rounded-pill small fw-bold">HEMAT 60%</span>
                            <?php endif; ?>
                        </div>
                        <div class="small text-white-50 mb-3">
                            <i class="fa-solid fa-circle-check <?= $isCurrentCourseFree ? 'text-success' : 'text-info' ?> me-1"></i> <?= $isCurrentCourseFree ? 'Syarat: Wajib Login & Lulus Ujian' : 'Khusus Mahasiswa & Pelajar' ?>
                        </div>
                        <a href="exam.php?track=<?= urlencode($currentCourse) ?>" class="btn <?= $isCurrentCourseFree ? 'btn-success' : 'btn-warning text-navy' ?> fw-bold px-4 py-2 rounded-pill shadow w-100" style="<?= $isCurrentCourseFree ? 'background-color: #04AA6D !important;' : 'background-color: #fca311 !important; color: #071a35 !important;' ?>">
                            <i class="fa-solid fa-award me-1"></i> <?= $isCurrentCourseFree ? 'Ikuti Ujian Gratis & Klaim &raquo;' : 'Ambil Ujian & Sertifikat &raquo;' ?>
                        </a>
                    </div>
                </div>
            </div>

            <!-- FORUM DISKUSI & TANYA JAWAB PER TOPIK -->
            <section class="card border-0 rounded-4 shadow-sm mb-4 p-4 bg-white" id="topicForumSection" style="border: 1px solid #e2e8f0 !important;">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 border-bottom pb-3 mb-3">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <span class="badge bg-info-subtle text-info-emphasis rounded-pill px-2 py-1 fw-bold"><i class="fa-solid fa-comments me-1"></i> Diskusi Topik</span>
                            <span class="small text-muted" id="forumCountBadge">Memuat diskusi...</span>
                        </div>
                        <h5 class="fw-bold text-navy mb-0 font-heading">Forum Tanya Jawab: <?= htmlspecialchars($currentTopic['title']) ?></h5>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <select id="forumSortSelect" onchange="loadTopicForum()" class="form-select form-select-sm rounded-pill" style="width:auto;">
                            <option value="recent">Terbaru</option>
                            <option value="top">Paling Membantu</option>
                        </select>
                        <button type="button" onclick="toggleAskForm()" class="btn btn-sm btn-navy text-white fw-bold rounded-pill px-3" style="background:#0d2e5c;">
                            <i class="fa-solid fa-plus me-1 text-warning"></i> Tanya Pertanyaan
                        </button>
                    </div>
                </div>

                <!-- Form Buat Pertanyaan -->
                <div id="forumAskBox" class="p-3 rounded-3 bg-light border mb-3" style="display:none;">
                    <?php if ($isLoggedIn): ?>
                        <div class="mb-2">
                            <label class="form-label small fw-bold text-navy mb-1">Judul Pertanyaan *</label>
                            <input type="text" id="forumQTitle" class="form-control form-control-sm" placeholder="Contoh: Kenapa hasil query atau kode saya muncul error ini?">
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-bold text-navy mb-1">Detail Masalah / Pertanyaan *</label>
                            <textarea id="forumQBody" class="form-control form-control-sm" rows="3" placeholder="Jelaskan kendala atau bagian konsep yang membingungkan..."></textarea>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-bold text-navy mb-1">Potongan Kode (Opsional)</label>
                            <textarea id="forumQCode" class="form-control form-control-sm font-monospace" rows="2" placeholder="Tempelkan cuplikan kode Anda di sini jika ada"></textarea>
                        </div>
                        <div class="d-flex justify-content-end gap-2">
                            <button type="button" onclick="toggleAskForm()" class="btn btn-sm btn-outline-secondary rounded-pill px-3">Batal</button>
                            <button type="button" onclick="submitForumQuestion()" class="btn btn-sm btn-success fw-bold rounded-pill px-4" style="background:#04AA6D;">Kirim Pertanyaan &raquo;</button>
                        </div>
                    <?php else: ?>
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <div class="small text-secondary">
                                <i class="fa-solid fa-user-lock text-warning me-1"></i> Silakan <strong>Login / Daftar Akun</strong> untuk mengajukan pertanyaan atau membantu menjawab diskusi teman sekelas.
                            </div>
                            <a href="login.php?redirect=<?= urlencode('learn.php?c=' . $currentCourse . '&p=' . $currentTopicKey . '#topicForumSection') ?>" class="btn btn-sm btn-warning text-navy fw-bold rounded-pill px-3" style="background:#fca311;">
                                Login Sekarang &raquo;
                            </a>
                        </div>
                    <?php endif; ?>
                </div>

                <div id="forumThreadsContainer" class="d-flex flex-column gap-3">
                    <div class="text-center text-muted small py-3">Memuat daftar pertanyaan...</div>
                </div>
            </section>

            <!-- Bottom Nav Buttons -->
            <div class="nav-buttons-bar border-top pt-4">
                <?php if ($prevTopicKey): ?>
                    <a href="learn.php?c=<?= urlencode($currentCourse) ?>&p=<?= urlencode($prevTopicKey) ?>" class="btn-w3-nav">
                        &laquo; Sebelumnya
                    </a>
                <?php else: ?>
                    <span class="btn-w3-nav disabled">&laquo; Sebelumnya</span>
                <?php endif; ?>

                <?php if ($nextTopicKey): ?>
                    <a href="learn.php?c=<?= urlencode($currentCourse) ?>&p=<?= urlencode($nextTopicKey) ?>" class="btn-w3-nav">
                        Berikutnya &raquo;
                    </a>
                <?php else: ?>
                    <span class="btn-w3-nav disabled">Berikutnya &raquo;</span>
                <?php endif; ?>
            </div>

        </main>
    </div>

    <!-- MOBILE OFFCANVAS FOR TOPIC LIST -->
    <div class="offcanvas offcanvas-start" tabindex="-1" id="sidebarOffcanvas" aria-labelledby="sidebarOffcanvasLabel">
        <div class="offcanvas-header bg-navy text-white">
            <h5 class="offcanvas-title fw-bold" id="sidebarOffcanvasLabel"><?= htmlspecialchars($courseData['name']) ?></h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body p-0 bg-light">
            <nav class="py-2">
                <?php if (!empty($courseData['categories'])): ?>
                    <?php foreach ($courseData['categories'] as $catName => $catTopics): ?>
                        <div class="sidebar-category-heading"><?= htmlspecialchars($catName) ?></div>
                        <?php foreach ($catTopics as $tKey => $top): ?>
                            <a href="learn.php?c=<?= urlencode($currentCourse) ?>&p=<?= urlencode($tKey) ?>" 
                               class="topic-link <?= ($tKey === $currentTopicKey) ? 'active' : '' ?>">
                                <?= htmlspecialchars($top['title']) ?>
                            </a>
                        <?php endforeach; ?>
                    <?php endforeach; ?>
                <?php else: ?>
                    <?php foreach ($topics as $tKey => $top): ?>
                        <a href="learn.php?c=<?= urlencode($currentCourse) ?>&p=<?= urlencode($tKey) ?>" 
                           class="topic-link <?= ($tKey === $currentTopicKey) ? 'active' : '' ?>">
                            <?= htmlspecialchars($top['title']) ?>
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </nav>
        </div>
    </div>

    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        const COURSE_KEY = <?= json_encode($currentCourse) ?>;
        const TOPIC_KEY = <?= json_encode($currentTopicKey) ?>;
        const IS_LOGGED_IN = <?= $isLoggedIn ? 'true' : 'false' ?>;

        let isCompleted = false;

        // Check local or remote progress
        function checkProgress() {
            const storageKey = `done_${COURSE_KEY}_${TOPIC_KEY}`;
            if (localStorage.getItem(storageKey) === '1') {
                setCompletedUI(true);
            }

            if (IS_LOGGED_IN) {
                fetch('api/progress.php')
                    .then(res => res.json())
                    .then(data => {
                        if (data.status === 'success' && data.completed_modules) {
                            const found = data.completed_modules.some(m => m.track_id === COURSE_KEY && m.module_id === TOPIC_KEY);
                            if (found) {
                                setCompletedUI(true);
                            }
                        }
                    })
                    .catch(() => {});
            }
        }

        function setCompletedUI(completed) {
            isCompleted = completed;
            const btn = document.getElementById('btnMarkComplete');
            if (completed) {
                btn.className = 'btn btn-sm btn-success fw-bold px-4 py-2 rounded-pill shadow-sm';
                btn.innerHTML = '<i class="fa-solid fa-circle-check me-1"></i> Topik Selesai';
            } else {
                btn.className = 'btn btn-sm btn-outline-success fw-bold px-4 py-2 rounded-pill';
                btn.innerHTML = '<i class="fa-regular fa-square-check me-1"></i> Tandai Selesai';
            }
        }

        function adjustLessonFontSize(size) {
            const body = document.querySelector('.article-body');
            if (!body) return;
            if (size === 'small') {
                body.style.fontSize = '0.92rem';
                body.style.lineHeight = '1.7';
            } else if (size === 'large') {
                body.style.fontSize = '1.18rem';
                body.style.lineHeight = '1.85';
            } else {
                body.style.fontSize = '1.05rem';
                body.style.lineHeight = '1.75';
            }
            localStorage.setItem('skillance_lesson_font_size', size);
        }

        document.addEventListener('DOMContentLoaded', () => {
            const savedSize = localStorage.getItem('skillance_lesson_font_size');
            if (savedSize) {
                adjustLessonFontSize(savedSize);
            }
        });

        // Audio Narration Logic (Web Speech API)
        let isNarrating = false;
        let speechUtterance = null;

        function toggleAudioNarration() {
            if (!('speechSynthesis' in window)) {
                alert('Fitur Audio Narasi tidak didukung oleh browser ini. Disarankan menggunakan Google Chrome, Edge, atau Safari.');
                return;
            }

            const btn = document.getElementById('btnAudioNarrate');
            const icon = document.getElementById('audioIcon');
            const txt = document.getElementById('audioText');

            if (isNarrating) {
                window.speechSynthesis.cancel();
                isNarrating = false;
                if (btn) btn.className = 'btn btn-sm btn-outline-primary rounded-pill px-2 py-0 d-inline-flex align-items-center gap-1';
                if (icon) icon.className = 'fa-solid fa-volume-high';
                if (txt) txt.textContent = 'Dengarkan';
            } else {
                const article = document.querySelector('.article-body');
                if (!article) return;

                const clone = article.cloneNode(true);
                clone.querySelectorAll('pre, code, .btn, script, style, .user-notes-card').forEach(el => el.remove());
                const cleanText = clone.innerText.trim();

                if (!cleanText) {
                    alert('Tidak ada teks narasi yang dapat dibacakan.');
                    return;
                }

                window.speechSynthesis.cancel();
                speechUtterance = new SpeechSynthesisUtterance(cleanText);
                speechUtterance.lang = 'id-ID';
                speechUtterance.rate = 1.0;

                speechUtterance.onend = () => {
                    isNarrating = false;
                    if (btn) btn.className = 'btn btn-sm btn-outline-primary rounded-pill px-2 py-0 d-inline-flex align-items-center gap-1';
                    if (icon) icon.className = 'fa-solid fa-volume-high';
                    if (txt) txt.textContent = 'Dengarkan';
                };

                speechUtterance.onerror = () => {
                    isNarrating = false;
                    if (btn) btn.className = 'btn btn-sm btn-outline-primary rounded-pill px-2 py-0 d-inline-flex align-items-center gap-1';
                    if (icon) icon.className = 'fa-solid fa-volume-high';
                    if (txt) txt.textContent = 'Dengarkan';
                };

                window.speechSynthesis.speak(speechUtterance);
                isNarrating = true;
                if (btn) btn.className = 'btn btn-sm btn-danger rounded-pill px-2 py-0 d-inline-flex align-items-center gap-1';
                if (icon) icon.className = 'fa-solid fa-pause';
                if (txt) txt.textContent = 'Hentikan';
            }
        }

        window.addEventListener('beforeunload', () => {
            if (window.speechSynthesis) window.speechSynthesis.cancel();
        });

        // Private Lesson Notes Logic
        const NOTE_KEY = `skillance_note_${COURSE_KEY}_${TOPIC_KEY}`;
        const notesArea = document.getElementById('lessonUserNotes');
        const noteBadge = document.getElementById('noteSavedBadge');

        document.addEventListener('DOMContentLoaded', () => {
            if (notesArea) {
                const saved = localStorage.getItem(NOTE_KEY);
                if (saved) notesArea.value = saved;
                let saveTimer;
                notesArea.addEventListener('input', () => {
                    clearTimeout(saveTimer);
                    saveTimer = setTimeout(() => {
                        localStorage.setItem(NOTE_KEY, notesArea.value);
                        if (noteBadge) {
                            noteBadge.style.display = 'inline-block';
                            setTimeout(() => { noteBadge.style.display = 'none'; }, 2000);
                        }
                    }, 500);
                });
            }
        });

        function copyMyNotes() {
            if (notesArea && notesArea.value.trim()) {
                navigator.clipboard.writeText(notesArea.value);
                alert('✓ Catatan berhasil disalin ke clipboard!');
            }
        }

        function clearMyNotes() {
            if (confirm('Hapus catatan untuk modul ini?')) {
                if (notesArea) notesArea.value = '';
                localStorage.removeItem(NOTE_KEY);
            }
        }

        function toggleNotesCollapse() {
            const area = document.getElementById('notesCollapseArea');
            const txt = document.getElementById('notesToggleText');
            if (area.style.display === 'none') {
                area.style.display = 'block';
                txt.innerHTML = '<i class="fa-solid fa-chevron-up"></i> Sembunyikan';
            } else {
                area.style.display = 'none';
                txt.innerHTML = '<i class="fa-solid fa-chevron-down"></i> Tampilkan';
            }
        }

        function toggleProgress() {
            const newState = !isCompleted;
            setCompletedUI(newState);
            const storageKey = `done_${COURSE_KEY}_${TOPIC_KEY}`;
            if (newState) {
                localStorage.setItem(storageKey, '1');
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Topik Diselesaikan!',
                        text: 'Hebat! Anda telah menyelesaikan materi ini. Lanjutkan ke topik berikutnya.',
                        timer: 2000,
                        showConfirmButton: false
                    });
                }
            } else {
                localStorage.removeItem(storageKey);
            }

            if (IS_LOGGED_IN) {
                fetch('api/progress.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        track_id: COURSE_KEY,
                        module_id: TOPIC_KEY,
                        completed: newState
                    })
                }).catch(() => {});
            }
        }

        function checkAnswer(selectedIdx, correctIdx, explanation, btnEl) {
            const allBtns = document.querySelectorAll('.quiz-btn');
            allBtns.forEach(b => b.disabled = true);

            const resultEl = document.getElementById('quizResultMsg');
            resultEl.style.display = 'block';

            if (selectedIdx === correctIdx) {
                btnEl.classList.remove('btn-outline-secondary');
                btnEl.classList.add('btn-success', 'text-white');
                resultEl.className = 'small p-2 rounded-2 bg-success-subtle text-success fw-semibold mt-2';
                resultEl.innerHTML = '<i class="fa-solid fa-circle-check me-1"></i> <strong>Benar!</strong> ' + explanation;
            } else {
                btnEl.classList.remove('btn-outline-secondary');
                btnEl.classList.add('btn-danger', 'text-white');
                if (allBtns[correctIdx]) {
                    allBtns[correctIdx].classList.remove('btn-outline-secondary');
                    allBtns[correctIdx].classList.add('btn-success', 'text-white');
                }
                resultEl.className = 'small p-2 rounded-2 bg-danger-subtle text-danger fw-semibold mt-2';
                resultEl.innerHTML = '<i class="fa-solid fa-circle-xmark me-1"></i> <strong>Kurang Tepat.</strong> ' + explanation;
            }
        }

        function toggleSidebar(open) {
            const sb = document.getElementById('learnSidebar');
            const bd = document.getElementById('sidebarBackdrop');
            if (open) {
                sb.classList.add('open');
                bd.classList.add('show');
                document.body.style.overflow = 'hidden';
                const activeLink = document.querySelector('.learn-sidebar .topic-link.active');
                if (activeLink) {
                    activeLink.scrollIntoView({ block: 'center', behavior: 'smooth' });
                }
            } else {
                sb.classList.remove('open');
                bd.classList.remove('show');
                document.body.style.overflow = '';
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            checkProgress();
            initChallengeState();
            loadTopicForum();
            const sidebar = document.getElementById('learnSidebar');
            const activeLink = document.querySelector('.learn-sidebar .topic-link.active');
            if (sidebar && activeLink) {
                const linkTop = activeLink.offsetTop;
                const sidebarHeight = sidebar.clientHeight;
                sidebar.scrollTop = Math.max(0, linkTop - (sidebarHeight / 2));
            }
        });

        // =====================================================================
        // MINI-CHALLENGE AUTO-VERIFIER ENGINE
        // =====================================================================
        const CHALLENGE_CFG = <?= json_encode($challengeData, JSON_UNESCAPED_UNICODE) ?>;
        const CHALLENGE_DONE_KEY = `challenge_done_${COURSE_KEY}_${TOPIC_KEY}`;

        function initChallengeState() {
            if (localStorage.getItem(CHALLENGE_DONE_KEY) === '1') {
                const badge = document.getElementById('challengeSolvedBadge');
                if (badge) badge.style.display = 'inline-block';
            }
        }

        function toggleChallengeHint() {
            const box = document.getElementById('challengeHintBox');
            if (box) box.style.display = (box.style.display === 'none') ? 'block' : 'none';
        }

        function resetChallengeCode() {
            const ed = document.getElementById('challengeCodeInput');
            if (ed) ed.value = CHALLENGE_CFG.starter_code || '';
            const out = document.getElementById('challengeOutputBox');
            if (out) out.style.display = 'none';
        }

        function showChallengeSolution() {
            const ed = document.getElementById('challengeCodeInput');
            if (ed && confirm('Tampilkan contoh solusi referensi ke dalam editor tantangan?')) {
                ed.value = CHALLENGE_CFG.solution_code || '';
            }
        }

        function loadLearnScript(src) {
            return new Promise((resolve, reject) => {
                const ex = document.querySelector(`script[src="${src}"]`);
                if (ex) {
                    if (ex.dataset.loaded === '1') return resolve();
                    ex.addEventListener('load', () => resolve());
                    ex.addEventListener('error', reject);
                    return;
                }
                const s = document.createElement('script');
                s.src = src;
                s.async = true;
                s.onload = () => { s.dataset.loaded = '1'; resolve(); };
                s.onerror = () => reject(new Error('Gagal memuat runtime'));
                document.head.appendChild(s);
            });
        }

        let _learnPyodide = null;
        async function getLearnPyodide() {
            if (_learnPyodide) return _learnPyodide;
            await loadLearnScript('https://cdn.jsdelivr.net/pyodide/v0.26.4/full/pyodide.js');
            _learnPyodide = await loadPyodide({ indexURL: 'https://cdn.jsdelivr.net/pyodide/v0.26.4/full/' });
            return _learnPyodide;
        }

        let _learnSqlEngine = null;
        async function getLearnSqlDb() {
            if (!_learnSqlEngine) {
                await loadLearnScript('https://cdnjs.cloudflare.com/ajax/libs/sql.js/1.10.3/sql-wasm.js');
                _learnSqlEngine = await initSqlJs({ locateFile: f => 'https://cdnjs.cloudflare.com/ajax/libs/sql.js/1.10.3/' + f });
            }
            const db = new _learnSqlEngine.Database();
            db.run(`
                CREATE TABLE Customers (CustomerID INTEGER PRIMARY KEY, CustomerName TEXT, ContactName TEXT, City TEXT, Country TEXT, Status TEXT);
                INSERT INTO Customers VALUES
                  (101, 'Ahmad Fauzi', 'Ahmad', 'Makassar', 'Indonesia', 'Aktif'),
                  (102, 'Siti Nurhaliza', 'Siti', 'Kuala Lumpur', 'Malaysia', 'Aktif'),
                  (103, 'Budi Santoso', 'Budi', 'Surabaya', 'Indonesia', 'Aktif'),
                  (104, 'Chen Wei', 'Wei', 'Singapore', 'Singapore', 'Aktif'),
                  (105, 'Rina Kartika', 'Rina', 'Kendari', 'Indonesia', 'Alumni');
                CREATE TABLE Users (id INTEGER PRIMARY KEY, name TEXT, email TEXT, role TEXT, city TEXT);
                INSERT INTO Users VALUES (1, 'Arsyad Ramsi', 'arsyad@skillance.cloud', 'admin', 'Kolaka'), (2, 'Nadia Putri', 'nadia@mahasiswa.ac.id', 'mahasiswa', 'Makassar');
                CREATE TABLE Categories (CategoryID INTEGER PRIMARY KEY, CategoryName TEXT, Description TEXT);
                INSERT INTO Categories VALUES (1, 'Kursus Koding', 'Kelas Web & Mobile'), (2, 'Sertifikasi SKPI', 'Ujian Kompetensi');
                CREATE TABLE Products (ProductID INTEGER PRIMARY KEY, ProductName TEXT, CategoryID INTEGER, Price INTEGER, Stock INTEGER);
                INSERT INTO Products VALUES (1, 'Sertifikasi QA', 2, 19000, 999), (2, 'SIDESA Starter Kit', 1, 79000, 50);
                CREATE TABLE Orders (OrderID INTEGER PRIMARY KEY, CustomerID INTEGER, ProductID INTEGER, Quantity INTEGER, TotalAmount INTEGER, OrderDate TEXT, Status TEXT);
                INSERT INTO Orders VALUES (1001, 101, 1, 1, 19000, '2026-12-01', 'paid'), (1002, 103, 2, 1, 79000, '2026-12-03', 'paid');
            `);
            return db;
        }

        function escapeTextHtml(str) {
            return String(str ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
        }

        async function runChallengeVerification() {
            const code = document.getElementById('challengeCodeInput').value || '';
            const outBox = document.getElementById('challengeOutputBox');
            const btn = document.getElementById('btnVerifyChallenge');
            outBox.style.display = 'block';
            btn.disabled = true;
            outBox.innerHTML = '<div class="text-primary fw-semibold"><i class="fa-solid fa-spinner fa-spin me-1"></i> Menjalankan test case otomatis...</div>';

            const results = [];
            const mode = CHALLENGE_CFG.verify_mode || 'pattern';
            const tests = CHALLENGE_CFG.tests || [];
            let extraNote = '';

            try {
                if (mode === 'dom') {
                    const iframe = document.createElement('iframe');
                    iframe.style.cssText = 'position:fixed;left:-9999px;width:900px;height:600px;visibility:hidden;';
                    iframe.setAttribute('sandbox', 'allow-scripts allow-same-origin');
                    document.body.appendChild(iframe);
                    const doc = iframe.contentDocument || iframe.contentWindow.document;
                    const win = iframe.contentWindow;
                    doc.open();
                    doc.write('<!DOCTYPE html><html><head><meta charset="UTF-8"></head><body>' + code + '</body></html>');
                    doc.close();
                    await new Promise(r => setTimeout(r, 60));

                    for (const t of tests) {
                        let pass = false;
                        try {
                            pass = Boolean(new Function('doc', 'win', 'return (' + t.expr + ')')(doc, win));
                        } catch (e) { pass = false; }
                        results.push({ label: t.label, pass });
                    }
                    document.body.removeChild(iframe);
                } else if (mode === 'js_eval') {
                    for (const t of tests) {
                        let pass = false;
                        try {
                            const fn = new Function(code + '\n; return (' + t.expr + ');');
                            pass = Boolean(fn());
                        } catch (e) { pass = false; }
                        results.push({ label: t.label, pass });
                    }
                } else if (mode === 'python') {
                    const py = await getLearnPyodide();
                    py.globals.set('_ch_code', code);
                    py.globals.set('_ch_asserts', tests.map(t => t.py_assert || ''));
                    const pyRes = JSON.parse(await py.runPythonAsync(`
import sys, io, json, traceback
_out = io.StringIO()
_old = sys.stdout
sys.stdout = _out
ns = {"__name__": "__main__"}
err_msg = ""
compiled_ok = True
try:
    exec(compile(_ch_code, "challenge.py", "exec"), ns)
except Exception as e:
    compiled_ok = False
    err_msg = str(e)
finally:
    sys.stdout = _old
stdout_txt = _out.getvalue()
checks = []
for a in _ch_asserts:
    if not compiled_ok:
        checks.append(False)
    elif a == "":
        checks.append(len(stdout_txt.strip()) > 0)
    else:
        try:
            checks.append(bool(eval(a, ns)))
        except Exception:
            checks.append(False)
json.dumps({"checks": checks, "stdout": stdout_txt, "err": err_msg})
`));
                    extraNote = pyRes.err ? ('Python Error: ' + pyRes.err) : (pyRes.stdout ? 'Output Python: ' + pyRes.stdout.trim() : '');
                    tests.forEach((t, idx) => results.push({ label: t.label, pass: Boolean(pyRes.checks[idx]) }));
                } else if (mode === 'sql') {
                    const db = await getLearnSqlDb();
                    let norm = code
                        .replace(/^\s*SHOW\s+TABLES\s*;?/gim, "SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%';")
                        .replace(/^\s*(?:DESCRIBE|DESC)\s+([a-zA-Z0-9_]+)\s*;?/gim, "PRAGMA table_info($1);");
                    let cols = '', rows = [], changes = 0, sqlErr = '';
                    try {
                        const resSets = db.exec(norm);
                        changes = db.getRowsModified();
                        if (resSets.length > 0) {
                            cols = resSets[0].columns.join(',');
                            rows = resSets[0].values;
                        }
                    } catch (e) {
                        sqlErr = e.message || String(e);
                    } finally {
                        db.close();
                    }
                    if (sqlErr) {
                        extraNote = 'SQL Error: ' + sqlErr;
                        tests.forEach(t => results.push({ label: t.label, pass: false }));
                    } else {
                        extraNote = 'Hasil SQLite: ' + rows.length + ' baris dikembalikan.';
                        for (const t of tests) {
                            let pass = false;
                            try {
                                pass = Boolean(new Function('cols', 'rows', 'changes', 'return (' + t.sql_check + ')')(cols, rows, changes));
                            } catch (e) { pass = false; }
                            results.push({ label: t.label, pass });
                        }
                    }
                } else {
                    const trimmedStarter = (CHALLENGE_CFG.starter_code || '').trim();
                    for (const t of tests) {
                        let pass = false;
                        if (t.require_modified) {
                            pass = code.trim().length > 10 && code.trim() !== trimmedStarter;
                        } else if (t.regex) {
                            pass = new RegExp(t.regex, 'i').test(code);
                        }
                        results.push({ label: t.label, pass });
                    }
                }
            } catch (err) {
                extraNote = 'Gagal menjalankan verifier: ' + (err.message || err);
            } finally {
                btn.disabled = false;
            }

            const passedCount = results.filter(r => r.pass).length;
            const allPassed = results.length > 0 && passedCount === results.length;

            let html = `<div class="d-flex justify-content-between align-items-center mb-2">
                <strong class="${allPassed ? 'text-success' : 'text-danger'}">
                    ${allPassed ? '<i class="fa-solid fa-trophy me-1"></i> Semua Test Case Lulus (' + passedCount + '/' + results.length + ')!' : '<i class="fa-solid fa-circle-xmark me-1"></i> ' + passedCount + ' dari ' + results.length + ' Test Case Lulus'}
                </strong>
            </div>`;
            if (extraNote) {
                html += `<div class="mb-2 px-2 py-1 rounded bg-white border font-monospace" style="font-size:0.78rem;">${escapeTextHtml(extraNote)}</div>`;
            }
            html += '<div class="d-flex flex-column gap-1">';
            results.forEach(r => {
                html += `<div class="d-flex align-items-center gap-2 ${r.pass ? 'text-success' : 'text-danger'}">
                    <i class="fa-solid ${r.pass ? 'fa-circle-check' : 'fa-circle-xmark'}"></i>
                    <span>${escapeTextHtml(r.label)}</span>
                </div>`;
            });
            html += '</div>';
            outBox.innerHTML = html;

            if (allPassed) {
                localStorage.setItem(CHALLENGE_DONE_KEY, '1');
                const badge = document.getElementById('challengeSolvedBadge');
                if (badge) badge.style.display = 'inline-block';
            }
        }

        // =====================================================================
        // PER-TOPIC Q&A FORUM CLIENT
        // =====================================================================
        function toggleAskForm() {
            const box = document.getElementById('forumAskBox');
            if (box) box.style.display = (box.style.display === 'none') ? 'block' : 'none';
        }

        async function loadTopicForum() {
            const container = document.getElementById('forumThreadsContainer');
            const badge = document.getElementById('forumCountBadge');
            const sort = document.getElementById('forumSortSelect')?.value || 'recent';
            if (!container) return;

            try {
                const res = await fetch(`api/topic_forum.php?course=${encodeURIComponent(COURSE_KEY)}&topic=${encodeURIComponent(TOPIC_KEY)}&sort=${encodeURIComponent(sort)}`);
                const data = await res.json();
                if (data.status !== 'success') {
                    container.innerHTML = '<div class="small text-muted">Diskusi belum tersedia saat ini.</div>';
                    return;
                }
                const list = data.questions || [];
                if (badge) badge.innerText = list.length + ' Pertanyaan';

                if (list.length === 0) {
                    container.innerHTML = `<div class="p-4 text-center rounded-3 bg-light border border-dashed text-muted small">
                        <i class="fa-regular fa-comment-dots fs-4 mb-2 d-block text-primary"></i>
                        Belum ada diskusi di topik ini. Klik <strong>Tanya Pertanyaan</strong> untuk menjadi yang pertama berdiskusi!
                    </div>`;
                    return;
                }

                container.innerHTML = list.map(q => {
                    const repliesHtml = (q.replies || []).map(r => `
                        <div class="mt-2 p-2 rounded-3 bg-white border ${r.is_accepted ? 'border-success' : ''}">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="small fw-bold text-navy">
                                    ${escapeTextHtml(r.author_name)}
                                    ${(r.author_role === 'admin' || r.author_role === 'partner') ? '<span class="badge bg-success ms-1" style="font-size:0.65rem;">Mentor</span>' : ''}
                                </span>
                                <small class="text-muted" style="font-size:0.7rem;">${escapeTextHtml(r.created_at)}</small>
                            </div>
                            <div class="small text-secondary">${escapeTextHtml(r.body).replace(/\n/g, '<br>')}</div>
                            ${r.code_snippet ? `<pre class="mt-1 mb-0 p-2 rounded bg-dark text-light font-monospace" style="font-size:0.76rem;white-space:pre-wrap;">${escapeTextHtml(r.code_snippet)}</pre>` : ''}
                        </div>
                    `).join('');

                    return `
                        <div class="border rounded-3 p-3 bg-light bg-opacity-50">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                <div>
                                    <h6 class="fw-bold text-navy mb-1">${escapeTextHtml(q.title)}</h6>
                                    <div class="small text-muted" style="font-size:0.75rem;">
                                        Oleh <strong>${escapeTextHtml(q.author_name)}</strong> • ${escapeTextHtml(q.created_at)}
                                    </div>
                                </div>
                                <button type="button" onclick="toggleForumUpvote(${q.id})" class="btn btn-sm ${q.voted ? 'btn-primary' : 'btn-outline-primary'} rounded-pill px-2 py-1 flex-shrink-0" style="font-size:0.75rem;">
                                    <i class="fa-solid fa-thumbs-up me-1"></i> ${q.upvotes}
                                </button>
                            </div>
                            <p class="small text-dark mb-2" style="line-height:1.6;">${escapeTextHtml(q.body).replace(/\n/g, '<br>')}</p>
                            ${q.code_snippet ? `<pre class="p-2 rounded bg-dark text-light font-monospace mb-2" style="font-size:0.78rem;white-space:pre-wrap;">${escapeTextHtml(q.code_snippet)}</pre>` : ''}
                            <div class="ps-3 border-start border-2 border-primary-subtle">
                                ${repliesHtml}
                                <div class="mt-2">
                                    <button type="button" onclick="document.getElementById('replyBox-${q.id}').style.display = 'block'" class="btn btn-link btn-sm p-0 text-decoration-none fw-semibold" style="font-size:0.78rem;">
                                        <i class="fa-solid fa-reply me-1"></i> Balas Diskusi (${(q.replies || []).length})
                                    </button>
                                    <div id="replyBox-${q.id}" class="mt-2" style="display:none;">
                                        ${IS_LOGGED_IN ? `
                                            <textarea id="replyBody-${q.id}" class="form-control form-control-sm mb-1" rows="2" placeholder="Tulis jawaban atau bantuan Anda..."></textarea>
                                            <button type="button" onclick="submitForumReply(${q.id})" class="btn btn-sm btn-primary rounded-pill px-3">Kirim Balasan</button>
                                        ` : `<a href="login.php" class="small fw-bold text-primary">Login untuk membalas pertanyaan ini &raquo;</a>`}
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                }).join('');
            } catch (e) {
                container.innerHTML = '<div class="small text-muted">Gagal memuat diskusi topik.</div>';
            }
        }

        async function submitForumQuestion() {
            const title = document.getElementById('forumQTitle')?.value.trim() || '';
            const body = document.getElementById('forumQBody')?.value.trim() || '';
            const code_snippet = document.getElementById('forumQCode')?.value.trim() || '';
            const res = await fetch('api/topic_forum.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'create_question', course: COURSE_KEY, topic: TOPIC_KEY, title, body, code_snippet })
            });
            const data = await res.json();
            if (data.status === 'success') {
                document.getElementById('forumQTitle').value = '';
                document.getElementById('forumQBody').value = '';
                document.getElementById('forumQCode').value = '';
                toggleAskForm();
                loadTopicForum();
            } else {
                alert(data.message || 'Gagal mengirim pertanyaan.');
            }
        }

        async function submitForumReply(questionId) {
            const body = document.getElementById('replyBody-' + questionId)?.value.trim() || '';
            const res = await fetch('api/topic_forum.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'create_reply', question_id: questionId, body })
            });
            const data = await res.json();
            if (data.status === 'success') {
                loadTopicForum();
            } else {
                alert(data.message || 'Gagal mengirim balasan.');
            }
        }

        async function toggleForumUpvote(questionId) {
            const res = await fetch('api/topic_forum.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'toggle_upvote', question_id: questionId })
            });
            const data = await res.json();
            if (data.status === 'success') {
                loadTopicForum();
            }
        }

        function copyLessonShareLink(url) {
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(url).then(() => {
                    showCopySuccess();
                }).catch(() => {
                    fallbackCopy(url);
                });
            } else {
                fallbackCopy(url);
            }
        }
        function fallbackCopy(text) {
            const ta = document.createElement('textarea');
            ta.value = text;
            ta.style.position = 'fixed';
            ta.style.left = '-9999px';
            document.body.appendChild(ta);
            ta.focus();
            ta.select();
            try {
                document.execCommand('copy');
                showCopySuccess();
            } catch(e) {
                prompt('Salin tautan berikut:', text);
            }
            document.body.removeChild(ta);
        }
        function showCopySuccess() {
            const btn = document.getElementById('copyLessonBtnText');
            if (btn) {
                const orig = btn.innerText;
                btn.innerText = 'Tersalin!';
                setTimeout(() => { btn.innerText = orig; }, 2500);
            }
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: 'Tautan materi berhasil disalin!',
                    showConfirmButton: false,
                    timer: 2000
                });
            }
        }
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/prism.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/plugins/autoloader/prism-autoloader.min.js"></script>
<?php include_once __DIR__ . '/includes/spotlight_modal.php'; ?>
<script src="assets/js/spotlight.js"></script>
</body>
</html>
