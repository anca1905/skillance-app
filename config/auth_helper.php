<?php
/**
 * Shared Unified Authentication & SSO Helper
 * Menyatukan portal login/register Skillance Digital Indonesia & Skillance Academy
 */

if (!function_exists('skillanceIsLocalhost')) {
    function skillanceIsLocalhost(): bool {
        $host = strtolower($_SERVER['HTTP_HOST'] ?? '');
        return ($host === 'localhost' || strpos($host, 'localhost:') === 0 || strpos($host, '127.0.0.1') === 0);
    }
}

if (!function_exists('skillanceMainBaseUrl')) {
    function skillanceMainBaseUrl(): string {
        if (skillanceIsLocalhost()) {
            $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
            if (strpos($script, '/skillance/') !== false) {
                return '/skillance';
            }
            return '';
        }
        return 'https://skillance.cloud';
    }
}

if (!function_exists('skillanceAcademyBaseUrl')) {
    function skillanceAcademyBaseUrl(): string {
        if (skillanceIsLocalhost()) {
            return skillanceMainBaseUrl() . '/academy';
        }
        return 'https://academy.skillance.cloud';
    }
}

if (!function_exists('skillanceSanitizeAcademyTarget')) {
    function skillanceSanitizeAcademyTarget(?string $target): string {
        $target = trim((string)$target);
        if ($target === '') {
            return 'my-learning.php';
        }

        // Prevent open external redirects
        if (preg_match('#^https?://#i', $target) || strpos($target, '//') === 0) {
            $parsed = @parse_url($target);
            $host = strtolower($parsed['host'] ?? '');
            $allowedHosts = ['academy.skillance.cloud', 'skillance.cloud', 'localhost', '127.0.0.1'];
            if (!in_array($host, $allowedHosts, true)) {
                return 'my-learning.php';
            }
            $path = ltrim($parsed['path'] ?? '', '/');
            if (strpos($path, 'skillance/academy/') === 0) {
                $path = substr($path, strlen('skillance/academy/'));
            } elseif (strpos($path, 'academy/') === 0) {
                $path = substr($path, strlen('academy/'));
            }
            $query = !empty($parsed['query']) ? ('?' . $parsed['query']) : '';
            $target = $path . $query;
        } else {
            $target = ltrim($target, '/');
            if (strpos($target, 'academy/') === 0) {
                $target = substr($target, strlen('academy/'));
            }
        }

        $parts = @parse_url($target);
        $base = basename($parts['path'] ?? '');
        $validTargets = [
            'my-learning.php',
            'index.php',
            'exam.php',
            'learn.php',
            'partner-portal.php',
            'dashboard-partner.php',
            'bootcamp.php',
            'bootcamp-register.php',
            'projects.php',
            'roadmap.php',
            'verify.php'
        ];

        if (!in_array($base, $validTargets, true)) {
            return 'my-learning.php';
        }

        $queryStr = !empty($parts['query']) ? ('?' . $parts['query']) : '';
        return $base . $queryStr;
    }
}

if (!function_exists('skillanceNormalizePrimaryRole')) {
    function skillanceNormalizePrimaryRole(?string $rawRole): string {
        $r = strtolower(trim((string)$rawRole));
        if ($r === 'admin') {
            return 'admin';
        }
        if ($r === 'keuangan' || $r === 'bendahara') {
            return 'keuangan';
        }
        return 'pengguna';
    }
}

if (!function_exists('skillanceBuildAcademySsoUrl')) {
    function skillanceBuildAcademySsoUrl($conn, int $userId, string $target = 'my-learning.php'): string {
        $safeTarget = skillanceSanitizeAcademyTarget($target);
        $academyBase = skillanceAcademyBaseUrl();

        if ($conn && $conn instanceof mysqli && !$conn->connect_error && $userId > 0) {
            $token = bin2hex(random_bytes(32));
            $expiresAt = date('Y-m-d H:i:s', time() + 300);
            $ssoStmt = @$conn->prepare("INSERT INTO `sso_tokens` (`token`, `user_id`, `expires_at`) VALUES (?, ?, ?)");
            if ($ssoStmt) {
                $ssoStmt->bind_param("sis", $token, $userId, $expiresAt);
                $ok = $ssoStmt->execute();
                $ssoStmt->close();
                if ($ok) {
                    return $academyBase . '/auth/sso.php?token=' . urlencode($token) . '&target=' . urlencode($safeTarget);
                }
            }
        }

        return $academyBase . '/' . $safeTarget;
    }
}

if (!function_exists('skillanceResolvePostLoginRedirect')) {
    function skillanceResolvePostLoginRedirect($conn, array $userRow, ?string $academyTarget = null, bool $isAcademyRef = false): string {
        $role = skillanceNormalizePrimaryRole($userRow['role'] ?? 'pengguna');
        $userId = (int)($userRow['id'] ?? 0);
        $assignedStr = strtolower((string)($userRow['assigned_roles'] ?? ''));
        $assignedArr = array_filter(array_map('trim', explode(',', $assignedStr)));
        $partnerSlug = trim((string)($userRow['partner_slug'] ?? 'msc-usn')) ?: 'msc-usn';

        $hasExplicitAcademyTarget = !empty($academyTarget);
        $target = $hasExplicitAcademyTarget ? skillanceSanitizeAcademyTarget($academyTarget) : '';

        if ($role === 'admin') {
            if ($hasExplicitAcademyTarget) {
                return skillanceBuildAcademySsoUrl($conn, $userId, $target);
            }
            if ($isAcademyRef) {
                return skillanceBuildAcademySsoUrl($conn, $userId, 'my-learning.php');
            }
            return '../dashboard/index.php';
        }

        if ($role === 'keuangan') {
            return '../dashboard/finance/index.php';
        }

        // Peran Pengguna (Mahasiswa, Umum, serta Fakultas/UKM yang diatur Admin)
        if ($hasExplicitAcademyTarget) {
            return skillanceBuildAcademySsoUrl($conn, $userId, $target);
        }

        if (!$isAcademyRef && (in_array('dekanat', $assignedArr, true) || in_array('ormawa', $assignedArr, true))) {
            return skillanceBuildAcademySsoUrl($conn, $userId, 'dashboard-partner.php?partner=' . urlencode($partnerSlug));
        }

        return skillanceBuildAcademySsoUrl($conn, $userId, 'my-learning.php');
    }
}
