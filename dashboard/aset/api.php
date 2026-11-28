<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../../config/config.php';

// Auth Check
$currentUserRole = strtolower(trim($_SESSION['user_role'] ?? $_SESSION['role'] ?? ''));
$currentUserId = (int)($_SESSION['user_id'] ?? 0);
$currentUserEmail = strtolower(trim($_SESSION['user_email'] ?? ''));
$currentUserName = strtolower(trim($_SESSION['user_name'] ?? ''));

$isAuthorized = (
    in_array($currentUserRole, ['admin', 'direktur', 'director', 'ceo', 'bendahara', 'leader', 'pimpinan'])
    || in_array($currentUserId, [1, 4])
    || strpos($currentUserEmail, 'arsyad') !== false
    || strpos($currentUserName, 'arsyad') !== false
);

if (!isset($_SESSION['user_id']) || !$isAuthorized) {
    http_response_code(403);
    echo json_encode(['status' => 'error', 'message' => 'Akses ditolak. Silakan login sebagai pengelola.']);
    exit();
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';

// GET NEXT ASSET CODE & BARCODE
if ($action === 'get_next_code') {
    $category = trim($_GET['category'] ?? 'IT');
    $prefixMap = [
        'IT' => 'SDI-IT-',
        'Hardware & Komputer' => 'SDI-IT-',
        'IT & Software Development' => 'SDI-IT-',
        'PRN' => 'SDI-PRN-',
        'Mesin Percetakan & Aquiris' => 'SDI-PRN-',
        'Percetakan & Merchandise Aquiris' => 'SDI-PRN-',
        'MED' => 'SDI-MED-',
        'Peralatan Liputan & Media' => 'SDI-MED-',
        'Media Siber & Jurnalistik' => 'SDI-MED-',
        'OFC' => 'SDI-OFC-',
        'Infrastruktur Kantor' => 'SDI-OFC-',
        'Manajemen & Kantor Pusat' => 'SDI-OFC-'
    ];

    $prefix = $prefixMap[$category] ?? 'SDI-GEN-';
    
    // Count existing with this prefix
    $like = $prefix . '%';
    $stmt = $conn->prepare("SELECT asset_code FROM company_assets WHERE asset_code LIKE ? ORDER BY id DESC LIMIT 1");
    $stmt->bind_param("s", $like);
    $stmt->execute();
    $res = $stmt->get_result();
    
    $nextNum = 1;
    if ($row = $res->fetch_assoc()) {
        $lastCode = $row['asset_code'];
        $numPart = (int)substr($lastCode, strlen($prefix));
        if ($numPart > 0) {
            $nextNum = $numPart + 1;
        }
    }
    
    $nextCode = $prefix . str_pad($nextNum, 3, '0', STR_PAD_LEFT);
    
    // Generate barcode ID: Category digit + Random/sequence (e.g. 10132260X)
    $catDigit = '1';
    if (strpos($prefix, 'PRN') !== false) $catDigit = '2';
    if (strpos($prefix, 'MED') !== false) $catDigit = '3';
    if (strpos($prefix, 'OFC') !== false) $catDigit = '4';
    
    $barcodeId = $catDigit . '01' . date('ym') . str_pad($nextNum, 2, '0', STR_PAD_LEFT);

    echo json_encode([
        'status' => 'success',
        'next_code' => $nextCode,
        'next_barcode' => $barcodeId
    ]);
    exit();
}

// GET ASSET DETAIL
if ($action === 'get_asset') {
    $id = (int)($_GET['id'] ?? 0);
    $stmt = $conn->prepare("SELECT * FROM company_assets WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        echo json_encode(['status' => 'success', 'data' => $row]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Data aset tidak ditemukan']);
    }
    exit();
}

// SAVE ASSET (CREATE OR UPDATE)
if ($action === 'save_asset') {
    $id = (int)($_POST['id'] ?? 0);
    $asset_code = trim($_POST['asset_code'] ?? '');
    $barcode_id = trim($_POST['barcode_id'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $category = trim($_POST['category'] ?? 'Hardware & Komputer');
    $unit_bisnis = trim($_POST['unit_bisnis'] ?? 'IT & Software Development');
    $brand_model = trim($_POST['brand_model'] ?? '');
    $serial_number = trim($_POST['serial_number'] ?? '');
    $purchase_date = !empty($_POST['purchase_date']) ? $_POST['purchase_date'] : null;
    $purchase_cost = (float)str_replace(['.', ',', ' '], '', $_POST['purchase_cost'] ?? '0');
    $condition_status = trim($_POST['condition_status'] ?? 'Baik');
    $location = trim($_POST['location'] ?? 'Kantor Skillance');
    $assigned_to = trim($_POST['assigned_to'] ?? 'Muh Arsyad Ramsi');
    $notes = trim($_POST['notes'] ?? '');

    if (empty($asset_code) || empty($barcode_id) || empty($name)) {
        echo json_encode(['status' => 'error', 'message' => 'Kode Aset, Barcode ID, dan Nama Aset wajib diisi!']);
        exit();
    }

    if ($id > 0) {
        // Check uniqueness excluding current id
        $chk = $conn->prepare("SELECT id FROM company_assets WHERE (asset_code = ? OR barcode_id = ?) AND id != ?");
        $chk->bind_param("ssi", $asset_code, $barcode_id, $id);
        $chk->execute();
        if ($chk->get_result()->num_rows > 0) {
            echo json_encode(['status' => 'error', 'message' => 'Kode Aset atau Barcode ID sudah digunakan oleh aset lain!']);
            exit();
        }

        $stmt = $conn->prepare("UPDATE company_assets SET asset_code=?, barcode_id=?, name=?, category=?, unit_bisnis=?, brand_model=?, serial_number=?, purchase_date=?, purchase_cost=?, condition_status=?, location=?, assigned_to=?, notes=? WHERE id=?");
        $stmt->bind_param("ssssssssdssssi", $asset_code, $barcode_id, $name, $category, $unit_bisnis, $brand_model, $serial_number, $purchase_date, $purchase_cost, $condition_status, $location, $assigned_to, $notes, $id);
        
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Data aset berhasil diperbarui!']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal memperbarui: ' . $conn->error]);
        }
    } else {
        // Check uniqueness
        $chk = $conn->prepare("SELECT id FROM company_assets WHERE asset_code = ? OR barcode_id = ?");
        $chk->bind_param("ss", $asset_code, $barcode_id);
        $chk->execute();
        if ($chk->get_result()->num_rows > 0) {
            echo json_encode(['status' => 'error', 'message' => 'Kode Aset atau Barcode ID sudah terdaftar! Gunakan kode lain.']);
            exit();
        }

        $stmt = $conn->prepare("INSERT INTO company_assets (asset_code, barcode_id, name, category, unit_bisnis, brand_model, serial_number, purchase_date, purchase_cost, condition_status, location, assigned_to, notes) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssssdssss", $asset_code, $barcode_id, $name, $category, $unit_bisnis, $brand_model, $serial_number, $purchase_date, $purchase_cost, $condition_status, $location, $assigned_to, $notes);

        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Aset baru berhasil ditambahkan!']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal menyimpan: ' . $conn->error]);
        }
    }
    exit();
}

// DELETE ASSET
if ($action === 'delete_asset') {
    $id = (int)($_POST['id'] ?? 0);
    if ($id <= 0) {
        echo json_encode(['status' => 'error', 'message' => 'ID aset tidak valid']);
        exit();
    }

    $stmt = $conn->prepare("DELETE FROM company_assets WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Aset berhasil dihapus']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus aset: ' . $conn->error]);
    }
    exit();
}

echo json_encode(['status' => 'error', 'message' => 'Aksi tidak dikenal']);
