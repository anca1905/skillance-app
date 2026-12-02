<?php
session_start();
require_once __DIR__ . '/../config/auth_helper.php';

$ref = $_GET['ref'] ?? '';

// Hapus semua variabel sesi
$_SESSION = [];

// Hapus cookie sesi jika ada
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Hancurkan sesi
session_destroy();

if ($ref === 'academy_done') {
    header("Location: " . skillanceAcademyBaseUrl() . "/index.php?logged_out=1");
    exit();
}

if ($ref === 'academy') {
    header("Location: " . skillanceAcademyBaseUrl() . "/auth/logout.php?local_only=1");
    exit();
}

// Redirect ke halaman login auth tunggal
header("Location: index.php?logged_out=1");
exit();
