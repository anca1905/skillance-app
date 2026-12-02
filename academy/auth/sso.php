<?php
session_start();
require_once __DIR__ . '/../config/config.php';

$token = trim($_GET['token'] ?? '');

if (empty($token)) {
    header("Location: ../index.php?error=token_missing");
    exit();
}

// 1. Validasi token SSO dari database bersama
$userData = null;
if ($conn && $conn instanceof mysqli && !$conn->connect_error) {
    $stmt = @$conn->prepare("SELECT s.id as token_id, s.user_id, u.name, u.email, u.role, u.photo, u.user_type, u.assigned_roles, u.partner_slug, u.position_title FROM `sso_tokens` s JOIN `users` u ON s.user_id = u.id WHERE s.token = ? AND s.expires_at > NOW() LIMIT 1");
    if ($stmt) {
        $stmt->bind_param("s", $token);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res && $res->num_rows > 0) {
            $userData = $res->fetch_assoc();
        }
        $stmt->close();
    }
}

if (!$userData) {
    // Fallback jika pada localhost session sudah aktif dari domain yang sama
    if (!empty($_SESSION['user_id'])) {
        $userData = [
            'token_id' => 0,
            'user_id' => $_SESSION['user_id'],
            'name' => $_SESSION['user_name'] ?? 'Siswa Skillance',
            'email' => $_SESSION['user_email'] ?? '',
            'role' => $_SESSION['user_role'] ?? 'pengguna',
            'photo' => $_SESSION['user_photo'] ?? '',
            'user_type' => $_SESSION['user_type'] ?? 'umum',
            'assigned_roles' => $_SESSION['assigned_roles'] ?? 'pengguna',
            'partner_slug' => $_SESSION['partner_slug'] ?? 'msc-usn',
            'position_title' => $_SESSION['position_title'] ?? ''
        ];
    } else {
        header("Location: ../index.php?error=token_invalid_or_expired");
        exit();
    }
} else {
    // 2. Hapus token agar hanya bisa digunakan 1 kali (secure one-time token)
    $tokenId = (int)$userData['token_id'];
    if ($tokenId > 0 && $conn) {
        $delStmt = $conn->prepare("DELETE FROM `sso_tokens` WHERE `id` = ?");
        if ($delStmt) {
            $delStmt->bind_param("i", $tokenId);
            $delStmt->execute();
            $delStmt->close();
        }
    }
}

$userId = (int)$userData['user_id'];
$rawRole = strtolower(trim($userData['role'] ?? 'pengguna'));
$normRole = ($rawRole === 'admin') ? 'admin' : (($rawRole === 'keuangan' || $rawRole === 'bendahara') ? 'keuangan' : 'pengguna');
$userType = $userData['user_type'] ?? 'umum';
$assignedRoles = $userData['assigned_roles'] ?? ('pengguna,' . ($userType === 'mahasiswa' ? 'mahasiswa' : 'umum'));
$partnerSlug = !empty($userData['partner_slug']) ? $userData['partner_slug'] : 'msc-usn';
$positionTitle = $userData['position_title'] ?? '';

// 3. Set Session di Academy
$_SESSION['academy_user_id']    = $userId;
$_SESSION['academy_user_name']  = $userData['name'];
$_SESSION['academy_user_email'] = $userData['email'];
$_SESSION['academy_user_role']  = $normRole;
$_SESSION['academy_user_photo'] = $userData['photo'];
$_SESSION['academy_user_type']  = $userType;

// Set session standar
$_SESSION['user_id']        = $userId;
$_SESSION['user_name']      = $userData['name'];
$_SESSION['user_email']     = $userData['email'];
$_SESSION['user_role']      = $normRole;
$_SESSION['user_photo']     = $userData['photo'];
$_SESSION['user_type']      = $userType;
$_SESSION['assigned_roles'] = $assignedRoles;
$_SESSION['partner_slug']   = $partnerSlug;
$_SESSION['position_title'] = $positionTitle;

// Jika memiliki role Fakultas (dekanat) / UKM (ormawa) / Admin dari pengaturan Admin, otorisasi panel mitra otomatis
$rolesArr = array_filter(array_map('trim', explode(',', strtolower($assignedRoles))));
if ($normRole === 'admin' || in_array('admin', $rolesArr, true) || in_array('dekanat', $rolesArr, true) || in_array('ormawa', $rolesArr, true)) {
    $_SESSION['partner_auth_' . $partnerSlug] = true;
    $_SESSION['partner_role_' . $partnerSlug] = in_array('dekanat', $rolesArr, true) ? 'dekanat' : (in_array('ormawa', $rolesArr, true) ? 'ormawa' : 'admin');
}

// 4. Pastikan ada pendaftaran track awal jika baru pertama kali login
if ($conn && $conn instanceof mysqli && !$conn->connect_error) {
    $trackCheck = @$conn->prepare("SELECT id FROM `academy_enrollments` WHERE `user_id` = ? LIMIT 1");
    if ($trackCheck) {
        $trackCheck->bind_param("i", $userId);
        $trackCheck->execute();
        if ($trackCheck->get_result()->num_rows === 0) {
            $insTrack = @$conn->prepare("INSERT INTO `academy_enrollments` (`user_id`, `track_id`, `progress_percent`, `status`) VALUES (?, 'web_frontend', 10, 'learning')");
            if ($insTrack) {
                $insTrack->bind_param("i", $userId);
                $insTrack->execute();
                $insTrack->close();
            }
        }
        $trackCheck->close();
    }
}

$target = trim($_GET['target'] ?? '');
$targetPath = 'my-learning.php';

// Validasi target lokal untuk keamanan redirect
if (!empty($target) && !preg_match('#^https?://#i', $target) && strpos($target, '//') === false) {
    $targetPath = ltrim($target, '/');
}

$sep = (strpos($targetPath, '?') !== false) ? '&' : '?';
header("Location: ../" . $targetPath . $sep . "logged_in=1");
exit();
