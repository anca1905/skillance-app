<?php
session_start();

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

require_once '../config/config.php';
require_once '../config/auth_helper.php';

$raw = file_get_contents("php://input");
$data = json_decode($raw);
if (!$data && !empty($_POST)) {
    $data = (object)$_POST;
}

if (!empty($data->email) && !empty($data->password)) {

    $email = strtolower(trim($data->email));
    $password = $data->password;

    $stmt = $conn->prepare("SELECT id, name, email, password, role, photo, user_type, assigned_roles, partner_slug, position_title FROM users WHERE email = ? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();

        if (!empty($user['password']) && password_verify($password, $user['password'])) {
            // Normalisasi 3 Peran Utama: admin, keuangan, pengguna (mahasiswa & umum; fakultas/ukm via assigned_roles)
            $role = skillanceNormalizePrimaryRole($user['role'] ?? 'pengguna');
            $userType = $user['user_type'] ?? 'umum';
            $defaultAssigned = ($role === 'admin') ? 'admin,keuangan,pengguna' : ('pengguna,' . ($userType === 'mahasiswa' ? 'mahasiswa' : 'umum'));
            $assignedRoles = !empty($user['assigned_roles']) ? $user['assigned_roles'] : $defaultAssigned;
            $partnerSlug = $user['partner_slug'] ?? 'msc-usn';
            $positionTitle = $user['position_title'] ?? '';

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_role'] = $role;
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_photo'] = $user['photo'];
            $_SESSION['user_type'] = $userType;
            $_SESSION['assigned_roles'] = $assignedRoles;
            $_SESSION['partner_slug'] = $partnerSlug;
            $_SESSION['position_title'] = $positionTitle;

            $isAcademyRef = (!empty($_SESSION['auth_redirect']) && ($_SESSION['auth_redirect'] === 'academy' || strpos($_SESSION['auth_redirect'], 'academy') !== false));
            $academyTarget = $_SESSION['auth_academy_target'] ?? null;
            unset($_SESSION['auth_redirect'], $_SESSION['auth_academy_target']);

            $userForRedirect = [
                'id' => $user['id'],
                'role' => $role,
                'assigned_roles' => $assignedRoles,
                'partner_slug' => $partnerSlug
            ];
            $redirectTarget = skillanceResolvePostLoginRedirect($conn, $userForRedirect, $academyTarget, $isAcademyRef);

            http_response_code(200);
            echo json_encode([
                "status" => "success",
                "message" => "Login berhasil! Mengalihkan ke dashboard...",
                "redirect" => $redirectTarget,
                "user" => [
                    "id" => $user['id'],
                    "name" => $user['name'],
                    "email" => $user['email'],
                    "role" => $role,
                    "assigned_roles" => $assignedRoles,
                    "partner_slug" => $partnerSlug,
                    "position_title" => $positionTitle,
                    "photo" => $user['photo'],
                    "user_type" => $user['user_type'] ?? 'umum'
                ]
            ]);

        } else {
            http_response_code(401);
            echo json_encode([
                "status" => "error",
                "message" => "Email atau password yang Anda masukkan tidak sesuai."
            ]);
        }

    } else {
        http_response_code(401);
        echo json_encode([
            "status" => "error",
            "message" => "Akun dengan email ini belum terdaftar. Silakan daftar terlebih dahulu."
        ]);
    }

    $stmt->close();

} else {
    http_response_code(400);
    echo json_encode([
        "status" => "error",
        "message" => "Mohon isi alamat email dan password."
    ]);
}
