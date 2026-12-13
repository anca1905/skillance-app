<?php

// Skillance Academy - Data Materi Tutorial Skillance Academy Indonesia

$htmlData = require __DIR__ . '/data/html_tutorial.php';

$htmlCategories = $htmlData['categories'] ?? [];

$htmlFlattenedTopics = [];

foreach ($htmlCategories as $catName => $catTopics) {

    foreach ($catTopics as $tKey => $tData) {

        $htmlFlattenedTopics[$tKey] = $tData;

    }

}

$cssData = require __DIR__ . '/data/css_tutorial.php';

$cssCategories = $cssData['categories'] ?? [];

$cssFlattenedTopics = [];

foreach ($cssCategories as $catName => $catTopics) {

    foreach ($catTopics as $tKey => $tData) {

        $cssFlattenedTopics[$tKey] = $tData;

    }

}

$jsData = require __DIR__ . '/data/js_tutorial.php';

$jsCategories = $jsData['categories'] ?? [];

$jsFlattenedTopics = [];

foreach ($jsCategories as $catName => $catTopics) {

    foreach ($catTopics as $tKey => $tData) {

        $jsFlattenedTopics[$tKey] = $tData;

    }

}

$phpData = require __DIR__ . '/data/php_tutorial.php';

$phpCategories = $phpData['categories'] ?? [];

$phpFlattenedTopics = [];

foreach ($phpCategories as $catName => $catTopics) {

    foreach ($catTopics as $tKey => $tData) {

        $phpFlattenedTopics[$tKey] = $tData;

    }

}

$sqlData = require __DIR__ . '/data/sql_tutorial.php';

$sqlCategories = $sqlData['categories'] ?? [];

$sqlFlattenedTopics = [];

foreach ($sqlCategories as $catName => $catTopics) {

    foreach ($catTopics as $tKey => $tData) {

        $sqlFlattenedTopics[$tKey] = $tData;

    }

}

$jqueryData = require __DIR__ . '/data/jquery_tutorial.php';

$jqueryCategories = $jqueryData['categories'] ?? [];

$jqueryFlattenedTopics = [];

foreach ($jqueryCategories as $catName => $catTopics) {

    foreach ($catTopics as $tKey => $tData) {

        $jqueryFlattenedTopics[$tKey] = $tData;

    }

}

$pythonData = require __DIR__ . '/data/python_tutorial.php';

$pythonCategories = $pythonData['categories'] ?? [];

$pythonFlattenedTopics = [];

foreach ($pythonCategories as $catName => $catTopics) {

    foreach ($catTopics as $tKey => $tData) {

        $pythonFlattenedTopics[$tKey] = $tData;

    }

}

$javaData = require __DIR__ . '/data/java_tutorial.php';

$javaCategories = $javaData['categories'] ?? [];

$javaFlattenedTopics = [];

foreach ($javaCategories as $catName => $catTopics) {

    foreach ($catTopics as $tKey => $tData) {

        $javaFlattenedTopics[$tKey] = $tData;

    }

}

$cppData = require __DIR__ . '/data/cpp_tutorial.php';
$cppCategories = $cppData['categories'] ?? [];
$cppFlattenedTopics = [];
foreach ($cppCategories as $catName => $catTopics) {
    foreach ($catTopics as $tKey => $tData) {
        $cppFlattenedTopics[$tKey] = $tData;
    }
}

$vueData = require __DIR__ . '/data/vue_tutorial.php';
$vueCategories = $vueData['categories'] ?? [];
$vueFlattenedTopics = [];
foreach ($vueCategories as $catName => $catTopics) {
    foreach ($catTopics as $tKey => $tData) {
        $vueFlattenedTopics[$tKey] = $tData;
    }
}

$flutterData = require __DIR__ . '/data/flutter_tutorial.php';
$flutterCategories = $flutterData['categories'] ?? [];
$flutterFlattenedTopics = [];
foreach ($flutterCategories as $catName => $catTopics) {
    foreach ($catTopics as $tKey => $tData) {
        $flutterFlattenedTopics[$tKey] = $tData;
    }
}

$uiuxData = require __DIR__ . '/data/uiux_tutorial.php';
$uiuxCategories = $uiuxData['categories'] ?? [];
$uiuxFlattenedTopics = [];
foreach ($uiuxCategories as $catName => $catTopics) {
    foreach ($catTopics as $tKey => $tData) {
        $uiuxFlattenedTopics[$tKey] = $tData;
    }
}

$qaData = require __DIR__ . '/data/qa_tutorial.php';
$qaCategories = $qaData['categories'] ?? [];
$qaFlattenedTopics = [];
foreach ($qaCategories as $catName => $catTopics) {
    foreach ($catTopics as $tKey => $tData) {
        $qaFlattenedTopics[$tKey] = $tData;
    }
}

$extraCourseLoaders = ['git', 'laravel', 'devops', 'data_analytics', 'ai_engineering', 'cybersecurity'];
$extraCourseData = [];
foreach ($extraCourseLoaders as $ek) {
    $raw = require __DIR__ . '/data/' . $ek . '_tutorial.php';
    $cats = $raw['categories'] ?? [];
    $flat = [];
    foreach ($cats as $catTopics) {
        foreach ($catTopics as $tKey => $tData) {
            $flat[$tKey] = $tData;
        }
    }
    $extraCourseData[$ek] = ['categories' => $cats, 'topics' => $flat];
}

$tutorials = [

    'html' => [

        'name' => 'HTML Tutorial',

        'short_name' => 'HTML',

        'badge' => 'Pemula ke Mahir',

        'icon' => 'fa-brands fa-html5',

        'color' => '#e34f26',

        'desc' => 'HTML adalah bahasa standar untuk membuat dan menstrukturkan halaman web.',

        'categories' => $htmlCategories,

        'topics' => $htmlFlattenedTopics

    ],

    'css' => [

        'name' => 'CSS Tutorial',

        'short_name' => 'CSS',

        'badge' => 'Pemula ke Mahir',

        'icon' => 'fa-brands fa-css3-alt',

        'color' => '#264de4',

        'desc' => 'CSS adalah bahasa yang digunakan untuk menata tampilan, warna, tipografi, dan tata letak halaman web.',

        'categories' => $cssCategories,

        'topics' => $cssFlattenedTopics

    ],

    'javascript' => [

        'name' => 'JavaScript Tutorial',

        'short_name' => 'JavaScript',

        'badge' => 'Pemula ke Mahir',

        'icon' => 'fa-brands fa-js',

        'color' => '#ca8a04',

        'desc' => 'JavaScript adalah bahasa pemrograman resmi web yang membuat halaman interaktif, dinamis, dan hidup.',

        'categories' => $jsCategories,

        'topics' => $jsFlattenedTopics

    ],

    'php' => [

        'name' => 'PHP & MySQL Tutorial',

        'short_name' => 'PHP & MySQL',

        'badge' => 'Pemula ke Mahir',

        'icon' => 'fa-brands fa-php',

        'color' => '#777bb4',

        'desc' => 'PHP adalah bahasa pemrograman server-side dan database MySQL yang menjadi fondasi 75%+ website di internet.',

        'categories' => $phpCategories,

        'topics' => $phpFlattenedTopics

    ],

    'sql' => [

        'name' => 'SQL Database Tutorial',

        'short_name' => 'SQL',

        'badge' => 'Pemula ke Mahir',

        'icon' => 'fa-solid fa-database',

        'color' => '#00758f',

        'desc' => 'SQL adalah bahasa standar internasional untuk mengakses, merancang, dan mengelola database relasional.',

        'categories' => $sqlCategories,

        'topics' => $sqlFlattenedTopics

    ],

    'jquery' => [

        'name' => 'jQuery Tutorial',

        'short_name' => 'jQuery',

        'badge' => 'Pemula ke Mahir',

        'icon' => 'fa-solid fa-bolt',

        'color' => '#0769ad',

        'desc' => 'jQuery adalah pustaka JavaScript ringkas yang menyederhanakan manipulasi HTML, event, animasi, dan penanganan AJAX.',

        'categories' => $jqueryCategories,

        'topics' => $jqueryFlattenedTopics

    ],

    'python' => [

        'name' => 'Python Tutorial',

        'short_name' => 'Python',

        'badge' => 'Pemula ke Mahir & AI',

        'icon' => 'fa-brands fa-python',

        'color' => '#3776ab',

        'desc' => 'Python adalah bahasa pemrograman serbaguna berorientasi objek yang populer untuk Web, AI, Data Science, dan Otomasi.',

        'categories' => $pythonCategories,

        'topics' => $pythonFlattenedTopics

    ],

    'java' => [

        'name' => 'Java Tutorial',

        'short_name' => 'Java',

        'badge' => 'Pemula ke Enterprise',

        'icon' => 'fa-brands fa-java',

        'color' => '#ea580c',

        'desc' => 'Java adalah bahasa pemrograman berorientasi objek tangguh yang digunakan oleh miliaran perangkat dan backend enterprise dunia.',

        'categories' => $javaCategories,

        'topics' => $javaFlattenedTopics

    ],

    'cpp' => [

        'name' => 'C++ Tutorial',

        'short_name' => 'C++',

        'badge' => 'High Performance & STL',

        'icon' => 'fa-solid fa-code',

        'color' => '#00599c',

        'desc' => 'C++ adalah bahasa pemrograman kompilasi berkinerja tinggi untuk Game Development, sistem operasi, dan algoritma tingkat lanjut.',

        'categories' => $cppCategories,

        'topics' => $cppFlattenedTopics

    ],
    'vue' => [
        'name' => 'Vue.js Tutorial',
        'short_name' => 'Vue',
        'badge' => 'Frontend Reaktif & SPA',
        'icon' => 'fa-brands fa-vuejs',
        'color' => '#42b883',
        'desc' => 'Vue.js adalah framework JavaScript progresif untuk membangun antarmuka web reaktif, komponen modular, dan Single Page Applications (SPA).',
        'categories' => $vueCategories,
        'topics' => $vueFlattenedTopics
    ],

    'flutter' => [
        'name' => 'Flutter & Dart Mobile Tutorial',
        'short_name' => 'Flutter',
        'badge' => 'Cross-Platform Mobile & AI',
        'icon' => 'fa-solid fa-mobile-screen-button',
        'color' => '#0284c7',
        'desc' => 'Flutter adalah toolkit UI multiplatform dari Google untuk membangun aplikasi native Android, iOS, Web & Desktop dari satu basis kode Dart.',
        'categories' => $flutterCategories,
        'topics' => $flutterFlattenedTopics
    ],

    'uiux' => [
        'name' => 'UI/UX Design & Figma Tutorial',
        'short_name' => 'UI/UX',
        'badge' => 'Desain Produk & Riset',
        'icon' => 'fa-solid fa-bezier-curve',
        'color' => '#d946ef',
        'desc' => 'Desain pengalaman pengguna (UX) dan antarmuka visual (UI) modern menggunakan prinsip Design Thinking, Auto-Layout Figma, dan Design System.',
        'categories' => $uiuxCategories,
        'topics' => $uiuxFlattenedTopics
    ],
    'qa' => [
        'name' => 'QA & Software Testing Masterclass',
        'short_name' => 'QA & Testing',
        'badge' => 'Manual, Automation & Security',
        'icon' => 'fa-solid fa-vial-circle-check',
        'color' => '#0d9488',
        'desc' => 'Kuasai fondasi QA ISTQB, Test Design (EP/BVA), Bug Reporting, Unit Test/TDD, API Testing Postman, E2E Playwright, Performance k6, OWASP Security & CI/CD Quality Gates dengan analogi & lab interaktif.',
        'categories' => $qaCategories,
        'topics' => $qaFlattenedTopics
    ],
    'git' => [
        'name' => 'Git, GitHub & Kolaborasi Tim',
        'short_name' => 'Git & GitHub',
        'badge' => 'Prioritas Kerja Tim & Bootcamp',
        'icon' => 'fa-brands fa-git-alt',
        'color' => '#f97316',
        'desc' => 'Kuasai version control dari nol: Staging Area, Commit hygiene, Branching, penyelesaian Merge Conflict, Pull Request, Stash, hingga keamanan .gitignore & GitHub Actions.',
        'categories' => $extraCourseData['git']['categories'],
        'topics' => $extraCourseData['git']['topics']
    ],
    'laravel' => [
        'name' => 'Laravel 11, REST API & Express.js',
        'short_name' => 'Laravel & API',
        'badge' => 'Fullstack Web & Starter Kit',
        'icon' => 'fa-brands fa-laravel',
        'color' => '#ef4444',
        'desc' => 'Bangun web & REST API standar industri memakai Laravel 11 MVC, Eloquent Anti N+1, Sanctum Auth, Queue/Cache, Feature Test serta pembanding Node.js Express.js.',
        'categories' => $extraCourseData['laravel']['categories'],
        'topics' => $extraCourseData['laravel']['topics']
    ],
    'devops' => [
        'name' => 'DevOps Dasar: Linux, Docker & VPS Nginx',
        'short_name' => 'DevOps & VPS',
        'badge' => 'Deployment & Infrastruktur',
        'icon' => 'fa-solid fa-server',
        'color' => '#0284c7',
        'desc' => 'Kuasai terminal Linux Ubuntu, permission chmod, Nginx Reverse Proxy, SSL Let\'s Encrypt gratis, Docker & Compose, CI/CD, hingga monitoring & backup VPS produksi.',
        'categories' => $extraCourseData['devops']['categories'],
        'topics' => $extraCourseData['devops']['topics']
    ],
    'data_analytics' => [
        'name' => 'Data Analytics & Business Intelligence',
        'short_name' => 'Data Analytics',
        'badge' => 'Excel, SQL, Pandas & BI',
        'icon' => 'fa-solid fa-chart-line',
        'color' => '#16a34a',
        'desc' => 'Ubah data mentah jadi keputusan bisnis lewat Excel (XLOOKUP, SUMIFS, Pivot), SQL Window Functions, Python Pandas, statistik EDA, dan dashboard Looker/Power BI.',
        'categories' => $extraCourseData['data_analytics']['categories'],
        'topics' => $extraCourseData['data_analytics']['topics']
    ],
    'ai_engineering' => [
        'name' => 'AI Engineering & Otomasi Workflow LLM',
        'short_name' => 'AI Engineering',
        'badge' => 'LLM API, RAG & Agents',
        'icon' => 'fa-solid fa-robot',
        'color' => '#7c3aed',
        'desc' => 'Pelajari Prompt Engineering terstruktur JSON, integrasi Gemini/OpenAI API aman di backend, Embeddings, RAG anti-halusinasi, Function Calling & optimasi biaya token.',
        'categories' => $extraCourseData['ai_engineering']['categories'],
        'topics' => $extraCourseData['ai_engineering']['topics']
    ],
    'cybersecurity' => [
        'name' => 'Cybersecurity Dasar & Secure Coding (OWASP)',
        'short_name' => 'Cybersecurity',
        'badge' => 'Pertahanan Web & API',
        'icon' => 'fa-solid fa-shield-halved',
        'color' => '#b91c1c',
        'desc' => 'Lindungi web & API dari ancaman OWASP Top 10: SQL Injection, XSS/CSRF, IDOR, Session Hijacking, hashing Bcrypt/Argon2, keamanan file upload & hardening VPS.',
        'categories' => $extraCourseData['cybersecurity']['categories'],
        'topics' => $extraCourseData['cybersecurity']['topics']
    ]
];

