<?php
/**
 * Skillance Academy Per-Topic Discussion & Q&A Forum API
 * Menyediakan endpoint baca pertanyaan/balasan, buat pertanyaan, tambah balasan, dan upvote membantu.
 */
session_start();
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/config.php';

if (!$conn || !($conn instanceof mysqli) || $conn->connect_error) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Koneksi database tidak tersedia.']);
    exit();
}

// Auto-create forum tables (idempotent)
$conn->query("
    CREATE TABLE IF NOT EXISTS academy_topic_questions (
        id BIGINT AUTO_INCREMENT PRIMARY KEY,
        course_key VARCHAR(40) NOT NULL,
        topic_key VARCHAR(80) NOT NULL,
        user_id BIGINT NULL,
        author_name VARCHAR(120) NOT NULL,
        author_role VARCHAR(40) NOT NULL DEFAULT 'siswa',
        title VARCHAR(200) NOT NULL,
        body TEXT NOT NULL,
        code_snippet TEXT NULL,
        upvotes INT NOT NULL DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_course_topic (course_key, topic_key),
        INDEX idx_upvotes (upvotes)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
");

$conn->query("
    CREATE TABLE IF NOT EXISTS academy_topic_replies (
        id BIGINT AUTO_INCREMENT PRIMARY KEY,
        question_id BIGINT NOT NULL,
        user_id BIGINT NULL,
        author_name VARCHAR(120) NOT NULL,
        author_role VARCHAR(40) NOT NULL DEFAULT 'siswa',
        body TEXT NOT NULL,
        code_snippet TEXT NULL,
        is_accepted TINYINT(1) NOT NULL DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_question (question_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
");

$conn->query("
    CREATE TABLE IF NOT EXISTS academy_topic_votes (
        id BIGINT AUTO_INCREMENT PRIMARY KEY,
        question_id BIGINT NOT NULL,
        voter_key VARCHAR(80) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY uq_vote (question_id, voter_key)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
");

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$userId = !empty($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;
$userName = trim($_SESSION['user_name'] ?? '');
$userRole = trim($_SESSION['user_role'] ?? 'siswa');
$voterKey = $userId ? ('u_' . $userId) : ('s_' . session_id());

if ($method === 'GET') {
    $course = trim($_GET['course'] ?? '');
    $topic = trim($_GET['topic'] ?? '');
    $sort = ($_GET['sort'] ?? 'recent') === 'top' ? 'upvotes DESC, id DESC' : 'id DESC';

    if ($course === '' || $topic === '') {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Parameter course dan topic wajib diisi.']);
        exit();
    }

    $stmt = $conn->prepare("
        SELECT id, course_key, topic_key, author_name, author_role, title, body, code_snippet, upvotes, created_at
        FROM academy_topic_questions
        WHERE course_key = ? AND topic_key = ?
        ORDER BY $sort
        LIMIT 30
    ");
    $stmt->bind_param('ss', $course, $topic);
    $stmt->execute();
    $res = $stmt->get_result();

    $questions = [];
    $qIds = [];
    while ($row = $res->fetch_assoc()) {
        $row['id'] = (int)$row['id'];
        $row['upvotes'] = (int)$row['upvotes'];
        $row['replies'] = [];
        $row['voted'] = false;
        $questions[$row['id']] = $row;
        $qIds[] = $row['id'];
    }
    $stmt->close();

    if (!empty($qIds)) {
        $inClause = implode(',', array_map('intval', $qIds));

        $rRes = $conn->query("
            SELECT id, question_id, author_name, author_role, body, code_snippet, is_accepted, created_at
            FROM academy_topic_replies
            WHERE question_id IN ($inClause)
            ORDER BY is_accepted DESC, id ASC
        ");
        if ($rRes) {
            while ($r = $rRes->fetch_assoc()) {
                $qId = (int)$r['question_id'];
                if (isset($questions[$qId])) {
                    $r['id'] = (int)$r['id'];
                    $r['is_accepted'] = (int)$r['is_accepted'];
                    $questions[$qId]['replies'][] = $r;
                }
            }
        }

        $vStmt = $conn->prepare("SELECT question_id FROM academy_topic_votes WHERE voter_key = ? AND question_id IN ($inClause)");
        if ($vStmt) {
            $vStmt->bind_param('s', $voterKey);
            $vStmt->execute();
            $vRes = $vStmt->get_result();
            while ($vr = $vRes->fetch_assoc()) {
                $qid = (int)$vr['question_id'];
                if (isset($questions[$qid])) {
                    $questions[$qid]['voted'] = true;
                }
            }
            $vStmt->close();
        }
    }

    echo json_encode([
        'status' => 'success',
        'logged_in' => (bool)$userId,
        'questions' => array_values($questions),
    ]);
    exit();
}

if ($method === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    if (!is_array($input)) {
        $input = $_POST;
    }

    $action = trim($input['action'] ?? '');

    if ($action === 'create_question') {
        if (!$userId) {
            http_response_code(401);
            echo json_encode(['status' => 'error', 'message' => 'Silakan login terlebih dahulu untuk mengajukan pertanyaan.']);
            exit();
        }
        $course = trim($input['course'] ?? '');
        $topic = trim($input['topic'] ?? '');
        $title = trim($input['title'] ?? '');
        $body = trim($input['body'] ?? '');
        $codeSnippet = trim($input['code_snippet'] ?? '');

        if ($course === '' || $topic === '' || mb_strlen($title) < 5 || mb_strlen($body) < 8) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'Judul (min 5 huruf) dan detail pertanyaan (min 8 huruf) wajib diisi.']);
            exit();
        }

        $title = mb_substr($title, 0, 190);
        $author = $userName ?: 'Peserta Skillance';
        $roleLabel = $userRole ?: 'siswa';

        $stmt = $conn->prepare("
            INSERT INTO academy_topic_questions (course_key, topic_key, user_id, author_name, author_role, title, body, code_snippet)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->bind_param('ssisssss', $course, $topic, $userId, $author, $roleLabel, $title, $body, $codeSnippet);
        $ok = $stmt->execute();
        $newId = $stmt->insert_id;
        $stmt->close();

        if (!$ok) {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Gagal menyimpan pertanyaan ke database.']);
            exit();
        }

        echo json_encode(['status' => 'success', 'question_id' => (int)$newId]);
        exit();
    }

    if ($action === 'create_reply') {
        if (!$userId) {
            http_response_code(401);
            echo json_encode(['status' => 'error', 'message' => 'Silakan login terlebih dahulu untuk membalas diskusi.']);
            exit();
        }
        $questionId = (int)($input['question_id'] ?? 0);
        $body = trim($input['body'] ?? '');
        $codeSnippet = trim($input['code_snippet'] ?? '');

        if ($questionId <= 0 || mb_strlen($body) < 3) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'Isi balasan wajib diisi minimal 3 karakter.']);
            exit();
        }

        $author = $userName ?: 'Peserta Skillance';
        $roleLabel = $userRole ?: 'siswa';
        $isAccepted = in_array($roleLabel, ['admin', 'partner'], true) ? 1 : 0;

        $stmt = $conn->prepare("
            INSERT INTO academy_topic_replies (question_id, user_id, author_name, author_role, body, code_snippet, is_accepted)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->bind_param('iissssi', $questionId, $userId, $author, $roleLabel, $body, $codeSnippet, $isAccepted);
        $ok = $stmt->execute();
        $stmt->close();

        echo json_encode(['status' => $ok ? 'success' : 'error']);
        exit();
    }

    if ($action === 'toggle_upvote') {
        $questionId = (int)($input['question_id'] ?? 0);
        if ($questionId <= 0) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'ID pertanyaan tidak valid.']);
            exit();
        }

        $chk = $conn->prepare("SELECT id FROM academy_topic_votes WHERE question_id = ? AND voter_key = ? LIMIT 1");
        $chk->bind_param('is', $questionId, $voterKey);
        $chk->execute();
        $exists = $chk->get_result()->num_rows > 0;
        $chk->close();

        if ($exists) {
            $del = $conn->prepare("DELETE FROM academy_topic_votes WHERE question_id = ? AND voter_key = ?");
            $del->bind_param('is', $questionId, $voterKey);
            $del->execute();
            $del->close();
            $conn->query("UPDATE academy_topic_questions SET upvotes = GREATEST(0, upvotes - 1) WHERE id = $questionId");
            $voted = false;
        } else {
            $ins = $conn->prepare("INSERT IGNORE INTO academy_topic_votes (question_id, voter_key) VALUES (?, ?)");
            $ins->bind_param('is', $questionId, $voterKey);
            $ins->execute();
            $ins->close();
            $conn->query("UPDATE academy_topic_questions SET upvotes = upvotes + 1 WHERE id = $questionId");
            $voted = true;
        }

        $cntRes = $conn->query("SELECT upvotes FROM academy_topic_questions WHERE id = $questionId LIMIT 1");
        $cnt = $cntRes ? (int)($cntRes->fetch_assoc()['upvotes'] ?? 0) : 0;

        echo json_encode(['status' => 'success', 'voted' => $voted, 'upvotes' => $cnt]);
        exit();
    }

    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Aksi tidak dikenali.']);
    exit();
}
