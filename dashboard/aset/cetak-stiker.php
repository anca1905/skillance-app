<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/barcode_helper.php';
require_once __DIR__ . '/sticker_template.php';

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
    header("Location: ../../auth/index.php");
    exit();
}

// Parameters
$mode = $_GET['mode'] ?? 'single'; // 'single' or 'sheet' or 'all'
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$code = trim($_GET['code'] ?? '');
$idsParam = trim($_GET['ids'] ?? '');
$copies = max(1, min(50, (int)($_GET['copies'] ?? 1)));

$assets = [];

if ($mode === 'all') {
    $res = $conn->query("SELECT * FROM company_assets ORDER BY asset_code ASC");
    while ($row = $res->fetch_assoc()) {
        $assets[] = $row;
    }
} elseif (!empty($idsParam)) {
    $ids = array_filter(array_map('intval', explode(',', $idsParam)));
    if (!empty($ids)) {
        $inClause = implode(',', $ids);
        $res = $conn->query("SELECT * FROM company_assets WHERE id IN ($inClause) ORDER BY asset_code ASC");
        while ($row = $res->fetch_assoc()) {
            $assets[] = $row;
        }
    }
} elseif ($id > 0) {
    $stmt = $conn->prepare("SELECT * FROM company_assets WHERE id = ? LIMIT 1");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        $assets[] = $row;
    }
} elseif (!empty($code)) {
    $stmt = $conn->prepare("SELECT * FROM company_assets WHERE asset_code = ? LIMIT 1");
    $stmt->bind_param("s", $code);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        $assets[] = $row;
    }
}

// Fallback demo asset if table is empty
if (empty($assets)) {
    $assets[] = [
        'id' => 0,
        'asset_code' => 'SDI-IT-001',
        'barcode_id' => '101322601',
        'name' => 'Laptop ThinkPad L480 Core i5 (Sample Preview)',
        'category' => 'Hardware & IT',
        'unit_bisnis' => 'IT & Software Development'
    ];
}

$pageTitle = ($mode === 'sheet' || $mode === 'all') ? "Cetak Lembaran Stiker Aset A4" : "Cetak Stiker " . $assets[0]['asset_code'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> | PT Skillance Digital Indonesia</title>
    <link rel="icon" type="image/png" href="../../assets/img/favicon.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800;900&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>

    <style>
        :root {
            --sdi-navy: #0d2e5c;
            --sdi-orange: #fe9800;
            --sdi-orange-dark: #e67e22;
        }

        body {
            background-color: #eef2f7;
            font-family: 'Inter', sans-serif;
            color: #333333;
        }

        /* Top Action Bar (Screen Only) */
        .print-control-bar {
            background: #ffffff;
            border-bottom: 1px solid #dee2e6;
            padding: 12px 20px;
            position: sticky;
            top: 0;
            z-index: 999;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
        }

        /* --- STICKER STYLING EXACT TO USER DESIGN --- */
        .sdi-sticker {
            width: 70mm;
            height: 38mm;
            box-sizing: border-box;
            background-color: #ffffff;
            border: 2.5px solid var(--sdi-navy);
            border-radius: 9px;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            position: relative;
            font-family: 'Poppins', 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            color: var(--sdi-navy);
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
            page-break-inside: avoid;
            margin: auto;
        }

        /* Size Variants */
        .sdi-sticker.size-medium {
            width: 62mm;
            height: 34mm;
        }
        .sdi-sticker.size-large {
            width: 85mm;
            height: 48mm;
        }

        /* Header */
        .sdi-sticker-header {
            padding: 3.5px 8px 3px 8px;
            display: flex;
            align-items: center;
            justify-content: flex-start;
            background: #ffffff;
        }

        .sdi-logo-wrap {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .sdi-logo-icon {
            color: var(--sdi-orange);
            font-family: 'Poppins', monospace;
            font-weight: 800;
            font-size: 15px;
            letter-spacing: -0.5px;
            line-height: 1;
        }

        .sdi-logo-text {
            display: flex;
            flex-direction: column;
            line-height: 1.05;
        }

        .sdi-brand-main {
            font-size: 13.5px;
            font-weight: 800;
            letter-spacing: 0.8px;
            color: var(--sdi-navy);
        }

        .sdi-brand-sub {
            font-size: 6.8px;
            font-weight: 700;
            letter-spacing: 1.1px;
            color: var(--sdi-navy);
        }

        /* Dividers */
        .sdi-sticker-divider {
            height: 2px;
            background-color: var(--sdi-navy);
            width: 100%;
        }

        /* Middle Body */
        .sdi-sticker-body {
            display: flex;
            flex: 1;
            min-height: 0;
            background: #ffffff;
        }

        /* Left Barcode Column */
        .sdi-col-barcode {
            width: 44%;
            border-right: 2px solid var(--sdi-navy);
            padding: 2.5px 5px 2px 5px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            box-sizing: border-box;
        }

        .sdi-asset-id-caption {
            font-size: 7.5px;
            font-weight: 700;
            color: var(--sdi-navy);
            letter-spacing: 0.3px;
        }

        .sdi-barcode-graphic {
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 0;
        }

        .sdi-barcode-graphic svg {
            max-width: 100%;
            height: 23px;
        }

        .sdi-barcode-digits {
            font-size: 8px;
            font-weight: 700;
            letter-spacing: 0.8px;
            color: var(--sdi-navy);
            line-height: 1;
        }

        /* Right Details Column */
        .sdi-col-details {
            width: 56%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-sizing: border-box;
        }

        .sdi-asset-code-val {
            font-size: 15px;
            font-weight: 800;
            text-align: center;
            color: var(--sdi-navy);
            padding: 4px 2px 2px 2px;
            letter-spacing: 0.5px;
        }

        .sdi-details-divider {
            height: 2px;
            background-color: var(--sdi-navy);
            width: 100%;
        }

        .sdi-ownership-note {
            font-size: 8px;
            font-weight: 700;
            text-align: center;
            padding: 2.5px 2px 3px 2px;
            color: var(--sdi-navy);
            line-height: 1.25;
        }

        /* Bottom Footer */
        .sdi-sticker-footer {
            background-color: var(--sdi-navy);
            color: #ffffff;
            text-align: center;
            font-weight: 700;
            font-size: 9px;
            padding: 2.5px 4px;
            letter-spacing: 0.8px;
            border-bottom-left-radius: 6.5px;
            border-bottom-right-radius: 6.5px;
        }

        /* A4 Sheet Grid Layout */
        .a4-page-sheet {
            width: 210mm;
            min-height: 297mm;
            padding: 10mm 8mm;
            margin: 20px auto;
            background: #ffffff;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            box-sizing: border-box;
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 6mm 10mm;
            align-content: start;
        }

        @media (min-width: 1200px) {
            .a4-page-sheet.grid-3col {
                grid-template-columns: repeat(3, 1fr);
                gap: 5mm 4mm;
                padding: 8mm 6mm;
            }
            .a4-page-sheet.grid-3col .sdi-sticker {
                width: 63mm;
                height: 35mm;
            }
        }

        .sticker-card-preview {
            background: #ffffff;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        /* PRINT STYLES */
        @media print {
            body {
                background: #ffffff !important;
                margin: 0 !important;
                padding: 0 !important;
            }
            .no-print, .print-control-bar {
                display: none !important;
            }
            .a4-page-sheet {
                margin: 0 !important;
                padding: 8mm !important;
                box-shadow: none !important;
                width: 100% !important;
                min-height: auto !important;
                page-break-after: always;
            }
            .single-print-wrapper {
                margin: 0 !important;
                padding: 10px !important;
            }
            .sdi-sticker {
                box-shadow: none !important;
                page-break-inside: avoid !important;
            }
        }
    </style>
</head>
<body>

    <!-- Top Action Bar -->
    <div class="print-control-bar no-print d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div class="d-flex align-items-center gap-3">
            <a href="index.php" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Inventaris
            </a>
            <div>
                <h6 class="fw-bold mb-0 text-navy"><?= htmlspecialchars($pageTitle) ?></h6>
                <small class="text-muted">Total: <?= count($assets) ?> stiker siap cetak</small>
            </div>
        </div>

        <div class="d-flex align-items-center gap-2 flex-wrap">
            <?php if ($mode === 'single' && count($assets) === 1): ?>
                <div class="btn-group btn-group-sm" role="group">
                    <button type="button" class="btn btn-outline-primary active" onclick="setSize('standard')">Standar (70x38mm)</button>
                    <button type="button" class="btn btn-outline-primary" onclick="setSize('medium')">Kecil (62x34mm)</button>
                    <button type="button" class="btn btn-outline-primary" onclick="setSize('large')">Besar (85x48mm)</button>
                </div>

                <button type="button" class="btn btn-sm btn-outline-success" onclick="downloadStickerPNG()">
                    <i class="fa-solid fa-download me-1"></i> Simpan Gambar (PNG)
                </button>
            <?php else: ?>
                <div class="btn-group btn-group-sm" role="group">
                    <button type="button" class="btn btn-outline-secondary active" onclick="setGrid(2)">2 Kolom (Besar)</button>
                    <button type="button" class="btn btn-outline-secondary" onclick="setGrid(3)">3 Kolom (Padat)</button>
                </div>
            <?php endif; ?>

            <button type="button" class="btn btn-sm btn-primary px-3 fw-bold" onclick="window.print()">
                <i class="fa-solid fa-print me-1"></i> Cetak Stiker Sekarang
            </button>
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <div class="container my-4">
        <?php if ($mode === 'single' && count($assets) === 1): ?>
            <!-- SINGLE STICKER MODE -->
            <?php $curAsset = $assets[0]; ?>
            <div class="row justify-content-center">
                <div class="col-lg-7 col-md-9">
                    <div class="sticker-card-preview text-center mb-4">
                        <div class="badge bg-light text-navy border px-3 py-1.5 fw-bold mb-3">
                            <i class="fa-solid fa-tag text-gold me-1"></i> Preview Desain Stiker Fisik
                        </div>

                        <!-- Render Sticker Target -->
                        <div class="single-print-wrapper py-3 d-flex justify-content-center" id="stickerPrintTarget">
                            <?= renderAssetSticker($curAsset, ['id' => 'sticker-active']) ?>
                        </div>

                        <!-- Asset Metadata Info -->
                        <div class="p-3 bg-light rounded-3 text-start mt-4 border">
                            <div class="row g-2">
                                <div class="col-sm-6">
                                    <small class="text-muted d-block">Nama Aset:</small>
                                    <span class="fw-bold text-navy"><?= htmlspecialchars($curAsset['name']) ?></span>
                                </div>
                                <div class="col-sm-6">
                                    <small class="text-muted d-block">Unit Bisnis / Kategori:</small>
                                    <span class="fw-semibold"><?= htmlspecialchars($curAsset['unit_bisnis'] ?? $curAsset['category']) ?></span>
                                </div>
                                <div class="col-sm-6">
                                    <small class="text-muted d-block">Kode Aset / Barcode ID:</small>
                                    <code class="fw-bold fs-6 text-primary"><?= htmlspecialchars($curAsset['asset_code']) ?></code> / 
                                    <span class="fw-bold"><?= htmlspecialchars($curAsset['barcode_id']) ?></span>
                                </div>
                                <div class="col-sm-6">
                                    <small class="text-muted d-block">Kondisi / Penanggung Jawab:</small>
                                    <span class="badge bg-success"><?= htmlspecialchars($curAsset['condition_status'] ?? 'Baik') ?></span>
                                    <span class="ms-1 text-muted">(<?= htmlspecialchars($curAsset['assigned_to'] ?? 'Muh Arsyad Ramsi') ?>)</span>
                                </div>
                            </div>
                        </div>

                        <div class="mt-3 text-muted small">
                            <i class="fa-solid fa-circle-info text-primary me-1"></i>
                            Stiker ini dirancang sesuai format label stiker Skillance. Klik <b>Cetak Stiker</b> untuk cetak via printer biasa atau printer thermal label.
                        </div>
                    </div>
                </div>
            </div>

        <?php else: ?>
            <!-- SHEET A4 GRID MODE -->
            <div class="text-center no-print mb-3">
                <h5 class="fw-bold text-navy mb-1">Tata Letak Cetak Lembaran A4 (Grid Sheet)</h5>
                <p class="text-muted small mb-0">Format ini cocok dicetak langsung ke kertas stiker A4 (HVS stiker, stiker vinyl, atau stiker label potong).</p>
            </div>

            <div class="a4-page-sheet" id="a4SheetContainer">
                <?php 
                // Render stickers
                foreach ($assets as $asset): 
                    for ($c = 0; $c < $copies; $c++):
                ?>
                    <div class="sticker-sheet-item">
                        <?= renderAssetSticker($asset) ?>
                    </div>
                <?php 
                    endfor;
                endforeach; 
                ?>
            </div>
        <?php endif; ?>
    </div>

    <script>
        function setSize(size) {
            const sticker = document.getElementById('sticker-active');
            if (!sticker) return;
            sticker.classList.remove('size-medium', 'size-large');
            if (size === 'medium') {
                sticker.classList.add('size-medium');
            } else if (size === 'large') {
                sticker.classList.add('size-large');
            }
        }

        function setGrid(cols) {
            const sheet = document.getElementById('a4SheetContainer');
            if (!sheet) return;
            if (cols === 3) {
                sheet.classList.add('grid-3col');
            } else {
                sheet.classList.remove('grid-3col');
            }
        }

        function downloadStickerPNG() {
            const sticker = document.getElementById('sticker-active');
            if (!sticker) return;

            // Use html2canvas with high scale for 300+ DPI
            html2canvas(sticker, {
                scale: 4,
                backgroundColor: null,
                logging: false,
                useCORS: true
            }).then(canvas => {
                const link = document.createElement('a');
                link.download = 'Stiker-<?= htmlspecialchars($assets[0]['asset_code'] ?? 'SDI-ASET') ?>.png';
                link.href = canvas.toDataURL('image/png');
                link.click();
            }).catch(err => {
                alert('Gagal membuat gambar stiker: ' + err);
            });
        }
    </script>
</body>
</html>
