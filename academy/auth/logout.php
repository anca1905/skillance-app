<?php
session_start();
$_SESSION = [];
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}
session_destroy();

if (isset($_GET['local_only'])) {
    header("Location: ../index.php?logged_out=1");
    exit();
}

$host = strtolower($_SERVER['HTTP_HOST'] ?? '');
$isLocal = ($host === 'localhost' || strpos($host, 'localhost:') === 0 || strpos($host, '127.0.0.1') === 0);
$mainBase = $isLocal ? '/skillance' : 'https://skillance.cloud';

header("Location: " . $mainBase . "/auth/logout.php?ref=academy_done");
exit();
