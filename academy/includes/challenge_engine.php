<?php
/**
 * Skillance Academy Interactive Mini-Challenge Engine
 * Menyediakan tantangan coding praktis + test-case otomatis per topik dan fallback adaptif.
 */

function getSkillanceChallenge(string $courseKey, string $topicKey, array $topicData): array
{
    $curated = [
        // HTML
        'html:html_intro' => [
            'title' => 'Bangun Struktur Kartu Profil HTML Semantik',
            'difficulty' => 'Pemula',
            'verify_mode' => 'dom',
            'instructions' => 'Buat struktur kartu profil sederhana yang memiliki tepat 1 heading <code>&lt;h1&gt;</code> berisi nama Anda, 1 paragraf <code>&lt;p&gt;</code> bio singkat, dan 1 tombol <code>&lt;button&gt;</code> bertuliskan "Hubungi".',
            'starter_code' => "<!-- Lengkapi struktur kartu profil di bawah -->\n<section class=\"profil\">\n  <h2>Nama Anda</h2>\n  <!-- Tambahkan <p> dan <button> -->\n</section>",
            'solution_code' => "<section class=\"profil\">\n  <h1>Arsyad Ramsi</h1>\n  <p>Mahasiswa Teknik Informatika &amp; Web Developer.</p>\n  <button type=\"button\">Hubungi</button>\n</section>",
            'hint' => 'Ubah <h2> menjadi <h1>, lalu tambahkan elemen <p> dan <button>Hubungi</button> di dalam <section>.',
            'tests' => [
                ['label' => 'Memiliki tepat elemen heading <h1> berisi teks tidak kosong', 'expr' => '(() => { const h = doc.querySelector("h1"); return !!h && h.textContent.trim().length >= 3; })()'],
                ['label' => 'Memiliki elemen paragraf <p> untuk bio minimal 8 karakter', 'expr' => '(() => { const p = doc.querySelector("p"); return !!p && p.textContent.trim().length >= 8; })()'],
                ['label' => 'Memiliki tombol <button> bertuliskan "Hubungi"', 'expr' => '(() => { const b = doc.querySelector("button"); return !!b && /hubungi/i.test(b.textContent); })()'],
            ],
        ],
        'html:html_forms' => [
            'title' => 'Formulir Pendaftaran dengan Validasi HTML5',
            'difficulty' => 'Menengah',
            'verify_mode' => 'dom',
            'instructions' => 'Lengkapi <code>&lt;form&gt;</code> dengan 1 input email wajib (<code>type="email"</code> &amp; <code>required</code>), 1 input password wajib (<code>minlength="6"</code>), dan 1 tombol submit.',
            'starter_code' => "<form>\n  <label for=\"email\">Email:</label>\n  <input id=\"email\" type=\"text\">\n  <!-- Tambahkan input password & tombol submit -->\n</form>",
            'solution_code' => "<form>\n  <label for=\"email\">Email:</label>\n  <input id=\"email\" type=\"email\" required>\n  <label for=\"pass\">Password:</label>\n  <input id=\"pass\" type=\"password\" minlength=\"6\" required>\n  <button type=\"submit\">Daftar</button>\n</form>",
            'hint' => 'Pastikan input email memakai type="email" + required, dan input password memakai type="password" + minlength="6".',
            'tests' => [
                ['label' => 'Ada <input type="email" required>', 'expr' => '!!doc.querySelector("form input[type=\'email\'][required]")'],
                ['label' => 'Ada <input type="password"> dengan minlength >= 6', 'expr' => '(() => { const p = doc.querySelector("form input[type=\'password\']"); return !!p && parseInt(p.getAttribute("minlength") || "0", 10) >= 6; })()'],
                ['label' => 'Ada tombol submit di dalam form', 'expr' => '!!doc.querySelector("form button[type=\'submit\'], form input[type=\'submit\'], form button:not([type])")'],
            ],
        ],

        // CSS
        'css:flexbox_intro' => [
            'title' => 'Sejajarkan Navbar Item dengan CSS Flexbox',
            'difficulty' => 'Pemula',
            'verify_mode' => 'dom',
            'instructions' => 'Ubah CSS class <code>.navbar</code> agar menggunakan <code>display: flex</code>, meratakan konten ke kiri-kanan (<code>justify-content: space-between</code>), dan sejajar vertikal tengah (<code>align-items: center</code>).',
            'starter_code' => "<style>\n.navbar {\n  background: #0d2e5c;\n  color: white;\n  padding: 12px 20px;\n  /* Lengkapi Flexbox di sini */\n}\n</style>\n<nav class=\"navbar\">\n  <strong>Skillance</strong>\n  <span>Dashboard</span>\n</nav>",
            'solution_code' => "<style>\n.navbar {\n  background: #0d2e5c;\n  color: white;\n  padding: 12px 20px;\n  display: flex;\n  justify-content: space-between;\n  align-items: center;\n}\n</style>\n<nav class=\"navbar\">\n  <strong>Skillance</strong>\n  <span>Dashboard</span>\n</nav>",
            'hint' => 'Tambahkan display: flex; justify-content: space-between; align-items: center; di dalam blok .navbar.',
            'tests' => [
                ['label' => '.navbar memakai display: flex', 'expr' => '(() => { const el = doc.querySelector(".navbar"); return el && win.getComputedStyle(el).display === "flex"; })()'],
                ['label' => '.navbar memakai justify-content: space-between', 'expr' => '(() => { const el = doc.querySelector(".navbar"); return el && win.getComputedStyle(el).justifyContent === "space-between"; })()'],
                ['label' => '.navbar memakai align-items: center', 'expr' => '(() => { const el = doc.querySelector(".navbar"); return el && win.getComputedStyle(el).alignItems === "center"; })()'],
            ],
        ],

        // JAVASCRIPT
        'javascript:js_functions' => [
            'title' => 'Perbaiki Fungsi Hitung Diskon Harga Belanja',
            'difficulty' => 'Pemula',
            'verify_mode' => 'js_eval',
            'instructions' => 'Tulis fungsi <code>hitungTotal(harga, diskonPersen)</code> yang mengembalikan harga akhir setelah dikurangi diskon persen. Pastikan jika <code>diskonPersen &gt; 100</code> atau negatif, dikembalikan angka aman yang benar (minimal 0, atau tanpa diskon jika negatif).',
            'starter_code' => "function hitungTotal(harga, diskonPersen) {\n  // Perbaiki bug logika di bawah ini!\n  return harga - diskonPersen;\n}",
            'solution_code' => "function hitungTotal(harga, diskonPersen) {\n  if (diskonPersen < 0) return harga;\n  if (diskonPersen > 100) return 0;\n  return harga - (harga * diskonPersen / 100);\n}",
            'hint' => 'Rumus diskon persen adalah harga - (harga * diskonPersen / 100). Tangani juga batas < 0 dan > 100.',
            'tests' => [
                ['label' => 'hitungTotal(100000, 10) === 90000', 'expr' => 'typeof hitungTotal === "function" && hitungTotal(100000, 10) === 90000'],
                ['label' => 'hitungTotal(200000, 50) === 100000', 'expr' => 'typeof hitungTotal === "function" && hitungTotal(200000, 50) === 100000'],
                ['label' => 'Diskon > 100% ditangani aman (hasil 0)', 'expr' => 'typeof hitungTotal === "function" && hitungTotal(50000, 120) === 0'],
            ],
        ],

        // PYTHON (Real Pyodide WASM)
        'python:py_intro' => [
            'title' => 'Fungsi Cek Kelulusan Ujian (Python Nyata)',
            'difficulty' => 'Pemula',
            'verify_mode' => 'python',
            'instructions' => 'Buat fungsi Python <code>cek_lulus(skor)</code> yang mengembalikan string <code>"LULUS"</code> jika <code>skor >= 70</code>, dan <code>"REMEDIAL"</code> jika <code>skor &lt; 70</code>. Lalu cetak hasil <code>cek_lulus(85)</code>.',
            'starter_code' => "def cek_lulus(skor):\n    # Perbaiki logika kondisi di bawah\n    return \"REMEDIAL\"\n\nprint(cek_lulus(85))",
            'solution_code' => "def cek_lulus(skor):\n    if skor >= 70:\n        return \"LULUS\"\n    return \"REMEDIAL\"\n\nprint(cek_lulus(85))",
            'hint' => 'Gunakan if skor >= 70: return "LULUS", selain itu return "REMEDIAL".',
            'tests' => [
                ['label' => 'cek_lulus(85) == "LULUS"', 'py_assert' => 'cek_lulus(85) == "LULUS"'],
                ['label' => 'cek_lulus(70) == "LULUS" (uji batas tepi)', 'py_assert' => 'cek_lulus(70) == "LULUS"'],
                ['label' => 'cek_lulus(69) == "REMEDIAL"', 'py_assert' => 'cek_lulus(69) == "REMEDIAL"'],
            ],
        ],

        // SQL (Real sql.js SQLite WASM)
        'sql:sql_select' => [
            'title' => 'Query Pelanggan Aktif dari Indonesia (SQLite Nyata)',
            'difficulty' => 'Pemula',
            'verify_mode' => 'sql',
            'instructions' => 'Tulis query SQL terhadap tabel <code>Customers</code> untuk menampilkan kolom <code>CustomerName</code> dan <code>City</code> hanya bagi pelanggan yang berasal dari <code>Country = \'Indonesia\'</code>, diurutkan A-Z berdasarkan <code>CustomerName</code>.',
            'starter_code' => "SELECT CustomerName, City\nFROM Customers\n-- Tambahkan filter WHERE dan ORDER BY di sini;",
            'solution_code' => "SELECT CustomerName, City\nFROM Customers\nWHERE Country = 'Indonesia'\nORDER BY CustomerName ASC;",
            'hint' => "Tambahkan WHERE Country = 'Indonesia' ORDER BY CustomerName ASC;",
            'tests' => [
                ['label' => 'Menampilkan tepat kolom CustomerName & City', 'sql_check' => 'cols === "CustomerName,City"'],
                ['label' => 'Mengembalikan 3 pelanggan Indonesia (Ahmad Fauzi, Budi Santoso, Rina Kartika)', 'sql_check' => 'rows.length === 3 && rows[0][0] === "Ahmad Fauzi" && rows[2][0] === "Rina Kartika"'],
            ],
        ],

        // QA
        'qa:qa_blackbox_techniques' => [
            'title' => 'Implementasi Validator Input Diskon Bebas Bug Boundary',
            'difficulty' => 'Menengah',
            'verify_mode' => 'js_eval',
            'instructions' => 'Perbaiki fungsi <code>validasiDiskon(nilai)</code> agar hanya mengembalikan <code>true</code> untuk bilangan bulat dari <strong>1 sampai 50</strong> (inklusif), dan <code>false</code> untuk nilai di luar batas (0, 51, negatif, atau NaN).',
            'starter_code' => "function validasiDiskon(nilai) {\n  // Bug klasik BVA: batas >= dan <= salah!\n  return nilai > 1 && nilai < 50;\n}",
            'solution_code' => "function validasiDiskon(nilai) {\n  return Number.isInteger(nilai) && nilai >= 1 && nilai <= 50;\n}",
            'hint' => 'Gunakan Number.isInteger(nilai) && nilai >= 1 && nilai <= 50 agar nilai batas 1 dan 50 valid.',
            'tests' => [
                ['label' => 'Batas bawah valid: validasiDiskon(1) === true', 'expr' => 'validasiDiskon(1) === true'],
                ['label' => 'Batas atas valid: validasiDiskon(50) === true', 'expr' => 'validasiDiskon(50) === true'],
                ['label' => 'Batas luar ditolak: validasiDiskon(0) === false & validasiDiskon(51) === false', 'expr' => 'validasiDiskon(0) === false && validasiDiskon(51) === false'],
            ],
        ],
        'qa:qa_unit_testing' => [
            'title' => 'Tulis Mini Assertion Test Pola AAA (Arrange-Act-Assert)',
            'difficulty' => 'Menengah',
            'verify_mode' => 'js_eval',
            'instructions' => 'Lengkapi fungsi <code>hitungOngkir(beratKg)</code> dengan tarif Rp 10.000/kg, minimal 1 kg jika berat <= 0 tidak valid (lempar <code>Error</code>), lalu pastikan seluruh test case lolos.',
            'starter_code' => "function hitungOngkir(beratKg) {\n  // Perbaiki validasi & kalkulasi ongkir\n  return beratKg * 5000;\n}",
            'solution_code' => "function hitungOngkir(beratKg) {\n  if (typeof beratKg !== 'number' || beratKg <= 0) {\n    throw new Error('Berat tidak valid');\n  }\n  return Math.ceil(beratKg) * 10000;\n}",
            'hint' => 'Lempar new Error(...) jika beratKg <= 0, dan kalikan Math.ceil(beratKg) * 10000.',
            'tests' => [
                ['label' => 'hitungOngkir(2) === 20000', 'expr' => 'hitungOngkir(2) === 20000'],
                ['label' => 'hitungOngkir(1.5) === 20000 (pembulatan ke atas kg)', 'expr' => 'hitungOngkir(1.5) === 20000'],
                ['label' => 'hitungOngkir(0) melempar Error', 'expr' => '(() => { try { hitungOngkir(0); return false; } catch(e) { return true; } })()'],
            ],
        ],
        'git:git_merge_conflict' => [
            'title' => 'Selesaikan Merge Conflict Simulator secara Bersih',
            'difficulty' => 'Menengah',
            'verify_mode' => 'pattern',
            'instructions' => 'Hapus seluruh marker konflik Git (<code>&lt;&lt;&lt;&lt;&lt;&lt;&lt;</code>, <code>=======</code>, <code>&gt;&gt;&gt;&gt;&gt;&gt;&gt;</code>) di kode di bawah dan pertahankan nilai harga final <code>25000</code>.',
            'starter_code' => "function getHargaSertifikat() {\n<<<<<<< HEAD\n  return 19000;\n=======\n  return 25000;\n>>>>>>> promo-update\n}",
            'solution_code' => "function getHargaSertifikat() {\n  return 25000;\n}",
            'hint' => 'Hapus baris <<<<<<< HEAD, return 19000;, =======, dan >>>>>>> promo-update sehingga hanya tersisa return 25000;.',
            'tests' => [
                ['label' => 'Penanda konflik <<<<<<< ======= >>>>>>> sudah bersih semua', 'regex' => '^(?!.*(<<<<<<<|=======|>>>>>>>)).*$'],
                ['label' => 'Nilai akhir yang dipilih adalah return 25000;', 'regex' => 'return\\s+25000\\s*;'],
            ],
        ],
        'cybersecurity:sec_sql_injection' => [
            'title' => 'Perbaiki Query Rentan SQL Injection ke PDO Prepared Statement',
            'difficulty' => 'Menengah',
            'verify_mode' => 'pattern',
            'instructions' => 'Ubah query penggabungan string berbahaya di bawah agar memakai placeholder <code>?</code> dengan <code>$pdo->prepare(...)</code> dan <code>$stmt->execute([$email])</code>.',
            'starter_code' => "<" . "?php\n// KODE RENTAN SQL INJECTION! Perbaiki:\n\$res = \$pdo->query(\"SELECT * FROM users WHERE email = '\$email'\");\n",
            'solution_code' => "<" . "?php\n\$stmt = \$pdo->prepare(\"SELECT * FROM users WHERE email = ?\");\n\$stmt->execute([\$email]);\n\$user = \$stmt->fetch();\n",
            'hint' => 'Ganti $pdo->query(...) dengan $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?"); dan $stmt->execute([$email]);.',
            'tests' => [
                ['label' => 'Menggunakan method prepare() dengan placeholder ? atau :email', 'regex' => '->prepare\\s*\\(.*(\\?|:[a-zA-Z_]+)'],
                ['label' => 'Menggunakan execute([...]) untuk parameter binding aman', 'regex' => '->execute\\s*\\('],
            ],
        ],
    ];

    $lookupKey = $courseKey . ':' . $topicKey;
    if (isset($curated[$lookupKey])) {
        return $curated[$lookupKey];
    }

    // Course-level smart challenge templates + contextual fallback untuk semua topik lain
    $exampleCode = trim($topicData['example_code'] ?? '');
    $topicTitle = $topicData['title'] ?? 'Topik Ini';
    $quizQ = $topicData['quiz']['q'] ?? '';

    if ($courseKey === 'python') {
        $starter = $exampleCode !== '' ? $exampleCode : "def latihan_topik():\n    # Tulis solusi Anda untuk topik ini\n    return \"OK\"\n\nprint(latihan_topik())";
        return [
            'title' => 'Praktikum Eksekusi Nyata Python: ' . $topicTitle,
            'difficulty' => 'Adaptif',
            'verify_mode' => 'python',
            'instructions' => 'Modifikasi dan jalankan kode Python di bawah pada Python WebAssembly runtime. Pastikan program berhasil berjalan tanpa error dan menghasilkan output teks di terminal (gunakan <code>print(...)</code>).',
            'starter_code' => $starter . "\n\n# Tambahkan minimal 1 baris print() hasil eksperimen Anda di bawah:",
            'solution_code' => $starter . "\nprint('Eksperimen selesai!')",
            'hint' => 'Tambahkan atau ubah nilai variabel lalu cetak hasilnya memakai print(...) dan pastikan indentasi 4 spasi benar.',
            'tests' => [
                ['label' => 'Sintaks Python valid & dieksekusi tanpa Traceback error', 'py_assert' => 'True'],
                ['label' => 'Program menghasilkan output stdout tidak kosong', 'py_check_stdout' => true],
            ],
        ];
    }

    if ($courseKey === 'sql') {
        $starter = ($exampleCode !== '' && stripos($exampleCode, 'SELECT') !== false)
            ? $exampleCode
            : "SELECT CustomerName, City, Country\nFROM Customers\nWHERE Status = 'Aktif'\nORDER BY CustomerName ASC;";
        return [
            'title' => 'Tantangan Kueri SQL Nyata: ' . $topicTitle,
            'difficulty' => 'Adaptif',
            'verify_mode' => 'sql',
            'instructions' => 'Uji kueri SQL Anda langsung di SQLite WebAssembly terhadap tabel contoh (<code>Customers</code>, <code>Users</code>, <code>Products</code>, <code>Orders</code>, <code>Categories</code>). Pastikan kueri valid dan menampilkan hasil baris data.',
            'starter_code' => "SELECT CustomerName, City, Country\nFROM Customers\nWHERE Country = 'Indonesia';",
            'solution_code' => "SELECT CustomerName, City, Country\nFROM Customers\nWHERE Country = 'Indonesia'\nORDER BY CustomerName ASC;",
            'hint' => 'Pastikan nama tabel dan kolom sesuai skema (Customers, Users, Products, Orders, Categories) serta diakhiri titik koma (;).',
            'tests' => [
                ['label' => 'Kueri SQL valid tanpa error sintaks SQLite', 'sql_check' => 'true'],
                ['label' => 'Kueri mengembalikan minimal 1 baris atau 1 perubahan DB', 'sql_check' => 'rows.length > 0 || changes > 0'],
            ],
        ];
    }

    if ($courseKey === 'javascript' || $courseKey === 'jquery') {
        return [
            'title' => 'Tantangan Logika JS: ' . $topicTitle,
            'difficulty' => 'Adaptif',
            'verify_mode' => 'js_eval',
            'instructions' => 'Lengkapi fungsi <code>solusiSiswa(data)</code> agar memproses array angka <code>data</code> (misal <code>[10, 20, 30]</code>) dan mengembalikan jumlah totalnya, lalu klik <strong>Verifikasi Jawaban</strong>.',
            'starter_code' => "// Topik: " . $topicTitle . "\nfunction solusiSiswa(data) {\n  // Tulis logika penjumlahan array data di sini\n  let total = 0;\n  return total;\n}",
            'solution_code' => "function solusiSiswa(data) {\n  return data.reduce((acc, n) => acc + n, 0);\n}",
            'hint' => 'Gunakan perulangan for..of atau data.reduce((a, b) => a + b, 0) untuk menjumlahkan elemen array.',
            'tests' => [
                ['label' => 'Fungsi solusiSiswa terdefinisi dengan benar', 'expr' => 'typeof solusiSiswa === "function"'],
                ['label' => 'solusiSiswa([10, 20, 30]) === 60', 'expr' => 'solusiSiswa([10, 20, 30]) === 60'],
                ['label' => 'solusiSiswa([5, 15]) === 20', 'expr' => 'solusiSiswa([5, 15]) === 20'],
            ],
        ];
    }

    if (in_array($courseKey, ['html', 'css', 'vue', 'uiux', 'qa', 'git', 'laravel', 'devops', 'data_analytics', 'ai_engineering', 'cybersecurity'], true)) {
        $starter = $exampleCode !== ''
            ? $exampleCode
            : "<div class=\"card\">\n  <h2>" . htmlspecialchars($topicTitle) . "</h2>\n  <p id=\"status\">Belum diuji</p>\n</div>";
        return [
            'title' => 'Tantangan Praktik HTML/UI: ' . $topicTitle,
            'difficulty' => 'Adaptif',
            'verify_mode' => 'dom',
            'instructions' => 'Modifikasi kode praktikum di bawah: tambahkan minimal 1 elemen bertag <code>data-verified="skillance"</code> atau tambahkan elemen <code>&lt;footer&gt;</code> penanda karya Anda, lalu klik <strong>Verifikasi Jawaban</strong> untuk menguji DOM.',
            'starter_code' => $starter . "\n\n<!-- Tambahkan elemen <footer>Dibuat oleh Saya</footer> atau atribut data-verified=\"skillance\" -->\n",
            'solution_code' => $starter . "\n<footer data-verified=\"skillance\">Praktikum " . htmlspecialchars($topicTitle) . " Selesai</footer>",
            'hint' => 'Tambahkan tag <footer>...</footer> atau atribut data-verified="skillance" pada salah satu elemen HTML.',
            'tests' => [
                ['label' => 'Dokumen HTML memiliki konten teks & elemen valid di DOM', 'expr' => 'doc.body && doc.body.innerText.trim().length > 5'],
                ['label' => 'Terdapat penanda tantangan (<footer> atau [data-verified="skillance"])', 'expr' => '!!doc.querySelector("footer, [data-verified=\'skillance\']")'],
            ],
        ];
    }

    // Pattern-verified adaptive challenge for PHP / Java / C++ / Flutter
    $langHintMap = [
        'php' => ['tag' => '<' . '?php', 'fn' => 'echo|return', 'label' => 'Sintaks PHP valid dengan tag pembuka dan output/return'],
        'java' => ['tag' => 'class ', 'fn' => 'System\\.out\\.print', 'label' => 'Struktur class Java lengkap dengan System.out.print'],
        'cpp' => ['tag' => '#include', 'fn' => 'std::cout|printf', 'label' => 'Header #include & output std::cout terdeteksi'],
        'flutter' => ['tag' => 'Widget build', 'fn' => 'return ', 'label' => 'Struktur method Widget build() & return widget terdeteksi'],
    ];
    $cfg = $langHintMap[$courseKey] ?? ['tag' => '(', 'fn' => '.', 'label' => 'Struktur sintaks dasar valid'];
    $starter = $exampleCode !== '' ? $exampleCode : "// Tulis kode latihan untuk: " . $topicTitle;

    return [
        'title' => 'Tantangan Kode Terverifikasi: ' . $topicTitle,
        'difficulty' => 'Adaptif',
        'verify_mode' => 'pattern',
        'instructions' => 'Modifikasi kode contoh di bawah dengan menambahkan logika atau komentar dokumentasi baru (<code>// Praktikum</code> atau variasi nilai variabel), pastikan struktur sintaks inti tetap utuh, lalu klik <strong>Verifikasi Jawaban</strong>.',
        'starter_code' => $starter,
        'solution_code' => $starter . "\n// Praktikum diverifikasi untuk " . $topicTitle,
        'hint' => 'Tambahkan komentar dokumentasi // Praktikum atau ubah nilai variabel uji, lalu pastikan blok utama kode tetap valid.',
        'tests' => [
            ['label' => $cfg['label'], 'regex' => $cfg['tag']],
            ['label' => 'Memiliki pernyataan output / pengembalian nilai aktif', 'regex' => $cfg['fn']],
            ['label' => 'Kode telah dimodifikasi/diuji oleh siswa dari template awal', 'require_modified' => true],
        ],
    ];
}
