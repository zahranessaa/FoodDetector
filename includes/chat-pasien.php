<?php
if (!isset($pdo)) exit;

if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));

function chat_label_hari(int $t): string {
    $h = date('Y-m-d', $t);
    if ($h === date('Y-m-d')) return 'Hari ini';
    if ($h === date('Y-m-d', strtotime('-1 day'))) return 'Kemarin';
    return tgl_indo($h);
}
function chat_bentuk(array $r): array {
    $t = strtotime($r['created_at']);
    return [
        'id'   => (int)$r['message_id'],
        'dari' => $r['peran'] === 'dokter' ? 'dokter' : 'user',
        'isi'  => $r['isi'],
        'jam'  => date('H:i', $t),
        'tgl'  => date('Y-m-d', $t),
        'hari' => chat_label_hari($t),
    ];
}

$aksiChat = $_GET['chat'] ?? $_POST['chat'] ?? '';
if ($aksiChat !== '') {
    $uid = (int)user_id();

    if ($aksiChat === 'ambil') {
        session_write_close();
        $setelah = (int)($_GET['setelah'] ?? 0);
        if ($setelah > 0) {
            $q = $pdo->prepare("SELECT m.message_id, m.peran, m.isi, m.created_at
                                FROM chat_messages m JOIN chat_sessions s ON s.session_id = m.session_id
                                WHERE s.user_id = ? AND m.message_id > ? ORDER BY m.message_id ASC LIMIT 200");
            $q->execute([$uid, $setelah]);
        } else {
            $q = $pdo->prepare("SELECT * FROM (SELECT m.message_id, m.peran, m.isi, m.created_at
                                FROM chat_messages m JOIN chat_sessions s ON s.session_id = m.session_id
                                WHERE s.user_id = ? ORDER BY m.message_id DESC LIMIT 200) t ORDER BY message_id ASC");
            $q->execute([$uid]);
        }
        json_out(['pesan' => array_map('chat_bentuk', $q->fetchAll())]);
    }

    if ($aksiChat === 'kirim') {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_out(['error' => 'Metode tidak diizinkan.'], 405);
        if (!hash_equals($_SESSION['csrf'], (string)($_POST['csrf'] ?? ''))) json_out(['error' => 'Permintaan tidak valid. Muat ulang halaman.'], 403);
        session_write_close();

        $isi = trim((string)($_POST['isi'] ?? ''));
        if ($isi === '')            json_out(['error' => 'Pesan tidak boleh kosong.'], 422);
        if (mb_strlen($isi) > 1000) json_out(['error' => 'Pesan terlalu panjang (maksimal 1000 karakter).'], 422);

        // Pakai sesi terbaru; kalau belum ada atau sudah 'selesai', buka sesi baru.
        $st = $pdo->prepare("SELECT session_id, status FROM chat_sessions WHERE user_id = ? ORDER BY session_id DESC LIMIT 1");
        $st->execute([$uid]);
        $sesi = $st->fetch();

        $pdo->beginTransaction();
        try {
            if ($sesi && $sesi['status'] !== 'selesai') {
                $sid = (int)$sesi['session_id'];
            } else {
                $judul = mb_substr(preg_replace('/\s+/u', ' ', $isi), 0, 100);
                $pdo->prepare("INSERT INTO chat_sessions (user_id, judul, status) VALUES (?, ?, 'menunggu')")->execute([$uid, $judul]);
                $sid = (int)$pdo->lastInsertId();
            }
            $pdo->prepare("INSERT INTO chat_messages (session_id, peran, isi) VALUES (?, 'user', ?)")->execute([$sid, $isi]);
            $mid = (int)$pdo->lastInsertId();
            $pdo->prepare("UPDATE chat_sessions SET status = 'menunggu' WHERE session_id = ?")->execute([$sid]);
            $pdo->commit();
        } catch (Throwable $ex) {
            $pdo->rollBack();
            json_out(['error' => 'Pesan gagal disimpan.'], 500);
        }
        $q = $pdo->prepare("SELECT message_id, peran, isi, created_at FROM chat_messages WHERE message_id = ?");
        $q->execute([$mid]);
        json_out(['pesan' => chat_bentuk($q->fetch())]);
    }

    json_out(['error' => 'Aksi tidak dikenal.'], 400);
}
