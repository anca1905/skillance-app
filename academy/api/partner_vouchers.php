<?php
/**
 * Skillance Academy B2B Institutional Batch Voucher & Seat Quota API
 * Mendukung lisensi per angkatan / semester (Rp25.000 - Rp50.000 / mahasiswa)
 * serta pencatatan kelulusan & nilai SKPI otomatis untuk Dashboard Mitra.
 */
if (session_status() === PHP_SESSION_NONE) {
    @session_start();
}
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/config.php';

if (!$conn || !($conn instanceof mysqli) || $conn->connect_error) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Koneksi database tidak tersedia.']);
    exit();
}

// Auto-create tables (idempotent)
$conn->query("
    CREATE TABLE IF NOT EXISTS academy_partner_vouchers (
        id BIGINT AUTO_INCREMENT PRIMARY KEY,
        voucher_code VARCHAR(40) UNIQUE NOT NULL,
        partner_slug VARCHAR(60) NOT NULL DEFAULT 'msc-usn',
        institution_name VARCHAR(180) NOT NULL,
        package_name VARCHAR(120) NOT NULL,
        price_per_seat INT NOT NULL DEFAULT 30000,
        seat_quota INT NOT NULL DEFAULT 50,
        used_count INT NOT NULL DEFAULT 0,
        allowed_tracks VARCHAR(255) NOT NULL DEFAULT 'all',
        status VARCHAR(20) NOT NULL DEFAULT 'active',
        invoice_no VARCHAR(60) NULL,
        expires_at DATE NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_partner (partner_slug),
        INDEX idx_status (status)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
");

$conn->query("
    CREATE TABLE IF NOT EXISTS academy_voucher_redemptions (
        id BIGINT AUTO_INCREMENT PRIMARY KEY,
        voucher_code VARCHAR(40) NOT NULL,
        partner_slug VARCHAR(60) NOT NULL DEFAULT 'msc-usn',
        user_id BIGINT NULL,
        student_name VARCHAR(150) NOT NULL,
        student_email VARCHAR(150) NULL,
        track_id VARCHAR(60) NOT NULL,
        track_title VARCHAR(200) NOT NULL,
        certificate_no VARCHAR(60) NULL,
        exam_score INT NOT NULL DEFAULT 0,
        grade VARCHAR(30) NOT NULL DEFAULT 'A',
        redeemed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY uq_redemption (voucher_code, student_name, track_id),
        INDEX idx_partner_red (partner_slug),
        INDEX idx_voucher (voucher_code)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
");

// Seed starter B2B partner batch vouchers sekali saja jika kosong
$cntRes = $conn->query("SELECT COUNT(*) AS cnt FROM academy_partner_vouchers");
if ($cntRes && (int)($cntRes->fetch_assoc()['cnt'] ?? 0) === 0) {
    $seeds = [
        ['MSC2026', 'msc-usn', 'UKM Multimedia Study Club (MSC USN)', 'Paket UKM Pelatihan 50 Mahasiswa', 25000, 50, 12, 'all', 'active', 'INV-2026-B2B-1001', '2027-12-31'],
        ['FTIUSN2026', 'msc-usn', 'Fakultas Teknologi Informasi USN Kolaka', 'Lisensi SKPI Angkatan 100 Mahasiswa', 25000, 100, 18, 'all', 'active', 'INV-2026-B2B-1002', '2027-12-31'],
        ['SKPI2026', 'msc-usn', 'Beasiswa SKPI Mitra Kampus Skillance', 'Paket Beasiswa Kemitraan 40 Kursi', 30000, 40, 7, 'all', 'active', 'INV-2026-B2B-1003', '2027-12-31'],
    ];
    $sStmt = $conn->prepare("
        INSERT IGNORE INTO academy_partner_vouchers
        (voucher_code, partner_slug, institution_name, package_name, price_per_seat, seat_quota, used_count, allowed_tracks, status, invoice_no, expires_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    if ($sStmt) {
        foreach ($seeds as $sd) {
            $sStmt->bind_param('ssssiiissss', $sd[0], $sd[1], $sd[2], $sd[3], $sd[4], $sd[5], $sd[6], $sd[7], $sd[8], $sd[9], $sd[10]);
            $sStmt->execute();
        }
        $sStmt->close();
    }
}

$action = $_GET['action'] ?? ($_POST['action'] ?? 'list');

if ($action === 'validate') {
    $code = strtoupper(trim($_GET['code'] ?? ''));
    $track = trim($_GET['track'] ?? 'all');
    if ($code === '') {
        echo json_encode(['status' => 'error', 'valid' => false, 'message' => 'Kode voucher kosong.']);
        exit();
    }
    $stmt = $conn->prepare("SELECT * FROM academy_partner_vouchers WHERE voucher_code = ? LIMIT 1");
    $stmt->bind_param('s', $code);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$row) {
        echo json_encode(['status' => 'error', 'valid' => false, 'message' => 'Kode voucher tidak ditemukan.']);
        exit();
    }
    if ($row['status'] !== 'active') {
        echo json_encode(['status' => 'error', 'valid' => false, 'message' => 'Voucher belum aktif (menunggu verifikasi pembayaran B2B).']);
        exit();
    }
    if (!empty($row['expires_at']) && $row['expires_at'] < date('Y-m-d')) {
        echo json_encode(['status' => 'error', 'valid' => false, 'message' => 'Masa berlaku batch voucher sudah habis.']);
        exit();
    }
    if ((int)$row['used_count'] >= (int)$row['seat_quota']) {
        echo json_encode(['status' => 'error', 'valid' => false, 'message' => 'Kuota kursi batch voucher ini sudah penuh (' . $row['seat_quota'] . '/' . $row['seat_quota'] . ').']);
        exit();
    }
    $allowed = trim($row['allowed_tracks']);
    if ($track !== 'all' && $allowed !== 'all') {
        $list = array_map('trim', explode(',', $allowed));
        if (!in_array($track, $list, true)) {
            echo json_encode(['status' => 'error', 'valid' => false, 'message' => 'Voucher ini khusus jalur: ' . $allowed]);
            exit();
        }
    }

    echo json_encode([
        'status' => 'success',
        'valid' => true,
        'data' => [
            'voucher_code' => $row['voucher_code'],
            'institution_name' => $row['institution_name'],
            'seat_quota' => (int)$row['seat_quota'],
            'used_count' => (int)$row['used_count'],
            'remaining' => max(0, (int)$row['seat_quota'] - (int)$row['used_count']),
        ]
    ]);
    exit();
}

if ($action === 'list') {
    $partner = trim($_GET['partner'] ?? 'msc-usn');
    $vouchers = [];
    $stmt = $conn->prepare("SELECT * FROM academy_partner_vouchers WHERE partner_slug = ? ORDER BY id DESC");
    $stmt->bind_param('s', $partner);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($r = $res->fetch_assoc()) {
        $r['id'] = (int)$r['id'];
        $r['price_per_seat'] = (int)$r['price_per_seat'];
        $r['seat_quota'] = (int)$r['seat_quota'];
        $r['used_count'] = (int)$r['used_count'];
        $vouchers[] = $r;
    }
    $stmt->close();

    $redemptions = [];
    $rStmt = $conn->prepare("SELECT * FROM academy_voucher_redemptions WHERE partner_slug = ? ORDER BY id DESC LIMIT 100");
    $rStmt->bind_param('s', $partner);
    $rStmt->execute();
    $rRes = $rStmt->get_result();
    while ($rr = $rRes->fetch_assoc()) {
        $rr['exam_score'] = (int)$rr['exam_score'];
        $redemptions[] = $rr;
    }
    $rStmt->close();

    echo json_encode(['status' => 'success', 'vouchers' => $vouchers, 'redemptions' => $redemptions]);
    exit();
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && $action === 'create_batch') {
    $input = json_decode(file_get_contents('php://input'), true);
    if (!is_array($input)) $input = $_POST;

    $partnerSlug = trim($input['partner_slug'] ?? 'msc-usn');
    $instName = trim($input['institution_name'] ?? 'Institusi Mitra Skillance');
    $tierKey = trim($input['tier'] ?? 'prodi_50');
    $allowedTracks = trim($input['allowed_tracks'] ?? 'all') ?: 'all';

    $tiers = [
        'ukm_30' => ['name' => 'Paket UKM / Kelas (30 Mahasiswa)', 'seats' => 30, 'price_per_seat' => 35000],
        'prodi_50' => ['name' => 'Paket Prodi / Semester (50 Mahasiswa)', 'seats' => 50, 'price_per_seat' => 30000],
        'fakultas_100' => ['name' => 'Paket Fakultas / SMK (100 Mahasiswa)', 'seats' => 100, 'price_per_seat' => 25000],
    ];
    $chosen = $tiers[$tierKey] ?? $tiers['prodi_50'];

    $customSeats = (int)($input['custom_seats'] ?? 0);
    if ($customSeats >= 10 && $customSeats <= 1000) {
        $chosen['seats'] = $customSeats;
        $chosen['price_per_seat'] = $customSeats >= 100 ? 25000 : ($customSeats >= 50 ? 30000 : ($customSeats >= 30 ? 35000 : 45000));
        $chosen['name'] = "Paket Lisensi Kustom ({$customSeats} Mahasiswa)";
    }

    $totalNominal = $chosen['seats'] * $chosen['price_per_seat'];
    $prefix = strtoupper(substr(preg_replace('/[^a-zA-Z0-9]/', '', $partnerSlug), 0, 4) ?: 'MITR');
    $voucherCode = 'B2B-' . $prefix . '-' . rand(1000, 9999);
    $invNo = 'INV-2026-B2B-' . rand(1000, 9999);
    $expiresAt = date('Y-m-d', strtotime('+6 months'));

    $sessRole = strtolower(trim($_SESSION['user_role'] ?? ''));
    $isAdmin = (!empty($_SESSION['user_id']) && $sessRole === 'admin');
    $status = $isAdmin ? 'active' : 'pending';
    $orderStatus = $isAdmin ? 'verified' : 'pending';

    $stmt = $conn->prepare("
        INSERT INTO academy_partner_vouchers
        (voucher_code, partner_slug, institution_name, package_name, price_per_seat, seat_quota, used_count, allowed_tracks, status, invoice_no, expires_at)
        VALUES (?, ?, ?, ?, ?, ?, 0, ?, ?, ?, ?)
    ");
    $stmt->bind_param('ssssiissss', $voucherCode, $partnerSlug, $instName, $chosen['name'], $chosen['price_per_seat'], $chosen['seats'], $allowedTracks, $status, $invNo, $expiresAt);
    $ok = $stmt->execute();
    $stmt->close();

    if ($ok) {
        @$conn->query("
            CREATE TABLE IF NOT EXISTS academy_orders (
                id BIGINT AUTO_INCREMENT PRIMARY KEY,
                invoice_no VARCHAR(50) UNIQUE NOT NULL,
                product_id VARCHAR(50) NOT NULL,
                product_title VARCHAR(200) NOT NULL,
                nominal INT NOT NULL DEFAULT 79000,
                buyer_name VARCHAR(150) NULL,
                buyer_whatsapp VARCHAR(30) NULL,
                status VARCHAR(20) NOT NULL DEFAULT 'pending',
                download_url VARCHAR(255) NOT NULL DEFAULT '',
                verified_at DATETIME NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
        ");
        $prodId = 'b2b_' . $voucherCode;
        $prodTitle = $chosen['name'] . ' - ' . $instName;
        $oStmt = $conn->prepare("INSERT IGNORE INTO academy_orders (invoice_no, product_id, product_title, nominal, buyer_name, status) VALUES (?, ?, ?, ?, ?, ?)");
        if ($oStmt) {
            $oStmt->bind_param('sssiss', $invNo, $prodId, $prodTitle, $totalNominal, $instName, $orderStatus);
            $oStmt->execute();
            $oStmt->close();
        }
    }

    echo json_encode([
        'status' => $ok ? 'success' : 'error',
        'data' => [
            'voucher_code' => $voucherCode,
            'invoice_no' => $invNo,
            'package_name' => $chosen['name'],
            'seat_quota' => $chosen['seats'],
            'price_per_seat' => $chosen['price_per_seat'],
            'total_nominal' => $totalNominal,
            'voucher_status' => $status,
            'expires_at' => $expiresAt,
        ]
    ]);
    exit();
}

http_response_code(400);
echo json_encode(['status' => 'error', 'message' => 'Parameter aksi tidak dikenali.']);
