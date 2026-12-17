<?php


require_once __DIR__ . '/midtrans-config.php';

function prosesPembayaran(PDO $pdo, string $orderId): array
{

    try {
        $info = \Midtrans\Transaction::status($orderId);
    } catch (Exception $e) {
        return ['ok' => false, 'status' => 'error', 'pesan' => 'Transaksi tidak ditemukan di Midtrans'];
    }

    $trx     = $info->transaction_status ?? '';
    $fraud   = $info->fraud_status ?? 'accept';
    $tipe    = mb_substr((string) ($info->payment_type ?? 'midtrans'), 0, 30);
    $nominal = (int) round((float) ($info->gross_amount ?? 0));

    if (($trx === 'capture' && $fraud === 'accept') || $trx === 'settlement') {
        $hasil = 'berhasil';
    } elseif (in_array($trx, ['deny', 'cancel', 'expire', 'failure'], true)) {
        $hasil = 'gagal';
    } else {
        $hasil = 'pending';
    }


    try {
        $pdo->beginTransaction();

        $st = $pdo->prepare(
            'SELECT p.payment_id, p.subscription_id, p.status, p.jumlah, s.user_id, pl.durasi_hari
               FROM payments p
               JOIN subscriptions s       ON s.subscription_id = p.subscription_id
               JOIN subscription_plans pl ON pl.plan_id = s.plan_id
              WHERE p.order_id = ?
                FOR UPDATE'
        );
        $st->execute([$orderId]);
        $p = $st->fetch();

        if (!$p) {
            $pdo->rollBack();
            return ['ok' => false, 'status' => 'error', 'pesan' => 'Order tidak dikenal'];
        }


        if ($p['status'] === 'berhasil') {
            $pdo->commit();
            return ['ok' => true, 'status' => 'berhasil'];
        }

        if ($hasil === 'berhasil') {

            if ($nominal !== (int) round((float) $p['jumlah'])) {
                $pdo->rollBack();
                return ['ok' => false, 'status' => 'error', 'pesan' => 'Nominal tidak cocok'];
            }


            $q = $pdo->prepare(
                "SELECT MAX(tanggal_berakhir) FROM subscriptions
                  WHERE user_id = ? AND status = 'aktif' AND tanggal_berakhir >= CURDATE()"
            );
            $q->execute([(int) $p['user_id']]);
            $akhirLama = $q->fetchColumn();

            $hariIni  = date('Y-m-d');
            $dasar    = $akhirLama ?: $hariIni;
            $berakhir = date('Y-m-d', strtotime($dasar . ' +' . (int) $p['durasi_hari'] . ' days'));

            $u1 = $pdo->prepare("UPDATE subscriptions SET status = 'aktif', tanggal_mulai = ?, tanggal_berakhir = ? WHERE subscription_id = ?");
            $u1->execute([$hariIni, $berakhir, (int) $p['subscription_id']]);

            $u2 = $pdo->prepare("UPDATE payments SET status = 'berhasil', metode = ?, tanggal_bayar = NOW() WHERE payment_id = ?");
            $u2->execute([$tipe, (int) $p['payment_id']]);

        } elseif ($hasil === 'gagal') {
            $u1 = $pdo->prepare("UPDATE payments SET status = 'gagal' WHERE payment_id = ?");
            $u1->execute([(int) $p['payment_id']]);
            $u2 = $pdo->prepare("UPDATE subscriptions SET status = 'batal' WHERE subscription_id = ?");
            $u2->execute([(int) $p['subscription_id']]);
        }


        $pdo->commit();
        return ['ok' => true, 'status' => $hasil];

    } catch (Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        return ['ok' => false, 'status' => 'error', 'pesan' => 'Gagal memperbarui database'];
    }
}