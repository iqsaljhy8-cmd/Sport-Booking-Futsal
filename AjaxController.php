<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../model/NotifikasiModel.php';
$action = isset($_GET['action']) ? $_GET['action'] : '';

$notifModel = new NotifikasiModel($conn);

// =====================
// AUTO CANCEL
// =====================
if ($action === 'auto_cancel') {
    header('Content-Type: application/json');

    $now   = new DateTime('now');
    $hasil = ['cancelled' => [], 'warning' => []];

    // ── 1. AUTO-CANCEL: booking Dikonfirmasi yang sudah 30+ menit melewati jam mulai
    $sql_cancel = "SELECT b.id, b.user_id, b.tanggal_booking, b.jam_mulai, 
                          u.nama AS nama_user, l.nama_lapangan
                   FROM bookings b
                   JOIN users u ON b.user_id = u.id
                   JOIN lapangan l ON b.lapangan_id = l.id
                   WHERE b.status = 'Dikonfirmasi'";

    $res = $conn->query($sql_cancel);
    if (!$res) {
        echo json_encode(['error' => $conn->error]);
        exit;
    }

    while ($row = $res->fetch_assoc()) {
        $waktu_mulai  = new DateTime($row['tanggal_booking'] . ' ' . $row['jam_mulai']);
        $batas_cancel = clone $waktu_mulai;
        $batas_cancel->modify('+1 minutes');

        if ($now >= $batas_cancel) {
            $id       = intval($row['id']);
            $uid      = intval($row['user_id']);
            $nama     = $conn->real_escape_string($row['nama_user']);
            $lapangan = $conn->real_escape_string($row['nama_lapangan']);
            $jam      = date('H:i', strtotime($row['jam_mulai']));

            $conn->query("UPDATE bookings SET status='Dibatalkan Otomatis', checkin_reminder_sent=1 WHERE id=$id");

            $pesan_user = "⚠️ Anda sudah melewatkan 30 menit waktu bermain Anda di {$lapangan} (jam {$jam}). Jadwal Anda dibatalkan otomatis.";
            $notifModel->kirimKeUser($uid, $pesan_user, 'auto_cancel');

            $pesan_admin = "🚨 {$nama} sudah melewati 30 menit waktu bermainnya di {$lapangan} (jam {$jam}). Booking #BK-{$id} dibatalkan otomatis — jadwal kembali tersedia.";
            $notifModel->kirimKeAdmin($pesan_admin, 'auto_cancel');

            $hasil['cancelled'][] = [
                'booking_id'  => $id,
                'user_id'     => $uid,
                'nama_user'   => $row['nama_user'],
                'lapangan'    => $row['nama_lapangan'],
                'jam'         => $jam,
            ];
        }
    }

    // ── 2. REMINDER 5 MENIT
    $sql_warn = "SELECT b.id, b.user_id, b.tanggal_booking, b.jam_mulai,
                        u.nama AS nama_user, l.nama_lapangan
                 FROM bookings b
                 JOIN users u ON b.user_id = u.id
                 JOIN lapangan l ON b.lapangan_id = l.id
                 WHERE b.status = 'Dikonfirmasi'
                 AND b.checkin_reminder_sent = 0";

    $res2 = $conn->query($sql_warn);
    while ($row = $res2->fetch_assoc()) {
        $waktu_mulai     = new DateTime($row['tanggal_booking'] . ' ' . $row['jam_mulai']);
        $lima_menit_lagi = clone $waktu_mulai;
        $lima_menit_lagi->modify('-5 minutes');

        if ($now >= $lima_menit_lagi && $now < $waktu_mulai) {
            $id       = intval($row['id']);
            $uid      = intval($row['user_id']);
            $lapangan = $conn->real_escape_string($row['nama_lapangan']);
            $jam      = date('H:i', strtotime($row['jam_mulai']));

            $conn->query("UPDATE bookings SET checkin_reminder_sent=1 WHERE id=$id");

            $pesan_warn = "⏰ 5 menit lagi waktu bermain Anda akan dimulai di {$lapangan} jam {$jam}! Segera menuju ke lapangan.";
            $notifModel->kirimKeUser($uid, $pesan_warn, 'reminder');

            $hasil['warning'][] = [
                'booking_id' => $id,
                'user_id'    => $uid,
                'lapangan'   => $row['nama_lapangan'],
                'jam'        => $jam,
            ];
        }
    }

    echo json_encode($hasil);
}

// =====================
// NOTIF ADMIN
// =====================
elseif ($action === 'notif_admin') {
    if (isset($_SESSION['admin_id'])) {
        $q = $notifModel->getUnreadAdmin();
        if ($q->num_rows > 0) {
            $data = $q->fetch_assoc();
            $notifModel->markRead($data['id']);
            echo json_encode([
                'count' => 1,
                'pesan' => $data['pesan'],
                'type'  => isset($data['type']) ? $data['type'] : 'info'
            ]);
        } else {
            echo json_encode(['count' => 0]);
        }
    }
}

// =====================
// NOTIF USER
// =====================
elseif ($action === 'notif_user') {
    if (isset($_SESSION['user_id'])) {
        $uid = intval($_SESSION['user_id']);
        $q   = $notifModel->getUnreadUser($uid);
        if ($q->num_rows > 0) {
            $data = $q->fetch_assoc();
            $notifModel->markRead($data['id']);
            echo json_encode([
                'count' => 1,
                'pesan' => $data['pesan'],
                'type'  => isset($data['type']) ? $data['type'] : 'info'
            ]);
        } else {
            echo json_encode(['count' => 0]);
        }
    }
}
?>
