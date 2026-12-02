<?php
session_start();

// Deteksi environment (localhost vs production subdomain)
$host = strtolower($_SERVER['HTTP_HOST'] ?? '');
$isLocal = ($host === 'localhost' || strpos($host, 'localhost:') === 0 || strpos($host, '127.0.0.1') === 0);
$mainBase = $isLocal ? '/skillance' : 'https://skillance.cloud';

$redirectTarget = trim($_GET['redirect'] ?? 'my-learning.php');
$notice = trim($_GET['notice'] ?? '');
$tab = trim($_GET['tab'] ?? '');

// Jika sudah login di Academy, langsung arahkan ke tujuan sesuai role
if (!empty($_SESSION['user_id'])) {
    $currentRole = strtolower(trim($_SESSION['user_role'] ?? 'pengguna'));
    if ($currentRole === 'admin') {
        header("Location: " . $mainBase . "/dashboard/index.php");
        exit();
    } elseif ($currentRole === 'keuangan' || $currentRole === 'bendahara') {
        header("Location: " . $mainBase . "/dashboard/finance/index.php");
        exit();
    } else {
        $parsed = @parse_url($redirectTarget);
        $base = basename($parsed['path'] ?? '');
        $validTargets = [
            'my-learning.php', 'index.php', 'partner-portal.php',
            'dashboard-partner.php', 'exam.php', 'bootcamp.php',
            'bootcamp-register.php', 'learn.php', 'projects.php', 'roadmap.php'
        ];
        $cleanTarget = 'my-learning.php';
        if (in_array($base, $validTargets, true)) {
            $cleanTarget = $base . (!empty($parsed['query']) ? ('?' . $parsed['query']) : '');
        }
        header("Location: " . $cleanTarget);
        exit();
    }
}

// Portal Auth Tunggal: Gabungkan seluruh Login & Register Academy ke auth/index.php utama
$authUrl = $mainBase . '/auth/index.php?ref=academy';
if (!empty($redirectTarget)) {
    $authUrl .= '&redirect=' . urlencode($redirectTarget);
}
if (!empty($notice)) {
    $authUrl .= '&notice=' . urlencode($notice);
}
if ($tab === 'register') {
    $authUrl .= '&tab=register';
}

header("Location: " . $authUrl);
exit();
