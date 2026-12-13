<?php
/**
 * Skillance Academy — Corporate Pre-Hiring Technical Assessment Portal (B2B)
 * Perusahaan/UMKM dapat membeli paket kuota tes penyaringan kandidat (Web, Laravel, QA, SQL)
 * dan melihat papan skor kandidat secara otomatis.
 */
if (session_status() === PHP_SESSION_NONE) {
    @session_start();
}
require_once __DIR__ . '/config/config.php';

if ($conn && $conn instanceof mysqli && !$conn->connect_error) {
    @$conn->query("
        CREATE TABLE IF NOT EXISTS academy_company_assessments (
            id BIGINT AUTO_INCREMENT PRIMARY KEY,
            assess_code VARCHAR(40) UNIQUE NOT NULL,
            company_name VARCHAR(180) NOT NULL,
            hr_name VARCHAR(150) NOT NULL,
            hr_email VARCHAR(150) NOT NULL,
            hr_whatsapp VARCHAR(30) NOT NULL,
            track_key VARCHAR(60) NOT NULL DEFAULT 'qa',
            package_tier VARCHAR(40) NOT NULL DEFAULT 'starter_5',
            candidate_quota INT NOT NULL DEFAULT 5,
            used_count INT NOT NULL DEFAULT 0,
            nominal INT NOT NULL DEFAULT 150000,
            invoice_no VARCHAR(60) NULL,
            status VARCHAR(20) NOT NULL DEFAULT 'pending',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_code (assess_code)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");

    @$conn->query("
        CREATE TABLE IF NOT EXISTS academy_assessment_results (
            id BIGINT AUTO_INCREMENT PRIMARY KEY,
            assess_code VARCHAR(40) NOT NULL,
            candidate_name VARCHAR(150) NOT NULL,
            candidate_email VARCHAR(150) NOT NULL,
            track_key VARCHAR(60) NOT NULL,
            score INT NOT NULL DEFAULT 0,
            grade VARCHAR(30) NOT NULL DEFAULT 'C',
            passed TINYINT(1) NOT NULL DEFAULT 0,
            recommendation VARCHAR(80) NOT NULL DEFAULT 'Perlu Evaluasi Lanjutan',
            submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_assess (assess_code),
            INDEX idx_score (score)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");
}

// Handle AJAX JSON requests
$ajaxAction = $_GET['ajax'] ?? $_POST['ajax'] ?? '';
if ($ajaxAction === 'create_assessment' && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    header('Content-Type: application/json; charset=utf-8');
    $input = json_decode(file_get_contents('php://input'), true) ?: $_POST;

    $company = trim($input['company_name'] ?? '');
    $hrName = trim($input['hr_name'] ?? '');
    $hrEmail = trim($input['hr_email'] ?? '');
    $hrWa = trim($input['hr_whatsapp'] ?? '');
    $track = trim($input['track_key'] ?? 'qa');
    $tier = trim($input['package_tier'] ?? 'starter_5');

    $packages = [
        'starter_5' => ['quota' => 5, 'nominal' => 150000, 'label' => 'Starter Hiring (5 Kandidat)'],
        'growth_20' => ['quota' => 20, 'nominal' => 499000, 'label' => 'Growth UMKM (20 Kandidat)'],
        'enterprise_50' => ['quota' => 50, 'nominal' => 999000, 'label' => 'Enterprise Recruitment (50 Kandidat)'],
    ];
    $pkg = $packages[$tier] ?? $packages['starter_5'];

    if ($company === '' || $hrName === '' || $hrEmail === '' || $hrWa === '') {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Mohon lengkapi nama perusahaan, nama HRD, email, dan WhatsApp.']);
        exit();
    }

    $assessCode = 'HIRING-' . date('Y') . '-' . rand(1000, 9999);
    $invNo = 'INV-2026-HIRE-' . rand(1000, 9999);
    $sessRole = strtolower(trim($_SESSION['user_role'] ?? ''));
    $isAdmin = (!empty($_SESSION['user_id']) && $sessRole === 'admin');
    $status = $isAdmin ? 'active' : 'pending';
    $ordStatus = $isAdmin ? 'verified' : 'pending';

    if ($conn && $conn instanceof mysqli && !$conn->connect_error) {
        $stmt = $conn->prepare("INSERT INTO academy_company_assessments (assess_code, company_name, hr_name, hr_email, hr_whatsapp, track_key, package_tier, candidate_quota, nominal, invoice_no, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param('sssssssiiss', $assessCode, $company, $hrName, $hrEmail, $hrWa, $track, $tier, $pkg['quota'], $pkg['nominal'], $invNo, $status);
            $stmt->execute();
            $stmt->close();
        }
        $oStmt = $conn->prepare("INSERT IGNORE INTO academy_orders (invoice_no, product_id, product_title, nominal, buyer_name, buyer_whatsapp, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
        if ($oStmt) {
            $pid = 'hire_' . $assessCode;
            $ptitle = 'Pre-Hiring Assessment ' . $pkg['label'] . ' - ' . $company;
            $oStmt->bind_param('sssisss', $invNo, $pid, $ptitle, $pkg['nominal'], $company, $hrWa, $ordStatus);
            $oStmt->execute();
            $oStmt->close();
        }
    }

    echo json_encode([
        'status' => 'success',
        'data' => [
            'assess_code' => $assessCode,
            'invoice_no' => $invNo,
            'package_label' => $pkg['label'],
            'nominal' => $pkg['nominal'],
            'candidate_quota' => $pkg['quota'],
            'assess_status' => $status,
            'candidate_url' => 'exam.php?assess=' . urlencode($assessCode),
        ]
    ]);
    exit();
}

if ($ajaxAction === 'check_results') {
    header('Content-Type: application/json; charset=utf-8');
    $code = strtoupper(trim($_GET['code'] ?? ''));
    if ($code === '' || !$conn || $conn->connect_error) {
        echo json_encode(['status' => 'error', 'message' => 'Kode Assessment tidak ditemukan atau DB offline.']);
        exit();
    }
    $stmt = $conn->prepare("SELECT * FROM academy_company_assessments WHERE assess_code = ? LIMIT 1");
    $stmt->bind_param('s', $code);
    $stmt->execute();
    $assess = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$assess) {
        echo json_encode(['status' => 'error', 'message' => 'Kode Assessment ' . htmlspecialchars($code) . ' tidak ditemukan.']);
        exit();
    }

    $results = [];
    $rStmt = $conn->prepare("SELECT * FROM academy_assessment_results WHERE assess_code = ? ORDER BY score DESC, id DESC");
    $rStmt->bind_param('s', $code);
    $rStmt->execute();
    $res = $rStmt->get_result();
    while ($row = $res->fetch_assoc()) {
        $row['score'] = (int)$row['score'];
        $row['passed'] = (int)$row['passed'];
        $results[] = $row;
    }
    $rStmt->close();

    echo json_encode(['status' => 'success', 'assessment' => $assess, 'results' => $results]);
    exit();
}

$activeNav = 'partner';
$seoTitle = 'Pre-Hiring Skill Assessment untuk Perusahaan & UMKM | Skillance Academy';
$seoDesc = 'Saring kandidat Programmer Frontend, Laravel Backend, QA Engineer, dan Data SQL secara objektif lewat platform ujian acak terstandarisasi Skillance.';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include __DIR__ . '/includes/seo_meta.php'; ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f8fafc; color: #1e293b; }
        .hire-hero { background: linear-gradient(135deg, #071a35 0%, #0d2e5c 70%, #1e3a8a 100%); color: #fff; padding: 56px 0 48px; }
        .pkg-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 18px; padding: 24px; height: 100%; transition: all .2s; }
        .pkg-card:hover { transform: translateY(-4px); border-color: #fca311; box-shadow: 0 12px 28px rgba(13,46,92,.08); }
    </style>
</head>
<body>
    <?php include __DIR__ . '/includes/navbar.php'; ?>

    <header class="hire-hero">
        <div class="container">
            <span class="badge bg-warning text-dark fw-bold px-3 py-2 rounded-pill mb-3">
                <i class="fa-solid fa-user-check me-1"></i> B2B Corporate &amp; UMKM Pre-Hiring Test
            </span>
            <h1 class="display-6 fw-bold mb-3">Saring Kandidat IT &amp; QA Junior Secara Objektif Sebelum Interview</h1>
            <p class="lead text-white-50 mb-0" style="max-width:740px;">
                Tidak perlu lagi buang waktu menginterview puluhan pelamar yang belum lolos kompetensi dasar. Gunakan bank soal acak Skillance (Web Frontend, Laravel Backend, QA &amp; Testing, SQL &amp; Data) lengkap dengan papan peringkat skor kandidat otomatis.
            </p>
        </div>
    </header>

    <main class="container py-5">
        <!-- PAKET HARGA PERUSAHAAN -->
        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="pkg-card border-top border-4 border-primary">
                    <span class="badge bg-primary-subtle text-primary fw-bold mb-2">Starter Hiring</span>
                    <h4 class="fw-bold text-navy">5 Kuota Kandidat</h4>
                    <div class="fs-2 fw-bold text-navy mb-2">Rp 150.000 <small class="fs-6 text-muted fw-normal">/ batch</small></div>
                    <p class="small text-muted mb-3">Cocok untuk UMKM atau tim kecil yang membuka 1 lowongan developer/QA.</p>
                    <ul class="small text-secondary ps-3 mb-0">
                        <li>15–25 soal acak anti-contek per kandidat</li>
                        <li>Link ujian privat khusus perusahaan</li>
                        <li>Rekap skor &amp; rekomendasi lolos CSV</li>
                    </ul>
                </div>
            </div>
            <div class="col-md-4">
                <div class="pkg-card border-top border-4 border-warning shadow-sm">
                    <span class="badge bg-warning text-dark fw-bold mb-2">PALING HEMAT — UMKM &amp; Startup</span>
                    <h4 class="fw-bold text-navy">20 Kuota Kandidat</h4>
                    <div class="fs-2 fw-bold text-navy mb-2">Rp 499.000 <small class="fs-6 text-muted fw-normal">/ batch</small></div>
                    <p class="small text-muted mb-3">Hanya Rp 24.950 per kandidat untuk penyaringan seleksi magang atau staf baru.</p>
                    <ul class="small text-secondary ps-3 mb-0">
                        <li>Ranking kandidat otomatis tertinggi ke terendah</li>
                        <li>Pilihan track Frontend, Laravel, QA, atau SQL</li>
                        <li>Dukungan verifikasi skor oleh tim Skillance</li>
                    </ul>
                </div>
            </div>
            <div class="col-md-4">
                <div class="pkg-card border-top border-4 border-success">
                    <span class="badge bg-success-subtle text-success fw-bold mb-2">Enterprise Recruitment</span>
                    <h4 class="fw-bold text-navy">50 Kuota Kandidat</h4>
                    <div class="fs-2 fw-bold text-navy mb-2">Rp 999.000 <small class="fs-6 text-muted fw-normal">/ batch</small></div>
                    <p class="small text-muted mb-3">Untuk rekrutmen massal program Management Trainee IT atau bootcamp internal kantor.</p>
                    <ul class="small text-secondary ps-3 mb-0">
                        <li>Hanya Rp 19.980 per kandidat</li>
                        <li>Prioritas bantuan HR Admin &amp; ekspor laporan</li>
                        <li>Berlaku 6 bulan penuh</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- FORM ORDER SESI ASSESSMENT -->
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100">
                    <h5 class="fw-bold text-navy mb-1"><i class="fa-solid fa-plus-circle text-warning me-2"></i>Buat Sesi Tes Kandidat Baru</h5>
                    <p class="small text-muted mb-3">Dapatkan Kode &amp; Link Ujian khusus pelamar kerja perusahaan Anda.</p>

                    <form id="assessOrderForm" onsubmit="submitCompanyAssessment(event)">
                        <div class="mb-2">
                            <label class="form-label small fw-bold text-navy">Nama Perusahaan / Instansi *</label>
                            <input type="text" id="compName" class="form-control" placeholder="Contoh: PT Maju Digital Nusantara" required>
                        </div>
                        <div class="row g-2 mb-2">
                            <div class="col-6">
                                <label class="form-label small fw-bold text-navy">Nama HRD / PIC *</label>
                                <input type="text" id="hrName" class="form-control" placeholder="Nama lengkap HRD" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-bold text-navy">WhatsApp PIC *</label>
                                <input type="tel" id="hrWa" class="form-control" placeholder="0822xxxxxxxx" required>
                            </div>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-bold text-navy">Email Perusahaan *</label>
                            <input type="email" id="hrEmail" class="form-control" placeholder="hrd@perusahaan.co.id" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-bold text-navy">Materi Ujian Penyaringan *</label>
                            <select id="assessTrack" class="form-select">
                                <option value="qa">QA &amp; Software Testing Engineer (30 Bank Soal)</option>
                                <option value="frontend">Frontend Web Developer (40 Bank Soal)</option>
                                <option value="laravel">Backend Laravel &amp; REST API (30 Bank Soal)</option>
                                <option value="backend">Backend Architecture &amp; SQL (40 Bank Soal)</option>
                                <option value="sql">Database SQL &amp; Querying (30 Bank Soal)</option>
                                <option value="data_analytics">Data Analytics &amp; Business Intelligence (30 Bank Soal)</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-navy">Paket Kuota Kandidat *</label>
                            <select id="assessPkg" class="form-select">
                                <option value="starter_5">Starter Hiring: 5 Kandidat (Rp 150.000)</option>
                                <option value="growth_20" selected>Growth UMKM: 20 Kandidat (Rp 499.000)</option>
                                <option value="enterprise_50">Enterprise: 50 Kandidat (Rp 999.000)</option>
                            </select>
                        </div>
                        <button type="submit" id="btnCreateAssess" class="btn btn-warning w-100 fw-bold text-navy rounded-pill py-2" style="background:#fca311;">
                            Buat Sesi &amp; Terbitkan Invoice &raquo;
                        </button>
                    </form>
                    <div id="assessCreateResult" class="mt-3" style="display:none;"></div>
                </div>
            </div>

            <!-- PORTAL HRD: PANTAU HASIL & RANKING KANDIDAT -->
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 border-bottom pb-3">
                        <div>
                            <h5 class="fw-bold text-navy mb-0"><i class="fa-solid fa-ranking-star text-success me-2"></i>Portal Skor &amp; Ranking Kandidat (HRD)</h5>
                            <small class="text-muted">Masukkan Kode Assessment untuk melihat nilai seluruh pelamar secara real-time.</small>
                        </div>
                        <button type="button" onclick="exportAssessCsv()" class="btn btn-sm btn-outline-success rounded-pill fw-semibold px-3">
                            <i class="fa-solid fa-file-csv me-1"></i> Export CSV
                        </button>
                    </div>

                    <div class="input-group mb-3">
                        <input type="text" id="lookupAssessCode" class="form-control font-monospace text-uppercase" placeholder="Masukkan Kode Assessment (cth: HIRING-2026-1234)">
                        <button type="button" onclick="loadCompanyResults()" class="btn btn-primary fw-bold px-4" style="background:#0d2e5c; border-color:#0d2e5c;">
                            Tampilkan Nilai Kandidat
                        </button>
                    </div>

                    <div id="assessMetaInfo" class="mb-3" style="display:none;"></div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" style="font-size:0.85rem;">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Nama Kandidat</th>
                                    <th>Skor</th>
                                    <th>Rekomendasi HR</th>
                                    <th>Waktu</th>
                                </tr>
                            </thead>
                            <tbody id="assessResultsBody">
                                <tr><td colspan="5" class="text-center text-muted py-4">Masukkan Kode Assessment perusahaan Anda di atas untuk memantau papan peringkat kandidat.</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?php include __DIR__ . '/includes/footer.php'; ?>

    <script>
        let _assessRowsCache = [];
        let _currentAssessCode = '';

        async function submitCompanyAssessment(e) {
            e.preventDefault();
            const btn = document.getElementById('btnCreateAssess');
            const out = document.getElementById('assessCreateResult');
            btn.disabled = true;

            const payload = {
                company_name: document.getElementById('compName').value,
                hr_name: document.getElementById('hrName').value,
                hr_email: document.getElementById('hrEmail').value,
                hr_whatsapp: document.getElementById('hrWa').value,
                track_key: document.getElementById('assessTrack').value,
                package_tier: document.getElementById('assessPkg').value
            };

            try {
                const res = await fetch('company-assessment.php?ajax=create_assessment', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });
                const json = await res.json();
                btn.disabled = false;
                if (json.status === 'success') {
                    const d = json.data;
                    out.style.display = 'block';
                    out.innerHTML = `<div class="alert alert-success border-0 rounded-3 small mb-0">
                        <div class="fw-bold mb-1">Sesi Pre-Hiring Berhasil Dibuat!</div>
                        <div>Kode Assessment: <strong class="font-monospace">${d.assess_code}</strong> (${d.candidate_quota} kandidat)</div>
                        <div>No. Invoice: <strong>${d.invoice_no}</strong> &bull; Nominal: <strong>Rp ${Number(d.nominal).toLocaleString('id-ID')}</strong></div>
                        <div class="mt-2">Link Ujian Kandidat: <code class="d-block bg-white p-1 rounded border mt-1">${location.origin}/academy/${d.candidate_url}</code></div>
                        <a href="https://wa.me/6282291700778?text=${encodeURIComponent('Halo Admin Skillance, kami memesan Paket Pre-Hiring Assessment:\\nPerusahaan: ' + payload.company_name + '\\nKode: ' + d.assess_code + '\\nInvoice: ' + d.invoice_no + '\\nNominal: Rp ' + Number(d.nominal).toLocaleString('id-ID'))}" target="_blank" class="btn btn-sm btn-success rounded-pill fw-bold mt-2">
                            <i class="fa-brands fa-whatsapp me-1"></i> Konfirmasi Aktivasi QRIS via WA
                        </a>
                    </div>`;
                    document.getElementById('lookupAssessCode').value = d.assess_code;
                } else {
                    alert(json.message || 'Gagal membuat sesi.');
                }
            } catch (err) {
                btn.disabled = false;
                alert('Terjadi kesalahan jaringan.');
            }
        }

        async function loadCompanyResults() {
            const code = (document.getElementById('lookupAssessCode')?.value || '').trim();
            const metaBox = document.getElementById('assessMetaInfo');
            const body = document.getElementById('assessResultsBody');
            if (!code) return;

            _currentAssessCode = code;
            body.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-3">Memuat papan nilai kandidat...</td></tr>';

            const res = await fetch('company-assessment.php?ajax=check_results&code=' + encodeURIComponent(code));
            const data = await res.json();
            if (data.status !== 'success') {
                metaBox.style.display = 'none';
                body.innerHTML = `<tr><td colspan="5" class="text-center text-danger py-3">${data.message || 'Tidak ditemukan.'}</td></tr>`;
                return;
            }

            const a = data.assessment;
            const rows = data.results || [];
            _assessRowsCache = rows;

            metaBox.style.display = 'block';
            metaBox.innerHTML = `<div class="p-3 rounded-3 bg-light border small d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div><strong>${a.company_name}</strong> (${a.track_key.toUpperCase()}) &bull; Status: <span class="badge ${a.status === 'active' ? 'bg-success' : 'bg-warning text-dark'}">${a.status.toUpperCase()}</span></div>
                <div>Kuota Terpakai: <strong>${a.used_count} / ${a.candidate_quota}</strong></div>
            </div>`;

            if (rows.length === 0) {
                body.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-4">Belum ada kandidat yang menyelesaikan ujian menggunakan kode ini.</td></tr>';
                return;
            }

            body.innerHTML = rows.map((r, i) => `
                <tr>
                    <td class="fw-bold">${i + 1}</td>
                    <td><div class="fw-bold text-navy">${r.candidate_name}</div><small class="text-muted">${r.candidate_email}</small></td>
                    <td class="fw-bold ${r.score >= 75 ? 'text-success' : 'text-danger'}">${r.score} (${r.grade})</td>
                    <td><span class="badge ${r.score >= 75 ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-dark'}">${r.recommendation}</span></td>
                    <td class="text-muted small">${r.submitted_at}</td>
                </tr>
            `).join('');
        }

        function exportAssessCsv() {
            if (!_assessRowsCache.length) return alert('Belum ada data hasil kandidat untuk diekspor.');
            const rows = [['Rank', 'Nama Kandidat', 'Email', 'Track', 'Skor', 'Grade', 'Rekomendasi', 'Waktu']];
            _assessRowsCache.forEach((r, idx) => rows.push([idx + 1, r.candidate_name, r.candidate_email, r.track_key, r.score, r.grade, r.recommendation, r.submitted_at]));
            const csv = rows.map(r => r.map(c => '"' + String(c ?? '').replace(/"/g, '""') + '"').join(',')).join('\n');
            const a = document.createElement('a');
            a.href = URL.createObjectURL(new Blob([csv], { type: 'text/csv;charset=utf-8;' }));
            a.download = 'pre-hiring-' + (_currentAssessCode || 'results') + '.csv';
            a.click();
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
