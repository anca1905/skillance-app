<?php
/**
 * Secure Automatic Digital Product / Project Kit Downloader
 * Memverifikasi status invoice 'verified' pada academy_orders sebelum mengalirkan file ZIP.
 */
if (session_status() === PHP_SESSION_NONE) {
    @session_start();
}
require_once __DIR__ . '/config/config.php';

$kitMap = [
    'sidesa'            => __DIR__ . '/downloads/sidesa-bundle-master.zip',
    'pos-kasir'         => __DIR__ . '/downloads/pos-kasir-bundle.zip',
    'sarpras-kampus'    => __DIR__ . '/downloads/sarpras-kampus-bundle.zip',
    'ecommerce-payment' => __DIR__ . '/downloads/ecommerce-payment-bundle.zip',
    'qa-automation-kit' => __DIR__ . '/downloads/qa-automation-kit.zip',
    'laravel-api-starter'=> __DIR__ . '/downloads/laravel-api-starter.zip',
];

$invoiceNo = trim($_GET['invoice'] ?? '');
$productId = trim($_GET['kit'] ?? '');
$isAllowed = false;

$sessRole = strtolower(trim($_SESSION['user_role'] ?? ''));
if (!empty($_SESSION['user_id']) && $sessRole === 'admin' && isset($kitMap[$productId])) {
    $isAllowed = true;
}

if (!$isAllowed && $invoiceNo !== '' && $conn && $conn instanceof mysqli && !$conn->connect_error) {
    $stmt = $conn->prepare("SELECT product_id, status FROM academy_orders WHERE invoice_no = ? LIMIT 1");
    if ($stmt) {
        $stmt->bind_param('s', $invoiceNo);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($row && strtolower($row['status']) === 'verified') {
            $productId = $row['product_id'];
            if (isset($kitMap[$productId])) {
                $isAllowed = true;
            }
        }
    }
}

if (!$isAllowed || !isset($kitMap[$productId]) || !file_exists($kitMap[$productId])) {
    http_response_code(403);
    header('Content-Type: text/html; charset=utf-8');
    echo "<!DOCTYPE html><html lang='id'><head><meta charset='UTF-8'><title>Akses Download Terkunci</title>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'></head>
    <body class='bg-light d-flex align-items-center justify-content-center min-vh-100 p-3'>
    <div class='card shadow-sm border-0 rounded-4 p-4 text-center' style='max-width:460px;'>
        <h4 class='fw-bold text-danger mb-2'>Akses Unduhan Belum Terverifikasi</h4>
        <p class='small text-muted mb-3'>Pastikan nomor invoice Anda berstatus <strong>VERIFIED</strong> (lunas) pada sistem Skillance Academy sebelum mengunduh paket ZIP source code &amp; dokumentasi.</p>
        <a href='projects.php' class='btn btn-primary rounded-pill fw-bold'>Kembali ke Katalog Proyek &raquo;</a>
    </div></body></html>";
    exit();
}

$filePath = $kitMap[$productId];
$fileName = basename($filePath);

header('Content-Description: File Transfer');
header('Content-Type: application/zip');
header('Content-Disposition: attachment; filename="' . $fileName . '"');
header('Expires: 0');
header('Cache-Control: must-revalidate');
header('Pragma: public');
header('Content-Length: ' . filesize($filePath));
readfile($filePath);
exit();
