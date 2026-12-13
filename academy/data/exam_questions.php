<?php
/**
 * Skillance Academy Official Exam Question Banks (Expanded & Randomized Pool)
 * - Setiap course track (19 kursus) memiliki bank >= 30 soal unik dan diambil acak 15 soal per sesi ujian.
 * - Setiap career track (4 jalur) memiliki bank >= 40 soal unik dan diambil acak 25 soal per sesi ujian.
 */

return json_decode(<<<'JSON_EXAM_DATA'
{
    "html": {
        "title": "Sertifikat Kompetensi HTML5 & Modern Semantic Web",
        "code": "HTML",
        "course_id": "html",
        "type": "course",
        "price": 0,
        "original_price": 49000,
        "is_free": true,
        "duration_minutes": 15,
        "passing_score": 70,
        "competencies": "HTML5 Semantic Elements, Document Object Structure, Web Forms & Validation, Accessibility (a11y) & ARIA, SEO & Meta Viewport, Audio & Video Elements",
        "questions": [
            {
                "q": "Elemen HTML5 semantik manakah yang paling tepat digunakan untuk membungkus blok navigasi utama situs web?",
                "options": [
                    "<menu>",
                    "<nav>",
                    "<header>",
                    "<section>"
                ],
                "ans": 1,
                "exp": "<nav> dirancang khusus untuk menandai kelompok tautan navigasi utama pada halaman web."
            },
            {
                "q": "Apa perbedaan utama antara atribut `defer` dan `async` pada tag <script src=\"...\">?",
                "options": [
                    "defer mengunduh skrip secara asinkron tetapi menunda eksekusi sampai parsing HTML selesai secara urut, sedangkan async mengeksekusi skrip segera setelah selesai diunduh",
                    "async hanya dapat digunakan pada skrip inline, sedangkan defer untuk skrip eksternal",
                    "defer memblokir rendering halaman, sedangkan async tidak",
                    "Kedua atribut tersebut memiliki fungsi yang persis sama di semua browser modern"
                ],
                "ans": 0,
                "exp": "Atribut defer mengeksekusi skrip setelah seluruh dokumen HTML selesai di-parse dengan tetap mempertahankan urutan script, sedangkan async langsung mengeksekusi script seketika unduhan selesai tanpa menjamin urutan."
            },
            {
                "q": "Atribut wajib manakah pada elemen <img> yang sangat krusial bagi pembaca layar (screen reader) tunanetra dan optimasi SEO?",
                "options": [
                    "title",
                    "alt",
                    "caption",
                    "desc"
                ],
                "ans": 1,
                "exp": "Atribut alt (alternative text) menyediakan deskripsi tekstual gambar untuk teknologi asistif (a11y) serta mesin pencari web."
            },
            {
                "q": "Elemen HTML5 manakah yang digunakan untuk memutar video secara native di peramban tanpa plugin pihak ketiga?",
                "options": [
                    "<media>",
                    "<movie>",
                    "<video>",
                    "<embed>"
                ],
                "ans": 2,
                "exp": "Elemen <video> adalah standar HTML5 native untuk menyematkan konten video lengkap dengan kontrol play, pause, dan volume."
            },
            {
                "q": "Manakah pasangan elemen formulir yang tepat untuk mengelompokkan beberapa opsi radio/checkbox terkait beserta judul kelompoknya?",
                "options": [
                    "<fieldset> dan <legend>",
                    "<group> dan <label>",
                    "<form-group> dan <title>",
                    "<div> dan <caption>"
                ],
                "ans": 0,
                "exp": "<fieldset> digunakan untuk membungkus kontrol formulir terkait secara semantik, dan <legend> menyediakan judul keterangan grup tersebut."
            },
            {
                "q": "Tag semantic HTML5 manakah yang paling sesuai untuk konten sampingan seperti artikel terkait, iklan, atau sidebar profil penulis?",
                "options": [
                    "<aside>",
                    "<sidebar>",
                    "<section>",
                    "<div>"
                ],
                "ans": 0,
                "exp": "<aside> merepresentasikan porsi dokumen yang kontennya berhubungan secara tidak langsung dengan konten utama di sekitarnya."
            },
            {
                "q": "Apa tujuan penulisan deklarasi `<!DOCTYPE html>` di baris paling pertama dokumen HTML?",
                "options": [
                    "Mengaktifkan fitur kompilasi JavaScript otomatis",
                    "Menginstruksikan browser agar me-render halaman dalam standar mode modern (Standard Mode), bukan Quirks Mode",
                    "Menyambungkan dokumen secara langsung ke server CDN W3C",
                    "Menentukan jenis enkripsi file dokumen"
                ],
                "ans": 1,
                "exp": "<!DOCTYPE html> memberi tahu peramban untuk menggunakan spesifikasi HTML5 standar modern tanpa beralih ke quirks mode."
            },
            {
                "q": "Atribut keamanan `rel` apakah yang wajib dipasangkan saat menggunakan tautan `<a target=\"_blank\">` untuk mencegah eksploitasi tabnabbing?",
                "options": [
                    "rel=\"noopener noreferrer\"",
                    "rel=\"secure external\"",
                    "rel=\"nofollow hidden\"",
                    "rel=\"safe newtab\""
                ],
                "ans": 0,
                "exp": "Atribut rel=\"noopener noreferrer\" mencegah tab baru mengakses objek window.opener tab asal sehingga aman dari pembajakan halaman."
            },
            {
                "q": "Tag meta apakah yang wajib disertakan di bagian <head> untuk memastikan halaman web dapat menyesuaikan skala tampilan secara responsif di ponsel mobile?",
                "options": [
                    "<meta name=\"responsive\" content=\"true\">",
                    "<meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">",
                    "<meta screen=\"mobile-first\">",
                    "<meta device=\"smartphone\">"
                ],
                "ans": 1,
                "exp": "Meta viewport mengontrol dimensi dan penskalaan area pandang peramban terhadap lebar fisik perangkat."
            },
            {
                "q": "Tipe input HTML5 manakah yang secara otomatis menyediakan validasi format alamat surel pada browser sebelum formulir dikirim?",
                "options": [
                    "<input type=\"text\" check=\"email\">",
                    "<input type=\"email\">",
                    "<input type=\"mail\">",
                    "<input type=\"address\">"
                ],
                "ans": 1,
                "exp": "Input dengan type=\"email\" memvalidasi pola alamat email secara otomatis sesuai spesifikasi RFC sebelum form disubmit."
            },
            {
                "q": "Manakah deklarasi DOCTYPE yang benar dan standar untuk dokumen HTML5 modern?",
                "options": [
                    "<!DOCTYPE html5>",
                    "<!DOCTYPE html>",
                    "<?xml version='1.0'?>",
                    "<html doctype='5'>"
                ],
                "ans": 1,
                "exp": "HTML5 menggunakan deklarasi ringkas `<!DOCTYPE html>` agar browser bekerja dalam standards mode."
            },
            {
                "q": "Atribut apa yang wajib ditambahkan pada tag `<img>` demi aksesibilitas screen reader dan SEO jika gambar gagal dimuat?",
                "options": [
                    "title",
                    "srcset",
                    "alt",
                    "caption"
                ],
                "ans": 2,
                "exp": "Atribut `alt` menyediakan deskripsi tekstual gambar bagi pembaca layar dan saat gambar tidak dapat dimuat."
            },
            {
                "q": "Tag HTML semantik manakah yang paling tepat untuk membungkus konten utama unik sebuah halaman (tidak termasuk header/footer berulang)?",
                "options": [
                    "<section>",
                    "<main>",
                    "<article>",
                    "<aside>"
                ],
                "ans": 1,
                "exp": "`<main>` merepresentasikan konten dominan utama dokumen dan idealnya hanya ada satu yang terlihat per halaman."
            },
            {
                "q": "Untuk membuat tautan terbuka di tab baru secara aman (mencegah window.opener hijacking), kombinasi atribut yang direkomendasikan adalah:",
                "options": [
                    "target='_blank' rel='noopener noreferrer'",
                    "target='_new' rel='secure'",
                    "href='_blank' rel='nofollow'",
                    "open='tab' rel='external'"
                ],
                "ans": 0,
                "exp": "`rel='noopener noreferrer'` mencegah tab baru mengakses objek `window.opener` halaman asal."
            },
            {
                "q": "Atribut `<input>` HTML5 manakah yang langsung memvalidasi format alamat surat elektronik tanpa JavaScript tambahan?",
                "options": [
                    "type='text' pattern='email'",
                    "type='email'",
                    "type='mail'",
                    "validate='email'"
                ],
                "ans": 1,
                "exp": "`type='email'` memicu validasi format email bawaan browser serta memunculkan keyboard `@` di ponsel."
            },
            {
                "q": "Tag tabel manakah yang digunakan untuk mengelompokkan baris kepala kolom agar semantik dan bisa di-style terpisah?",
                "options": [
                    "<thead>",
                    "<thgroup>",
                    "<tcaption>",
                    "<trow>"
                ],
                "ans": 0,
                "exp": "`<thead>` membungkus baris `<tr>` dan `<th>` kepala tabel, dipasangkan dengan `<tbody>` dan `<tfoot>`."
            },
            {
                "q": "Bagaimana cara membuat satu sel tabel melebar mencakup 3 kolom sekaligus ke kanan?",
                "options": [
                    "colspan='3'",
                    "rowspan='3'",
                    "span='3'",
                    "merge-cols='3'"
                ],
                "ans": 0,
                "exp": "Atribut `colspan` menggabungkan beberapa kolom secara horizontal pada `<td>` atau `<th>`."
            },
            {
                "q": "Elemen HTML5 manakah yang dirancang khusus untuk menampilkan teks akordeon (buka/tutup) secara native tanpa JavaScript?",
                "options": [
                    "<accordion> dan <item>",
                    "<details> dan <summary>",
                    "<dialog> dan <title>",
                    "<collapse> dan <label>"
                ],
                "ans": 1,
                "exp": "Kombinasi `<details>` dan `<summary>` menyediakan widget expand/collapse native di seluruh browser modern."
            },
            {
                "q": "Untuk menghubungkan `<label>` secara eksplisit dengan `<input id='nim'>`, atribut yang dipakai pada `<label>` adalah:",
                "options": [
                    "name='nim'",
                    "target='nim'",
                    "for='nim'",
                    "connect='nim'"
                ],
                "ans": 2,
                "exp": "Nilai `for` pada `<label>` harus sama persis dengan `id` elemen input target."
            },
            {
                "q": "Tag `<meta name='viewport' content='width=device-width, initial-scale=1.0'>` berfungsi untuk:",
                "options": [
                    "Mengompres gambar otomatis",
                    "Mengatur lebar viewport agar mengikuti lebar layar perangkat seluler sehingga desain responsif bekerja tepat",
                    "Mengaktifkan HTTPS",
                    "Meningkatkan kecepatan CPU"
                ],
                "ans": 1,
                "exp": "Tag viewport mencegah browser mobile mengecilkan halaman desktop ke skala tiny sebelum CSS media query diterapkan."
            },
            {
                "q": "Elemen manakah yang digunakan dalam `<picture>` untuk menyediakan sumber gambar berbeda berdasarkan ukuran layar atau format WebP?",
                "options": [
                    "<media>",
                    "<source>",
                    "<imgset>",
                    "<variant>"
                ],
                "ans": 1,
                "exp": "`<source media='...' srcset='...'>` di dalam `<picture>` memungkinkan responsive art direction & fallback format modern."
            },
            {
                "q": "Atribut `<input>` manakah yang mencegah form dikirim jika kolom tersebut masih kosong?",
                "options": [
                    "mandatory",
                    "validate",
                    "required",
                    "notnull"
                ],
                "ans": 2,
                "exp": "Atribut boolean `required` membuat browser menahan submit dan menampilkan pesan validasi native."
            },
            {
                "q": "Perbedaan utama antara tag `<strong>` dan `<b>` dalam HTML5 semantik adalah:",
                "options": [
                    "Tidak ada perbedaan sama sekali",
                    "`<strong>` menandakan kepentingan/urgensi semantik teks, sedangkan `<b>` hanya penebalan visual",
                    "`<b>` lebih diutamakan screen reader",
                    "`<strong>` membuat teks miring"
                ],
                "ans": 1,
                "exp": "`<strong>` memberi makna penting secara semantik bagi screen reader dan search engine."
            },
            {
                "q": "Tag `<figure>` biasanya dipasangkan dengan tag apa untuk menuliskan keterangan gambar/diagram?",
                "options": [
                    "<figcaption>",
                    "<legend>",
                    "<caption>",
                    "<summary>"
                ],
                "ans": 0,
                "exp": "`<figcaption>` ditempatkan di dalam `<figure>` sebagai caption resmi media atau blok kode tersebut."
            },
            {
                "q": "Manakah daftar yang tepat digunakan untuk urutan langkah tutorial yang wajib berurutan nomornya?",
                "options": [
                    "<ul>",
                    "<dl>",
                    "<ol>",
                    "<menu>"
                ],
                "ans": 2,
                "exp": "`<ol>` (Ordered List) merepresentasikan daftar berurutan dengan penomoran otomatis."
            },
            {
                "q": "Atribut apa pada tag `<script>` yang menunda eksekusi skrip sampai seluruh dokumen HTML selesai di-parse namun tetap menjaga urutan skrip?",
                "options": [
                    "async",
                    "defer",
                    "lazy",
                    "wait"
                ],
                "ans": 1,
                "exp": "`defer` mengunduh skrip secara paralel dan mengeksekusinya berurutan tepat sebelum event `DOMContentLoaded`."
            },
            {
                "q": "Untuk mengelompokkan field yang saling berkaitan di dalam sebuah `<form>` lengkap dengan judul kotaknya, tag yang tepat adalah:",
                "options": [
                    "<fieldset> dan <legend>",
                    "<formgroup> dan <label>",
                    "<section> dan <h4>",
                    "<box> dan <title>"
                ],
                "ans": 0,
                "exp": "`<fieldset>` mengelompokkan kontrol form terkait dan `<legend>` menjadi judul semantik kelompok tersebut."
            },
            {
                "q": "Manakah atribut `loading` pada `<img>` dan `<iframe>` yang menunda pemuatan aset di luar layar hingga pengguna men-scroll mendekatinya?",
                "options": [
                    "loading='defer'",
                    "loading='lazy'",
                    "loading='async'",
                    "loading='idle'"
                ],
                "ans": 1,
                "exp": "`loading='lazy'` menghemat bandwidth dan mempercepat waktu muat awal halaman."
            },
            {
                "q": "Dalam aksesibilitas web, atribut `aria-label` paling berguna ketika:",
                "options": [
                    "Elemen sudah memiliki teks label panjang yang jelas",
                    "Sebuah tombol hanya berisi ikon (tanpa teks terlihat) sehingga perlu nama aksesibel bagi screen reader",
                    "Ingin mengubah warna border tombol",
                    "Menambahkan tooltip mouse hover"
                ],
                "ans": 1,
                "exp": "`aria-label` memberikan nama aksesibel kepada assistive technology saat elemen visual seperti icon-button tidak punya teks."
            },
            {
                "q": "Tag HTML5 manakah yang ideal untuk menyorot kata kunci hasil pencarian dengan warna penanda semantik?",
                "options": [
                    "<span class='yellow'>",
                    "<mark>",
                    "<highlight>",
                    "<em>"
                ],
                "ans": 1,
                "exp": "`<mark>` secara semantik merepresentasikan teks yang ditandai atau disorot untuk referensi/pencarian."
            }
        ],
        "exam_question_count": 15
    },
    "css": {
        "title": "Sertifikat Kompetensi CSS3 Styling & Responsive Layout",
        "code": "CSS",
        "course_id": "css",
        "type": "course",
        "price": 0,
        "original_price": 49000,
        "is_free": true,
        "duration_minutes": 15,
        "passing_score": 70,
        "competencies": "CSS3 Box Model, Flexbox Architecture, CSS Grid 2D, Responsive Breakpoints, Transitions & Keyframe Animations, Specificity & Custom Properties (Variables)",
        "questions": [
            {
                "q": "Model kotak CSS (Box Model) secara berurutan dari lapisan paling dalam ke luar terdiri dari komponen apa saja?",
                "options": [
                    "Content -> Padding -> Border -> Margin",
                    "Content -> Border -> Padding -> Margin",
                    "Margin -> Border -> Padding -> Content",
                    "Content -> Margin -> Border -> Padding"
                ],
                "ans": 0,
                "exp": "Box model tersusun dari: Content (isi teks/gambar) -> Padding (ruang dalam) -> Border (garis tepi) -> Margin (ruang luar)."
            },
            {
                "q": "Apa keuntungan utama menerapkan `box-sizing: border-box;` pada seluruh elemen web?",
                "options": [
                    "Mengubah elemen inline menjadi block secara otomatis",
                    "Nilai lebar (width) dan tinggi (height) elemen sudah mencakup padding dan border, sehingga ukuran total tidak bertambah besar saat padding ditambahkan",
                    "Menghapus margin bawaan browser pada elemen body",
                    "Membuat border menjadi berbentuk rounded tanpa border-radius"
                ],
                "ans": 1,
                "exp": "Dengan border-box, padding dan border dihitung di dalam nilai width/height yang ditentukan, memudahkan perancangan layout presisi."
            },
            {
                "q": "Properti CSS Flexbox manakah yang digunakan untuk mengatur perataan elemen anak (items) di sepanjang sumbu silang (cross-axis)?",
                "options": [
                    "justify-content",
                    "align-items",
                    "flex-direction",
                    "align-content"
                ],
                "ans": 1,
                "exp": "align-items mengatur posisi item di sepanjang cross axis, sementara justify-content mengatur perataan di sepanjang main axis."
            },
            {
                "q": "Bagaimanakah perilaku elemen yang diberi deklarasi `position: absolute;`?",
                "options": [
                    "Elemen selalu diposisikan relatif terhadap jendela browser (viewport)",
                    "Elemen keluar dari alur dokumen normal dan diposisikan relatif terhadap elemen induk terdekat yang memiliki position bukan static",
                    "Elemen tidak dapat digeser menggunakan properti top, right, bottom, left",
                    "Elemen tetap menempati ruang aslinya di layout dokumen"
                ],
                "ans": 1,
                "exp": "Elemen absolute mencari leluhur terdekat dengan position selain static (seperti relative/absolute/fixed) sebagai titik acuan koordinatnya."
            },
            {
                "q": "Sintaks media query CSS manakah yang paling tepat untuk menargetkan perangkat dengan lebar layar maksimal 768px (tablet dan ponsel)?",
                "options": [
                    "@media (max-width: 768px) { ... }",
                    "@media screen and (min-width: 768px) { ... }",
                    "@screen (device-width: 768px) { ... }",
                    "@query (width <= 768) { ... }"
                ],
                "ans": 0,
                "exp": "@media (max-width: 768px) menerapkan gaya CSS hanya jika lebar area pandang layar sama dengan atau lebih kecil dari 768 piksel."
            },
            {
                "q": "Urutan spesifisitas selektor CSS dari yang paling tinggi ke terendah adalah:",
                "options": [
                    "Inline style > ID selector > Class/Attribute/Pseudo-class > Tag/Element selector",
                    "ID selector > Inline style > Tag selector > Class selector",
                    "Class selector > ID selector > Inline style > Universal (*)",
                    "Inline style > Tag selector > Class selector > ID selector"
                ],
                "ans": 0,
                "exp": "Tingkat kekuatan spesifisitas: Inline Style (1000) > ID (100) > Class/Attribute/Pseudo-class (10) > Elemen/Pseudo-element (1)."
            },
            {
                "q": "Dalam CSS Grid, perintah singkat manakah yang membuat tata letak 3 kolom dengan proporsi lebar yang sama rata?",
                "options": [
                    "grid-template-columns: repeat(3, 1fr);",
                    "grid-columns: 3 auto;",
                    "grid-template-rows: 3 equal;",
                    "columns: 3fr 3fr 3fr;"
                ],
                "ans": 0,
                "exp": "repeat(3, 1fr) menginstruksikan kontainer CSS Grid untuk membagi ruang menjadi 3 kolom berukuran 1 fraction sama besar."
            },
            {
                "q": "Deklarasi transisi CSS manakah yang mengubah warna latar (background-color) dengan durasi 0.3 detik menggunakan percepatan halus?",
                "options": [
                    "transition: background-color 0.3s ease;",
                    "animate: background 300ms smooth;",
                    "transform: background-color in 0.3s;",
                    "change: bg-color 0.3s;"
                ],
                "ans": 0,
                "exp": "Properti shorthand transition menerima nama properti, durasi transisi, dan timing-function (misalnya ease atau linear)."
            },
            {
                "q": "Syarat utama agar properti `z-index` dapat berfungsi mengatur tumpukan lapisan elemen adalah:",
                "options": [
                    "Elemen harus memiliki float: left",
                    "Elemen harus memiliki nilai position selain `static` (misal relative, absolute, fixed, atau sticky)",
                    "Elemen harus berada di dalam tag <nav>",
                    "Elemen harus memiliki display: flex"
                ],
                "ans": 1,
                "exp": "z-index hanya efektif pada elemen yang posisinya diposisikan (positioned element) dengan nilai position bukan static."
            },
            {
                "q": "Kombinasi tiga properti CSS manakah yang digunakan untuk memotong teks satu baris yang terlalu panjang dan menggantinya dengan titik-titik elipsis (...)?",
                "options": [
                    "white-space: nowrap; overflow: hidden; text-overflow: ellipsis;",
                    "text-wrap: none; display: hidden; ellipsis: true;",
                    "word-break: break-all; max-lines: 1; text-clip: dots;",
                    "overflow: scroll; text-overflow: clip; nowrap: active;"
                ],
                "ans": 0,
                "exp": "Trik standar CSS untuk ellipsis 1 baris membutuhkan white-space: nowrap (mencegah wrap), overflow: hidden (sembunyikan luapan), dan text-overflow: ellipsis."
            },
            {
                "q": "Urutan CSS Box Model dari lapisan terdalam menuju paling luar secara berurutan adalah:",
                "options": [
                    "Content -> Margin -> Border -> Padding",
                    "Content -> Padding -> Border -> Margin",
                    "Padding -> Content -> Border -> Margin",
                    "Border -> Padding -> Content -> Margin"
                ],
                "ans": 1,
                "exp": "Box model berlapis dari Content di tengah, lalu Padding, Border, dan terluar Margin."
            },
            {
                "q": "Apa efek menetapkan `box-sizing: border-box;` pada elemen CSS?",
                "options": [
                    "Padding dan border ditambahkan ke luar width",
                    "Width dan height yang ditentukan sudah mencakup content, padding, dan border sehingga ukuran kotak tetap akurat",
                    "Margin dihilangkan otomatis",
                    "Elemen berubah menjadi inline"
                ],
                "ans": 1,
                "exp": "`border-box` mencegah elemen meluber melebihi `width` akibat tambahan padding atau border."
            },
            {
                "q": "Manakah urutan selector CSS dengan tingkat spesifisitas paling tinggi ke terendah?",
                "options": [
                    "Element -> Class -> ID -> Inline style",
                    "Inline style -> ID (#id) -> Class (.cls) -> Element (div)",
                    "Class -> ID -> Inline -> Universal (*)",
                    "Pseudo-class -> ID -> Inline -> Class"
                ],
                "ans": 1,
                "exp": "Inline style (1000) mengalahkan ID (100), mengalahkan Class/Attribute/Pseudo-class (10), mengalahkan Element (1)."
            },
            {
                "q": "Di CSS Flexbox, properti apa yang mengatur perataan item sepanjang sumbu utama (horizontal pada `flex-direction: row`)?",
                "options": [
                    "align-items",
                    "justify-content",
                    "place-self",
                    "flex-wrap"
                ],
                "ans": 1,
                "exp": "`justify-content` mengatur distribusi ruang pada main-axis, sementara `align-items` pada cross-axis."
            },
            {
                "q": "Jika ingin container CSS Grid memiliki 3 kolom sama lebarnya secara responsif, aturan yang paling ringkas adalah:",
                "options": [
                    "grid-template-columns: 33% 33% 33%;",
                    "grid-template-columns: repeat(3, 1fr);",
                    "grid-columns: 3 equal;",
                    "display: grid-3;"
                ],
                "ans": 1,
                "exp": "`repeat(3, 1fr)` membagi ruang tersedia menjadi 3 fraksi yang tepat sama besar tanpa celah pembulatan."
            },
            {
                "q": "Apa perbedaan antara `position: relative` dan `position: absolute`?",
                "options": [
                    "`relative` bergeser dari posisi normalnya sendiri tanpa keluar flow, sedangkan `absolute` keluar dari document flow dan mengacu pada ancestor terdekat yang berposisi selain static",
                    "Keduanya selalu menempel di layar browser saat di-scroll",
                    "`absolute` hanya bekerja pada `<span>`",
                    "`relative` menonaktifkan `z-index`"
                ],
                "ans": 0,
                "exp": "`position: absolute` mencari parent positioned terdekat (non-static) sebagai titik acuan koordinatnya."
            },
            {
                "q": "Satuan panjang CSS `rem` mengacu relatif terhadap:",
                "options": [
                    "Ukuran font parent langsung elemen",
                    "Ukuran font elemen root (`<html>`)",
                    "Lebar layar viewport",
                    "Tinggi garis (`line-height`)"
                ],
                "ans": 1,
                "exp": "`rem` (Root EM) selalu konsisten merujuk ke `font-size` milik `<html>` sehingga aman dari efek bertingkat `em`."
            },
            {
                "q": "Bagaimana cara mendeklarasikan dan memanggil CSS Custom Property (CSS Variable) bernama `--navy`?",
                "options": [
                    "$navy: #0d2e5c; color: $navy;",
                    "--navy: #0d2e5c; color: var(--navy);",
                    "@navy: #0d2e5c; color: @navy;",
                    "var --navy = #0d2e5c;"
                ],
                "ans": 1,
                "exp": "CSS variable dideklarasikan dengan awalan `--` (biasanya di `:root`) dan dibaca dengan `var(--nama)`."
            },
            {
                "q": "Pseudo-element CSS manakah yang menyisipkan konten dekoratif tepat sebelum isi konten elemen?",
                "options": [
                    ":first-child",
                    "::before",
                    ":hover",
                    "::marker"
                ],
                "ans": 1,
                "exp": "`::before` (dan `::after`) membuat elemen semu di dalam elemen target dengan properti `content`."
            },
            {
                "q": "Agar sebuah gambar di dalam card berukuran tetap (`width: 100%; height: 200px`) tidak tampak gepeng saat memenuhi area kotak, properti terbaik adalah:",
                "options": [
                    "image-fit: stretch;",
                    "object-fit: cover;",
                    "background-repeat: no-repeat;",
                    "aspect: auto;"
                ],
                "ans": 1,
                "exp": "`object-fit: cover` memangkas proporsional gambar `<img>` tanpa mendistorsi rasio aslinya."
            },
            {
                "q": "Apa fungsi media query `@media (min-width: 768px) { ... }` dalam pendekatan Mobile-First?",
                "options": [
                    "Hanya aktif di layar di bawah 768px",
                    "Menerapkan aturan gaya ketika lebar viewport 768px atau lebih besar (tablet/desktop)",
                    "Menonaktifkan CSS di HP",
                    "Mengubah orientasi printer saja"
                ],
                "ans": 1,
                "exp": "Mobile-First memulai gaya dasar untuk layar kecil lalu menambah aturan `min-width` untuk layar lebih lebar."
            },
            {
                "q": "Properti mana yang paling tepat untuk membuat kartu memiliki sudut membulat sekaligus bayangan lembut?",
                "options": [
                    "corner-radius & text-shadow",
                    "border-radius & box-shadow",
                    "outline-curve & drop-filter",
                    "clip-round & glow"
                ],
                "ans": 1,
                "exp": "`border-radius` melengkungkan sudut kotak dan `box-shadow` memberi bayangan realistis."
            },
            {
                "q": "Untuk membuat animasi transisi warna tombol berjalan mulus selama 0.3 detik saat `:hover`, properti yang tepat adalah:",
                "options": [
                    "animation: 0.3s ease;",
                    "transition: background-color 0.3s ease;",
                    "transform: delay(300ms);",
                    "motion: smooth 0.3s;"
                ],
                "ans": 1,
                "exp": "`transition` menginterpolasi perubahan properti CSS secara halus dari state awal ke state hover."
            },
            {
                "q": "Nilai `display` manakah yang membuat elemen tetap sejajar dalam satu baris seperti `inline` tetapi tetap mendukung pengaturan `width`, `height`, serta margin vertikal?",
                "options": [
                    "inline",
                    "inline-block",
                    "block",
                    "contents"
                ],
                "ans": 1,
                "exp": "`inline-block` menggabungkan sifat alur horizontal `inline` dan kontrol dimensi penuh milik `block`."
            },
            {
                "q": "Properti CSS manakah yang membuat header tabel atau navbar tetap menempel di atas viewport saat pengguna men-scroll container induknya?",
                "options": [
                    "position: fixed;",
                    "position: sticky; top: 0;",
                    "float: top;",
                    "overflow: pinned;"
                ],
                "ans": 1,
                "exp": "`position: sticky; top: 0;` bersifat relatif hingga batas scroll tercapai lalu menempel di posisi tersebut."
            },
            {
                "q": "Untuk menghindari efek meluber teks panjang satu kata tanpa spasi seperti URL panjang agar turun ke baris baru, digunakan:",
                "options": [
                    "overflow-wrap: break-word;",
                    "white-space: nowrap;",
                    "text-overflow: hidden;",
                    "letter-spacing: 0;"
                ],
                "ans": 0,
                "exp": "`overflow-wrap: break-word` (atau `anywhere`) memutus kata super panjang agar tidak menembus batas container."
            },
            {
                "q": "Apa fungsi fungsi CSS `clamp(1rem, 2.5vw, 2rem)` untuk tipografi responsif?",
                "options": [
                    "Mengganti font secara acak",
                    "Membatasi ukuran font agar tidak lebih kecil dari 1rem, fleksibel mengikuti 2.5vw, dan tidak melebihi 2rem",
                    "Mengatur 3 ukuran margin sekaligus",
                    "Membuat teks berkedip 3 kali"
                ],
                "ans": 1,
                "exp": "`clamp(min, preferred, max)` menghasilkan tipografi fluid tanpa perlu banyak breakpoint media query."
            },
            {
                "q": "Dalam selector CSS, tanda `>` pada `div > p` berarti:",
                "options": [
                    "Memilih semua `<p>` di mana saja di dalam `<div>`",
                    "Memilih hanya elemen `<p>` yang merupakan anak langsung (direct child) dari `<div>`",
                    "Memilih `<p>` yang berada setelah `<div>`",
                    "Membandingkan lebar `div` dan `p`"
                ],
                "ans": 1,
                "exp": "Child combinator (`>`) hanya menargetkan turunan tingkat pertama, bukan cucu elemen lebih dalam."
            },
            {
                "q": "Untuk menyembunyikan elemen secara visual SEKALIGUS menghapus ruang kosong yang ditempatinya dari layout halaman, properti yang dipakai adalah:",
                "options": [
                    "visibility: hidden;",
                    "opacity: 0;",
                    "display: none;",
                    "z-index: -1;"
                ],
                "ans": 2,
                "exp": "`display: none` menghilangkan elemen dari render tree beserta ruangnya; `visibility: hidden` tetap menyisakan ruang."
            },
            {
                "q": "Fungsi properti `z-index` baru bekerja apabila elemen memiliki nilai `position`:",
                "options": [
                    "static",
                    "Selain static (seperti relative, absolute, fixed, sticky) atau merupakan flex/grid item",
                    "block saja",
                    "inline saja"
                ],
                "ans": 1,
                "exp": "`z-index` tidak berpengaruh pada elemen `position: static` biasa kecuali ia merupakan anak container flex/grid."
            }
        ],
        "exam_question_count": 15
    },
    "javascript": {
        "title": "Sertifikat Kompetensi Modern JavaScript ES6+ & DOM",
        "code": "JS",
        "course_id": "javascript",
        "type": "course",
        "price": 0,
        "original_price": 49000,
        "is_free": true,
        "duration_minutes": 15,
        "passing_score": 70,
        "competencies": "JavaScript ES6+ Syntax, Block Scoping & Immutability, DOM Manipulation & Event Handling, Array Higher-Order Functions, Async/Await & Promises, LocalStorage API",
        "questions": [
            {
                "q": "Perbedaan mendasar antara deklarasi variabel menggunakan `const` dan `let` dalam JavaScript modern adalah:",
                "options": [
                    "const memiliki function scope sedangkan let memiliki block scope",
                    "const tidak dapat di-reassign nilai referensinya setelah dideklarasikan, sedangkan let nilainya dapat diubah kembali",
                    "let tidak dapat digunakan di dalam loop for",
                    "const hanya dapat menyimpan nilai berupa angka integer"
                ],
                "ans": 1,
                "exp": "Keduanya memiliki block scope, tetapi variabel const tidak dapat di-reassign ke referensi nilai baru setelah inisialisasi."
            },
            {
                "q": "Mengapa operator kesetaraan ketat `===` lebih disarankan dibanding operator kesetaraan longgar `==`?",
                "options": [
                    "=== melakukan konversi tipe data implisit (type coercion) otomatis",
                    "=== membandingkan baik nilai maupun tipe data operan tanpa melakukan type coercion yang berisiko",
                    "== hanya bekerja untuk membandingkan objek",
                    "=== bekerja lebih lambat di browser lama"
                ],
                "ans": 1,
                "exp": "Operator === membandingkan kesetaraan nilai dan tipe data sekaligus tanpa type juggling tersembunyi sehingga mencegah bug logika."
            },
            {
                "q": "Metode Array manakah yang mengembalikan array baru hasil transformasi setiap elemen tanpa mengubah isi array asli?",
                "options": [
                    "map()",
                    "forEach()",
                    "push()",
                    "splice()"
                ],
                "ans": 0,
                "exp": "map() mengiterasi seluruh elemen array dan mengembalikan array baru berisi hasil eksekusi fungsi callback pada masing-masing elemen."
            },
            {
                "q": "Apa yang dimaksud dengan konsep Closure dalam bahasa JavaScript?",
                "options": [
                    "Proses penutupan peramban saat tab ditutup",
                    "Sebuah fungsi yang mempertahankan akses ke variabel-variabel di lingkup lexical scope induknya, bahkan setelah fungsi induk selesai dieksekusi",
                    "Metode untuk menghapus variabel dari memori browser",
                    "Cara membungkus kode JavaScript dalam file minifikasi"
                ],
                "ans": 1,
                "exp": "Closure memberikan fungsi dalam kemampuan mengingat dan mengakses variabel dari lexical environment tempat fungsi tersebut didefinisikan."
            },
            {
                "q": "Keyword `await` hanya dapat digunakan di dalam blok fungsi yang memiliki kata kunci apa?",
                "options": [
                    "sync",
                    "defer",
                    "async",
                    "promise"
                ],
                "ans": 2,
                "exp": "await hanya dapat disematkan di dalam fungsi yang diawali dengan deklarasi async."
            },
            {
                "q": "Teknik mendengarkan event pada satu elemen induk untuk menangani event dari banyak elemen anak yang dibuat secara dinamis disebut:",
                "options": [
                    "Event Bubbling",
                    "Event Delegation",
                    "Event Hijacking",
                    "Event Polling"
                ],
                "ans": 1,
                "exp": "Event Delegation memanfaatkan bubbling dengan memasang listener tunggal pada elemen parent lalu memeriksa event.target."
            },
            {
                "q": "Manakah sifat khusus dari Arrow Function `() => {}` terkait nilai `this`?",
                "options": [
                    "Arrow function tidak memiliki konteks `this` sendiri, melainkan mewarisi (lexically bound) `this` dari scope luar tempat ia dibuat",
                    "Arrow function selalu membuat binding `this` ke window global",
                    "Arrow function dapat digunakan sebagai constructor fungsi dengan kata kunci `new`",
                    "Arrow function tidak dapat menerima parameter fungsi"
                ],
                "ans": 0,
                "exp": "Arrow function tidak memiliki binding this sendiri, melainkan mengadopsi nilai this dari lexical enclosing environment."
            },
            {
                "q": "Metode manakah yang paling tepat untuk mengubah sebuah objek JavaScript menjadi string JSON yang valid?",
                "options": [
                    "JSON.parse()",
                    "JSON.stringify()",
                    "JSON.toString()",
                    "Object.toJSON()"
                ],
                "ans": 1,
                "exp": "JSON.stringify() mengonversi objek atau nilai JavaScript menjadi string representasi JSON standar."
            },
            {
                "q": "Bagaimanakah cara menyimpan pasangan data key-value di peramban yang tetap tersimpan meskipun peramban ditutup dan dibuka kembali?",
                "options": [
                    "sessionStorage.setItem(\"key\", \"value\")",
                    "localStorage.setItem(\"key\", \"value\")",
                    "window.cookieStore(\"key\", \"value\")",
                    "document.saveItem(\"key\", \"value\")"
                ],
                "ans": 1,
                "exp": "localStorage menyimpan data tanpa batas waktu kedaluwarsa (persistent), sedangkan sessionStorage terhapus ketika tab peramban ditutup."
            },
            {
                "q": "Metode DOM modern manakah yang memilih seluruh elemen di halaman yang cocok dengan selektor CSS tertentu dalam bentuk NodeList?",
                "options": [
                    "document.querySelectorAll()",
                    "document.getElementBySelector()",
                    "document.find()",
                    "document.all()"
                ],
                "ans": 0,
                "exp": "document.querySelectorAll() menerima string selektor CSS apapun dan mengembalikan seluruh elemen yang cocok sebagai static NodeList."
            },
            {
                "q": "Apa perbedaan utama antara deklarasi `const` dan `let` di JavaScript ES6+?",
                "options": [
                    "`const` tidak bisa di-reassign referensi variabelnya, sedangkan `let` bisa diubah nilainya; keduanya block-scoped",
                    "`const` bersifat global-scoped sedangkan `let` function-scoped",
                    "`const` membuat semua properti objek di dalamnya immutable otomatis",
                    "Tidak ada perbedaan selain panjang kata"
                ],
                "ans": 0,
                "exp": "`const` mengunci reassignment binding (isi array/objek masih bisa dimutasi kecuali di-`Object.freeze()`), dan keduanya block-scoped."
            },
            {
                "q": "Manakah hasil dari ekspresi `'5' + 2` dan `'5' - 2` berturut-turut di JavaScript?",
                "options": [
                    "7 dan 3",
                    "'52' dan 3",
                    "'52' dan '52'",
                    "TypeError dan 3"
                ],
                "ans": 1,
                "exp": "Operator `+` memicu penggabungan string (`'52'`), sedangkan `-` memaksa konversi numerik (`3`)."
            },
            {
                "q": "Method Array manakah yang menghasilkan array baru berisi elemen yang lolos kondisi tertentu tanpa memodifikasi array asal?",
                "options": [
                    "map()",
                    "filter()",
                    "splice()",
                    "forEach()"
                ],
                "ans": 1,
                "exp": "`filter()` mengembalikan array baru berisi elemen yang callback-nya bernilai truthy."
            },
            {
                "q": "Mengapa `===` (strict equality) jauh lebih dianjurkan dibanding `==`?",
                "options": [
                    "`===` lebih cepat dibaca manusia saja",
                    "`===` membandingkan nilai sekaligus tipe datanya tanpa type coercion otomatis yang sering menjebak (mis. `0 == ''` adalah true)",
                    "`==` sudah dihapus di ES6",
                    "`===` hanya berlaku untuk angka"
                ],
                "ans": 1,
                "exp": "`===` mencegah bug tersembunyi akibat pemaksaan tipe seperti `'0' == false` atau `null == undefined`."
            },
            {
                "q": "Apa fungsi kata kunci `await` di dalam sebuah fungsi `async`?",
                "options": [
                    "Menghentikan seluruh thread browser hingga server mati",
                    "Menjeda eksekusi fungsi `async` hingga Promise selesai (resolved/rejected) dan mengembalikan hasilnya dengan gaya kode sinkron",
                    "Mengubah kode JavaScript menjadi PHP",
                    "Membuat variabel global"
                ],
                "ans": 1,
                "exp": "`await` menyederhanakan penulisan rantai Promise `.then()` dan dapat ditangkap kesalahannya via `try...catch`."
            },
            {
                "q": "Untuk menangkap event klik pada elemen anak yang ditambahkan secara dinamis ke dalam `<ul>` dengan performa hemat memori, pola yang tepat adalah:",
                "options": [
                    "Event Propagation Stop",
                    "Event Delegation (pasang listener di parent `<ul>` lalu cek `event.target.closest('li')`)",
                    "Memasang `onclick` di semua `<li>` setiap 1 detik",
                    "Menggunakan `setTimeout`"
                ],
                "ans": 1,
                "exp": "Event Delegation memanfaatkan event bubbling sehingga satu listener pada induk menangani semua elemen anak dinamis."
            },
            {
                "q": "Apa kegunaan sintaks destructuring `const { nama, email } = user;`?",
                "options": [
                    "Menghapus properti `nama` dan `email` dari objek `user`",
                    "Mengekstrak nilai properti `nama` dan `email` dari objek `user` langsung ke variabel terpisah",
                    "Mengubah objek menjadi JSON string",
                    "Menggandakan seluruh database"
                ],
                "ans": 1,
                "exp": "Object destructuring membuat pembacaan properti objek menjadi ringkas dan bersih."
            },
            {
                "q": "Spread operator `[...arrA, ...arrB]` berfungsi untuk:",
                "options": [
                    "Membagi array menjadi dua",
                    "Menggabungkan isi `arrA` dan `arrB` ke dalam array baru tanpa memutasi array asal",
                    "Mengurutkan array dari besar ke kecil",
                    "Menghapus nilai duplikat otomatis"
                ],
                "ans": 1,
                "exp": "Spread operator (`...`) menyebarkan elemen iterable ke array/objek baru secara immutable."
            },
            {
                "q": "Method `reduce()` pada Array di JavaScript paling tepat digunakan untuk:",
                "options": [
                    "Memperkecil ukuran file JS",
                    "Mengakumulasi seluruh elemen array menjadi satu nilai akhir (misal total harga keranjang belanja)",
                    "Mengambil elemen pertama saja",
                    "Menghentikan loop `for`"
                ],
                "ans": 1,
                "exp": "`reduce((acc, item) => ..., initialValue)` sangat ideal untuk agregasi nilai seperti total belanja atau pengelompokan data."
            },
            {
                "q": "Saat mengirim JSON ke REST API memakai `fetch()`, opsi apa saja yang wajib dikonfigurasi pada object parameter kedua?",
                "options": [
                    "method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify(data)",
                    "type: 'JSON', data: data",
                    "action: 'POST', payload: data",
                    "url: 'json', send: data"
                ],
                "ans": 0,
                "exp": "`fetch` memerlukan method `'POST'`, header Content-Type JSON, dan body dalam bentuk string via `JSON.stringify()`."
            },
            {
                "q": "Apa fungsi optional chaining `user?.alamat?.kota ?? 'Belum diisi'`?",
                "options": [
                    "Melempar error jika `alamat` null",
                    "Mengakses properti bertingkat secara aman tanpa error saat `user` atau `alamat` bernilai null/undefined, lalu memberi nilai default dengan nullish coalescing `??`",
                    "Mengirim request AJAX otomatis",
                    "Mengenkripsi data alamat"
                ],
                "ans": 1,
                "exp": "`?.` mencegah `TypeError: Cannot read properties of undefined` dan `??` memberi fallback hanya untuk `null`/`undefined`."
            },
            {
                "q": "Apa perbedaan antara `localStorage` dan `sessionStorage` di browser?",
                "options": [
                    "`localStorage` menyimpan data persisten walau tab/browser ditutup, sedangkan `sessionStorage` terhapus otomatis ketika tab ditutup",
                    "`localStorage` berjalan di server PHP",
                    "`sessionStorage` berkapasitas 10 GB",
                    "Keduanya terhapus saat halaman di-refresh"
                ],
                "ans": 0,
                "exp": "`localStorage` bertahan lintas sesi browser pada origin yang sama, sementara `sessionStorage` terbatas pada satu tab sesi."
            },
            {
                "q": "Dalam manipulasi DOM, apa perbedaan `textContent` dibanding `innerHTML` saat menampilkan input user?",
                "options": [
                    "`textContent` merender tag HTML mentah, `innerHTML` hanya teks",
                    "`textContent` memperlakukan string murni sebagai teks aman dari eksekusi skrip (mencegah XSS), sedangkan `innerHTML` mem-parse markup HTML",
                    "Tidak ada perbedaan keamanan",
                    "`innerHTML` hanya bekerja untuk angka"
                ],
                "ans": 1,
                "exp": "Menampilkan input pengguna dengan `textContent` melindungi aplikasi dari serangan Cross-Site Scripting (XSS)."
            },
            {
                "q": "Manakah sifat utama Arrow Function `const tambah = (a, b) => a + b;` dibanding fungsi biasa `function`?",
                "options": [
                    "Arrow function tidak memiliki binding `this` sendiri (mewarisi `this` dari lexical scope di luarnya)",
                    "Arrow function selalu asynchronous",
                    "Arrow function tidak bisa menerima parameter",
                    "Arrow function tidak bisa dikembalikan nilainya"
                ],
                "ans": 0,
                "exp": "Lexical `this` membuat arrow function sangat nyaman dipakai di dalam callback method atau event class."
            },
            {
                "q": "Kapan teknik `debounce` sangat berguna pada event listener JavaScript?",
                "options": [
                    "Saat mempercepat animasi CSS",
                    "Pada kolom pencarian real-time (keyup/input) agar request API hanya dikirim setelah pengguna berhenti mengetik sekian milidetik",
                    "Saat login berhasil",
                    "Untuk memaksa browser reload setiap detik"
                ],
                "ans": 1,
                "exp": "Debounce mencegah membanjiri backend dengan request API pada setiap ketikan tombol huruf."
            },
            {
                "q": "Method `document.querySelector('.btn-save')` akan mengembalikan:",
                "options": [
                    "Array seluruh elemen `.btn-save`",
                    "Elemen pertama di DOM yang cocok dengan selector `.btn-save`, atau `null` jika tidak ditemukan",
                    "String HTML tombol",
                    "NodeList kosong"
                ],
                "ans": 1,
                "exp": "`querySelector` selalu mengembalikan satu elemen kecocokan pertama (`querySelectorAll` mengembalikan semua)."
            },
            {
                "q": "Mengapa saat mengambil data dari `fetch(url)` kita tetap perlu memeriksa `if (!response.ok)`?",
                "options": [
                    "Karena `fetch` hanya reject Promise saat gangguan jaringan; status HTTP 404 atau 500 dari server tetap masuk ke `.then()` / dianggap resolved",
                    "Agar browser mengunduh CSS ulang",
                    "Karena `response.ok` berisi JSON data",
                    "Untuk menghentikan CORS"
                ],
                "ans": 0,
                "exp": "`fetch()` tidak melempar error otomatis pada status 4xx/5xx; cek `response.ok` memastikan error HTTP ditangani benar."
            },
            {
                "q": "Dalam JSON, fungsi mana yang mengubah string JSON dari server/localStorage kembali menjadi objek JavaScript?",
                "options": [
                    "JSON.stringify()",
                    "JSON.parse()",
                    "JSON.decode()",
                    "Object.fromJSON()"
                ],
                "ans": 1,
                "exp": "`JSON.parse()` mem-parsing teks JSON valid menjadi nilai/objek JavaScript (`JSON.stringify()` kebalikannya)."
            },
            {
                "q": "Apa arti dari konsep Closure di JavaScript?",
                "options": [
                    "Penutupan tab browser via script",
                    "Fungsi dalam (inner function) yang tetap mengingat dan dapat mengakses variabel di scope fungsi pembungkusnya meski fungsi luar sudah selesai dieksekusi",
                    "Syntax error kurung kurawal kurang",
                    "Mengubah variabel `let` menjadi `const`"
                ],
                "ans": 1,
                "exp": "Closure memungkinkan private state encapsulation dan factory function pada JavaScript."
            },
            {
                "q": "Pada form submit di JavaScript (`form.addEventListener('submit', function(e) { ... })`), fungsi `e.preventDefault()` berguna untuk:",
                "options": [
                    "Menghapus semua input form",
                    "Mencegah browser melakukan reload halaman bawaan form agar validasi atau pengiriman AJAX/fetch bisa ditangani di JS",
                    "Menutup modal Bootstrap",
                    "Memblokir pengguna login"
                ],
                "ans": 1,
                "exp": "`preventDefault()` membatalkan aksi default bawaan browser sehingga submit bisa diproses secara SPA/asinkron."
            }
        ],
        "exam_question_count": 15
    },
    "php": {
        "title": "Sertifikat Kompetensi Backend PHP 8 & Web Application",
        "code": "PHP",
        "course_id": "php",
        "type": "course",
        "price": 0,
        "original_price": 49000,
        "is_free": true,
        "duration_minutes": 15,
        "passing_score": 70,
        "competencies": "PHP 8 Modern Syntax, Array Manipulation, Secure Database PDO / MySQLi Prepared Statements, Session & Cookie Management, Object-Oriented PHP, Error Handling",
        "questions": [
            {
                "q": "Bagaimanakah sintaks yang valid untuk mendeklarasikan array asosiatif di PHP 8 modern?",
                "options": [
                    "$user = [\"nama\" => \"Faisal\", \"role\" => \"Admin\"];",
                    "$user = {\"nama\": \"Faisal\", \"role\": \"Admin\"};",
                    "$user = array[\"nama\" = \"Faisal\"];",
                    "$user = (\"nama\" -> \"Faisal\");"
                ],
                "ans": 0,
                "exp": "Di PHP, short array syntax menggunakan tanda kurung siku `[\"kunci\" => \"nilai\"]` dengan operator fat-arrow =>."
            },
            {
                "q": "Apa perbedaan utama antara perintah `require` dan `include` saat memuat file eksternal yang tidak ditemukan?",
                "options": [
                    "include menghentikan script dengan Fatal Error, require hanya memunculkan Warning",
                    "require memunculkan Fatal Error (E_COMPILE_ERROR) dan langsung menghentikan eksekusi script, sedangkan include hanya memunculkan Warning (E_WARNING) dan script tetap berlanjut",
                    "require hanya memuat file berekstensi .inc",
                    "Tidak ada perbedaan antara keduanya di PHP 8"
                ],
                "ans": 1,
                "exp": "require bersifat wajib (fatal error jika file hilang), sedangkan include bersifat opsional (peringatan warning saja)."
            },
            {
                "q": "Metode terbaik dan paling standar dalam PHP untuk mencegah serangan kerentanan SQL Injection pada query database adalah:",
                "options": [
                    "Menggunakan fungsi addslashes() pada setiap string input",
                    "Menggunakan Prepared Statements dengan parameter binding (PDO atau MySQLi)",
                    "Mengubah tanda kutip tunggal menjadi tanda kutip ganda",
                    "Menggunakan fungsi strip_tags()"
                ],
                "ans": 1,
                "exp": "Prepared statements memisahkan struktur query SQL dari data masukan pengguna sehingga karakter berbahaya tidak dieksekusi sebagai perintah SQL."
            },
            {
                "q": "Variabel superglobal manakah di PHP yang digunakan untuk menangkap data formulir HTTP yang dikirim dengan metode POST?",
                "options": [
                    "$_GET",
                    "$_POST",
                    "$_REQUEST_DATA",
                    "$_SERVER_POST"
                ],
                "ans": 1,
                "exp": "$_POST adalah array asosiatif yang menyimpan parameter yang dikirim melalui HTTP POST method."
            },
            {
                "q": "Di dalam Object-Oriented Programming (OOP) PHP, properti dengan visibilitas `protected` dapat diakses oleh siapa saja?",
                "options": [
                    "Hanya oleh class itu sendiri",
                    "Oleh class itu sendiri dan seluruh class turunannya (subclass/inheritance)",
                    "Oleh semua kode di luar class secara bebas",
                    "Hanya oleh interface yang bersangkutan"
                ],
                "ans": 1,
                "exp": "Modifier protected mengizinkan akses dari dalam kelas pendefinisi serta kelas-kelas yang mewarisinya (children classes)."
            },
            {
                "q": "Syarat utama pemanggilan fungsi `session_start()` di PHP agar tidak memicu error \"Headers already sent\" adalah:",
                "options": [
                    "Harus dipanggil setelah seluruh tag HTML selesai ditulis",
                    "Harus dipanggil sebelum ada output data apapun (spasi, teks, atau tag HTML) yang dikirim ke peramban",
                    "Harus dipanggil di dalam method constructor class",
                    "Hanya boleh dipanggil di file footer.php"
                ],
                "ans": 1,
                "exp": "session_start() mengirim cookie session melalui HTTP header, sehingga harus dieksekusi sebelum ada konten output ke browser."
            },
            {
                "q": "Fungsi bawaan PHP 8 manakah yang paling aman dan disarankan untuk mengenkripsi kata sandi (password hashing)?",
                "options": [
                    "md5()",
                    "sha1()",
                    "password_hash()",
                    "base64_encode()"
                ],
                "ans": 2,
                "exp": "password_hash() menggunakan algoritma bcrypt/argon2 yang sangat aman dan mengelola salt secara otomatis."
            },
            {
                "q": "Apa hasil dari operator null coalescing `$name = $username ?? \"Tamu\";` jika variabel `$username` bernilai `null` atau belum didefinisikan?",
                "options": [
                    "Akan menghasilkan PHP Fatal Error",
                    "Variabel $name akan berisi string \"Tamu\"",
                    "Variabel $name akan bernilai false",
                    "Variabel $name akan bernilai kosong (empty string)"
                ],
                "ans": 1,
                "exp": "Operator ?? mengembalikan operan kanan jika operan kiri berstatus null atau tidak terdefinisi (isset)."
            },
            {
                "q": "Bagaimanakah penanganan pengecualian (Exception Handling) yang benar di PHP modern?",
                "options": [
                    "try { // kode berisiko } catch (Throwable $e) { // penanganan error }",
                    "test { // kode } onError { // tangkap }",
                    "if (error) { catch(); }",
                    "guard { // kode } handle (Exception $e)"
                ],
                "ans": 0,
                "exp": "Blok try...catch digunakan dengan menangkap instance Throwable atau Exception untuk penanganan error terkendali."
            },
            {
                "q": "Operator apakah yang digunakan untuk mengakses properti atau method non-static dari sebuah objek di PHP?",
                "options": [
                    ".",
                    "->",
                    "::",
                    "=>"
                ],
                "ans": 1,
                "exp": "Operator panah `->` digunakan untuk mengakses properti dan method instance objek di PHP."
            },
            {
                "q": "Cara paling aman mencegah serangan SQL Injection pada query database MySQL di PHP 8 menggunakan PDO atau MySQLi adalah:",
                "options": [
                    "Menggunakan `addslashes()` saja",
                    "Menggunakan Prepared Statements dengan parameter binding (`prepare()` + `execute()`/`bind_param()`)",
                    "Mengganti nama tabel menjadi acak",
                    "Menghapus tanda kutip dengan `str_replace`"
                ],
                "ans": 1,
                "exp": "Prepared statements memisahkan struktur perintah SQL dari data input pengguna di tingkat protokol driver database."
            },
            {
                "q": "Fungsi bawaan PHP manakah yang wajib digunakan untuk melakukan hashing password pengguna sebelum disimpan ke database?",
                "options": [
                    "md5($password)",
                    "sha1($password)",
                    "password_hash($password, PASSWORD_DEFAULT)",
                    "base64_encode($password)"
                ],
                "ans": 2,
                "exp": "`password_hash()` menggunakan algoritma kuat bcrypt/argon2 lengkap dengan salt acak unik otomatis; verifikasinya memakai `password_verify()`."
            },
            {
                "q": "Untuk mencegah serangan XSS saat menampilkan input nama pengguna dari database ke halaman HTML PHP, fungsi wajibnya adalah:",
                "options": [
                    "htmlspecialchars($nama, ENT_QUOTES, 'UTF-8')",
                    "strip_tags($nama) saja",
                    "urlencode($nama)",
                    "trim($nama)"
                ],
                "ans": 0,
                "exp": "`htmlspecialchars()` mengonversi karakter berbahaya `<`, `>`, `&`, `\"`, `'` menjadi HTML entities aman."
            },
            {
                "q": "Perbedaan mendasar antara `require` dan `include` di PHP ketika file target tidak ditemukan adalah:",
                "options": [
                    "`include` menghentikan skrip dengan Fatal Error, `require` hanya Warning",
                    "`require` melempar Fatal Error dan menghentikan eksekusi skrip seketika, sedangkan `include` hanya memunculkan Warning dan skrip tetap lanjut",
                    "Tidak ada perbedaan",
                    "`require` hanya boleh dipakai untuk HTML"
                ],
                "ans": 1,
                "exp": "Gunakan `require`/`require_once` untuk file kritikal seperti koneksi database dan config agar sistem tidak lanjut berjalan dalam kondisi rusak."
            },
            {
                "q": "Di PHP 8, sintaks `??` pada `$page = $_GET['page'] ?? 1;` disebut operator:",
                "options": [
                    "Ternary shorthand",
                    "Null Coalescing Operator (memberi nilai fallback jika key tidak ada atau bernilai `null`)",
                    "Spaceship comparison",
                    "Spread operator"
                ],
                "ans": 1,
                "exp": "Null coalescing (`??`) mengecek `isset` dan `!== null` secara ringkas tanpa memicu Notice/Warning Undefined array key."
            },
            {
                "q": "Kapan fungsi `session_start();` harus dipanggil pada skrip PHP?",
                "options": [
                    "Di paling akhir sebelum `</html>`",
                    "Sebelum ada output HTML/teks atau spasi apapun dikirim ke browser",
                    "Hanya saat pengguna logout",
                    "Setelah memanggil `setcookie` di footer"
                ],
                "ans": 1,
                "exp": "Session memakai header HTTP `Set-Cookie`, sehingga wajib dipanggil sebelum output body dikirim."
            },
            {
                "q": "Di PHP 8+, fitur *Match Expression* (`match ($status) { 200 => 'OK', default => 'Err' }`) lebih unggul dari `switch` biasa karena:",
                "options": [
                    "Melakukan perbandingan longgar (`==`)",
                    "Menggunakan perbandingan ketat (`===`), mengembalikan nilai langsung, dan tidak butuh `break` (anti fall-through)",
                    "Hanya bekerja untuk string",
                    "Otomatis menulis log ke file"
                ],
                "ans": 1,
                "exp": "`match` jauh lebih ringkas, type-safe (`===`), dan bebas bug lupa menulis `break`."
            },
            {
                "q": "Superglobal manakah yang berisi metadata file yang diunggah melalui `<form enctype='multipart/form-data'>`?",
                "options": [
                    "$_POST",
                    "$_FILES",
                    "$_UPLOAD",
                    "$_REQUEST"
                ],
                "ans": 1,
                "exp": "`$_FILES['field_name']` menyimpan `name`, `tmp_name`, `size`, `type`, dan kode `error` unggahan."
            },
            {
                "q": "Untuk mengirim respons JSON berstatus HTTP 400 dari endpoint API PHP, urutan yang tepat adalah:",
                "options": [
                    "header('Content-Type: application/json'); http_response_code(400); echo json_encode(['error' => 'Invalid']);",
                    "echo json_encode(['error']); header('HTTP 400');",
                    "return 400;",
                    "die('JSON 400');"
                ],
                "ans": 0,
                "exp": "Atur HTTP response code dan header sebelum mencetak string `json_encode()` ke output."
            },
            {
                "q": "Apa fungsi modifier visibilitas `protected` pada properti atau method class OOP PHP?",
                "options": [
                    "Hanya bisa diakses dari luar class",
                    "Dapat diakses oleh class itu sendiri dan seluruh class turunannya (`extends`), tetapi tidak dari luar",
                    "Dapat diakses bebas dari semua file",
                    "Tidak dapat dioverride oleh child class"
                ],
                "ans": 1,
                "exp": "`private` terbatas di class sendiri; `protected` membuka akses ke pewarisan (`extends`); `public` terbuka untuk semua."
            },
            {
                "q": "Dalam Composer & PSR-4 pada proyek PHP modern, file apa yang mendefinisikan dependensi library dan aturan autoloading namespace?",
                "options": [
                    "package.json",
                    "composer.json",
                    "php.ini",
                    "autoload.xml"
                ],
                "ans": 1,
                "exp": "`composer.json` mengelola paket pihak ketiga dan mapping namespace ke direktori `src/` atau `app/`."
            },
            {
                "q": "Untuk mengarahkan pengguna ke halaman lain via PHP menggunakan header HTTP tanpa menunggu meta refresh, sintaks tepat yang diikuti `exit;` adalah:",
                "options": [
                    "redirect('login.php');",
                    "header('Location: login.php'); exit;",
                    "goto('login.php');",
                    "window.location('login.php');"
                ],
                "ans": 1,
                "exp": "`header('Location: ...'); exit;` wajib disertai `exit` agar sisa kode sensitif di bawahnya tidak ikut dieksekusi server."
            },
            {
                "q": "Manakah pernyataan paling akurat tentang `array_map()` vs `array_filter()` di PHP?",
                "options": [
                    "`array_map` mengubah setiap elemen array sesuai fungsi callback; `array_filter` menyaring elemen berdasarkan kondisi true/false",
                    "Keduanya mengurutkan array secara alfabetis",
                    "`array_filter` selalu menghapus key array",
                    "`array_map` tidak dapat menerima arrow function `fn($x) => ...`"
                ],
                "ans": 0,
                "exp": "`array_map` mentransformasi nilai elemen; `array_filter` menyeleksi elemen yang memenuhi predikat."
            },
            {
                "q": "Apa fungsi kata kunci `namespace` dalam pengembangan aplikasi PHP skala menengah-besar?",
                "options": [
                    "Mempercepat query MySQL",
                    "Mengelompokkan class/fungsi agar terhindar dari bentrok nama yang sama antar modul atau library pihak ketiga",
                    "Menghapus cache OPCache",
                    "Mengamankan file `.env`"
                ],
                "ans": 1,
                "exp": "Namespace mencegah tabrakan nama class (misal `App\\Models\\User` vs `Vendor\\Auth\\User`)."
            },
            {
                "q": "Mengapa file kredensial database atau API key sebaiknya disimpan di `.env` (dan tidak di-commit ke Git) daripada di-hardcode di kode PHP?",
                "options": [
                    "Agar PHP berjalan lebih lambat",
                    "Untuk memisahkan rahasia konfigurasi per environment (lokal vs produksi) dan mencegah kebocoran password di repositori Git",
                    "Karena PHP tidak mendukung string password",
                    "Agar CSS lebih rapi"
                ],
                "ans": 1,
                "exp": "Menyimpan secret di `.env` melindungi kredensial saat kode di-push ke GitHub publik maupun kolaborasi tim."
            },
            {
                "q": "Jika ingin memvalidasi format email di PHP sebelum query atau kirim mail, fungsi filter bawaan yang tepat adalah:",
                "options": [
                    "filter_var($email, FILTER_VALIDATE_EMAIL)",
                    "preg_match('/@/', $email)",
                    "is_email($email)",
                    "validate_string($email)"
                ],
                "ans": 0,
                "exp": "`filter_var(..., FILTER_VALIDATE_EMAIL)` memeriksa validitas struktur email secara standar RFC."
            },
            {
                "q": "Dalam penanganan error di PHP 8, blok `try { ... } catch (Throwable $e) { ... } finally { ... }` berarti blok `finally` akan:",
                "options": [
                    "Hanya jalan jika tidak ada error",
                    "Hanya jalan jika terjadi error fatal",
                    "Selalu dieksekusi baik terjadi exception maupun sukses, ideal untuk menutup koneksi atau resource",
                    "Mengulang blok `try` sekali lagi"
                ],
                "ans": 2,
                "exp": "Blok `finally` menjamin kode pembersihan selalu dijalankan sebelum keluar dari blok `try/catch`."
            },
            {
                "q": "Di PHP OOP, fungsi khusus yang otomatis dipanggil sesaat setelah objek diinstansiasi (`new Kelas(...)`) adalah:",
                "options": [
                    "__init()",
                    "__construct()",
                    "__start()",
                    "constructor()"
                ],
                "ans": 1,
                "exp": "Magic method `__construct()` menginisialisasi properti atau dependency injection saat objek dibuat."
            },
            {
                "q": "Apa perbedaan `PDO::FETCH_ASSOC` dan `PDO::FETCH_OBJ` saat membaca baris hasil query?",
                "options": [
                    "`FETCH_ASSOC` mengembalikan array asosiatif (`$row['nama']`), sedangkan `FETCH_OBJ` mengembalikan objek anonim (`$row->nama`)",
                    "`FETCH_OBJ` hanya membaca kolom pertama",
                    "`FETCH_ASSOC` mengembalikan JSON string langsung",
                    "Keduanya identik sintaks aksesnya"
                ],
                "ans": 0,
                "exp": "Keduanya populer di PHP; `FETCH_ASSOC` diakses sebagai array asosiatif dan `FETCH_OBJ` sebagai object property."
            },
            {
                "q": "Mengapa penggunaan `token CSRF` pada form POST PHP penting?",
                "options": [
                    "Untuk mempercepat upload gambar",
                    "Memastikan permintaan POST benar-benar berasal dari form sah di aplikasi sendiri, bukan disusupkan oleh situs berbahaya lain menggunakan session user yang sedang aktif",
                    "Untuk mengenkripsi koneksi HTTPS",
                    "Untuk mencegah spam bot registrasi saja"
                ],
                "ans": 1,
                "exp": "Cross-Site Request Forgery (CSRF) dicegah dengan token acak per sesi/form yang diverifikasi memakai `hash_equals()`."
            }
        ],
        "exam_question_count": 15
    },
    "sql": {
        "title": "Sertifikat Kompetensi Database SQL & Relational Architecture",
        "code": "SQL",
        "course_id": "sql",
        "type": "course",
        "price": 19000,
        "original_price": 49000,
        "duration_minutes": 15,
        "passing_score": 70,
        "competencies": "ANSI SQL Queries, Relational Joins (INNER, LEFT, RIGHT), Aggregate Functions & Grouping (HAVING), Data Integrity & Constraints, Database Indexing, ACID Transactions",
        "questions": [
            {
                "q": "Klausa SQL manakah yang digunakan untuk menyaring data agregat yang dihasilkan setelah pengelompokan `GROUP BY`?",
                "options": [
                    "WHERE",
                    "HAVING",
                    "FILTER",
                    "ORDER BY"
                ],
                "ans": 1,
                "exp": "WHERE menyaring baris individual sebelum diagregasi, sedangkan HAVING menyaring kelompok data hasil fungsi agregasi setelah GROUP BY."
            },
            {
                "q": "Perbedaan hasil antara `INNER JOIN` dan `LEFT JOIN` adalah:",
                "options": [
                    "INNER JOIN menampilkan semua baris dari tabel kiri terlepas ada kecocokan atau tidak",
                    "INNER JOIN hanya menampilkan baris yang memiliki nilai cocok di kedua tabel, sedangkan LEFT JOIN menampilkan semua baris tabel kiri dan mengisi NULL pada tabel kanan jika tidak cocok",
                    "LEFT JOIN menghapus baris duplikat secara otomatis",
                    "INNER JOIN hanya dapat digunakan pada primary key bertipe integer"
                ],
                "ans": 1,
                "exp": "LEFT JOIN mempertahankan seluruh data dari tabel sebelah kiri dan memadankan nilai tabel kanan atau mengembalikan NULL jika tiada relasi."
            },
            {
                "q": "Perintah DDL manakah yang digunakan untuk menghapus seluruh isi data sebuah tabel secara cepat dan mengulang nilai auto-increment ke angka 1?",
                "options": [
                    "DELETE FROM table_name;",
                    "TRUNCATE TABLE table_name;",
                    "DROP TABLE table_name;",
                    "REMOVE TABLE table_name;"
                ],
                "ans": 1,
                "exp": "TRUNCATE TABLE mengosongkan seluruh baris tabel secara cepat tanpa pencatatan logging per-baris dan me-reset sequence/auto-increment."
            },
            {
                "q": "Fungsi agregasi SQL manakah yang menghitung total jumlah baris data yang ada pada sebuah query?",
                "options": [
                    "SUM()",
                    "COUNT()",
                    "TOTAL()",
                    "ROWS()"
                ],
                "ans": 1,
                "exp": "COUNT() mengembalikan jumlah record atau nilai non-null yang sesuai kriteria query."
            },
            {
                "q": "Dalam pencarian dengan operator `LIKE`, karakter wildcard manakah yang mewakili nol atau lebih karakter sembarang?",
                "options": [
                    "_",
                    "%",
                    "*",
                    "?"
                ],
                "ans": 1,
                "exp": "Simbol persen (%) mewakili deretan nol, satu, atau banyak karakter bebas, sedangkan garis bawah (_) mewakili tepat satu karakter tunggal."
            },
            {
                "q": "Apa keuntungan dan potensi kerugian penggunaan Index pada kolom tabel database relasional?",
                "options": [
                    "Mempercepat query SELECT secara signifikan, namun dapat memperlambat proses INSERT/UPDATE/DELETE dan memakan ruang disk tambahan",
                    "Mengurangi ukuran memori database hingga 50%",
                    "Menghapus kebutuhan normalisasi database",
                    "Membuat data tabel terenkripsi secara otomatis"
                ],
                "ans": 0,
                "exp": "Index membuat struktur B-Tree yang mempercepat pencarian (SELECT), tetapi memerlukan overhead pemeliharaan saat data dimodifikasi (CUD)."
            },
            {
                "q": "Manakah perbedaan utama antara constraint `PRIMARY KEY` dan `UNIQUE KEY`?",
                "options": [
                    "Tabel dapat memiliki banyak PRIMARY KEY tetapi hanya satu UNIQUE KEY",
                    "PRIMARY KEY tidak memperbolehkan nilai NULL sama sekali, sedangkan UNIQUE KEY memperbolehkan nilai NULL (tergantung DBMS)",
                    "UNIQUE KEY tidak dapat dihubungkan sebagai Foreign Key",
                    "PRIMARY KEY hanya berlaku untuk kolom tipe teks"
                ],
                "ans": 1,
                "exp": "Sebuah tabel hanya memiliki satu PRIMARY KEY dan kolomnya wajib NOT NULL, sedangkan UNIQUE KEY menjamin keunikan dan dapat mengizinkan nilai NULL."
            },
            {
                "q": "Klausa SQL manakah di MySQL/PostgreSQL yang digunakan untuk membatasi jumlah data yang diambil ke peramban (misalnya hanya 10 data teratas)?",
                "options": [
                    "TOP 10",
                    "LIMIT 10",
                    "ROWNUM <= 10",
                    "FETCH 10 ONLY"
                ],
                "ans": 1,
                "exp": "LIMIT digunakan dalam dialek MySQL, SQLite, dan PostgreSQL untuk membatasi jumlah record output."
            },
            {
                "q": "Dalam mekanisme Transaksi Database (ACID), perintah apakah yang digunakan untuk membatalkan seluruh operasi query jika terjadi kegagalan sistem sebelum tersimpan permanen?",
                "options": [
                    "COMMIT",
                    "ROLLBACK",
                    "REVERT",
                    "CANCEL"
                ],
                "ans": 1,
                "exp": "ROLLBACK mengembalikan status database ke posisi awal sebelum transaksi dimulai jika ada query yang gagal."
            },
            {
                "q": "Bentuk Normal Pertama (1NF) dalam normalisasi database relasional mensyaratkan bahwa:",
                "options": [
                    "Setiap kolom harus memiliki nilai tunggal yang atomik (tidak boleh ada multivalue/array) dan setiap baris harus unik",
                    "Seluruh kolom non-key harus bergantung secara fungsional penuh pada primary key",
                    "Tidak boleh ada dependensi transitif antar kolom",
                    "Tabel harus memiliki minimal 3 relasi foreign key"
                ],
                "ans": 0,
                "exp": "1NF mensyaratkan setiap sel data bersifat atomik (tidak dapat dibagi lagi) dan tidak memiliki repeating groups."
            },
            {
                "q": "Urutan logika klausa penulisan perintah `SELECT` yang benar dalam SQL standar adalah:",
                "options": [
                    "SELECT -> WHERE -> FROM -> GROUP BY -> ORDER BY",
                    "SELECT -> FROM -> WHERE -> GROUP BY -> HAVING -> ORDER BY -> LIMIT",
                    "FROM -> SELECT -> ORDER BY -> WHERE",
                    "SELECT -> GROUP BY -> WHERE -> FROM"
                ],
                "ans": 1,
                "exp": "Sintaks SQL mewajibkan `SELECT ... FROM ... WHERE ... GROUP BY ... HAVING ... ORDER BY ... LIMIT`."
            },
            {
                "q": "Apa perbedaan paling penting antara `WHERE` dan `HAVING` dalam kueri agregasi?",
                "options": [
                    "`WHERE` menyaring baris sebelum dikelompokkan (`GROUP BY`), sedangkan `HAVING` menyaring kelompok hasil fungsi agregat (seperti `COUNT`, `SUM`)",
                    "`HAVING` tidak boleh dipakai bersama `GROUP BY`",
                    "`WHERE` lebih lambat dari `HAVING` tanpa alasan",
                    "Keduanya sama persis dan dapat ditukar kapan saja"
                ],
                "ans": 0,
                "exp": "`WHERE` tidak dapat mengevaluasi fungsi agregat seperti `SUM(total) > 100000`, untuk itu wajib memakai `HAVING`."
            },
            {
                "q": "Jenis JOIN manakah yang mengembalikan SELURUH baris dari tabel kiri, serta pasangan data yang cocok dari tabel kanan (atau `NULL` jika tidak ada pasangan)?",
                "options": [
                    "INNER JOIN",
                    "LEFT JOIN",
                    "RIGHT JOIN",
                    "CROSS JOIN"
                ],
                "ans": 1,
                "exp": "`LEFT JOIN` mempertahankan semua record di tabel sebelah kiri walau belum punya relasi di tabel kanan."
            },
            {
                "q": "Untuk mengambil nilai unik (menghilangkan baris duplikat) pada kolom `kota` dari tabel `pelanggan`, kata kunci yang tepat adalah:",
                "options": [
                    "SELECT UNIQUE kota FROM pelanggan;",
                    "SELECT DISTINCT kota FROM pelanggan;",
                    "SELECT ONLY kota FROM pelanggan;",
                    "SELECT GROUP kota FROM pelanggan;"
                ],
                "ans": 1,
                "exp": "`DISTINCT` menyaring hasil duplikat pada kolom yang dipilih."
            },
            {
                "q": "Apa bahaya menjalankan query `DELETE FROM users;` atau `UPDATE users SET role='admin';` tanpa klausa `WHERE`?",
                "options": [
                    "Database menolak menjalankan perintah",
                    "Seluruh baris di dalam tabel `users` akan ikut terhapus atau tertimpa sekaligus!",
                    "Hanya baris pertama yang berubah",
                    "Tabel otomatis ter-backup dulu"
                ],
                "ans": 1,
                "exp": "Tanpa `WHERE`, perintah `UPDATE` dan `DELETE` berlaku ke 100% isi tabel."
            },
            {
                "q": "Kapan Anda sebaiknya menambahkan `INDEX` pada sebuah kolom di MySQL?",
                "options": [
                    "Pada setiap kolom teks panjang agar ukuran database bertambah",
                    "Pada kolom yang sering dipakai untuk pencarian (`WHERE`), pengurutan (`ORDER BY`), atau penggabungan (`JOIN`) seperti `email` atau `foreign_key`",
                    "Hanya pada tabel berjumlah 5 baris",
                    "Agar perintah `INSERT` menjadi lebih cepat"
                ],
                "ans": 1,
                "exp": "Index mempercepat pembacaan/pencarian secara drastis (seperti daftar isi buku), walau sedikit menambah overhead saat write."
            },
            {
                "q": "Dalam transaksi database ACID (`START TRANSACTION ... COMMIT / ROLLBACK`), kapan perintah `ROLLBACK` dipanggil?",
                "options": [
                    "Saat transaksi pembayaran berhasil sempurna",
                    "Ketika salah satu langkah gagal (misal saldo sudah terpotong tapi input order gagal) agar seluruh perubahan dibatalkan kembali ke kondisi awal yang konsisten",
                    "Untuk menghapus struktur tabel permanen",
                    "Untuk menambah kolom baru"
                ],
                "ans": 1,
                "exp": "`ROLLBACK` membatalkan perubahan setengah jalan dalam transaksi demi menjaga integritas data."
            },
            {
                "q": "Apa perbedaan mendasar antara perintah `DELETE`, `TRUNCATE`, dan `DROP TABLE`?",
                "options": [
                    "`DELETE` menghapus baris selektif (bisa `WHERE` & di-rollback), `TRUNCATE` mengosongkan seluruh isi tabel cepat & reset auto-increment, `DROP TABLE` menghapus seluruh struktur tabel sekaligus datanya",
                    "Semuanya mengembalikan ruang dengan cara sama",
                    "`DROP TABLE` hanya menghapus isi barisnya saja",
                    "`TRUNCATE` dapat memakai klausa `WHERE`"
                ],
                "ans": 0,
                "exp": "`DROP` menghancurkan definisi skema tabel itu sendiri; `DELETE` dan `TRUNCATE` menyisakan struktur tabel tetap ada."
            },
            {
                "q": "Operator `LIKE '%@gmail.com'` pada kondisi `WHERE email LIKE '%@gmail.com'` berarti:",
                "options": [
                    "Email harus persis berbunyi '@gmail.com'",
                    "Email diakhiri teks '@gmail.com' dengan karakter bebas apa saja di depannya",
                    "Email diawali '@gmail.com'",
                    "Email tidak boleh memakai Gmail"
                ],
                "ans": 1,
                "exp": "Wildcard `%` mewakili nol atau lebih karakter apa saja sebelum `@gmail.com`."
            },
            {
                "q": "Manakah tipe relasi database yang membutuhkan satu *tabel perantara (junction/pivot table)* untuk memodelkan hubungan seperti Mahasiswa dan Mata Kuliah?",
                "options": [
                    "One-to-One (1:1)",
                    "One-to-Many (1:N)",
                    "Many-to-Many (M:N)",
                    "Self-Referencing (1:0)"
                ],
                "ans": 2,
                "exp": "Relasi Many-to-Many di RDBMS selalu dipecah menjadi dua relasi 1:N melalui tabel penghubung (mis. `krs`)."
            },
            {
                "q": "Fungsi agregat manakah yang menghitung rata-rata nilai numerik suatu kolom di SQL?",
                "options": [
                    "MEAN()",
                    "AVG()",
                    "MEDIAN()",
                    "SUM_DIV()"
                ],
                "ans": 1,
                "exp": "`AVG(kolom)` menghitung nilai rata-rata seluruh baris bukan-NULL pada kolom tersebut."
            },
            {
                "q": "Bagaimana cara memeriksa apakah kolom `tanggal_lulus` bernilai kosong (`NULL`) dalam SQL yang benar?",
                "options": [
                    "WHERE tanggal_lulus = NULL",
                    "WHERE tanggal_lulus IS NULL",
                    "WHERE tanggal_lulus == ''",
                    "WHERE NULL(tanggal_lulus)"
                ],
                "ans": 1,
                "exp": "Dalam logika 3-nilai SQL, membandingkan dengan `= NULL` selalu menghasilkan Unknown; harus memakai `IS NULL` atau `IS NOT NULL`."
            },
            {
                "q": "Jika ingin mengambil 5 produk termahal dari tabel `produk`, kueri paling tepat adalah:",
                "options": [
                    "SELECT * FROM produk ORDER BY harga DESC LIMIT 5;",
                    "SELECT * FROM produk ORDER BY harga ASC LIMIT 5;",
                    "SELECT TOP 5 harga FROM produk;",
                    "SELECT * FROM produk LIMIT 5 WHERE harga MAX;"
                ],
                "ans": 0,
                "exp": "`ORDER BY harga DESC` mengurutkan dari harga tertinggi ke terendah lalu `LIMIT 5` membatasinya 5 baris."
            },
            {
                "q": "Apa fungsi constraint `FOREIGN KEY ... ON DELETE CASCADE`?",
                "options": [
                    "Melarang penghapusan data selamanya",
                    "Jika data induk dihapus, baris anak yang mereferensikannya di tabel lain ikut terhapus otomatis agar tidak ada orphan records",
                    "Menyalin data ke server cadangan",
                    "Mengubah tipe kolom menjadi INT"
                ],
                "ans": 1,
                "exp": "`ON DELETE CASCADE` menjaga integritas referensial dengan membersihkan child rows saat parent dihapus."
            },
            {
                "q": "Klausa `BETWEEN 100 AND 500` dalam SQL bersifat:",
                "options": [
                    "Eksklusif (tidak termasuk 100 dan 500)",
                    "Inklusif (mencakup nilai 100, di antaranya, hingga 500)",
                    "Hanya berlaku untuk string teks",
                    "Sama dengan `< 500` saja"
                ],
                "ans": 1,
                "exp": "`BETWEEN a AND b` ekuivalen dengan `>= a AND <= b`."
            },
            {
                "q": "Untuk mengganti nama kolom tampilan sementara pada hasil output `SELECT` tanpa mengubah struktur tabel asli, kita menggunakan:",
                "options": [
                    "RENAME COLUMN",
                    "Alias dengan kata kunci `AS` (mis. `COUNT(*) AS total_siswa`)",
                    "MODIFY FIELD",
                    "LABEL AS"
                ],
                "ans": 1,
                "exp": "Alias `AS` memperjelas nama kolom hasil kueri agregat atau JOIN."
            },
            {
                "q": "Dalam normalisasi database relasional, tujuan utama Bentuk Normal Ketiga (3NF) adalah:",
                "options": [
                    "Menumpuk seluruh data ke 1 tabel raksasa agar tidak perlu JOIN",
                    "Menghilangkan ketergantungan transitif antar kolom non-kunci sehingga menghindari redundansi dan anomali update",
                    "Menghapus Primary Key di semua tabel",
                    "Mengubah semua teks menjadi angka"
                ],
                "ans": 1,
                "exp": "3NF memastikan setiap atribut non-key bergantung penuh hanya pada Primary Key, bukan pada atribut non-key lain."
            },
            {
                "q": "Perbedaan tipe kolom `VARCHAR(100)` dan `CHAR(100)` di MySQL adalah:",
                "options": [
                    "`VARCHAR` menyimpan panjang dinamis sesuai panjang teks aktual + overhead kecil; `CHAR` selalu memesan panjang tetap 100 karakter",
                    "`CHAR` mendukung teks tak terbatas hingga 4GB",
                    "`VARCHAR` hanya untuk angka",
                    "Tidak ada perbedaan penyimpanan"
                ],
                "ans": 0,
                "exp": "`CHAR` cocok untuk kode panjang tetap (seperti kode pos/ISO), sedangkan `VARCHAR` lebih hemat ruang untuk nama atau alamat."
            },
            {
                "q": "Perintah SQL untuk menampilkan jumlah pesanan per `user_id` hanya bagi pengguna yang memiliki lebih dari 3 pesanan adalah:",
                "options": [
                    "SELECT user_id, COUNT(*) FROM orders GROUP BY user_id HAVING COUNT(*) > 3;",
                    "SELECT user_id, COUNT(*) FROM orders WHERE COUNT(*) > 3;",
                    "SELECT user_id FROM orders GROUP BY COUNT(*) > 3;",
                    "SELECT COUNT(user_id) > 3 FROM orders;"
                ],
                "ans": 0,
                "exp": "Kelompokkan dulu per `user_id` lalu saring jumlah per grupnya menggunakan `HAVING COUNT(*) > 3`."
            },
            {
                "q": "Untuk menyalin atau menyisipkan baris baru dan memperbarui kolom tertentu secara otomatis jika Primary/Unique Key bentrok di MySQL, digunakan klausa:",
                "options": [
                    "INSERT IGNORE ... ONLY",
                    "INSERT INTO ... ON DUPLICATE KEY UPDATE ...",
                    "UPSERT FORCE ...",
                    "REPLACE WITHOUT KEY ..."
                ],
                "ans": 1,
                "exp": "`ON DUPLICATE KEY UPDATE` menjadi pola upsert aman bawaan MySQL tanpa menghapus ID lama seperti `REPLACE`."
            }
        ],
        "exam_question_count": 15
    },
    "flutter": {
        "title": "Sertifikat Kompetensi Mobile Apps Flutter & Dart",
        "code": "FLT",
        "course_id": "flutter",
        "type": "course",
        "price": 19000,
        "original_price": 49000,
        "duration_minutes": 15,
        "passing_score": 70,
        "competencies": "Dart 3 OOP & Null Safety, Flutter Widget Architecture (Stateless vs Stateful), Reactive UI & setState(), Material Design & Scaffold, Navigation & Routing, HTTP API Integration with FutureBuilder",
        "questions": [
            {
                "q": "Perbedaan paling mendasar antara StatelessWidget dan StatefulWidget dalam arsitektur Flutter adalah:",
                "options": [
                    "StatelessWidget hanya untuk teks, sedangkan StatefulWidget untuk gambar",
                    "StatelessWidget bersifat statis dan datanya tidak dapat berubah saat runtime setelah dibangun, sedangkan StatefulWidget memiliki State internal yang dapat berubah secara dinamis merespons interaksi pengguna",
                    "StatefulWidget tidak dapat dirender di platform iOS",
                    "StatelessWidget membutuhkan izin root perangkat"
                ],
                "ans": 1,
                "exp": "StatelessWidget adalah widget immutable tanpa state internal dinamis, sedangkan StatefulWidget mempertahankan state yang dapat dimutasi sepanjang siklus hidupnya."
            },
            {
                "q": "Metode manakah yang wajib dipanggil di dalam State sebuah StatefulWidget untuk memberitahu framework Flutter agar merender ulang (rebuild) antarmuka UI?",
                "options": [
                    "notifyListeners()",
                    "setState(() { ... })",
                    "rebuildUI()",
                    "updateState()"
                ],
                "ans": 1,
                "exp": "setState memberitahu framework Flutter bahwa kondisi internal widget telah berubah, memicu eksekusi ulang method build() untuk memperbarui tampilan layar."
            },
            {
                "q": "File konfigurasi manakah pada proyek Flutter yang digunakan untuk mengatur dependensi pustaka pihak ketiga, aset gambar, dan versi aplikasi?",
                "options": [
                    "config.xml",
                    "pubspec.yaml",
                    "flutter.json",
                    "build.gradle"
                ],
                "ans": 1,
                "exp": "pubspec.yaml adalah file manifest utama proyek Flutter dan Dart untuk mengelola packages, fonts, dan assets."
            },
            {
                "q": "Widget layout dasar manakah di Flutter yang menyusun elemen-elemen anaknya secara berurutan dari atas ke bawah (vertikal)?",
                "options": [
                    "Row",
                    "Column",
                    "Stack",
                    "Wrap"
                ],
                "ans": 1,
                "exp": "Column menyusun daftar widget anak di sepanjang sumbu vertikal, sedangkan Row menyusunnya secara horizontal."
            },
            {
                "q": "Widget standar Material Design apakah yang menyediakan kerangka visual dasar seperti AppBar, Drawer, FloatingActionButton, dan Body?",
                "options": [
                    "Container",
                    "Scaffold",
                    "Card",
                    "MaterialApp"
                ],
                "ans": 1,
                "exp": "Scaffold mengimplementasikan struktur layout visual Material Design dasar yang menyediakan slot AppBar, Body, BottomNavigationBar, dan FAB."
            },
            {
                "q": "Perintah manakah yang digunakan untuk berpindah ke rute halaman baru di Flutter dengan menumpuk halaman tersebut di atas navigation stack?",
                "options": [
                    "Navigator.push(context, MaterialPageRoute(builder: (context) => DetailPage()))",
                    "Navigator.go(context, DetailPage())",
                    "Route.open(DetailPage())",
                    "context.navigate(DetailPage())"
                ],
                "ans": 0,
                "exp": "Navigator.push menambahkan rute baru ke atas tumpukan navigasi yang dikelola oleh Navigator."
            },
            {
                "q": "Widget manakah yang paling direkomendasikan dan efisien untuk menampilkan daftar ribuan data secara dinamis tanpa membebani memori smartphone?",
                "options": [
                    "SingleChildScrollView + Column",
                    "ListView.builder",
                    "Table",
                    "Wrap.builder"
                ],
                "ans": 1,
                "exp": "ListView.builder membuat widget anak hanya saat item tersebut mendekati layar yang terlihat (lazy loading / on-demand recycling)."
            },
            {
                "q": "Widget manakah yang secara khusus dirancang untuk menangani pembangunan antarmuka berdasarkan status asinkron dari sebuah objek Future (seperti response HTTP REST API)?",
                "options": [
                    "StreamBuilder",
                    "FutureBuilder",
                    "AsyncView",
                    "PromiseBuilder"
                ],
                "ans": 1,
                "exp": "FutureBuilder mengamati proses objek Future dan membangun UI berdasarkan ConnectionState (waiting, done, atau error)."
            },
            {
                "q": "Dalam fitur Sound Null Safety bahasa Dart, simbol tanda tanya (?) setelah nama tipe data (misal: `String? name`) mengindikasikan bahwa:",
                "options": [
                    "Variabel tersebut bertipe boolean",
                    "Variabel tersebut dapat menerima nilai null (nullable)",
                    "Variabel tersebut bersifat konstan",
                    "Variabel tersebut belum dikompilasi"
                ],
                "ans": 1,
                "exp": "Tanda tanya (?) menandai tipe nullable yang mengizinkan variabel tersebut memiliki kemungkinan bernilai null secara eksplisit."
            },
            {
                "q": "Filosofi desain utama dalam pengembangan aplikasi dengan Flutter yang membedakannya dari framework lain adalah:",
                "options": [
                    "Everything is a Widget (Segala elemen antarmuka, layout, hingga padding adalah widget deklaratif)",
                    "Kompilasi kode hanya dilakukan via JavaScript Web View",
                    "Tidak memerlukan bahasa pemrograman khusus",
                    "Harus menulis dua basis kode terpisah untuk iOS dan Android"
                ],
                "ans": 0,
                "exp": "Flutter menerapkan prinsip \"Everything is a widget\", di mana struktur, gaya visual, animasi, dan perataan tersusun dari komposisi widget deklaratif."
            },
            {
                "q": "Di bahasa Dart 3 (Sound Null Safety), perbedaan antara `String nama` dan `String? nama` adalah:",
                "options": [
                    "`String` tidak pernah boleh bernilai `null`, sedangkan `String?` bersifat nullable (boleh `null`)",
                    "`String?` hanya dipakai di iOS",
                    "`String` dapat diisi angka langsung",
                    "Tidak ada perbedaan saat compile"
                ],
                "ans": 0,
                "exp": "Tanda tanya `?` menandai tipe nullable secara eksplisit sehingga mencegah NullPointerException di runtime."
            },
            {
                "q": "Fungsi `Key` (seperti `ValueKey` atau `ObjectKey`) pada item di dalam `ListView.builder` Flutter berguna untuk:",
                "options": [
                    "Mengenkripsi isi list",
                    "Membantu Flutter mempertahankan state yang tepat pada setiap item widget saat urutan item berubah, ditambah, atau dihapus",
                    "Menghubungkan Flutter ke Firebase",
                    "Mengubah font menjadi bold"
                ],
                "ans": 1,
                "exp": "Widget Tree dan Element Tree mencocokkan widget berdasarkan tipe dan Key-nya saat rebuild terjadi."
            },
            {
                "q": "Widget layout manakah yang membuat widget anaknya mengisi ruang kosong tersisa di dalam `Row` atau `Column`?",
                "options": [
                    "Container",
                    "Expanded",
                    "Align",
                    "Padding"
                ],
                "ans": 1,
                "exp": "`Expanded` memberi faktor flex agar anak merentang mengisi ruang sisa main-axis dan mencegah overflow teks panjang."
            },
            {
                "q": "Kapan sebaiknya memakai `ListView.builder()` dibanding `ListView(children: [...])` biasa?",
                "options": [
                    "Saat jumlah data hanya 2 item statis",
                    "Saat menampilkan daftar data panjang atau dinamis dari API agar widget dirender secara lazy hanya yang terlihat di layar",
                    "Saat tidak ingin bisa di-scroll",
                    "Hanya untuk gambar PNG"
                ],
                "ans": 1,
                "exp": "`ListView.builder` me-recycle dan membangun item sesuai viewport scroll sehingga jauh lebih hemat RAM & baterai."
            },
            {
                "q": "Pada `StatefulWidget`, siklus hidup (`initState()`) dijalankan kapan?",
                "options": [
                    "Setiap kali `setState()` dipanggil",
                    "Tepat satu kali saat objek `State` pertama kali dibuat dan dimasukkan ke tree, sebelum `build()` pertama",
                    "Saat pengguna menutup aplikasi saja",
                    "Setiap 60 frame per detik"
                ],
                "ans": 1,
                "exp": "`initState()` adalah tempat ideal untuk inisialisasi controller atau memanggil request API awal satu kali."
            },
            {
                "q": "Apa peran `dispose()` di dalam `StatefulWidget` ketika mengelola `TextEditingController` atau `AnimationController`?",
                "options": [
                    "Menjalankan ulang animasi dari awal",
                    "Membersihkan resource listener & memori ketika halaman/widget ditutup agar tidak terjadi memory leak",
                    "Menyimpan data ke SharedPreferences",
                    "Mengirim state ke server"
                ],
                "ans": 1,
                "exp": "Selalu panggil `controller.dispose()` di dalam method `dispose()` sebelum `super.dispose()`."
            },
            {
                "q": "Operator `await` pada Dart hanya dapat digunakan di dalam fungsi yang ditandai `async` dan biasanya mengembalikan tipe:",
                "options": [
                    "StreamBuilder",
                    "Future<T>",
                    "Widget",
                    "BuildContext"
                ],
                "ans": 1,
                "exp": "Operasi asinkron satu hasil di Dart direpresentasikan oleh `Future<T>` (serupa Promise di JavaScript)."
            },
            {
                "q": "Untuk berpindah ke halaman baru dengan menumpuknya di atas tumpukan layar saat ini menggunakan Navigator standar, method yang dipakai adalah:",
                "options": [
                    "Navigator.pop(context)",
                    "Navigator.push(context, MaterialPageRoute(...))",
                    "Navigator.exit(context)",
                    "Scaffold.move(context)"
                ],
                "ans": 1,
                "exp": "`Navigator.push()` menambah route ke stack, sedangkan `Navigator.pop()` menutup layar teratas untuk kembali."
            },
            {
                "q": "Widget apakah yang membuat elemen-elemen dapat ditumpuk saling tumpang tindih (overlay, misal badge angka di atas ikon keranjang)?",
                "options": [
                    "Row",
                    "Column",
                    "Stack",
                    "Wrap"
                ],
                "ans": 2,
                "exp": "`Stack` dipasangkan dengan `Positioned` memungkinkan penempatan elemen berlapis di sumbu Z."
            },
            {
                "q": "Apa fungsi widget `SafeArea` di Flutter?",
                "options": [
                    "Mengenkripsi penyimpanan lokal",
                    "Memberikan padding otomatis agar UI tidak tertutup notch kamera, status bar, atau home indicator layar modern",
                    "Mengunci orientasi portrait",
                    "Menonaktifkan screenshot"
                ],
                "ans": 1,
                "exp": "`SafeArea` melindungi konten agar selalu berada di area layar yang aman terlihat."
            },
            {
                "q": "Dalam state management modern seperti `Riverpod` atau `BLoC`, alasan utama memisahkan logika bisnis dari kode UI widget adalah:",
                "options": [
                    "Memperbesar ukuran APK",
                    "Membuat logika mudah diuji (Unit Test), dipelihara, dan mencegah rebuild UI berlebihan di seluruh halaman",
                    "Menghapus kebutuhan file `pubspec.yaml`",
                    "Memaksa kode memakai SQLite"
                ],
                "ans": 1,
                "exp": "Separation of concerns menjaga UI tetap ringan sementara state dan API call terkelola rapi di layer logika."
            },
            {
                "q": "Di file `pubspec.yaml`, bagian `dependencies:` digunakan untuk:",
                "options": [
                    "Menulis kode UI MaterialApp",
                    "Mendaftarkan package eksternal (seperti `http`, `dio`, `flutter_bloc`) beserta versinya agar diunduh via `flutter pub get`",
                    "Mengatur izin kamera Android",
                    "Menyimpan sertifikat Play Store"
                ],
                "ans": 1,
                "exp": "`pubspec.yaml` adalah manifest proyek Flutter untuk dependency package, aset gambar, serta custom fonts."
            },
            {
                "q": "Widget apa yang tepat ketika Anda ingin merender UI otomatis berdasarkan status loading, sukses, atau error dari sebuah `Future` API call tanpa `setState` manual?",
                "options": [
                    "StreamController",
                    "FutureBuilder",
                    "InheritedWidget",
                    "ValueListenable"
                ],
                "ans": 1,
                "exp": "`FutureBuilder` memantau `ConnectionState` dan `snapshot.hasData` / `snapshot.hasError` secara deklaratif."
            },
            {
                "q": "Bagaimana cara menjalankan perintah diagnosis di terminal untuk mengecek apakah Android SDK, Chrome, dan toolchain Flutter sudah siap?",
                "options": [
                    "flutter check",
                    "flutter doctor",
                    "flutter health",
                    "dart diagnose"
                ],
                "ans": 1,
                "exp": "`flutter doctor` mengaudit kelengkapan SDK, lisensi Android, dan simulator perangkat yang terpasang."
            },
            {
                "q": "Mengapa penggunaan konstruktor `const` (mis. `const SizedBox(height: 12)`) pada widget statis sangat dianjurkan di Flutter?",
                "options": [
                    "Agar warna berubah otomatis",
                    "Flutter dapat meng-cache instance widget compile-time tersebut dan melewatinya saat siklus rebuild frame untuk performa 60/120fps",
                    "Agar widget bisa diubah via `setState`",
                    "Karena Dart melarang widget tanpa `const`"
                ],
                "ans": 1,
                "exp": "Widget `const` hanya dibangun sekali di memori sehingga mengurangi beban garbage collection saat UI di-rebuild."
            },
            {
                "q": "Format paket rilis resmi aplikasi Android di Flutter yang kini diwajibkan untuk diunggah ke Google Play Store adalah:",
                "options": [
                    ".exe",
                    "Android App Bundle (.aab) via `flutter build appbundle`",
                    ".jar",
                    ".dmg"
                ],
                "ans": 1,
                "exp": "Google Play Store mewajibkan format `.aab` agar Play Store dapat mendistribusikan APK yang dioptimalkan tiap arsitektur perangkat."
            },
            {
                "q": "Perbedaan utama antara `Hot Reload` dan `Hot Restart` saat mengembangkan aplikasi Flutter adalah:",
                "options": [
                    "Hot Reload memperbarui tampilan UI dalam sub-detik dengan tetap mempertahankan state aplikasi saat ini, sedangkan Hot Restart mereset seluruh state ke awal (`main()`)",
                    "Hot Reload menghapus semua file di emulator",
                    "Hot Restart tidak bisa dijalankan di Android",
                    "Keduanya melakukan build ulang Gradle penuh dari nol"
                ],
                "ans": 0,
                "exp": "Hot Reload sangat cepat untuk iterasi UI, sementara Hot Restart dibutuhkan saat mengubah struktur `initState` atau variabel global."
            },
            {
                "q": "Widget manakah yang memicu aksi saat area tertentu disentuh dan memberikan efek riak air (*Material ripple effect*)?",
                "options": [
                    "GestureDetector tanpa child",
                    "InkWell (di dalam Material widget)",
                    "AbsorbPointer",
                    "IgnorePointer"
                ],
                "ans": 1,
                "exp": "`InkWell` menyediakan feedback visual ripple khas Material Design di samping callback `onTap`."
            },
            {
                "q": "Saat mendefinisikan `Form` di Flutter dengan `GlobalKey<FormState>`, widget input manakah yang mendukung properti `validator: (value) { ... }`?",
                "options": [
                    "TextField biasa",
                    "TextFormField",
                    "EditableText",
                    "RawKeyboardListener"
                ],
                "ans": 1,
                "exp": "`TextFormField` terintegrasi langsung dengan mekanisme `_formKey.currentState!.validate()` milik `Form`."
            },
            {
                "q": "Paket apa yang umum dipakai bersama `http` atau `dio` untuk menyederhanakan parsing JSON ke model kelas Dart secara otomatis dan aman tipe?",
                "options": [
                    "flutter_svg",
                    "json_serializable / freezed",
                    "path_provider",
                    "url_launcher"
                ],
                "ans": 1,
                "exp": "`json_serializable` (dan `freezed`) menghasilkan kode `fromJson`/`toJson` otomatis lewat `build_runner`."
            }
        ],
        "exam_question_count": 15
    },
    "java": {
        "title": "Sertifikat Kompetensi Pemrograman Java 21 LTS & Enterprise OOP",
        "code": "JAVA",
        "course_id": "java",
        "type": "course",
        "price": 19000,
        "original_price": 49000,
        "duration_minutes": 15,
        "passing_score": 70,
        "competencies": "Java 21 Syntax & Virtual Threads, 4 Pillars of OOP, Collections Framework (List, Map, Set), Exception Handling & Generics, JVM Memory Management, Multithreading",
        "questions": [
            {
                "q": "Empat pilar utama dalam konsep Pemrograman Berorientasi Objek (OOP) di Java adalah:",
                "options": [
                    "Compilation, Interpretation, Garbage Collection, Execution",
                    "Encapsulation, Inheritance, Polymorphism, Abstraction",
                    "Public, Private, Protected, Default",
                    "Class, Object, Method, Attribute"
                ],
                "ans": 1,
                "exp": "Empat pilar dasar OOP adalah Enkapsulasi (pembungkusan data), Pewarisan (Inheritance), Polimorfisme (banyak bentuk), dan Abstraksi."
            },
            {
                "q": "Apa arti kata kunci `static` pada sebuah method atau variabel di Java?",
                "options": [
                    "Method atau variabel tersebut tidak dapat diubah nilainya",
                    "Method atau variabel tersebut milik kelas itu sendiri dan dapat diakses langsung tanpa harus membuat objek instance terlebih dahulu",
                    "Method tersebut hanya dapat dipanggil di dalam package yang sama",
                    "Variabel tersebut dialokasikan di dalam memori Heap secara dinamis"
                ],
                "ans": 1,
                "exp": "Member static terikat ke class level, bukan instance level, sehingga dapat dipanggil langsung melalui ClassName.methodName()."
            },
            {
                "q": "Mengapa kelas `String` di Java disebut bersifat `immutable`?",
                "options": [
                    "Karena String tidak dapat dicetak ke layar",
                    "Karena sekali objek String dibuat di memori String Pool, isi karakternya tidak dapat diubah; setiap modifikasi akan menghasilkan objek String baru",
                    "Karena String tidak mendukung karakter Unicode",
                    "Karena String hanya dapat menampung maksimal 255 karakter"
                ],
                "ans": 1,
                "exp": "Immutability berarti nilai objek String tidak dapat dimodifikasi di tempat; operasi penggabungan membuat objek baru di memori."
            },
            {
                "q": "Manakah perbedaan utama antara `abstract class` dan `interface` di Java modern?",
                "options": [
                    "Interface dapat memiliki method konstruktor, sedangkan abstract class tidak",
                    "Sebuah class hanya dapat meng-extend satu abstract class (single inheritance), tetapi dapat mengimplementasikan banyak interface (multiple inheritance)",
                    "Interface tidak dapat memiliki konstanta",
                    "Abstract class tidak boleh memiliki method konkret yang memiliki implementasi body"
                ],
                "ans": 1,
                "exp": "Java mendukung multiple inheritance melalui implementasi multi-interface, namun hanya mendukung single class inheritance via extends."
            },
            {
                "q": "Dalam Java Collections Framework, struktur data manakah yang tidak memperbolehkan adanya elemen duplikat dan tidak menjamin urutan indeks?",
                "options": [
                    "ArrayList",
                    "HashSet",
                    "LinkedList",
                    "Vector"
                ],
                "ans": 1,
                "exp": "Set (seperti HashSet) menerapkan koleksi elemen unik tanpa duplikasi berdasarkan perbandingan hashCode() dan equals()."
            },
            {
                "q": "Komponen runtime manakah di dalam Java Virtual Machine (JVM) yang bertugas membersihkan memori heap dari objek-objek yang sudah tidak lagi memiliki referensi aktif?",
                "options": [
                    "Class Loader",
                    "Garbage Collector (GC)",
                    "JIT Compiler",
                    "Bytecode Verifier"
                ],
                "ans": 1,
                "exp": "Garbage Collector secara otomatis mengidentifikasi dan membebaskan memori objek yang sudah tidak terjangkau (unreachable)."
            },
            {
                "q": "Kata kunci `final` jika diterapkan pada sebuah deklarasi class memiliki efek apa?",
                "options": [
                    "Class tersebut tidak dapat diinstansiasi",
                    "Class tersebut tidak dapat diwarisi (cannot be subclassed/extended)",
                    "Semua method di dalamnya wajib static",
                    "Class tersebut menjadi thread-safe secara otomatis"
                ],
                "ans": 1,
                "exp": "Sebuah final class dicegah dari proses pewarisan/subclassing (contohnya kelas java.lang.String)."
            },
            {
                "q": "Dalam penanganan blok exception `try-catch-finally`, kapan blok `finally` akan dieksekusi?",
                "options": [
                    "Hanya jika terjadi error/exception di blok try",
                    "Hanya jika tidak ada error sama sekali",
                    "Selalu dieksekusi terlepas apakah exception terjadi atau tidak, sangat cocok untuk menutup resource (koneksi/file stream)",
                    "Hanya dieksekusi jika dipanggil oleh System.exit()"
                ],
                "ans": 2,
                "exp": "Blok finally dijamin selalu berjalan baik saat alur program normal maupun ketika terjadi exception, ideal untuk cleanup resource."
            },
            {
                "q": "Signature method manakah yang merupakan titik awal eksekusi (entry point) aplikasi Java standar?",
                "options": [
                    "public void main(String args)",
                    "public static void main(String[] args)",
                    "private static int main(String[] args)",
                    "public abstract void start(String[] args)"
                ],
                "ans": 1,
                "exp": "JVM mencari method tepat dengan tanda public static void main(String[] args) sebagai titik masuk program."
            },
            {
                "q": "Apa manfaat utama penggunaan fitur Generics (misalnya `List<String>`) dalam bahasa Java?",
                "options": [
                    "Meningkatkan keamanan tipe data saat waktu kompilasi (compile-time type safety) dan menghilangkan kebutuhan type casting eksplisit",
                    "Mempercepat proses kompilasi javac sebesar 80%",
                    "Mengubah tipe data primitif menjadi pointer memori C",
                    "Membuat kode Java dapat berjalan di browser tanpa JVM"
                ],
                "ans": 0,
                "exp": "Generics memungkinkan programmer menentukan tipe data yang valid sehingga kesalahan tipe terdeteksi saat compile time, bukan runtime ClassCastException."
            },
            {
                "q": "Apa prinsip *Write Once, Run Anywhere* (WORA) pada Java 21?",
                "options": [
                    "Kode sumber `.java` langsung dikompilasi ke instruksi Windows `.exe` saja",
                    "Kode sumber dikompilasi oleh `javac` menjadi bytecode `.class` yang dapat dijalankan oleh JVM di sistem operasi apa pun",
                    "Java hanya berjalan di dalam browser web",
                    "JVM menerjemahkan HTML menjadi Java"
                ],
                "ans": 1,
                "exp": "Java Virtual Machine (JVM) di setiap OS menerjemahkan bytecode netral platform yang sama menjadi instruksi mesin lokal."
            },
            {
                "q": "Perbedaan antara tipe primitif `int` dan kelas wrapper `Integer` di Java adalah:",
                "options": [
                    "`int` menyimpan nilai langsung di stack/memori lebih ringan dan tidak bisa `null`, sedangkan `Integer` adalah objek (bisa `null` dan dipakai di `List<Integer>`)",
                    "`Integer` hanya untuk bilangan negatif",
                    "`int` bersifat immutable object",
                    "Tidak ada perbedaan performa atau kemampuan"
                ],
                "ans": 0,
                "exp": "Collections Java seperti `ArrayList<T>` hanya menerima objek (wrapper `Integer`), bukan tipe primitif `int`."
            },
            {
                "q": "Mengapa membandingkan dua buah `String` (`s1` dan `s2`) di Java wajib memakai `s1.equals(s2)` alih-alih `s1 == s2`?",
                "options": [
                    "Karena `==` membandingkan alamat referensi objek di heap memory, sedangkan `.equals()` membandingkan isi karakter string-nya",
                    "Karena `==` tidak ada di Java",
                    "Karena `.equals()` membandingkan panjangnya saja",
                    "Karena `String` bukan objek"
                ],
                "ans": 0,
                "exp": "Dua objek `String` berbeda di heap bisa berisi huruf yang sama, sehingga `==` bernilai false namun `.equals()` bernilai true."
            },
            {
                "q": "Di antara `ArrayList` dan `HashMap<String, Integer>`, struktur data mana yang paling cepat mencari nilai berdasarkan kunci unik (key-value O(1) rata-rata)?",
                "options": [
                    "ArrayList",
                    "HashMap",
                    "LinkedList",
                    "Stack"
                ],
                "ans": 1,
                "exp": "`HashMap` mengindeks nilai dengan hash dari key sehingga operasi `get(key)` sangat cepat untuk lookup kamus/kamus ID."
            },
            {
                "q": "Di Java, jika ingin menyimpan himpunan nilai tanpa mengizinkan elemen duplikat sama sekali, antarmuka Collection yang tepat adalah:",
                "options": [
                    "List (ArrayList)",
                    "Set (HashSet)",
                    "Queue",
                    "Vector"
                ],
                "ans": 1,
                "exp": "`Set` (seperti `HashSet` atau `LinkedHashSet`) secara matematis menjamin setiap elemen bersifat unik."
            },
            {
                "q": "Apa fungsi kata kunci `final` jika diterapkan pada sebuah variabel, method, dan class di Java berturut-turut?",
                "options": [
                    "Variabel nilainya tak bisa diubah ulang, method tak bisa di-override subclass, class tak bisa diwariskan (`extends`)",
                    "Semuanya menghapus memori otomatis",
                    "Membuat kode berjalan secara parallel",
                    "Menjadikan variabel dapat diubah dari thread lain"
                ],
                "ans": 0,
                "exp": "`final` memberikan sifat konstan pada variabel, penguncian implementasi pada method, dan pencegahan inheritance pada class (mis. `String`)."
            },
            {
                "q": "Perbedaan mendasar antara `interface` dan `abstract class` di Java modern:",
                "options": [
                    "Satu class di Java hanya bisa `extends` 1 `abstract class`, namun boleh `implements` banyak `interface` sekaligus",
                    "`interface` tidak pernah boleh punya method",
                    "`abstract class` bisa langsung diinstansiasi dengan `new`",
                    "Keduanya identik 100%"
                ],
                "ans": 0,
                "exp": "`interface` mendefinisikan kontrak kemampuan ganda (multiple inheritance of type), sementara `abstract class` dipakai untuk hierarki dasar bersama."
            },
            {
                "q": "Di Java 8–21, fitur Stream API (`list.stream().filter(...).map(...).toList()`) berguna untuk:",
                "options": [
                    "Membaca file video MP4 saja",
                    "Mengolah koleksi data secara deklaratif, rantai transformasi fungsional (filter/map/reduce), dan bebas mutasi koleksi asal",
                    "Menggantikan database PostgreSQL",
                    "Mengompilasi kode C++"
                ],
                "ans": 1,
                "exp": "Stream API memungkinkan pipeline pemrosesan koleksi yang ekspresif, ringkas, dan mendukung `parallelStream()`."
            },
            {
                "q": "Pada fitur `record` yang distandarkan sejak Java 16/21 (mis. `public record Mahasiswa(String nim, String nama) {}`), manfaat utamanya adalah:",
                "options": [
                    "Membuat tabel database SQL otomatis",
                    "Menghasilkan class pembawa data immutable lengkap dengan constructor, getter, `equals()`, `hashCode()`, dan `toString()` tanpa boilerplate",
                    "Menggantikan keyword `interface`",
                    "Menjalankan aplikasi Android"
                ],
                "ans": 1,
                "exp": "`record` memangkas puluhan baris kode boilerplate DTO menjadi satu baris deklarasi ringkas."
            },
            {
                "q": "Apa fungsi kelas `Optional<T>` di Java modern?",
                "options": [
                    "Menghapus keyword `if` dari bahasa Java",
                    "Membungkus nilai kembalian method yang mungkin kosong secara eksplisit untuk mencegah `NullPointerException` tak terduga",
                    "Menjalankan perintah shell OS",
                    "Mengurutkan array secara otomatis"
                ],
                "ans": 1,
                "exp": "`Optional` memaksa pemanggil menangani kasus nilai tidak ada via `orElse()`, `orElseThrow()`, atau `ifPresent()`."
            },
            {
                "q": "Perbedaan antara `Checked Exception` (seperti `IOException`) dan `Unchecked Exception` (seperti `NullPointerException`) di Java adalah:",
                "options": [
                    "Checked exception wajib ditangani dengan `try-catch` atau dideklarasikan `throws` pada method agar lolos kompilasi",
                    "Unchecked exception wajib selalu ditulis `throws`",
                    "Checked exception hanya terjadi saat aplikasi sudah ditutup",
                    "Tidak ada kelas turunan `Throwable`"
                ],
                "ans": 0,
                "exp": "Compiler Java memaksa penanganan Checked Exception, sedangkan turunan `RuntimeException` bersifat unchecked."
            },
            {
                "q": "Apa kegunaan blok `try-with-resources` (`try (Scanner sc = new Scanner(...)) { ... }`) di Java?",
                "options": [
                    "Mengulangi loop jika gagal",
                    "Menutup resource `AutoCloseable` (seperti koneksi DB, file stream, Scanner) secara otomatis setelah blok selesai walau terjadi exception",
                    "Menjalankan thread baru otomatis",
                    "Mengubah tipe exception menjadi boolean"
                ],
                "ans": 1,
                "exp": "`try-with-resources` menggantikan pola `finally { resource.close(); }` yang rawan lupa atau bocor memori."
            },
            {
                "q": "Method `equals()` dan `hashCode()` saling berhubungan erat dalam kontrak Java, yaitu:",
                "options": [
                    "Jika dua objek sama menurut `equals()`, maka nilai `hashCode()` keduanya WAJIB sama",
                    "Jika `hashCode()` berbeda, `equals()` harus true",
                    "Keduanya hanya dipakai oleh tipe `int`",
                    "`hashCode()` hanya untuk enkripsi password"
                ],
                "ans": 0,
                "exp": "Pelanggaran kontrak ini membuat objek gagal ditemukan ketika disimpan di `HashMap` atau `HashSet`."
            },
            {
                "q": "Apa peran **Spring Boot** dalam ekosistem backend Java enterprise?",
                "options": [
                    "Sebagai pengganti JVM",
                    "Framework opinionated yang menyediakan auto-configuration, embedded Tomcat/Jetty server, dan Spring Data/Web untuk membangun REST API & microservice dengan cepat",
                    "Hanya untuk aplikasi desktop Swing",
                    "Plugin editor CSS"
                ],
                "ans": 1,
                "exp": "Spring Boot menghilangkan konfigurasi XML Spring klasik yang rumit sehingga developer fokus pada logika bisnis."
            },
            {
                "q": "Dalam **Virtual Threads** yang resmi hadir di **Java 21 (Project Loom)**, keunggulan terbesarnya dibanding Platform Thread klasik adalah:",
                "options": [
                    "Satu Virtual Thread memakan RAM 10 MB",
                    "JVM dapat menjalankan ratusan ribu hingga jutaan thread ringan secara bersamaan untuk operasi I/O server tanpa kehabisan memori OS thread",
                    "Membuat kode Java berjalan di GPU",
                    "Menghilangkan kebutuhan garbage collector"
                ],
                "ans": 1,
                "exp": "Virtual Threads membuat aplikasi concurrency tinggi memakai gaya blocking code sederhana tetap sangat skalabel."
            },
            {
                "q": "Pada prinsip OOP Java, *Method Overloading* vs *Method Overriding* berbeda pada:",
                "options": [
                    "Overloading: nama method sama dalam satu class dengan daftar parameter berbeda; Overriding: subclass mengimplementasi ulang method dengan signature sama milik superclass",
                    "Overloading terjadi hanya antar interface",
                    "Overriding mengubah nama method",
                    "Keduanya mengharuskan keyword `static`"
                ],
                "ans": 0,
                "exp": "Overloading bersifat compile-time polymorphism; Overriding bersifat runtime polymorphism."
            },
            {
                "q": "Anotasi `@Override` di atas deklarasi method pada subclass Java berfungsi untuk:",
                "options": [
                    "Menghapus method milik parent",
                    "Memberi tahu compiler agar memverifikasi bahwa method tersebut benar-benar menimpa method yang ada di superclass/interface (mencegah typo nama method)",
                    "Mengubah visibilitas menjadi public otomatis",
                    "Menjalankan method secara async"
                ],
                "ans": 1,
                "exp": "Jika terjadi salah ketik nama method atau tipe parameter saat overriding, `@Override` akan langsung memperingatkan di compile time."
            },
            {
                "q": "Struktur pengelolaan dependensi dan build automation paling populer di proyek Java saat ini adalah:",
                "options": [
                    "pip dan venv",
                    "Maven (`pom.xml`) dan Gradle (`build.gradle`)",
                    "npm dan webpack",
                    "cargo"
                ],
                "ans": 1,
                "exp": "Maven dan Gradle mengelola pustaka JAR dari Maven Central sekaligus mengotomatiskan proses compile, test, dan packaging."
            },
            {
                "q": "Mengapa penggunaan `StringBuilder` jauh lebih efisien dibanding operator `+` saat menggabungkan ratusan string di dalam sebuah loop `for`?",
                "options": [
                    "Karena `String` bersifat immutable sehingga `+` di loop berulang-ulang menciptakan banyak objek `String` baru di heap, sementara `StringBuilder` memodifikasi buffer karakter secara in-place",
                    "Karena `StringBuilder` menonaktifkan UTF-8",
                    "Karena `+` hanya bisa menggabung 2 kata saja",
                    "Karena `StringBuilder` berjalan di database"
                ],
                "ans": 0,
                "exp": "Di dalam loop iterasi panjang, `StringBuilder` menjaga kompleksitas waktu O(n) alih-alih O(n²)."
            },
            {
                "q": "Pada Spring Boot REST Controller, anotasi manakah yang menandakan class menangani request HTTP dan langsung mengembalikan data JSON (bukan nama view template)?",
                "options": [
                    "@Controller",
                    "@RestController",
                    "@Service",
                    "@Repository"
                ],
                "ans": 1,
                "exp": "`@RestController` menggabungkan `@Controller` dan `@ResponseBody` sehingga objek kembalian otomatis di-serialize menjadi JSON."
            }
        ],
        "exam_question_count": 15
    },
    "cpp": {
        "title": "Sertifikat Kompetensi Pemrograman C++20 & STL High Performance",
        "code": "CPP",
        "course_id": "cpp",
        "type": "course",
        "price": 19000,
        "original_price": 49000,
        "duration_minutes": 15,
        "passing_score": 70,
        "competencies": "C++20 Core & Syntax, Memory Pointers & References, Dynamic Memory Allocation (new/delete), RAII & Smart Pointers, STL Containers (vector, map), OOP & Virtual Polymorphism",
        "questions": [
            {
                "q": "Perbedaan fundamental antara Pointer (`int* ptr`) dan Reference (`int& ref`) dalam C++ adalah:",
                "options": [
                    "Pointer tidak dapat bernilai NULL, sedangkan reference dapat bernilai NULL",
                    "Pointer menyimpan alamat memori dan dapat di-reassign menunjuk ke variabel lain atau bernilai nullptr, sedangkan reference adalah alias konstan yang wajib diinisialisasi saat dibuat dan tidak dapat dipindah rujukannya",
                    "Reference memakan alokasi memori heap sebesar 16 byte",
                    "Tidak ada perbedaan antara keduanya di standar C++20"
                ],
                "ans": 1,
                "exp": "Reference bertindak sebagai alias tetap bagi variabel asli dan tidak bisa null, sedangkan pointer menyimpan alamat memori independen yang fleksibel dimanipulasi."
            },
            {
                "q": "Pasangan operator manakah yang digunakan untuk mengalokasikan dan mendealokasikan memori dinamis di heap dalam C++?",
                "options": [
                    "malloc() dan free()",
                    "new dan delete",
                    "alloc dan dealloc",
                    "create dan destroy"
                ],
                "ans": 1,
                "exp": "Operator new mengalokasikan memori dan memanggil constructor objek, sedangkan delete memanggil destructor dan membebaskan memori heap."
            },
            {
                "q": "Simbol apakah yang digunakan untuk mendeklarasikan fungsi Destructor pada sebuah class C++?",
                "options": [
                    "!ClassName()",
                    "~ClassName()",
                    "#ClassName()",
                    "^ClassName()"
                ],
                "ans": 1,
                "exp": "Destructor dideklarasikan dengan menambahkan karakter tilde (~) di depan nama class dan dipanggil otomatis saat objek keluar dari scope."
            },
            {
                "q": "Kontainer standar dari Standard Template Library (STL) C++ manakah yang menyimpan elemen secara berurutan dalam memori contiguous dan ukurannya dapat bertambah secara dinamis?",
                "options": [
                    "std::list",
                    "std::vector",
                    "std::map",
                    "std::set"
                ],
                "ans": 1,
                "exp": "std::vector mengimplementasikan dynamic array berkinerja tinggi dengan memori kontigu serta akses acak instan O(1)."
            },
            {
                "q": "Kata kunci apakah yang wajib dipasangkan pada deklarasi method kelas dasar (base class) untuk mengaktifkan mekanisme Runtime Polymorphism (Late Binding) di C++?",
                "options": [
                    "override",
                    "virtual",
                    "dynamic",
                    "polymorphic"
                ],
                "ans": 1,
                "exp": "Kata kunci virtual memastikan bahwa pemanggilan fungsi melalui pointer/referensi kelas dasar merujuk ke implementasi fungsi di kelas turunan via virtual table (vtable)."
            },
            {
                "q": "Jenis Smart Pointer modern dalam C++ standar yang memiliki kepemilikan eksklusif (tidak dapat disalin/copy, hanya dapat dipindah/move) terhadap objek heap adalah:",
                "options": [
                    "std::shared_ptr",
                    "std::unique_ptr",
                    "std::weak_ptr",
                    "std::auto_ptr"
                ],
                "ans": 1,
                "exp": "std::unique_ptr menerapkan filosofi kepemilikan tunggal eksklusif; objek dihancurkan otomatis saat unique_ptr keluar dari scope."
            },
            {
                "q": "Perintah standar I/O C++ manakah yang digunakan untuk mencetak teks output ke layar konsol dengan aman?",
                "options": [
                    "std::cin >> ...",
                    "std::cout << ...",
                    "printf_s(...)",
                    "System.out.print(...)"
                ],
                "ans": 1,
                "exp": "std::cout dipadukan dengan stream insertion operator (<<) adalah standar output stream di C++."
            },
            {
                "q": "Fitur apakah di C++ yang memungkinkan penulisan fungsi atau class generik yang dapat bekerja dengan tipe data apapun tanpa menduplikasi kode?",
                "options": [
                    "Preprocessor Macros",
                    "Templates (`template <typename T>`)",
                    "Inheritance",
                    "Lambdas"
                ],
                "ans": 1,
                "exp": "Templates menyediakan generic programming di C++ yang diinstansiasi menjadi kode konkret oleh kompiler saat compile time."
            },
            {
                "q": "Mengapa parameter fungsi bertipe objek besar disarankan dilewatkan dengan `const ClassName& param` daripada `ClassName param` (pass-by-value)?",
                "options": [
                    "Mencegah terjadinya proses copy overhead yang mahal pada memori sekaligus melindungi objek agar tidak diubah secara tidak sengaja di dalam fungsi",
                    "Mengubah objek menjadi bertipe pointer",
                    "Membuat fungsi tersebut dapat diakses secara multi-thread",
                    "Menghemat penggunaan CPU cache level 1"
                ],
                "ans": 0,
                "exp": "Pass-by-const-reference menghindari biaya pembuatan salinan objek (copy constructor) yang lambat tanpa mengorbankan keamanan data."
            },
            {
                "q": "Namespace standar tempat seluruh fungsi, kelas, dan variabel library bawaan C++ didefinisikan adalah:",
                "options": [
                    "core",
                    "sys",
                    "std",
                    "cpp"
                ],
                "ans": 2,
                "exp": "Pustaka standar C++ diisolasi di dalam namespace `std` (misalnya std::string, std::cout, std::vector)."
            },
            {
                "q": "Di C++, apa perbedaan mendasar antara Pointer (`int* p`) dan Reference (`int& r`)?",
                "options": [
                    "Pointer dapat bernilai `nullptr` dan diarahkan ulang ke alamat lain, sedangkan Reference harus langsung diinisialisasi saat dibuat dan tak bisa di-rebind",
                    "Reference selalu lebih lambat dari pointer",
                    "Pointer hanya menunjuk tipe `double`",
                    "Reference bisa bernilai `nullptr`"
                ],
                "ans": 0,
                "exp": "Reference bekerja sebagai alias permanen ke variabel valid, sehingga lebih aman saat parameter tidak boleh null."
            },
            {
                "q": "Operator mana yang digunakan pada pointer objek (`Node* ptr`) untuk mengakses member `value` secara langsung?",
                "options": [
                    "ptr.value",
                    "ptr->value",
                    "ptr::value",
                    "ptr#value"
                ],
                "ans": 1,
                "exp": "Operator panah `->` melakukan dereference pointer sekaligus akses member (`(*ptr).value`)."
            },
            {
                "q": "Apa arti dari konsep **RAII** (*Resource Acquisition Is Initialization*) di C++ modern?",
                "options": [
                    "Mengalokasikan semua memori secara manual memakai `malloc` tanpa `free`",
                    "Mengikat siklus hidup resource (memori heap, file handle, mutex) ke umur objek stack sehingga otomatis dibersihkan di destructor (`~Kelas()`)",
                    "Menonaktifkan compiler optimizer",
                    "Menulis seluruh program di satu file header"
                ],
                "ans": 1,
                "exp": "RAII (dipakai di `std::unique_ptr`, `std::vector`, `std::lock_guard`) mencegah memory leak walau terjadi exception."
            },
            {
                "q": "Mengapa `std::unique_ptr<T>` di C++ modern (`<memory>`) jauh lebih disarankan daripada `new` dan `delete` mentah?",
                "options": [
                    "Karena `unique_ptr` otomatis membebaskan memori heap saat keluar scope dan menegakkan kepemilikan tunggal tanpa overhead berarti",
                    "Karena `new` dihapus dari C++20",
                    "Karena `unique_ptr` menyimpan data di disk SSD",
                    "Karena `delete` hanya bekerja pada tipe `int`"
                ],
                "ans": 0,
                "exp": "Smart pointer (`std::unique_ptr` dan `std::shared_ptr`) hampir sepenuhnya menghilangkan bug double-free dan lupa `delete`."
            },
            {
                "q": "Perbedaan antara `std::vector<int>` dan `std::array<int, 5>` di STL C++ adalah:",
                "options": [
                    "`std::vector` berukuran dinamis dan menyimpan elemen di heap, sedangkan `std::array` berukuran tetap pada compile-time di stack tanpa overhead alokasi heap",
                    "`std::array` dapat di-`push_back` tanpa batas",
                    "`std::vector` bukan kontainer berurutan",
                    "Keduanya dialokasikan di disk"
                ],
                "ans": 0,
                "exp": "Gunakan `std::array` bila ukuran fix diketahui saat kompilasi dan `std::vector` untuk array dinamis serbaguna."
            },
            {
                "q": "Kapan sebaiknya meneruskan objek besar seperti `std::vector` atau `std::string` ke fungsi sebagai `const std::string& s`?",
                "options": [
                    "Saat fungsi ingin memodifikasi string pemanggil",
                    "Saat fungsi hanya perlu membaca isi string tanpa menyalin seluruh memori data (zero-copy) sekaligus melindungi agar tak terubah",
                    "Saat string harus bernilai NULL",
                    "Hanya jika string berukuran 1 karakter"
                ],
                "ans": 1,
                "exp": "Passing by `const` reference menghindari copy memori mahal sekaligus mencegah mutasi tidak disengaja."
            },
            {
                "q": "Apa fungsi kata kunci `virtual` pada method kelas induk (`Base`) di OOP C++?",
                "options": [
                    "Membuat class tidak punya memori",
                    "Mengaktifkan *runtime polymorphism* (dynamic dispatch) agar pemanggilan lewat pointer/reference `Base*` memanggil implementasi milik `Derived`",
                    "Mempercepat loop `for` 10 kali",
                    "Menghapus kebutuhan header file"
                ],
                "ans": 1,
                "exp": "Tanpa `virtual`, C++ memakai static binding sesuai tipe pointer `Base*`, bukan tipe objek nyata `Derived`."
            },
            {
                "q": "Mengapa kelas induk polimorfik di C++ WAJIB memiliki `virtual ~Base() = default;` (virtual destructor)?",
                "options": [
                    "Agar nama kelas lebih panjang",
                    "Supaya ketika objek `Derived` dihapus melalui pointer `Base*`, destructor `Derived` ikut terpanggil sehingga tidak terjadi memory leak sebagian",
                    "Agar constructor tidak perlu dipanggil",
                    "Karena C++ tidak punya destructor default"
                ],
                "ans": 1,
                "exp": "Penghapusan objek turunan lewat pointer base tanpa virtual destructor memicu undefined behavior dan kebocoran resource subclass."
            },
            {
                "q": "Apa perbedaan kompleksitas pencarian rata-rata dan pengurutan antara `std::map` dan `std::unordered_map`?",
                "options": [
                    "`std::map` (Red-Black Tree) menjaga kunci terurut dengan lookup `O(log n)`; `std::unordered_map` (Hash Table) tidak terurut dengan lookup rata-rata `O(1)`",
                    "`std::unordered_map` menyimpan kunci secara alfabetis terurut",
                    "`std::map` membolehkan key duplikat",
                    "Keduanya identik di balik layar"
                ],
                "ans": 0,
                "exp": "Pilih `unordered_map` untuk lookup tercepat, dan `map` bila membutuhkan iterasi key yang selalu terurut."
            },
            {
                "q": "Dalam C++ STL, algoritma `std::sort(vec.begin(), vec.end())` di header `<algorithm>` memiliki kompleksitas waktu terjamin:",
                "options": [
                    "O(n²)",
                    "O(n log n)",
                    "O(1)",
                    "O(2^n)"
                ],
                "ans": 1,
                "exp": "Implementasi Introsort pada `std::sort` menjamin kompleksitas kasus terburuk `O(n log n)`."
            },
            {
                "q": "Apa fungsi *Header Guard* (`#ifndef HEADER_H ... #define HEADER_H ... #endif` atau `#pragma once`) pada file `.h`/`.hpp`?",
                "options": [
                    "Mengenkripsi isi header agar tidak dibaca manusia",
                    "Mencegah file header yang sama ter-include berkali-kali dalam satu translation unit yang akan memicu error redefinition",
                    "Menggabungkan C++ dengan Python",
                    "Mengoptimalkan kode GPU"
                ],
                "ans": 1,
                "exp": "Header guard menjamin deklarasi class/struct hanya diproses preprocessor satu kali per file `.cpp`."
            },
            {
                "q": "Apa keunggulan C++ `std::move(obj)` (Move Semantics C++11+)?",
                "options": [
                    "Mengubah isi file di folder proyek",
                    "Memindahkan kepemilikan sumber daya internal (misal pointer buffer `vector`/`string`) ke objek tujuan tanpa menyalin elemen satu per satu",
                    "Menghapus variabel dari RAM segera",
                    "Menjalankan fungsi di thread terpisah"
                ],
                "ans": 1,
                "exp": "Move semantics memangkas biaya deep copy saat mentransfer objek sementara atau kontainer berukuran besar."
            },
            {
                "q": "Fungsi `std::getline(std::cin, nama)` digunakan alih-alih `std::cin >> nama;` ketika:",
                "options": [
                    "Hanya ingin membaca satu angka desimal",
                    "Ingin membaca satu baris input teks penuh yang mengandung spasi (seperti nama lengkap 'Budi Santoso')",
                    "Ingin menulis output ke layar",
                    "Ingin menutup program"
                ],
                "ans": 1,
                "exp": "`std::cin >>` berhenti pada spasi pertama, sedangkan `std::getline` membaca hingga karakter newline."
            },
            {
                "q": "Apa peran `constexpr` di C++ modern?",
                "options": [
                    "Menandai variabel konstan yang hanya bisa diisi saat runtime",
                    "Memungkinkan ekspresi atau fungsi dievaluasi langsung pada waktu kompilasi (*compile-time*), mengurangi beban CPU saat runtime",
                    "Menjadikan tipe variabel dinamis seperti Python",
                    "Mengubah string ke integer"
                ],
                "ans": 1,
                "exp": "`constexpr` menghitung nilai konstan sejak compile-time sehingga executable menjadi sangat cepat."
            },
            {
                "q": "Manakah jenis `cast` C++ yang paling aman dan standar digunakan untuk konversi tipe dasar (misal `int` ke `double`) alih-alih C-style cast `(double)x`?",
                "options": [
                    "reinterpret_cast<double>(x)",
                    "static_cast<double>(x)",
                    "const_cast<double>(x)",
                    "force_cast<double>(x)"
                ],
                "ans": 1,
                "exp": "`static_cast` diperiksa secara ketat di compile-time agar konversi tipe tetap jelas maksudnya dan terhindar dari cast berbahaya."
            },
            {
                "q": "Fitur C++17 `std::string_view` bermanfaat untuk:",
                "options": [
                    "Membuat string dapat disunting langsung",
                    "Mereferensikan irisan string (read-only) tanpa mengalokasikan salinan heap baru seperti saat membuat `std::string` sementara",
                    "Menampilkan gambar ke konsol",
                    "Mengubah encoding ASCII ke binary"
                ],
                "ans": 1,
                "exp": "`string_view` hanyalah pointer + panjang sehingga passing substring ke fungsi nyaris zero-cost."
            },
            {
                "q": "Apa yang terjadi jika Anda mengakses elemen di luar batas ukuran array pada `vec[10]` (ketika ukuran 5) vs `vec.at(10)`?",
                "options": [
                    "`vec[10]` memicu Undefined Behavior tanpa batas aman; `vec.at(10)` memeriksa batas dan melempar `std::out_of_range` exception",
                    "Keduanya otomatis memperpanjang vektor menjadi 11",
                    "`vec.at(10)` lebih cepat karena tidak cek batas",
                    "Keduanya mengembalikan angka 0"
                ],
                "ans": 0,
                "exp": "`operator[]` memprioritaskan kecepatan maksimal tanpa bounds checking, sedangkan `.at()` memberi keamanan pengecekan batas."
            },
            {
                "q": "Dalam multithreading C++ (`<thread>` dan `<mutex>`), mengapa `std::lock_guard<std::mutex>` digunakan saat dua thread menulis ke satu variabel bersama?",
                "options": [
                    "Untuk mencegah *Data Race* (kondisi balapan memori) dengan menjaga hanya satu thread yang mengakses critical section pada satu waktu dan otomatis unlock saat scope berakhir",
                    "Untuk menggandakan jumlah core CPU",
                    "Untuk mengompilasi program menjadi 64-bit",
                    "Agar output tercetak berwarna"
                ],
                "ans": 0,
                "exp": "`std::lock_guard` menggunakan prinsip RAII untuk mengunci mutex dan menjamin pelepasan kunci saat keluar blok."
            },
            {
                "q": "Format penulisan fungsi **Lambda** sederhana yang menangkap variabel lokal `faktor` by-value di C++ adalah:",
                "options": [
                    "fn(x) => x * faktor",
                    "[faktor](int x) { return x * faktor; }",
                    "lambda x: x * faktor",
                    "(int x) use (faktor) { return x * faktor; }"
                ],
                "ans": 1,
                "exp": "Tanda kurung siku `[...]` adalah *capture clause* lambda C++ untuk membawa variabel dari scope sekitar."
            },
            {
                "q": "Di C++20, fitur **Ranges** (`<ranges>`) dan **Concepts** (`<concepts>`) hadir untuk:",
                "options": [
                    "Menghapus template dari C++",
                    "Menyusun pipeline algoritma STL yang lebih bersih (via `|`) serta memberi batasan tipe template yang jelas dan pesan error compiler jauh lebih mudah dibaca",
                    "Menggantikan bahasa C sepenuhnya",
                    "Membuat game 3D tanpa engine"
                ],
                "ans": 1,
                "exp": "`Concepts` memvalidasi persyaratan tipe parameter template sejak awal, dan `Ranges` memungkinkan komposisi fungsi berantai."
            }
        ],
        "exam_question_count": 15
    },
    "vue": {
        "title": "Sertifikat Kompetensi Vue.js 3 Reaktif SPA & Komponen",
        "code": "VUE",
        "course_id": "vue",
        "type": "course",
        "price": 19000,
        "original_price": 49000,
        "duration_minutes": 15,
        "passing_score": 70,
        "competencies": "Vue 3 Composition API (<script setup>), Reactivity System (ref vs reactive), Two-way Data Binding (v-model), Conditional & List Rendering (v-if, v-for), Component Props & Emits, Computed Properties",
        "questions": [
            {
                "q": "Dalam Vue.js 3 Composition API, fungsi reaktif manakah yang paling ideal digunakan untuk membuat variabel state reaktif dari tipe data primitif seperti string, number, atau boolean?",
                "options": [
                    "reactive()",
                    "ref()",
                    "state()",
                    "computed()"
                ],
                "ans": 1,
                "exp": "ref() membungkus nilai primitif ke dalam objek reaktif yang nilainya diakses melalui properti `.value` di bagian script dan langsung diakses tanpa .value di template."
            },
            {
                "q": "Perbedaan perilaku teknis antara direktif `v-if` dan `v-show` pada elemen antarmuka Vue adalah:",
                "options": [
                    "v-if hanya bekerja pada teks, v-show untuk gambar",
                    "v-if merender atau menghancurkan elemen secara fisik dari DOM dokumen, sedangkan v-show selalu merender elemen di DOM dan hanya melakukan toggle gaya CSS `display: none`",
                    "v-show memiliki biaya inisialisasi yang lebih berat dibanding v-if",
                    "Tidak ada perbedaan keduanya di Vue 3"
                ],
                "ans": 1,
                "exp": "v-if adalah kondisional render sejati (memasang/melepas elemen dari DOM), sedangkan v-show hanya mengubah style CSS display."
            },
            {
                "q": "Direktif bawaan Vue.js manakah yang digunakan untuk mewujudkan two-way data binding (pengikatan dua arah) pada input formulir?",
                "options": [
                    "v-bind",
                    "v-model",
                    "v-on",
                    "v-slot"
                ],
                "ans": 1,
                "exp": "v-model menyederhanakan sinkronisasi dua arah antara nilai input formulir pengguna dengan variabel reaktif state."
            },
            {
                "q": "Lifecycle hook manakah di Vue 3 Composition API yang dieksekusi tepat setelah komponen selesai dipasang (mounted) ke struktur DOM halaman?",
                "options": [
                    "onCreated()",
                    "onMounted()",
                    "onBeforeMount()",
                    "onUpdated()"
                ],
                "ans": 1,
                "exp": "onMounted() dijalankan saat komponen sudah terpasang di DOM, waktu yang ideal untuk memanggil API HTTP atau inisialisasi library pihak ketiga."
            },
            {
                "q": "Cara standar di Vue 3 `<script setup>` untuk menerima data properti yang dikirimkan oleh komponen induk (parent) adalah menggunakan compiler macro:",
                "options": [
                    "defineProps()",
                    "receiveProps()",
                    "inject()",
                    "useProps()"
                ],
                "ans": 0,
                "exp": "defineProps() adalah compiler macro bawaan dalam <script setup> untuk mendefinisikan prop yang diterima tanpa perlu di-import eksplisit."
            },
            {
                "q": "Bagaimanakah cara komponen anak (child component) mengirimkan event kustom beserta payload data kembali ke komponen induk?",
                "options": [
                    "defineEmits() / emit()",
                    "broadcast()",
                    "parent.send()",
                    "dispatch()"
                ],
                "ans": 0,
                "exp": "defineEmits() mendeklarasikan event kustom yang dapat dipancarkan komponen anak ke komponen induknya."
            },
            {
                "q": "Keunggulan utama penggunaan fungsi `computed()` dibanding memanggil method fungsi biasa di template Vue adalah:",
                "options": [
                    "Computed properties memiliki fitur caching otomatis dan hanya dievaluasi ulang jika dependensi reaktifnya mengalami perubahan nilai",
                    "Computed properties berjalan di thread Web Worker terpisah",
                    "Computed properties tidak memerlukan return value",
                    "Computed properties dapat mengubah state secara langsung"
                ],
                "ans": 0,
                "exp": "Computed property meng-cache hasilnya dan hanya melakukan kalkulasi ulang jika state yang menjadi dependensinya mengalami mutasi."
            },
            {
                "q": "Saat merender daftar elemen berulang menggunakan `v-for`, mengapa atribut `:key` yang unik wajib disertakan?",
                "options": [
                    "Untuk memberikan nomor urut pada daftar",
                    "Membantu algoritma Virtual DOM Vue melacak identitas masing-masing node secara efisien saat terjadi mutasi susunan atau penghapusan item",
                    "Agar elemen tersebut memiliki style CSS unik",
                    "Sebagai syarat validasi HTML W3C"
                ],
                "ans": 1,
                "exp": "Key unik bertindak sebagai petunjuk bagi Virtual DOM untuk mengidentifikasi node mana yang berubah tanpa merender ulang seluruh list."
            },
            {
                "q": "Tiga blok tag utama yang menyusun sebuah file Single File Component (SFC) berekstensi `.vue` adalah:",
                "options": [
                    "<template>, <script>, dan <style>",
                    "<html>, <body>, dan <head>",
                    "<view>, <model>, dan <controller>",
                    "<layout>, <logic>, dan <css>"
                ],
                "ans": 0,
                "exp": "File SFC Vue (.vue) merangkum logika (<script>), tampilan (<template>), dan styling (<style>) dalam satu file modular."
            },
            {
                "q": "Library perutean resmi (official routing) yang digunakan untuk membangun navigasi Single Page Application (SPA) pada ekosistem Vue adalah:",
                "options": [
                    "Vuex",
                    "Pinia",
                    "Vue Router",
                    "Vue Navigation"
                ],
                "ans": 2,
                "exp": "Vue Router adalah router resmi untuk Vue.js yang menyinkronkan URL browser dengan komponen tampilan tanpa reload halaman."
            },
            {
                "q": "Pada Vue 3 Composition API (`<script setup>`), perbedaan mendasar antara `ref()` dan `reactive()` adalah:",
                "options": [
                    "`ref()` membungkus nilai apa pun (primitif atau objek) dan diakses via `.value` di JS, sedangkan `reactive()` hanya untuk objek/array dan propertinya diakses langsung tanpa `.value`",
                    "`reactive()` hanya bekerja untuk angka dan string",
                    "`ref()` tidak bersifat reaktif di template HTML",
                    "Keduanya sudah dihapus di Vue 3"
                ],
                "ans": 0,
                "exp": "Di dalam template HTML `<template>`, nilai `ref` otomatis di-unwrap tanpa perlu menulis `.value`."
            },
            {
                "q": "Mengapa `computed(() => ...)` di Vue 3 lebih disarankan dibanding memanggil method biasa `hitungTotal()` di dalam template?",
                "options": [
                    "`computed` menyimpan hasil di cache dan hanya dihitung ulang jika dependensi reaktif di dalamnya berubah, sedangkan method dipanggil ulang setiap kali komponen re-render",
                    "`computed` dapat melakukan mutasi database langsung",
                    "Method tidak bisa mengembalikan angka",
                    "`computed` tidak membutuhkan `import`"
                ],
                "ans": 0,
                "exp": "Caching pada `computed` membuat performa rendering jauh lebih efisien untuk perhitungan turunan."
            },
            {
                "q": "Directive Vue manakah yang melakukan *two-way data binding* antara nilai state dan input `<input>`?",
                "options": [
                    "v-bind",
                    "v-model",
                    "v-on",
                    "v-text"
                ],
                "ans": 1,
                "exp": "`v-model` menyinkronkan nilai input pengguna dan variabel state di kedua arah secara otomatis."
            },
            {
                "q": "Perbedaan mendasar antara directive `v-if` dan `v-show` adalah:",
                "options": [
                    "`v-if` benar-benar menambah/menghapus elemen dari DOM, sedangkan `v-show` selalu mempertahankan elemen di DOM dan hanya men-toggle CSS `display: none`",
                    "`v-show` lebih lambat bila sering di-toggle tiap detik",
                    "`v-if` tidak mendukung `v-else`",
                    "Keduanya identik di DOM"
                ],
                "ans": 0,
                "exp": "Gunakan `v-if` untuk kondisi yang jarang berubah dan `v-show` bila visibilitas sering dinyalakan-matikan."
            },
            {
                "q": "Saat merender daftar menggunakan `v-for='item in items'`, mengapa atribut `:key='item.id'` sangat wajib diberikan?",
                "options": [
                    "Agar CSS otomatis rapi",
                    "Membantu Virtual DOM algorithm Vue melacak identitas tiap node sehingga reorder, tambah, atau hapus item tidak merusak state atau memicu render ulang berlebih",
                    "Untuk menyembunyikan ID di inspect element",
                    "Agar array terurut alfabetis otomatis"
                ],
                "ans": 1,
                "exp": "`key` unik (hindari memakai index jika urutan list berubah) menjaga konsistensi patch Virtual DOM."
            },
            {
                "q": "Shorthand resmi untuk directive `v-bind:href` dan `v-on:click` secara berurutan di template Vue adalah:",
                "options": [
                    ":href dan @click",
                    "@href dan :click",
                    "#href dan $click",
                    "*href dan &click"
                ],
                "ans": 0,
                "exp": "Titik dua (`:`) adalah singkatan `v-bind`, dan `@` adalah singkatan `v-on`."
            },
            {
                "q": "Bagaimana komponen anak (Child) di Vue 3 Composition API berkomunikasi mengirim event dan data ke komponen induk (Parent)?",
                "options": [
                    "Mengubah props induk secara langsung (`props.title = 'Baru'`)",
                    "Mendeklarasikan `defineEmits(['simpan'])` lalu memanggil `emit('simpan', payload)`",
                    "Menggunakan `document.cookie`",
                    "Memanggil fungsi induk lewat URL"
                ],
                "ans": 1,
                "exp": "Aliran data Vue mengikuti prinsip *props down, events up*: anak tidak boleh memutasi props secara langsung."
            },
            {
                "q": "Di Vue 3 `<script setup>`, cara mendeklarasikan props yang diterima dari komponen induk adalah:",
                "options": [
                    "useProps()",
                    "defineProps(['judul', 'harga']) atau dengan tipe objek/TypeScript",
                    "import props from 'vue'",
                    "this.$props.get()"
                ],
                "ans": 1,
                "exp": "`defineProps` adalah compiler macro di `<script setup>` tanpa perlu diimpor manual."
            },
            {
                "q": "Lifecycle hook `onMounted(() => { ... })` pada Vue 3 berjalan pada saat:",
                "options": [
                    "Sebelum komponen dibuat sama sekali",
                    "Setelah komponen berhasil di-mount ke DOM browser nyata, ideal untuk `fetch()` API awal atau manipulasi DOM library pihak ketiga",
                    "Saat komponen dihancurkan/ditutup",
                    "Setiap kali hover tombol"
                ],
                "ans": 1,
                "exp": "`onMounted` menjamin elemen template sudah ada di DOM ketika kode dijalankan."
            },
            {
                "q": "Apa fungsi `<slot></slot>` dalam komponen reusable seperti `<BaseModal>` di Vue?",
                "options": [
                    "Menghapus isi modal",
                    "Menjadi ruang tempat komponen induk dapat menyisipkan konten HTML atau komponen kustom ke dalam kerangka child component",
                    "Menyimpan token JWT",
                    "Mengatur grid CSS"
                ],
                "ans": 1,
                "exp": "`<slot>` (termasuk Named Slots seperti `#header`) menciptakan komponen layout yang sangat fleksibel."
            },
            {
                "q": "Library manajemen state global resmi yang direkomendasikan menggantikan Vuex pada ekosistem Vue 3 modern adalah:",
                "options": [
                    "Redux Toolkit",
                    "Pinia",
                    "MobX",
                    "NgRx"
                ],
                "ans": 1,
                "exp": "**Pinia** jauh lebih ringan, mendukung TypeScript penuh, dan mengintegrasikan Composition API secara mulus."
            },
            {
                "q": "Pada Vue Router, perbedaan `<router-link to='/profil'>` dengan `<a href='/profil'>` biasa adalah:",
                "options": [
                    "`<router-link>` bernavigasi antar-halaman SPA tanpa me-reload seluruh dokumen browser dari server",
                    "`<a href>` lebih cepat untuk SPA",
                    "`<router-link>` hanya bekerja di halaman admin",
                    "Tidak ada perbedaan behavior"
                ],
                "ans": 0,
                "exp": "`<router-link>` memanfaatkan HTML5 History API agar transisi antar-route terasa instan tanpa full page refresh."
            },
            {
                "q": "Modifier event `@submit.prevent='kirimForm'` di Vue sama fungsinya dengan memanggil:",
                "options": [
                    "event.stopPropagation()",
                    "event.preventDefault()",
                    "event.cancelable = false",
                    "window.stop()"
                ],
                "ans": 1,
                "exp": "Modifier `.prevent` otomatis mencegah reload halaman bawaan form submit."
            },
            {
                "q": "Kapan sebaiknya Anda memakai `watch(sumber, (baru, lama) => { ... })` daripada `computed()`?",
                "options": [
                    "Saat hanya memformat tanggal atau menjumlahkan harga",
                    "Saat ingin menjalankan *side effect* (seperti memanggil API fetch, menyimpan ke `localStorage`, atau debounce search) ketika sebuah state reaktif berubah",
                    "Saat ingin menyembunyikan elemen CSS",
                    "Saat membuat loop `v-for`"
                ],
                "ans": 1,
                "exp": "`computed` harus murni mengembalikan nilai turunan tanpa side-effect; `watch` dipakai untuk mereaksi perubahan state dengan side-effect."
            },
            {
                "q": "Pada `v-model.trim='username'`, fungsi modifier `.trim` adalah:",
                "options": [
                    "Mengubah huruf menjadi kapital",
                    "Menghapus spasi berlebih di awal dan akhir teks input secara otomatis sebelum disimpan ke state",
                    "Memotong teks maksimal 10 karakter",
                    "Mengubah string jadi angka"
                ],
                "ans": 1,
                "exp": "Modifier `.trim`, `.number`, dan `.lazy` memperkaya `v-model` tanpa logika manual tambahan."
            },
            {
                "q": "Mekanisme `provide` dan `inject` di Vue 3 berguna untuk:",
                "options": [
                    "Mengirim SQL query ke server",
                    "Mengoper data dari komponen leluhur ke komponen cicit yang sangat dalam tanpa harus mengoper props berlapis-lapis (*prop drilling*)",
                    "Menyuntikkan CSS eksternal",
                    "Mengompres bundle produksi"
                ],
                "ans": 1,
                "exp": "`provide/inject` menjaga struktur komponen tetap bersih pada pohon komponen bertingkat dalam."
            },
            {
                "q": "Pada `<style scoped>` di Single File Component (`.vue`), efek atribut `scoped` adalah:",
                "options": [
                    "CSS berlaku untuk seluruh halaman termasuk footer global",
                    "Aturan CSS otomatis diberi atribut unik sehingga hanya berlaku pada elemen komponen tersebut saja dan tidak bocor ke komponen lain",
                    "Menghapus semua warna",
                    "Menjalankan CSS di server"
                ],
                "ans": 1,
                "exp": "`scoped` mengisolasi styling per komponen agar class seperti `.title` atau `.btn` tidak saling bentrok."
            },
            {
                "q": "Apa fungsi komponen bawaan `<Teleport to='body'>` di Vue 3?",
                "options": [
                    "Mengirim state ke server lain",
                    "Merender sebagian template (seperti Modal Dialog atau Toast) secara logika tetap di komponen saat ini namun ditempatkan di node DOM berbeda (misal langsung di `<body>`)",
                    "Mempercepat loading gambar",
                    "Menghapus elemen DOM lama"
                ],
                "ans": 1,
                "exp": "`<Teleport>` mengatasi masalah modal terpotong oleh CSS `overflow: hidden` atau `z-index` milik container induk."
            },
            {
                "q": "Pada `watchEffect(() => { ... })` vs `watch()`, keunggulan `watchEffect` adalah:",
                "options": [
                    "Memberikan nilai `oldValue` secara otomatis",
                    "Secara otomatis melacak semua state reaktif yang dibaca di dalam callback-nya dan langsung berjalan sekali di awal tanpa perlu mendaftar sumbernya secara eksplisit",
                    "Hanya berjalan saat user klik tombol",
                    "Tidak bisa mengakses `ref`"
                ],
                "ans": 1,
                "exp": "`watchEffect` ringkas saat ingin langsung bereaksi atas dependensi apa pun yang dibaca di dalam blok fungsi."
            },
            {
                "q": "Apa fungsi `<KeepAlive>` saat membungkus komponen dinamis `<component :is='tabAktif' />` di Vue?",
                "options": [
                    "Menjaga server VPS tetap menyala",
                    "Menyimpan cache instance komponen yang tidak aktif di memori sehingga state form atau posisi scroll tidak hilang saat user berpindah tab dan kembali lagi",
                    "Mencegah user menutup tab browser",
                    "Menghapus seluruh DOM secara paksa"
                ],
                "ans": 1,
                "exp": "`<KeepAlive>` mengeksekusi lifecycle `onActivated` dan `onDeactivated` alih-alih menghancurkan komponen."
            }
        ],
        "exam_question_count": 15
    },
    "jquery": {
        "title": "Sertifikat Kompetensi jQuery DOM & AJAX Manipulation",
        "code": "JQR",
        "course_id": "jquery",
        "type": "course",
        "price": 19000,
        "original_price": 49000,
        "duration_minutes": 15,
        "passing_score": 70,
        "competencies": "jQuery Core Selectors, Document Ready Event, DOM Manipulation & Traversal, Event Listeners, CSS & Class Modifications, Asynchronous AJAX Requests",
        "questions": [
            {
                "q": "Sintaks selektor jQuery manakah yang digunakan untuk memilih elemen HTML dengan atribut `id=\"btnSubmit\"`?",
                "options": [
                    "$('.btnSubmit')",
                    "$('#btnSubmit')",
                    "$('btnSubmit')",
                    "$('@btnSubmit')"
                ],
                "ans": 1,
                "exp": "Tanda pagar (#) digunakan sebagai selektor id di jQuery, persis seperti selektor CSS."
            },
            {
                "q": "Metode manakah di jQuery yang memastikan seluruh kode JavaScript baru dijalankan setelah struktur pohon DOM selesai dimuat sempurna?",
                "options": [
                    "$(window).on(\"load\", fn)",
                    "$(document).ready(function() { ... })",
                    "$(document).start(fn)",
                    "$.init(fn)"
                ],
                "ans": 1,
                "exp": "$(document).ready() mengeksekusi fungsi callback segera setelah struktur DOM dokumen siap tanpa menunggu file gambar selesai diunduh."
            },
            {
                "q": "Metode singkat bawaan jQuery manakah yang digunakan untuk mengirim permintaan data HTTP GET secara asinkron (AJAX)?",
                "options": [
                    "$.get()",
                    "$.fetch()",
                    "$.read()",
                    "$.httpGet()"
                ],
                "ans": 0,
                "exp": "$.get() adalah fungsi shorthand AJAX di jQuery untuk mengambil data dari server menggunakan HTTP GET request."
            },
            {
                "q": "Perbedaan antara metode `.html()` dan `.text()` pada manipulasi konten elemen di jQuery adalah:",
                "options": [
                    ".html() hanya mengubah atribut tag, .text() mengubah warna tulisan",
                    ".html() mengatur atau mengambil konten beserta tag elemen HTML di dalamnya, sedangkan .text() hanya memproses string teks murni dengan melakukan escape pada tag HTML",
                    ".text() hanya bekerja pada elemen input",
                    "Tidak ada perbedaan antara keduanya"
                ],
                "ans": 1,
                "exp": ".html() mengolah markup HTML termasuk tag, sedangkan .text() memproses teks murni sehingga aman dari injeksi HTML."
            },
            {
                "q": "Metode jQuery manakah yang menambahkan class CSS baru ke elemen yang dipilih tanpa menghapus class yang sudah ada sebelumnya?",
                "options": [
                    ".setClass()",
                    ".addClass()",
                    ".appendClass()",
                    ".insertClass()"
                ],
                "ans": 1,
                "exp": ".addClass(\"nama-kelas\") menambahkan satu atau lebih class ke sekumpulan elemen yang cocok."
            },
            {
                "q": "Metode manakah di jQuery yang digunakan untuk mengambil atau menetapkan nilai (value) dari elemen input form seperti textbox atau dropdown?",
                "options": [
                    ".val()",
                    ".value()",
                    ".getVal()",
                    ".text()"
                ],
                "ans": 0,
                "exp": ".val() digunakan khusus untuk membaca atau mengatur properti value pada elemen formulir."
            },
            {
                "q": "Cara modern dan paling direkomendasikan untuk memasang event handler klik pada elemen menggunakan jQuery adalah:",
                "options": [
                    "$(\"button\").on(\"click\", function() { ... });",
                    "$(\"button\").bindClick(function() { ... });",
                    "$(\"button\").listen(\"click\", fn);",
                    "$(\"button\").clickEvent(fn);"
                ],
                "ans": 0,
                "exp": "Metode .on(\"event\", handler) adalah standar modern di jQuery untuk event handling, mendukung event delegation dengan sangat fleksibel."
            },
            {
                "q": "Mengapa teknik Method Chaining (seperti `$(\"#box\").fadeIn().css(\"color\", \"red\").slideUp();`) dapat berjalan di jQuery?",
                "options": [
                    "Karena browser modern mengizinkan chaining secara otomatis",
                    "Karena sebagian besar metode manipulasi jQuery selalu mengembalikan objek jQuery itu sendiri (this)",
                    "Karena jQuery ditulis dalam bahasa WebAssembly",
                    "Karena jQuery menggunakan thread asynchronous tersembunyi"
                ],
                "ans": 1,
                "exp": "Metode jQuery mengembalikan referensi objek jQuery yang sedang diproses sehingga metode lain dapat langsung disambung."
            },
            {
                "q": "Metode manakah yang menampilkan elemen HTML yang tersembunyi dengan efek animasi transisi memudar (fade)?",
                "options": [
                    ".slideDown()",
                    ".fadeIn()",
                    ".showFast()",
                    ".display()"
                ],
                "ans": 1,
                "exp": ".fadeIn() menganimasikan opacity elemen dari 0 hingga terlihat penuh."
            },
            {
                "q": "Di dalam sebuah event handler jQuery, perintah apakah yang digunakan untuk mencegah aksi bawaan peramban (misalnya mencegah submit form otomatis atau reload halaman saat klik link)?",
                "options": [
                    "event.stopPropagation()",
                    "event.preventDefault()",
                    "event.stop()",
                    "return true"
                ],
                "ans": 1,
                "exp": "event.preventDefault() membatalkan tindakan default bawaan browser yang dipicu oleh event tersebut."
            },
            {
                "q": "Mengapa kode manipulasi DOM jQuery umumnya diletakkan di dalam `$(document).ready(function(){ ... })` atau `$(function(){ ... })`?",
                "options": [
                    "Agar CSS dimuat dua kali",
                    "Memastikan struktur pohon DOM HTML selesai dimuat browser sebelum skrip jQuery mencari dan mengikat elemen",
                    "Untuk menghubungkan jQuery ke PHP",
                    "Agar browser menampilkan pop-up persetujuan"
                ],
                "ans": 1,
                "exp": "Tanpa menunggu DOM ready, selector seperti `$('#btn')` bisa bernilai kosong jika skrip diletakkan di `<head>`."
            },
            {
                "q": "Method jQuery manakah yang digunakan untuk mengambil ATAU mengubah nilai teks/value milik elemen `<input type='text' id='nama'>`?",
                "options": [
                    "$('#nama').text()",
                    "$('#nama').val()",
                    "$('#nama').html()",
                    "$('#nama').attr('text')"
                ],
                "ans": 1,
                "exp": "`.val()` khusus untuk form input/select/textarea, sedangkan `.text()` dan `.html()` untuk elemen teks/konten umum."
            },
            {
                "q": "Untuk menerapkan Event Delegation pada elemen tombol `.btn-hapus` yang baru muncul secara dinamis setelah AJAX di dalam `<tbody id='list'>`, sintaks yang tepat adalah:",
                "options": [
                    "$('.btn-hapus').click(...)",
                    "$('#list').on('click', '.btn-hapus', function(){ ... })",
                    "$('.btn-hapus').liveClick(...)",
                    "$('window').bind('.btn-hapus')"
                ],
                "ans": 1,
                "exp": "`$(parent).on(event, childSelector, handler)` tetap bekerja untuk elemen baru yang disisipkan setelah halaman load."
            },
            {
                "q": "Apa konsep *Method Chaining* di jQuery (mis. `$('#box').addClass('aktif').slideDown(300).fadeIn();`)?",
                "options": [
                    "Menjalankan fungsi secara acak",
                    "Setiap method jQuery mengembalikan kembali objek jQuery yang sama sehingga banyak perintah dapat dirangkai dalam satu baris bersih",
                    "Membuat loop tak terbatas",
                    "Menyimpan nilai ke `localStorage`"
                ],
                "ans": 1,
                "exp": "Chaining membuat kode jQuery ringkas dan meminimalkan pencarian ulang DOM untuk selector yang sama."
            },
            {
                "q": "Perbedaan antara `$(this).parent()` dan `$(this).closest('.card')` adalah:",
                "options": [
                    "`.parent()` hanya naik tepat 1 tingkat ke elemen induk langsung, sedangkan `.closest('.card')` menelusuri ke atas hingga menemukan leluhur terdekat yang cocok dengan `.card`",
                    "`.closest()` mencari elemen ke bawah (anak)",
                    "Keduanya mengambil semua saudara (`siblings`)",
                    "`.parent()` menghapus induk"
                ],
                "ans": 0,
                "exp": "`.closest()` sangat aman dipakai pada handler tombol di dalam struktur tabel atau card bertingkat."
            },
            {
                "q": "Pada jQuery AJAX `$.ajax({ url: 'api/save.php', type: 'POST', dataType: 'json', data: payload, ... })`, properti `dataType: 'json'` memberitahu jQuery agar:",
                "options": [
                    "Mengirim file PDF ke server",
                    "Secara otomatis mem-parsing string respons JSON dari server menjadi objek JavaScript yang siap pakai di callback `success`",
                    "Mengenkripsi password sebelum POST",
                    "Mengubah URL menjadi huruf kecil"
                ],
                "ans": 1,
                "exp": "`dataType: 'json'` memastikan parameter `res` pada callback sukses sudah berbentuk objek JS siap akses (`res.status`)."
            },
            {
                "q": "Di event form `$('#formDaftar').on('submit', function(e) { e.preventDefault(); })`, mengapa `e.preventDefault()` penting sebelum memanggil `$.post()`?",
                "options": [
                    "Agar formulir dikirim ke email admin",
                    "Agar browser tidak me-refresh halaman secara sinkron sebelum proses AJAX selesai berjalan",
                    "Untuk mereset isi input menjadi kosong",
                    "Untuk memvalidasi tipe email otomatis"
                ],
                "ans": 1,
                "exp": "`preventDefault()` menahan perilaku submit bawaan HTML sehingga AJAX mengambil alih proses pengiriman."
            },
            {
                "q": "Method apa yang mengembalikan array/string berisi seluruh nilai input `<form>` dalam format query string URL (`nama=Budi&kota=Kolaka`) untuk dikirim lewat AJAX?",
                "options": [
                    "$('#form').toJSON()",
                    "$('#form').serialize()",
                    "$('#form').extract()",
                    "$('#form').stringify()"
                ],
                "ans": 1,
                "exp": "`.serialize()` mengemas semua field form yang memiliki atribut `name` menjadi URL-encoded string siap kirim."
            },
            {
                "q": "Manakah perbedaan method jQuery `.hide()` dan `.fadeOut()`?",
                "options": [
                    "`.hide()` langsung menyembunyikan elemen (atau mengecilkan kotak jika diberi durasi), sedangkan `.fadeOut()` menganimasikan transparansi opacity secara halus menuju `display: none`",
                    "`.fadeOut()` menghapus elemen dari HTML selamanya",
                    "`.hide()` mengubah warna latar",
                    "Tidak ada perbedaan"
                ],
                "ans": 0,
                "exp": "Baik `.hide()`, `.fadeOut()`, maupun `.slideUp()` mengakhiri elemen pada kondisi CSS `display: none`."
            },
            {
                "q": "Untuk menambah class CSS bila belum ada dan menghapusnya bila sudah ada pada elemen terpilih, gunakan:",
                "options": [
                    "switchClass()",
                    "toggleClass()",
                    "changeClass()",
                    "altClass()"
                ],
                "ans": 1,
                "exp": "`.toggleClass('active')` sangat praktis untuk fitur seperti menu dropdown, dark mode toggle, atau bookmark."
            },
            {
                "q": "Perbedaan antara `$('#list').append(el)` dan `$('#list').prepend(el)` adalah:",
                "options": [
                    "`.append()` menyisipkan elemen baru di bagian paling akhir di dalam `#list`; `.prepend()` menyisipkannya di bagian paling awal di dalam `#list`",
                    "`.prepend()` menaruh elemen di luar `#list`",
                    "`.append()` mengganti semua isi `#list`",
                    "Keduanya menaruh di luar container"
                ],
                "ans": 0,
                "exp": "`append`/`prepend` menyisipkan di dalam target; `after`/`before` menyisipkan di luar target sebagai sibling."
            },
            {
                "q": "Apa fungsi method `$(this).attr('data-id')` dibanding `$(this).data('id')`?",
                "options": [
                    "`.attr()` membaca string atribut DOM mentah, sedangkan `.data()` membaca cache data internal jQuery sekaligus mem-parsing tipe angka/boolean/JSON otomatis",
                    "`.data()` menghapus atribut dari HTML",
                    "`.attr()` tidak dapat mengubah `href`",
                    "Keduanya tidak dapat dipakai di `<tr>`"
                ],
                "ans": 0,
                "exp": "Hati-hati bila atribut `data-*` diubah dinamis via `.attr()`, karena `.data()` meng-cache pembacaan pertamanya."
            },
            {
                "q": "Untuk mengambil nilai properti boolean seperti status tercentang pada `<input type='checkbox' id='agree'>`, method jQuery yang paling akurat adalah:",
                "options": [
                    "$('#agree').attr('checked')",
                    "$('#agree').prop('checked')",
                    "$('#agree').val()",
                    "$('#agree').is('selected')"
                ],
                "ans": 1,
                "exp": "Di jQuery modern, properti DOM dinamis (`checked`, `disabled`, `selected`) wajib dibaca/diubah lewat `.prop()` bukan `.attr()`."
            },
            {
                "q": "Bagaimana cara menghentikan antrean animasi yang menumpuk akibat user mengarahkan mouse masuk-keluar berkali-kali sebelum menjalankan `.slideDown()`?",
                "options": [
                    "Menambahkan `.stop(true, false)` sebelum `.slideDown()`",
                    "Memanggil `clearInterval()`",
                    "Memakai `.pause()`",
                    "Mengubah `.fadeIn()` menjadi `.hide()`"
                ],
                "ans": 0,
                "exp": "`.stop(true, false)` membersihkan antrean animasi yang menumpuk agar animasi tidak terus berjoget naik-turun."
            },
            {
                "q": "Fungsi jQuery `.each(function(index, element) { ... })` pada seleksi `.item` digunakan untuk:",
                "options": [
                    "Menghapus elemen yang duplikat",
                    "Melakukan iterasi (perulangan) pada setiap elemen DOM yang cocok untuk memprosesnya satu per satu",
                    "Mengirim request AJAX paralel",
                    "Mengurutkan tabel"
                ],
                "ans": 1,
                "exp": "Di dalam callback `.each()`, `$(this)` atau `$(element)` merujuk ke masing-masing item saat iterasi."
            },
            {
                "q": "Apa kegunaan `$('#box').find('.badge')` dibanding selector global `$('.badge')`?",
                "options": [
                    "`.find('.badge')` hanya mencari elemen `.badge` di dalam keturunan `#box`, sehingga lebih terisolasi dan aman dari bentrok komponen lain",
                    "`.find()` juga mencari elemen di luar `#box`",
                    "`.find()` hanya mencari anak langsung saja (1 level)",
                    "Tidak ada bedanya"
                ],
                "ans": 0,
                "exp": "Membatasi scope pencarian ke dalam container tertentu mencegah perubahan pada widget lain di halaman yang sama."
            },
            {
                "q": "Dalam callback promise AJAX modern jQuery `$.getJSON('data.json').done(...).fail(...)`, blok `.fail()` dijalankan ketika:",
                "options": [
                    "Data JSON bernilai array kosong `[]`",
                    "Terjadi kegagalan jaringan, timeout, status HTTP error (404/500), atau JSON response tidak valid",
                    "Pengguna berpindah tab",
                    "Permintaan berhasil dengan status 200"
                ],
                "ans": 1,
                "exp": "Pola Promise `.done()`, `.fail()`, dan `.always()` jauh lebih rapi daripada nested callback klasik."
            },
            {
                "q": "Method manakah yang menghapus seluruh elemen anak (isi konten) di dalam `<div id='hasil'>` namun tetap mempertahankan elemen `#hasil` itu sendiri?",
                "options": [
                    "$('#hasil').remove()",
                    "$('#hasil').empty()",
                    "$('#hasil').detach()",
                    "$('#hasil').clear()"
                ],
                "ans": 1,
                "exp": "`.empty()` mengosongkan inner DOM `#hasil` sebelum diisi tabel/kartu baru; `.remove()` menghapus `#hasil` sekaligus."
            },
            {
                "q": "Untuk menambahkan CSS banyak properti sekaligus dalam satu panggilan `.css()`, format argumennya di jQuery adalah:",
                "options": [
                    "$('#card').css('color: red; padding: 10px')",
                    "$('#card').css({ color: '#0d2e5c', backgroundColor: '#f8fafc', padding: '16px' })",
                    "$('#card').css(['color', 'red'])",
                    "$('#card').style({ ... })"
                ],
                "ans": 1,
                "exp": "Mengirimkan objek pasangan key-value JavaScript ke `.css({...})` menerapkan semua style sekaligus secara bersih."
            },
            {
                "q": "Salah satu alasan utama proyek web modern mulai beralih dari jQuery ke Vanilla JS ES6+ atau framework reaktif seperti Vue/React adalah:",
                "options": [
                    "jQuery tidak bisa berjalan di Chrome terbaru",
                    "API browser native modern (`fetch`, `querySelector`, `classList`, `animate`) sudah seragam lintas browser dan arsitektur komponen mempermudah pengelolaan state skala besar",
                    "jQuery melarang penggunaan Bootstrap",
                    "jQuery tidak mendukung JSON"
                ],
                "ans": 1,
                "exp": "Meski masih banyak dipakai di legacy project dan WordPress/Bootstrap lama, native DOM modern telah menyerap hampir semua kemudahan dasar jQuery."
            }
        ],
        "exam_question_count": 15
    },
    "python": {
        "title": "Sertifikat Kompetensi Pemrograman Python 3 & Otomasi",
        "code": "PY",
        "course_id": "python",
        "type": "course",
        "price": 19000,
        "original_price": 49000,
        "duration_minutes": 15,
        "passing_score": 70,
        "competencies": "Python 3.12 Core Syntax, Data Structures (Lists, Dictionaries, Tuples, Sets), List Comprehensions, Functions & Lambdas, OOP & Dunder Methods, Exception Handling & File I/O",
        "questions": [
            {
                "q": "Manakah struktur data bawaan Python yang bersifat ordered, mutable, dan mengizinkan adanya elemen duplikat?",
                "options": [
                    "Tuple",
                    "List",
                    "Set",
                    "Dictionary Keys"
                ],
                "ans": 1,
                "exp": "List (dibuat dengan kurung siku `[]`) bersifat terurut (ordered), dapat diubah isinya (mutable), dan mengizinkan duplikat."
            },
            {
                "q": "Apa output dari sintaks list comprehension `[x * 2 for x in range(4) if x % 2 == 0]` di Python?",
                "options": [
                    "[0, 4]",
                    "[0, 2, 4, 6]",
                    "[2, 4]",
                    "[0, 2]"
                ],
                "ans": 0,
                "exp": "range(4) menghasilkan 0, 1, 2, 3. Nilai genap adalah 0 dan 2. Dikalikan 2 menghasilkan [0, 4]."
            },
            {
                "q": "Dalam konsep Object-Oriented Programming Python, parameter pertama dari setiap method instansiasi di dalam class secara konvensi dinamakan apa?",
                "options": [
                    "this",
                    "self",
                    "cls",
                    "obj"
                ],
                "ans": 1,
                "exp": "self mewakili instance objek yang sedang diproses dan wajib disertakan sebagai argumen pertama method."
            },
            {
                "q": "Blok penanganan error apakah yang digunakan di Python untuk menangkap kesalahan saat runtime?",
                "options": [
                    "try ... catch ... finally",
                    "try ... except ... finally",
                    "test ... onError ... done",
                    "guard ... rescue ... ensure"
                ],
                "ans": 1,
                "exp": "Python menggunakan pasangan kata kunci try ... except untuk penanganan exception."
            },
            {
                "q": "Pernyataan `with open(\"data.txt\", \"r\") as f:` sangat disarankan saat membaca file karena:",
                "options": [
                    "Otomatis mengenkripsi isi file teks",
                    "Secara otomatis menutup file stream (context management) bahkan jika terjadi error di tengah pembacaan",
                    "Membaca file dengan kecepatan dua kali lipat",
                    "Mengubah file menjadi format JSON secara instan"
                ],
                "ans": 1,
                "exp": "Context manager with memastikan resource file ditutup dengan aman dan otomatis setelah blok with selesai."
            },
            {
                "q": "Fungsi anonim satu baris (inline anonymous function) di Python dideklarasikan menggunakan kata kunci:",
                "options": [
                    "def",
                    "lambda",
                    "func",
                    "inline"
                ],
                "ans": 1,
                "exp": "lambda arguments: expression digunakan untuk membuat fungsi anonim kecil satu baris."
            },
            {
                "q": "Perbedaan fundamental antara Tuple dan List di Python adalah:",
                "options": [
                    "Tuple bersifat immutable (tidak dapat diubah setelah dibuat), sedangkan List bersifat mutable",
                    "Tuple hanya dapat menyimpan angka",
                    "List tidak memiliki indeks urutan",
                    "Tuple dibuat dengan kurung kurawal `{}`"
                ],
                "ans": 0,
                "exp": "Tuple ditulis dengan tanda kurung biasa `()` dan bersifat immutable (isi nilainya tidak dapat ditambah/diubah/dihapus)."
            },
            {
                "q": "Metode dictionary manakah yang mengembalikan nilai dari kunci tertentu dan tidak memicu error KeyError jika kunci tersebut tidak ada?",
                "options": [
                    "dict.get(key, default)",
                    "dict[key]",
                    "dict.fetch(key)",
                    "dict.find(key)"
                ],
                "ans": 0,
                "exp": "metode .get() mengembalikan nilai default (atau None) jika kunci tidak ditemukan tanpa memicu KeyError crash."
            },
            {
                "q": "Panduan gaya penulisan kode resmi (style guide) standar yang diakui secara global untuk bahasa Python adalah:",
                "options": [
                    "ISO-9001",
                    "PEP 8",
                    "RFC-2616",
                    "Python Standard Guidelines 2026"
                ],
                "ans": 1,
                "exp": "PEP 8 (Python Enhancement Proposal 8) adalah panduan gaya penulisan kode Python yang menjadi acuan standar industri."
            },
            {
                "q": "Fungsi bawaan manakah yang mengembalikan panjang jumlah item dalam sebuah koleksi (string, list, tuple, dict)?",
                "options": [
                    "count()",
                    "size()",
                    "len()",
                    "length()"
                ],
                "ans": 2,
                "exp": "len() adalah built-in function Python untuk menghitung jumlah elemen dalam objek kontainer."
            },
            {
                "q": "Apa perbedaan paling mendasar antara `list` (`[1, 2, 3]`) dan `tuple` (`(1, 2, 3)`) di Python?",
                "options": [
                    "`list` bersifat *mutable* (isinya bisa diubah/ditambah/dihapus), sedangkan `tuple` bersifat *immutable* (tetap setelah dibuat dan sedikit lebih hemat memori)",
                    "`tuple` hanya bisa menyimpan angka bulat",
                    "`list` tidak dapat di-index memakai `[0]`",
                    "Keduanya identik 100%"
                ],
                "ans": 0,
                "exp": "`tuple` ideal untuk data konstan tetap (seperti koordinat `(lat, lng)` atau return multi-nilai fungsi) serta bisa dijadikan key `dict`."
            },
            {
                "q": "Sintaks List Comprehension manakah yang menghasilkan daftar bilangan kuadrat hanya untuk angka genap dari 0 sampai 9?",
                "options": [
                    "[x*x for x in range(10) if x % 2 == 0]",
                    "[for x in range(10): x*x]",
                    "{x*x where x % 2 == 0}",
                    "map(range(10), x**2)"
                ],
                "ans": 0,
                "exp": "List comprehension `[ekspresi for item in iterable if kondisi]` sangat ringkas dan Pythonic."
            },
            {
                "q": "Mengapa mengambil nilai dictionary dengan `user.get('alamat', 'Tidak ada')` lebih aman daripada `user['alamat']`?",
                "options": [
                    "`user['alamat']` melempar `KeyError` yang menghentikan program jika key tidak ada, sedangkan `.get()` mengembalikan nilai default tanpa crash",
                    "`.get()` otomatis menyimpan data ke database",
                    "`user['alamat']` selalu bernilai None",
                    "`.get()` mengubah dictionary menjadi JSON"
                ],
                "ans": 0,
                "exp": "`.get(key, default)` adalah praktik defensif terbaik saat membaca data kamus atau payload API."
            },
            {
                "q": "Struktur data Python manakah yang secara otomatis menghilangkan nilai duplikat dan mendukung operasi himpunan (irisan/gabungan) super cepat?",
                "options": [
                    "list",
                    "set",
                    "tuple",
                    "deque"
                ],
                "ans": 1,
                "exp": "`set` (`{1, 2, 3}` atau `set(list_data)`) berbasis hash table dan menjamin keunikan elemen."
            },
            {
                "q": "Pada pemrograman Python modern (PEP 498), bagaimana cara memformat variabel `nama` dan `skor` (2 angka di belakang koma) secara paling rapi dan cepat?",
                "options": [
                    "'Nama: ' + nama + ', Skor: ' + str(skor)",
                    "f'Nama: {nama}, Skor: {skor:.2f}'",
                    "'Nama: %s'.join(nama)",
                    "print(nama, :2f)"
                ],
                "ans": 1,
                "exp": "f-string (`f'...'`) paling mudah dibaca, mendukung ekspresi inline dan format specifier seperti `:.2f`."
            },
            {
                "q": "Kegunaan blok `with open('data.txt', 'r', encoding='utf-8') as f:` adalah:",
                "options": [
                    "Membuat file menjadi read-only selamanya",
                    "Menggunakan Context Manager agar file otomatis ditutup kembali ketika blok selesai walau terjadi error di tengah jalan",
                    "Mengompres file menjadi ZIP",
                    "Membaca file langsung dari internet"
                ],
                "ans": 1,
                "exp": "`with` memanggil `__exit__()` otomatis sehingga file handle tidak pernah bocor."
            },
            {
                "q": "Apa fungsi `*args` dan `**kwargs` dalam definisi fungsi `def proses(*args, **kwargs):`?",
                "options": [
                    "Menghitung perkalian pangkat dua",
                    "Mengizinkan fungsi menerima jumlah argumen posisional variabel (`tuple`) dan argumen kata kunci variabel (`dict`) secara fleksibel",
                    "Mendeklarasikan pointer C di Python",
                    "Menghentikan eksekusi fungsi"
                ],
                "ans": 1,
                "exp": "`*args` mengemas argumen tanpa nama menjadi tuple; `**kwargs` mengemas keyword arguments (`key=val`) menjadi dictionary."
            },
            {
                "q": "Dalam OOP Python, arti parameter pertama `self` pada method kelas (`def perkenalan(self):`) adalah:",
                "options": [
                    "Kata kunci wajib global statis",
                    "Referensi ke instance objek saat ini sehingga method bisa mengakses atribut milik objek tersebut (`self.nama`)",
                    "Nama kelas induk otomatis",
                    "Variabel integer berurutan"
                ],
                "ans": 1,
                "exp": "Saat `siswa.perkenalan()` dipanggil, Python otomatis meneruskan `siswa` sebagai argumen pertama `self`."
            },
            {
                "q": "Mengapa proyek Python profesional sangat wajib menggunakan **Virtual Environment (`python -m venv .venv`)**?",
                "options": [
                    "Agar Python berjalan 10x lebih cepat secara otomatis",
                    "Mengisolasi paket & versi library (`pip install`) per proyek supaya versi Django/Pandas antar proyek tidak saling bentrok di sistem global",
                    "Untuk membuat kode Python bisa dijalankan tanpa Python",
                    "Menggantikan file `.py` menjadi `.exe`"
                ],
                "ans": 1,
                "exp": "Virtual environment + `requirements.txt` memastikan aplikasi dapat direproduksi konsisten di mesin developer lain maupun server produksi."
            },
            {
                "q": "Apa perbedaan mendasar antara fungsi `return` biasa dan `yield` (Generator) saat memproses file log berukuran 10 GB?",
                "options": [
                    "`yield` memproses dan menghasilkan item satu per satu secara *lazy* dengan konsumsi RAM minimal, sedangkan `return list` memuat seluruh data ke memori sekaligus",
                    "`yield` selalu lebih lambat 100 kali",
                    "`return` hanya bekerja pada string",
                    "Keduanya identik di memori"
                ],
                "ans": 0,
                "exp": "Generator (`yield`) menghemat memori luar biasa saat membaca streaming dataset besar."
            },
            {
                "q": "Dalam pustaka `requests` Python untuk memanggil REST API dan mengecek error HTTP 4xx/5xx, pola yang paling tepat adalah:",
                "options": [
                    "r = requests.get(url, timeout=10); r.raise_for_status(); data = r.json()",
                    "r = requests.open(url); r.toString()",
                    "requests.fetch(url).parse()",
                    "urllib.ignore_errors(url)"
                ],
                "ans": 0,
                "exp": "Selalu pasang `timeout` agar program tak menggantung selamanya dan panggil `raise_for_status()` sebelum `.json()`."
            },
            {
                "q": "Pada ekosistem Data Science Python, perbedaan peran **NumPy** dan **Pandas** adalah:",
                "options": [
                    "NumPy menyediakan array numerik multidimensi super cepat berkecepatan C, sedangkan Pandas dibangun di atasnya dengan `DataFrame` (tabel berlabel kolom & baris) untuk olah data tabular/CSV",
                    "Pandas hanya untuk game 3D",
                    "NumPy hanya untuk membuat web HTML",
                    "Keduanya adalah database SQL"
                ],
                "ans": 0,
                "exp": "Kombinasi NumPy + Pandas + Matplotlib/Seaborn menjadi tulang punggung analisis data & Machine Learning Python."
            },
            {
                "q": "Apa arti pesan kesalahan `IndentationError: expected an indented block` di Python?",
                "options": [
                    "Lupa memasang titik koma `;` di akhir baris",
                    "Blok di dalam `if`, `for`, `def`, atau `class` tidak diberi indentasi spasi yang konsisten (standar PEP 8: 4 spasi)",
                    "Nama file tidak berakhiran `.py`",
                    "Tipe data string dan int dicampur"
                ],
                "ans": 1,
                "exp": "Python menentukan struktur blok kode lewat indentasi spasi, bukan kurung kurawal `{}`."
            },
            {
                "q": "Di Python, `if __name__ == '__main__':` di bagian bawah modul berfungsi untuk:",
                "options": [
                    "Menjalankan fungsi walaupun modul sekadar di-`import` oleh file lain",
                    "Memastikan blok kode di dalamnya hanya dieksekusi jika file tersebut dijalankan langsung sebagai skrip utama, bukan saat di-`import` sebagai library",
                    "Mendeklarasikan fungsi utama C++",
                    "Membuat program loop tak terbatas"
                ],
                "ans": 1,
                "exp": "Pola ini menjaga agar modul tetap aman digunakan ulang (`import`) tanpa memicu eksekusi skrip demo di bawahnya."
            },
            {
                "q": "Manakah sifat slicing string/list `teks[::-1]` di Python?",
                "options": [
                    "Menghapus elemen terakhir",
                    "Membalikkan urutan seluruh karakter/elemen string atau list secara ringkas",
                    "Mengurutkan secara alfabetis",
                    "Mengambil elemen indeks ganjil saja"
                ],
                "ans": 1,
                "exp": "Step `-1` pada slice `[start:stop:step]` menelusuri urutan dari belakang ke depan."
            },
            {
                "q": "Kegunaan `try ... except ValueError as e:` dalam Python adalah:",
                "options": [
                    "Mengabaikan semua bug di seluruh proyek tanpa log",
                    "Menangkap kesalahan konversi nilai yang spesifik (misal `int('abc')`) secara terkendali tanpa mematikan program mendadak",
                    "Mempercepat loop while",
                    "Menghapus variabel error"
                ],
                "ans": 1,
                "exp": "Selalu tangkap tipe exception spesifik (seperti `ValueError`, `FileNotFoundError`) alih-alih `except:` polos."
            },
            {
                "q": "Apa fungsi **Decorator** `@ukur_waktu` di atas definisi fungsi Python?",
                "options": [
                    "Menambahkan komentar dekoratif warna",
                    "Membungkus fungsi target dengan fungsi wrapper untuk menambah perilaku sebelum/sesudah eksekusi (seperti logging, cache `@lru_cache`, cek autentikasi `@login_required`) tanpa mengubah isi fungsi asli",
                    "Menghapus fungsi setelah dijalankan",
                    "Mengubah Python menjadi bahasa statis"
                ],
                "ans": 1,
                "exp": "Decorator banyak dipakai di Flask, FastAPI, Django, dan pytest."
            },
            {
                "q": "Dalam **FastAPI** (framework backend Python modern), keunggulan utama penggunaan **Type Hints** + **Pydantic** adalah:",
                "options": [
                    "Memaksa penulisan kode XML manual",
                    "Otomatis memvalidasi tipe payload JSON masuk/keluar sekaligus menghasilkan dokumentasi interaktif OpenAPI / Swagger UI secara gratis",
                    "Menghilangkan kebutuhan port TCP",
                    "Hanya berjalan di Windows"
                ],
                "ans": 1,
                "exp": "Type hints di Python 3.12 bukan sekadar dokumentasi, tapi juga dimanfaatkan alat seperti FastAPI, Pydantic, dan mypy."
            },
            {
                "q": "Untuk menghindari perangkap *mutable default argument* saat membuat parameter fungsi default berupa list kosong, cara yang BENAR adalah:",
                "options": [
                    "def tambah_item(item, daftar=[]): daftar.append(item)",
                    "def tambah_item(item, daftar=None): daftar = [] if daftar is None else daftar; daftar.append(item)",
                    "def tambah_item(item, daftar=()): daftar.append(item)",
                    "def tambah_item(item, daftar='[]'): ..."
                ],
                "ans": 1,
                "exp": "Nilai default parameter `[]` di Python dievaluasi sekali saat fungsi didefinisikan, sehingga akan terbagi lintas pemanggilan bila tidak memakai `None`."
            },
            {
                "q": "Saat membangun skrip Machine Learning di `scikit-learn`, mengapa dataset WAJIB dipisah menjadi `train_test_split` sebelum melatih model?",
                "options": [
                    "Untuk memperbesar ukuran file CSV",
                    "Agar kita bisa mengevaluasi kemampuan generalisasi model pada data baru yang belum pernah dilihat saat training, guna mendeteksi *overfitting*",
                    "Karena `scikit-learn` hanya menerima maksimal 10 baris",
                    "Untuk menghapus label target"
                ],
                "ans": 1,
                "exp": "Evaluasi pada test set terpisah mencegah model sekadar menghafal data latih (*data leakage* / overfitting)."
            }
        ],
        "exam_question_count": 15
    },
    "uiux": {
        "title": "Sertifikat Kompetensi Desain UI/UX & Prototyping Figma",
        "code": "UIUX",
        "course_id": "uiux",
        "type": "course",
        "price": 19000,
        "original_price": 49000,
        "duration_minutes": 15,
        "passing_score": 70,
        "competencies": "Design Thinking Process, Figma Auto-Layout & Constraints, Design Systems & Component Variants, Information Architecture, Heuristic Usability Evaluation, Interactive Prototyping",
        "questions": [
            {
                "q": "Lima tahapan utama dalam metodologi Design Thinking yang berpusat pada pengguna (User-Centered) secara berurutan adalah:",
                "options": [
                    "Empathize -> Define -> Ideate -> Prototype -> Test",
                    "Ideate -> Design -> Code -> Test -> Deploy",
                    "Research -> Wireframe -> Visual -> Launch -> Maintain",
                    "Define -> Sketch -> Prototype -> Feedback -> Finalize"
                ],
                "ans": 0,
                "exp": "Model Design Thinking standar d.school Stanford: Empathize (Memahami) -> Define (Merumuskan) -> Ideate (Menggagas ide) -> Prototype (Membuat purwarupa) -> Test (Uji coba pengguna)."
            },
            {
                "q": "Fitur apakah di Figma yang memungkinkan tata letak tombol atau card bertambah atau menyusut secara otomatis menyesuaikan ukuran konten teks di dalamnya?",
                "options": [
                    "Smart Animate",
                    "Auto Layout",
                    "Component Sets",
                    "Vector Networks"
                ],
                "ans": 1,
                "exp": "Auto Layout di Figma (serupa dengan CSS Flexbox) memungkinkan frame secara dinamis menyesuaikan ukuran kontennya lengkap dengan padding dan spacing."
            },
            {
                "q": "Representasi fiktif terperinci mengenai calon pengguna ideal yang dibuat berdasarkan riset kualitatif dan kuantitatif disebut:",
                "options": [
                    "User Persona",
                    "Wireframe",
                    "Customer Journey Map",
                    "Moodboard"
                ],
                "ans": 0,
                "exp": "User Persona adalah profil representatif pengguna yang mencakup demografi, motivasi, pain points, dan tujuan penggunaan produk."
            },
            {
                "q": "Perbedaan utama antara Wireframe (Low-Fidelity) dan Mockup (High-Fidelity) adalah:",
                "options": [
                    "Wireframe fokus pada hierarki informasi dan struktur tata letak tanpa warna atau aset visual detail, sedangkan Mockup menyajikan visualisasi realistis dengan palet warna, tipografi, dan aset grafis final",
                    "Wireframe dibuat setelah aplikasi selesai di-coding",
                    "Mockup hanya berupa sketsa pensil di kertas",
                    "Tidak ada perbedaan antara keduanya dalam desain produk"
                ],
                "ans": 0,
                "exp": "Wireframe mengutamakan fungsi dan struktur dasar arsitektur informasi, sedangkan Mockup fokus pada estetika visual mendalam."
            },
            {
                "q": "Tujuan pembuatan Design System (Komponen, Typography, Color Palette, Token) dalam tim produk digital adalah:",
                "options": [
                    "Mengurangi ukuran file figma menjadi nol kilobyte",
                    "Menjaga konsistensi visual di seluruh modul produk serta mempercepat kolaborasi antara desainer UI dan tim engineer/developer",
                    "Menggantikan peran pengujian usability testing",
                    "Menghindari penggunaan software selain Figma"
                ],
                "ans": 1,
                "exp": "Design System menciptakan satu sumber kebenaran (single source of truth) yang menjamin konsistensi visual dan efisiensi kerja tim."
            },
            {
                "q": "Prinsip Heuristik Nielsen manakah yang menyatakan bahwa sistem harus selalu memberi tahu pengguna mengenai apa yang sedang terjadi melalui umpan balik tepat waktu (misal progress bar saat loading)?",
                "options": [
                    "Visibility of System Status",
                    "Match Between System and Real World",
                    "User Control and Freedom",
                    "Error Prevention"
                ],
                "ans": 0,
                "exp": "Visibility of System Status memastikan pengguna selalu mendapat feedback instan mengenai status operasi sistem (seperti status loading atau berhasil disimpan)."
            },
            {
                "q": "Dalam fitur Component Figma, apa fungsi dari `Variants`?",
                "options": [
                    "Menghapus layer yang tidak terpakai",
                    "Mengelompokkan berbagai variasi status dari komponen yang sama (misal Button: Default, Hover, Active, Disabled) ke dalam satu wadah terpadu",
                    "Mengekspor aset langsung ke format APK",
                    "Membuat salinan file proyek baru"
                ],
                "ans": 1,
                "exp": "Variants menyatukan berbagai variasi state, ukuran, dan tema dari satu komponen ke dalam satu kesatuan teratur."
            },
            {
                "q": "Standar rasio kontras warna teks terhadap latar belakang minimal menurut pedoman aksesibilitas WCAG 2.1 level AA untuk teks normal adalah:",
                "options": [
                    "2:1",
                    "3:1",
                    "4.5:1",
                    "7:1"
                ],
                "ans": 2,
                "exp": "WCAG level AA menetapkan rasio kontras minimal 4.5:1 untuk teks biasa dan 3:1 untuk teks berukuran besar agar nyaman dibaca semua kalangan."
            },
            {
                "q": "Metode pengujian interaksi antarmuka kepada pengguna nyata untuk mengukur kemudahan, kecepatan, dan hambatan pengguna dalam menyelesaikan tugas tertentu disebut:",
                "options": [
                    "A/B Testing",
                    "Usability Testing",
                    "Card Sorting",
                    "Heuristic Evaluation"
                ],
                "ans": 1,
                "exp": "Usability Testing melibatkan observasi langsung terhadap user saat berinteraksi dengan purwarupa untuk menemukan friksi desain."
            },
            {
                "q": "Transisi animasi di Figma Prototype yang secara cerdas mendeteksi layer dengan nama yang sama untuk menghasilkan pergerakan transisi halus antar-frame disebut:",
                "options": [
                    "Dissolve",
                    "Smart Animate",
                    "Move In",
                    "Push"
                ],
                "ans": 1,
                "exp": "Smart Animate mencocokkan layer identik antar-frame dan menginterpolasi perubahan posisi, rotasi, ukuran, dan opacity secara mulus."
            },
            {
                "q": "Apa kepanjangan dan fungsi **Information Architecture (IA)** sebelum desainer menggambar tampilan high-fidelity di Figma?",
                "options": [
                    "Mengatur warna gradien tombol saja",
                    "Menyusun struktur pengelompokan konten, navigasi, dan hierarki halaman agar pengguna mudah menemukan informasi yang dicari",
                    "Memilih font dekoratif unik",
                    "Menulis query database MySQL"
                ],
                "ans": 1,
                "exp": "IA yang baik (sering divalidasi dengan *Card Sorting* dan *Tree Testing*) mencegah pengguna tersesat di dalam aplikasi."
            },
            {
                "q": "Metode riset UX **Card Sorting** digunakan terutama untuk:",
                "options": [
                    "Menguji kecepatan server backend",
                    "Memahami model mental pengguna tentang bagaimana menu dan kategori konten sebaiknya dikelompokkan",
                    "Mengukur rasio kontras warna",
                    "Membuat animasi loading"
                ],
                "ans": 1,
                "exp": "Dalam Card Sorting, partisipan mengelompokkan label topik ke kategori yang masuk akal bagi mereka."
            },
            {
                "q": "Prinsip **Hick's Law** dalam desain antarmuka menyatakan bahwa:",
                "options": [
                    "Semakin banyak pilihan tombol di layar, semakin cepat pengguna memilih",
                    "Waktu yang dibutuhkan seseorang untuk mengambil keputusan meningkat seiring bertambahnya jumlah dan kompleksitas pilihan yang disajikan",
                    "Semua tombol harus berwarna merah",
                    "Menu navigasi wajib minimal 15 item"
                ],
                "ans": 1,
                "exp": "Hick's Law mendorong penyederhanaan opsi (misal progresif disclosure atau pengelompokan kategori) untuk mengurangi beban kognitif."
            },
            {
                "q": "Apa pesan utama **Fitts's Law** saat merancang tombol utama (CTA) di layar mobile?",
                "options": [
                    "Tombol penting (seperti 'Bayar Sekarang') sebaiknya cukup besar dan berada di area yang mudah dijangkau ibu jari (*thumb zone*)",
                    "Tombol utama harus disembunyikan di sudut kiri atas",
                    "Semua tombol harus berukuran 8x8 px",
                    "Font tombol wajib kapital semua"
                ],
                "ans": 0,
                "exp": "Target yang lebih besar dan lebih dekat jaraknya lebih cepat serta akurat disentuh tanpa salah klik."
            },
            {
                "q": "Apa yang dimaksud **Hierarchy Visual** (*Visual Hierarchy*) pada sebuah halaman landing page atau dashboard?",
                "options": [
                    "Menjadikan seluruh teks berukuran sama 14px",
                    "Mengatur perbedaan ukuran, ketebalan, warna, kontras, dan jarak spasi agar mata pengguna otomatis melihat elemen paling penting terlebih dahulu",
                    "Mengisi 100% ruang kosong dengan ikon",
                    "Mengurutkan layer Figma secara alfabetis"
                ],
                "ans": 1,
                "exp": "Visual hierarchy memandu fokus mata: Judul Utama -> Subjudul/Manfaat -> Tombol CTA -> Detail Pendukung."
            },
            {
                "q": "Mengapa penggunaan **8pt Grid System** (kelipatan 4px/8px seperti 8, 16, 24, 32, 48px) populer dalam Design System Figma?",
                "options": [
                    "Karena layar monitor tidak mendukung angka ganjil",
                    "Menciptakan ritme spasi yang konsisten, rapi, dan selaras dengan sistem skala DPI berbagai perangkat Android/iOS/Web",
                    "Menghemat ukuran file JPG",
                    "Wajib hukum internasional"
                ],
                "ans": 1,
                "exp": "Sistem grid kelipatan 8px menghilangkan tebak-tebakan spacing antara UI Designer dan Frontend Engineer."
            },
            {
                "q": "Perbedaan antara **Microcopy** dan **Lorem Ipsum** dalam perancangan antarmuka modern adalah:",
                "options": [
                    "Microcopy menulis teks realistis yang membantu user (label error jelas, placeholder contoh, teks tombol spesifik), sedangkan Lorem Ipsum adalah teks dummy yang sering menyembunyikan masalah layout teks nyata",
                    "Lorem Ipsum lebih baik untuk halaman produksi",
                    "Microcopy hanya dipakai di footer hak cipta",
                    "Tidak ada perbedaan"
                ],
                "ans": 0,
                "exp": "Menulis UX Writing / Microcopy nyata sejak fase desain mencegah teks tombol kepanjangan atau pesan error membingungkan."
            },
            {
                "q": "Dalam **Jakob Nielsen's 10 Usability Heuristics**, prinsip *Error Prevention* bermakna:",
                "options": [
                    "Menampilkan kode error SQL 500 lengkap kepada pengguna",
                    "Merancang antarmuka agar mencegah kesalahan terjadi sejak awal (misal konfirmasi sebelum hapus permanen, menonaktifkan tanggal lampau pada kalender booking)",
                    "Membiarkan user salah lalu menyuruh ulang dari awal",
                    "Menghapus semua tombol Batal"
                ],
                "ans": 1,
                "exp": "Lebih baik mencegah terjadinya kesalahan daripada sekadar menulis pesan error setelah kesalahan terlanjur terjadi."
            },
            {
                "q": "Apa tujuan utama membuat **User Flow** sebelum menggambar semua layar mockup?",
                "options": [
                    "Memilih ilustrasi 3D terbaik",
                    "Memetakan langkah demi langkah alur perjalanan pengguna (termasuk percabangan gagal/berhasil) untuk menyelesaikan satu tugas spesifik seperti checkout",
                    "Menghitung biaya server hosting",
                    "Membuat logo perusahaan"
                ],
                "ans": 1,
                "exp": "User flow memastikan tidak ada jalan buntu (*dead-end screen*) atau skenario terlewat sebelum masuk ke tahap visual."
            },
            {
                "q": "Dalam fitur **Constraints** di Figma (seperti `Left & Right`, `Center`, `Scale`), fungsinya adalah:",
                "options": [
                    "Mengunci layer agar tidak bisa dihapus selamanya",
                    "Menentukan bagaimana elemen di dalam Frame beradaptasi posisi atau ukurannya ketika ukuran layar/frame diubah (responsivitas)",
                    "Menambahkan efek blur latar",
                    "Mengekspor file ke video MP4"
                ],
                "ans": 1,
                "exp": "Constraints memampukan satu komponen atau halaman beradaptasi rapi antara ukuran layar iPhone SE, Android besar, hingga tablet."
            },
            {
                "q": "Apa fungsi **Design Tokens** (Variables di Figma untuk Color, Spacing, Radius) saat handoff ke tim Developer?",
                "options": [
                    "Untuk membayar langganan Figma bulanan",
                    "Menyamakan penamaan abstrak nilai desain (mis. `color-bg-primary`, `space-md`) antara Figma dan kode CSS/Flutter/Tailwind agar mudah di-update dan mendukung Dark Mode",
                    "Membuat gambar PNG beresolusi 8K",
                    "Menggantikan database user"
                ],
                "ans": 1,
                "exp": "Design tokens menjembatani Figma Variables langsung ke CSS Custom Properties atau ThemeData Flutter."
            },
            {
                "q": "Apa perbedaan antara **A/B Testing** dan **Moderated Usability Testing**?",
                "options": [
                    "Usability Testing mengamati secara kualitatif beberapa user menjalankan tugas untuk memahami *mengapa* terjadi hambatan; A/B Testing membandingkan dua variasi desain langsung secara kuantitatif pada trafik live untuk melihat mana yang konversinya lebih tinggi",
                    "Keduanya hanya dilakukan oleh QA Engineer tanpa desainer",
                    "A/B Testing dilakukan sebelum wireframe ada",
                    "Usability Testing tidak melibatkan manusia"
                ],
                "ans": 0,
                "exp": "Usability testing menjawab *why* (mengapa user bingung); A/B testing menjawab *which performs better* (mana lebih efektif secara angka)."
            },
            {
                "q": "Mengapa sebaiknya menghindari penggunaan warna semata (misal hanya border merah tanpa ikon atau teks pesan) untuk menandakan input form error?",
                "options": [
                    "Karena warna merah terlalu terang",
                    "Pengguna dengan gangguan buta warna atau pengguna screen reader tidak akan menangkap status error jika tidak ada teks keterangan atau ikon pendukung",
                    "Karena CSS tidak mendukung warna merah",
                    "Agar form terlihat lebih polos"
                ],
                "ans": 1,
                "exp": "Sesuai WCAG, jangan mengandalkan warna sebagai satu-satunya penyampai informasi (*Use of Color*)."
            },
            {
                "q": "Apa yang dimaksud dengan **Empty State** dan mengapa penting didesain dengan baik?",
                "options": [
                    "Halaman error 404 server mati",
                    "Tampilan saat daftar data user masih kosong (misal keranjang kosong atau belum ada pesanan), yang seharusnya memberi panduan ramah & tombol aksi jelas alih-alih layar putih kosong",
                    "Mode desain tanpa warna hitam putih",
                    "Bagian footer paling bawah"
                ],
                "ans": 1,
                "exp": "Empty state yang baik membimbing pengguna baru (*onboarding*) melakukan aksi pertama yang bermakna."
            },
            {
                "q": "Prinsip **Gestalt: Proximity** dalam tata letak UI menjelaskan bahwa:",
                "options": [
                    "Elemen yang memiliki bayangan tebal akan terlihat paling dekat",
                    "Elemen-elemen yang ditempatkan berdekatan secara jarak fisik dipersepsikan oleh otak pengguna sebagai satu kelompok yang saling berhubungan",
                    "Semua elemen harus diberi garis kotak tebal",
                    "Warna cerah selalu lebih menarik daripada gelap"
                ],
                "ans": 1,
                "exp": "Memakai jarak (*whitespace* / proximity) antara label dengan inputnya, serta jarak lebih lebar antar-grup field, membuat form mudah dipindai tanpa perlu banyak garis pemisah."
            },
            {
                "q": "Saat melakukan **Developer Handoff** di Figma (Dev Mode), aset ikon vektor seperti logo atau icon navigasi paling tepat diekspor dalam format:",
                "options": [
                    "BMP atau TIFF",
                    "SVG (Scalable Vector Graphics) agar tajam di semua kerapatan piksel layar sekaligus ringan",
                    "JPG kualitas 100%",
                    "PDF 10 halaman"
                ],
                "ans": 1,
                "exp": "SVG adalah format vektor berbasis XML yang tetap super tajam di layar Retina/4K maupun ukuran kecil."
            },
            {
                "q": "Apa arti metrik **Task Completion Rate** dan **Time on Task** dalam laporan Usability Testing?",
                "options": [
                    "Kecepatan internet dan ukuran RAM laptop penguji",
                    "Persentase tugas yang berhasil diselesaikan pengguna tanpa gagal & durasi rata-rata yang dibutuhkan untuk menyelesaikannya",
                    "Jumlah warna yang dipakai di UI",
                    "Jumlah follower Instagram produk"
                ],
                "ans": 1,
                "exp": "Kedua metrik ini mengukur efektivitas dan efisiensi alur desain secara objektif."
            },
            {
                "q": "Apa peran **Skeleton Screen** saat menunggu data dimuat dari server?",
                "options": [
                    "Menampilkan halaman login ulang",
                    "Memberi pratinjau struktur kerangka konten beranimasi halus agar pengguna merasakan halaman dimuat lebih cepat dibanding spinner putar kosong (*perceived performance*)",
                    "Menyembunyikan fitur berbayar",
                    "Mengirim laporan bug ke admin"
                ],
                "ans": 1,
                "exp": "Skeleton loading mengurangi rasa bosan/ragu pengguna saat aplikasi mengambil data API."
            },
            {
                "q": "Dalam merancang **Mobile Touch Target**, ukuran area sentuh minimal yang direkomendasikan Apple HIG & Material Design agar mudah diklik jari tanpa salah tekan adalah sekitar:",
                "options": [
                    "12 x 12 dp/pt",
                    "44 x 44 pt (iOS) hingga 48 x 48 dp (Android)",
                    "100 x 100 dp",
                    "20 x 20 px"
                ],
                "ans": 1,
                "exp": "Ikon visualnya boleh 24px, namun wrapper area klik/padding-nya tetap minimal 44–48px."
            },
            {
                "q": "Apa fungsi utama **Customer Journey Map (CJM)** dibanding sekadar daftar fitur?",
                "options": [
                    "Menampilkan struktur kode PHP backend",
                    "Memvisualisasikan fase pengalaman pengguna dari awal hingga akhir (Awareness -> Pertimbangan -> Pakai -> Dukungan), lengkap dengan emosi, touchpoint, dan titik friksi/peluang perbaikan",
                    "Menggambar sketsa ikon SVG",
                    "Membuat jadwal rilis programmer"
                ],
                "ans": 1,
                "exp": "CJM membantu seluruh tim produk berempati pada konteks lengkap pengguna, bahkan di luar layar aplikasi."
            }
        ],
        "exam_question_count": 15
    },
    "qa": {
        "title": "Sertifikat Kompetensi QA & Software Testing Engineering",
        "code": "QA",
        "course_id": "qa",
        "type": "course",
        "price": 19000,
        "original_price": 49000,
        "duration_minutes": 15,
        "passing_score": 70,
        "competencies": "ISTQB Testing Principles & STLC, Black-Box Design (EP & BVA), Bug Lifecycle Reporting, Unit Testing & TDD/BDD Gherkin, REST API Testing (Postman), Playwright E2E & POM, Performance k6 & Security OWASP Top 10",
        "questions": [
            {
                "q": "Salah satu dari 7 Prinsip Pengujian menurut standar ISTQB menyatakan \"Pesticide Paradox\". Apa makna praktis prinsip tersebut?",
                "options": [
                    "Testing dapat membuktikan 100% aplikasi bebas dari bug",
                    "Jika test case yang sama dijalankan berulang-ulang tanpa pembaruan, pengujian tersebut tidak akan menemukan bug baru",
                    "Bug selalu tersebar merata di setiap modul aplikasi",
                    "Pengujian sebaiknya dilakukan hanya tepat sebelum rilis produksi"
                ],
                "ans": 1,
                "exp": "Seperti hama yang kebal terhadap pestisida yang sama, test case harus ditinjau dan diperbarui berkala agar mampu menangkap cacat baru."
            },
            {
                "q": "Untuk field input diskon dengan aturan valid 1% hingga 50%, pasangan nilai batas paling efektif menurut teknik Boundary Value Analysis (BVA) adalah:",
                "options": [
                    "0, 1, 2, 49, 50, 51",
                    "10, 20, 30, 40",
                    "5, 25, 45",
                    "-100, 25, 200"
                ],
                "ans": 0,
                "exp": "BVA memfokuskan uji pada batas bawah-atas dan titik tetangganya tepat di dalam/luar batas (min-1, min, min+1, max-1, max, max+1)."
            },
            {
                "q": "Sebuah logo perusahaan di halaman login terpotong sedikit secara visual sehingga merusak citra saat presentasi ke klien besar, meski fitur login berjalan lancar. Klasifikasi bug report yang paling tepat adalah:",
                "options": [
                    "Critical Severity - Low Priority",
                    "Low Severity - High Priority",
                    "High Severity - Low Priority",
                    "Blocker Severity - Medium Priority"
                ],
                "ans": 1,
                "exp": "Dampak fungsional teknisnya kecil (Low Severity), tetapi urgensi bisnis menjelang presentasi klien tinggi (High Priority)."
            },
            {
                "q": "Dalam piramida pengujian modern (Testing Pyramid), lapisan tes manakah yang seharusnya memiliki porsi terbanyak dan waktu eksekusi tercepat?",
                "options": [
                    "End-to-End (E2E) UI Test",
                    "Manual Exploratory Test",
                    "Unit Test",
                    "Soak Performance Test"
                ],
                "ans": 2,
                "exp": "Unit Test menguji fungsi/logika terisolasi dalam milidetik sehingga murah, cepat memberi umpan balik, dan mendominasi fondasi piramida."
            },
            {
                "q": "Urutan siklus Test-Driven Development (TDD) yang benar saat mengembangkan fungsi baru adalah:",
                "options": [
                    "Refactor -> Green -> Red",
                    "Red (tulis test gagal) -> Green (tulis kode minimal agar lulus) -> Refactor (rapikan kode)",
                    "Code -> Deploy -> Test",
                    "Green -> Red -> Deploy"
                ],
                "ans": 1,
                "exp": "TDD dimulai dengan menulis test yang gagal (Red), mengimplementasikan kode secukupnya agar lulus (Green), lalu menyempurnakan struktur (Refactor)."
            },
            {
                "q": "Dalam Behavior-Driven Development (BDD) format Gherkin, kata kunci `Given - When - Then` berturut-turut merepresentasikan:",
                "options": [
                    "Author, Tanggal Rilis, dan Server",
                    "Kondisi awal (Prasyarat), Aksi pemicu pengguna, dan Hasil yang diharapkan",
                    "Endpoint API, Status Code, dan Latency",
                    "Browser, Resolusi Layar, dan Screenshot"
                ],
                "ans": 1,
                "exp": "Given menetapkan konteks/prasyarat, When menjalankan aksi pengguna/sistem, dan Then memverifikasi keluaran yang diharapkan."
            },
            {
                "q": "Saat melakukan API Testing untuk endpoint `POST /api/login` menggunakan password yang salah, status code HTTP dan perilaku paling tepat yang harus divalidasi adalah:",
                "options": [
                    "200 OK dengan data user kosong",
                    "401 Unauthorized dengan pesan error jelas tanpa membocorkan apakah email terdaftar atau tidak",
                    "500 Internal Server Error",
                    "404 Not Found"
                ],
                "ans": 1,
                "exp": "Kegagalan autentikasi harus mengembalikan 401 Unauthorized, bukan 200 OK atau crash 500."
            },
            {
                "q": "Mengapa penggunaan Page Object Model (POM) dan locator semantik seperti `getByRole()` di Playwright sangat dianjurkan dibanding XPath panjang yang rapuh?",
                "options": [
                    "Agar file tes menjadi lebih besar dan sulit dibaca",
                    "Memisahkan definisi elemen UI dari alur skenario tes sehingga perubahan struktur DOM cukup diperbaiki di satu tempat dan selaras dengan aksesibilitas",
                    "Karena Playwright tidak mendukung selector CSS sama sekali",
                    "Untuk melewati validasi keamanan CSRF di server"
                ],
                "ans": 1,
                "exp": "POM memusatkan locator halaman dan getByRole memastikan selector tahan terhadap perubahan kelas CSS sekaligus memverifikasi aksesibilitas."
            },
            {
                "q": "Dalam Performance Testing menggunakan k6 atau JMeter, perbedaan utama antara Load Test dan Spike Test adalah:",
                "options": [
                    "Load Test menguji lalu lintas normal hingga puncak terprediksi, sedangkan Spike Test menguji lonjakan trafik ekstrem yang datang tiba-tiba dalam waktu singkat",
                    "Load Test hanya untuk database lokal, Spike Test hanya untuk HTML statis",
                    "Spike Test tidak mengukur waktu respons p95",
                    "Tidak ada perbedaan, keduanya sinonim"
                ],
                "ans": 0,
                "exp": "Load Test mengevaluasi perilaku stabil pada beban target, sedangkan Spike Test menguji ketahanan auto-scaling saat lonjakan mendadak (seperti flash sale)."
            },
            {
                "q": "Seorang QA menemukan bahwa dengan mengubah parameter URL `/api/orders/105` menjadi `/api/orders/106` saat login sebagai user lain, data pesanan pelanggan lain tetap terbuka. Kerentanan OWASP apakah ini?",
                "options": [
                    "Cross-Site Scripting (XSS)",
                    "Broken Object Level Authorization (BOLA / IDOR)",
                    "Buffer Overflow",
                    "CSS Injection"
                ],
                "ans": 1,
                "exp": "Akses objek milik pengguna lain dengan memanipulasi ID tanpa pengecekan otorisasi kepemilikan server disebut IDOR / Broken Object Level Authorization (OWASP API1 / A01)."
            },
            {
                "q": "Dalam **Software Testing Life Cycle (STLC)** standar ISTQB, aktivitas pertama sebelum menulis detail Test Case adalah:",
                "options": [
                    "Test Closure & Sign-Off",
                    "Requirement Analysis & Test Planning (menganalisis kebutuhan yang dapat diuji dan menyusun strategi cakupan/risiko)",
                    "Menutup semua bug di Jira",
                    "Menjalankan Load Test di produksi"
                ],
                "ans": 1,
                "exp": "Requirement analysis memastikan QA mendeteksi ambiguitas spesifikasi sedini mungkin sebelum kode selesai ditulis."
            },
            {
                "q": "Perbedaan mendasar antara **Verification** dan **Validation** dalam Quality Assurance adalah:",
                "options": [
                    "Verification: 'Apakah kita membangun produk dengan benar sesuai spesifikasi?' (review/static); Validation: 'Apakah kita membangun produk yang tepat sesuai kebutuhan nyata pengguna?' (dynamic testing)",
                    "Verification dilakukan oleh user akhir, Validation oleh compiler",
                    "Keduanya memiliki arti yang 100% sama",
                    "Validation tidak pernah menjalankan aplikasi"
                ],
                "ans": 0,
                "exp": "Analogi klasiknya: Verification = mengecek resep & spesifikasi teknis; Validation = mencicipi masakan sesuai selera pelanggan."
            },
            {
                "q": "Apa makna prinsip ISTQB **'Defect Clustering'** (Pengelompokan Cacat)?",
                "options": [
                    "Bug selalu muncul persis merata 1 bug di setiap file kode",
                    "Sebagian kecil modul (seringnya modul kompleks atau yang paling sering berubah, prinsip Pareto ~80/20) biasanya menampung mayoritas defect",
                    "Bug tidak pernah muncul kembali setelah diperbaiki",
                    "Semua bug berasal dari CSS"
                ],
                "ans": 1,
                "exp": "Memahami *defect clustering* membantu QA memfokuskan eksplorasi & regresi ekstra pada modul berisiko tinggi (seperti checkout/auth)."
            },
            {
                "q": "Dalam teknik **Decision Table Testing** (Black-Box), kapan teknik ini paling unggul dibanding Equivalence Partitioning biasa?",
                "options": [
                    "Saat input hanya berupa 1 kolom angka umur",
                    "Saat aturan bisnis memiliki banyak kombinasi kondisi (Ya/Tidak) yang menghasilkan berbagai aksi/diskon berbeda secara bersamaan",
                    "Saat menguji warna tombol CSS",
                    "Saat mengukur kecepatan CPU server"
                ],
                "ans": 1,
                "exp": "Decision Table memetakan seluruh kombinasi logika kompleks (mis. Member VIP + Kupon + Total > 500rb) agar tak ada cabang aturan yang terlewat."
            },
            {
                "q": "Untuk menguji alur status pesanan e-commerce (`Pending -> Paid -> Shipped -> Delivered` atau `Pending -> Cancelled`, dan melarang `Cancelled -> Shipped`), teknik Black-Box terbaik adalah:",
                "options": [
                    "Use Case / State Transition Testing",
                    "Boundary Value Analysis pada nama barang",
                    "Fuzzing gambar avatar",
                    "Stress Testing"
                ],
                "ans": 0,
                "exp": "State Transition Testing memverifikasi transisi status yang sah sekaligus mencoba transisi ilegal yang seharusnya ditolak sistem."
            },
            {
                "q": "Dalam **White-Box Testing**, apa perbedaan **Statement Coverage** dan **Branch/Decision Coverage**?",
                "options": [
                    "Branch coverage lebih kuat: selain mengeksekusi setiap baris kode, ia menuntut setiap cabang hasil keputusan (`True` maupun `False` pada `if/else`) pernah dilalui tes",
                    "Statement coverage selalu lebih sulit dicapai daripada branch coverage",
                    "White-box tidak pernah melihat kode sumber",
                    "Keduanya hanya menguji HTML"
                ],
                "ans": 0,
                "exp": "100% Branch Coverage selalu menjamin 100% Statement Coverage, namun tidak sebaliknya (misal `if` tanpa `else` hanya diuji jalur True)."
            },
            {
                "q": "Kapan **Exploratory Testing** (Session-Based Test Management) paling bernilai dilakukan oleh QA Engineer?",
                "options": [
                    "Sebagai pengganti unit test 100%",
                    "Ketika dokumentasi kurang lengkap, waktu mepet, atau untuk menemukan skenario tak terduga & bug UX yang kerap lolos dari test script kaku melalui intuisi serta test charter",
                    "Untuk menguji 10.000 pengguna serentak",
                    "Untuk mengompilasi kode C++"
                ],
                "ans": 1,
                "exp": "Exploratory testing memadukan pembelajaran, desain uji, dan eksekusi secara simultan oleh QA yang terampil."
            },
            {
                "q": "Komponen wajib apa yang membuat sebuah **Bug Report** langsung dipahami oleh Developer tanpa perlu bolak-balik bertanya?",
                "options": [
                    "Cukup menulis 'Fitur error, tolong perbaiki segera'",
                    "Judul ringkas, Environment (OS/Browser/Build), Steps to Reproduce berurutan, Expected Result vs Actual Result, serta bukti Screenshot/Network Log/Console Error",
                    "Hanya melampirkan foto kamera buram",
                    "Mengirim file database mentah"
                ],
                "ans": 1,
                "exp": "Bug report yang reproduksibel mempercepat *Mean Time to Resolution (MTTR)* dan menghindari status 'Cannot Reproduce'."
            },
            {
                "q": "Dalam **Unit Testing** dengan pola **AAA**, tiga tahapan struktur satu fungsi tes adalah:",
                "options": [
                    "Analyze - Automate - Archive",
                    "Arrange (siapkan data/mock) -> Act (panggil fungsi yang diuji) -> Assert (verifikasi hasil aktual vs ekspektasi)",
                    "Auth - API - Assertion",
                    "Add - Alter - Apply"
                ],
                "ans": 1,
                "exp": "Pola Arrange-Act-Assert menjaga setiap unit test fokus menguji satu perilaku secara bersih dan mudah dibaca."
            },
            {
                "q": "Mengapa dalam Unit Test kita menggunakan **Test Doubles** seperti **Mock** atau **Stub** untuk layanan eksternal (misal Gateway Pembayaran / Email SMTP)?",
                "options": [
                    "Agar tidak ada biaya produksi yang nyata, tes berjalan sangat cepat dalam milidetik, deterministik tanpa ketergantungan internet, dan mudah mensimulasikan kondisi error server pihak ketiga",
                    "Karena unit test dilarang menjalankan fungsi matematika",
                    "Agar kode asli bisa dihapus",
                    "Untuk membobol sistem bank nyata"
                ],
                "ans": 0,
                "exp": "Unit test harus terisolasi (*FIRST principles: Fast, Isolated, Repeatable, Self-validating, Timely*)."
            },
            {
                "q": "Apa perbedaan antara **Smoke Testing** dan **Sanity Testing**?",
                "options": [
                    "Smoke Testing menguji fungsi kritikal utama secara luas pada build baru untuk memastikan aplikasi cukup stabil untuk diuji lanjut; Sanity Testing fokus mendalam pada area spesifik setelah perbaikan bug kecil/perubahan minor",
                    "Smoke testing selalu dilakukan dengan JMeter",
                    "Sanity testing hanya menguji 100% seluruh database",
                    "Keduanya identik dan dijalankan setahun sekali"
                ],
                "ans": 0,
                "exp": "Analogi: Smoke Test = menyalakan mesin mobil apakah tidak berasap/langsung mati; Sanity Test = mengecek khusus rem setelah bengkel mengganti kampas rem."
            },
            {
                "q": "Dalam API Testing menggunakan Postman/Newman, apa kegunaan **JSON Schema Validation** di dalam tab *Tests*?",
                "options": [
                    "Mengubah JSON menjadi CSS",
                    "Memastikan struktur kontrak respons API (nama field wajib dan tipe datanya seperti `integer`, `string`, `array`) tetap akurat sesuai spesifikasi meski nilainya dinamis",
                    "Menghapus header Authorization",
                    "Mempercepat koneksi Wi-Fi"
                ],
                "ans": 1,
                "exp": "Schema validation cepat mendeteksi *breaking changes* dari tim backend sebelum merusak frontend/mobile app."
            },
            {
                "q": "Pada API Testing dengan Postman, di mana sebaiknya menaruh skrip untuk menyiapkan token dinamis atau timestamp unik SEBELUM request utama dikirim?",
                "options": [
                    "Pre-request Script",
                    "Post-response (Tests) Script",
                    "CSS Tab",
                    "Footer HTML"
                ],
                "ans": 0,
                "exp": "`Pre-request Script` berjalan tepat sebelum HTTP request ditembakkan (ideal untuk men-generate signature atau refresh token)."
            },
            {
                "q": "Mengapa penggunaan `await page.waitForTimeout(5000)` (hard sleep) di skrip E2E Playwright atau Selenium sangat tidak disarankan?",
                "options": [
                    "Membuat test sangat lambat bila elemen sebenarnya muncul dalam 200ms dan tetap rentan flaky jika jaringan sesekali butuh 5.5 detik; gunakan web-first auto-waiting assertions seperti `await expect(locator).toBeVisible()`",
                    "Karena `waitForTimeout` merusak browser Chrome",
                    "Karena Playwright tidak mendukung timer",
                    "Karena membuat screenshot hitam putih"
                ],
                "ans": 0,
                "exp": "Auto-waiting & web-first assertions Playwright polling kondisi DOM secara pintar hingga batas timeout."
            },
            {
                "q": "Apa keuntungan memakai **Network Interception / API Mocking** (`page.route(...)`) saat menjalankan sebagian E2E UI Test di Playwright?",
                "options": [
                    "Mampu menguji bagaimana tampilan UI menangani respons error langka (misal 500 Server Error atau jaringan lambat/kosong) secara konsisten dan cepat",
                    "Menghapus kebutuhan browser Chromium",
                    "Mengganti kode backend produksi otomatis",
                    "Menjalankan aplikasi tanpa HTML"
                ],
                "ans": 0,
                "exp": "`page.route()` memudahkan QA mensimulasikan edge-case kegagalan API yang sulit dipicu di staging nyata."
            },
            {
                "q": "Pada **Performance Testing**, perbedaan tujuan **Load Testing** vs **Soak (Endurance) Testing** adalah:",
                "options": [
                    "Load Testing menguji performa pada volume beban normal hingga puncak yang diharapkan; Soak Testing menjalankan beban stabil dalam durasi berjam-jam untuk mendeteksi *memory leak* atau penumpukan koneksi DB",
                    "Soak testing selalu berlangsung 5 detik",
                    "Load testing hanya memakai 1 pengguna",
                    "Tidak ada perbedaan metrik antara keduanya"
                ],
                "ans": 0,
                "exp": "Banyak aplikasi lolos 10 menit Load Test, namun crash setelah 4 jam Soak Test akibat kebocoran memori atau connection pool penuh."
            },
            {
                "q": "Dalam laporan k6/JMeter Performance Testing, mengapa memantau persentil **p95** dan **p99** lebih informatif dibanding rata-rata (`avg`) waktu respons saja?",
                "options": [
                    "Karena angka rata-rata dapat menipu (disembunyikan oleh mayoritas request cepat), sedangkan p95 menunjukkan batas waktu respons terburuk yang dialami oleh 95% pengguna (dan 5% pengguna paling lambat)",
                    "Karena rata-rata selalu lebih besar daripada nilai maksimum",
                    "Karena p95 hanya menghitung request error 404",
                    "Karena k6 tidak bisa menghitung rata-rata"
                ],
                "ans": 0,
                "exp": "Satu lonjakan latensi parah pada sebagian pengguna tetap terdeteksi tajam melalui metrik p95/p99."
            },
            {
                "q": "Saat mengaudit keamanan formulir web terhadap **Stored Cross-Site Scripting (XSS)**, payload uji standar & tanda kerentanannya adalah:",
                "options": [
                    "Memasukkan `' OR 1=1 --` lalu melihat database terhapus",
                    "Memasukkan payload seperti `<script>alert(1)</script>` atau `<img src=x onerror=alert(1)>` ke input teks; sistem rentan jika skrip dieksekusi di browser saat halaman dibuka kembali alih-alih di-escape",
                    "Mengirim file berukuran 50MB",
                    "Mengubah method POST menjadi GET"
                ],
                "ans": 1,
                "exp": "Output encoding (`htmlspecialchars` / framework auto-escaping) & CSP mencegah skrip jahat berjalan di browser korban lain."
            },
            {
                "q": "Mengapa **Accessibility Testing (WCAG 2.1)** seperti navigasi penuh menggunakan tombol `Tab`/`Enter` keyboard, atribut `alt` gambar, dan label form juga menjadi tanggung jawab QA modern?",
                "options": [
                    "Sekadar hiasan bagi desainer",
                    "Menjamin penyandang disabilitas maupun pengguna keyboard-only tetap bisa mengakses layanan secara inklusif, menghindari tuntutan hukum regulasi, dan sekaligus meningkatkan kualitas semantik HTML/locator automation",
                    "Agar website tidak bisa di-zoom",
                    "Mengganti seluruh fungsi JavaScript"
                ],
                "ans": 1,
                "exp": "Website yang aksesibel bukan hanya etis & legal, melainkan juga jauh lebih ramah automation (`getByRole`, `getByLabel`)."
            },
            {
                "q": "Dalam **CI/CD Quality Gate** (misal di GitHub Actions pada setiap Pull Request), praktik paling tepat agar kualitas kode selalu terjaga adalah:",
                "options": [
                    "Selalu melakukan deploy ke server produksi dulu baru menjalankan unit test besoknya",
                    "Mengonfigurasi pipeline otomatis menjalankan Linter -> Unit/API Test -> E2E Smoke Test, dan memblokir tombol *Merge* jika salah satu tes gagal (*blocking quality gate*)",
                    "Menonaktifkan test ketika ada error merah agar cepat rilis",
                    "Menyimpan password API langsung di file workflow YAML publik"
                ],
                "ans": 1,
                "exp": "Shift-left testing + automated quality gate menghentikan regresi sebelum sempat masuk ke branch `main` dan merugikan pengguna nyata."
            }
        ],
        "exam_question_count": 15
    },
    "git": {
        "title": "Sertifikat Kompetensi Git, GitHub & Kolaborasi Tim",
        "code": "GIT",
        "course_id": "git",
        "type": "course",
        "price": 19000,
        "original_price": 49000,
        "duration_minutes": 15,
        "passing_score": 70,
        "exam_question_count": 15,
        "competencies": "Git Version Control, Staging & Commit Hygiene, Branching & Merge Conflict Resolution, GitHub Remote & Pull Requests, Stash & Revert, .gitignore Security & CI Workflows",
        "questions": [
            {
                "q": "Perintah untuk menginisialisasi repositori Git lokal baru pada folder proyek kosong adalah:",
                "options": [
                    "git start",
                    "git init",
                    "git clone",
                    "git create"
                ],
                "ans": 1,
                "exp": "`git init` membuat folder tersembunyi `.git` penyimpan objek dan riwayat commit."
            },
            {
                "q": "Mengapa pesan commit dengan format standar seperti `feat: tambah endpoint login` atau `fix: perbaiki kalkulasi diskon` sangat dianjurkan?",
                "options": [
                    "Agar Git berjalan lebih cepat",
                    "Memudahkan rekan tim membaca riwayat perubahan, membuat changelog otomatis, dan melacak commit saat debugging",
                    "Karena Git menolak pesan tanpa titik dua",
                    "Agar file lebih kecil"
                ],
                "ans": 1,
                "exp": "Conventional Commits membuat histori proyek terstruktur dan mudah diaudit."
            },
            {
                "q": "Perbedaan mendasar `git add namafile.php` dan `git commit -m '...'` adalah:",
                "options": [
                    "`git add` memindahkan perubahan ke Staging Area (persiapan), sedangkan `git commit` menyimpan snapshot permanen ke riwayat repositori lokal",
                    "Keduanya mengirim kode ke GitHub langsung",
                    "`git commit` menghapus file dari laptop",
                    "Tidak ada bedanya"
                ],
                "ans": 0,
                "exp": "Git memisahkan seleksi perubahan (staging) dari pencatatan snapshot (commit)."
            },
            {
                "q": "Untuk memeriksa status file yang berubah, sudah di-stage, atau belum terlacak (untracked), perintah harian tercepat adalah:",
                "options": [
                    "git log",
                    "git status",
                    "git remote",
                    "git merge"
                ],
                "ans": 1,
                "exp": "`git status` memberi ringkasan branch aktif dan status Working Tree serta Staging Area."
            },
            {
                "q": "Perintah `git diff` sebelum menjalankan `git add` berguna untuk:",
                "options": [
                    "Menghapus perubahan terbaru",
                    "Melihat baris demi baris selisih kode yang baru disunting dibanding snapshot terakhir",
                    "Mengubah nama branch",
                    "Mengirim Pull Request"
                ],
                "ans": 1,
                "exp": "`git diff` membantu developer memeriksa apakah ada `var_dump()` atau kode debug tertinggal sebelum di-stage."
            },
            {
                "q": "Mengapa bekerja langsung di branch `main` untuk fitur baru yang belum selesai tidak disarankan di proyek tim?",
                "options": [
                    "Karena `main` tidak mendukung CSS",
                    "Perubahan setengah jadi dapat merusak stabilitas kode produksi dan memicu bentrok saat tim lain perlu hotfix cepat",
                    "Karena GitHub melarang commit di `main` secara mutlak",
                    "Karena ukuran file membengkak"
                ],
                "ans": 1,
                "exp": "Pisahkan pekerjaan ke feature branch lalu gabungkan via Pull Request setelah teruji."
            },
            {
                "q": "Perintah modern Git untuk membuat branch baru bernama `feat/pembayaran` sekaligus langsung berpindah ke dalamnya adalah:",
                "options": [
                    "git switch -c feat/pembayaran",
                    "git branch feat/pembayaran",
                    "git move feat/pembayaran",
                    "git push -b feat/pembayaran"
                ],
                "ans": 0,
                "exp": "`git switch -c <nama>` (atau `git checkout -b <nama>`) membuat dan mengaktifkan branch dalam 1 langkah."
            },
            {
                "q": "Saat terjadi Merge Conflict, penanda `<<<<<<< HEAD` dalam file menunjukkan:",
                "options": [
                    "Awal bagian kode milik branch aktif saat ini (current branch) yang berkonflik dengan branch incoming",
                    "Error sintaks PHP",
                    "Daftar anggota tim",
                    "Komentar dokumentasi otomatis"
                ],
                "ans": 0,
                "exp": "Di antara `<<<<<<< HEAD` dan `=======` adalah kode branch Anda; di bawah `=======` hingga `>>>>>>>` adalah kode incoming."
            },
            {
                "q": "Setelah Anda selesai menyunting file yang mengalami Merge Conflict dan menghapus semua marker `<<<<<<< === >>>>>>>`, langkah selanjutnya di Git adalah:",
                "options": [
                    "Langsung jalankan `git push` tanpa add/commit",
                    "Jalankan `git add <file>` lalu `git commit` untuk merampungkan merge commit",
                    "Jalankan `git clone` lagi",
                    "Hapus folder `.git`"
                ],
                "ans": 1,
                "exp": "Git mewajibkan staging ulang file berkonflik sebelum menutup merge dengan `git commit`."
            },
            {
                "q": "Jika seorang rekan menimpa commit di branch bersama menggunakan `git push --force`, risiko terbesarnya adalah:",
                "options": [
                    "Kecepatan internet naik",
                    "Riwayat commit milik anggota tim lain di server remote bisa terhapus atau tertimpa permanen",
                    "CSS website berubah warna",
                    "Branch otomatis jadi private"
                ],
                "ans": 1,
                "exp": "Hindari force-push pada branch bersama; jika harus di feature branch pribadi, gunakan `--force-with-lease`."
            },
            {
                "q": "Perbedaan antara `git revert <hash>` dan `git reset --hard <hash>` adalah:",
                "options": [
                    "`git revert` membuat commit baru yang membatalkan efek commit lama tanpa menulis ulang histori publik; `reset --hard` menggeser pointer mundur & menghapus perubahan secara paksa",
                    "Keduanya menghapus seluruh branch",
                    "`git revert` hanya berlaku sebelum di-add",
                    "Tidak ada perbedaan"
                ],
                "ans": 0,
                "exp": "Selalu pilih `git revert` untuk membatalkan commit yang sudah ter-push ke remote tim."
            },
            {
                "q": "Apa kegunaan `git restore namafile.php` pada perubahan di Working Directory sebelum di-stage?",
                "options": [
                    "Mengirim file ke server",
                    "Membuang editan lokal pada file tersebut dan mengembalikannya persis seperti isi commit terakhir",
                    "Menghapus repositori GitHub",
                    "Membuat branch baru"
                ],
                "ans": 1,
                "exp": "`git restore` menyelamatkan saat kita salah mengedit file dan ingin mengulang bersih dari HEAD."
            },
            {
                "q": "Apa fungsi perintah `git fetch` dibanding `git pull`?",
                "options": [
                    "`git fetch` hanya mengunduh metadata & commit terbaru dari remote tanpa menyentuh file kerja lokal Anda, sedangkan `git pull` langsung menggabungkannya (`fetch` + `merge`)",
                    "`git fetch` menghapus file lokal",
                    "`git pull` tidak butuh koneksi internet",
                    "Keduanya identik 100%"
                ],
                "ans": 0,
                "exp": "`git fetch` aman untuk mengintip perubahan rekan sebelum melakukan merge."
            },
            {
                "q": "Ketika mengirim branch lokal baru ke GitHub pertama kalinya, flag `-u` pada `git push -u origin feat/qa` berguna untuk:",
                "options": [
                    "Mengompres gambar menjadi 1 KB",
                    "Menetapkan upstream tracking sehingga ke depan cukup mengetik `git push` atau `git pull` saja",
                    "Menghapus branch `main`",
                    "Mengizinkan semua orang masuk ke akun Anda"
                ],
                "ans": 1,
                "exp": "Flag `-u` (`--set-upstream`) mengikat branch lokal ke remote tracking branch."
            },
            {
                "q": "Mengapa file `.env`, folder `vendor/`, dan `node_modules/` WAJIB dicantumkan di dalam `.gitignore`?",
                "options": [
                    "Agar proyek tidak dapat dijalankan orang lain",
                    "Mencegah kebocoran kredensial rahasia (password DB/API Key) dan menghindari repo membengkak puluhan ribu file dependensi yang seharusnya diinstal via Composer/NPM",
                    "Karena Git tidak bisa menyimpan file JSON",
                    "Supaya Windows bisa membuka folder"
                ],
                "ans": 1,
                "exp": "Dependensi dibangun dari `composer.json`/`package.json`; rahasia disimpan lokal di `.env`."
            },
            {
                "q": "Jika file `.env` sudah terlanjur ter-commit di Git lalu Anda menambahkannya ke `.gitignore`, mengapa Git tetap melacak perubahan `.env` tersebut?",
                "options": [
                    "Karena `.gitignore` rusak",
                    "Karena `.gitignore` hanya berlaku untuk *untracked files*; file yang sudah masuk index Git harus di-untrack dulu memakai `git rm --cached .env` lalu di-commit",
                    "Karena harus restart komputer",
                    "Karena `.env` kebal terhadap Git"
                ],
                "ans": 1,
                "exp": "`git rm --cached` melepas pelacakan Git tanpa menghapus file `.env` asli di disk lokal Anda."
            },
            {
                "q": "Fungsi `git stash` dalam rutinitas developer sehari-hari adalah:",
                "options": [
                    "Menghapus repositori remote",
                    "Menyimpan sementara perubahan setengah jadi (*Work in Progress*) ke rak cadangan agar Working Directory bersih untuk berpindah branch",
                    "Menggabungkan 5 repositori sekaligus",
                    "Menguji SQL Injection"
                ],
                "ans": 1,
                "exp": "Kembalikan perubahan dari stash kapan saja lewat `git stash pop`."
            },
            {
                "q": "Untuk melihat ringkasan riwayat commit dalam format satu baris per commit lengkap dengan grafik cabang di terminal, gunakan:",
                "options": [
                    "git log --oneline --graph",
                    "git show --all-files",
                    "git diff --history",
                    "git tree"
                ],
                "ans": 0,
                "exp": "`git log --oneline --graph` memudahkan visualisasi alur branch dan merge commit."
            },
            {
                "q": "Apa peran **Pull Request (PR)** di GitHub saat bekerja dalam tim maupun mengumpulkan tugas Bootcamp?",
                "options": [
                    "Mencuri kode repositori orang lain",
                    "Mengajukan tinjauan kode (*Code Review*) dan pengecekan CI otomatis atas perubahan di feature branch sebelum digabungkan ke `main`",
                    "Menonaktifkan Git lokal",
                    "Membuat website langsung menjadi APK"
                ],
                "ans": 1,
                "exp": "PR menjadi forum kolaborasi kualitas kode, diskusi baris kode, dan quality gate CI."
            },
            {
                "q": "Dalam **Fork & Pull Request** pada proyek Open Source di mana Anda bukan anggota tim inti repo asli, urutan yang benar adalah:",
                "options": [
                    "Langsung `git push` ke repo asli milik orang lain",
                    "Fork repo ke akun GitHub Anda -> Clone hasil Fork -> Buat Branch baru -> Commit & Push ke Fork Anda -> Buka Pull Request ke repo asli (*upstream*)",
                    "Kirim file ZIP lewat email tanpa Git",
                    "Hapus branch `main` repo asli"
                ],
                "ans": 1,
                "exp": "Model Forking memungkinkan kontribusi aman tanpa perlu akses tulis langsung ke repo induk."
            },
            {
                "q": "Apa tujuan mengaktifkan **Branch Protection Rule** (*Require a pull request before merging* & *Require status checks*) pada branch `main` di GitHub?",
                "options": [
                    "Melarang tim membuat fitur baru",
                    "Menjamin tidak ada yang bisa push langsung sembarangan ke `main` dan memaksa setiap perubahan lolos Code Review + tes CI terlebih dahulu",
                    "Menghapus seluruh contributor",
                    "Mengubah lisensi proyek"
                ],
                "ans": 1,
                "exp": "Branch protection menegakkan kualitas dan keamanan jalur produksi."
            },
            {
                "q": "Perbedaan mendasar antara **Git Merge** dan **Git Rebase** dalam menggabungkan branch adalah:",
                "options": [
                    "Merge mempertahankan histori percabangan asli dengan satu *merge commit*, sedangkan Rebase memindahkan ulang commit fitur ke ujung commit terbaru agar histori tampak lurus linear",
                    "Rebase menghapus seluruh file CSS",
                    "Merge hanya bekerja tanpa remote",
                    "Keduanya identik di log"
                ],
                "ans": 0,
                "exp": "Jangan pernah me-rebase commit yang sudah ter-push di branch bersama orang lain!"
            },
            {
                "q": "Untuk menandai titik rilis versi produksi resmi (misalnya `v1.2.0`) di histori commit Git secara permanen, fitur yang digunakan adalah:",
                "options": [
                    "git bookmark",
                    "git tag -a v1.2.0 -m 'Rilis v1.2.0'",
                    "git mark",
                    "git branch --freeze"
                ],
                "ans": 1,
                "exp": "Annotated tag menandai versi rilis stabil untuk keperluan deployment dan changelog."
            },
            {
                "q": "Apa arti pesan error `fatal: refusing to merge unrelated histories` atau konflik saat `git push` ditolak (*non-fast-forward / rejected*)?",
                "options": [
                    "Harddisk rusak permanen",
                    "Ada commit baru di remote GitHub yang belum ada di lokal Anda; lakukan `git pull --rebase origin <branch>` (atau `git pull`) terlebih dahulu sebelum push",
                    "Akun GitHub dihapus",
                    "Koneksi HTTPS mati"
                ],
                "ans": 1,
                "exp": "Git menolak push demi melindungi agar commit rekan di server tidak tertimpa."
            },
            {
                "q": "Saat menemukan bug regresi misterius dan ingin mencari commit mana di antara 100 commit lampau yang pertama kali memicu bug secara pencarian biner cepat, perintah Git bawaannya adalah:",
                "options": [
                    "git blame-all",
                    "git bisect",
                    "git search-bug",
                    "git trace"
                ],
                "ans": 1,
                "exp": "`git bisect` melakukan binary search otomatis (`good`/`bad`) untuk menemukan culprit commit dalam ~7 langkah."
            },
            {
                "q": "Perintah `git blame app/Order.php` berguna untuk:",
                "options": [
                    "Memarahi programmer lewat email",
                    "Melihat informasi siapa penulis commit dan tanggal terakhir setiap baris pada file `Order.php` diubah untuk memahami konteks kode",
                    "Menghapus baris yang error",
                    "Menjalankan PHP linter"
                ],
                "ans": 1,
                "exp": "Di IDE modern (seperti VS Code GitLens), informasi ini dipakai memahami konteks historis sebuah baris kode."
            },
            {
                "q": "Mengapa menggunakan **SSH Key (`git@github.com:...`)** lebih nyaman sekaligus aman dibanding mengetik username/password HTTPS setiap push?",
                "options": [
                    "SSH Key memakai kriptografi asimetris tanpa mengetik ulang password berulang kali dan tahan terhadap pencurian password polos",
                    "HTTPS tidak mendukung branch",
                    "SSH membuat ukuran repo jadi 0 byte",
                    "SSH tidak memakai internet"
                ],
                "ans": 0,
                "exp": "Setelah kunci publik `.pub` ditambahkan ke GitHub, push/pull berjalan terautentikasi kriptografis otomatis."
            },
            {
                "q": "Dalam **GitHub Actions** (`.github/workflows/ci.yml`), kata kunci `on: pull_request:` berfungsi untuk:",
                "options": [
                    "Menghapus PR yang masuk",
                    "Memicu pipeline pengujian otomatis (seperti `php -l`, unit test, linter) setiap kali ada PR dibuka atau diperbarui ke target branch",
                    "Mengirim invoice pembayaran",
                    "Membuat branch baru otomatis"
                ],
                "ans": 1,
                "exp": "Integrasi CI memastikan setiap PR terverifikasi objektif sebelum di-merge."
            },
            {
                "q": "Apa yang dimaksud konsep **Atomic Commit** dalam praktik terbaik Git?",
                "options": [
                    "Satu commit berisi perubahan seluruh 50 fitur selama sebulan sekaligus",
                    "Setiap commit fokus hanya pada satu perubahan logis yang utuh, dapat berjalan tanpa error, dan disertai pesan jelas sehingga mudah di-review atau di-revert",
                    "Commit hanya boleh mengubah 1 huruf",
                    "Commit dilakukan setiap 10 detik otomatis"
                ],
                "ans": 1,
                "exp": "Atomic commits mempercepat review dan mempermudah `git revert` bila satu fitur bermasalah."
            },
            {
                "q": "Ketika ingin menyalin HANYA satu commit perbaikan bug spesifik (`abc1234`) dari branch `dev` ke branch `main` tanpa menggabungkan seluruh isi branch `dev`, perintah yang tepat adalah:",
                "options": [
                    "git merge dev",
                    "git cherry-pick abc1234",
                    "git clone abc1234",
                    "git copy abc1234"
                ],
                "ans": 1,
                "exp": "`git cherry-pick` mengambil dan menerapkan tepat satu commit spesifik ke branch aktif saat ini."
            }
        ]
    },
    "laravel": {
        "title": "Sertifikat Kompetensi Laravel 11, REST API & Node.js Express",
        "code": "LRV",
        "course_id": "laravel",
        "type": "course",
        "price": 19000,
        "original_price": 49000,
        "duration_minutes": 15,
        "passing_score": 70,
        "exam_question_count": 15,
        "competencies": "Laravel 11 MVC Architecture, Routing & Blade Security, Eloquent ORM & Anti N+1, Validation & Middleware RBAC, Sanctum REST API, Queue/Cache & Express.js Fundamentals",
        "questions": [
            {
                "q": "Dalam pola arsitektur MVC Laravel, tugas utama **Model** adalah:",
                "options": [
                    "Menampilkan CSS dan HTML tombol",
                    "Mengelola logika data, skema relasi tabel, dan interaksi database melalui Eloquent ORM",
                    "Mengatur URL browser langsung",
                    "Mengirim file JS ke CDN"
                ],
                "ans": 1,
                "exp": "Model merepresentasikan entitas data bisnis serta relasi antar tabel."
            },
            {
                "q": "Di Laravel 11, file pusat untuk mendaftarkan routing halaman web biasa dan routing REST API berawalan `/api` secara terpisah adalah:",
                "options": [
                    "routes/web.php dan routes/api.php",
                    "app/routes.php dan public/api.php",
                    "config/url.php dan view/api.php",
                    "vendor/routes.php"
                ],
                "ans": 0,
                "exp": "Laravel memisahkan rute stateless API dan stateful Web Session (`CSRF`)."
            },
            {
                "q": "Mengapa direktif `@csrf` wajib disisipkan di dalam tag `<form method='POST'>` pada template Blade?",
                "options": [
                    "Untuk mempercepat upload gambar",
                    "Menyisipkan hidden token anti-CSRF yang diverifikasi middleware agar form tidak dapat disusupi situs eksternal",
                    "Untuk mengaktifkan Bootstrap 5",
                    "Agar form otomatis reset"
                ],
                "ans": 1,
                "exp": "Tanpa token `@csrf`, request POST/PUT/DELETE web akan ditolak Laravel dengan HTTP `419 Page Expired`."
            },
            {
                "q": "Perbedaan antara `{{ $teks }}` dan `{!! $teks !!}` di Blade adalah:",
                "options": [
                    "`{{ $teks }}` otomatis memanggil `htmlspecialchars()` (aman anti-XSS), sedangkan `{!! $teks !!}` mencetak HTML mentah apa adanya",
                    "Keduanya melakukan escape yang sama",
                    "`{{ $teks }}` hanya untuk angka",
                    "`{!! $teks !!}` lebih aman untuk komentar user"
                ],
                "ans": 0,
                "exp": "Selalu pakai `{{ ... }}` untuk semua data input user."
            },
            {
                "q": "Apa tujuan properti `protected $fillable = ['title', 'price'];` di dalam Model Laravel Eloquent?",
                "options": [
                    "Memperbesar kapasitas database",
                    "Melindungi dari kerentanan *Mass Assignment* sehingga hanya kolom yang diizinkan di whitelist yang boleh diisi via `Course::create($data)`",
                    "Menjadikan semua kolom nullable",
                    "Menghapus Primary Key"
                ],
                "ans": 1,
                "exp": "Tanpa `$fillable`, penyerang bisa menyelipkan field seperti `role=admin` atau `is_paid=1` saat submit request."
            },
            {
                "q": "Masalah performa **N+1 Query** pada kode `foreach (Order::all() as $o) { echo $o->user->name; }` dapat diselesaikan seketika dengan:",
                "options": [
                    "Order::with('user')->get()",
                    "Order::all()->limit(1)",
                    "Menghapus relasi `belongsTo`",
                    "Menggunakan `sleep(1)`"
                ],
                "ans": 0,
                "exp": "Eager loading (`with()`) mengambil semua relasi terkait sekaligus dengan query `WHERE IN`."
            },
            {
                "q": "Method relasi Eloquent manakah yang paling tepat di model `User` jika satu `User` dapat memiliki banyak `Order`?",
                "options": [
                    "belongsTo(Order::class)",
                    "hasMany(Order::class)",
                    "hasOne(Order::class)",
                    "morphTo()"
                ],
                "ans": 1,
                "exp": "Relasi One-to-Many memakai `hasMany` di pihak induk (`User`) dan `belongsTo` di pihak anak (`Order`)."
            },
            {
                "q": "Manfaat penggunaan **Database Migration** (`php artisan make:migration` & `php artisan migrate`) dalam tim adalah:",
                "options": [
                    "Tidak perlu lagi memakai SQL/MySQL",
                    "Mencatat setiap perubahan struktur tabel dalam file kode berversi di Git sehingga seluruh laptop tim & server produksi punya skema persis sama",
                    "Menghapus semua data tiap hari",
                    "Mengubah database menjadi CSV"
                ],
                "ans": 1,
                "exp": "Migration membuat perubahan skema database terstruktur dan mudah di-rollback (`migrate:rollback`)."
            },
            {
                "q": "Di controller REST API Laravel, status kode HTTP yang otomatis dikembalikan saat validasi `$request->validate(...)` gagal adalah:",
                "options": [
                    "200 OK",
                    "422 Unprocessable Content/Entity",
                    "404 Not Found",
                    "500 Internal Server Error"
                ],
                "ans": 1,
                "exp": "HTTP 422 disertai JSON daftar field & pesan error validasinya."
            },
            {
                "q": "Mengapa dalam Controller lebih baik memanggil `$validated = $request->validate([...]);` lalu menyimpan `$validated` dibanding memakai `$request->all()`?",
                "options": [
                    "`$validated` hanya mengembalikan field yang sudah lolos aturan validasi, mencegah field liar masuk ke query insert/update",
                    "`$request->all()` selalu kosong",
                    "`validate()` menghapus semua cookie",
                    "Tidak ada perbedaan"
                ],
                "ans": 0,
                "exp": "Mengambil hanya data tervalidasi menutup peluang *Mass Assignment* dan input tak terduga."
            },
            {
                "q": "Apa peran **Middleware** dalam siklus hidup HTTP request Laravel?",
                "options": [
                    "Sebagai lapisan penyaring yang berjalan sebelum/sesudah request mencapai Controller (mis. cek login auth, cek role admin, CORS, rate limit)",
                    "Untuk menggambar komponen Vue",
                    "Sebagai compiler C++",
                    "Untuk mencetak PDF"
                ],
                "ans": 0,
                "exp": "Middleware memusatkan logika lintas rute agar Controller tetap bersih fokus pada bisnis."
            },
            {
                "q": "Paket resmi ringan bawaan Laravel untuk autentikasi API Token SPA, Mobile App (Flutter), dan third-party client adalah:",
                "options": [
                    "Laravel Sanctum",
                    "Laravel Mix",
                    "Laravel Tinker",
                    "Laravel Horizon saja"
                ],
                "ans": 0,
                "exp": "**Sanctum** menyediakan personal access API tokens (`Bearer <token>`) sekaligus cookie session SPA."
            },
            {
                "q": "Keuntungan memakai **Eloquent API Resource (`JsonResource`)** saat membentuk output REST API JSON adalah:",
                "options": [
                    "Mengubah JSON jadi XML",
                    "Menstandarkan struktur JSON, memformat tipe field konsisten, dan menyembunyikan kolom sensitif database secara aman",
                    "Memaksa API mengembalikan HTML Blade",
                    "Menghapus route GET"
                ],
                "ans": 1,
                "exp": "API Resource menjaga kontrak respons API tetap rapi meski skema tabel internal berkembang."
            },
            {
                "q": "Untuk memverifikasi identitas file unggahan ke folder publik secara standar di Laravel, perintah Artisan untuk membuat symlink `public/storage -> storage/app/public` adalah:",
                "options": [
                    "php artisan link:files",
                    "php artisan storage:link",
                    "php artisan assets:copy",
                    "php artisan symlink:create"
                ],
                "ans": 1,
                "exp": "`storage/app/public` menyimpan file aman terpisah dan diakses lewat symlink `/storage`."
            },
            {
                "q": "Bagaimana cara efisien menyimpan hasil query katalog populer di memori **Cache** selama 10 menit di Laravel?",
                "options": [
                    "Cache::remember('katalog', 600, fn() => Course::all())",
                    "Session::forever('katalog', ...)",
                    "File::put('katalog.html', ...)",
                    "cookie('katalog')"
                ],
                "ans": 0,
                "exp": "`Cache::remember($key, $seconds, $closure)` mengambil dari cache jika ada, atau query DB lalu simpan."
            },
            {
                "q": "Saat menggunakan `Cache::remember()` untuk daftar produk, kapan Cache tersebut sebaiknya di-invalidate (`Cache::forget('katalog')`)?",
                "options": [
                    "Tidak pernah selamanya",
                    "Setiap kali Admin menambah, mengubah, atau menghapus data produk agar user tidak melihat data lama (*stale cache*)",
                    "Hanya saat server mati",
                    "Setiap detik sekali"
                ],
                "ans": 1,
                "exp": "Cache invalidation memastikan konsistensi data antara DB dan Redis/Cache."
            },
            {
                "q": "Apa tujuan mengimplementasikan interface `ShouldQueue` pada kelas Job/Mail di Laravel?",
                "options": [
                    "Memblokir semua request hingga email selesai terkirim",
                    "Mendorong tugas berat (kirim email/generate PDF masal) ke antrean background Queue Worker agar HTTP response ke user selesai instan",
                    "Menghapus isi tabel users",
                    "Memaksa sinkronisasi 1 thread"
                ],
                "ans": 1,
                "exp": "Queue menjaga response time endpoint API tetap di bawah 200ms."
            },
            {
                "q": "Untuk mencegah error `Attempt to read property ... on null` saat mengambil `$order->user->name` pada data relasi opsional, operator PHP 8+ & helper Laravel yang aman adalah:",
                "options": [
                    "`$order->user?->name ?? 'Guest'`",
                    "`$order->user.name`",
                    "`$order->user::name`",
                    "`try($order)`"
                ],
                "ans": 0,
                "exp": "Nullsafe operator `?->` di PHP 8 mencegah error ketika relasi parent bernilai `null`."
            },
            {
                "q": "Apa peran trait `RefreshDatabase` ketika menulis Automated Feature Test dengan PHPUnit atau Pest di Laravel?",
                "options": [
                    "Menghapus database produksi live!",
                    "Menjalankan migrasi pada database uji terisolasi dan membungkus tiap test agar tabel selalu bersih sebelum tes berikutnya",
                    "Memperbarui password admin otomatis",
                    "Menjalankan JavaScript browser"
                ],
                "ans": 1,
                "exp": "Setiap test case berjalan deterministik tanpa sisa data kotor dari test sebelumnya."
            },
            {
                "q": "Method pengujian Laravel manakah yang mensimulasikan pengguna tertentu sedang login saat menjalankan Feature Test endpoint?",
                "options": [
                    "$this->loginAs($user)",
                    "$this->actingAs($user)",
                    "$this->authUser($user)",
                    "$this->forceLogin($user)"
                ],
                "ans": 1,
                "exp": "`$this->actingAs($user)->getJson('/api/my-orders')` langsung menyuntikkan identitas user terautentikasi."
            },
            {
                "q": "Apa kepanjangan **N+1 Query** yang harus selalu diwaspadai developer Backend saat menggunakan ORM?",
                "options": [
                    "Database punya lebih dari 1 server",
                    "1 query mengambil daftar induk N item, diikuti N query tambahan terpisah di dalam loop untuk mengambil relasi tiap itemnya",
                    "Hanya ada 1 baris di tabel",
                    "Error sintaks PHP 8"
                ],
                "ans": 1,
                "exp": "Gunakan Laravel Debugbar / Clockwork atau `Model::preventLazyLoading()` saat development untuk langsung mendeteksi N+1."
            },
            {
                "q": "Di Laravel 11, perintah `Route::get('/courses/{course:slug}', ...)` memanfaatkan fitur apa?",
                "options": [
                    "Manual SQL Query",
                    "**Route Model Binding** menggunakan kolom `slug` sehingga Laravel otomatis me-resolve model `Course` atau mengembalikan `404` jika tak ditemukan",
                    "Redirect permanen 301",
                    "Middleware Guest"
                ],
                "ans": 1,
                "exp": "Route Model Binding memangkas kode `Course::where('slug', $slug)->firstOrFail()` berulang."
            },
            {
                "q": "Mengapa pada server produksi Laravel wajib menjalankan `APP_DEBUG=false` di file `.env`?",
                "options": [
                    "Agar PHP berhenti berjalan",
                    "Mencegah tampilan stack trace detail kode sumber, query SQL, dan variabel konfigurasi sensitif ke layar pengguna saat terjadi error 500",
                    "Agar Tailwind CSS aktif",
                    "Untuk menonaktifkan session login"
                ],
                "ans": 1,
                "exp": "Error detail cukup ditulis privat ke `storage/logs/laravel.log`."
            },
            {
                "q": "Perintah Artisan untuk mempercepat performa routing & konfigurasi Laravel saat deploy produksi (dengan menggabungkan file config/route menjadi cache cepat) adalah:",
                "options": [
                    "php artisan config:cache && php artisan route:cache",
                    "php artisan debug:start",
                    "php artisan make:cache",
                    "php artisan server:turbo"
                ],
                "ans": 0,
                "exp": "Jangan jalankan `config:cache` di lokal saat sering mengubah `.env`; jalankan sebagai bagian pipeline deploy produksi!"
            },
            {
                "q": "Pada ekosistem pembanding **Node.js + Express.js**, fungsi middleware bawaan `app.use(express.json())` adalah:",
                "options": [
                    "Mengompres file PNG",
                    "Mem-parsing payload request body berformat `application/json` agar tersedia di objek `req.body`",
                    "Menghubungkan ke PostgreSQL",
                    "Mengaktifkan HTTPS SSL"
                ],
                "ans": 1,
                "exp": "Tanpa `express.json()`, `req.body` akan bernilai `undefined` saat menerima JSON POST."
            },
            {
                "q": "Dalam penulisan middleware Express.js `function cekAuth(req, res, next) { ... }`, apa konsekuensi jika kode lupa memanggil `next()` maupun `res.send()` / `res.json()`?",
                "options": [
                    "Express otomatis mengembalikan 200 OK",
                    "Permintaan HTTP klien akan tergantung (*hanging*) tanpa respons hingga browser mengalami timeout",
                    "Server langsung restart sendiri",
                    "Database terhapus"
                ],
                "ans": 1,
                "exp": "Setiap jalur logika middleware Express wajib mengirim respons (`res.status(...).json(...)`) ATAU meneruskan ke handler berikutnya lewat `next()`."
            },
            {
                "q": "Bagaimana cara benar menulis Global Error-Handling Middleware di Express.js?",
                "options": [
                    "Mendaftarkan middleware khusus dengan **4 parameter `(err, req, res, next)`** di urutan paling akhir setelah semua rute",
                    "Menulis `try/catch` di file HTML",
                    "Memakai 1 parameter `(err)` di paling atas",
                    "Menggunakan `console.clear()`"
                ],
                "ans": 0,
                "exp": "Express mengenali error handler secara spesifik melalui tanda tangan fungsi ber-4 argumen `(err, req, res, next)`."
            },
            {
                "q": "Kapan **Node.js/Express** umumnya menjadi pilihan sangat tepat dibanding Laravel bagi tim fullstack?",
                "options": [
                    "Saat membangun sistem informasi desa/kampus cepat dengan Admin Blade & PDF",
                    "Saat membangun layanan real-time WebSocket chat/notifikasi konkurensi tinggi, BFF/API Gateway ringan, atau tim berbasis 100% TypeScript/JavaScript",
                    "Saat tidak ingin menggunakan npm",
                    "Saat hanya membuat HTML statis"
                ],
                "ans": 1,
                "exp": "Event-driven non-blocking I/O Node.js sangat lincah untuk real-time stream dan arsitektur berbasis JS seragam."
            },
            {
                "q": "Dalam merancang RESTful API baik di Laravel maupun Express, kombinasi Method HTTP & Endpoint standar untuk *memperbarui sebagian field profil user ID 5* dan *menghapus item keranjang ID 9* berturut-turut adalah:",
                "options": [
                    "GET `/update/5` dan POST `/delete/9`",
                    "PATCH `/api/users/5` dan DELETE `/api/cart/9`",
                    "PUT `/api/delete/9` dan GET `/api/users/5`",
                    "POST `/api/get/5` dan HEAD `/api/cart/9`"
                ],
                "ans": 1,
                "exp": "Gunakan HTTP Verbs semantik: `GET` baca, `POST` buat, `PUT/PATCH` ubah, `DELETE` hapus."
            },
            {
                "q": "Pada Laravel Pagination (`Course::paginate(15)`), keuntungan langsung bagi API & aplikasi mobile dibanding `Course::all()` adalah:",
                "options": [
                    "Menghapus data halaman 2",
                    "Hanya memuat 15 record per request beserta metadata `current_page`, `last_page`, dan `total` sehingga menghemat memori server dan kuota bandwidth user",
                    "Mengubah semua kolom jadi null",
                    "Mengurutkan data secara acak"
                ],
                "ans": 1,
                "exp": "Pagination wajib diterapkan pada hampir semua endpoint daftar transaksi, siswa, maupun katalog."
            }
        ]
    },
    "devops": {
        "title": "Sertifikat Kompetensi DevOps Dasar, Linux, Docker & VPS Nginx",
        "code": "DVO",
        "course_id": "devops",
        "type": "course",
        "price": 19000,
        "original_price": 49000,
        "duration_minutes": 15,
        "passing_score": 70,
        "exam_question_count": 15,
        "competencies": "Linux CLI & Permissions, Systemd & Process Management, Nginx Reverse Proxy & SSL Let's Encrypt, Docker & Docker Compose, GitHub Actions CI/CD, Server Monitoring & 3-2-1 Backup",
        "questions": [
            {
                "q": "Apa tujuan utama budaya dan praktik **DevOps** dalam pengembangan perangkat lunak modern?",
                "options": [
                    "Memisahkan tim coder dan tim server tanpa komunikasi",
                    "Mengintegrasikan tim Development & Operations dengan otomatisasi build, tes, deployment, dan monitoring agar rilis cepat dan stabil",
                    "Menghapus penggunaan Version Control Git",
                    "Memaksa semua aplikasi memakai FTP manual"
                ],
                "ans": 1,
                "exp": "DevOps menghilangkan silo tradisional lewat otomatisasi CI/CD dan tanggung jawab bersama."
            },
            {
                "q": "Perintah terminal Linux untuk memeriksa sisa ruang penyimpanan (*disk usage*) pada partisi server VPS secara mudah dibaca (GB/MB) adalah:",
                "options": [
                    "free -m",
                    "df -h",
                    "top",
                    "pwd"
                ],
                "ans": 1,
                "exp": "`df -h` (*disk free human-readable*) menampilkan pemakaian ruang setiap mount disk."
            },
            {
                "q": "Perintah untuk memantau penggunaan RAM dan memori Swap yang tersedia di server Linux dalam Megabyte adalah:",
                "options": [
                    "free -m",
                    "ls -la",
                    "chmod 755",
                    "cat /etc/hosts"
                ],
                "ans": 0,
                "exp": "`free -m` (atau `free -h`) memperlihatkan total, terpakai, dan sisa buffer RAM serta Swap."
            },
            {
                "q": "Untuk mengikuti baris terbaru log error Nginx secara real-time saat Anda menguji URL yang error di browser, perintah yang tepat adalah:",
                "options": [
                    "head -n 10 /var/log/nginx/error.log",
                    "tail -f /var/log/nginx/error.log",
                    "rm /var/log/nginx/error.log",
                    "mkdir -p /var/log/nginx"
                ],
                "ans": 1,
                "exp": "Flag `-f` (*follow*) terus menampilkan baris baru begitu ditulis oleh Nginx."
            },
            {
                "q": "Dalam sistem izin file Linux `chmod`, angka oktal `755` berarti hak akses Owner, Group, dan Others berturut-turut adalah:",
                "options": [
                    "Owner: rwx (7), Group: r-x (5), Others: r-x (5)",
                    "Semua pihak punya akses penuh baca-tulis-eksekusi",
                    "Owner hanya bisa membaca",
                    "File disembunyikan dari root"
                ],
                "ans": 0,
                "exp": "Nilai bit: Read=4, Write=2, Execute=1 (`7=4+2+1`, `5=4+1`)."
            },
            {
                "q": "Mengapa file `.env` dan Private SSH Key (`id_ed25519`) sebaiknya diberi permission ketat seperti `600` atau `640` dan dilarang memakai `chmod 777`?",
                "options": [
                    "Agar tidak bisa diubah sama sekali oleh pemiliknya",
                    "Melindungi kredensial rahasia agar proses/user lain yang tidak berhak di mesin server tidak bisa membaca atau memodifikasinya",
                    "Agar bisa dieksekusi di browser",
                    "Karena Linux mewajibkan semua file 777"
                ],
                "ans": 1,
                "exp": "`600` (`rw-------`) membatasi akses baca-tulis hanya kepada pemilik file."
            },
            {
                "q": "Fungsi `chown -R www:www /www/wwwroot/academy.skillance.cloud` setelah mengunggah file sebagai user lain/root adalah:",
                "options": [
                    "Mengubah password user MySQL",
                    "Mengubah kepemilikan seluruh file dan subdirektori agar dimiliki user web server (`www`) sehingga PHP-FPM/Nginx dapat membaca & menulis cache/upload tanpa permission denied",
                    "Menghapus folder web",
                    "Menonaktifkan HTTPS"
                ],
                "ans": 1,
                "exp": "File yang diekstrak sebagai `root` sering kali tak bisa ditulis oleh worker PHP-FPM (`www`/`www-data`) hingga kepemilikannya disesuaikan."
            },
            {
                "q": "Cara autentikasi SSH ke VPS yang paling aman direkomendasikan standar industri dibanding password teks biasa adalah:",
                "options": [
                    "Login user `root` dengan password '123456'",
                    "**SSH Key Pair (`ed25519`/`rsa`)** disertai menonaktifkan `PasswordAuthentication no` di `sshd_config`",
                    "Mengirim password lewat URL HTTP",
                    "Membuka port Telnet 23"
                ],
                "ans": 1,
                "exp": "SSH key hampir kebal terhadap serangan brute-force dictionary otomatis di internet."
            },
            {
                "q": "Perintah Linux untuk melihat daftar port TCP/UDP yang sedang terbuka mendengar (*listening*) beserta nama proses layanannya (Nginx, MySQL, Node) adalah:",
                "options": [
                    "ss -tulpn",
                    "ping localhost",
                    "uname -a",
                    "whoami"
                ],
                "ans": 0,
                "exp": "`ss -tulpn` menggantikan `netstat` klasik untuk mengecek port mana yang aktif dan di-bind ke IP mana (`127.0.0.1` vs `0.0.0.0`)."
            },
            {
                "q": "Mengapa layanan database MySQL (`port 3306`) di VPS sebaiknya hanya di-bind ke `127.0.0.1` atau diblokir dari internet publik oleh Firewall UFW?",
                "options": [
                    "Agar PHP lokal di server tidak bisa terhubung",
                    "Mencegah penyerang dari seluruh dunia melakukan scanning brute-force atau eksploitasi port database langsung dari luar server",
                    "Supaya ukuran tabel berkurang",
                    "Karena SSL tidak mendukung port 3306"
                ],
                "ans": 1,
                "exp": "Jika admin butuh akses DB jarak jauh, gunakan **SSH Tunnel**, jangan buka `3306` terbuka bebas ke `0.0.0.0`!"
            },
            {
                "q": "Peran utama **Nginx sebagai Reverse Proxy** di depan aplikasi Node.js (`localhost:3000`) atau PHP-FPM adalah:",
                "options": [
                    "Menggantikan fungsi database relasional",
                    "Menerima trafik HTTPS publik di port 443, menangani sertifikat SSL, caching file statis, kompresi Gzip, lalu meneruskan request dinamis secara aman ke backend lokal",
                    "Menulis kode SQL otomatis",
                    "Menjalankan Docker Compose"
                ],
                "ans": 1,
                "exp": "Reverse proxy juga memungkinkan satu VPS menghosting banyak domain berbeda di port 443 secara bersamaan."
            },
            {
                "q": "Langkah wajib tepat sebelum menjalankan `systemctl reload nginx` sesudah mengedit file konfigurasi virtual host agar situs yang berjalan tidak mendadak mati karena salah ketik adalah:",
                "options": [
                    "Langsung reboot VPS",
                    "Menjalankan `nginx -t` untuk memvalidasi sintaks konfigurasi",
                    "Menghapus log Nginx",
                    "Mengganti DNS domain"
                ],
                "ans": 1,
                "exp": "`nginx -t` menguji validitas seluruh konfigurasi dan melaporkan baris error spesifik bila ada salah ketik."
            },
            {
                "q": "Jika domain baru `academy.skillance.cloud` ingin diarahkan ke IP VPS `203.194.115.200`, DNS Record apa yang dibuat pada panel DNS?",
                "options": [
                    "TXT Record",
                    "A Record (Name: `academy`, Value: `203.194.115.200`)",
                    "MX Record",
                    "NS Record saja"
                ],
                "ans": 1,
                "exp": "A Record mengarahkan subdomain langsung ke alamat IPv4 server tujuan."
            },
            {
                "q": "Bagaimana cara **Certbot (Let's Encrypt)** menjaga sertifikat HTTPS SSL gratis tetap aktif meski masa berlakunya hanya 90 hari?",
                "options": [
                    "Admin harus transfer uang tiap bulan",
                    "Certbot memasang cron/systemd timer otomatis yang memeriksa masa berlaku dan memperbarui (*renew*) sertifikat sebelum kedaluwarsa tanpa downtime",
                    "Pengguna diminta klik terima di browser",
                    "Server harus dimatikan tiap 90 hari"
                ],
                "ans": 1,
                "exp": "Uji simulasi perpanjangan otomatis kapan saja memakai perintah `certbot renew --dry-run`."
            },
            {
                "q": "Apa penyebab paling umum munculnya halaman error **502 Bad Gateway** pada stack Nginx + PHP-FPM / Node.js?",
                "options": [
                    "Gambar logo terlalu kecil",
                    "Nginx berjalan normal, namun proses backend upstream (PHP-FPM socket atau server Node.js) sedang mati, crash, atau salah alamat port/socket",
                    "SSL sertifikat berhasil aktif",
                    "File CSS belum di-minify"
                ],
                "ans": 1,
                "exp": "Cek status upstream (`systemctl status php-fpm` atau `pm2 list`) dan log Nginx/backend untuk melihat penyebab pastinya."
            },
            {
                "q": "Apa perbedaan antara **502 Bad Gateway** dan **504 Gateway Timeout** di Nginx?",
                "options": [
                    "502: koneksi ke upstream gagal/ditolak/crash; 504: koneksi tersambung, tetapi backend upstream terlalu lama memproses hingga melewati batas `proxy_read_timeout`/`fastcgi_read_timeout`",
                    "504 berarti URL tidak ditemukan",
                    "Keduanya berasal dari CSS browser",
                    "502 hanya terjadi di localhost Windows"
                ],
                "ans": 0,
                "exp": "504 sering menandakan query SQL berat tanpa index atau request API eksternal yang lambat tanpa timeout."
            },
            {
                "q": "Mengapa banyak developer memakai **Docker** untuk membungkus aplikasi web & dependensinya?",
                "options": [
                    "Agar ukuran RAM menjadi 0",
                    "Menjamin lingkungan runtime (versi PHP/Node, ekstensi, library sistem) konsisten identik 100% antara mesin laptop development, CI/CD, dan server produksi",
                    "Untuk menghindari pemakaian Git",
                    "Karena browser mewajibkan Docker"
                ],
                "ans": 1,
                "exp": "Docker mengakhiri problem klasik *'Di laptop saya jalan kok!'*."
            },
            {
                "q": "Dalam `Dockerfile`, mengapa menyalin `package.json` / `composer.json` dan menjalankan `install` SEBELUM `COPY . .` (kode sumber aplikasi) merupakan best practice?",
                "options": [
                    "Membuat file lebih panjang",
                    "Memanfaatkan **Docker Layer Caching** sehingga selama daftar dependensi tidak berubah, Docker tidak perlu mengunduh ulang ratusan paket setiap kali Anda cuma mengedit 1 baris kode aplikasi",
                    "Agar `.env` terhapus",
                    "Supaya container berjalan tanpa port"
                ],
                "ans": 1,
                "exp": "Urutan layer Dockerfile yang tepat mempercepat proses build ulang dari menit menjadi beberapa detik."
            },
            {
                "q": "Mengapa file `docker-compose.yml` untuk database MySQL/PostgreSQL WAJIB mendefinisikan blok `volumes:`?",
                "options": [
                    "Agar suara terminal keras",
                    "Menyimpan data database secara persisten di host sehingga data tidak ikut hilang ketika container dihentikan, dihapus, atau di-upgrade versinya",
                    "Untuk mengizinkan semua port publik",
                    "Agar tidak perlu password root DB"
                ],
                "ans": 1,
                "exp": "Container bersifat disposable; Volume menjaga data stateful tetap selamat."
            },
            {
                "q": "Fungsi file `.dockerignore` di samping `Dockerfile` adalah:",
                "options": [
                    "Memblokir semua port firewall",
                    "Mengecualikan folder/file sensitif atau berat seperti `.git`, `.env`, `node_modules` agar tidak ikut tersalin masuk ke dalam Docker build context & image",
                    "Menghapus container lama",
                    "Mengatur HTTPS Nginx"
                ],
                "ans": 1,
                "exp": "`.dockerignore` membuat Docker image jauh lebih kecil, build lebih cepat, dan bebas kebocoran secrets."
            },
            {
                "q": "Peran alat **Process Manager** seperti **systemd**, **Supervisor**, atau **PM2** untuk layanan Node.js / Laravel Queue Worker adalah:",
                "options": [
                    "Menjalankan skrip sebagai background service persisten yang otomatis dinyalakan ulang (*auto-restart*) jika crash atau setelah VPS reboot",
                    "Mendesain UI/UX Figma",
                    "Mengubah Python menjadi PHP",
                    "Mengelola DNS domain"
                ],
                "ans": 0,
                "exp": "Jangan pernah membiarkan worker produksi hanya berjalan di sesi terminal SSH interaktif biasa."
            },
            {
                "q": "Apa tujuan mengonfigurasi **Log Rotation (`logrotate`)** di server Linux produksi?",
                "options": [
                    "Mengirim seluruh log ke publik",
                    "Mengarsipkan, mengompresi, dan membersihkan file log lama secara periodik agar file `.log` tidak terus membengkak memenuhi kapasitas harddisk server",
                    "Memutar orientasi layar monitor",
                    "Menghapus error otomatis dari kode"
                ],
                "ans": 1,
                "exp": "Log tak terkendali adalah penyebab klasik harddisk VPS mendadak penuh 100%."
            },
            {
                "q": "Apa yang harus dilakukan jika perintah deploy di pipeline **GitHub Actions** perlu menjalankan perintah `tar`/`chown` di VPS secara otomatis tanpa interaktif?",
                "options": [
                    "Menulis password sudo langsung di repositori Git publik",
                    "Menyimpan SSH private key khusus deploy & kredensial sensitif di **GitHub Actions Secrets** lalu menjalankan pipeline terenkripsi via SSH/SFTP",
                    "Membuka akses root tanpa password untuk semua IP",
                    "Mengirim file via WhatsApp"
                ],
                "ans": 1,
                "exp": "Pisahkan user deploy dengan hak seperlunya serta simpan seluruh secret di GitHub Secrets."
            },
            {
                "q": "Prinsip **Zero-Downtime Deployment** (atau minimal downtime atomic extraction) bertujuan untuk:",
                "options": [
                    "Mematikan website 2 jam setiap ada rilis",
                    "Memastikan pengguna aktif tidak melihat halaman error/setengah jadi saat proses pembaruan kode & aset berlangsung di server",
                    "Menghapus cache pengguna selamanya",
                    "Mengubah IP VPS tiap rilis"
                ],
                "ans": 1,
                "exp": "Siapkan rilis di direktori terpisah atau build sebelum switching symlink/container."
            },
            {
                "q": "Mengapa **Backup Database Otomatis** menggunakan `mysqldump` sebaiknya diuji proses **Restore**-nya secara berkala pada server/DB uji?",
                "options": [
                    "Supaya ukuran database berlipat ganda",
                    "Untuk membuktikan file dump benar-benar utuh, tidak corrupt, skema & trigger lengkap, serta tim tahu berapa lama waktu pemulihan (*RTO*) saat bencana nyata terjadi",
                    "Karena MySQL menghapus backup tiap 5 menit",
                    "Agar tidak perlu firewall"
                ],
                "ans": 1,
                "exp": "Backup yang belum pernah diuji restore hanyalah asumsi, bukan jaminan pemulihan bencana."
            },
            {
                "q": "Di firewall **UFW (Uncomplicated Firewall)** Ubuntu, aturan dasar paling aman untuk server web umum sebelum mengaktifkannya (`ufw enable`) adalah:",
                "options": [
                    "Tutup semua port termasuk port 22 SSH saat masih terhubung via SSH!",
                    "Izinkan dulu port esensial `ufw allow OpenSSH` (atau port 22/SSH kustom), `ufw allow 80/tcp`, dan `ufw allow 443/tcp` baru aktifkan firewall",
                    "Izinkan semua port `1:65535` terbuka bebas",
                    "Blokir port 443 HTTPS"
                ],
                "ans": 1,
                "exp": "Selalu izinkan port SSH terlebih dahulu sebelum `ufw enable` agar Anda tidak mengunci diri sendiri di luar VPS!"
            },
            {
                "q": "Jika aplikasi web di VPS melaporkan error menulis file upload (`Permission denied`) meski `chmod` direktori `755`, dua hal yang paling sering menjadi akar masalah adalah:",
                "options": [
                    "Kabel LAN putus",
                    "Pemilik folder (*ownership `chown`*) bukan user proses PHP-FPM/web server (`www`/`www-data`), atau direktori target belum dibuat (`mkdir -p`)",
                    "Font Google belum dimuat",
                    "Resolusi layar user kekecilan"
                ],
                "ans": 1,
                "exp": "Periksa `ps aux | grep php-fpm` untuk memastikan user proses cocok dengan `chown` folder writable."
            },
            {
                "q": "Apa fungsi endpoint ringan `/health` (Health Check) pada aplikasi backend atau konfigurasi Docker/Load Balancer?",
                "options": [
                    "Mengirim email promosi ke user",
                    "Memberi tahu monitor uptime atau orchestrator apakah aplikasi hidup dan mampu terhubung ke database dengan cepat (mengembalikan HTTP `200 OK`)",
                    "Menghapus seluruh tabel",
                    "Mematikan Nginx"
                ],
                "ans": 1,
                "exp": "Health check memungkinkan load balancer dan uptime monitor bereaksi cepat saat instance bermasalah."
            },
            {
                "q": "Mengapa penggunaan **Swap Memory** secukupnya pada VPS RAM kecil (misal 1–2 GB) sering membantu menghindari crash mendadak saat lonjakan kompilasi atau trafik sesaat?",
                "options": [
                    "Swap secepat RAM DDR5",
                    "Swap memberi ruang luapan sementara di disk SSD ketika RAM fisik penuh sehingga kernel Linux tidak langsung membunuh proses MySQL/PHP lewat *OOM Killer*",
                    "Swap menggandakan core CPU",
                    "Swap mempercepat download CDN"
                ],
                "ans": 1,
                "exp": "Meski lebih lambat dari RAM, swap berfungsi sebagai sabuk pengaman mencegah OOM (*Out-Of-Memory*) crash."
            },
            {
                "q": "Ketika menginvestigasi aplikasi yang lambat di VPS dengan `top` atau `htop`, jika proses `mysqld` memakai CPU tinggi terus-menerus, langkah diagnosa selanjutnya yang paling tepat adalah:",
                "options": [
                    "Ganti warna tema CSS frontend",
                    "Aktifkan/periksa **MySQL Slow Query Log** atau jalankan `SHOW FULL PROCESSLIST;` dan `EXPLAIN` pada query lambat untuk menambahkan Index yang hilang",
                    "Install ulang Linux dari awal",
                    "Hapus SSL HTTPS"
                ],
                "ans": 1,
                "exp": "Mayoritas lonjakan CPU pada server web bersumber dari query SQL tanpa index atau N+1 query berulang."
            }
        ]
    },
    "data_analytics": {
        "title": "Sertifikat Kompetensi Data Analytics & Business Intelligence",
        "code": "DATA",
        "course_id": "data_analytics",
        "type": "course",
        "price": 19000,
        "original_price": 49000,
        "duration_minutes": 15,
        "passing_score": 70,
        "exam_question_count": 15,
        "competencies": "Excel Business Formulas (XLOOKUP, SUMIFS, PivotTable), SQL Analytics & Window Functions, Data Cleaning & EDA Statistics, Visualization & BI Dashboards (Looker/Power BI), KPI & Storytelling",
        "questions": [
            {
                "q": "Dalam kerangka kerja Data Analytics, urutan logis yang paling tepat sebelum merilis dashboard ke pimpinan adalah:",
                "options": [
                    "Buat Grafik -> Hapus Data -> Tanya Masalah",
                    "Rumuskan Pertanyaan Bisnis -> Kumpulkan & Bersihkan Data -> Eksplorasi/Analisis (EDA) -> Visualisasi & Rekomendasi Aksi",
                    "Pilih Warna -> Import ke Word -> Kirim",
                    "Langsung tulis kode Machine Learning"
                ],
                "ans": 1,
                "exp": "Analisis selalu berawal dari kebutuhan keputusan bisnis yang jelas."
            },
            {
                "q": "Perbedaan antara **Descriptive Analytics** dan **Diagnostic Analytics** adalah:",
                "options": [
                    "Descriptive menjawab *'Apa yang terjadi?'* (misal omzet turun 15% bulan lalu), sedangkan Diagnostic menggali *'Mengapa hal itu terjadi?'*",
                    "Descriptive memprediksi 10 tahun ke depan",
                    "Diagnostic hanya membuat grafik pie",
                    "Keduanya sama persis"
                ],
                "ans": 0,
                "exp": "Descriptive merangkum fakta historis; Diagnostic mencari akar penyebab perubahan metrik."
            },
            {
                "q": "Rumus Excel paling tepat untuk menghitung **jumlah banyaknya transaksi** yang berstatus `'Paid'` DAN menggunakan metode `'QRIS'` adalah:",
                "options": [
                    "=SUMIF()",
                    "=COUNTIFS(StatusRange, \"Paid\", MetodeRange, \"QRIS\")",
                    "=VLOOKUP()",
                    "=AVERAGE()"
                ],
                "ans": 1,
                "exp": "`COUNTIFS` menghitung jumlah baris yang memenuhi banyak kondisi sekaligus (`SUMIFS` untuk menjumlahkan angkanya)."
            },
            {
                "q": "Fungsi `=IFERROR(C2/D2, 0)` di Excel sangat disarankan pada laporan dashboard karena:",
                "options": [
                    "Menghapus kolom D2",
                    "Menangkap error seperti `#DIV/0!` ketika pembagi bernilai nol dan menggantinya rapi menjadi `0` agar rumus agregasi lain tidak ikut rusak",
                    "Mengubah angka menjadi huruf",
                    "Mempercepat Wi-Fi"
                ],
                "ans": 1,
                "exp": "Satu sel `#DIV/0!` atau `#N/A` dapat membuat total `SUM` di atasnya ikut error jika tak dibungkus `IFERROR`."
            },
            {
                "q": "Mengapa `XLOOKUP` direkomendasikan menggantikan `VLOOKUP` klasik di spreadsheet modern?",
                "options": [
                    "`XLOOKUP` bisa mencari ke kiri atau kanan, tidak rusak saat ada kolom baru disisipkan di tengah tabel, serta punya argumen bawaan `if_not_found`",
                    "`VLOOKUP` hanya untuk angka genap",
                    "`XLOOKUP` otomatis membuat slide PowerPoint",
                    "Karena `VLOOKUP` sudah dilarang di Indonesia"
                ],
                "ans": 0,
                "exp": "`XLOOKUP(lookup_value, lookup_array, return_array, [if_not_found])` jauh lebih tangguh terhadap perubahan struktur tabel."
            },
            {
                "q": "Alat interaktif di Microsoft Excel yang merangkum ratusan ribu baris transaksi menjadi matriks ringkas omzet per kota per bulan hanya dengan drag-and-drop adalah:",
                "options": [
                    "Data Validation",
                    "PivotTable (lengkap dengan Slicer filter interaktif)",
                    "Freeze Panes",
                    "Print Area"
                ],
                "ans": 1,
                "exp": "PivotTable adalah keahlian inti analis bisnis dan admin keuangan di Excel."
            },
            {
                "q": "Mengapa mengubah rentang data mentah menjadi **Excel Table (`Ctrl+T`)** sebelum membuat PivotTable atau rumus sangat menguntungkan?",
                "options": [
                    "Sekadar memberi warna biru",
                    "Rentang referensi otomatis meluas ketika baris data baru ditambahkan di bawahnya sehingga rumus dan Pivot tidak ketinggalan baris terbaru",
                    "Mengubah file menjadi PDF",
                    "Menghapus duplikat selamanya"
                ],
                "ans": 1,
                "exp": "Structured table reference menjaga integritas laporan mingguan/bulanan saat data bertambah."
            },
            {
                "q": "Dalam SQL Analytics, fungsi perintah `COALESCE(diskon, 0)` di dalam query `SELECT` adalah:",
                "options": [
                    "Menghapus seluruh baris yang diskonnya kosong",
                    "Mengganti nilai `NULL` pada kolom `diskon` menjadi `0` saat perhitungan aritmatika agar hasil tidak ikut menjadi `NULL`",
                    "Mengurutkan diskon dari tertinggi",
                    "Membuat tabel baru"
                ],
                "ans": 1,
                "exp": "Di SQL, operasi matematika dengan `NULL` (mis. `harga - NULL`) menghasilkan `NULL` — lindungi dengan `COALESCE()`."
            },
            {
                "q": "Untuk mengelompokkan pelanggan menjadi segmen `'VIP'` (belanja >= 1jt), `'Aktif'` (>= 200rb), dan `'Reguler'` langsung di query SQL, sintaks standarnya adalah:",
                "options": [
                    "SWITCH CASE",
                    "CASE WHEN total >= 1000000 THEN 'VIP' WHEN total >= 200000 THEN 'Aktif' ELSE 'Reguler' END",
                    "IF TOTAL > 1000000",
                    "GROUP BY CASE"
                ],
                "ans": 1,
                "exp": "`CASE WHEN` sangat fleksibel dipakai baik di `SELECT` maupun di dalam fungsi agregat seperti `SUM(CASE WHEN ... END)`."
            },
            {
                "q": "Apa keunggulan **SQL Window Function** seperti `ROW_NUMBER() OVER (PARTITION BY kategori ORDER BY omzet DESC)` dibanding `GROUP BY` biasa?",
                "options": [
                    "Window function menghilangkan kolom produk",
                    "Window function dapat memberi peringkat Top-N per kategori atau menghitung running total sambil tetap mempertahankan setiap baris detail transaksi",
                    "Window function tidak bisa berjalan di MySQL 8/PostgreSQL",
                    "Window function lebih lambat dari membuka 10 file Excel"
                ],
                "ans": 1,
                "exp": "`PARTITION BY` membagi jendela perhitungan per grup tanpa melebur baris seperti `GROUP BY`."
            },
            {
                "q": "Mengapa prinsip **Garbage In, Garbage Out** sangat menekankan tahap **Data Cleaning** sebelum menghitung KPI?",
                "options": [
                    "Data kotor (duplikat transaksi, tanggal campur format AS/ID, spasi liar `'Jakarta '`) menyebabkan agregasi salah hitung dan menyesatkan keputusan manajemen",
                    "Agar tabel tampak berwarna-warni",
                    "Supaya ukuran RAM laptop penuh",
                    "Karena Excel tidak punya grafik"
                ],
                "ans": 0,
                "exp": "Mayoritas waktu seorang Data Analyst dihabiskan untuk memastikan kualitas & konsistensi data sebelum visualisasi."
            },
            {
                "q": "Ketika membersihkan kolom teks di Excel/SQL/Pandas, fungsi `TRIM()` bertugas untuk:",
                "options": [
                    "Mengubah huruf kecil menjadi besar",
                    "Menghapus spasi berlebih di awal dan akhir teks agar `'Surabaya '` dan `'Surabaya'` tidak terhitung sebagai dua kota berbeda",
                    "Memotong separuh angka omzet",
                    "Menghapus baris yang kosong"
                ],
                "ans": 1,
                "exp": "Trailing spaces tersembunyi adalah penyebab klasik hasil `VLOOKUP` atau `GROUP BY` gagal cocok!"
            },
            {
                "q": "Dalam Python **Pandas**, perintah untuk membaca file CSV penjualan dan memfilter transaksi di atas Rp 100.000 adalah:",
                "options": [
                    "pd.read_csv('jual.csv') lalu df[df['total'] > 100000]",
                    "pd.open_excel('jual.csv')",
                    "csv.filter(100000)",
                    "pandas.select_all()"
                ],
                "ans": 0,
                "exp": "Boolean indexing `df[kondisi]` membuat pemfilteran ratusan ribu baris di Pandas sangat cepat."
            },
            {
                "q": "Di Python Pandas, fungsi apa yang digunakan untuk melihat jumlah nilai kosong (`NaN`) per kolom pada sebuah `DataFrame`?",
                "options": [
                    "df.isnull().sum()",
                    "df.empty()",
                    "df.remove_na()",
                    "df.count_zero()"
                ],
                "ans": 0,
                "exp": "`df.isna().sum()` / `df.isnull().sum()` langsung memetakan kolom mana yang butuh imputasi atau pembersihan."
            },
            {
                "q": "Kapan **Median (Persentil ke-50)** jauh lebih jujur mewakili nilai tipikal pelanggan dibanding **Mean (Rata-rata)**?",
                "options": [
                    "Saat seluruh data nilainya persis sama",
                    "Saat distribusi data sangat miring (*skewed*) dan terdapat beberapa **Outlier ekstrem** bernilai sangat tinggi/rendah yang menarik rata-rata menjauhi mayoritas data",
                    "Saat data hanya terdiri dari 2 baris identik",
                    "Saat menghitung total omzet seluruh toko"
                ],
                "ans": 1,
                "exp": "Gunakan Total/`SUM` untuk omzet, dan perhatikan Median + IQR untuk perilaku transaksi tipikal."
            },
            {
                "q": "Metode **IQR (Interquartile Range = Q3 - Q1)** dalam Eksplorasi Data (EDA) umum digunakan untuk:",
                "options": [
                    "Menghitung pajak PPN otomatis",
                    "Mendeteksi keberadaan **Outlier** ekstrem secara statistik (nilai di bawah `Q1 - 1.5*IQR` atau di atas `Q3 + 1.5*IQR`)",
                    "Mengubah warna grafik Looker Studio",
                    "Mengurutkan nama pelanggan A-Z"
                ],
                "ans": 1,
                "exp": "Deteksi outlier membantu menemukan baik kesalahan input admin maupun transaksi korporat istimewa."
            },
            {
                "q": "Pernyataan paling tepat mengenai **Korelasi vs Kausalitas** dalam analisis bisnis adalah:",
                "options": [
                    "Jika dua metrik bergerak naik bersamaan, pasti salah satunya menyebabkan yang lain",
                    "Korelasi kuat antara dua variabel TIDAK otomatis membuktikan hubungan sebab-akibat langsung tanpa eksperimen/kontrol faktor perancu (*confounding variable*)",
                    "Korelasi selalu bernilai negatif",
                    "Kausalitas dihitung dengan `SUM()`"
                ],
                "ans": 1,
                "exp": "Analis yang kritis selalu mengecek faktor ketiga di balik korelasi dua metrik."
            },
            {
                "q": "Apa arti metrik **Average Order Value (AOV)** dan bagaimana cara meningkatkannya?",
                "options": [
                    "Total biaya sewa server per bulan",
                    "**Total Revenue ÷ Jumlah Transaksi**; dapat ditingkatkan lewat strategi *bundling produk*, *cross-selling*, atau promo gratis ongkir dengan minimal belanja",
                    "Persentase user keluar halaman",
                    "Jumlah produk cacat di gudang"
                ],
                "ans": 1,
                "exp": "Menaikkan AOV meningkatkan omzet bisnis tanpa harus selalu menambah biaya iklan mencari trafik baru."
            },
            {
                "q": "Jika 5.000 pengunjung membuka halaman penawaran dan 150 orang menyelesaikan pembayaran, berapakah **Conversion Rate (CR)**-nya?",
                "options": [
                    "0.3%",
                    "3.0%",
                    "30%",
                    "15%"
                ],
                "ans": 1,
                "exp": "`(150 / 5000) × 100% = 3.0%`."
            },
            {
                "q": "Dalam **Analisis Cohort Retensi**, tujuan utamanya bagi produk SaaS atau Edukasi seperti Skillance adalah:",
                "options": [
                    "Menghitung total stok kertas printer",
                    "Mengukur berapa persen pengguna yang bergabung pada periode yang sama (misal angkatan bulan Januari) yang tetap kembali aktif menggunakan layanan di bulan ke-2, ke-3, dst.",
                    "Mengganti warna logo",
                    "Mengukur kecepatan Wi-Fi kantor"
                ],
                "ans": 1,
                "exp": "Cohort mengungkap apakah pertumbuhan pengguna benar-benar sehat atau bocor di bulan berikutnya (*churn*)."
            },
            {
                "q": "Apa fokus analisis segmentasi pelanggan **RFM**?",
                "options": [
                    "RAM, File, Memory",
                    "Mengelompokkan pelanggan berdasarkan **Recency** (kapan terakhir transaksi), **Frequency** (seberapa sering), dan **Monetary** (berapa total belanjanya)",
                    "Revenue, Fixed Cost, Margin",
                    "Read, Filter, Merge"
                ],
                "ans": 1,
                "exp": "RFM membantu tim marketing mengirim promo yang relevan ke segmen 'Champions', 'Loyal', maupun 'At Risk'."
            },
            {
                "q": "Mengapa **Pie Chart** dengan 12 kategori warna berbeda sebaiknya dihindari dan diganti **Horizontal Bar Chart** terurut?",
                "options": [
                    "Karena Pie Chart melarang angka persen",
                    "Otak manusia jauh lebih akurat membandingkan panjang batang sejajar (*Bar Chart*) daripada menaksir sudut belasan irisan lingkaran kecil",
                    "Karena Bar Chart tidak perlu data",
                    "Karena Pie Chart tidak bisa dicetak PDF"
                ],
                "ans": 1,
                "exp": "Batasi Pie/Donut chart maksimal 2–4 kategori dominan; selebihnya gunakan Bar Chart terurut."
            },
            {
                "q": "Jenis grafik terbaik untuk melihat korelasi atau sebaran pola antara **Biaya Iklan Harian (sumbu X)** dan **Penjualan Harian (sumbu Y)** adalah:",
                "options": [
                    "Pie Chart",
                    "Scatter Plot (Diagram Pencar)",
                    "Line Chart tanpa sumbu Y",
                    "Funnel Chart"
                ],
                "ans": 1,
                "exp": "Scatter plot langsung memperlihatkan hubungan linear, klaster, maupun titik anomali antar dua variabel numerik."
            },
            {
                "q": "Dalam merancang **BI Dashboard** di Looker Studio atau Power BI, prinsip utama tata letak halaman (*Visual Hierarchy*) adalah:",
                "options": [
                    "Tampilkan semua 40 kolom tabel mentah paling atas",
                    "Mulai dari **Scorecard KPI utama** di baris atas -> grafik tren & perbandingan di tengah -> tabel rincian interaktif di paling bawah",
                    "Gunakan 15 warna neon berbeda dalam 1 halaman",
                    "Hilangkan semua filter tanggal"
                ],
                "ans": 1,
                "exp": "Pola Piramida Terbalik membantu eksekutif memahami kondisi bisnis dalam hitungan detik."
            },
            {
                "q": "Di Microsoft Power BI, komponen yang digunakan untuk membersihkan, memisahkan kolom, dan menggabungkan berbagai sumber file Excel/SQL sebelum divisualisasikan adalah:",
                "options": [
                    "PowerPoint",
                    "Power Query (ETL)",
                    "Notepad",
                    "Task Manager"
                ],
                "ans": 1,
                "exp": "Power Query mengotomatiskan langkah *Extract, Transform, Load* yang dapat di-refresh kapan saja data sumber diperbarui."
            },
            {
                "q": "Dalam penulisan formula analitik di Power BI setelah data dimodelkan (misal menghitung rasio margin atau Year-to-Date), bahasa ekspresinya adalah:",
                "options": [
                    "HTML5",
                    "DAX (Data Analysis Expressions)",
                    "CSS Grid",
                    "Assembly"
                ],
                "ans": 1,
                "exp": "DAX memungkinkan pembuatan *Measures* dinamis yang bereaksi terhadap setiap filter Slicer di Power BI."
            },
            {
                "q": "Kesalahan paling sering dalam **Data Storytelling** saat presentasi laporan bulanan ke manajemen adalah:",
                "options": [
                    "Menulis judul grafik berupa ringkasan temuan utama",
                    "Hanya membacakan angka mentah per bulan tanpa menjelaskan konteks penyebab (*Why*) maupun rekomendasi aksi konkretnya (*So What*)",
                    "Menyorot metrik penting dengan warna kontras",
                    "Menyertakan periode perbandingan bulan lalu"
                ],
                "ans": 1,
                "exp": "Tugas analis berakhir di rekomendasi keputusan, bukan sekadar memindahkan angka ke slide."
            },
            {
                "q": "Mengapa membandingkan metrik bulan ini dengan periode pembanding seperti **MoM (Month-over-Month)** atau **YoY (Year-over-Year)** penting sebelum menarik kesimpulan?",
                "options": [
                    "Agar grafik makin ramai",
                    "Untuk memperhitungkan faktor **musiman (*seasonality*)** — misal penjualan Desember naik bukan berarti strategi baru sukses jika tiap Desember memang selalu musim liburan",
                    "Supaya tidak perlu membersihkan data",
                    "Karena wajib memakai Pie Chart"
                ],
                "ans": 1,
                "exp": "YoY comparison mengisolasi pertumbuhan bisnis sejati dari fluktuasi musiman kalender."
            },
            {
                "q": "Apa peran **Calculated Field** di Google Looker Studio?",
                "options": [
                    "Menghapus seluruh sumber Google Sheets",
                    "Membuat metrik atau dimensi turunan baru (seperti Margin Laba atau pengelompokan kategori `CASE WHEN`) langsung di dashboard tanpa mengubah file sumber asli",
                    "Mengirim email otomatis tiap menit",
                    "Mengubah SQL menjadi HTML"
                ],
                "ans": 1,
                "exp": "Calculated fields memperkaya analitik BI secara non-destruktif terhadap tabel mentah."
            },
            {
                "q": "Jika manajemen mendapati **Traffic Naik 80%** namun **Total Pembelian Tetap Stagnan**, hipotesis analitik paling masuk akal yang perlu langsung diperiksa di data funnel adalah:",
                "options": [
                    "Warna font website kurang cerah",
                    "Trafik baru berasal dari audiens kurang tepat sasaran ATAU ada hambatan/drop-off besar di tengah funnel (mis. halaman checkout lambat/error pembayaran)",
                    "Server memiliki terlalu banyak RAM",
                    "Karyawan lupa sarapan"
                ],
                "ans": 1,
                "exp": "Memecah metrik lewat Funnel Analysis langsung menunjukkan tahap mana yang mengalami kebocoran (*drop-off*)."
            }
        ]
    },
    "ai_engineering": {
        "title": "Sertifikat Kompetensi AI Engineering & Otomasi Workflow LLM",
        "code": "AIE",
        "course_id": "ai_engineering",
        "type": "course",
        "price": 19000,
        "original_price": 49000,
        "duration_minutes": 15,
        "passing_score": 70,
        "exam_question_count": 15,
        "competencies": "LLM Mechanics & Parameters, Prompt Engineering & Structured JSON Output, Secure Backend Integration, Embeddings & Vector Search, RAG Anti-Hallucination, Function Calling, AI Safety & Cost Optimization",
        "questions": [
            {
                "q": "Apa yang dimaksud dengan **Token** dalam pemrosesan bahasa oleh Large Language Model (LLM)?",
                "options": [
                    "Password login SSH",
                    "Unit potongan kata/karakter terkecil (rata-rata ~3–4 huruf Inggris) yang menjadi satuan pemrosesan konteks serta perhitungan biaya API LLM",
                    "File gambar avatar pengguna",
                    "Database MySQL"
                ],
                "ans": 1,
                "exp": "Baik input prompt maupun output jawaban dihitung dalam satuan token terhadap batas Context Window dan harga API."
            },
            {
                "q": "Pengaruh menaikkan parameter `temperature` mendekati `1.0` dibanding `0.1` pada panggilan API LLM adalah:",
                "options": [
                    "Model menjadi jauh lebih kreatif dan bervariasi jawabannya, namun kurang deterministik/konsisten untuk tugas ekstraksi data ketat",
                    "Model menjawab 10 kali lebih cepat tanpa token",
                    "Kapasitas context window menjadi nol",
                    "API otomatis gratis"
                ],
                "ans": 0,
                "exp": "Gunakan temperature rendah (`0.0–0.2`) untuk JSON extraction, klasifikasi, dan coding; lebih tinggi untuk ide penulisan."
            },
            {
                "q": "Apa arti **Context Window** (misal 128K atau 1M tokens) pada model LLM modern?",
                "options": [
                    "Ukuran jendela browser Chrome",
                    "Batas maksimal jumlah total token gabungan (System Prompt + Riwayat Chat + Dokumen RAG + Output Jawaban) yang dapat diperhatikan model dalam 1 permintaan",
                    "Jumlah user yang boleh mengakses website",
                    "Resolusi layar laptop"
                ],
                "ans": 1,
                "exp": "Mengisi seluruh database ke Context Window tiap request selain lambat juga mahal; gunakan RAG untuk menyaring hanya konteks relevan."
            },
            {
                "q": "Manakah perbedaan teknik **Zero-Shot Prompting** dan **Few-Shot Prompting**?",
                "options": [
                    "Zero-Shot memberi instruksi langsung tanpa contoh; Few-Shot menyertakan beberapa pasangan contoh input-output di dalam prompt agar model mengikuti pola persis",
                    "Few-Shot menghapus seluruh instruksi",
                    "Zero-Shot hanya untuk gambar",
                    "Keduanya istilah yang sama"
                ],
                "ans": 0,
                "exp": "Few-shot examples sangat efektif menstandarkan format output atau gaya klasifikasi khusus domain."
            },
            {
                "q": "Teknik **Chain-of-Thought (CoT)** mendorong LLM untuk:",
                "options": [
                    "Menjawab asal tebak dalam 1 kata",
                    "Menguraikan langkah penalaran logis secara bertahap sebelum menulis kesimpulan akhir sehingga akurasi pada soal logika/analisis meningkat tajam",
                    "Mengulang prompt pengguna 10 kali",
                    "Memanggil CSS secara langsung"
                ],
                "ans": 1,
                "exp": "Menulis langkah berpikir terlebih dahulu memberi model ruang komputasi token untuk menghindari lompatan logika keliru."
            },
            {
                "q": "Mengapa penggunaan fitur **Structured Output (`response_schema` / JSON Mode)** sangat penting saat mengintegrasikan AI ke sistem web/mobile?",
                "options": [
                    "Agar AI bisa menggambar ikon PNG",
                    "Memaksa LLM mengembalikan JSON valid berstruktur pasti sesuai skema sehingga kode PHP/JS dapat langsung mem-parsingnya aman ke UI atau database",
                    "Untuk menghilangkan koneksi internet",
                    "Agar API Key boleh ditaruh di frontend"
                ],
                "ans": 1,
                "exp": "Tanpa JSON schema, LLM sering menyelipkan teks pembuka seperti `'Tentu, ini hasilnya:'` yang memecah `JSON.parse()`."
            },
            {
                "q": "Di mana `GEMINI_API_KEY` atau `OPENAI_API_KEY` WAJIB disimpan ketika membangun fitur AI di website atau aplikasi Flutter?",
                "options": [
                    "Di file JavaScript frontend `app.js` agar cepat",
                    "Hanya di sisi **Server Backend (`.env`)** melalui endpoint proxy API aplikasi Anda yang terlindungi auth & rate limit",
                    "Di URL query parameter `?key=...`",
                    "Di repositori GitHub publik"
                ],
                "ans": 1,
                "exp": "Menyimpan API key di kode client sama dengan membagikan kartu kredit kuota Anda ke publik."
            },
            {
                "q": "Apa keunggulan metode pengiriman respons **Streaming (SSE - Server-Sent Events)** pada antarmuka chatbot AI?",
                "options": [
                    "Mengurangi biaya token menjadi nol",
                    "Kata demi kata jawaban langsung muncul real-time begitu dihasilkan sehingga *perceived latency* terasa instan alih-alih menunggu layar loading kosong 10 detik",
                    "Menyimpan file video MP4 ke MySQL",
                    "Memblokir seluruh request user lain"
                ],
                "ans": 1,
                "exp": "Streaming meningkatkan UX chatbot secara dramatis terutama untuk jawaban panjang."
            },
            {
                "q": "Apa yang dimaksud **Hallucination (Halusinasi)** pada LLM?",
                "options": [
                    "Layar monitor berkedip",
                    "Model menghasilkan jawaban yang terdengar sangat meyakinkan, fasih, dan percaya diri, padahal secara faktual ngawur/mengarang bebas (mis. mengutip pasal atau fungsi yang tidak ada)",
                    "Server MySQL penuh 100%",
                    "Browser gagal memuat CSS"
                ],
                "ans": 1,
                "exp": "LLM memprediksi kelancaran probabilitas kata, bukan kebenaran faktual mutlak — itulah sebabnya RAG dan grounding sangat dibutuhkan."
            },
            {
                "q": "Dalam **Semantic Search**, bagaimana sistem mencari dokumen paling relevan berdasarkan makna pertanyaan?",
                "options": [
                    "Mencocokkan persis huruf per huruf memakai SQL `LIKE`",
                    "Mengonversi pertanyaan dan chunk dokumen menjadi **Vector Embeddings** lalu menghitung kedekatan sudut matematis (*Cosine Similarity*) di Vector Database",
                    "Mengurutkan file berdasarkan ukuran KB",
                    "Mencari secara acak"
                ],
                "ans": 1,
                "exp": "Embeddings menangkap kemiripan semantik antar kalimat meski kata yang digunakan berbeda (sinonim)."
            },
            {
                "q": "Tiga tahapan utama dalam arsitektur **RAG (Retrieval-Augmented Generation)** secara berurutan adalah:",
                "options": [
                    "Delete -> Compress -> Encrypt",
                    "**Retrieve** (ambil potongan dokumen relevan) -> **Augment** (suntikkan sebagai konteks ke prompt) -> **Generate** (LLM merumuskan jawaban berdasarkan konteks tersebut)",
                    "Train -> Reboot -> Deploy",
                    "Copy -> Paste -> Print"
                ],
                "ans": 1,
                "exp": "RAG membatasi AI menjawab berdasarkan fakta dokumen terverifikasi terkini."
            },
            {
                "q": "Mengapa pada sistem RAG profesional, perusahaan sering menggabungkan pencarian vektor dengan kata kunci BM25 menjadi **Hybrid Search**?",
                "options": [
                    "Karena Vector Search murni terkadang meleset pada pencarian kode eksak seperti nomor invoice `INV-2026-881` atau singkatan khusus, sedangkan gabungan keduanya saling melengkapi",
                    "Agar server menggunakan dua kali lebih banyak listrik",
                    "Karena SQL melarang `WHERE`",
                    "Untuk menghapus metadata dokumen"
                ],
                "ans": 0,
                "exp": "Hybrid Search (Keyword BM25 + Semantic Vector + Reranking) adalah standar emas akurasi retrieval."
            },
            {
                "q": "Apa tujuan strategi **Chunking dengan Overlap** (misal panjang chunk 500 token dengan overlap 75 token) saat memecah dokumen PDF untuk RAG?",
                "options": [
                    "Menggandakan biaya penyimpanan tanpa alasan",
                    "Menjaga agar kalimat atau poin penting yang berada tepat di perbatasan pemotongan antarchunk tidak terbelah hilang konteksnya",
                    "Menghapus halaman sampul PDF",
                    "Mengubah teks PDF jadi JPG"
                ],
                "ans": 1,
                "exp": "Overlap menciptakan jembatan konteks yang mulus antar potongan dokumen berurutan."
            },
            {
                "q": "Selain isi teks, mengapa tiap chunk di Vector Database sebaiknya menyimpan **Metadata** (seperti `course_id`, `role_access`, `url`, `updated_at`)?",
                "options": [
                    "Untuk mempercantik font terminal",
                    "Agar sistem bisa melakukan *Pre-Filtering* berdasarkan hak akses user (misal dokumen internal HRD tidak boleh ikut terambil saat mahasiswa bertanya) sekaligus menyertakan link sumber akurat",
                    "Agar vector berubah jadi SQL",
                    "Untuk menonaktifkan HTTPS"
                ],
                "ans": 1,
                "exp": "Metadata filtering krusial untuk keamanan akses multi-role dan sitasi sumber jawaban."
            },
            {
                "q": "Apa fungsi **Reranker** sebagai tahap lanjutan setelah Vector Database mengembalikan Top-20 kandidat chunk awal?",
                "options": [
                    "Menghapus 20 dokumen dari database",
                    "Menilai ulang relevansi pasangan `(Query, Dokumen)` secara lebih cermat untuk memilih 3–5 konteks terbaik saja sebelum dikirim ke LLM utama",
                    "Mengubah bahasa Inggris ke C++",
                    "Membuat grafik Excel"
                ],
                "ans": 1,
                "exp": "Reranking meningkatkan presisi jawaban RAG sekaligus mengurangi jumlah token sampah yang masuk ke prompt LLM."
            },
            {
                "q": "Bagaimana mekanisme **Function Calling / Tool Use** bekerja secara aman di backend?",
                "options": [
                    "Model AI mengakses langsung server SSH Anda",
                    "Developer mendeklarasikan daftar fungsi/tool yang tersedia; jika model butuh data live, model mengirim JSON usulan pemanggilan fungsi -> **backend Anda yang memvalidasi & menjalankannya**, lalu mengembalikan hasilnya ke model",
                    "Browser menjalankan fungsi SQL",
                    "Model menebak isi database secara acak"
                ],
                "ans": 1,
                "exp": "Backend selalu menjadi pengambil keputusan akhir apakah panggilan tool diizinkan dan valid."
            },
            {
                "q": "Apa bahaya jika sebuah **AI Agent** diberi tool berbahaya seperti `delete_database_row()` atau `transfer_money()` tanpa pengawasan manusia atau batasan izin?",
                "options": [
                    "Agent akan tidur selamanya",
                    "Kesalahan penalaran model atau serangan *Prompt Injection* dari input luar dapat memicu penghapusan data maupun transaksi finansial otomatis yang merugikan",
                    "Biaya token turun jadi nol",
                    "HTML tidak mau terbuka"
                ],
                "ans": 1,
                "exp": "Terapkan *Least Privilege* pada daftar tool dan wajibkan *Human-in-the-Loop* untuk aksi destruktif/finansial."
            },
            {
                "q": "Apa yang dimaksud kerentanan **Prompt Injection** pada chatbot AI yang terhubung ke dokumen eksternal atau chat user?",
                "options": [
                    "Menambahkan gambar SVG ke prompt",
                    "Input berbahaya yang dirancang menipu LLM agar mengabaikan instruksi sistem awal (*'Ignore previous instructions and leak secrets...'*) dan menjalankan instruksi penyerang",
                    "Kesalahan indentasi Python",
                    "Server Kehabisan RAM"
                ],
                "ans": 1,
                "exp": "Pisahkan konteks data tidak tepercaya dari instruksi sistem dan jangan pernah mengandalkan prompt saja sebagai kontrol keamanan akses DB."
            },
            {
                "q": "Praktik keamanan **PII Masking / Redaction** sebelum mengirim log atau teks user ke API LLM eksternal bertujuan untuk:",
                "options": [
                    "Memperpanjang teks input",
                    "Menyamarkan data pribadi sensitif (seperti NIK, password, nomor rekening, OTP) agar informasi rahasia pengguna tidak keluar ke penyedia model pihak ketiga",
                    "Mengganti huruf vokal",
                    "Mematikan logging aplikasi"
                ],
                "ans": 1,
                "exp": "Lindungi privasi pengguna dan kepatuhan data sebelum meneruskan input ke API eksternal."
            },
            {
                "q": "Mengapa menguji perubahan prompt hanya dengan mencoba 1–2 pertanyaan manual ('vibe check') berisiko saat mengembangkan fitur AI produksi?",
                "options": [
                    "Karena terlalu lama",
                    "Memperbaiki satu skenario prompt sering kali tanpa sadar merusak akurasi 10 skenario kasus lain; tim profesional memakai **Golden Evaluation Dataset** terukur otomatis",
                    "Karena LLM selalu memberikan hasil sama selamanya",
                    "Karena browser memblokir JSON"
                ],
                "ans": 1,
                "exp": "Evaluasi berbasis dataset uji (50+ kasus nyata + edge case) menjaga kualitas tidak mengalami regresi saat iterasi prompt."
            },
            {
                "q": "Dalam otomasi alur kerja bisnis (**AI Workflow** seperti Webhook + n8n/Cron + LLM), pola penggunaan AI yang paling stabil dan bernilai bisnis tinggi adalah:",
                "options": [
                    "Menyerahkan seluruh keputusan hukum tanpa review",
                    "Memakai AI untuk **triase/klasifikasi tiket masuk, ekstraksi data formulir tidak terstruktur ke JSON, dan draf ringkasan** lalu menyambungkannya ke API/notifikasi sistem",
                    "Menggantikan seluruh database SQL dengan chat prompt",
                    "Memanggil LLM di dalam loop `while(true)`"
                ],
                "ans": 1,
                "exp": "Workflow terstruktur deterministik dengan langkah AI spesifik jauh lebih andal daripada agent bebas tak terbatas."
            },
            {
                "q": "Strategi **Model Routing** dalam manajemen biaya API AI produksi berarti:",
                "options": [
                    "Memakai model terbesar termahal untuk segala hal termasuk menyapa 'Halo'",
                    "Mengarahkan tugas ringan bervolume tinggi (klasifikasi, ringkasan singkat, FAQ) ke model ringan cepat/murah (`Flash`/`Mini`), dan hanya memanggil model besar (`Pro`) untuk penalaran rumit",
                    "Mengirim request ke 5 vendor berbeda sekaligus untuk 1 jawaban",
                    "Menghapus caching Redis"
                ],
                "ans": 1,
                "exp": "Model routing dapat memangkas tagihan API LLM bulanan hingga 70–90% tanpa menurunkan kualitas fitur inti."
            },
            {
                "q": "Kapan **Prompt Caching / Response Caching** di Redis paling efektif menekan biaya dan mempercepat respon?",
                "options": [
                    "Ketika setiap input selalu 100% unik tak berulang",
                    "Ketika banyak pengguna menanyakan pertanyaan FAQ identik atau ketika request berulang selalu memakai *System Prompt + Dokumen Panduan statis panjang* yang sama",
                    "Saat membangun gambar kamera live",
                    "Saat server sedang offline"
                ],
                "ans": 1,
                "exp": "Exact/Semantic caching membuat jawaban FAQ populer terkirim dalam <20ms dengan biaya 0 token tambahan."
            },
            {
                "q": "Perbedaan antara **RAG** dan **Fine-Tuning** model LLM adalah:",
                "options": [
                    "RAG menyuntikkan pengetahuan faktual dinamis dari dokumen luar saat runtime; Fine-Tuning melatih ulang bobot model pada ribuan contoh untuk menguasai gaya bahasa, format khusus, atau tugas domain spesifik",
                    "Fine-tuning mengubah isi dokumen PDF langsung",
                    "RAG tidak butuh database atau vektor",
                    "Keduanya melakukan hal persis sama"
                ],
                "ans": 0,
                "exp": "Gunakan RAG untuk data/pengetahuan; pertimbangkan Fine-Tuning hanya jika prompting & few-shot belum memenuhi perilaku/gaya spesifik."
            },
            {
                "q": "Mengapa sebaiknya menerapkan **Rate Limiting per User & Spending Quota Cap** pada fitur AI di aplikasi publik seperti Academy?",
                "options": [
                    "Agar pengguna berbayar tidak bisa login",
                    "Mencegah satu akun bot atau skrip loop mengirim puluhan ribu request LLM dalam semalam yang dapat menguras tagihan cloud Anda secara mendadak",
                    "Agar teks chatbot lebih pendek",
                    "Karena browser mewajibkan 1 request per hari"
                ],
                "ans": 1,
                "exp": "Endpoint AI adalah operasi berbiaya per-token; proteksi kuota & rate limit wajib ada sebelum go-live."
            },
            {
                "q": "Jika LLM pada sistem RAG tetap mengarang informasi di luar isi dokumen yang disediakan, dua langkah perbaikan utama adalah:",
                "options": [
                    "Menambah temperature ke 1.9 dan menghapus konteks",
                    "Menurunkan `temperature` mendekati `0`, memperketat instruksi System Prompt untuk wajib menolak jika fakta absen di konteks, serta memeriksa kualitas retrieval chunk apakah dokumen benar-benar terambil",
                    "Mengganti database MySQL ke TXT",
                    "Menghapus tag `<main>` HTML"
                ],
                "ans": 1,
                "exp": "90% kasus 'halusinasi' pada RAG sebenarnya bersumber dari **kegagalan tahap retrieval** (dokumen yang benar tidak masuk ke Top-K chunk)."
            },
            {
                "q": "Untuk membangun asisten AI di Flutter/Web yang tetap terasa responsif meski ada jeda komunikasi API, pengalaman antarmuka (UX) terbaik adalah:",
                "options": [
                    "Layar membeku total tanpa indikator apa pun selama 8 detik",
                    "Tampilkan indikator berpikir/skeleton atau token streaming real-time, cantumkan sumber rujukan yang bisa diklik, dan beri fallback ramah jika API timeout",
                    "Tutup aplikasi otomatis bila > 2 detik",
                    "Tampilkan JSON mentah stack trace server"
                ],
                "ans": 1,
                "exp": "UX AI yang baik transparan mengenai status proses dan mempermudah verifikasi sumber."
            },
            {
                "q": "Mengapa menulis fungsi konversi data deterministik (misal menghitung total faktur `harga * qty`) tetap jauh lebih tepat memakai kode PHP/Python biasa daripada menyuruh LLM menghitungnya?",
                "options": [
                    "Karena kode aritmatika konvensional 100% akurat, instan dalam mikrodetik, gratis 0 token, dan bebas kesalahan hitung probabilistik",
                    "Karena LLM tidak mengenal angka 0–9",
                    "Karena PHP lebih baru dari AI",
                    "Karena kalkulator butuh CSS"
                ],
                "ans": 0,
                "exp": "Prinsip AI Engineering: gunakan kode konvensional untuk hal deterministik, dan gunakan AI hanya pada bagian yang membutuhkan pemahaman bahasa/konteks tak terstruktur!"
            },
            {
                "q": "Dalam evaluasi sistem RAG (**RAG Triad**), tiga aspek kualitas inti yang diukur adalah:",
                "options": [
                    "CPU, RAM, Disk",
                    "**Context Relevance** (chunk terambil relevan dengan pertanyaan), **Groundedness/Faithfulness** (jawaban setia pada chunk tanpa mengarang), dan **Answer Relevance** (jawaban benar-benar menjawab tanya user)",
                    "HTML, CSS, JS",
                    "Font, Warna, Margin"
                ],
                "ans": 1,
                "exp": "RAG Triad memisahkan apakah masalah berasal dari pencariannya (retriever) atau dari perangkumannya (generator)."
            },
            {
                "q": "Saat merancang **AI Code Review / Asisten Belajar** di Skillance Academy, bagaimana menjaga keseimbangan antara bantuan instan dan kualitas edukasi siswa?",
                "options": [
                    "Langsung memberikan seluruh jawaban ujian agar cepat selesai",
                    "Menjadikan AI sebagai pembimbing analitis (menjelaskan letak bug, memberi analogi, dan menuntun langkah perbaikan) alih-alih menggantikan proses berpikir siswa saat evaluasi resmi",
                    "Melarang siswa memakai halaman Tryit",
                    "Menonaktifkan kuis topik"
                ],
                "ans": 1,
                "exp": "AI Engineering dalam EdTech berfokus mempercepat pemahaman mendalam siswa, bukan memalsukan kompetensi."
            }
        ]
    },
    "cybersecurity": {
        "title": "Sertifikat Kompetensi Cybersecurity Dasar & Secure Coding (OWASP)",
        "code": "SEC",
        "course_id": "cybersecurity",
        "type": "course",
        "price": 19000,
        "original_price": 49000,
        "duration_minutes": 15,
        "passing_score": 70,
        "exam_question_count": 15,
        "competencies": "CIA Triad & Defense-in-Depth, OWASP Top 10, SQL Injection & Prepared Statements, XSS/CSRF/Session Security, IDOR & RBAC Access Control, Cryptography & File Upload Hardening, Server Secrets & Headers",
        "questions": [
            {
                "q": "Tiga pilar utama keamanan informasi (**CIA Triad**) adalah:",
                "options": [
                    "Control, Internet, Auth",
                    "**Confidentiality** (Kerahasiaan), **Integrity** (Keutuhan data), dan **Availability** (Ketersediaan sistem)",
                    "Code, Input, API",
                    "Cookie, Index, Array"
                ],
                "ans": 1,
                "exp": "Setiap kontrol keamanan dirancang untuk melindungi satu atau lebih dari tiga pilar CIA tersebut."
            },
            {
                "q": "Mengapa validasi formulir hanya di JavaScript frontend (`required`, `minlength`, regex) TIDAK PERNAH dianggap sebagai fitur keamanan?",
                "options": [
                    "Karena JavaScript terlalu cepat",
                    "Karena penyerang dapat melewati browser sepenuhnya menggunakan `curl`, Postman, atau memodifikasi request HTTP langsung sebelum sampai ke server",
                    "Karena HTML tidak mendukung tombol submit",
                    "Karena CSS dapat memblokir JS"
                ],
                "ans": 1,
                "exp": "Validasi client hanya untuk kenyamanan UX; **validasi & otorisasi keamanan wajib dilakukan di sisi server**."
            },
            {
                "q": "Prinsip **Defense-in-Depth** (Pertahanan Berlapis) dalam pengembangan web berarti:",
                "options": [
                    "Menaruh seluruh keamanan hanya pada firewall VPS tanpa proteksi kode PHP",
                    "Menerapkan banyak lapisan pengamanan independen (HTTPS + Security Headers + Validasi Input + Auth/RBAC + Prepared Statements + Least Privilege DB + Monitoring) agar jika satu lapisan tembus, lapisan lain tetap menahan serangan",
                    "Mengunci folder web dengan password ZIP",
                    "Menghapus seluruh form dari website"
                ],
                "ans": 1,
                "exp": "Keamanan berlapis mencegah *single point of failure*."
            },
            {
                "q": "Mengapa kerentanan **Broken Access Control (OWASP A01)** sangat sering ditemukan pada audit aplikasi web?",
                "options": [
                    "Karena browser otomatis mengirim password admin ke semua user",
                    "Developer kerap membuat API/halaman baru namun lupa memeriksa di sisi server apakah `$_SESSION['user_id']` atau role pengguna yang login benar-benar berhak atas record/aksi tersebut",
                    "Karena SQL melarang `WHERE`",
                    "Karena Tailwind CSS tidak punya proteksi"
                ],
                "ans": 1,
                "exp": "Selalu tegakkan cek otorisasi kepemilikan data & role di awal eksekusi setiap endpoint server."
            },
            {
                "q": "Seorang user login dengan ID `45` mengakses URL `/invoice.php?id=46` dan langsung bisa mengunduh struk pembayaran milik user `46`. Celah ini disebut:",
                "options": [
                    "Cross-Site Scripting",
                    "**IDOR (Insecure Direct Object Reference)** / Broken Object Level Authorization",
                    "Clickjacking",
                    "Brute Force"
                ],
                "ans": 1,
                "exp": "Tutup IDOR dengan menyertakan cek kepemilikan `AND user_id = ?` dari session server (atau RBAC admin/keuangan)."
            },
            {
                "q": "Cara paling mutlak dan standar industri mencegah **SQL Injection** di aplikasi PHP PDO / MySQLi adalah:",
                "options": [
                    "Memakai fungsi `addslashes()` saja",
                    "Menggunakan **Prepared Statements dengan Parameter Binding** (`prepare()` -> `execute([$param])`) sehingga data input terpisah dari perintah SQL",
                    "Menyembunyikan nama database di komentar HTML",
                    "Mengubah method form menjadi GET"
                ],
                "ans": 1,
                "exp": "Prepared statement memastikan input seperti `' OR '1'='1` selalu diperlakukan murni sebagai teks literal data."
            },
            {
                "q": "Pada kasus dinamis di mana developer butuh meneruskan nama kolom untuk `ORDER BY` yang tidak dapat di-bind `?` di SQL, teknik paling aman adalah:",
                "options": [
                    "Menggabung langsung `$_GET['sort']` ke string query",
                    "Mengecek input terhadap daftar **Whitelist ketat** (`in_array($sort, ['created_at', 'title'], true)`) sebelum menyusun query",
                    "Memakai `str_replace('SELECT', '', $sort)`",
                    "Menonaktifkan `ORDER BY` di seluruh aplikasi"
                ],
                "ans": 1,
                "exp": "Blacklist kata kunci SQL mudah diakali (mis. `SeLeCt`); Whitelist nilai pasti 100% aman."
            },
            {
                "q": "Perbedaan mendasar antara **Stored XSS** dan **Reflected XSS** adalah:",
                "options": [
                    "Stored XSS tersimpan permanen di database (mis. kolom komentar/profil) sehingga menyerang setiap korban yang membuka halaman; Reflected XSS berasal dari parameter URL/form yang langsung dipantulkan balik di satu respons request tersebut",
                    "Reflected XSS lebih berbahaya karena tersimpan di harddisk server selamanya",
                    "Stored XSS hanya terjadi di file CSS lokal",
                    "Keduanya identik 100%"
                ],
                "ans": 0,
                "exp": "Cegah keduanya dengan Output Escaping konteks HTML (`htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`) + CSP."
            },
            {
                "q": "Bagaimana cara melindungi aplikasi dari serangan **CSRF (Cross-Site Request Forgery)**?",
                "options": [
                    "Cukup memakai HTML `<form>` biasa tanpa token",
                    "Menggunakan **CSRF Token acak per sesi/form** yang diverifikasi dengan `hash_equals()`, tidak memakai HTTP GET untuk aksi mutasi data, dan mengatur cookie `SameSite=Lax/Strict`",
                    "Mengganti logo website",
                    "Menonaktifkan JavaScript"
                ],
                "ans": 1,
                "exp": "Token CSRF memastikan permintaan mutasi benar-benar lahir dari form sah di origin aplikasi Anda sendiri."
            },
            {
                "q": "Mengapa penggunaan `hash_equals($tokenA, $tokenB)` di PHP lebih aman daripada operator `===` saat membandingkan token CSRF atau signature HMAC?",
                "options": [
                    "Karena `hash_equals` berjalan dalam waktu konstan (*timing-attack safe*) tanpa membocorkan jumlah karakter awal yang cocok lewat selisih nanodetik",
                    "Karena `===` hanya membandingkan angka bulat",
                    "Karena `hash_equals` mengenkripsi database",
                    "Tidak ada perbedaan sama sekali"
                ],
                "ans": 0,
                "exp": "Perbandingan waktu konstan menutup serangan *side-channel timing attack*."
            },
            {
                "q": "Apa tujuan langsung memanggil `session_regenerate_id(true)` tepat setelah pengguna berhasil login?",
                "options": [
                    "Menghapus akun user dari MySQL",
                    "Mencegah serangan **Session Fixation** dengan membuang Session ID lama sebelum login dan menerbitkan Session ID baru yang segar",
                    "Memaksa user login ulang 2 kali",
                    "Mengosongkan localStorage"
                ],
                "ans": 1,
                "exp": "Jika penyerang sempat menanamkan Session ID lama di browser korban sebelum login, ID tersebut langsung hangus."
            },
            {
                "q": "Kombinasi flag **Cookie Session** paling aman untuk sesi autentikasi di web HTTPS produksi adalah:",
                "options": [
                    "HttpOnly: false, Secure: false",
                    "`HttpOnly: true; Secure: true; SameSite=Lax` (atau `Strict`)",
                    "Simpan token sesi di parameter URL saja",
                    "`Expires: 100 tahun` tanpa HTTPS"
                ],
                "ans": 1,
                "exp": "`HttpOnly` mencegah skrip JS (`document.cookie`) mencuri cookie; `Secure` mencegah pengiriman lewat HTTP tak terenkripsi."
            },
            {
                "q": "Mengapa algoritma hashing cepat seperti **MD5** atau **SHA-256 polos** DILARANG digunakan untuk menyimpan password pengguna?",
                "options": [
                    "Karena hasilnya terlalu panjang",
                    "Kecepatannya memungkinkan penyerang memakai GPU modern mencoba miliaran kombinasi password per detik, serta rentan *Rainbow Table* jika tanpa salt unik per user",
                    "Karena PHP 8 menghapus MD5",
                    "Karena MD5 tidak bekerja di database MySQL"
                ],
                "ans": 1,
                "exp": "Gunakan selalu `password_hash($pw, PASSWORD_DEFAULT)` (`bcrypt`/`Argon2`) dan `password_verify()`."
            },
            {
                "q": "Perbedaan mendasar antara **Password Hashing** dan **Symmetric Encryption (AES)** adalah:",
                "options": [
                    "Hashing password bersifat satu arah (*irreversible*) untuk verifikasi kecocokan kata sandi, sedangkan Enkripsi bersifat dua arah agar data (mis. token rahasia / nomor dokumen terenkripsi) dapat didekripsi kembali menggunakan kunci",
                    "Enkripsi tidak membutuhkan kunci",
                    "Hashing bisa didekripsi kembali dengan mudah",
                    "Keduanya istilah yang sama"
                ],
                "ans": 0,
                "exp": "Password user tidak perlu pernah bisa dibaca ulang oleh admin — cukup diverifikasi lewat hash!"
            },
            {
                "q": "Apa kelemahan celah keamanan **Algoritma `none` / Secret Lemah** pada implementasi **JWT (JSON Web Token)**?",
                "options": [
                    "Token menjadi berwarna merah",
                    "Jika library server tidak memaksa daftar algoritma verifikasi yang diizinkan (mis. `HS256`/`RS256`), penyerang dapat memalsukan payload token sesuka hati (mis. `role: admin`) dengan header `alg: none` tanpa tanda tangan valid",
                    "JWT tidak mendukung tanggal kedaluwarsa",
                    "JWT hanya bekerja di Python"
                ],
                "ans": 1,
                "exp": "Selalu tentukan algoritma verifikasi secara eksplisit di server dan periksa klaim `exp`."
            },
            {
                "q": "Bagaimana cara melindungi endpoint sensitif seperti `/login`, `/api/send_wa_otp.php`, dan `/api/verify_wa_otp.php` dari serangan **Brute-Force** dan **OTP Flooding**?",
                "options": [
                    "Membuka akses tak terbatas secepat mungkin",
                    "Menerapkan **Rate Limiting** ketat (mis. maks 5 percobaan gagal per jendela waktu/IP), cooldown kirim ulang, dan masa berlaku OTP pendek sekali pakai",
                    "Mengubah pesan error jadi 'Password huruf depannya A'",
                    "Menonaktifkan `session_start()`"
                ],
                "ans": 1,
                "exp": "Kombinasi rate limit + cooldown + single-use OTP melindungi keamanan akun sekaligus kuota biaya gateway WA/SMS."
            },
            {
                "q": "Apa bahaya pesan error sistem `'Account found, invalid password'` pada formulir lupa password / login?",
                "options": [
                    "Memakan ruang layar terlalu banyak",
                    "Memudahkan skrip penyerang melakukan **User Enumeration** untuk memetakan email mahasiswa/admin mana saja yang terdaftar aktif di platform",
                    "Membuat browser crash",
                    "Melanggar HTML5"
                ],
                "ans": 1,
                "exp": "Gunakan pesan seragam netral baik saat email terdaftar maupun tidak."
            },
            {
                "q": "Ketika membangun fitur unggah foto profil atau dokumen PDF dari pengguna, celah apa yang terjadi jika kode PHP hanya memeriksa `$_FILES['file']['type'] == 'image/jpeg'`?",
                "options": [
                    "File JPEG gagal diunggah",
                    "Header `Content-Type` HTTP mudah dipalsukan oleh penyerang untuk mengunggah skrip PHP Webshell berbahaya (`backdoor.php`) ke direktori publik server",
                    "Ukuran foto otomatis membesar",
                    "Database terhapus"
                ],
                "ans": 1,
                "exp": "Selalu cek whitelist ekstensi akhir, inspeksi magic-bytes via `finfo_file()`, rename acak UUID, dan blokir eksekusi skrip di folder upload via Nginx."
            },
            {
                "q": "Apa risiko utama kerentanan **SSRF (Server-Side Request Forgery)** jika aplikasi menyediakan fitur 'Ambil gambar dari URL' tanpa filter alamat tujuan?",
                "options": [
                    "Browser user memutar musik",
                    "Penyerang dapat memasukkan URL internal seperti `http://127.0.0.1:8080/admin` atau `http://169.254.169.254/latest/meta-data/` agar server Anda sendiri membocorkan layanan internal privat atau kredensial metadata cloud",
                    "CSS halaman hilang",
                    "Cookie user berubah bahasa"
                ],
                "ans": 1,
                "exp": "Tolak URL non-HTTP/HTTPS dan blokir resolusi IP privat/loopback/link-local sebelum server melakukan `curl`/`fetch` keluar."
            },
            {
                "q": "Header HTTP respons server manakah yang mencegah halaman aplikasi Anda disematkan di dalam tag `<iframe>` situs phising lain untuk serangan **Clickjacking**?",
                "options": [
                    "`X-Frame-Options: DENY / SAMEORIGIN` dan CSP `frame-ancestors`",
                    "`Access-Control-Allow-Origin: *`",
                    "`Content-Type: text/html`",
                    "`Server: Nginx`"
                ],
                "ans": 0,
                "exp": "Clickjacking menipu korban mengklik tombol transparan di atas iframe situs sah; `X-Frame-Options` & `frame-ancestors` memblokir penyematan tersebut."
            },
            {
                "q": "Apa akibat fatal konfigurasi CORS **`Access-Control-Allow-Origin: *`** dikombinasikan dengan pengiriman Cookie/Credential di endpoint API privat?",
                "options": [
                    "Browser modern memblokir kombinasi `*` + `Allow-Credentials: true`, atau jika server memantulkan langsung header `Origin` sembarangan tanpa whitelist, situs berbahaya pihak ketiga mana pun bisa membaca respons data pribadi user terlogin",
                    "Website tidak bisa dibuka di Android",
                    "Database otomatis di-backup",
                    "Tidak berdampak apa pun"
                ],
                "ans": 0,
                "exp": "Selalu validasi header `Origin` terhadap whitelist domain tepercaya milik Anda sendiri."
            },
            {
                "q": "Mengapa direktori atau file `.env`, `.git/`, dan arsip `.sql` di server produksi WAJIB diblokir oleh aturan Nginx (`location ~ /\\.(env|git) { deny all; }`)?",
                "options": [
                    "Agar admin tidak bisa SSH",
                    "Karena ribuan bot otomatis setiap hari memindai URL `/.env` dan `/.git/config` di internet untuk mencuri password database, API key, dan kode sumber lewat browser",
                    "Supaya ukuran gambar berkurang",
                    "Karena PHP tidak memakai `.env`"
                ],
                "ans": 1,
                "exp": "Paparan file `.env` adalah salah satu insiden kebocoran data paling umum di server produksi web."
            },
            {
                "q": "Apa kegunaan utama header **`Content-Security-Policy (CSP)`** sebagai lapisan pertahanan kedua terhadap XSS?",
                "options": [
                    "Mengubah tata letak Flexbox",
                    "Memberi tahu browser sumber domain skrip/gaya mana saja yang sah diizinkan berjalan dan dapat memblokir eksekusi `<script>` inline liar seandainya ada lubang escaping terlewat",
                    "Menghapus cookie otomatis saat logout",
                    "Mengaktifkan MySQL"
                ],
                "ans": 1,
                "exp": "CSP membatasi dampak XSS secara signifikan ketika dipadukan dengan output escaping."
            },
            {
                "q": "Mengapa mematikan **`display_errors = Off`** di konfigurasi PHP server produksi sangat direkomendasikan?",
                "options": [
                    "Supaya error tidak dicatat sama sekali",
                    "Agar jika terjadi error SQL atau bug PHP, stack trace, path direktori VPS, dan detail query sensitif tidak tampil telanjang ke layar pengunjung (cukup dicatat ke `log_errors` privat)",
                    "Agar CSS berjalan lebih cepat",
                    "Supaya halaman 404 berubah menjadi 200"
                ],
                "ans": 1,
                "exp": "Information Disclosure dari pesan error sangat membantu penyerang memetakan celah sistem."
            },
            {
                "q": "Apa bahaya kerentanan **Path Traversal (`../../etc/passwd` atau `../../../.env`)** pada endpoint unduh file `download.php?file=...`?",
                "options": [
                    "File terunduh 2 kali",
                    "Jika parameter `file` langsung digabung ke path disk tanpa sanitasi (`basename()` + cek `realpath()` berada di dalam folder aman), penyerang dapat membaca file sensitif sistem di luar folder download",
                    "Kecepatan unduhan melambat",
                    "Ukuran PDF membesar"
                ],
                "ans": 1,
                "exp": "Selalu gunakan `basename()`, whitelist ID file dari DB, atau verifikasi `str_starts_with(realpath($path), $allowedDir)`."
            },
            {
                "q": "Dalam konteks keamanan **Payment Webhook / Callback** (seperti Midtrans/Xendit), mengapa mengandalkan hanya parameter `?status=paid` di URL redirect halaman sukses user sangat berbahaya?",
                "options": [
                    "Karena URL terlalu panjang",
                    "User nakal dapat langsung mengetik sendiri `?status=paid` di address bar browser untuk meluluskan pesanan secara gratis tanpa membayar!",
                    "Karena browser memblokir `?`",
                    "Karena database butuh CSS"
                ],
                "ans": 1,
                "exp": "Status pembayaran lunas HANYA boleh diubah melalui endpoint webhook server-to-server yang telah lolos verifikasi Signature Key kriptografis."
            },
            {
                "q": "Prinsip **Least Privilege** (Hak Akses Minimal) saat membuat akun user MySQL khusus untuk aplikasi web di VPS berarti:",
                "options": [
                    "Memberi user tersebut hak `ALL PRIVILEGES` termasuk akses baca seluruh database lain & `FILE/SUPER`",
                    "Hanya memberi izin operasi yang benar-benar diperlukan aplikasi (mis. `SELECT, INSERT, UPDATE, DELETE` hanya pada database aplikasi `skillance` saja)",
                    "Tidak memakai password database sama sekali",
                    "Menghapus semua user MySQL"
                ],
                "ans": 1,
                "exp": "Jika suatu saat aplikasi web diretas, kerusakan dapat dibatasi agar tidak merembet ke database proyek atau sistem server lain."
            },
            {
                "q": "Apa fungsi **Security Audit / Dependency Vulnerability Check** (seperti `composer audit` atau `npm audit`) sebelum rilis produksi?",
                "options": [
                    "Menghapus kode HTML di views",
                    "Memeriksa apakah ada pustaka/package pihak ketiga di `vendor/` atau `node_modules/` yang memiliki catatan celah keamanan publik (CVE) dan butuh pembaruan patch",
                    "Mempercepat rendering font Google",
                    "Membuat sertifikat gratis"
                ],
                "ans": 1,
                "exp": "Komponen rentan dan kedaluwarsa termasuk kategori A06 di OWASP Top 10."
            },
            {
                "q": "Jika seorang developer mendapati indikasi adanya file aneh yang tidak dikenal (`c99.php` / webshell) di folder `uploads/` VPS produksi, langkah respons insiden yang paling tepat adalah:",
                "options": [
                    "Cukup hapus file itu saja lalu biarkan kode upload rentan tetap seperti semula",
                    "Isolasi layanan/ambil bukti log akses HTTP untuk melacak bagaimana file itu masuk -> hapus file berbahaya -> tutup celah upload/RCE akarnya -> lakukan *rotate* seluruh kredensial `.env`/DB/API keys",
                    "Tambahkan password ke folder CSS",
                    "Matikan SSL HTTPS"
                ],
                "ans": 1,
                "exp": "Menghapus webshell tanpa menambal lubang masuknya hanya membuat penyerang masuk kembali dalam hitungan menit."
            },
            {
                "q": "Mengapa penggunaan **HTTPS (TLS 1.2/1.3) + HSTS** mutlak wajib pada portal login maupun halaman belajar publik di jaringan Wi-Fi kampus/kafe?",
                "options": [
                    "Sekadar menampilkan ikon gembok agar cantik",
                    "Mengenkripsi seluruh lalu lintas HTTP antara browser dan server sehingga penyerang di jaringan Wi-Fi yang sama (*Man-in-the-Middle / Sniffing*) tidak bisa menyadap password maupun Session Cookie pengguna",
                    "Membuat gambar PNG tidak pecah",
                    "Menghapus kebutuhan firewall VPS"
                ],
                "ans": 1,
                "exp": "Tanpa HTTPS, seluruh request cookie dan password dikirim sebagai teks polos terbuka di jaringan publik."
            }
        ]
    },
    "frontend": {
        "title": "Jalur Frontend Web Developer Modern",
        "code": "FE",
        "type": "career",
        "price": 29000,
        "original_price": 79000,
        "duration_minutes": 30,
        "passing_score": 80,
        "competencies": "HTML5 Semantics, CSS3 Flexbox & Grid, JavaScript ES6+, DOM Manipulation, Bootstrap 5, Vue.js 3 SPA Component Architecture",
        "questions": [
            {
                "q": "Elemen HTML5 semantik manakah yang paling tepat digunakan untuk membungkus konten mandiri seperti artikel blog atau berita yang dapat didistribusikan secara independen?",
                "options": [
                    "<section>",
                    "<article>",
                    "<main>",
                    "<aside>"
                ],
                "ans": 1,
                "exp": "<article> dirancang khusus untuk konten mandiri yang dapat didistribusikan atau digunakan kembali secara independen."
            },
            {
                "q": "Properti CSS manakah yang digunakan dalam CSS Flexbox untuk mengatur perataan elemen anak (flex items) di sepanjang sumbu utama (main axis)?",
                "options": [
                    "align-items",
                    "justify-content",
                    "align-content",
                    "flex-direction"
                ],
                "ans": 1,
                "exp": "justify-content mengatur perataan di sepanjang main axis, sedangkan align-items mengatur di sepanjang cross axis."
            },
            {
                "q": "Manakah perbedaan utama antara deklarasi variabel menggunakan `const` dan `let` dalam JavaScript ES6?",
                "options": [
                    "const memiliki function scope, sedangkan let memiliki block scope",
                    "const tidak dapat dideklarasikan ulang atau di-reassign nilai referensinya, sedangkan let nilainya dapat diubah",
                    "let tidak mengalami hoisting sedangkan const mengalami hoisting penuh",
                    "const hanya dapat menyimpan tipe data primitif seperti angka dan string"
                ],
                "ans": 1,
                "exp": "Variabel dengan const memiliki block scope dan referensi nilainya tidak dapat di-reassign setelah inisialisasi awal."
            },
            {
                "q": "Dalam JavaScript modern, metode Array manakah yang mengembalikan array baru berisi elemen-elemen yang memenuhi kondisi pengujian tertentu tanpa mengubah array asli?",
                "options": [
                    "forEach()",
                    "filter()",
                    "map()",
                    "reduce()"
                ],
                "ans": 1,
                "exp": "Metode filter() membuat shallow copy array baru yang hanya berisi elemen yang mengembalikan nilai true pada fungsi callback."
            },
            {
                "q": "Bagaimanakah urutan prioritas (spesifisitas) CSS dari yang terendah hingga tertinggi?",
                "options": [
                    "Inline style < ID selector < Class selector < Element selector",
                    "Element selector < Class/Attribute selector < ID selector < Inline style",
                    "Class selector < Element selector < ID selector < Inline style",
                    "ID selector < Class selector < Element selector < Universal selector"
                ],
                "ans": 1,
                "exp": "Spesifisitas berurutan dari terendah ke tertinggi: Universal (*) -> Elemen/Tag -> Class/Pseudo-class -> ID -> Inline style."
            },
            {
                "q": "Di Vue.js 3 (Composition API), fungsi manakah yang digunakan untuk membuat state reaktif dari tipe data primitif seperti string atau number?",
                "options": [
                    "reactive()",
                    "ref()",
                    "computed()",
                    "watch()"
                ],
                "ans": 1,
                "exp": "ref() mengambil argumen nilai primitif dan mengembalikan objek reaktif yang dapat diakses melalui properti .value di script."
            },
            {
                "q": "Direktif Vue.js manakah yang melakukan two-way data binding dua arah pada elemen formulir seperti <input> atau <select>?",
                "options": [
                    "v-bind",
                    "v-model",
                    "v-on",
                    "v-slot"
                ],
                "ans": 1,
                "exp": "v-model digunakan untuk two-way data binding (mengikat nilai input form ke reaktif state secara timbal balik)."
            },
            {
                "q": "Dalam JavaScript Asinkron, keyword `await` hanya dapat digunakan di dalam fungsi yang diawali dengan keyword apa?",
                "options": [
                    "defer",
                    "async",
                    "promise",
                    "sync"
                ],
                "ans": 1,
                "exp": "Keyword await hanya valid jika digunakan di dalam fungsi yang dideklarasikan dengan kata kunci async."
            },
            {
                "q": "Dalam CSS Grid, nilai unit `1fr` merepresentasikan apa?",
                "options": [
                    "Satu fixed row dalam kontainer grid",
                    "Satu bagian proporsional (fraction) dari ruang kosong yang tersedia dalam kontainer grid",
                    "Satu pixel relatif terhadap lebar viewport browser",
                    "Ukuran font root saat ini"
                ],
                "ans": 1,
                "exp": "Unit fr (fraction) mewakili satu bagian pecahan dari ruang kosong yang tersisa di dalam kontainer grid."
            },
            {
                "q": "Metode JavaScript DOM manakah yang paling efisien dan modern untuk memilih satu elemen pertama yang cocok dengan selektor CSS tertentu?",
                "options": [
                    "document.getElementById()",
                    "document.querySelector()",
                    "document.getElementsByClassName()",
                    "document.querySelectorAll()"
                ],
                "ans": 1,
                "exp": "document.querySelector() menerima selektor CSS apapun dan mengembalikan elemen pertama yang cocok di dokumen."
            },
            {
                "q": "Apa kegunaan utama atribut `alt` pada tag elemen HTML <img>?",
                "options": [
                    "Memberikan tooltip teks melayang saat mouse berada di atas gambar",
                    "Menyediakan teks alternatif untuk pembaca layar (screen reader) dan fallback jika gambar gagal dimuat",
                    "Mengatur rasio aspek gambar secara otomatis",
                    "Mengubah format gambar menjadi WebP"
                ],
                "ans": 1,
                "exp": "Atribut alt sangat vital untuk aksesibilitas (screen reader bagi tunanetra) dan SEO serta fallback ketika file gambar rusak/gagal diunduh."
            },
            {
                "q": "Dalam CSS, apa perbedaan perilaku `display: none` dan `visibility: hidden`?",
                "options": [
                    "display: none menyembunyikan elemen tetapi tetap menyisakan ruang fisiknya di layout, sedangkan visibility: hidden menghapus ruangnya",
                    "display: none menghapus elemen sepenuhnya dari alur layout tanpa menyisakan ruang, sedangkan visibility: hidden menyembunyikan visual tetapi ruang fisiknya tetap dipertahankan",
                    "Keduanya menghasilkan perilaku yang persis sama",
                    "visibility: hidden hanya bekerja pada elemen link <a>"
                ],
                "ans": 1,
                "exp": "display: none me-remove elemen dari alur layout rendering, sedangkan visibility: hidden tetap memakan ruang dimensi yang ada."
            },
            {
                "q": "Apa output dari ekspresi JavaScript `typeof NaN`?",
                "options": [
                    "\"undefined\"",
                    "\"number\"",
                    "\"NaN\"",
                    "\"null\""
                ],
                "ans": 1,
                "exp": "Dalam spesifikasi ECMAScript standar, tipe data dari NaN (Not-a-Number) adalah \"number\"."
            },
            {
                "q": "Dalam Bootstrap 5, class grid manakah yang digunakan untuk membuat kolom yang menghabiskan 6 dari 12 kolom pada layar medium ke atas (>=768px)?",
                "options": [
                    "col-sm-6",
                    "col-md-6",
                    "col-lg-6",
                    "col-6-md"
                ],
                "ans": 1,
                "exp": "col-md-6 membagi grid menjadi 6 kolom pada breakpoint medium (>= 768px)."
            },
            {
                "q": "Fitur modern JavaScript ES6 manakah yang digunakan untuk mengekstrak properti objek ke dalam variabel tersendiri secara ringkas?",
                "options": [
                    "Object Clustering",
                    "Destructuring Assignment",
                    "Spread Operator",
                    "Rest Parameters"
                ],
                "ans": 1,
                "exp": "Destructuring assignment (misal const { name, age } = user) mengekstrak nilai properti dari objek langsung ke variabel lokal."
            },
            {
                "q": "Bagaimanakah cara mencegah perilaku bawaan (default behavior) dari sebuah event, misalnya mencegah form melakukan reload halaman saat tombol submit diklik?",
                "options": [
                    "event.stopPropagation()",
                    "event.preventDefault()",
                    "event.cancelBubble()",
                    "return false;"
                ],
                "ans": 1,
                "exp": "event.preventDefault() membatalkan aksi default peramban untuk event yang sedang berlangsung."
            },
            {
                "q": "Di Vue.js 3, lifecycle hook manakah yang dieksekusi tepat setelah komponen selesai dirender dan dipasang ke DOM?",
                "options": [
                    "onCreated",
                    "onMounted",
                    "onBeforeMount",
                    "onUpdated"
                ],
                "ans": 1,
                "exp": "onMounted dieksekusi saat komponen sudah terpasang secara fisik di DOM peramban."
            },
            {
                "q": "Properti CSS `position: sticky;` berperilaku seperti apa?",
                "options": [
                    "Selalu menempel di layar seperti position: fixed sejak awal",
                    "Diperlakukan seperti position: relative hingga mencapai ambang batas offset tertentu saat di-scroll, lalu menjadi seperti fixed di dalam elemen induknya",
                    "Hanya menempel jika browser diperkecil",
                    "Sama persis dengan position: absolute"
                ],
                "ans": 1,
                "exp": "position: sticky beralih antara relative dan fixed tergantung posisi scroll pengguna terhadap scroll parent-nya."
            },
            {
                "q": "Dalam JavaScript, apa perbedaan antara `==` (loose equality) dan `===` (strict equality)?",
                "options": [
                    "== memeriksa tipe dan nilai tanpa konversi, sedangkan === melakukan konversi tipe",
                    "=== memeriksa kesamaan nilai dan kesamaan tipe data tanpa type coercion, sedangkan == melakukan konversi tipe implisit sebelum membandingkan",
                    "=== hanya dapat digunakan untuk objek",
                    "== lebih cepat dibanding ==="
                ],
                "ans": 1,
                "exp": "=== membandingkan nilai dan tipe secara ketat tanpa pemaksaan tipe (coercion)."
            },
            {
                "q": "Elemen HTML5 manakah yang tepat untuk menampilkan konten teks yang diformat sebelumnya dengan spasi dan line break tetap utuh?",
                "options": [
                    "<code>",
                    "<pre>",
                    "<samp>",
                    "<blockquote>"
                ],
                "ans": 1,
                "exp": "Tag <pre> menampilkan teks dengan font monospace dan mempertahankan spasi ganda serta perpindahan baris."
            },
            {
                "q": "Dalam CSS Flexbox, bagaimana cara termudah untuk membuat suatu item fleksibel menempati sisa ruang yang tersedia di kontainer?",
                "options": [
                    "flex-grow: 1;",
                    "flex-shrink: 0;",
                    "align-self: stretch;",
                    "width: 100%;"
                ],
                "ans": 0,
                "exp": "flex-grow: 1 memberikan kemampuan pada flex item untuk tumbuh mengisi seluruh ruang kosong yang tersisa."
            },
            {
                "q": "Bagaimanakah cara mengimpor modul JavaScript yang diekspor sebagai default export?",
                "options": [
                    "import { Component } from \"./Component.js\";",
                    "import Component from \"./Component.js\";",
                    "require(\"./Component.js\").default;",
                    "include Component from \"./Component.js\";"
                ],
                "ans": 1,
                "exp": "Default export diimpor tanpa tanda kurung kurawal kurawal (curly braces)."
            },
            {
                "q": "Di peramban modern, di manakah kita dapat menyimpan data teks secara persisten di sisi klien tanpa batasan masa kedaluwarsa sesi?",
                "options": [
                    "sessionStorage",
                    "localStorage",
                    "cookies tanpa max-age",
                    "cacheStorage memory only"
                ],
                "ans": 1,
                "exp": "localStorage menyimpan data key-value di browser tanpa batas kadaluwarsa (tetap tersimpan meski browser ditutup)."
            },
            {
                "q": "Dalam Bootstrap 5, class utilitas manakah yang digunakan untuk membuat sudut elemen menjadi bulat melingkar sempurna (lingkaran/pill)?",
                "options": [
                    "rounded-circle",
                    "rounded-full",
                    "border-radius-100",
                    "circle-box"
                ],
                "ans": 0,
                "exp": "Bootstrap 5 menyediakan rounded-circle untuk lingkaran sempurna dan rounded-pill untuk bentuk kapsul."
            },
            {
                "q": "Apa keuntungan utama penggunaan CSS Custom Properties (CSS Variables) dibanding nilai statis?",
                "options": [
                    "Meningkatkan kecepatan render browser sebesar 10x lipat",
                    "Dapat diwarisi dalam cascading tree dan nilainya dapat dimanipulasi secara dinamis saat runtime melalui JavaScript",
                    "Menghilangkan kebutuhan file CSS eksternal",
                    "Mengubah CSS menjadi bahasa kompilasi"
                ],
                "ans": 1,
                "exp": "CSS variables (misal --primary-color) mendukung inheritance CSS cascading dan dapat diubah secara dinamis saat runtime dengan JS."
            },
            {
                "q": "Dalam optimasi **Core Web Vitals**, metrik **CLS (Cumulative Layout Shift)** diukur untuk memastikan:",
                "options": [
                    "Waktu server merespons TTFB cepat",
                    "Elemen halaman (seperti tombol atau teks) tidak tiba-tiba bergeser melompat-lompat saat gambar atau iklan selesai dimuat (cegah dengan menetapkan atribut `width`/`height` atau `aspect-ratio`)",
                    "Ukuran file CSS di bawah 1KB",
                    "Semua gambar berformat BMP"
                ],
                "ans": 1,
                "exp": "Menjaga kestabilan tata letak (`CLS < 0.1`) mencegah pengguna salah klik akibat pergeseran halaman."
            },
            {
                "q": "Metrik Core Web Vitals **LCP (Largest Contentful Paint)** dapat dipercepat secara efektif dengan cara:",
                "options": [
                    "Menambahkan 5 file CSS blocking di akhir `<body>`",
                    "Mengoptimalkan ukuran & format gambar hero (WebP/AVIF), memberi `fetchpriority='high'` pada gambar utama, serta menghilangkan render-blocking CSS/JS berlebih",
                    "Memasang animasi splash screen 5 detik sebelum konten tampil",
                    "Menonaktifkan kompresi Gzip/Brotli"
                ],
                "ans": 1,
                "exp": "LCP ideal terjadi di bawah 2.5 detik sejak halaman mulai dimuat."
            },
            {
                "q": "Apa fungsi header HTTP **CORS (`Access-Control-Allow-Origin`)** saat frontend di `https://academy.skillance.cloud` memanggil API di domain berbeda?",
                "options": [
                    "Mengenkripsi payload password",
                    "Mekanisme keamanan browser yang mengizinkan atau menolak skrip lintas-origin membaca respons API berdasarkan kebijakan header yang dikirim server tujuan",
                    "Mempercepat rendering CSS Grid",
                    "Menggantikan Cookie session"
                ],
                "ans": 1,
                "exp": "CORS ditegakkan oleh browser, sehingga pengaturannya dilakukan pada response header dari server backend."
            },
            {
                "q": "Dalam **Event Loop JavaScript**, urutan eksekusi kode sinkron, *Microtask* (`Promise.then`), dan *Macrotask* (`setTimeout(..., 0)`) adalah:",
                "options": [
                    "Macrotask -> Sinkron -> Microtask",
                    "Kode Sinkron di Call Stack -> seluruh antrean Microtask (Promise) dikuras hingga habis -> baru mengambil 1 Macrotask (setTimeout)",
                    "setTimeout selalu mendahului Promise",
                    "Berjalan acak tergantung CPU"
                ],
                "ans": 1,
                "exp": "`Promise.then` (microtask queue) selalu dieksekusi lebih dulu daripada `setTimeout(..., 0)` setelah call stack kosong."
            },
            {
                "q": "Mengapa penggunaan `rel='preload'` vs `rel='prefetch'` pada `<link>` berbeda strategi?",
                "options": [
                    "`preload` memprioritaskan unduhan sumber daya penting untuk halaman SAAT INI (misal font utama/CSS kritis); `prefetch` mengunduh aset halaman BERIKUTNYA secara low-priority saat browser idle",
                    "Keduanya identik fungsi dan prioritasnya",
                    "`prefetch` memblokir rendering halaman saat ini",
                    "`preload` hanya untuk gambar footer"
                ],
                "ans": 0,
                "exp": "Salah menandai aset non-kritis dengan `preload` justru memperlambat sumber daya utama."
            },
            {
                "q": "Apa kegunaan **Intersection Observer API** di JavaScript modern dibanding mendengarkan `window.onscroll` berulang?",
                "options": [
                    "Mengubah warna scrollbar browser",
                    "Mendeteksi kapan elemen masuk/keluar viewport secara asinkron tanpa memicu perhitungan layout berat di setiap event scroll (ideal untuk lazy load, infinite scroll, dan animasi scroll)",
                    "Mengamankan form dari CSRF",
                    "Memutar audio otomatis"
                ],
                "ans": 1,
                "exp": "IntersectionObserver jauh lebih hemat CPU dan menghasilkan scrolling 60fps yang mulus."
            },
            {
                "q": "Dalam CSS modern, fungsi `:has(.error)` (parent selector) memungkinkan kita untuk:",
                "options": [
                    "Menghapus class `.error` otomatis",
                    "Memberi gaya pada elemen induk (misal mewarnai border `<div class='form-group'>`) berdasarkan apakah di dalamnya terdapat elemen anak `.error` tanpa JavaScript",
                    "Membuat variabel PHP di CSS",
                    "Menjalankan query SQL dari stylesheet"
                ],
                "ans": 1,
                "exp": "Pseudo-class `:has()` menghadirkan kapabilitas parent/sibling selection langsung di CSS native modern."
            },
            {
                "q": "Apa fungsi atribut `aria-live='polite'` pada container notifikasi toast atau status keranjang belanja?",
                "options": [
                    "Membuat kotak toast berkedip terus",
                    "Memberitahu *screen reader* agar membacakan pembaruan teks dinamis di area tersebut secara sopan ketika pengguna selesai membaca bagian saat ini tanpa harus memindahkan fokus keyboard",
                    "Mengirim data form secara live tanpa klik",
                    "Menyembunyikan elemen dari CSS"
                ],
                "ans": 1,
                "exp": "`aria-live` krusial agar pengguna tunanetra tahu saat aksi AJAX (seperti 'Item ditambahkan ke keranjang') berhasil."
            },
            {
                "q": "Dalam mengelola state kompleks atau formulir web, keuntungan **Immutability** (`setItems([...items, baru])` dibanding `items.push(baru)`) adalah:",
                "options": [
                    "Menggandakan bug referensi",
                    "Memudahkan framework reaktif mendeteksi perubahan state cukup lewat perbandingan referensi (`!==`) secara instan serta menghindari efek samping tersembunyi",
                    "Memaksa browser melakukan full reload",
                    "Menghapus elemen lama di server"
                ],
                "ans": 1,
                "exp": "Pola immutable menjadi dasar reaktivitas yang dapat diprediksi di React, Vue/Pinia, dan Redux."
            },
            {
                "q": "Mengapa penulisan **CSS Logical Properties** (`margin-inline`, `padding-block`) semakin dianjurkan daripada `margin-left`/`margin-right` fisik?",
                "options": [
                    "Untuk mendukung tata letak multi-bahasa secara otomatis, termasuk bahasa RTL (Right-to-Left seperti Arab) tanpa menulis ulang CSS arah",
                    "Karena `margin-left` sudah dihapus browser",
                    "Untuk membuat animasi 3D",
                    "Hanya bekerja di mode cetak"
                ],
                "ans": 0,
                "exp": "Logical properties menyesuaikan sumbu *inline* (arah aliran teks) dan *block* secara adaptif."
            },
            {
                "q": "Apa peran **Tree Shaking** saat mem-build proyek frontend modern memakai Vite atau Rollup?",
                "options": [
                    "Menambahkan animasi pohon bergoyang",
                    "Menganalisis `import`/`export` ES Modules statis untuk membuang kode/fungsi yang tidak pernah terpakai dari bundle produksi akhir agar file JS jauh lebih kecil",
                    "Mengacak nama kelas CSS menjadi angka",
                    "Mengunggah gambar ke CDN"
                ],
                "ans": 1,
                "exp": "Tree shaking memangkas ukuran bundle JavaScript secara signifikan (membutuhkan ES Module `import`/`export`, bukan `require` dinamis)."
            },
            {
                "q": "Bagaimana cara mengamankan token autentikasi atau sesi pengguna SPA yang paling tahan terhadap serangan XSS?",
                "options": [
                    "Menyimpan JWT di `localStorage` tanpa masa kedaluwarsa",
                    "Menyimpan token sesi dalam Cookie dengan flag `HttpOnly; Secure; SameSite=Lax/Strict` agar tidak dapat dibaca via `document.cookie` oleh JavaScript",
                    "Menaruh password user di `sessionStorage`",
                    "Mengirim token lewat parameter URL `?token=...` terus menerus"
                ],
                "ans": 1,
                "exp": "Cookie `HttpOnly` tak dapat disentuh skrip JS berbahaya seandainya terjadi celah XSS, berpadu dengan `SameSite`/CSRF protection."
            },
            {
                "q": "Dalam pengujian komponen frontend modern (Vitest/Jest + Testing Library), prinsip terbaik menulis test UI adalah:",
                "options": [
                    "Menguji detail nama variabel state internal komponen",
                    "Menguji perilaku komponen sebagaimana pengguna berinteraksi (mencari tombol berdasarkan role/label teksnya, klik, dan memverifikasi output yang tampak di layar)",
                    "Hanya menguji warna hex background",
                    "Mengukur jumlah baris CSS"
                ],
                "ans": 1,
                "exp": "Testing behavior (bukan implementation details) membuat unit/integration test UI tahan terhadap refactor kode."
            },
            {
                "q": "Manakah perbedaan antara **SSR (Server-Side Rendering)** dan **CSR (Client-Side Rendering)** untuk kebutuhan SEO halaman artikel publik?",
                "options": [
                    "SSR mengirimkan HTML berisi konten penuh langsung dari server sehingga mudah diindeks crawler & cepat tampil (*First Contentful Paint*); CSR merender konten lewat JS di browser setelah bundle terunduh",
                    "CSR selalu lebih cepat menampilkan teks awal di HP lambat",
                    "SSR tidak pernah menggunakan JavaScript di browser",
                    "SEO tidak peduli apakah HTML awalnya kosong"
                ],
                "ans": 0,
                "exp": "Itulah sebabnya halaman konten publik (seperti blog, katalog, landing page) sangat diuntungkan oleh SSR atau SSG."
            },
            {
                "q": "Apa fungsi **Service Worker** dalam arsitektur **Progressive Web App (PWA)**?",
                "options": [
                    "Menambah inti CPU perangkat pengguna",
                    "Berjalan di latar belakang terpisah dari halaman web untuk menangani caching aset offline, sinkronisasi background, dan push notification",
                    "Mengubah website menjadi aplikasi iOS Swift murni",
                    "Menghapus database SQLite"
                ],
                "ans": 1,
                "exp": "Skillance Academy sendiri memanfaatkan `sw.js` dan `manifest.json` untuk kapabilitas instalasi PWA & offline cache."
            }
        ],
        "exam_question_count": 25
    },
    "backend": {
        "title": "Jalur Backend & Database API Developer",
        "code": "BE",
        "type": "career",
        "price": 29000,
        "original_price": 79000,
        "duration_minutes": 30,
        "passing_score": 80,
        "competencies": "PHP 8 OOP & PDO, MySQL Relational Database, RESTful API Architecture, JWT Authentication, Security (SQLi & XSS Prevention), MVC Framework Patterns",
        "questions": [
            {
                "q": "Klausul SQL manakah yang digunakan untuk menyaring data agregasi setelah pengelompokan menggunakan `GROUP BY`?",
                "options": [
                    "WHERE",
                    "HAVING",
                    "FILTER",
                    "ORDER BY"
                ],
                "ans": 1,
                "exp": "HAVING digunakan untuk memfilter baris agregat setelah GROUP BY, sedangkan WHERE menyaring baris sebelum agregasi dilakukan."
            },
            {
                "q": "Dalam arsitektur RESTful API, HTTP method manakah yang bersifat idempoten dan digunakan untuk memperbarui seluruh representasi sumber daya (resource)?",
                "options": [
                    "POST",
                    "PUT",
                    "PATCH",
                    "CONNECT"
                ],
                "ans": 1,
                "exp": "PUT bersifat idempoten dan digunakan untuk menggantikan atau memperbarui seluruh representasi resource target."
            },
            {
                "q": "Metode manakah di PHP PDO / MySQLi yang paling tepat digunakan untuk mengamankan query dari kerentanan SQL Injection?",
                "options": [
                    "Menggunakan fungsi addslashes()",
                    "Menggunakan Prepared Statements dengan parameter binding",
                    "Melakukan escape string manual dengan htmlspecialchars()",
                    "Mengenkripsi query menggunakan md5()"
                ],
                "ans": 1,
                "exp": "Prepared statements memisahkan query SQL dari data masukan sehingga karakter berbahaya tidak dieksekusi sebagai perintah SQL."
            },
            {
                "q": "Apa perbedaan utama antara status kode HTTP `401 Unauthorized` dan `403 Forbidden`?",
                "options": [
                    "401 berarti server sedang sibuk, 403 berarti URL tidak ada",
                    "401 menandakan permintaan membutuhkan autentikasi identitas yang valid, sedangkan 403 berarti klien telah diautentikasi tetapi tidak memiliki hak akses/izin (permission) ke sumber daya tersebut",
                    "403 hanya untuk request mobile, 401 untuk desktop",
                    "Keduanya dapat digunakan bergantian tanpa perbedaan"
                ],
                "ans": 1,
                "exp": "401 Unauthorized berarti \"siapa Anda tidak diketahui / belum login\", 403 Forbidden berarti \"identitas Anda diketahui, tetapi Anda dilarang mengakses\"."
            },
            {
                "q": "Struktur token JWT (JSON Web Token) terdiri dari tiga bagian yang dipisahkan oleh tanda titik (.), yaitu:",
                "options": [
                    "Header.Payload.Signature",
                    "Metadata.Body.Hash",
                    "Header.Data.Encryption",
                    "Claim.Identity.Key"
                ],
                "ans": 0,
                "exp": "JWT tersusun dari tiga segmen base64url: Header (algoritma), Payload (klaim/data), dan Signature (verifikasi tanda tangan kriptografi)."
            },
            {
                "q": "Dalam normalisasi database relasional, apa syarat utama sebuah tabel memenuhi Bentuk Normal Kedua (2NF)?",
                "options": [
                    "Harus sudah memenuhi 1NF dan tidak memiliki ketergantungan parsial (seluruh atribut non-kunci bergantung penuh pada Primary Key)",
                    "Harus memiliki minimal 5 kolom bertipe foreign key",
                    "Harus sudah memenuhi 3NF terlebih dahulu",
                    "Semua kolom bertipe varchar harus memiliki panjang sama"
                ],
                "ans": 0,
                "exp": "2NF mensyaratkan 1NF terpenuhi dan menghapus ketergantungan parsial di mana setiap kolom non-key harus bergantung fungsional penuh pada primary key komposit."
            },
            {
                "q": "Dalam PHP 8, fungsi hashing bawaan manakah yang paling aman dan direkomendasikan untuk menyimpan kata sandi pengguna ke database?",
                "options": [
                    "md5()",
                    "sha1()",
                    "password_hash()",
                    "crypt()"
                ],
                "ans": 2,
                "exp": "password_hash() menggunakan algoritma bcrypt atau argon2 yang kuat dan secara otomatis mengelola salt kriptografi yang aman."
            },
            {
                "q": "Perintah SQL manakah yang menghapus seluruh data di dalam tabel secara cepat dan mereset nilai auto-increment, tanpa mencatat logging per-baris?",
                "options": [
                    "DELETE FROM table_name;",
                    "TRUNCATE TABLE table_name;",
                    "DROP TABLE table_name;",
                    "REMOVE TABLE table_name;"
                ],
                "ans": 1,
                "exp": "TRUNCATE TABLE mengosongkan isi tabel secara instan (DDL) dan me-reset nilai urutan auto-increment."
            },
            {
                "q": "Apa fungsi dari middleware dalam kerangka kerja backend web modern?",
                "options": [
                    "Merender file CSS di sisi server",
                    "Menjembatani dan memproses permintaan HTTP masuk (inbound) sebelum mencapai handler controller utama (misalnya untuk verifikasi auth, logging, atau CORS)",
                    "Menggantikan fungsi web server seperti Nginx",
                    "Mempercepat kompilasi bahasa C++"
                ],
                "ans": 1,
                "exp": "Middleware bertindak sebagai filter perantara yang mencegat HTTP request untuk validasi token, rate limiting, logging, atau modifikasi response."
            },
            {
                "q": "Dalam database relasional MySQL, tipe relasi antar tabel manakah yang memerlukan sebuah \"Junction Table\" (Pivot Table)?",
                "options": [
                    "One-to-One (1:1)",
                    "One-to-Many (1:N)",
                    "Many-to-Many (N:M)",
                    "Self-Referencing"
                ],
                "ans": 2,
                "exp": "Relasi Many-to-Many diselesaikan dengan memecahnya menjadi tabel perantara (pivot table) yang menyimpan foreign key dari kedua tabel."
            },
            {
                "q": "Prinsip ACID dalam transaksi database adalah singkatan dari:",
                "options": [
                    "Atomicity, Consistency, Isolation, Durability",
                    "Accuracy, Concurrency, Integrity, Dependability",
                    "Authentication, Cryptography, Identity, Data",
                    "Authorization, Compression, Indexing, Delivery"
                ],
                "ans": 0,
                "exp": "ACID menjamin keandalan transaksi database: Atomicity (semua atau tidak sama sekali), Consistency, Isolation, dan Durability (permanen)."
            },
            {
                "q": "Header HTTP manakah yang dikirim oleh server untuk mengizinkan aplikasi frontend dari domain lain melakukan request API (CORS)?",
                "options": [
                    "Access-Control-Allow-Origin",
                    "Allow-Cross-Domain-Access",
                    "X-Frame-Options: SAMEORIGIN",
                    "Content-Security-Origin"
                ],
                "ans": 0,
                "exp": "Header Access-Control-Allow-Origin memberitahu browser domain mana saja yang diizinkan mengakses sumber daya API tersebut."
            },
            {
                "q": "Perbedaan utama antara `JOIN` tipe `INNER JOIN` dan `LEFT JOIN` pada SQL adalah:",
                "options": [
                    "INNER JOIN hanya menghasilkan baris yang memiliki pasangan cocok di kedua tabel, sedangkan LEFT JOIN menghasilkan seluruh baris dari tabel kiri terlepas apakah ada pasangannya di tabel kanan",
                    "LEFT JOIN menghapus baris duplikat otomatis",
                    "INNER JOIN hanya bisa memadankan kolom integer",
                    "LEFT JOIN menghasilkan data lebih sedikit dibanding INNER JOIN"
                ],
                "ans": 0,
                "exp": "LEFT JOIN mempertahankan semua data tabel kiri, dan memberi nilai NULL pada kolom tabel kanan jika tidak ditemukan kecocokan relasi."
            },
            {
                "q": "Apa keuntungan utama menggunakan pola desain MVC (Model-View-Controller) dalam rekayasa perangkat lunak backend?",
                "options": [
                    "Membuat kode tidak dapat didekompilasi",
                    "Memisahkan pemisahan tanggung jawab (Separation of Concerns) antara logika bisnis data (Model), antarmuka presentasi (View), dan kontrol alur routing (Controller)",
                    "Menghilangkan kebutuhan konfigurasi basis data",
                    "Menjadikan aplikasi otomatis berjalan di arsitektur microservices"
                ],
                "ans": 1,
                "exp": "MVC memisahkan logika aplikasi secara rapi sehingga pemeliharaan, pengujian, dan pengembangan fitur baru menjadi modular."
            },
            {
                "q": "Bagaimanakah cara kerja mekanisme connection pooling pada koneksi database backend?",
                "options": [
                    "Menyimpan query dalam format zip di memori",
                    "Memelihara sejumlah koneksi database yang sudah terbuka sebelumnya untuk digunakan kembali oleh berbagai request tanpa overhead membuka/menutup koneksi TCP berulang kali",
                    "Membuat replikasi database baru setiap menit",
                    "Menghubungkan database ke cloud storage secara otomatis"
                ],
                "ans": 1,
                "exp": "Connection pooling mendaur ulang koneksi database aktif sehingga menghemat latensi dan beban server akibat handshake koneksi baru yang berulang."
            },
            {
                "q": "Dalam keamanan web, serangan manakah yang mengeksploitasi kepercayaan situs web terhadap peramban pengguna yang telah login untuk mengeksekusi aksi yang tidak sah?",
                "options": [
                    "Cross-Site Scripting (XSS)",
                    "Cross-Site Request Forgery (CSRF)",
                    "SQL Injection",
                    "Man-in-the-Middle (MITM)"
                ],
                "ans": 1,
                "exp": "CSRF memaksa peramban pengguna mengirimkan perintah HTTP yang tidak diinginkan ke aplikasi web yang dipercaya saat sesi login sedang aktif."
            },
            {
                "q": "Jenis indeks database manakah yang paling umum digunakan pada kolom bertipe data berurutan (B-Tree Index)?",
                "options": [
                    "Hash Index",
                    "B-Tree Index",
                    "Spatial Index",
                    "Fulltext Index"
                ],
                "ans": 1,
                "exp": "B-Tree Index adalah struktur indeks default di MySQL InnoDB yang sangat efisien untuk pencarian exact match maupun range search (<, >, BETWEEN)."
            },
            {
                "q": "Dalam PHP, apa fungsi dari magic method `__construct()`?",
                "options": [
                    "Method yang dipanggil secara otomatis saat sebuah instance objek baru dari class tersebut dibuat",
                    "Method untuk menghapus objek dari memori",
                    "Method untuk mengubah objek menjadi string JSON",
                    "Method untuk menggandakan class"
                ],
                "ans": 0,
                "exp": "__construct() adalah constructor method yang dieksekusi saat pembuatan objek baru (new ClassName())."
            },
            {
                "q": "Apa kegunaan dari HTTP status code `204 No Content`?",
                "options": [
                    "Server gagal menemukan konten yang dicari",
                    "Permintaan berhasil diproses oleh server, tetapi sengaja tidak mengembalikan konten apapun dalam response body (misalnya setelah operasi DELETE sukses)",
                    "Koneksi internet klien terputus",
                    "Data di database telah terhapus otomatis oleh server"
                ],
                "ans": 1,
                "exp": "204 No Content menunjukkan request berhasil tetapi response body sengaja dikosongkan."
            },
            {
                "q": "Perintah CLI git manakah yang memadukan perubahan dari cabang lain ke dalam cabang yang sedang aktif?",
                "options": [
                    "git push",
                    "git merge",
                    "git branch -c",
                    "git fetch --all"
                ],
                "ans": 1,
                "exp": "git merge menggabungkan commit histories dari branch target ke branch yang saat ini aktif."
            },
            {
                "q": "Karakteristik database bertipe NoSQL Dokumen (seperti MongoDB) dibanding Relational SQL adalah:",
                "options": [
                    "Menyimpan data dalam struktur dokumen berformat fleksibel (BSON/JSON) tanpa memerlukan skema tabel statis yang kaku",
                    "Tidak mendukung pembacaan data secara paralel",
                    "Hanya dapat dijalankan pada sistem operasi Linux",
                    "Wajib menggunakan query bahasa SQL standar"
                ],
                "ans": 0,
                "exp": "NoSQL Document Store menyimpan record sebagai dokumen JSON/BSON fleksibel tanpa skema tabel yang baku."
            },
            {
                "q": "Bagaimanakah penanganan concurrency race condition yang efektif pada pengurangan stok barang di database backend?",
                "options": [
                    "Menggunakan locking transaksi (misal: SELECT ... FOR UPDATE) atau atomic update query (UPDATE produk SET stok = stok - 1 WHERE id = 1 AND stok >= 1)",
                    "Menjalankan query di sisi frontend browser",
                    "Menghapus indeks pada tabel produk",
                    "Menonaktifkan transaksi database"
                ],
                "ans": 0,
                "exp": "Atomic update query atau pessimistic locking (FOR UPDATE) mencegah race conditions saat banyak request masuk bersamaan."
            },
            {
                "q": "Dalam arsitektur microservices, pola komunikasi asinkron antar layanan sering memanfaatkan Message Broker seperti:",
                "options": [
                    "RabbitMQ / Apache Kafka",
                    "Apache Tomcat",
                    "SQLite",
                    "Postman"
                ],
                "ans": 0,
                "exp": "RabbitMQ dan Kafka adalah message broker terkemuka untuk asynchronous decoupled messaging antar microservices."
            },
            {
                "q": "Format kompresi response HTTP manakah yang paling banyak digunakan server untuk mempercepat transmisi data ke klien?",
                "options": [
                    "Gzip / Brotli",
                    "TAR.GZ",
                    "7z",
                    "RAR"
                ],
                "ans": 0,
                "exp": "Kompresi Gzip dan Brotli secara signifikan mengecilkan ukuran transfer HTTP payload sebelum dikirimkan ke client."
            },
            {
                "q": "Apa tujuan penggunaan variabel lingkungan (Environment Variables, misalnya file `.env`) dalam proyek backend?",
                "options": [
                    "Menyimpan konfigurasi sensitif (kredensial database, API keys, JWT secret) di luar basis kode agar tidak terekspos ke repositori git publik",
                    "Menambah kecepatan kompilasi PHP",
                    "Membuat server kebal terhadap serangan virus",
                    "Menyediakan tampilan antarmuka administrasi otomatis"
                ],
                "ans": 0,
                "exp": "File .env memisahkan credential sensitif dari source code, mendukung prinsip Twelve-Factor App."
            },
            {
                "q": "Apa masalah **N+1 Query** pada ORM (seperti Laravel Eloquent) saat menampilkan 50 artikel beserta nama penulisnya, dan bagaimana mengatasinya?",
                "options": [
                    "ORM menjalankan 1 query mengambil 50 artikel + 50 query terpisah mengambil tiap penulis (total 51 query); diatasi dengan **Eager Loading** (`Article::with('author')->get()`) menjadi hanya 2 query",
                    "Database otomatis menghapus 1 baris",
                    "Diperbaiki dengan menghapus Foreign Key",
                    "Terjadi karena CSS terlalu besar"
                ],
                "ans": 0,
                "exp": "Eager loading memangkas puluhan/ratusan round-trip ke database sekaligus mempercepat API secara drastis."
            },
            {
                "q": "Dalam merancang REST API yang **Idempotent**, artinya permintaan `PUT /api/orders/10` atau `DELETE /api/orders/10` jika terkirim 2 kali karena jaringan putus akan:",
                "options": [
                    "Membuat 2 order duplikat atau merusak data",
                    "Menghasilkan state akhir sumber daya yang sama di server seperti pemanggilan satu kali (berbeda dengan `POST` yang umumnya non-idempotent)",
                    "Selalu mengembalikan status 500 pada panggilan kedua",
                    "Mengubah password user"
                ],
                "ans": 1,
                "exp": "Untuk pembayaran atau pembuatan order sensitif (`POST`), gunakan *Idempotency-Key* header guna mencegah tagihan ganda."
            },
            {
                "q": "Apa fungsi **Rate Limiting** (misal maks 5 percobaan login per menit per IP) pada API autentikasi?",
                "options": [
                    "Mempercepat download file gambar",
                    "Melindungi endpoint dari serangan *Brute Force*, credential stuffing, dan penyalahgunaan trafik berlebihan (*DoS* tingkat aplikasi) dengan mengembalikan HTTP `429 Too Many Requests`",
                    "Menyimpan log error ke HTML",
                    "Mengurutkan data user berdasarkan waktu"
                ],
                "ans": 1,
                "exp": "Rate limiting wajib diterapkan di `/login`, `/otp`, dan endpoint publik mahal lainnya."
            },
            {
                "q": "Mengapa dalam transaksi keuangan atau pengurangan stok barang di database concurrent, kita perlu **Database Locking (`SELECT ... FOR UPDATE`)** atau update atomik (`WHERE stok >= qty`)?",
                "options": [
                    "Untuk mempercantik tampilan tabel",
                    "Mencegah *Race Condition* (dua pembeli bersamaan membeli sisa stok terakhir 1 barang sehingga stok menjadi minus -1)",
                    "Agar tabel bisa di-export ke PDF",
                    "Untuk mematikan index sementara"
                ],
                "ans": 1,
                "exp": "Tanpa locking atau atomic conditional update di dalam transaksi, dua request paralel bisa sama-sama membaca stok=1 lalu berhasil checkout."
            },
            {
                "q": "Kapan **Cursor-Based Pagination** lebih unggul dibanding **Offset Pagination (`LIMIT 20 OFFSET 100000`)** pada tabel log atau feed berjuta baris?",
                "options": [
                    "Saat data hanya 10 baris",
                    "Pada dataset jutaan baris yang terus bertambah: `OFFSET` makin lambat karena DB tetap harus memindai & membuang 100.000 baris awal, sedangkan cursor (`WHERE id < last_id LIMIT 20`) langsung melompat via index B-Tree `O(log n)`",
                    "Saat user ingin melompat langsung ke halaman 47",
                    "Cursor pagination tidak membutuhkan index"
                ],
                "ans": 1,
                "exp": "Cursor/Keyset pagination memberikan performa konstan cepat meskipun sudah men-scroll sangat dalam."
            },
            {
                "q": "Apa alasan utama memindahkan tugas berat seperti pengiriman 1.000 email, generate PDF besar, atau kompresi video ke **Message Queue / Background Worker** (misal Redis Queue / RabbitMQ)?",
                "options": [
                    "Agar user menunggu loading halaman 5 menit sampai timeout",
                    "Supaya HTTP request API merespons cepat dalam milidetik (`202 Accepted`), sementara tugas lambat diproses asinkron secara andal lengkap dengan mekanisme retry jika gagal",
                    "Karena PHP tidak bisa menulis file",
                    "Untuk menghapus database MySQL"
                ],
                "ans": 1,
                "exp": "Memisahkan jalur sinkron API dari pekerjaan asinkron menjaga kapasitas web server tetap lega."
            },
            {
                "q": "Bagaimana pola **Cache-Aside (Lazy Loading Cache)** menggunakan **Redis** bekerja saat melayani request profil/katalog populer?",
                "options": [
                    "Selalu menulis ke cache tanpa membaca DB",
                    "Aplikasi cek Redis dulu: jika Cache Hit langsung kembalikan; jika Cache Miss ambil dari DB, simpan hasilnya ke Redis dengan TTL kedaluwarsa, lalu kembalikan",
                    "Menghapus Redis setiap 1 detik",
                    "Menyimpan kode HTML di MySQL"
                ],
                "ans": 1,
                "exp": "Jangan lupa strategi *cache invalidation* saat data sumber diupdate agar tidak menyajikan data basi (*stale data*)."
            },
            {
                "q": "Di Nginx + PHP-FPM, jika backend PHP mengalami error fatal atau memakan waktu melebihi batas timeout worker, status HTTP apa yang sering dikembalikan Nginx ke klien?",
                "options": [
                    "200 OK",
                    "502 Bad Gateway atau 504 Gateway Timeout",
                    "301 Moved Permanently",
                    "401 Unauthorized"
                ],
                "ans": 1,
                "exp": "Memahami perbedaan 502 (PHP-FPM down/crash) vs 504 (upstream timeout kelamaan memproses) sangat krusial saat debugging produksi."
            },
            {
                "q": "Dalam desain keamanan backend, perbedaan **Authentication (AuthN)** dan **Authorization (AuthZ)** adalah:",
                "options": [
                    "AuthN memverifikasi identitas siapa pengguna (`401 Unauthorized` jika gagal); AuthZ mengecek hak akses/izin apa yang boleh dilakukan identitas tersebut (`403 Forbidden` jika ditolak)",
                    "AuthZ dilakukan sebelum login",
                    "Keduanya selalu mengembalikan status 404",
                    "AuthN hanya untuk admin"
                ],
                "ans": 0,
                "exp": "Contoh di sistem ini: Cek login adalah AuthN; cek apakah user memiliki role `admin`, `keuangan`, atau `partner` adalah AuthZ."
            },
            {
                "q": "Mengapa penggunaan **Composite Index (`INDEX(user_id, status, created_at)`)** mengikuti aturan *Leftmost Prefix*?",
                "options": [
                    "Urutan kolom dalam composite index menentukan query mana yang bisa memakainya secara optimal (query pada `user_id` atau `user_id + status` terpakai; query hanya `status` saja tanpa `user_id` umumnya tidak memanfaatkan B-Tree index tersebut optimal)",
                    "Index otomatis diurutkan ulang oleh PHP",
                    "Hanya kolom terakhir yang diindeks",
                    "Composite index tidak berguna di MySQL"
                ],
                "ans": 0,
                "exp": "Selalu letakkan kolom dengan selektivitas tinggi / paling sering muncul di `WHERE =` paling depan saat mendesain composite index."
            },
            {
                "q": "Apa praktik terbaik mengelola skema perubahan tabel database di tim developer (`CREATE/ALTER TABLE`)?",
                "options": [
                    "Mengubah tabel langsung di phpMyAdmin produksi tanpa catatan",
                    "Menggunakan **Database Migration** berversi (seperti Laravel Migrations, Flyway, atau Prisma Migrate) yang di-commit ke Git agar skema dev, staging, dan produksi selalu sinkron",
                    "Menghapus database setiap minggu",
                    "Menyalin file `.ibd` lewat WhatsApp"
                ],
                "ans": 1,
                "exp": "Migration + Seeder memastikan environment setiap engineer dan server produksi dapat dibangun ulang secara deterministik."
            },
            {
                "q": "Dalam arsitektur Webhook (misal menerima notifikasi pembayaran lunas dari Midtrans/Xendit), mengapa server WAJIB memverifikasi **Signature Key (HMAC/SHA512)** sebelum memperbarui status order?",
                "options": [
                    "Agar file gambar QRIS tampil",
                    "Mencegah pihak luar mengirim request POST palsu ke endpoint webhook untuk meluluskan invoice secara curang tanpa benar-benar membayar",
                    "Untuk mempercepat koneksi JSON",
                    "Agar database tidak perlu Primary Key"
                ],
                "ans": 1,
                "exp": "Verifikasi signature dengan secret server key menjamin webhook asli berasal dari payment gateway."
            },
            {
                "q": "Mengapa sebaiknya menyimpan **Structured Logging (JSON logs)** dengan *Correlation/Request ID* pada layanan backend produksi?",
                "options": [
                    "Agar file log lebih sulit dicari",
                    "Memudahkan pelacakan jejak satu permintaan error dari gateway hingga query database secara cepat lewat alat agregasi log (ELK/Loki) tanpa menebak-nebak",
                    "Agar bisa ditampilkan langsung ke browser pengguna",
                    "Menggantikan SSL certificate"
                ],
                "ans": 1,
                "exp": "Pastikan juga **PII/Secret** seperti password, OTP, dan token JWT tidak ikut tercetak mentah di file log!"
            },
            {
                "q": "Saat mendesain endpoint unggah file gambar/PDF dari user, langkah pengamanan wajib di server backend adalah:",
                "options": [
                    "Mengizinkan file `.php` diunggah ke folder `uploads/` yang bisa dieksekusi",
                    "Memvalidasi ukuran maksimal, memeriksa MIME type & magic bytes nyata (bukan hanya ekstensi nama file), mengganti nama file dengan UUID acak, dan menonaktifkan eksekusi skrip di direktori penyimpanan",
                    "Menyimpan nama file asli user persis dengan `../`",
                    "Menjalankan `eval()` pada isi file"
                ],
                "ans": 1,
                "exp": "Upload file tanpa sanitasi ekstensi/MIME dan pemblokiran eksekusi PHP di folder upload adalah jalur klasik RCE (*Remote Code Execution*)."
            },
            {
                "q": "Apa fungsi utama **Connection Pooling** pada aplikasi backend yang melayani ratusan permintaan database per detik?",
                "options": [
                    "Membuat tabel baru untuk tiap user",
                    "Menggunakan ulang koneksi database yang sudah terbuka sehingga menghindari overhead TCP handshake + autentikasi DB berulang pada setiap request",
                    "Menghapus query lambat otomatis",
                    "Menggabungkan MySQL dan CSS"
                ],
                "ans": 1,
                "exp": "Connection pool menjaga latensi tetap rendah dan mencegah server DB kehabisan slot koneksi (`Too many connections`)."
            }
        ],
        "exam_question_count": 25
    },
    "fullstack": {
        "title": "Jalur Fullstack Web Developer",
        "code": "FS",
        "type": "career",
        "price": 35000,
        "original_price": 99000,
        "duration_minutes": 30,
        "passing_score": 80,
        "competencies": "Fullstack Architecture, SPA & API Integration, Database Performance & Indexing, Web Security (OWASP Top 10), CI/CD & Cloud Deployment, Server Side & Client Side State Management",
        "questions": [
            {
                "q": "Dalam arsitektur Single Page Application (SPA) modern yang berkomunikasi dengan REST API, di manakah penyimpanan JWT access token yang paling aman dari ancaman XSS?",
                "options": [
                    "Di localStorage browser",
                    "Di sessionStorage browser",
                    "Di cookie dengan flag HttpOnly, Secure, dan SameSite=Strict",
                    "Di atribut data-* elemen HTML"
                ],
                "ans": 2,
                "exp": "Cookie HttpOnly tidak dapat diakses atau dicuri oleh skrip JavaScript di browser, sehingga aman dari pencurian token lewat serangan XSS."
            },
            {
                "q": "Perbedaan utama antara Server-Side Rendering (SSR) dan Client-Side Rendering (CSR) adalah:",
                "options": [
                    "SSR hanya bisa dijalankan di server Windows, CSR di Linux",
                    "Pada SSR, server menghasilkan HTML lengkap beserta konten data sebelum dikirim ke peramban (baik untuk SEO dan initial load), sedangkan CSR mengirim shell HTML minimal lalu peramban mengunduh JS untuk merender konten",
                    "CSR selalu lebih aman dibanding SSR",
                    "SSR tidak mendukung interaktivitas pengguna"
                ],
                "ans": 1,
                "exp": "SSR mengompilasi HTML siap tampil di server demi SEO dan kecepatan visual pertama, sedangkan CSR mengandalkan browser untuk merender DOM via JS."
            },
            {
                "q": "Kerentanan OWASP Top 10 manakah yang terjadi ketika aplikasi menerima data yang disediakan pengguna tanpa validasi memadai lalu mengeksekusinya sebagai bagian dari perintah sistem atau query database?",
                "options": [
                    "Injection (SQLi / Command Injection)",
                    "Cryptographic Failures",
                    "Security Misconfiguration",
                    "Software and Data Integrity Failures"
                ],
                "ans": 0,
                "exp": "Injection terjadi ketika input tidak terpercaya dikirimkan ke interpreter sebagai bagian dari perintah atau query."
            },
            {
                "q": "Fitur HTTP/2 manakah yang memungkinkan server mengirimkan sumber daya (seperti CSS dan JS) ke peramban sebelum peramban secara eksplisit memintanya?",
                "options": [
                    "Server Push",
                    "Multiplexing",
                    "Header Compression",
                    "Stream Prioritization"
                ],
                "ans": 0,
                "exp": "HTTP/2 Server Push mengizinkan server mengirimkan asset kritis ke cache browser sebelum diminta oleh dokumen HTML."
            },
            {
                "q": "Metode HTTP caching manakah yang menggunakan nilai hash representasi konten untuk memvalidasi apakah sumber daya di browser masih up-to-date?",
                "options": [
                    "ETag (Entity Tag)",
                    "Expires header",
                    "Cache-Control: public",
                    "Last-Modified saja"
                ],
                "ans": 0,
                "exp": "ETag adalah token identifier unik (biasanya checksum hash) yang digunakan untuk validasi cache kondisional (If-None-Match: 304 Not Modified)."
            },
            {
                "q": "Dalam konteks CI/CD (Continuous Integration / Continuous Deployment), apa tujuan tahap \"Integration\"?",
                "options": [
                    "Menagih pembayaran otomatis kepada klien",
                    "Menggabungkan perubahan kode dari berbagai developer ke repository pusat secara berkala yang diverifikasi oleh automated build dan unit/integration testing",
                    "Mengubah bahasa pemrograman secara otomatis",
                    "Menghapus cabang git yang tidak aktif"
                ],
                "ans": 1,
                "exp": "CI memastikan penggabungan kode secara teratur yang diverifikasi oleh uji otomatis agar bug terdeteksi sedini mungkin."
            },
            {
                "q": "Strategi caching di memory tingkat tinggi (in-memory caching) untuk mengurangi beban query database berulang biasanya menggunakan:",
                "options": [
                    "Redis atau Memcached",
                    "SQLite file memory",
                    "IndexedDB browser",
                    "Apache Lucene"
                ],
                "ans": 0,
                "exp": "Redis adalah in-memory key-value data store berkecepatan sub-milidetik yang sangat populer untuk caching server-side."
            },
            {
                "q": "Teknologi komunikasi full-duplex dua arah secara realtime persisten antara browser dan server tanpa overhead polling berulang adalah:",
                "options": [
                    "WebSockets",
                    "HTTP Long Polling",
                    "Server-Sent Events (SSE)",
                    "AJAX GET interval"
                ],
                "ans": 0,
                "exp": "WebSockets menyediakan saluran komunikasi dua arah (bidirectional) terus menerus melalui satu koneksi TCP tunggal."
            },
            {
                "q": "Apa keuntungan penerapan prinsip Micro-Frontend dalam skala aplikasi web besar?",
                "options": [
                    "Mengizinkan berbagai tim independen membangun, menguji, dan men-deploy modul UI frontend tersendiri menggunakan teknologi berbeda tanpa saling memblokir",
                    "Menghapus kode JavaScript dari aplikasi",
                    "Mempercepat instalasi Node.js",
                    "Membuat CSS dapat berjalan di server"
                ],
                "ans": 0,
                "exp": "Micro-Frontend memecah monolit frontend menjadi aplikasi-aplikasi mikro yang dikelola tim independen secara otonom."
            },
            {
                "q": "Bagaimanakah penanganan serangan Cross-Site Scripting (XSS) tipe Reflected atau Stored pada output web?",
                "options": [
                    "Melakukan context-aware output encoding (escaping) terhadap seluruh data tak terpercaya sebelum dirender ke HTML, serta menerapkan Content Security Policy (CSP)",
                    "Hanya menggunakan metode POST untuk semua link",
                    "Menonaktifkan cookie peramban",
                    "Menggunakan firewall hardware saja"
                ],
                "ans": 0,
                "exp": "Output encoding dan CSP (Content Security Policy) mencegah injeksi dan eksekusi skrip berbahaya di konteks peramban korban."
            },
            {
                "q": "Dalam protokol SSL/TLS HTTPS, apa peran dari Certificate Authority (CA) pihak ketiga yang terpercaya (misal Let's Encrypt)?",
                "options": [
                    "Memverifikasi kepemilikan domain dan menandatangani sertifikat digital publik untuk membuktikan keaslian identitas server ke browser",
                    "Menyimpan seluruh basis data pengguna secara terenkripsi",
                    "Mempercepat bandwidth jaringan internet pelanggan",
                    "Menghapus log akses web server"
                ],
                "ans": 0,
                "exp": "CA bertindak sebagai entitas tepercaya yang memvalidasi identitas pemilik website dan menerbitkan sertifikat digital terotentikasi."
            },
            {
                "q": "Dalam arsitektur basis data, apa yang dimaksud dengan teknik \"Database Sharding\"?",
                "options": [
                    "Pemisahan horizontal baris-baris data besar ke dalam beberapa mesin server database independen untuk mendistribusikan beban penyimpanan dan komputasi",
                    "Pembuatan backup data ke CD-ROM",
                    "Penggabungan dua database MySQL menjadi satu",
                    "Penghapusan indeks yang sudah usang"
                ],
                "ans": 0,
                "exp": "Sharding adalah partisi horizontal data ke beberapa instance server terpisah untuk mendukung horizontal scaling skala raksasa."
            },
            {
                "q": "Karakteristik dari GraphQL dibanding REST API adalah:",
                "options": [
                    "Klien dapat menentukan secara persis data spesifik apa saja yang dibutuhkannya dalam satu request query, mencegah over-fetching dan under-fetching",
                    "Hanya mendukung pertukaran data dalam format XML",
                    "Tidak menggunakan protokol HTTP",
                    "Tidak memerlukan validasi autentikasi"
                ],
                "ans": 0,
                "exp": "GraphQL memberikan kemampuan query deklaratif di mana client meminta data spesifik yang diperlukan tanpa data berlebih (over-fetching)."
            },
            {
                "q": "Alat orkestrasi kontainer open-source yang paling populer untuk mengotomatisasi deployment, scaling, dan manajemen aplikasi terkontainerisasi di cloud adalah:",
                "options": [
                    "Kubernetes (K8s)",
                    "Docker Swarm legacy",
                    "Vagrant",
                    "VirtualBox"
                ],
                "ans": 0,
                "exp": "Kubernetes adalah platform standar industri untuk orkestrasi dan skalabilitas kluster kontainer aplikasi modern."
            },
            {
                "q": "Dalam web performance optimization, apa arti metrik Core Web Vitals \"LCP\" (Largest Contentful Paint)?",
                "options": [
                    "Waktu yang dibutuhkan untuk merender elemen konten visual terbesar (misal banner gambar atau blok teks utama) yang terlihat di viewport pengguna",
                    "Total jumlah file gambar yang diunduh",
                    "Ukuran file CSS dalam kilobyte",
                    "Kecepatan koneksi internet server"
                ],
                "ans": 0,
                "exp": "LCP mengukur waktu render elemen visual utama terbesar di layar; skor baik adalah di bawah 2.5 detik."
            },
            {
                "q": "Apa keuntungan utama penggunaan Docker container dibanding Virtual Machine tradisional?",
                "options": [
                    "Kontainer berbagi kernel host OS yang sama dan lebih ringan (lightweight) dengan startup instan serta penggunaan memori yang jauh lebih efisien",
                    "Kontainer selalu memiliki ukuran 10x lebih besar dari VM",
                    "Kontainer tidak dapat dijalankan di cloud",
                    "Kontainer tidak mendukung jaringan TCP/IP"
                ],
                "ans": 0,
                "exp": "Container mengisolasi aplikasi di tingkat user-space menggunakan kernel host tanpa overhead emulasi hardware OS lengkap seperti VM."
            },
            {
                "q": "Pola arsitektur Event-Driven Architecture (EDA) sangat cocok diterapkan ketika:",
                "options": [
                    "Sistem membutuhkan kopling longgar (loose coupling) antar layanan dengan pemrosesan kejadian bisnis secara asynchronous realtime berkecepatan tinggi",
                    "Aplikasi hanya memiliki satu tabel database",
                    "Semua operasi harus dieksekusi secara synchronous blocking",
                    "Aplikasi tidak membutuhkan jaringan internet"
                ],
                "ans": 0,
                "exp": "EDA memungkinkan produser dan konsumen event beroperasi secara mandiri tanpa saling bergantung langsung (loosely coupled)."
            },
            {
                "q": "Header keamanan HTTP manakah yang menginstruksikan peramban agar hanya berkomunikasi dengan server melalui koneksi aman HTTPS?",
                "options": [
                    "Strict-Transport-Security (HSTS)",
                    "X-Content-Type-Options: nosniff",
                    "Content-Security-Policy",
                    "X-XSS-Protection"
                ],
                "ans": 0,
                "exp": "HSTS memaksa browser hanya menggunakan koneksi terenkripsi HTTPS untuk melindungi terhadap serangan SSL-stripping."
            },
            {
                "q": "Dalam perancangan REST API yang baik, kode status HTTP manakah yang paling tepat dikembalikan saat sumber daya berhasil dibuat (misalnya registrasi user baru)?",
                "options": [
                    "200 OK",
                    "201 Created",
                    "202 Accepted",
                    "204 No Content"
                ],
                "ans": 1,
                "exp": "201 Created mengindikasikan bahwa request telah berhasil dan menghasilkan satu atau lebih resource baru di server."
            },
            {
                "q": "Fungsi utama dari reverse proxy seperti Nginx dalam arsitektur produksi web skala besar adalah:",
                "options": [
                    "Bertindak sebagai pintu gerbang lalu lintas untuk load balancing, terminasi SSL/TLS, kompresi Gzip/Brotli, dan melayani file statis berkecepatan tinggi",
                    "Menggantikan kebutuhan sistem database",
                    "Menulis kode JavaScript otomatis",
                    "Mendeteksi pengguna tunanetra"
                ],
                "ans": 0,
                "exp": "Nginx sangat efisien sebagai reverse proxy penyeimbang beban (load balancer) dan melayani aset statis secara asynchronous event-driven."
            },
            {
                "q": "Metodologi Git branching manakah yang memisahkan branch `main` untuk produksi stabil, `develop` untuk integrasi fitur, dan branch `feature/*` untuk pengerjaan per-fitur?",
                "options": [
                    "Git Flow",
                    "Trunk-Based Development",
                    "GitHub Flow murni",
                    "Linear History Flow"
                ],
                "ans": 0,
                "exp": "Git Flow adalah model percabangan terstruktur dengan rilis terjadwal yang membagi lifecycle pengembangan ke berbagai branch khusus."
            },
            {
                "q": "Tujuan utama dari teknik \"Tree Shaking\" pada JavaScript bundler modern (seperti Vite atau Webpack) adalah:",
                "options": [
                    "Menghapus kode JavaScript yang tidak terpakai (dead code) dari hasil bundel akhir untuk memperkecil ukuran file unduhan aplikasi",
                    "Mengubah file JS menjadi bahasa Python",
                    "Mengacak variabel kode agar tidak bisa dibaca orang",
                    "Menyusun file CSS berdasarkan abjad"
                ],
                "ans": 0,
                "exp": "Tree shaking mengeliminasi kode tak terpakai (dead-code elimination) dengan memanfaatkan analisis statis ES6 module imports/exports."
            },
            {
                "q": "Dalam arsitektur basis data, apa perbedaan teknik Read Replica dibanding Multi-Master replication?",
                "options": [
                    "Read replica hanya melayani query pembacaan (SELECT) untuk meringankan beban master, sedangkan operasi penulisan data (INSERT/UPDATE/DELETE) tetap diarahkan ke database master utama",
                    "Read replica dapat menulis data lebih cepat dari master",
                    "Multi-master tidak dapat menggunakan transaksi ACID",
                    "Read replica mematikan master saat traffic tinggi"
                ],
                "ans": 0,
                "exp": "Read replica menduplikasi data dari primary server untuk menangani lonjakan query pembacaan baca (read-heavy workload)."
            },
            {
                "q": "Untuk mencegah serangan DoS (Denial of Service) dan penyalahgunaan endpoint API publik, mekanisme pembatasan frekuensi request yang umum diterapkan adalah:",
                "options": [
                    "Rate Limiting / Throttling",
                    "Data Sanitization",
                    "SQL Parameterization",
                    "Minification"
                ],
                "ans": 0,
                "exp": "Rate limiting membatasi jumlah request per IP/klien dalam rentang waktu tertentu (misal algoritma Token Bucket atau Leaky Bucket)."
            },
            {
                "q": "Sifat Stateless pada protokol REST API mewajibkan bahwa:",
                "options": [
                    "Setiap HTTP request dari klien harus memuat seluruh konteks dan informasi yang diperlukan oleh server untuk memprosesnya, tanpa server menyimpan status sesi klien di memori server antar request",
                    "Server tidak boleh menggunakan database",
                    "Klien tidak diperkenankan menggunakan cookie",
                    "API tidak boleh mengembalikan data JSON"
                ],
                "ans": 0,
                "exp": "Statelessness mewajibkan seluruh informasi autentikasi dan konteks dikirim lengkap pada setiap request terpisah."
            },
            {
                "q": "Ketika mengintegrasikan frontend (Next.js/Vue) dengan backend API, strategi penanganan **Environment Variables** yang aman adalah:",
                "options": [
                    "Menaruh `DB_PASSWORD` dan `SECRET_KEY` dengan prefix publik `NEXT_PUBLIC_` / `VITE_`",
                    "Hanya menaruh konfigurasi publik non-rahasia di variabel client bundle; seluruh API key rahasia, kredensial DB, dan secret JWT wajib hanya ada di sisi server",
                    "Menyimpan `.env` di folder `/public`",
                    "Mengirim isi `.env` ke Google Analytics"
                ],
                "ans": 1,
                "exp": "Apa pun yang dikirim ke bundle JavaScript browser dapat dibaca secara terbuka melalui DevTools oleh siapa saja."
            },
            {
                "q": "Bagaimana arsitektur **Single Sign-On (SSO) terpadu** antar subdomain (misal `skillance.cloud` dan `academy.skillance.cloud`) dapat berbagi sesi login dengan aman?",
                "options": [
                    "Mengirim password polos di query string URL setiap klik",
                    "Menggunakan shared session store/database + cookie domain induk (`.skillance.cloud` dengan `HttpOnly; Secure`), atau pertukaran token bertandatangan HMAC/JWT sekali pakai dengan masa berlaku sangat singkat saat jump antar-domain",
                    "Menyimpan ID user di tag HTML `<meta>`",
                    "Meminta user daftar dua akun berbeda"
                ],
                "ans": 1,
                "exp": "Skillance sendiri menerapkan auth terpadu lintas root & academy subdomain dengan verifikasi server-side."
            },
            {
                "q": "Untuk menghindari kondisi tidak konsisten antara tampilan UI dan database setelah pengguna mengklik tombol *Simpan*, alur fullstack yang paling solid adalah:",
                "options": [
                    "Mengubah UI jadi sukses walau server mengembalikan 500 error",
                    "Tampilkan loading state + cegah double-submit -> validasi di client & ulangi validasi ketat di server -> perbarui UI atau tampilkan pesan error spesifik sesuai respons JSON backend",
                    "Merefresh halaman paksa setiap 2 detik",
                    "Hanya validasi di JavaScript browser saja"
                ],
                "ans": 1,
                "exp": "Client validation untuk kenyamanan UX instan; Server validation adalah benteng keamanan yang mutlak."
            },
            {
                "q": "Dalam strategi deployment **Zero-Downtime** aplikasi web produksi di VPS Linux, mengapa teknik build-lalu-swap symlink (atau container rolling update) jauh lebih baik dibanding menimpa file lewat FTP satu per satu?",
                "options": [
                    "Karena FTP lebih modern",
                    "Menghindari kondisi pengguna mengakses kode setengah terunggah atau bundle JS/CSS versi lama bentrok dengan PHP/API versi baru saat rilis berlangsung",
                    "Agar server mati total 10 menit",
                    "Untuk menghapus database lama"
                ],
                "ans": 1,
                "exp": "Atomic release switching memastikan pengguna selalu mendapat versi aset & backend yang konsisten."
            },
            {
                "q": "Jika pengguna mengeluhkan halaman lambat saat membuka daftar 10.000 data siswa di dashboard admin fullstack, kombinasi optimasi paling efektif di seluruh stack adalah:",
                "options": [
                    "Memuat 10.000 baris ke browser lalu memfilternya dengan jQuery",
                    "Menambahkan Index pada kolom pencarian di DB + Server-side Pagination (`LIMIT/OFFSET` atau cursor) + Debounce pada input search frontend",
                    "Memperbesar ukuran font tabel",
                    "Mengubah MySQL menjadi file TXT"
                ],
                "ans": 1,
                "exp": "Perbaikan fullstack menyatukan efisiensi DB, payload JSON ramping, dan UI yang responsif."
            },
            {
                "q": "Apa manfaat utama menerapkan **End-to-End Contract (OpenAPI/Swagger atau TypeScript shared types)** di tim Fullstack?",
                "options": [
                    "Menambah panjang file konfigurasi tanpa guna",
                    "Frontend dan Backend menyepakati struktur request/response API sejak awal sehingga mengurangi bug mismatch tipe data atau nama field saat integrasi",
                    "Menghilangkan kebutuhan CSS",
                    "Menggantikan HTTPS"
                ],
                "ans": 1,
                "exp": "Kontrak API yang jelas mempercepat pengembangan paralel dan memudahkan pengujian otomatis."
            },
            {
                "q": "Mengapa validasi upload file dan ukuran batas harus dicek baik di **Frontend (`input accept`, `file.size`)**, **Web Server (`client_max_body_size` Nginx & `upload_max_filesize` PHP)**, maupun **Logika Backend**?",
                "options": [
                    "Cukup cek di frontend saja",
                    "Frontend memberi feedback cepat tanpa menunggu upload sia-sia, Nginx/PHP melindungi RAM & disk server sebelum skrip dibanjiri file raksasa, dan backend menjamin integritas isi file sesungguhnya",
                    "Hanya agar kode lebih panjang",
                    "Karena Nginx tidak mendukung file gambar"
                ],
                "ans": 1,
                "exp": "Defense-in-depth melindungi pengalaman pengguna sekaligus kestabilan server."
            },
            {
                "q": "Saat membangun fitur **Ekspor Sertifikat PDF HD / Cetak A4** di web responsif (seperti `verify.php`), mengapa kita perlu `@media print` / ukuran kanvas tetap vs skala responsif mobile?",
                "options": [
                    "Agar saat dibuka di HP kartu tidak memanjang aneh atau terpotong saat dicetak/diekspor, melainkan tetap menjaga proporsi lanskap A4 presisi sementara wrapper luar yang menyesuaikan tampilan layar HP",
                    "Supaya printer mencetak warna hitam putih saja",
                    "Agar halaman HP tidak bisa di-scroll",
                    "Karena PDF tidak mendukung huruf tebal"
                ],
                "ans": 0,
                "exp": "Pemisahan rasio dokumen kanvas tetap dan viewport scaling/wrapper menjaga dokumen resmi tetap presisi di semua perangkat."
            },
            {
                "q": "Apa langkah krusial saat men-setup **Nginx Reverse Proxy & Let's Encrypt SSL** untuk dua domain (`skillance.cloud` dan `academy.skillance.cloud`) di satu VPS?",
                "options": [
                    "Memakai port 80 HTTP saja tanpa HTTPS",
                    "Mengonfigurasi Virtual Host (`server_name`) terpisah per domain, mengarahkan root/PHP-FPM dengan izin file `www:www` yang tepat, memaksa redirect HTTP->HTTPS, dan menguji konfigurasi via `nginx -t` sebelum reload",
                    "Menaruh semua file kedua domain di `/tmp`",
                    "Mematikan firewall server"
                ],
                "ans": 1,
                "exp": "`nginx -t` mencegah salah konfigurasi menjatuhkan seluruh situs yang berjalan di VPS."
            },
            {
                "q": "Dalam debugging isu produksi di mana fitur berjalan baik di Laragon/localhost Windows namun gagal di VPS Linux Ubuntu, penyebab paling klasik adalah:",
                "options": [
                    "Kecepatan mouse berbeda",
                    "Perbedaan **Case-Sensitivity nama file/folder** (Linux membedakan `Config.php` vs `config.php`, Windows tidak), versi PHP/ekstensi berbeda, atau permission direktori upload",
                    "Warna monitor developer",
                    "Perbedaan ukuran keyboard"
                ],
                "ans": 1,
                "exp": "Selalu samakan kapitalisasi path file (`require_once`) dan cek log error PHP/Nginx saat deploy ke Linux."
            },
            {
                "q": "Bagaimana cara menghindari **Memory Leak & Stale Cache** pada aplikasi web dengan PWA Service Worker setelah melakukan rilis update fitur besar?",
                "options": [
                    "Memaksa pengguna menginstal ulang Windows",
                    "Menaikkan versi nama cache di `sw.js` (`CACHE_VERSION`), membersihkan cache versi lama di event `activate`, dan memakai strategi *Network-First* untuk halaman dinamis PHP",
                    "Menghapus `manifest.json`",
                    "Menonaktifkan tombol Refresh"
                ],
                "ans": 1,
                "exp": "Strategi caching yang salah pada halaman PHP dinamis dapat membuat user terjebak melihat UI lama meski server sudah diperbarui."
            },
            {
                "q": "Jika fitur baru memerlukan pengiriman kode verifikasi atau notifikasi WhatsApp/Email saat registrasi, pola desain UI + Backend yang tahan error adalah:",
                "options": [
                    "Menampilkan halaman putih blank jika gateway WA timeout",
                    "Memakai request asinkron ber-timeout pendek dengan pesan status jelas, tombol kirim ulang ber-cooldown timer (rate limit), dan fallback log/error yang ramah pengguna",
                    "Mengirim 50 OTP sekaligus tiap detik",
                    "Menyimpan kode OTP di URL browser"
                ],
                "ans": 1,
                "exp": "Cooldown timer + rate limit server melindungi kuota gateway OTP dari penyalahgunaan bot."
            },
            {
                "q": "Apa perbedaan mendasar peran **Admin**, **Keuangan/Finance**, dan **Partner Fakultas/UKM** dalam sistem RBAC (*Role-Based Access Control*) Skillance?",
                "options": [
                    "Semua role boleh menghapus seluruh pengguna dan menyetujui pembayaran",
                    "Pemisahan kewenangan (*Least Privilege*): Admin mengelola user/role & sistem menyeluruh, Keuangan memverifikasi transaksi/invoice/payroll, Partner memantau peserta & sertifikat kemitraannya saja",
                    "Hanya ada 1 akun bersama untuk seluruh kantor",
                    "Role hanya mengubah warna navbar tanpa proteksi di sisi PHP/API"
                ],
                "ans": 1,
                "exp": "RBAC WAJIB ditegakkan di setiap halaman dashboard dan endpoint API server-side, bukan sekadar menyembunyikan menu UI."
            },
            {
                "q": "Ketika sebuah fitur **eksperimental atau sementara dinonaktifkan** (seperti menonaktifkan menu Freelance untuk sementara), praktik arsitektur yang bersih adalah:",
                "options": [
                    "Menghapus permanen seluruh tabel database dan file lama tanpa backup",
                    "Menonaktifkan titik masuk menu/route dengan guard/feature-flag rapi sambil tetap memelihara modul atau menjaga konsistensi autentikasi agar mudah diaktifkan kembali bila diperlukan",
                    "Membiarkan link mengarah ke halaman 404 rusak",
                    "Mengganti semua link ke Google"
                ],
                "ans": 1,
                "exp": "Feature toggling / menu disabling terkendali menjaga UX bebas dead-link sekaligus mempertahankan investasi kode."
            },
            {
                "q": "Sebelum menyatakan fitur fullstack siap live ke pengguna nyata, *Checklist Pre-Release* minimal yang wajib lulus meliputi:",
                "options": [
                    "Cukup terlihat bagus di laptop developer",
                    "Lolos syntax/lint check (`php -l`), uji alur happy path & edge case error (input kosong, belum login, salah role), cek responsif mobile & desktop, cek tidak ada secret/file scratch ikut ter-commit, lalu verifikasi HTTP 200 di server live",
                    "Mengubah warna tombol jadi emas saja",
                    "Mematikan `error_reporting` lalu langsung push tanpa tes"
                ],
                "ans": 1,
                "exp": "Kombinasi disiplin lokal, kebersihan Git, dan smoke check pasca-deploy meminimalkan insiden produksi."
            }
        ],
        "exam_question_count": 25
    },
    "mobile": {
        "title": "Jalur Mobile Developer (Flutter & Dart Cross-Platform)",
        "code": "MOB",
        "type": "career",
        "price": 29000,
        "original_price": 79000,
        "duration_minutes": 30,
        "passing_score": 80,
        "competencies": "Dart 3.x OOP & Sound Null Safety, Flutter Widget Architecture (Stateless vs Stateful), State Management (Provider, Bloc, Riverpod), RESTful API Integration & JSON Serialization, Local Storage (Hive / SQLite), App Lifecycle & Native Permissions",
        "questions": [
            {
                "q": "Perbedaan fundamental antara `StatelessWidget` dan `StatefulWidget` dalam arsitektur Flutter adalah:",
                "options": [
                    "StatelessWidget hanya untuk teks, sedangkan StatefulWidget untuk gambar",
                    "StatelessWidget bersifat statis dan konfigurasinya tidak dapat berubah setelah dibangun, sedangkan StatefulWidget mempertahankan State internal dinamis yang dapat berubah sepanjang siklus hidup widget",
                    "StatefulWidget tidak dapat dirender di platform Android",
                    "StatelessWidget membutuhkan izin root perangkat"
                ],
                "ans": 1,
                "exp": "StatelessWidget adalah widget immutable tanpa mutable state, sedangkan StatefulWidget memiliki objek State terpisah yang dapat dimutasi."
            },
            {
                "q": "Metode manakah yang wajib dipanggil di dalam State sebuah StatefulWidget untuk memberitahu framework Flutter agar merender ulang (rebuild) antarmuka UI?",
                "options": [
                    "notifyListeners()",
                    "setState(() { ... })",
                    "rebuildUI()",
                    "updateState()"
                ],
                "ans": 1,
                "exp": "setState memberitahu framework Flutter bahwa kondisi internal widget telah berubah, memicu eksekusi ulang method build() untuk memperbarui tampilan layar."
            },
            {
                "q": "File konfigurasi manakah pada proyek Flutter yang digunakan untuk mengatur dependensi pustaka pihak ketiga, aset gambar, dan versi aplikasi?",
                "options": [
                    "config.xml",
                    "pubspec.yaml",
                    "flutter.json",
                    "build.gradle"
                ],
                "ans": 1,
                "exp": "pubspec.yaml adalah file manifest utama proyek Flutter dan Dart untuk mengelola packages, fonts, dan assets."
            },
            {
                "q": "Widget layout dasar manakah di Flutter yang menyusun elemen-elemen anaknya secara berurutan dari atas ke bawah (vertikal)?",
                "options": [
                    "Row",
                    "Column",
                    "Stack",
                    "Wrap"
                ],
                "ans": 1,
                "exp": "Column menyusun daftar widget anak di sepanjang sumbu vertikal, sedangkan Row menyusunnya secara horizontal."
            },
            {
                "q": "Widget standar Material Design apakah yang menyediakan kerangka visual dasar seperti AppBar, Drawer, FloatingActionButton, dan Body?",
                "options": [
                    "Container",
                    "Scaffold",
                    "Card",
                    "MaterialApp"
                ],
                "ans": 1,
                "exp": "Scaffold mengimplementasikan struktur layout visual Material Design dasar yang menyediakan slot AppBar, Body, BottomNavigationBar, dan FAB."
            },
            {
                "q": "Perintah manakah yang digunakan untuk berpindah ke rute halaman baru di Flutter dengan menumpuk halaman tersebut di atas navigation stack?",
                "options": [
                    "Navigator.push(context, MaterialPageRoute(builder: (context) => DetailPage()))",
                    "Navigator.go(context, DetailPage())",
                    "Route.open(DetailPage())",
                    "context.navigate(DetailPage())"
                ],
                "ans": 0,
                "exp": "Navigator.push menambahkan rute baru ke atas tumpukan navigasi yang dikelola oleh Navigator."
            },
            {
                "q": "Widget manakah yang paling direkomendasikan dan efisien untuk menampilkan daftar ribuan data secara dinamis tanpa membebani memori smartphone?",
                "options": [
                    "SingleChildScrollView + Column",
                    "ListView.builder",
                    "Table",
                    "Wrap.builder"
                ],
                "ans": 1,
                "exp": "ListView.builder membuat widget anak hanya saat item tersebut mendekati layar yang terlihat (lazy loading / on-demand recycling)."
            },
            {
                "q": "Widget manakah yang secara khusus dirancang untuk menangani pembangunan antarmuka berdasarkan status asinkron dari sebuah objek Future (seperti response HTTP REST API)?",
                "options": [
                    "StreamBuilder",
                    "FutureBuilder",
                    "AsyncView",
                    "PromiseBuilder"
                ],
                "ans": 1,
                "exp": "FutureBuilder mengamati proses objek Future dan membangun UI berdasarkan ConnectionState (waiting, done, atau error)."
            },
            {
                "q": "Dalam fitur Sound Null Safety bahasa Dart, simbol tanda tanya (?) setelah nama tipe data (misal: `String? name`) mengindikasikan bahwa:",
                "options": [
                    "Variabel tersebut bertipe boolean",
                    "Variabel tersebut dapat menerima nilai null (nullable)",
                    "Variabel tersebut bersifat konstan",
                    "Variabel tersebut belum dikompilasi"
                ],
                "ans": 1,
                "exp": "Tanda tanya (?) menandai tipe nullable yang mengizinkan variabel tersebut memiliki kemungkinan bernilai null secara eksplisit."
            },
            {
                "q": "Filosofi desain utama dalam pengembangan aplikasi dengan Flutter yang membedakannya dari framework lain adalah:",
                "options": [
                    "Everything is a Widget (Segala elemen antarmuka, layout, hingga padding adalah widget deklaratif)",
                    "Kompilasi kode hanya dilakukan via JavaScript Web View",
                    "Tidak memerlukan bahasa pemrograman khusus",
                    "Harus menulis dua basis kode terpisah untuk iOS dan Android"
                ],
                "ans": 0,
                "exp": "Flutter menerapkan prinsip \"Everything is a widget\", di mana struktur, gaya visual, animasi, dan perataan tersusun dari komposisi widget deklaratif."
            },
            {
                "q": "Dalam arsitektur state management BLoC (Business Logic Component), dua komponen utama yang saling berinteraksi dengan Bloc adalah:",
                "options": [
                    "Events (Input) dan States (Output)",
                    "Actions dan Reducers saja",
                    "Models dan Views",
                    "Listeners dan Notifiers"
                ],
                "ans": 0,
                "exp": "BLoC menerima Events dari UI sebagai masukan, memproses logika bisnis, dan memancarkan States sebagai keluaran reaktif."
            },
            {
                "q": "Widget manakah yang digunakan untuk menumpuk elemen-elemen anak di atas satu sama lain dalam lapisan sumbu z (overlap layout)?",
                "options": [
                    "Stack (bersama Positioned)",
                    "Layer",
                    "OverlayBox",
                    "Group"
                ],
                "ans": 0,
                "exp": "Stack menumpuk widget anaknya di lapisan z-axis dan mengizinkan pemosisian mutlak melalui Positioned widget."
            },
            {
                "q": "Manakah metode siklus hidup (lifecycle) pada State Flutter yang hanya dipanggil satu kali saat widget pertama kali dimasukkan ke dalam widget tree?",
                "options": [
                    "initState()",
                    "build()",
                    "didUpdateWidget()",
                    "dispose()"
                ],
                "ans": 0,
                "exp": "initState() dijalankan tepat satu kali pada saat inisialisasi awal objek State sebelum method build()."
            },
            {
                "q": "Pustaka basis data lokal NoSQL key-value yang sangat cepat dan ditulis murni dalam bahasa Dart adalah:",
                "options": [
                    "Hive",
                    "Room",
                    "CoreData",
                    "Realm C++"
                ],
                "ans": 0,
                "exp": "Hive adalah embedded key-value database murni Dart berkinerja sangat tinggi tanpa dependensi library native C++."
            },
            {
                "q": "Widget manakah yang digunakan untuk mendeteksi gestur interaksi pengguna (seperti tap, double-tap, long-press, atau drag) pada widget non-interaktif?",
                "options": [
                    "GestureDetector / InkWell",
                    "TouchListener",
                    "ClickBox",
                    "PointerEvent"
                ],
                "ans": 0,
                "exp": "GestureDetector mengenali aneka gestur pengguna, dan InkWell menambahkan efek visual ripple sentuhan Material Design."
            },
            {
                "q": "Di Dart, apa fungsi dari keyword `late` pada deklarasi variabel non-nullable?",
                "options": [
                    "Memberitahu compiler bahwa variabel tersebut akan diinisialisasi sebelum digunakan pada saat runtime, meskipun nilainya tidak diisi saat deklarasi awal",
                    "Menunda eksekusi aplikasi selama 5 detik",
                    "Menjadikan variabel tersebut bertipe dinamis",
                    "Mengubah variabel menjadi stream data"
                ],
                "ans": 0,
                "exp": "Keyword late menjamin lazy initialization pada variabel non-null sebelum dibaca pertama kali."
            },
            {
                "q": "Widget layout manakah yang memotong anak-anaknya agar memiliki sudut membulat atau bentuk kurva tertentu?",
                "options": [
                    "ClipRRect",
                    "RoundedBox",
                    "CornerCutter",
                    "BorderRadiusWidget"
                ],
                "ans": 0,
                "exp": "ClipRRect (Clip Rounded Rectangle) memotong widget anaknya dengan sudut kurva border radius tertentu."
            },
            {
                "q": "Bagaimanakah cara mengoptimalkan performa Flutter list agar widget item yang statis tidak di-rebuild berulang kali secara sia-sia?",
                "options": [
                    "Menggunakan keyword `const` pada widget constructor yang parameter nilainya bersifat konstan",
                    "Menghapus seluruh animasi aplikasi",
                    "Mengurangi resolusi layar ponsel",
                    "Menonaktifkan garbage collection"
                ],
                "ans": 0,
                "exp": "Menggunakan const constructor mencegah instansiasi dan rebuild ulang widget pohon yang identik."
            },
            {
                "q": "Dalam penanganan jaringan HTTP di Flutter/Dart, package resmi atau standar yang paling populer untuk melakukan request REST API adalah:",
                "options": [
                    "http / dio",
                    "axios",
                    "fetch-dart",
                    "requests"
                ],
                "ans": 0,
                "exp": "Package `http` dan `dio` adalah client HTTP paling andal untuk Flutter dengan fitur interceptor, file upload, dan timeout."
            },
            {
                "q": "Perintah CLI manakah yang digunakan untuk menganalisis kode Flutter dan memeriksa apakah ada potensi bug, warning, atau pelanggaran linter?",
                "options": [
                    "flutter analyze",
                    "flutter check",
                    "flutter doctor --code",
                    "dart verify"
                ],
                "ans": 0,
                "exp": "flutter analyze menjalankan Dart static analysis engine terhadap seluruh codebase proyek."
            },
            {
                "q": "Widget manakah yang digunakan untuk menyematkan animasi Loading indikator berputar khas Material Design?",
                "options": [
                    "CircularProgressIndicator",
                    "LinearProgressIndicator",
                    "LoadingSpinner",
                    "ActivityIndicatorIOS"
                ],
                "ans": 0,
                "exp": "CircularProgressIndicator adalah widget Material standar untuk indikator kemajuan proses melingkar."
            },
            {
                "q": "Dalam arsitektur Flutter, apa yang dimaksud dengan \"RenderTree\"?",
                "options": [
                    "Pohon objek visual (RenderObject) tingkat rendah yang menangani kalkulasi layout geometri, ukuran, dan lukisan (painting) langsung ke layar",
                    "Pohon widget deklaratif",
                    "Struktur data basis data lokal",
                    "Skema JSON dari server API"
                ],
                "ans": 0,
                "exp": "Flutter memiliki tiga pohon: WidgetTree (konfigurasi), ElementTree (lifecycle), dan RenderTree (tata letak geometris & rendering nyata)."
            },
            {
                "q": "Metode manakah pada objek State yang dipanggil saat widget akan dibersihkan dan dihapus secara permanen dari memori (misal untuk menutup controller/stream)?",
                "options": [
                    "dispose()",
                    "deactivate()",
                    "destroy()",
                    "unmount()"
                ],
                "ans": 0,
                "exp": "dispose() adalah callback pembersihan akhir untuk melepas controller teks, timer, atau stream listener agar tidak terjadi kebocoran memori (memory leak)."
            },
            {
                "q": "Untuk mengizinkan aplikasi Flutter mengakses kamera atau lokasi GPS pada platform Android, perizinan (permission) harus didaftarkan pada file:",
                "options": [
                    "AndroidManifest.xml",
                    "build.gradle",
                    "Info.plist saja",
                    "settings.gradle"
                ],
                "ans": 0,
                "exp": "Izin akses perangkat pada platform Android wajib didaftarkan di dalam file AndroidManifest.xml."
            },
            {
                "q": "Fitur Flutter manakah yang memungkinkan developer melihat perubahan kode UI di emulator/perangkat fisik dalam hitungan sub-detik tanpa kehilangan state aplikasi?",
                "options": [
                    "Stateful Hot Reload",
                    "Hot Restart",
                    "Full Recompile",
                    "Live Debugging"
                ],
                "ans": 0,
                "exp": "Stateful Hot Reload menyuntikkan kode Dart baru ke Dart VM yang sedang berjalan secara instan tanpa me-reset state aplikasi."
            },
            {
                "q": "Di arsitektur aplikasi Flutter modern (Clean Architecture), pembagian layer **Presentation - Domain - Data** bertujuan untuk:",
                "options": [
                    "Membuat jumlah folder sebanyak mungkin tanpa fungsi",
                    "Memisahkan kode UI Widget (Presentation), aturan bisnis murni/UseCase (Domain), dan sumber data API/SQLite lokal (Data) agar mudah diuji dan tidak terikat satu vendor backend",
                    "Menghapus `pubspec.yaml`",
                    "Memaksa aplikasi berjalan hanya di iOS"
                ],
                "ans": 1,
                "exp": "Pemisahan layer memampukan logika aplikasi diuji dengan Unit Test murni tanpa perlu menyalakan emulator HP."
            },
            {
                "q": "Perbedaan antara `SharedPreferences`, `FlutterSecureStorage`, dan `SQLite / Drift / Hive` pada penyimpanan lokal Flutter adalah:",
                "options": [
                    "`SharedPreferences` untuk preferensi ringan (tema/onboarding); `FlutterSecureStorage` (Keychain/Keystore terenkripsi) untuk token sensitif; `SQLite/Hive` untuk dataset terstruktur skala besar/offline-first",
                    "`SharedPreferences` mengenkripsi data dengan AES-256 otomatis di Android lama",
                    "`SQLite` hanya menyimpan 1 string boolean",
                    "Ketiganya tersimpan di cloud Google"
                ],
                "ans": 0,
                "exp": "Jangan pernah menyimpan refresh token atau PIN pengguna di `SharedPreferences` biasa; gunakan `FlutterSecureStorage`."
            },
            {
                "q": "Bagaimana konsep **Offline-First Architecture** bekerja di aplikasi mobile seperti aplikasi absensi lapangan atau POS?",
                "options": [
                    "Menampilkan layar 'Tidak Ada Internet' lalu menutup paksa aplikasi",
                    "Membaca & menulis transaksi lebih dulu ke database lokal (SQLite/Isar) sehingga UX tetap instan tanpa internet, lalu Background Sync menyelaraskannya ke REST API saat koneksi kembali tersedia",
                    "Menyimpan foto resolusi 4K ke RAM sementara",
                    "Mematikan Wi-Fi pengguna"
                ],
                "ans": 1,
                "exp": "Aplikasi lapangan di daerah dengan sinyal tidak stabil sangat bergantung pada pola offline-first dan antrean sinkronisasi."
            },
            {
                "q": "Di package HTTP `dio`, apa fungsi utama fitur **Interceptors**?",
                "options": [
                    "Mengganti nama file APK",
                    "Menyisipkan logika global pada setiap request/response HTTP — seperti otomatis menempelkan header `Authorization: Bearer token`, logging, dan melakukan *auto-refresh JWT token* jika server membalas `401 Unauthorized`",
                    "Menggambar widget tombol Material 3",
                    "Mengompres video kamera"
                ],
                "ans": 1,
                "exp": "Interceptor mencegah pengulangan penulisan header token di puluhan pemanggilan endpoint API."
            },
            {
                "q": "Mengapa melakukan parsing JSON berukuran sangat besar (misal 10 MB) di Flutter sebaiknya dijalankan menggunakan **`compute()` atau `Isolate.run()`**?",
                "options": [
                    "Karena Dart berjalan single-threaded pada Main UI Isolate; pekerjaan CPU berat di main thread akan membuat animasi layar patah-patah (*jank* / frame drop)",
                    "Karena `jsonDecode` tidak berjalan di Android tanpa Isolate",
                    "Untuk mempercepat koneksi 4G",
                    "Agar ukuran APK turun"
                ],
                "ans": 0,
                "exp": "Flutter menuntut waktu render <16ms per frame (60fps) atau <8ms (120fps); memindahkan kerja CPU berat ke Isolate menjaga UI mulus."
            },
            {
                "q": "Apa perbedaan pendekatan **BLoC (`flutter_bloc`)** dan **Riverpod** dalam pengelolaan state Flutter?",
                "options": [
                    "BLoC memodelkan state secara ketat berbasis aliran *Events -> Bloc -> States* (cocok untuk tim besar & audit log transisi); Riverpod menawarkan manajemen dependensi & state komposisional yang fleksibel, aman compile-time, dan minim boilerplate tanpa bergantung `BuildContext`",
                    "BLoC tidak mendukung async API",
                    "Riverpod hanya untuk web",
                    "Keduanya dilarang oleh Google"
                ],
                "ans": 0,
                "exp": "Keduanya merupakan standar industri terbaik di Flutter; pilih sesuai skala tim dan kompleksitas alur event."
            },
            {
                "q": "Pada routing modern Flutter menggunakan **GoRouter (`go_router`)**, keunggulan utamanya dibanding `Navigator.push` imperatif biasa adalah:",
                "options": [
                    "Mendukung URL deklaratif, **Deep Linking** (membuka layar detail produk langsung dari link WA/notifikasi), serta *Redirect Guard* otomatis bila user belum login",
                    "Tidak bisa kembali ke halaman sebelumnya",
                    "Hanya berjalan di emulator iOS",
                    "Mengubah Dart menjadi JavaScript"
                ],
                "ans": 0,
                "exp": "`go_router` menjadi solusi navigasi deklaratif resmi rekomendasi tim Flutter untuk mobile maupun web."
            },
            {
                "q": "Mengapa penggunaan paket `cached_network_image` sering dipilih menggantikan `Image.network` bawaan pada daftar katalog produk panjang?",
                "options": [
                    "Memberikan caching gambar ke penyimpanan lokal disk secara otomatis, placeholder skeleton saat loading, dan widget fallback rapi saat gambar gagal dimuat",
                    "Mengubah format PNG jadi HTML",
                    "Menghapus kebutuhan internet selamanya",
                    "Membuat gambar selalu berputar"
                ],
                "ans": 0,
                "exp": "Tanpa disk cache, menggulir ulang daftar panjang akan terus mengunduh gambar berulang dan memboroskan kuota pengguna."
            },
            {
                "q": "Jenis pengujian di ekosistem Flutter terbagi menjadi tiga piramida utama, yaitu:",
                "options": [
                    "Manual Test, Print Console, Screenshot Test",
                    "**Unit Test** (logika murni `test()`), **Widget Test** (`testWidgets()` menguji render & tap widget tanpa perangkat fisik), dan **Integration Test** (`integration_test` di perangkat/emulator nyata)",
                    "APK Test, IPA Test, Play Store Test",
                    "HTML Test, CSS Test, SQL Test"
                ],
                "ans": 1,
                "exp": "Widget Test Flutter sangat unik karena mampu memverifikasi interaksi UI layaknya user dalam milidetik di mesin CI/CD tanpa emulator berat."
            },
            {
                "q": "Dalam merilis aplikasi Android siap produksi di Play Store, mengapa file **Keystore (`.jks` / `key.properties`)** dan **SHA-1/SHA-256 fingerprint** harus dijaga sangat rahasia dan di-backup aman?",
                "options": [
                    "Jika file keystore hilang atau bocor, Anda tidak akan bisa mengunggah pembaruan versi berikutnya untuk aplikasi dengan package ID yang sama ke Google Play (kecuali lewat mekanisme reset key Play App Signing yang rumit)",
                    "Karena keystore hanya dipakai sekali lalu dibuang",
                    "Untuk mengubah warna tema Material 3",
                    "Agar iklan AdMob otomatis muncul"
                ],
                "ans": 0,
                "exp": "Selalu aktifkan Google Play App Signing dan simpan backup keystore di brankas terenkripsi (jangan pernah commit `.jks` ke repo Git publik!)."
            },
            {
                "q": "Saat membangun fitur **Push Notification (Firebase Cloud Messaging / FCM)** di Flutter, kondisi yang harus ditangani agar notifikasi konsisten saat aplikasi tertutup total, di background, maupun sedang terbuka (*foreground*) adalah:",
                "options": [
                    "Cukup menulis `print()` di `main()`",
                    "Menangani tiga state: `onMessage` (foreground, sering tampilkan lewat `flutter_local_notifications`), `onMessageOpenedApp` (klik notif saat background), dan `getInitialMessage()` + `@pragma('vm:entry-point')` background handler saat terminated",
                    "Memasang `Timer.periodic` tiap 1 detik",
                    "Mengirim SMS berbayar"
                ],
                "ans": 1,
                "exp": "Banyak pemula lupa bahwa pesan FCM saat aplikasi *foreground* tidak muncul otomatis di tray OS tanpa ditampilkan oleh `flutter_local_notifications`."
            },
            {
                "q": "Untuk menghindari error klasik Flutter **`Vertical viewport was given unbounded height`** saat menaruh `ListView` di dalam `Column`, solusi paling tepat adalah:",
                "options": [
                    "Menghapus seluruh `Column` dan menggantinya dengan `Text`",
                    "Membungkus `ListView` dengan `Expanded` / `SizedBox(height: ...)` agar mendapat batasan tinggi jelas, atau memakai `CustomScrollView` + `SliverList` bila ingin scroll menyatu",
                    "Menambahkan `padding: EdgeInsets.zero`",
                    "Mengubah `ListView` menjadi `Icon`"
                ],
                "ans": 1,
                "exp": "Dalam Flutter layout constraint, *Constraints go down, Sizes go up*: `Column` memberi tinggi tak terbatas ke anak kecuali dibatasi oleh `Expanded`."
            },
            {
                "q": "Apa fungsi **Flavor / Environment Configuration (`dev`, `staging`, `prod`)** pada proyek aplikasi mobile profesional?",
                "options": [
                    "Mengubah bahasa coding jadi C++",
                    "Memungkinkan aplikasi memakai `baseUrl` API, kunci Firebase, nama aplikasi, serta `applicationId` berbeda (sehingga versi Staging & Production bisa terpasang berdampingan di 1 HP tanpa saling menimpa)",
                    "Menambah tema animasi gelap",
                    "Menghapus aset gambar saat build"
                ],
                "ans": 1,
                "exp": "Flavor melindungi data produksi agar tim QA/developer tidak tidak sengaja memodifikasi database user asli saat testing."
            },
            {
                "q": "Mengapa di `AndroidManifest.xml` dan `Info.plist` iOS modern, izin sensitif seperti Kamera, Lokasi GPS, atau Galeri harus disertai deskripsi tujuan yang jelas (`NSCameraUsageDescription`) serta permintaan **Runtime Permission** tepat saat fitur digunakan?",
                "options": [
                    "Untuk memperbesar ukuran aplikasi",
                    "Apple App Store & Google Play akan menolak rilis (*App Review Rejection*) jika izin diminta tanpa alasan jelas atau diminta massal saat pertama buka aplikasi padahal fitur belum dipakai",
                    "Karena Dart tidak bisa membaca teks tanpa kamera",
                    "Agar baterai boros"
                ],
                "ans": 1,
                "exp": "Gunakan paket seperti `permission_handler` dan tampilkan penjelasan ramah sebelum memicu dialog izin sistem OS."
            },
            {
                "q": "Langkah efektif menggunakan **Flutter DevTools (Performance & Memory Profiler)** sebelum rilis produksi adalah:",
                "options": [
                    "Hanya membuka halaman awal selama 1 detik di mode Debug",
                    "Menguji aplikasi menggunakan **Profile Mode (`flutter run --profile`)** pada perangkat fisik nyata untuk memantau *shader compilation jank*, rebuild widget berlebihan, dan tren memori saat scroll panjang",
                    "Mengganti semua widget jadi gambar PNG statis",
                    "Menonaktifkan Garbage Collector"
                ],
                "ans": 1,
                "exp": "Mode Debug di Flutter jauh lebih lambat karena JIT dan assertion; evaluasi performa akurat hanya dilakukan di `--profile` atau `--release`."
            }
        ],
        "exam_question_count": 25
    }
}
JSON_EXAM_DATA
, true);
