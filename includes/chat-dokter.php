<?php
if (!isset($pdo)) exit;

if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));


function wa_label_hari(int $t): string {
    $h = date('Y-m-d', $t);
    if ($h === date('Y-m-d')) return 'Hari ini';
    if ($h === date('Y-m-d', strtotime('-1 day'))) return 'Kemarin';
    return tgl_indo($h);
}

function wa_bentuk_pesan(array $r): array {
    $t = strtotime($r['created_at']);
    return [
        'id'   => (int)$r['message_id'],
        'dari' => $r['peran'] === 'dokter' ? 'dokter' : 'user',
        'isi'  => $r['isi'],
        'jam'  => date('H:i', $t),
        'tgl'  => date('Y-m-d', $t),
        'hari' => wa_label_hari($t),
    ];
}

function wa_waktu_kontak(?string $dt): string {
    if (!$dt) return '';
    $t = strtotime($dt);
    $h = date('Y-m-d', $t);
    if ($h === date('Y-m-d')) return date('H:i', $t);
    if ($h === date('Y-m-d', strtotime('-1 day'))) return 'Kemarin';
    return date('d/m/y', $t);
}

function wa_boleh(PDO $pdo, int $pid): bool {
    if ($pid <= 0) return false;
    $st = $pdo->prepare("SELECT 1 FROM users WHERE user_id = ? AND role = 'user'");
    $st->execute([$pid]);
    if (!$st->fetchColumn()) return false;
    $st = $pdo->prepare("SELECT 1 FROM chat_sessions WHERE user_id = ? LIMIT 1");
    $st->execute([$pid]);
    if ($st->fetchColumn()) return true;
    return (bool)premium_sampai($pdo, $pid);
}

function wa_nama(PDO $pdo, int $pid): string {
    $st = $pdo->prepare("SELECT nama FROM users WHERE user_id = ?");
    $st->execute([$pid]);
    return (string)$st->fetchColumn();
}

function wa_sesi_terakhir(PDO $pdo, int $pid): ?array {
    $st = $pdo->prepare("SELECT session_id, status FROM chat_sessions WHERE user_id = ? ORDER BY session_id DESC LIMIT 1");
    $st->execute([$pid]);
    return $st->fetch() ?: null;
}

function wa_kontak(PDO $pdo): array {
    return $pdo->query(
        "SELECT u.user_id, u.nama,
                lm.peran AS peran_terakhir, lm.isi AS terakhir, lm.created_at AS waktu,
                (SELECT COUNT(*) FROM chat_messages m JOIN chat_sessions s ON s.session_id = m.session_id
                  WHERE s.user_id = u.user_id AND m.peran <> 'dokter'
                    AND m.message_id > COALESCE((SELECT MAX(d.message_id) FROM chat_messages d
                                                  JOIN chat_sessions s2 ON s2.session_id = d.session_id
                                                  WHERE s2.user_id = u.user_id AND d.peran = 'dokter'), 0)) AS belum
         FROM users u
         LEFT JOIN chat_messages lm ON lm.message_id = (
              SELECT MAX(m2.message_id) FROM chat_messages m2
              JOIN chat_sessions s3 ON s3.session_id = m2.session_id WHERE s3.user_id = u.user_id)
         WHERE u.role = 'user'
           AND (lm.message_id IS NOT NULL OR EXISTS (
                SELECT 1 FROM subscriptions b
                WHERE b.user_id = u.user_id AND b.status = 'aktif' AND b.tanggal_berakhir >= CURDATE()))
         ORDER BY (lm.message_id IS NULL), lm.message_id DESC, u.nama"
    )->fetchAll();
}

function wa_html_kontak(array $rows, int $aktifId): string {
    if (!$rows) return '<p class="p-3 mb-0">Belum ada pelanggan premium.</p>';
    $out = '';
    foreach ($rows as $r) {
        $id    = (int)$r['user_id'];
        $aktif = $id === $aktifId;
        $cuplik = $r['terakhir'] === null
            ? 'Belum ada pesan'
            : ($r['peran_terakhir'] === 'dokter' ? 'Anda: ' : '') . mb_strimwidth(preg_replace('/\s+/u', ' ', (string)$r['terakhir']), 0, 45, '...');
        $belum = (int)$r['belum'];
        $out .= '<a class="wa-item' . ($aktif ? ' aktif' : '') . '" href="dokter.php?pasien=' . $id . '"'
              . ' data-id="' . $id . '" data-nama="' . e($r['nama']) . '" data-cari="' . e(mb_strtolower($r['nama'])) . '">'
              . '<span class="wa-avatar" aria-hidden="true">' . e(mb_strtoupper(mb_substr($r['nama'], 0, 1))) . '</span>'
              . '<span class="wa-info">'
              .   '<span class="wa-baris"><strong class="wa-nama">' . e($r['nama']) . '</strong><small class="wa-waktu">' . e(wa_waktu_kontak($r['waktu'])) . '</small></span>'
              .   '<span class="wa-baris"><span class="wa-cuplikan">' . e($cuplik) . '</span>'
              .   ($belum > 0 && !$aktif ? '<span class="wa-badge" title="Belum dibalas">' . $belum . '</span>' : '')
              .   '</span>'
              . '</span></a>';
    }
    return $out;
}

$aksi = $_GET['aksi'] ?? $_POST['aksi'] ?? '';
if ($aksi !== '') {
    $pid = (int)($_GET['pasien'] ?? $_POST['pasien'] ?? 0);

    if ($aksi === 'kontak') {
        session_write_close();
        json_out(['html' => wa_html_kontak(wa_kontak($pdo), $pid)]);
    }

    if ($aksi === 'pesan') {
        session_write_close();
        if (!wa_boleh($pdo, $pid)) json_out(['error' => 'Pelanggan tidak ditemukan.'], 404);
        $setelah = (int)($_GET['setelah'] ?? 0);
        if ($setelah > 0) {
            $q = $pdo->prepare("SELECT m.message_id, m.peran, m.isi, m.created_at
                                FROM chat_messages m JOIN chat_sessions s ON s.session_id = m.session_id
                                WHERE s.user_id = ? AND m.message_id > ? ORDER BY m.message_id ASC LIMIT 200");
            $q->execute([$pid, $setelah]);
        } else {
            $q = $pdo->prepare("SELECT * FROM (SELECT m.message_id, m.peran, m.isi, m.created_at
                                FROM chat_messages m JOIN chat_sessions s ON s.session_id = m.session_id
                                WHERE s.user_id = ? ORDER BY m.message_id DESC LIMIT 200) t ORDER BY message_id ASC");
            $q->execute([$pid]);
        }
        $sesi = wa_sesi_terakhir($pdo, $pid);
        json_out([
            'pesan'   => array_map('wa_bentuk_pesan', $q->fetchAll()),
            'selesai' => $sesi && $sesi['status'] === 'selesai',
        ]);
    }

    if ($aksi === 'kirim') {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_out(['error' => 'Metode tidak diizinkan.'], 405);
        if (!hash_equals($_SESSION['csrf'], (string)($_POST['csrf'] ?? ''))) json_out(['error' => 'Permintaan tidak valid. Muat ulang halaman.'], 403);
        session_write_close();

        $isi = trim((string)($_POST['isi'] ?? ''));
        if ($isi === '')            json_out(['error' => 'Pesan tidak boleh kosong.'], 422);
        if (mb_strlen($isi) > 1000) json_out(['error' => 'Pesan terlalu panjang (maksimal 1000 karakter).'], 422);
        if (!wa_boleh($pdo, $pid))  json_out(['error' => 'Pelanggan tidak ditemukan.'], 404);

        $sesi = wa_sesi_terakhir($pdo, $pid);
        if ($sesi && $sesi['status'] === 'selesai') json_out(['error' => 'Percakapan ini sudah selesai.'], 409);

        $pdo->beginTransaction();
        try {
            if ($sesi) {
                $sid = (int)$sesi['session_id'];
            } else {
                $pdo->prepare("INSERT INTO chat_sessions (user_id, status) VALUES (?, 'dijawab')")->execute([$pid]);
                $sid = (int)$pdo->lastInsertId();
            }
            $pdo->prepare("INSERT INTO chat_messages (session_id, peran, isi) VALUES (?, 'dokter', ?)")->execute([$sid, $isi]);
            $mid = (int)$pdo->lastInsertId();
            $pdo->prepare("UPDATE chat_sessions SET status = 'dijawab' WHERE session_id = ?")->execute([$sid]);
            $pdo->commit();
        } catch (Throwable $ex) {
            $pdo->rollBack();
            json_out(['error' => 'Pesan gagal disimpan.'], 500);
        }
        $q = $pdo->prepare("SELECT message_id, peran, isi, created_at FROM chat_messages WHERE message_id = ?");
        $q->execute([$mid]);
        json_out(['pesan' => wa_bentuk_pesan($q->fetch())]);
    }

    json_out(['error' => 'Aksi tidak dikenal.'], 400);
}
