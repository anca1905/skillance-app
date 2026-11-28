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

$pageTitle = "Inventaris & Manajemen Stiker Aset";
$activeMenu = "aset";

// Query Filter & Search
$search = trim($_GET['q'] ?? '');
$filterUnit = trim($_GET['unit'] ?? '');
$filterCond = trim($_GET['kondisi'] ?? '');

$whereClauses = [];
$params = [];
$types = "";

if (!empty($search)) {
    $whereClauses[] = "(asset_code LIKE ? OR barcode_id LIKE ? OR name LIKE ? OR brand_model LIKE ? OR location LIKE ? OR assigned_to LIKE ?)";
    $sVal = "%$search%";
    $params = array_merge($params, [$sVal, $sVal, $sVal, $sVal, $sVal, $sVal]);
    $types .= "ssssss";
}

if (!empty($filterUnit)) {
    $whereClauses[] = "unit_bisnis = ?";
    $params[] = $filterUnit;
    $types .= "s";
}

if (!empty($filterCond)) {
    $whereClauses[] = "condition_status = ?";
    $params[] = $filterCond;
    $types .= "s";
}

$sql = "SELECT * FROM company_assets";
if (!empty($whereClauses)) {
    $sql .= " WHERE " . implode(" AND ", $whereClauses);
}
$sql .= " ORDER BY asset_code ASC";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$res = $stmt->get_result();
$assetList = [];
while ($row = $res->fetch_assoc()) {
    $assetList[] = $row;
}

// Calculate Summary Statistics
$stats = [
    'total_count' => 0,
    'total_value' => 0,
    'good_count' => 0,
    'need_repair' => 0,
    'units' => []
];

$statRes = $conn->query("SELECT condition_status, unit_bisnis, purchase_cost FROM company_assets");
if ($statRes) {
    while ($sRow = $statRes->fetch_assoc()) {
        $stats['total_count']++;
        $stats['total_value'] += (float)$sRow['purchase_cost'];
        if ($sRow['condition_status'] === 'Baik') {
            $stats['good_count']++;
        } else {
            $stats['need_repair']++;
        }
        $uName = $sRow['unit_bisnis'] ?: 'Lainnya';
        $stats['units'][$uName] = ($stats['units'][$uName] ?? 0) + 1;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?> | PT Skillance Digital Indonesia</title>
    <link rel="icon" type="image/png" href="../../assets/img/favicon.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800;900&family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/style.css?v=<?= filemtime(__DIR__ . '/../../assets/css/style.css') ?>">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>

    <style>
        :root {
            --sdi-navy: #0d2e5c;
            --sdi-orange: #fe9800;
            --sdi-orange-dark: #e67e22;
        }

        body {
            background-color: #f4f6f9;
            font-family: 'Inter', sans-serif;
        }

        .text-navy { color: #0d2e5c !important; }
        .bg-navy { background-color: #0d2e5c !important; }
        .text-gold { color: #fe9800 !important; }
        .bg-gold { background-color: #fe9800 !important; }

        /* Universal Sidebar & Layout */
        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background-color: #ffffff;
            border-right: 1px solid rgba(0, 0, 0, 0.05);
            padding-top: 20px;
            z-index: 1000;
            transition: margin-left 0.3s ease;
            overflow-y: auto;
        }

        .main-content {
            margin-left: 250px;
            padding: 24px 30px;
            transition: 0.3s;
            min-height: 100vh;
        }

        .sidebar .nav-link,
        .nav-link {
            color: #555555;
            padding: 12px 20px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: 0.3s;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: #0d2e5c;
            background-color: #f8fafc;
            border-left: 4px solid #fe9800;
        }

        @media (max-width: 991.98px) {
            .sidebar {
                margin-left: -250px;
            }
            .sidebar.active {
                margin-left: 0;
            }
            .main-content {
                margin-left: 0;
                padding: 16px;
            }
            .sidebar-overlay {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                width: 100vw;
                height: 100vh;
                background: rgba(0,0,0,0.4);
                z-index: 999;
            }
            .sidebar-overlay.active {
                display: block;
            }
        }

        .stat-card {
            background: #ffffff;
            border-radius: 12px;
            padding: 18px 20px;
            border: 1px solid rgba(0,0,0,0.06);
            box-shadow: 0 2px 8px rgba(0,0,0,0.03);
            transition: transform 0.2s;
        }
        .stat-card:hover {
            transform: translateY(-2px);
        }

        .asset-table-card {
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid rgba(0,0,0,0.06);
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
            overflow: hidden;
        }

        .table > :not(caption) > * > * {
            padding: 12px 14px;
            vertical-align: middle;
        }

        /* --- STICKER STYLES (Identical to reference image) --- */
        .sdi-sticker {
            width: 68mm;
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
            margin: auto;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .sdi-sticker-header {
            padding: 3px 8px 2.5px 8px;
            display: flex;
            align-items: center;
            justify-content: flex-start;
            background: #ffffff;
        }

        .sdi-logo-wrap {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .sdi-logo-icon {
            color: var(--sdi-orange);
            font-family: 'Poppins', monospace;
            font-weight: 800;
            font-size: 14px;
            letter-spacing: -0.5px;
            line-height: 1;
        }

        .sdi-logo-text {
            display: flex;
            flex-direction: column;
            line-height: 1.05;
        }

        .sdi-brand-main {
            font-size: 13px;
            font-weight: 800;
            letter-spacing: 0.8px;
            color: var(--sdi-navy);
        }

        .sdi-brand-sub {
            font-size: 6.5px;
            font-weight: 700;
            letter-spacing: 1.1px;
            color: var(--sdi-navy);
        }

        .sdi-sticker-divider {
            height: 2px;
            background-color: var(--sdi-navy);
            width: 100%;
        }

        .sdi-sticker-body {
            display: flex;
            flex: 1;
            min-height: 0;
            background: #ffffff;
        }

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
            height: 22px;
        }

        .sdi-barcode-digits {
            font-size: 7.8px;
            font-weight: 700;
            letter-spacing: 0.8px;
            color: var(--sdi-navy);
            line-height: 1;
        }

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
            padding: 3px 2px 2px 2px;
            letter-spacing: 0.5px;
        }

        .sdi-details-divider {
            height: 2px;
            background-color: var(--sdi-navy);
            width: 100%;
        }

        .sdi-ownership-note {
            font-size: 7.8px;
            font-weight: 700;
            text-align: center;
            padding: 2.5px 2px 3px 2px;
            color: var(--sdi-navy);
            line-height: 1.25;
        }

        .sdi-sticker-footer {
            background-color: var(--sdi-navy);
            color: #ffffff;
            text-align: center;
            font-weight: 700;
            font-size: 8.8px;
            padding: 2.5px 4px;
            letter-spacing: 0.8px;
            border-bottom-left-radius: 6.5px;
            border-bottom-right-radius: 6.5px;
        }
    </style>
</head>
<body>

    <!-- Shared Sidebar Navigation -->
    <?php include __DIR__ . '/../includes/sidebar.php'; ?>

    <!-- Main Content Area -->
    <main class="main-content">
        <!-- Topbar Header -->
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
            <div class="d-flex align-items-center gap-3">
                <button type="button" class="btn btn-sm btn-outline-secondary d-lg-none" onclick="toggleSidebar()">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <div>
                    <h4 class="fw-bold text-navy mb-0">Manajemen & Inventaris Aset PT</h4>
                    <p class="text-muted small mb-0">PT Skillance Digital Indonesia &bull; Pencatatan, Penomoran Barcode & Cetak Stiker Label</p>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <a href="cetak-stiker.php?mode=all" target="_blank" class="btn btn-outline-primary btn-sm rounded-3">
                    <i class="fa-solid fa-sheet-plastic me-1"></i> Cetak Lembaran A4 (Semua)
                </a>
                <button type="button" class="btn btn-primary btn-sm rounded-3 fw-bold" onclick="openAddAssetModal()">
                    <i class="fa-solid fa-plus me-1"></i> Tambah Aset Baru
                </button>
            </div>
        </div>

        <!-- Metric Cards -->
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-muted small fw-bold">TOTAL UNIT ASET</span>
                        <div class="badge bg-primary-subtle text-primary rounded-circle p-2">
                            <i class="fa-solid fa-boxes-stacked"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold text-navy mb-0"><?= $stats['total_count'] ?> <span class="fs-6 fw-normal text-muted">Unit</span></h3>
                    <small class="text-success"><i class="fa-solid fa-circle-check me-1"></i>Terdata Resmi</small>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-muted small fw-bold">ESTIMASI NILAI BUKU</span>
                        <div class="badge bg-success-subtle text-success rounded-circle p-2">
                            <i class="fa-solid fa-coins"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold text-navy mb-0">Rp <?= number_format($stats['total_value'] / 1000000, 1, ',', '.') ?> <span class="fs-6 fw-normal text-muted">Juta</span></h3>
                    <small class="text-muted">Rp <?= number_format($stats['total_value'], 0, ',', '.') ?></small>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-muted small fw-bold">KONDISI BAIK</span>
                        <div class="badge bg-info-subtle text-info rounded-circle p-2">
                            <i class="fa-solid fa-thumbs-up"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold text-navy mb-0"><?= $stats['good_count'] ?> <span class="fs-6 fw-normal text-muted">Unit</span></h3>
                    <small class="text-success"><?= $stats['total_count'] > 0 ? round(($stats['good_count'] / $stats['total_count']) * 100) : 0 ?>% Siap Operasional</small>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-muted small fw-bold">PERBAIKAN / RUSAK</span>
                        <div class="badge bg-warning-subtle text-warning rounded-circle p-2">
                            <i class="fa-solid fa-screwdriver-wrench"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold text-navy mb-0"><?= $stats['need_repair'] ?> <span class="fs-6 fw-normal text-muted">Unit</span></h3>
                    <small class="<?= $stats['need_repair'] > 0 ? 'text-danger' : 'text-muted' ?>"><?= $stats['need_repair'] > 0 ? 'Perlu tindakan' : 'Semua aset prima' ?></small>
                </div>
            </div>
        </div>

        <!-- Filter & Search Toolbar -->
        <div class="asset-table-card p-3 mb-3">
            <form method="GET" class="row g-2 align-items-center">
                <div class="col-md-4">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white border-end-0"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                        <input type="text" name="q" class="form-control border-start-0" placeholder="Cari nama aset, kode (SDI-IT-001), barcode, PIC..." value="<?= htmlspecialchars($search) ?>">
                    </div>
                </div>

                <div class="col-md-3">
                    <select name="unit" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">Semua Unit Bisnis</option>
                        <option value="IT & Software Development" <?= $filterUnit === 'IT & Software Development' ? 'selected' : '' ?>>IT & Software Development</option>
                        <option value="Percetakan & Merchandise Aquiris" <?= $filterUnit === 'Percetakan & Merchandise Aquiris' ? 'selected' : '' ?>>Percetakan & Aquiris</option>
                        <option value="Media Siber & Jurnalistik" <?= $filterUnit === 'Media Siber & Jurnalistik' ? 'selected' : '' ?>>Media Siber & Jurnalistik</option>
                        <option value="Manajemen & Kantor Pusat" <?= $filterUnit === 'Manajemen & Kantor Pusat' ? 'selected' : '' ?>>Manajemen & Kantor Pusat</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <select name="kondisi" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">Semua Kondisi</option>
                        <option value="Baik" <?= $filterCond === 'Baik' ? 'selected' : '' ?>>Kondisi Baik</option>
                        <option value="Rusak Ringan" <?= $filterCond === 'Rusak Ringan' ? 'selected' : '' ?>>Rusak Ringan</option>
                        <option value="Rusak Berat" <?= $filterCond === 'Rusak Berat' ? 'selected' : '' ?>>Rusak Berat</option>
                        <option value="Dalam Perbaikan" <?= $filterCond === 'Dalam Perbaikan' ? 'selected' : '' ?>>Dalam Perbaikan</option>
                    </select>
                </div>

                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-sm btn-dark w-50">Filter</button>
                    <?php if (!empty($search) || !empty($filterUnit) || !empty($filterCond)): ?>
                        <a href="index.php" class="btn btn-sm btn-outline-secondary w-50">Reset</a>
                    <?php else: ?>
                        <button type="button" class="btn btn-sm btn-outline-primary w-50" onclick="printSelectedStickers()">
                            <i class="fa-solid fa-print me-1"></i> Cetak Pilihan
                        </button>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- Assets Table -->
        <div class="asset-table-card mb-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="assetTable">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 40px;" class="text-center">
                                <input type="checkbox" id="selectAllCheckbox" onchange="toggleSelectAll(this)">
                            </th>
                            <th style="width: 140px;">Kode Aset</th>
                            <th>Nama Perangkat / Aset</th>
                            <th>Unit Bisnis & Lokasi</th>
                            <th style="width: 120px;">Kondisi</th>
                            <th>Penanggung Jawab</th>
                            <th class="text-end">Nilai Perolehan</th>
                            <th style="width: 160px;" class="text-center">Aksi Stiker & Data</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($assetList)): ?>
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-barcode fs-1 d-block mb-2 text-muted opacity-50"></i>
                                    Tidak ada data aset yang ditemukan. Silakan tambahkan aset baru.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($assetList as $a): ?>
                                <tr>
                                    <td class="text-center">
                                        <input type="checkbox" class="asset-checkbox" value="<?= $a['id'] ?>">
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <span class="badge bg-navy text-white fw-bold font-monospace" style="letter-spacing: 0.5px;"><?= htmlspecialchars($a['asset_code']) ?></span>
                                            <small class="text-muted font-monospace mt-0.5" style="font-size: 0.72rem;"><?= htmlspecialchars($a['barcode_id']) ?></small>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="fw-bold text-navy"><?= htmlspecialchars($a['name']) ?></div>
                                        <div class="small text-muted">
                                            <?php if (!empty($a['brand_model'])): ?>
                                                <span class="me-2"><i class="fa-solid fa-tag me-1"></i><?= htmlspecialchars($a['brand_model']) ?></span>
                                            <?php endif; ?>
                                            <?php if (!empty($a['serial_number'])): ?>
                                                <span>SN: <?= htmlspecialchars($a['serial_number']) ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="small fw-semibold"><?= htmlspecialchars($a['unit_bisnis']) ?></div>
                                        <div class="small text-muted"><i class="fa-solid fa-location-dot me-1 text-danger opacity-75"></i><?= htmlspecialchars($a['location']) ?></div>
                                    </td>
                                    <td>
                                        <?php
                                        $badgeClass = 'bg-success';
                                        if ($a['condition_status'] === 'Rusak Ringan') $badgeClass = 'bg-warning text-dark';
                                        if ($a['condition_status'] === 'Rusak Berat') $badgeClass = 'bg-danger';
                                        if ($a['condition_status'] === 'Dalam Perbaikan') $badgeClass = 'bg-info text-dark';
                                        ?>
                                        <span class="badge <?= $badgeClass ?> px-2 py-1"><?= htmlspecialchars($a['condition_status']) ?></span>
                                    </td>
                                    <td>
                                        <div class="small fw-bold text-navy"><?= htmlspecialchars($a['assigned_to'] ?: 'Muh Arsyad Ramsi') ?></div>
                                        <div class="text-muted" style="font-size: 0.7rem;">PIC Aset</div>
                                    </td>
                                    <td class="text-end">
                                        <div class="fw-bold font-monospace">Rp <?= number_format($a['purchase_cost'], 0, ',', '.') ?></div>
                                        <div class="text-muted" style="font-size: 0.7rem;"><?= !empty($a['purchase_date']) ? date('d M Y', strtotime($a['purchase_date'])) : '-' ?></div>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm" role="group">
                                            <button type="button" class="btn btn-outline-primary" title="Lihat & Cetak Stiker" onclick="previewSticker(<?= htmlspecialchars(json_encode($a)) ?>)">
                                                <i class="fa-solid fa-tag"></i> Stiker
                                            </button>
                                            <button type="button" class="btn btn-outline-secondary" title="Edit Aset" onclick="editAsset(<?= $a['id'] ?>)">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </button>
                                            <button type="button" class="btn btn-outline-danger" title="Hapus Aset" onclick="deleteAsset(<?= $a['id'] ?>, '<?= htmlspecialchars($a['name'], ENT_QUOTES) ?>')">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <!-- MODAL TAMBAH / EDIT ASET -->
    <div class="modal fade" id="modalAssetForm" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <form id="formAsset" onsubmit="submitAssetForm(event)">
                    <div class="modal-header bg-navy text-white">
                        <h5 class="modal-title fw-bold" id="modalAssetTitle">Tambah Aset Baru</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                        <input type="hidden" name="action" value="save_asset">
                        <input type="hidden" name="id" id="assetId" value="0">

                        <div class="row g-3">
                            <!-- Unit Bisnis & Kategori -->
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Unit Bisnis <span class="text-danger">*</span></label>
                                <select class="form-select form-select-sm" name="unit_bisnis" id="fieldUnitBisnis" onchange="autoSuggestCode()" required>
                                    <option value="IT & Software Development">IT & Software Development</option>
                                    <option value="Percetakan & Merchandise Aquiris">Percetakan & Merchandise Aquiris</option>
                                    <option value="Media Siber & Jurnalistik">Media Siber & Jurnalistik</option>
                                    <option value="Manajemen & Kantor Pusat">Manajemen & Kantor Pusat</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Kategori Aset <span class="text-danger">*</span></label>
                                <select class="form-select form-select-sm" name="category" id="fieldCategory" required>
                                    <option value="Hardware & Komputer">Hardware & Komputer</option>
                                    <option value="Mesin Percetakan & Aquiris">Mesin Percetakan & Aquiris</option>
                                    <option value="Peralatan Liputan & Media">Peralatan Liputan & Media</option>
                                    <option value="Infrastruktur Kantor">Infrastruktur Kantor</option>
                                    <option value="Perabotan & Mebel">Perabotan & Mebel</option>
                                    <option value="Elektronik & Server">Elektronik & Server</option>
                                </select>
                            </div>

                            <!-- Kode Aset & Barcode -->
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Kode Aset (Tag Label) <span class="text-danger">*</span></label>
                                <div class="input-group input-group-sm">
                                    <input type="text" class="form-control fw-bold font-monospace" name="asset_code" id="fieldAssetCode" placeholder="misal: SDI-IT-001" required>
                                    <button class="btn btn-outline-secondary" type="button" onclick="autoSuggestCode()" title="Generate Kode Otomatis">
                                        <i class="fa-solid fa-arrows-rotate"></i>
                                    </button>
                                </div>
                                <div class="form-text small">Prefix: SDI-IT (IT), SDI-PRN (Percetakan), SDI-MED (Media), SDI-OFC (Kantor)</div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Barcode ID (Numerik) <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm font-monospace" name="barcode_id" id="fieldBarcodeId" placeholder="misal: 101322601" required>
                                <div class="form-text small">ID numerik yang tercetak pada barcode stiker</div>
                            </div>

                            <!-- Nama Aset -->
                            <div class="col-12">
                                <label class="form-label small fw-bold">Nama Perangkat / Aset <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm" name="name" id="fieldName" placeholder="misal: Laptop Lenovo ThinkPad L480 Core i5" required>
                            </div>

                            <!-- Merek & Model, Serial Number -->
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Merek / Tipe Model</label>
                                <input type="text" class="form-control form-control-sm" name="brand_model" id="fieldBrandModel" placeholder="misal: Lenovo ThinkPad L480">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Nomor Seri (Serial Number / SN)</label>
                                <input type="text" class="form-control form-control-sm font-monospace" name="serial_number" id="fieldSerialNumber" placeholder="misal: PF-2024L480-01">
                            </div>

                            <!-- Tanggal Perolehan & Harga -->
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Tanggal Pembelian / Perolehan</label>
                                <input type="date" class="form-control form-control-sm" name="purchase_date" id="fieldPurchaseDate">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Harga Perolehan (Rp)</label>
                                <input type="number" class="form-control form-control-sm font-monospace" name="purchase_cost" id="fieldPurchaseCost" placeholder="misal: 6850000" min="0" step="1000">
                            </div>

                            <!-- Kondisi & Lokasi -->
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Kondisi Fisik</label>
                                <select class="form-select form-select-sm" name="condition_status" id="fieldCondition">
                                    <option value="Baik">Baik (Berfungsi Normal)</option>
                                    <option value="Rusak Ringan">Rusak Ringan (Bisa Digunakan)</option>
                                    <option value="Rusak Berat">Rusak Berat (Tidak Berfungsi)</option>
                                    <option value="Dalam Perbaikan">Dalam Perbaikan (Servis)</option>
                                    <option value="Afkir">Afkir / Dihapuskan</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Lokasi Penempatan</label>
                                <input type="text" class="form-control form-control-sm" name="location" id="fieldLocation" placeholder="misal: Studio Skillance / Meja Dev 01">
                            </div>

                            <!-- Penanggung Jawab & Catatan -->
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Penanggung Jawab (PIC)</label>
                                <input type="text" class="form-control form-control-sm" name="assigned_to" id="fieldAssignedTo" placeholder="misal: Muh Arsyad Ramsi">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Catatan / Keterangan</label>
                                <input type="text" class="form-control form-control-sm" name="notes" id="fieldNotes" placeholder="misal: Aksesoris charger, tas, garansi">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-sm btn-primary px-4 fw-bold" id="btnSubmitAsset">
                            <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Aset
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL PREVIEW STIKER -->
    <div class="modal fade" id="modalPreviewSticker" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-navy text-white">
                    <h6 class="modal-title fw-bold" id="modalStickerTitle">Preview Stiker Aset</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 text-center">
                    <div class="mb-3">
                        <span class="badge bg-light text-navy border px-2 py-1 small fw-bold">
                            <i class="fa-solid fa-tags text-gold me-1"></i> Format Stiker Skillance Digital Indonesia
                        </span>
                    </div>

                    <!-- Container for dynamically rendered sticker -->
                    <div id="dynamicStickerBox" class="py-2 d-flex justify-content-center">
                        <!-- Loaded dynamically -->
                    </div>

                    <div class="mt-4 p-2.5 bg-light rounded text-start small border">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Aset:</span>
                            <span class="fw-bold text-navy" id="previewModalName">-</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Unit Bisnis:</span>
                            <span class="fw-semibold" id="previewModalUnit">-</span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light d-flex justify-content-between">
                    <button type="button" class="btn btn-sm btn-outline-success" onclick="downloadModalStickerPNG()">
                        <i class="fa-solid fa-download me-1"></i> Simpan PNG
                    </button>
                    <div class="d-flex gap-2">
                        <a href="#" id="btnFullPrintLink" target="_blank" class="btn btn-sm btn-primary fw-bold">
                            <i class="fa-solid fa-print me-1"></i> Buka Halaman Cetak
                        </a>
                        <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const assetModal = new bootstrap.Modal(document.getElementById('modalAssetForm'));
        const stickerModal = new bootstrap.Modal(document.getElementById('modalPreviewSticker'));
        let currentStickerCode = '';

        function toggleSelectAll(master) {
            document.querySelectorAll('.asset-checkbox').forEach(cb => {
                cb.checked = master.checked;
            });
        }

        function printSelectedStickers() {
            const checked = Array.from(document.querySelectorAll('.asset-checkbox:checked')).map(cb => cb.value);
            if (checked.length === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Pilih Aset Terlebih Dahulu',
                    text: 'Centang kotak pada aset yang ingin dicetak stikernya.'
                });
                return;
            }
            window.open('cetak-stiker.php?ids=' + checked.join(','), '_blank');
        }

        function openAddAssetModal() {
            document.getElementById('formAsset').reset();
            document.getElementById('assetId').value = 0;
            document.getElementById('modalAssetTitle').innerText = 'Tambah Aset Baru';
            autoSuggestCode();
            assetModal.show();
        }

        function autoSuggestCode() {
            const unit = document.getElementById('fieldUnitBisnis').value;
            let catParam = 'IT';
            if (unit.includes('Percetakan')) catParam = 'PRN';
            if (unit.includes('Media')) catParam = 'MED';
            if (unit.includes('Kantor') || unit.includes('Manajemen')) catParam = 'OFC';

            fetch('api.php?action=get_next_code&category=' + encodeURIComponent(catParam))
                .then(r => r.json())
                .then(res => {
                    if (res.status === 'success') {
                        if (document.getElementById('assetId').value === '0') {
                            document.getElementById('fieldAssetCode').value = res.next_code;
                            document.getElementById('fieldBarcodeId').value = res.next_barcode;
                        }
                    }
                });
        }

        function editAsset(id) {
            fetch('api.php?action=get_asset&id=' + id)
                .then(r => r.json())
                .then(res => {
                    if (res.status === 'success') {
                        const d = res.data;
                        document.getElementById('assetId').value = d.id;
                        document.getElementById('modalAssetTitle').innerText = 'Edit Data Aset: ' + d.asset_code;
                        document.getElementById('fieldUnitBisnis').value = d.unit_bisnis;
                        document.getElementById('fieldCategory').value = d.category;
                        document.getElementById('fieldAssetCode').value = d.asset_code;
                        document.getElementById('fieldBarcodeId').value = d.barcode_id;
                        document.getElementById('fieldName').value = d.name;
                        document.getElementById('fieldBrandModel').value = d.brand_model || '';
                        document.getElementById('fieldSerialNumber').value = d.serial_number || '';
                        document.getElementById('fieldPurchaseDate').value = d.purchase_date || '';
                        document.getElementById('fieldPurchaseCost').value = d.purchase_cost || '';
                        document.getElementById('fieldCondition').value = d.condition_status || 'Baik';
                        document.getElementById('fieldLocation').value = d.location || '';
                        document.getElementById('fieldAssignedTo').value = d.assigned_to || '';
                        document.getElementById('fieldNotes').value = d.notes || '';
                        assetModal.show();
                    } else {
                        Swal.fire('Error', res.message, 'error');
                    }
                });
        }

        function submitAssetForm(e) {
            e.preventDefault();
            const form = document.getElementById('formAsset');
            const formData = new FormData(form);

            fetch('api.php', {
                method: 'POST',
                body: formData
            })
            .then(r => r.json())
            .then(res => {
                if (res.status === 'success') {
                    assetModal.hide();
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: res.message,
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.reload();
                    });
                } else {
                    Swal.fire('Gagal Menyimpan', res.message, 'error');
                }
            })
            .catch(err => {
                Swal.fire('Error', 'Terjadi kesalahan sistem: ' + err, 'error');
            });
        }

        function deleteAsset(id, name) {
            Swal.fire({
                title: 'Hapus Aset Ini?',
                html: 'Aset <b>' + name + '</b> akan dihapus dari sistem inventaris.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus Aset',
                cancelButtonText: 'Batal'
            }).then(result => {
                if (result.isConfirmed) {
                    const fd = new FormData();
                    fd.append('action', 'delete_asset');
                    fd.append('id', id);

                    fetch('api.php', { method: 'POST', body: fd })
                        .then(r => r.json())
                        .then(res => {
                            if (res.status === 'success') {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Terhapus',
                                    text: res.message,
                                    timer: 1200,
                                    showConfirmButton: false
                                }).then(() => {
                                    window.location.reload();
                                });
                            } else {
                                Swal.fire('Error', res.message, 'error');
                            }
                        });
                }
            });
        }

        function previewSticker(asset) {
            currentStickerCode = asset.asset_code;
            document.getElementById('modalStickerTitle').innerText = 'Stiker: ' + asset.asset_code;
            document.getElementById('previewModalName').innerText = asset.name;
            document.getElementById('previewModalUnit').innerText = asset.unit_bisnis;
            document.getElementById('btnFullPrintLink').href = 'cetak-stiker.php?id=' + asset.id;

            // Generate Barcode SVG via client script or fetch
            const box = document.getElementById('dynamicStickerBox');
            box.innerHTML = `
                <div class="sdi-sticker" id="modalStickerTarget">
                    <div class="sdi-sticker-header">
                        <div class="sdi-logo-wrap">
                            <span class="sdi-logo-icon">--&lt;/&gt;</span>
                            <div class="sdi-logo-text">
                                <span class="sdi-brand-main">SKILLANCE</span>
                                <span class="sdi-brand-sub">DIGITAL INDONESIA</span>
                            </div>
                        </div>
                    </div>
                    <div class="sdi-sticker-divider"></div>
                    <div class="sdi-sticker-body">
                        <div class="sdi-col-barcode">
                            <div class="sdi-asset-id-caption">Asset ID</div>
                            <div class="sdi-barcode-graphic" id="modalBarcodeSvg">
                                <svg width="100%" height="22" style="shape-rendering: crispEdges;"></svg>
                            </div>
                            <div class="sdi-barcode-digits">${asset.barcode_id}</div>
                        </div>
                        <div class="sdi-col-details">
                            <div class="sdi-asset-code-val">${asset.asset_code}</div>
                            <div class="sdi-details-divider"></div>
                            <div class="sdi-ownership-note">
                                <div>Property of SDI</div>
                                <div>Not For Resale</div>
                            </div>
                        </div>
                    </div>
                    <div class="sdi-sticker-footer">
                        Asset ID ${asset.barcode_id}
                    </div>
                </div>
            `;

            // Draw crisp barcode bars in modal
            drawSimpleBarcode('modalBarcodeSvg', asset.barcode_id);

            stickerModal.show();
        }

        function drawSimpleBarcode(targetId, code) {
            const container = document.getElementById(targetId);
            if (!container) return;
            // Draw Code 128 bars or simulated high-density vector barcode
            let rects = '';
            let x = 4;
            const barHeight = 22;
            const seed = code.split('').reduce((acc, c) => acc + c.charCodeAt(0), 0);
            
            // Generate visual barcode bars
            for (let i = 0; i < 42; i++) {
                const w = ((seed * (i + 3)) % 3) === 0 ? 2 : 1;
                rects += `<rect x="${x}" y="0" width="${w}" height="${barHeight}" fill="#0d2e5c" />`;
                x += w + (((seed + i) % 2) === 0 ? 1 : 2);
            }
            container.innerHTML = `<svg viewBox="0 0 ${x + 4} ${barHeight}" width="100%" height="${barHeight}px" preserveAspectRatio="none">${rects}</svg>`;
        }

        function downloadModalStickerPNG() {
            const target = document.getElementById('modalStickerTarget');
            if (!target) return;

            html2canvas(target, {
                scale: 4,
                backgroundColor: null,
                logging: false,
                useCORS: true
            }).then(canvas => {
                const a = document.createElement('a');
                a.download = 'Stiker-' + (currentStickerCode || 'ASET') + '.png';
                a.href = canvas.toDataURL('image/png');
                a.click();
            });
        }
    </script>
</body>
</html>
