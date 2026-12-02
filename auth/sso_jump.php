<?php
session_start();
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/auth_helper.php';

// Jika belum login, arahkan ke auth tunggal dengan referer academy
if (!isset($_SESSION['user_id'])) {
    $targetParam = !empty($_GET['target']) ? ('&redirect=' . urlencode($_GET['target'])) : '';
    header("Location: index.php?ref=academy" . $targetParam);
    exit();
}

$userId = (int)$_SESSION['user_id'];
$target = trim($_GET['target'] ?? 'my-learning.php');
$targetUrl = skillanceBuildAcademySsoUrl($conn, $userId, $target);

header("Location: " . $targetUrl);
exit();
