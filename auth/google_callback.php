<?php
session_start();
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/auth_helper.php';

$clientId     = $_ENV['GOOGLE_CLIENT_ID'] ?? (function_exists('getenv') ? getenv('GOOGLE_CLIENT_ID') : '');
$clientSecret = $_ENV['GOOGLE_CLIENT_SECRET'] ?? (function_exists('getenv') ? getenv('GOOGLE_CLIENT_SECRET') : '');
$redirectUri  = $_ENV['GOOGLE_REDIRECT_URI'] ?? 'https://skillance.cloud/auth/google_callback.php';
$defaultCallback = 'https://skillance.cloud/auth/google_callback.php';

if (isset($_GET['error'])) {
    $_SESSION['login_error'] = "Login Google Dibatalkan atau Error: " . htmlspecialchars($_GET['error']);
    header("Location: index.php" . (!empty($_SESSION['auth_redirect']) ? '?ref=' . urlencode($_SESSION['auth_redirect']) : ''));
    exit();
}

if (!isset($_GET['code'])) {
    header("Location: index.php");
    exit();
}

$code = $_GET['code'];

// Tukar authorization code dengan access token
$ch = curl_init('https://oauth2.googleapis.com/token');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
    'code'          => $code,
    'client_id'     => $clientId,
    'client_secret' => $clientSecret,
    'redirect_uri'  => $redirectUri,
    'grant_type'    => 'authorization_code'
]));
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$tokenData = json_decode($response, true);

if (!isset($tokenData['access_token'])) {
    // Coba fallback dengan default callback jika redirect uri sebelumnya berbeda
    if ($redirectUri !== $defaultCallback) {
        $ch = curl_init('https://oauth2.googleapis.com/token');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
            'code'          => $code,
            'client_id'     => $clientId,
            'client_secret' => $clientSecret,
            'redirect_uri'  => $defaultCallback,
            'grant_type'    => 'authorization_code'
        ]));
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        $response = curl_exec($ch);
        $tokenData = json_decode($response, true);
        curl_close($ch);
    }
}

if (!isset($tokenData['access_token'])) {
    $_SESSION['login_error'] = "Gagal menukar token dengan Google: " . ($tokenData['error_description'] ?? 'Silakan coba lagi.');
    header("Location: index.php");
    exit();
}

// Ambil info profil user dari Google
$ch = curl_init('https://www.googleapis.com/oauth2/v3/userinfo');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Authorization: Bearer ' . $tokenData['access_token']
]);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$userInfoResponse = curl_exec($ch);
curl_close($ch);

$googleUser = json_decode($userInfoResponse, true);

if (!isset($googleUser['sub']) || !isset($googleUser['email'])) {
    $_SESSION['login_error'] = "Gagal mengambil data profil Google.";
    header("Location: index.php");
    exit();
}

$googleId = $googleUser['sub'];
$email    = strtolower(trim($googleUser['email']));
$name     = $googleUser['name'] ?? explode('@', $email)[0];
$photo    = $googleUser['picture'] ?? null;

// Cek apakah user sudah terdaftar di database
$stmt = $conn->prepare("SELECT * FROM `users` WHERE `google_id` = ? OR `email` = ? LIMIT 1");
$stmt->bind_param("ss", $googleId, $email);
$stmt->execute();
$res = $stmt->get_result();

$userId = null;
$role   = 'pengguna';
$userType = 'umum';
$assignedRoles = 'pengguna,umum';
$partnerSlug = 'umum';
$positionTitle = '';
$isNewUser = false;

if ($res->num_rows > 0) {
    $existing = $res->fetch_assoc();
    $userId = $existing['id'];
    $role   = skillanceNormalizePrimaryRole($existing['role'] ?? 'pengguna');
    $userType = $existing['user_type'] ?? 'umum';
    $defaultAssigned = ($role === 'admin') ? 'admin,keuangan,pengguna' : ('pengguna,' . ($userType === 'mahasiswa' ? 'mahasiswa' : 'umum'));
    $assignedRoles = !empty($existing['assigned_roles']) ? $existing['assigned_roles'] : $defaultAssigned;
    $partnerSlug = $existing['partner_slug'] ?? 'umum';
    $positionTitle = $existing['position_title'] ?? '';

    // Update google_id dan photo jika belum ada
    $updateStmt = $conn->prepare("UPDATE `users` SET `google_id` = ?, `photo` = IFNULL(`photo`, ?) WHERE `id` = ?");
    $updateStmt->bind_param("ssi", $googleId, $photo, $userId);
    $updateStmt->execute();
    $updateStmt->close();
} else {
    // User baru -> Otomatis daftar sebagai pengguna umum
    $isNewUser = true;
    $assignedRoles = 'pengguna,umum';
    $partnerSlug = 'umum';
    $insertStmt = $conn->prepare("INSERT INTO `users` (`name`, `email`, `google_id`, `photo`, `role`, `user_type`, `assigned_roles`, `partner_slug`) VALUES (?, ?, ?, ?, 'pengguna', 'umum', ?, ?)");
    $insertStmt->bind_param("ssssss", $name, $email, $googleId, $photo, $assignedRoles, $partnerSlug);
    $insertStmt->execute();
    $userId = $insertStmt->insert_id;
    $role = 'pengguna';
    $insertStmt->close();
}
$stmt->close();

// Set session lengkap
$_SESSION['user_id']        = $userId;
$_SESSION['user_name']      = $name;
$_SESSION['user_email']     = $email;
$_SESSION['user_role']      = $role;
$_SESSION['user_photo']     = $photo;
$_SESSION['user_type']      = $userType;
$_SESSION['assigned_roles'] = $assignedRoles;
$_SESSION['partner_slug']   = $partnerSlug;
$_SESSION['position_title'] = $positionTitle;

$isAcademyRef = (!empty($_SESSION['auth_redirect']) && ($_SESSION['auth_redirect'] === 'academy' || strpos($_SESSION['auth_redirect'], 'academy') !== false));
$academyTarget = $_SESSION['auth_academy_target'] ?? null;
unset($_SESSION['auth_redirect'], $_SESSION['auth_academy_target']);

$dest = skillanceResolvePostLoginRedirect($conn, [
    'id' => $userId,
    'role' => $role,
    'assigned_roles' => $assignedRoles,
    'partner_slug' => $partnerSlug
], $academyTarget, $isAcademyRef);

header("Location: " . $dest);
exit();
