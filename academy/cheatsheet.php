<?php
session_start();
require_once __DIR__ . '/tutorials_data.php';

$currentCourse = $_GET['c'] ?? 'html';
if (!isset($tutorials[$currentCourse])) {
    $currentCourse = 'html';
}
$courseData = $tutorials[$currentCourse];
$topics = $courseData['topics'];

$currentTopicKey = $_GET['p'] ?? array_key_first($topics);
if (!isset($topics[$currentTopicKey])) {
    $currentTopicKey = array_key_first($topics);
}
$currentTopic = $topics[$currentTopicKey];

// Cari kategori topik aktif
$currentCategory = 'Modul Pembelajaran';
$categoryPeers = [];
foreach (($courseData['categories'] ?? []) as $catName => $catTopics) {
    if (isset($catTopics[$currentTopicKey])) {
        $currentCategory = $catName;
        foreach ($catTopics as $pk => $pv) {
            $categoryPeers[] = ['key' => $pk, 'title' => $pv['title']];
        }
        break;
    }
}

// Ambil poin inti bersih dari HTML konten (heading h3/h4 & list items)
$rawContent = $currentTopic['content'] ?? '';
$cleanPlain = trim(preg_replace('/\s+/', ' ', strip_tags(str_replace(['<br>', '</p>', '</li>', '</h3>', '</h4>'], "\n", $rawContent))));
$lines = array_values(array_filter(array_map('trim', explode("\n", $cleanPlain)), fn($l) => mb_strlen($l) > 12));
$keyPoints = array_slice($lines, 0, 5);

$shareUrl = "https://academy.skillance.cloud/learn.php?c=" . urlencode($currentCourse) . "&p=" . urlencode($currentTopicKey);
$qrUrl = "https://api.qrserver.com/v1/create-qr-code/?size=110x110&data=" . urlencode($shareUrl);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cheat Sheet 1 Halaman: <?= htmlspecialchars($currentTopic['title']) ?> | Skillance Academy</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&family=Fira+Code:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @page {
            size: A4 portrait;
            margin: 10mm;
        }
        * { box-sizing: border-box; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #e2e8f0;
            color: #0f172a;
            margin: 0;
            padding: 20px 12px;
        }
        .toolbar {
            max-width: 794px;
            margin: 0 auto 14px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        .btn-action {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            border: none;
            border-radius: 999px;
            padding: 9px 18px;
            font-weight: 700;
            font-size: 13px;
            cursor: pointer;
            text-decoration: none;
        }
        .btn-back { background: #ffffff; color: #0d2e5c; border: 1px solid #cbd5e1; }
        .btn-print { background: #0d2e5c; color: #ffffff; box-shadow: 0 4px 12px rgba(13,46,92,0.2); }
        .btn-print:hover { background: #071a35; }

        .sheet-page {
            width: 100%;
            max-width: 794px;
            min-height: 1040px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 14px;
            box-shadow: 0 12px 35px rgba(15, 23, 42, 0.12);
            padding: 24px 28px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            border-top: 6px solid #0d2e5c;
        }
        .sheet-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 16px;
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 14px;
            margin-bottom: 14px;
        }
        .brand-row {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            font-weight: 800;
            color: #0d2e5c;
            letter-spacing: 0.4px;
            text-transform: uppercase;
            margin-bottom: 6px;
        }
        .course-pill {
            display: inline-block;
            background: #fef3c7;
            color: #92400e;
            font-size: 11px;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 999px;
            margin-bottom: 6px;
        }
        h1.topic-title {
            margin: 0 0 4px;
            font-size: 20px;
            line-height: 1.25;
            color: #071a35;
        }
        .cat-sub {
            font-size: 12px;
            color: #64748b;
            font-weight: 600;
        }
        .summary-box {
            background: #f0fdf4;
            border-left: 4px solid #04AA6D;
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 12.5px;
            line-height: 1.55;
            margin-bottom: 14px;
        }
        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 14px;
        }
        @media (max-width: 680px) {
            .grid-2 { grid-template-columns: 1fr; }
        }
        .card-box {
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 12px 14px;
            background: #f8fafc;
        }
        .card-box h2 {
            margin: 0 0 8px;
            font-size: 13px;
            color: #0d2e5c;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        ul.points-list {
            margin: 0;
            padding-left: 18px;
            font-size: 12px;
            line-height: 1.55;
            color: #334155;
        }
        ul.points-list li { margin-bottom: 5px; }
        pre.code-snippet {
            margin: 0;
            background: #0f172a;
            color: #e2e8f0;
            padding: 12px 14px;
            border-radius: 8px;
            font-family: 'Fira Code', monospace;
            font-size: 11px;
            line-height: 1.48;
            white-space: pre-wrap;
            word-break: break-word;
            max-height: 360px;
            overflow: hidden;
        }
        .quiz-recap {
            background: #fffbeb;
            border: 1px solid #fde68a;
            border-radius: 10px;
            padding: 11px 14px;
            font-size: 12px;
            line-height: 1.5;
            margin-bottom: 14px;
        }
        .sheet-footer {
            border-top: 1px dashed #cbd5e1;
            padding-top: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 11px;
            color: #64748b;
            gap: 10px;
        }
        @media print {
            body { background: #ffffff; padding: 0; }
            .toolbar { display: none !important; }
            .sheet-page {
                box-shadow: none;
                border-radius: 0;
                padding: 0;
                min-height: auto;
                max-width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <a href="learn.php?c=<?= urlencode($currentCourse) ?>&p=<?= urlencode($currentTopicKey) ?>" class="btn-action btn-back">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Materi
        </a>
        <div style="display:flex; gap:8px; align-items:center;">
            <span style="font-size:12px; color:#475569;">Tips: Pilih <strong>Save as PDF</strong> di dialog cetak</span>
            <button type="button" onclick="window.print()" class="btn-action btn-print">
                <i class="fa-solid fa-file-pdf"></i> Download / Cetak Cheat Sheet PDF (1 Halaman)
            </button>
        </div>
    </div>

    <article class="sheet-page">
        <div>
            <header class="sheet-header">
                <div style="flex:1;">
                    <div class="brand-row">
                        <i class="fa-solid fa-graduation-cap" style="color:#fca311;"></i>
                        Skillance Academy • One-Page Study Cheat Sheet
                    </div>
                    <span class="course-pill"><?= htmlspecialchars($courseData['name']) ?></span>
                    <h1 class="topic-title"><?= htmlspecialchars($currentTopic['title']) ?></h1>
                    <div class="cat-sub"><i class="fa-solid fa-folder-open"></i> <?= htmlspecialchars($currentCategory) ?></div>
                </div>
                <div style="text-align:center; flex-shrink:0;">
                    <img src="<?= htmlspecialchars($qrUrl) ?>" alt="QR Materi" width="76" height="76" style="border:1px solid #cbd5e1; border-radius:8px; padding:3px; background:#fff;">
                    <div style="font-size:9.5px; color:#64748b; margin-top:2px;">Scan ke Lab Interaktif</div>
                </div>
            </header>

            <section class="summary-box">
                <strong><i class="fa-solid fa-bullseye" style="color:#04AA6D;"></i> Inti Konsep:</strong>
                <?= htmlspecialchars($currentTopic['summary'] ?? 'Rangkuman praktis dan pola siap pakai untuk topik ini.') ?>
            </section>

            <section class="grid-2">
                <div class="card-box">
                    <h2><i class="fa-solid fa-list-check" style="color:#04AA6D;"></i> Poin Kunci Materi</h2>
                    <ul class="points-list">
                        <?php foreach ($keyPoints as $kp): ?>
                            <li><?= htmlspecialchars(mb_strimwidth($kp, 0, 175, '...')) ?></li>
                        <?php endforeach; ?>
                        <?php if (empty($keyPoints)): ?>
                            <li>Pahami konsep inti dari contoh kode dan praktikkan di Code Lab.</li>
                        <?php endif; ?>
                    </ul>
                </div>

                <div class="card-box">
                    <h2><i class="fa-solid fa-sitemap" style="color:#d97706;"></i> Peta Topik Sejalur</h2>
                    <ul class="points-list">
                        <?php foreach (array_slice($categoryPeers, 0, 6) as $peer): ?>
                            <li>
                                <?php if ($peer['key'] === $currentTopicKey): ?>
                                    <strong><?= htmlspecialchars($peer['title']) ?> (Topik Ini)</strong>
                                <?php else: ?>
                                    <?= htmlspecialchars($peer['title']) ?>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </section>

            <?php if (!empty($currentTopic['example_code'])): ?>
                <section style="margin-bottom:14px;">
                    <div style="font-size:12.5px; font-weight:800; color:#0d2e5c; margin-bottom:6px;">
                        <i class="fa-solid fa-code" style="color:#04AA6D;"></i> Referensi Kode Praktikum (<?= htmlspecialchars($currentTopic['example_title'] ?? 'Contoh Implementasi') ?>):
                    </div>
                    <pre class="code-snippet"><?= htmlspecialchars(mb_strimwidth($currentTopic['example_code'], 0, 1850, "\n... (buka Code Lab untuk skrip penuh)")) ?></pre>
                </section>
            <?php endif; ?>

            <?php if (!empty($currentTopic['quiz'])):
                $ansIdx = (int)$currentTopic['quiz']['answer'];
                $ansText = $currentTopic['quiz']['options'][$ansIdx] ?? '';
            ?>
                <section class="quiz-recap">
                    <strong><i class="fa-solid fa-lightbulb" style="color:#d97706;"></i> Cek Pemahaman Cepat:</strong>
                    <?= htmlspecialchars($currentTopic['quiz']['q']) ?><br>
                    <span style="color:#166534; font-weight:700;">Jawaban Tepat:</span> <?= htmlspecialchars($ansText) ?> —
                    <span style="color:#475569;"><?= htmlspecialchars($currentTopic['quiz']['explanation'] ?? '') ?></span>
                </section>
            <?php endif; ?>
        </div>

        <footer class="sheet-footer">
            <div><strong>Skillance Academy Indonesia</strong> • academy.skillance.cloud</div>
            <div>Kode Topik: <code><?= htmlspecialchars($currentCourse . '/' . $currentTopicKey) ?></code> • Dicetak <?= date('d M Y') ?></div>
        </footer>
    </article>
</body>
</html>
