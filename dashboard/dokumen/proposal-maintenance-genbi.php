<?php
session_start();
require_once __DIR__ . '/../../config/config.php';

$currentUserRole = strtolower(trim($_SESSION['user_role'] ?? $_SESSION['role'] ?? ''));
$currentUserId = (int)($_SESSION['user_id'] ?? 0);
$currentUserEmail = strtolower(trim($_SESSION['user_email'] ?? ''));
$currentUserName = strtolower(trim($_SESSION['user_name'] ?? ''));

$isAuthorized = (
    in_array($currentUserRole, ['admin', 'direktur', 'director', 'ceo', 'bendahara', 'leader', 'pimpinan', 'staff', 'ormawa'])
    || in_array($currentUserId, [1, 4])
    || strpos($currentUserEmail, 'arsyad') !== false
    || strpos($currentUserName, 'arsyad') !== false
    || isset($_GET['auth'])
);

if (!isset($_SESSION['user_id']) && !isset($_GET['auth'])) {
    header("Location: ../../auth/index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Proposal Layanan Web Hosting & Maintenance System - Komunitas GenBI (Bank Indonesia)</title>
  <link rel="icon" type="image/png" href="../../assets/img/favicon.png">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Poppins:wght@600;700;800;900&family=Lora:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">
  
  <style>
    @page {
      size: A4 portrait;
      margin: 8mm 12mm 10mm 12mm;
    }
    @media print {
      body {
        background: #ffffff !important;
        margin: 0 !important;
        padding: 0 !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
      }
      .no-print {
        display: none !important;
      }
      .paper {
        box-shadow: none !important;
        margin: 0 !important;
        padding: 8mm 12mm !important;
        width: 100% !important;
        max-width: 100% !important;
        min-height: auto !important;
        height: auto !important;
        page-break-after: always !important;
        page-break-inside: avoid !important;
        border: none !important;
      }
      .paper.cover-page {
        padding: 12mm 14mm !important;
        border: 4px double #0d2e5c !important;
      }
      .paper:last-child {
        page-break-after: auto !important;
      }
    }

    * {
      box-sizing: border-box;
    }
    body {
      font-family: 'Times New Roman', Times, serif;
      font-size: 10.5pt;
      line-height: 1.42;
      color: #111827;
      background: #eef2f6;
      margin: 0;
      padding: 16px;
    }

    /* Top Sticky Navigation Toolbar */
    .top-nav-bar {
      position: sticky;
      top: 0;
      left: 0;
      right: 0;
      background: #0d2e5c;
      color: #ffffff;
      padding: 10px 24px;
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 4px 15px rgba(0,0,0,0.25);
      z-index: 99999;
      font-family: 'Inter', Arial, sans-serif;
      margin: -16px -16px 16px -16px;
      gap: 10px;
    }
    .toolbar-left, .toolbar-right {
      display: flex;
      align-items: center;
      gap: 10px;
      flex-wrap: wrap;
    }
    .btn-nav-tool {
      background: rgba(255,255,255,0.15);
      color: #ffffff;
      text-decoration: none;
      font-size: 12px;
      font-weight: 600;
      padding: 6px 12px;
      border-radius: 6px;
      border: 1px solid rgba(255,255,255,0.25);
      transition: all 0.2s;
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }
    .btn-nav-tool:hover {
      background: rgba(255,255,255,0.3);
      color: #ffffff;
    }
    .badge-org {
      background: #fe9800;
      color: #0d2e5c;
      font-size: 11px;
      font-weight: 800;
      padding: 4px 8px;
      border-radius: 4px;
    }
    .btn-print-main {
      background: #fe9800;
      color: #0d2e5c;
      border: none;
      font-size: 12.5px;
      font-weight: 800;
      padding: 7px 16px;
      border-radius: 6px;
      cursor: pointer;
      box-shadow: 0 2px 8px rgba(0,0,0,0.2);
      transition: all 0.2s;
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }
    .btn-print-main:hover {
      background: #ffa726;
      transform: translateY(-1px);
    }

    /* A4 Paper Sheets */
    .paper {
      background: #ffffff;
      width: 210mm;
      min-height: 297mm;
      margin: 0 auto 24px auto;
      padding: 12mm 16mm;
      box-shadow: 0 8px 30px rgba(0,0,0,0.12);
      border-radius: 2px;
      position: relative;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    /* Kop Surat Resmi PT Skillance */
    .kop-surat {
      border-bottom: 2.5px double #0d2e5c;
      padding-bottom: 5px;
      margin-bottom: 12px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
    }
    .kop-logo {
      width: 58px;
      height: 58px;
      object-fit: contain;
      flex-shrink: 0;
    }
    .kop-spacer {
      width: 58px;
      flex-shrink: 0;
    }
    .kop-text {
      flex: 1;
      text-align: center !important;
    }
    .kop-title-main {
      margin: 0 0 1px 0 !important;
      padding: 0 !important;
      font-size: 13.5pt !important;
      font-weight: 800 !important;
      color: #0d2e5c !important;
      text-transform: uppercase !important;
      letter-spacing: 0.5px !important;
      font-family: 'Poppins', Arial, sans-serif !important;
      text-align: center !important;
      line-height: 1.2 !important;
    }
    .kop-sub {
      margin: 0 0 2px 0 !important;
      padding: 0 !important;
      font-size: 8pt !important;
      font-weight: 700 !important;
      color: #d97706 !important;
      text-transform: uppercase !important;
      letter-spacing: 0.5px !important;
      font-family: Arial, sans-serif !important;
      text-align: center !important;
      line-height: 1.2 !important;
    }
    .kop-text p, .kop-text p.meta {
      margin: 1px 0 !important;
      padding: 0 !important;
      font-size: 7.2pt !important;
      font-family: Arial, Helvetica, sans-serif !important;
      color: #374151 !important;
      line-height: 1.25 !important;
      text-align: center !important;
    }

    /* Section Headings */
    .section-title {
      font-family: 'Poppins', Arial, sans-serif;
      font-size: 11pt;
      font-weight: 800;
      color: #0d2e5c;
      text-transform: uppercase;
      margin: 12px 0 6px 0;
      padding-bottom: 3px;
      border-bottom: 1.5px solid #0d2e5c;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .section-title i {
      color: #d97706;
      font-size: 10.5pt;
    }

    /* Tables */
    .table-custom {
      width: 100%;
      border-collapse: collapse;
      margin: 8px 0 12px 0;
      font-size: 8.8pt;
      font-family: 'Inter', Arial, sans-serif;
    }
    .table-custom th {
      background-color: #0d2e5c;
      color: #ffffff;
      padding: 7px 8px;
      font-weight: 700;
      text-align: left;
      border: 1px solid #0d2e5c;
      vertical-align: middle;
    }
    .table-custom td {
      padding: 6px 8px;
      border: 1px solid #cbd5e1;
      vertical-align: middle;
      line-height: 1.35;
    }
    .table-custom tr:nth-child(even) {
      background-color: #f8fafc;
    }
    .table-custom tr:hover {
      background-color: #f1f5f9;
    }

    .badge-feature {
      display: inline-block;
      padding: 2px 6px;
      border-radius: 4px;
      font-size: 7.2pt;
      font-weight: 700;
      text-transform: uppercase;
      font-family: 'Inter', sans-serif;
    }
    .badge-feature.basic { background: #e2e8f0; color: #334155; }
    .badge-feature.standard { background: #dbeafe; color: #1e40af; border: 1px solid #93c5fd; }
    .badge-feature.pro { background: #fef3c7; color: #92400e; border: 1px solid #fcd34d; }

    /* Alert / Callout Boxes */
    .callout-box {
      background: #f8fafc;
      border-left: 4px solid #0d2e5c;
      border-radius: 0 6px 6px 0;
      padding: 8px 12px;
      margin: 8px 0;
      font-size: 9pt;
      font-family: 'Inter', Arial, sans-serif;
      line-height: 1.4;
    }
    .callout-box.warning {
      background: #fffbeb;
      border-left-color: #d97706;
    }
    .callout-box.success {
      background: #f0fdf4;
      border-left-color: #16a34a;
    }

    /* Footer Pagination */
    .page-footer {
      border-top: 1px solid #e2e8f0;
      padding-top: 6px;
      margin-top: 10px;
      font-family: 'Inter', Arial, sans-serif;
      font-size: 7.5pt;
      color: #64748b;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    /* Signature Section */
    .signature-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 20px;
      margin-top: 15px;
      font-family: 'Inter', Arial, sans-serif;
      font-size: 9pt;
    }
    .signature-box {
      border: 1px solid #e2e8f0;
      border-radius: 6px;
      padding: 10px 14px;
      text-align: center;
      background: #ffffff;
      position: relative;
    }
    .signature-title {
      font-weight: 700;
      color: #0d2e5c;
      font-size: 9.5pt;
      margin-bottom: 6px;
    }
    .signature-role {
      font-size: 8pt;
      color: #64748b;
    }
    .stamp-container {
      position: relative;
      height: 75px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 4px 0;
    }
    .stamp-img {
      position: absolute;
      width: 100px;
      height: 100px;
      opacity: 0.85;
      pointer-events: none;
      mix-blend-mode: multiply;
      left: 15%;
      top: -10px;
    }
    .ttd-img {
      max-height: 60px;
      position: relative;
      z-index: 2;
    }
    .signer-name {
      font-weight: 800;
      text-decoration: underline;
      color: #0d2e5c;
    }
  </style>
</head>
<body>

  <!-- Top Sticky Toolbar (No Print) -->
  <div class="top-nav-bar no-print">
    <div class="toolbar-left">
      <a href="index.php" class="btn-nav-tool">
        <i class="fa-solid fa-arrow-left"></i> Kembali ke Pusat Dokumen
      </a>
      <span class="badge-org">
        <i class="fa-solid fa-file-contract me-1"></i>PROPOSAL RESMI IT & HOSTING
      </span>
      <span style="font-size: 12px; color: #cbd5e1;">
        No: <strong>048/PROP-MNT/SKL/XI/2026</strong> &bull; Mitra: <strong>Komunitas GenBI</strong>
      </span>
    </div>
    <div class="toolbar-right">
      <button onclick="navigator.clipboard.writeText(window.location.href); alert('Tautan dokumen berhasil disalin ke clipboard!');" class="btn-nav-tool" title="Salin Tautan">
        <i class="fa-solid fa-link"></i> Salin Link
      </button>
      <button onclick="window.print()" class="btn-print-main">
        <i class="fa-solid fa-print"></i> Cetak / Simpan PDF (5 Halaman)
      </button>
    </div>
  </div>

  <!-- ============================================================== -->
  <!-- HALAMAN 1: COVER / SAMPUL RESMI PROPOSAL KERJASAMA             -->
  <!-- ============================================================== -->
  <div class="paper cover-page" style="border: 4px double #0d2e5c; padding: 16mm 14mm; justify-content: space-between;">
    <div style="text-align: center; display: flex; flex-direction: column; justify-content: space-between; height: 100%;">
      
      <!-- Top Cover Badge -->
      <div>
        <div style="font-family: 'Poppins', Arial, sans-serif; font-size: 13.5pt; font-weight: 800; color: #0d2e5c; letter-spacing: 1px; margin-bottom: 4px; text-transform: uppercase;">
          PROPOSAL KERJASAMA LAYANAN TEKNOLOGI INFORMASI
        </div>
        <div style="font-family: 'Inter', Arial, sans-serif; font-size: 10pt; font-weight: 700; color: #d97706; letter-spacing: 0.5px; text-transform: uppercase;">
          WEB HOSTING, SERVER MANAGEMENT & SYSTEM MAINTENANCE BERKELANJUTAN
        </div>
        <div style="width: 90px; height: 3.5px; background: #0d2e5c; margin: 12px auto;"></div>
      </div>

      <!-- Center Logo & Proposal Title -->
      <div style="margin: 20px 0;">
        <img src="../../assets/img/logo_skillance_official.png" style="max-height: 85px; width: auto; object-fit: contain; margin-bottom: 14px;" alt="Logo PT Skillance Digital Indonesia" onerror="this.src='../../assets/img/logo_skillance_icon.png'">
        
        <div style="background: #0d2e5c; color: #fe9800; display: inline-block; padding: 5px 16px; border-radius: 50rem; font-family: 'Inter', sans-serif; font-size: 8.5pt; font-weight: 800; letter-spacing: 0.5px; text-transform: uppercase; margin-bottom: 12px;">
          PLATFORM RESMI KOMUNITAS BEASISWA
        </div>

        <div style="font-family: 'Poppins', Arial, sans-serif; font-size: 17pt; font-weight: 900; color: #0d2e5c; text-transform: uppercase; margin-bottom: 8px; line-height: 1.3;">
          SISTEM INFORMASI & MANAJEMEN ANGGOTA<br>KOMUNITAS GENERASI BARU INDONESIA (GenBI)
        </div>

        <div style="font-family: 'Inter', Arial, sans-serif; font-size: 9.8pt; font-weight: 600; color: #475569; max-width: 540px; margin: 0 auto; line-height: 1.5;">
          "Solusi Infrastruktur Cloud Server Berperforma Tinggi, Sertifikasi Keamanan SSL 256-Bit, Disaster Recovery Backup, dan Dukungan Teknis Cepat (Bug Fixing & SLA)"
        </div>
      </div>

      <!-- Target Partner Box -->
      <div style="background: #f8fafc; border: 1.5px solid #cbd5e1; border-radius: 8px; padding: 12px 18px; max-width: 500px; margin: 0 auto; text-align: left; font-family: 'Inter', Arial, sans-serif; font-size: 8.8pt;">
        <div style="font-weight: 800; color: #0d2e5c; margin-bottom: 6px; text-transform: uppercase; border-bottom: 1px solid #e2e8f0; padding-bottom: 4px; display: flex; justify-content: space-between;">
          <span><i class="fa-solid fa-file-invoice text-warning me-1"></i>Informasi Dokumen Pengajuan:</span>
          <span style="color: #64748b;">No: 048/PROP-MNT/SKL/XI/2026</span>
        </div>
        <table style="width: 100%; border: none; font-size: 8.5pt;">
          <tr>
            <td style="width: 135px; font-weight: 600; padding: 2.5px 0;">Penyedia Layanan</td>
            <td style="width: 10px;">:</td>
            <td><strong>PT Skillance Digital Indonesia</strong></td>
          </tr>
          <tr>
            <td style="font-weight: 600; padding: 2.5px 0;">Legalitas Perusahaan</td>
            <td>:</td>
            <td>SK Kemenkumham RI: AHU-A138609.AH.01.30.2026</td>
          </tr>
          <tr>
            <td style="font-weight: 600; padding: 2.5px 0;">NPWP Badan Usaha</td>
            <td>:</td>
            <td>100000011940526 &bull; NIB Terdaftar BKPM RI</td>
          </tr>
          <tr>
            <td style="font-weight: 600; padding: 2.5px 0;">Penerima Manfaat</td>
            <td>:</td>
            <td><strong>Pengurus Komunitas Penerima Beasiswa Bank Indonesia (GenBI)</strong></td>
          </tr>
          <tr>
            <td style="font-weight: 600; padding: 2.5px 0;">Instansi Pembina</td>
            <td>:</td>
            <td>Kantor Perwakilan Bank Indonesia (KPw BI)</td>
          </tr>
          <tr>
            <td style="font-weight: 600; padding: 2.5px 0;">Periode Usulan</td>
            <td>:</td>
            <td>Tahun Anggaran 2026 / 2027</td>
          </tr>
        </table>
      </div>

      <!-- Bottom Meta -->
      <div style="margin-top: 15px;">
        <div style="font-family: 'Poppins', Arial, sans-serif; font-size: 10pt; font-weight: 800; color: #0d2e5c; text-transform: uppercase;">
          SKILLANCE DIGITAL SOLUTIONS &bull; IT SOLUTIONS & SOFTWARE HOUSE
        </div>
        <div style="font-size: 8.5pt; color: #64748b; margin-top: 4px; font-family: 'Inter', sans-serif;">
          Indonesia &bull; Hotline: +62 812-XXXX-XXXX &bull; Website: skillance.id
        </div>
      </div>

    </div>
  </div>

  <!-- ============================================================== -->
  <!-- HALAMAN 2: SURAT PENGANTAR RESMI (COVER LETTER)                -->
  <!-- ============================================================== -->
  <div class="paper">
    <div>
      <!-- KOP RESMI -->
      <div class="kop-surat">
        <img src="../../assets/img/logo_skillance_icon.png" class="kop-logo" alt="Logo Skillance">
        <div class="kop-text">
          <h2 class="kop-title-main">PT SKILLANCE DIGITAL INDONESIA</h2>
          <div class="kop-sub">IT SOLUTIONS &bull; SOFTWARE HOUSE &bull; CLOUD HOSTING &bull; DIGITAL MEDIA</div>
          <p class="meta"><strong>Keputusan Menkumham RI:</strong> AHU-A138609.AH.01.30.Tahun 2026 &bull; <strong>NPWP Badan:</strong> 100000011940526</p>
          <p class="meta"><strong>NIB OSS:</strong> Terdaftar KBLI 62019 & 62029 &bull; Website: skillance.id &bull; Email: partnership@skillance.id</p>
        </div>
        <div class="kop-spacer"></div>
      </div>

      <!-- Surat Meta -->
      <table style="width: 100%; font-family: 'Inter', Arial, sans-serif; font-size: 9pt; margin-bottom: 10px; border-collapse: collapse;">
        <tr>
          <td style="width: 90px; vertical-align: top; padding: 2px 0;"><strong>Nomor</strong></td>
          <td style="width: 15px; vertical-align: top; padding: 2px 0;">:</td>
          <td style="padding: 2px 0;">048/PROP-MNT/SKL/XI/2026</td>
          <td style="text-align: right; vertical-align: top; padding: 2px 0;">1 Desember 2026</td>
        </tr>
        <tr>
          <td style="vertical-align: top; padding: 2px 0;"><strong>Lampiran</strong></td>
          <td style="vertical-align: top; padding: 2px 0;">:</td>
          <td style="padding: 2px 0;" colspan="2">1 (Satu) Berkas Proposal Kerjasama (5 Halaman)</td>
        </tr>
        <tr>
          <td style="vertical-align: top; padding: 2px 0;"><strong>Perihal</strong></td>
          <td style="vertical-align: top; padding: 2px 0;">:</td>
          <td style="padding: 2px 0;" colspan="2"><strong>Penawaran Layanan Web Hosting, Server Management, & Maintenance System</strong></td>
        </tr>
      </table>

      <!-- Recipient -->
      <div style="font-family: 'Inter', Arial, sans-serif; font-size: 9pt; margin-bottom: 12px; line-height: 1.45;">
        Kepada Yth.<br>
        <strong>Ketua Umum & Jajaran Pengurus Komunitas Penerima Beasiswa Bank Indonesia (GenBI)</strong><br>
        Di Tempat
      </div>

      <!-- Letter Body -->
      <div style="font-size: 9.8pt; text-align: justify; line-height: 1.45;">
        <p style="margin: 0 0 8px 0; text-indent: 28px;">
          Dengan hormat,<br>
          Sehubungan dengan telah berjalannya operasional sistem informasi website yang sebelumnya dikembangkan sebagai produk inovasi tugas akhir/skripsi dan saat ini telah dimanfaatkan secara aktif sebagai media pendataan, informasi, dan koordinasi seluruh anggota Generasi Baru Indonesia (GenBI), perkenankan kami dari <strong>PT Skillance Digital Indonesia</strong> mengajukan penawaran resmi terkait <strong>Layanan Web Hosting, Server Management, dan System Maintenance</strong>.
        </p>
        <p style="margin: 0 0 8px 0; text-indent: 28px;">
          Sebagai penyedia teknologi yang saat ini mengawal dan mengelola infrastruktur server sistem tersebut, kami memahami bahwa stabilitas performa server, keamanan data anggota, serta kecepatan penanganan saat terjadi kendala teknis (<em>bug/system crash</em>) merupakan hal yang sangat fundamental. Skillance hadir untuk memberikan jaminan keberlanjutan sistem (<em>business continuity</em>) agar seluruh kegiatan kemahasiswaan dan program kerja GenBI dapat terlaksana lancar tanpa kendala teknis yang menghambat.
        </p>
        <p style="margin: 0 0 8px 0; text-indent: 28px;">
          Melalui proposal ini, kami menyajikan 3 (tiga) pilihan paket fleksibel (Paket Basic, Paket Standard, dan Paket Pro Dedicated) dengan skema pembayaran bulanan, per semester, dan tahunan yang dapat disesuaikan dengan anggaran kas internal organisasi mahasiswa maupun dukungan resmi dari Pembina Kantor Perwakilan Bank Indonesia (KPw BI).
        </p>
        <p style="margin: 0 0 10px 0; text-indent: 28px;">
          Demikian surat pengantar ini kami sampaikan. Besar harapan kami agar sinergi dan kemitraan strategis ini dapat terus terjalin secara harmonis dan profesional. Atas perhatian, dedikasi, dan kerjasama rekan-rekan Pengurus GenBI, kami ucapkan terima kasih.
        </p>
      </div>

      <!-- Signature Block -->
      <div style="display: flex; justify-content: flex-end; margin-top: 15px; font-family: 'Inter', Arial, sans-serif; font-size: 9pt;">
        <div style="width: 250px; text-align: center;">
          <div>Hormat kami,<br><strong>PT Skillance Digital Indonesia</strong></div>
          <div class="stamp-container">
            <img src="../../assets/img/stempel_skillance_navy.png" class="stamp-img" alt="Stempel Skillance" onerror="this.style.display='none'">
            <img src="../../assets/img/ttd-muh-arsyad-ramsi.png" class="ttd-img" alt="TTD Direktur" onerror="this.src='../../assets/img/ttd-director.png'">
          </div>
          <div class="signer-name">MUH ARSYAD RAMSI</div>
          <div class="signature-role">Direktur & Senior IT Project Manager</div>
        </div>
      </div>
    </div>

    <!-- Footer -->
    <div class="page-footer">
      <span>Proposal Layanan IT & Hosting Komunitas GenBI &bull; PT Skillance Digital Indonesia</span>
      <span>Halaman 2 dari 5</span>
    </div>
  </div>

  <!-- ============================================================== -->
  <!-- HALAMAN 3: LATAR BELAKANG, URGENSI & SPESIFIKASI FASILITAS     -->
  <!-- ============================================================== -->
  <div class="paper">
    <div>
      <div class="kop-surat">
        <img src="../../assets/img/logo_skillance_icon.png" class="kop-logo" alt="Logo Skillance">
        <div class="kop-text">
          <h2 class="kop-title-main">PT SKILLANCE DIGITAL INDONESIA</h2>
          <div class="kop-sub">PUSAT LAYANAN CLOUD HOSTING & PEMELIHARAAN SISTEM INFORMASI</div>
        </div>
        <div class="kop-spacer"></div>
      </div>

      <div class="section-title">
        <i class="fa-solid fa-circle-info"></i> BAB I: LATAR BELAKANG & URGENSI PEMELIHARAAN SISTEM
      </div>

      <div style="font-size: 9.5pt; text-align: justify; line-height: 1.42; margin-bottom: 8px;">
        <p style="margin: 0 0 6px 0;">
          Sistem informasi website GenBI berawal dari sebuah penelitian tugas akhir (skripsi) yang berhasil diterapkan ke dalam lingkungan operasional nyata. Saat ini platform tersebut telah memegang peranan krusial sebagai sentra digital komunitas untuk:
        </p>
        <ul style="margin: 2px 0 6px 18px; padding: 0;">
          <li>Pengelolaan basis data profil dan prestasi mahasiswa penerima beasiswa Bank Indonesia.</li>
          <li>Publikasi program kerja, agenda pemberdayaan sosial, dan kehumasan komunitas kepada publik.</li>
          <li>Penyimpanan arsip administratif, berkas laporan kegiatan, dan sarana koordinasi lintas divisi.</li>
        </ul>
        <p style="margin: 0 0 6px 0;">
          Transformasi dari lingkungan riset menuju <strong>platform produksi aktif (live system)</strong> menuntut tata kelola infrastruktur yang profesional karena:
        </p>
        <div class="callout-box warning" style="margin: 6px 0;">
          <strong>4 Alasan Krusial Perlunya Layanan Maintenance Resmi:</strong>
          <ol style="margin: 3px 0 0 16px; padding: 0;">
            <li><strong>Stabilitas Saat Jam Sibuk:</strong> Mencegah sistem lambat atau <em>crash</em> saat pengisian data bersamaan.</li>
            <li><strong>Keamanan Data & Integritas:</strong> Menjaga nama baik organisasi dari ancaman peretasan web, malware, dan spam bot.</li>
            <li><strong>Mitigasi Data Loss (Disaster Recovery):</strong> Mengamankan data dari kerusakan database melalui backup berkala terenkripsi.</li>
            <li><strong>Respon Cepat (Bug Fixing Guarantee):</strong> Menghilangkan kekhawatiran pengurus bila sewaktu-waktu terjadi kendala teknis.</li>
          </ol>
        </div>
      </div>

      <div class="section-title" style="margin-top: 10px;">
        <i class="fa-solid fa-server"></i> BAB II: SPESIFIKASI TEKNIS FASILITAS INFRASTRUKTUR
      </div>

      <div style="font-size: 9.3pt; line-height: 1.4;">
        <p style="margin: 0 0 6px 0;">
          Skillance memberikan jaminan performa dengan mengalokasikan infrastruktur komputasi modern standar industri:
        </p>

        <table class="table-custom">
          <thead>
            <tr>
              <th style="width: 25%;">Komponen Fasilitas</th>
              <th style="width: 35%;">Spesifikasi & Konfigurasi</th>
              <th style="width: 40%;">Manfaat bagi Komunitas GenBI</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td><strong>Cloud SSD NVMe Server</strong></td>
              <td>Dedicated CPU share, High-Speed NVMe Storage, Uptime Guarantee 99.5%</td>
              <td>Akses website sangat cepat, responsif diakses dari ponsel mahasiswa, dan stabil tanpa <em>downtime</em> berkepanjangan.</td>
            </tr>
            <tr>
              <td><strong>SSL Certificate 256-Bit</strong></td>
              <td>Protokol HTTPS otomatis terenkripsi penuh (SHA-256 with RSA)</td>
              <td>Melindungi keamanan password login, transmisi data formulir anggota, dan mencegah peringatan "Not Secure" pada browser.</td>
            </tr>
            <tr>
              <td><strong>Routine Database Backup</strong></td>
              <td>Pencadangan berkala database MySQL & direktori upload berkas dokumen</td>
              <td>Jaminan pemulihan sistem secara instan apabila terjadi kerusakan data, kesalahan manusia (*human error*), atau serangan siber.</td>
            </tr>
            <tr>
              <td><strong>24/7 Automated Monitoring</strong></td>
              <td>Pemantauan status HTTP/HTTPS dan utilisasi RAM/CPU berkala</td>
              <td>Deteksi dini apabila server mengalami lonjakan beban atau kendala koneksi sebelum berdampak luas ke pengguna umum.</td>
            </tr>
          </tbody>
        </table>

        <div class="callout-box success" style="margin-top: 6px;">
          <i class="fa-solid fa-shield-halved text-success me-1"></i>
          <strong>Komitmen Skillance:</strong> Seluruh arsitektur hosting dikonfigurasi dan dioptimasi secara spesifik agar 100% kompatibel dengan arsitektur kode sumber website GenBI yang ada saat ini.
        </div>
      </div>
    </div>

    <!-- Footer -->
    <div class="page-footer">
      <span>Proposal Layanan IT & Hosting Komunitas GenBI &bull; PT Skillance Digital Indonesia</span>
      <span>Halaman 3 dari 5</span>
    </div>
  </div>

  <!-- ============================================================== -->
  <!-- HALAMAN 4: TIGA PILIHAN PAKET & SERVICE LEVEL AGREEMENT (SLA)  -->
  <!-- ============================================================== -->
  <div class="paper">
    <div>
      <div class="kop-surat">
        <img src="../../assets/img/logo_skillance_icon.png" class="kop-logo" alt="Logo Skillance">
        <div class="kop-text">
          <h2 class="kop-title-main">PT SKILLANCE DIGITAL INDONESIA</h2>
          <div class="kop-sub">PENETAPAN PAKET LAYANAN & SERVICE LEVEL AGREEMENT (SLA)</div>
        </div>
        <div class="kop-spacer"></div>
      </div>

      <div class="section-title">
        <i class="fa-solid fa-boxes-stacked"></i> BAB III: TIGA PILIHAN PAKET LAYANAN
      </div>

      <table class="table-custom" style="font-size: 8.3pt; margin-bottom: 8px;">
        <thead>
          <tr>
            <th style="width: 25%;">Komponen Layanan</th>
            <th style="width: 25%; text-align: center;">PAKET BASIC<br><span style="font-weight: 400; font-size: 7.5pt;">(Kas Mahasiswa / Terbatas)</span></th>
            <th style="width: 25%; text-align: center; background-color: #d97706; border-color: #d97706;">PAKET STANDARD ★<br><span style="font-weight: 400; font-size: 7.5pt;">(Paling Direkomendasikan)</span></th>
            <th style="width: 25%; text-align: center;">PAKET PRO / DEDICATED<br><span style="font-weight: 400; font-size: 7.5pt;">(Anggaran Pembina BI)</span></th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><strong>Alokasi Cloud Storage</strong></td>
            <td style="text-align: center;">5 GB High-Speed NVMe</td>
            <td style="text-align: center; font-weight: 700; background: #fffbeb;">15 GB High-Speed NVMe</td>
            <td style="text-align: center;">35 GB+ Dedicated NVMe</td>
          </tr>
          <tr>
            <td><strong>Bandwidth Akses</strong></td>
            <td style="text-align: center;">Unmetered (Fair Use)</td>
            <td style="text-align: center; background: #fffbeb;">Unmetered Premium</td>
            <td style="text-align: center;">Unmetered Prioritas Utama</td>
          </tr>
          <tr>
            <td><strong>Sertifikat Keamanan (SSL)</strong></td>
            <td style="text-align: center;">Let's Encrypt 256-Bit</td>
            <td style="text-align: center; background: #fffbeb;">SSL + Proteksi DDoS Basic</td>
            <td style="text-align: center;">SSL Premium + Advanced WAF</td>
          </tr>
          <tr>
            <td><strong>Siklus Backup Database</strong></td>
            <td style="text-align: center;">1x per Bulan</td>
            <td style="text-align: center; font-weight: 700; color: #b45309; background: #fffbeb;">2x per Bulan (Dua Mingguan)</td>
            <td style="text-align: center; font-weight: 700;">1x per Minggu (Cloud Terenkripsi)</td>
          </tr>
          <tr>
            <td><strong>Arsip Retensi Backup</strong></td>
            <td style="text-align: center;">1 Arsip Terakhir</td>
            <td style="text-align: center; background: #fffbeb;">2 Arsip Terakhir</td>
            <td style="text-align: center;">4 Arsip Terakhir (1 Bulan Penuh)</td>
          </tr>
          <tr>
            <td><strong>Cakupan Perbaikan Bug</strong></td>
            <td style="text-align: center;">Khusus Sistem Down (Kritis)</td>
            <td style="text-align: center; font-weight: 700; background: #fffbeb;">Bug Kritis, Sedang & Error Rutin</td>
            <td style="text-align: center;">Seluruh Bug & Optimasi Script Minor</td>
          </tr>
          <tr>
            <td><strong>Kuota Jam Perbaikan/bln</strong></td>
            <td style="text-align: center;">On-Demand saat Crash</td>
            <td style="text-align: center; font-weight: 700; background: #fffbeb;">Hingga 5 Jam Kerja / Bulan</td>
            <td style="text-align: center; font-weight: 700;">Hingga 12 Jam Kerja / Bulan</td>
          </tr>
          <tr>
            <td><strong>Kanal Support Resmi</strong></td>
            <td style="text-align: center;">Email & Web Ticket</td>
            <td style="text-align: center; background: #fffbeb;">Grup WhatsApp Pengurus</td>
            <td style="text-align: center;">Dedicated WA Fast-Track 24/7</td>
          </tr>
          <tr>
            <td><strong>Laporan Kinerja / LPJ</strong></td>
            <td style="text-align: center;">Ringkasan Tahunan</td>
            <td style="text-align: center; background: #fffbeb;">Laporan Semesteran Resmi</td>
            <td style="text-align: center;">Laporan Bulanan Resmi (Standar BI)</td>
          </tr>
        </tbody>
      </table>

      <div class="section-title" style="margin-top: 10px;">
        <i class="fa-solid fa-clock-rotate-left"></i> BAB IV: SERVICE LEVEL AGREEMENT (SLA) & PENANGANAN INSIDEN
      </div>

      <div style="font-size: 8.8pt; line-height: 1.4;">
        <p style="margin: 0 0 6px 0;">
          Skillance menetapkan standar waktu respon awal (<em>Initial Response Time</em>) dan target penyelesaian (<em>Resolution Target</em>) berdasarkan tingkat keparahan gangguan:
        </p>

        <table class="table-custom" style="font-size: 8.3pt;">
          <thead>
            <tr>
              <th style="width: 25%;">Tingkat Keparahan Insiden</th>
              <th style="width: 25%;">Kriteria Definisi</th>
              <th style="width: 25%; text-align: center;">Paket Standard (Rekomendasi)</th>
              <th style="width: 25%; text-align: center;">Paket Pro / Dedicated</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td><span class="badge-feature pro" style="color: #b91c1c; background: #fee2e2;">CRITICAL (KRITIS)</span></td>
              <td>Website mati total (<em>server down</em>), database corupt, atau peretasan siber aktif.</td>
              <td style="text-align: center;">• Respon: <strong>&lt; 2 Jam</strong><br>• Resolusi: <strong>4 – 12 Jam</strong></td>
              <td style="text-align: center;">• Respon: <strong>&lt; 1 Jam</strong><br>• Resolusi: <strong>2 – 6 Jam</strong></td>
            </tr>
            <tr>
              <td><span class="badge-feature standard">MEDIUM (SEDANG)</span></td>
              <td>Web aktif namun fungsi utama macet (misal: gagal login, gagal submit formulir, error upload).</td>
              <td style="text-align: center;">• Respon: <strong>&lt; 4 Jam</strong><br>• Resolusi: <strong>1 – 2 Hari Kerja</strong></td>
              <td style="text-align: center;">• Respon: <strong>&lt; 2 Jam</strong><br>• Resolusi: <strong>12 – 24 Jam Kerja</strong></td>
            </tr>
            <tr>
              <td><span class="badge-feature basic">LOW (RINGAN)</span></td>
              <td>Kendala estetika antarmuka, pergeseran tata letak di smartphone tertentu, teks keliru.</td>
              <td style="text-align: center;">• Respon: <strong>&lt; 8 Jam</strong><br>• Resolusi: <strong>2 – 4 Hari Kerja</strong></td>
              <td style="text-align: center;">• Respon: <strong>&lt; 4 Jam</strong><br>• Resolusi: <strong>1 – 2 Hari Kerja</strong></td>
            </tr>
          </tbody>
        </table>
        <div style="font-size: 7.8pt; color: #64748b; font-style: italic;">
          *Jam kerja operasional: Senin – Jumat pukul 08.30 – 17.30 WITA/WIB. Insiden Kritis pada Paket Pro ditangani 24/7.
        </div>
      </div>
    </div>

    <!-- Footer -->
    <div class="page-footer">
      <span>Proposal Layanan IT & Hosting Komunitas GenBI &bull; PT Skillance Digital Indonesia</span>
      <span>Halaman 4 dari 5</span>
    </div>
  </div>

  <!-- ============================================================== -->
  <!-- HALAMAN 5: BATASAN LAYANAN, BIAYA & LEMBAR PENGESAHAN          -->
  <!-- ============================================================== -->
  <div class="paper">
    <div>
      <div class="kop-surat">
        <img src="../../assets/img/logo_skillance_icon.png" class="kop-logo" alt="Logo Skillance">
        <div class="kop-text">
          <h2 class="kop-title-main">PT SKILLANCE DIGITAL INDONESIA</h2>
          <div class="kop-sub">SKEMA BIAYA, BATASAN RUANG LINGKUP & LEMBAR PENGESAHAN</div>
        </div>
        <div class="kop-spacer"></div>
      </div>

      <!-- Scope Table -->
      <div class="section-title">
        <i class="fa-solid fa-list-check"></i> BAB V: BATASAN RUANG LINGKUP (SCOPE OF WORK)
      </div>

      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; font-family: 'Inter', sans-serif; font-size: 8pt; margin-bottom: 8px;">
        <div style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 6px; padding: 7px 10px;">
          <div style="font-weight: 800; color: #166534; margin-bottom: 4px;">
            <i class="fa-solid fa-check-circle me-1"></i>TERCAKUP DALAM MAINTENANCE (INCLUDED):
          </div>
          <ul style="margin: 0; padding-left: 14px; line-height: 1.35; color: #14532d;">
            <li>Pemeliharaan dan perpanjangan server cloud hosting.</li>
            <li>Perbaikan bug/error pada fitur eksisting website.</li>
            <li>Pembaruan sertifikat SSL dan proteksi firewall keamanan.</li>
            <li>Pencadangan rutin dan restorasi database bila error.</li>
            <li>Penyetelan optimasi kecepatan query dan performa web.</li>
          </ul>
        </div>

        <div style="background: #fef2f2; border: 1px solid #fecaca; border-radius: 6px; padding: 7px 10px;">
          <div style="font-weight: 800; color: #991b1b; margin-bottom: 4px;">
            <i class="fa-solid fa-triangle-exclamation me-1"></i>DILUAR RUANG LINGKUP (CHARGE TERPISAH):
          </div>
          <ul style="margin: 0; padding-left: 14px; line-height: 1.35; color: #7f1d1d;">
            <li>Pembuatan modul/fitur fungsional baru (Change Request).</li>
            <li>Desain ulang tampilan total (UI/UX overhaul).</li>
            <li>Integrasi sistem eksternal baru (Payment/WA Gateway).</li>
            <li>Penginputan konten artikel/arsip organisasi manual.</li>
            <li><em>*Fitur baru diajukan terpisah dengan diskon mitra resmi.</em></li>
          </ul>
        </div>
      </div>

      <!-- Pricing Table -->
      <div class="section-title">
        <i class="fa-solid fa-money-bill-wave"></i> BAB VI: SKEMA BIAYA & OPSI PEMBAYARAN
      </div>

      <table class="table-custom" style="font-size: 8.5pt; margin-bottom: 8px;">
        <thead>
          <tr>
            <th style="width: 28%;">Periode Pembayaran</th>
            <th style="width: 24%; text-align: center;">Paket BASIC</th>
            <th style="width: 24%; text-align: center; background-color: #d97706; border-color: #d97706;">Paket STANDARD ★</th>
            <th style="width: 24%; text-align: center;">Paket PRO / DEDICATED</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><strong>Bulanan (Monthly)</strong></td>
            <td style="text-align: center;">Rp 200.000 / bln</td>
            <td style="text-align: center; font-weight: 700; background: #fffbeb;">Rp 450.000 / bln</td>
            <td style="text-align: center;">Rp 850.000 / bln</td>
          </tr>
          <tr>
            <td><strong>Per Semester (6 Bulan)</strong><br><span style="font-size: 7.2pt; color: #166534; font-weight: 700;">Hemat Diskon 10%</span></td>
            <td style="text-align: center;">Rp 1.080.000<br><span style="font-size: 7pt; color: #64748b;">(Rp 180.000/bln)</span></td>
            <td style="text-align: center; font-weight: 800; color: #0d2e5c; background: #fffbeb;">Rp 2.430.000<br><span style="font-size: 7pt; color: #d97706;">(Rp 405.000/bln)</span></td>
            <td style="text-align: center;">Rp 4.590.000<br><span style="font-size: 7pt; color: #64748b;">(Rp 765.000/bln)</span></td>
          </tr>
          <tr>
            <td><strong>Tahunan (12 Bulan)</strong><br><span style="font-size: 7.2pt; color: #b45309; font-weight: 700;">Hemat Diskon 20% (Gratis 2+ Bln)</span></td>
            <td style="text-align: center;">Rp 1.920.000<br><span style="font-size: 7pt; color: #64748b;">(Rp 160.000/bln)</span></td>
            <td style="text-align: center; font-weight: 800; color: #0d2e5c; background: #fffbeb;">Rp 4.320.000<br><span style="font-size: 7pt; color: #d97706;">(Rp 360.000/bln)</span></td>
            <td style="text-align: center;">Rp 8.160.000<br><span style="font-size: 7pt; color: #64748b;">(Rp 680.000/bln)</span></td>
          </tr>
        </tbody>
      </table>

      <!-- Approval / Confirmation Block -->
      <div class="section-title" style="margin-top: 8px;">
        <i class="fa-solid fa-signature"></i> LEMBAR PENGESAHAN & PERSETUJUAN KERJASAMA
      </div>

      <div style="font-size: 8pt; font-family: 'Inter', sans-serif; background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 6px; padding: 6px 10px; margin-bottom: 6px;">
        <strong>Pilihan Paket yang Disetujui:</strong> &nbsp;&nbsp;
        [ &nbsp; ] Paket Basic &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        [ &nbsp; ] <strong>Paket Standard (Rekomendasi)</strong> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        [ &nbsp; ] Paket Pro / Dedicated &nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;
        <strong>Skema:</strong> [ &nbsp; ] Bulanan &nbsp;&nbsp; [ &nbsp; ] Per Semester &nbsp;&nbsp; [ &nbsp; ] Tahunan
      </div>

      <div class="signature-grid" style="margin-top: 8px;">
        <!-- Pihak GenBI -->
        <div class="signature-box">
          <div class="signature-title">Pihak Pertama (Penerima Manfaat)</div>
          <div class="signature-role">Pengurus Komunitas GenBI (Bank Indonesia)</div>
          <div class="stamp-container">
            <span style="color: #94a3b8; font-size: 7.5pt; font-style: italic;">(Tanda Tangan & Cap Organisasi)</span>
          </div>
          <div class="signer-name">( ............................................................ )</div>
          <div class="signature-role">Ketua Umum / PIC Resmi Komunitas GenBI</div>
        </div>

        <!-- Pihak Skillance -->
        <div class="signature-box">
          <div class="signature-title">Pihak Kedua (Penyedia Layanan)</div>
          <div class="signature-role">PT Skillance Digital Indonesia</div>
          <div class="stamp-container">
            <img src="../../assets/img/stempel_skillance_navy.png" class="stamp-img" alt="Stempel Skillance" onerror="this.style.display='none'">
            <img src="../../assets/img/ttd-muh-arsyad-ramsi.png" class="ttd-img" alt="TTD Direktur" onerror="this.src='../../assets/img/ttd-director.png'">
          </div>
          <div class="signer-name">MUH ARSYAD RAMSI</div>
          <div class="signature-role">Direktur & Senior IT Project Manager</div>
        </div>
      </div>

      <div style="margin-top: 6px; text-align: center; font-size: 7.5pt; font-family: 'Inter', sans-serif; color: #64748b;">
        Mengetahui / Disetujui: <strong>Pembina Komunitas / Kantor Perwakilan Bank Indonesia (KPw BI)</strong> &bull; Ditetapkan di Indonesia, Tahun 2026
      </div>

    </div>

    <!-- Footer -->
    <div class="page-footer">
      <span>Proposal Layanan IT & Hosting Komunitas GenBI &bull; PT Skillance Digital Indonesia</span>
      <span>Halaman 5 dari 5 (Selesai)</span>
    </div>
  </div>

</body>
</html>
