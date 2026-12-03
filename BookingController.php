<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../model/BookingModel.php';
require_once __DIR__ . '/../model/NotifikasiModel.php';
require_once __DIR__ . '/../model/LaporanModel.php';
require_once __DIR__ . '/../telegram/TelegramService.php';

$page = isset($_GET['page']) ? $_GET['page'] : 'bookings';

$bookingModel  = new BookingModel($conn);
$notifModel    = new NotifikasiModel($conn);
$laporanModel  = new LaporanModel($conn);

// =====================
// ADMIN: KELOLA BOOKING
// =====================
if ($page === 'bookings') {
    if (!isset($_SESSION['admin_id'])) {
        header("Location: AuthController.php?action=admin_login");
        exit;
    }

    if (isset($_GET['action'])) {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $action = $_GET['action'];
        $status = $action === 'acc' ? 'Dikonfirmasi' : ($action === 'reject' ? 'Ditolak' : '');

        if ($id > 0 && $status !== '') {
            // Ambil detail sebelum perubahan agar isi notifikasi sesuai booking yang diproses.
            $detailStmt = $conn->prepare(
                "SELECT b.user_id, b.tanggal_booking, b.jam_mulai, b.jam_selesai,
                        l.nama_lapangan
                 FROM bookings b
                 JOIN lapangan l ON l.id = b.lapangan_id
                 WHERE b.id = ? AND b.status = 'Pending'
                 LIMIT 1"
            );

            if ($detailStmt) {
                $detailStmt->bind_param('i', $id);
                $detailStmt->execute();
                $detail = $detailStmt->get_result()->fetch_assoc();
                $detailStmt->close();

                // Notifikasi hanya dikirim jika status benar-benar berubah dari Pending.
                if ($detail && $bookingModel->updateStatus($id, $status)) {
                    $uid = (int)$detail['user_id'];
                    $tanggal = date('d-m-Y', strtotime($detail['tanggal_booking']));
                    $jamMulai = date('H:i', strtotime($detail['jam_mulai']));
                    $jamSelesai = date('H:i', strtotime($detail['jam_selesai']));
                    $namaLapangan = $detail['nama_lapangan'];

                    $pesan = "Booking Anda (ID: BK-$id) untuk $namaLapangan pada $tanggal pukul $jamMulai-$jamSelesai telah $status oleh Admin.";
                    $notifModel->kirimKeUser($uid, $pesan);

                    // Telegram bersifat tambahan. Jika pengguna belum menghubungkan akun,
                    // website tetap berjalan dan notifikasi website tetap tersimpan.
                    $telegramMessage =
                        "<b>⚽ Update Booking SportArena</b>\n\n" .
                        "Booking: <b>BK-$id</b>\n" .
                        "Lapangan: <b>" . htmlspecialchars($namaLapangan, ENT_QUOTES, 'UTF-8') . "</b>\n" .
                        "Tanggal: <b>$tanggal</b>\n" .
                        "Waktu: <b>$jamMulai - $jamSelesai</b>\n" .
                        "Status: <b>" . htmlspecialchars($status, ENT_QUOTES, 'UTF-8') . "</b>\n\n" .
                        ($status === 'Dikonfirmasi'
                            ? "Booking kamu sudah dikonfirmasi. Sampai jumpa di lapangan! ⚽"
                            : "Mohon maaf, booking kamu ditolak oleh admin. Silakan pilih jadwal lain.");

                    telegramNotifyUser($conn, $uid, $telegramMessage);
                }
            }
        }

        header("Location: BookingController.php?page=bookings");
        exit;
    }

    $bookings = $bookingModel->getAllWithDetail();
    include __DIR__ . '/../view/admin/bookings.php';
}

// =====================
// USER: SEWA LAPANGAN
// =====================
elseif ($page === 'sewa') {
    if (!isset($_SESSION['user_id'])) {
        header("Location: AuthController.php?action=login");
        exit;
    }

    require_once __DIR__ . '/../model/LapanganModel.php';
    $lapanganModel = new LapanganModel($conn);

    $user_id = $_SESSION['user_id'];

    require_once __DIR__ . '/../model/UserModel.php';
    $userModel  = new UserModel($conn);
    $nama_user  = $userModel->getNamaById($user_id);

    $tanggal_pilih = isset($_GET['tanggal']) ? $_GET['tanggal'] : date('Y-m-d');

    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['jam_mulai'])) {
        $lap_id    = $_POST['lapangan_id'];
        $tgl       = $_POST['tgl_booking'];
        $jam_mulai = $_POST['jam_mulai'] . ":00";
        $jam_selesai = date('H:i:s', strtotime($jam_mulai) + 3600);

        if ($bookingModel->checkDoubleBooking($lap_id, $tgl, $jam_mulai)) {
            $msg = "<script>Swal.fire('Gagal!','Yah, slot waktu ini baru aja dibooking orang lain. Pilih jam lain ya!','error');</script>";
        } else {
            if ($bookingModel->insert($user_id, $lap_id, $tgl, $jam_mulai, $jam_selesai)) {
                $pesan_admin = "Ada booking baru dari $nama_user untuk tanggal $tgl jam $jam_mulai.";
                $notifModel->kirimKeAdmin($pesan_admin);
                // Notifikasi ke admin Telegram bersifat opsional (isi chat ID di config/telegram.php).
                if (defined('TELEGRAM_ADMIN_CHAT_ID') && TELEGRAM_ADMIN_CHAT_ID !== '') {
                    telegramSendMessage(TELEGRAM_ADMIN_CHAT_ID, '<b>Booking baru SportArena</b>\n' . htmlspecialchars($pesan_admin));
                }
                $msg = "<script>Swal.fire('Sukses!','Booking berhasil, tunggu konfirmasi admin ya.','success').then(()=>window.location='UserController.php?page=riwayat');</script>";
            }
        }
    }

    $lapangans = [];
    $res_lapangan = $lapanganModel->getAll();
    // Reset pointer - getAll returns DESC, keep as is
    $res_lapangan2 = $conn->query("SELECT * FROM lapangan");
    while ($row = $res_lapangan2->fetch_assoc()) {
        $lapangans[] = $row;
    }

    $notifikasis = [];
    $res_notif = $bookingModel->getKonfirmasiByUser($user_id);
    while ($row = $res_notif->fetch_assoc()) {
        $notifikasis[] = $row;
    }
    $jumlah_notif = count($notifikasis);

    $jumlah_pending = $bookingModel->countPendingByUser($user_id);

    include __DIR__ . '/../view/user/sewa.php';
}

// =====================
// USER: CHECK IN
// =====================
elseif ($page === 'checkin') {
    if (isset($_GET['id']) && isset($_SESSION['user_id'])) {
        $book_id = intval($_GET['id']);
        $harga   = $bookingModel->getHargaLapanganByBookingId($book_id);

        if ($harga !== null) {
            $bookingModel->checkin($book_id);
            $laporanModel->insertPendapatan($book_id, $harga);

            echo "<script>
                    alert('Check In Sukses! Data pendapatan telah masuk ke sistem. Selamat bermain!');
                    window.location='UserController.php?page=riwayat';
                  </script>";
        } else {
            echo "<script>alert('Data booking tidak valid!'); window.location='UserController.php?page=riwayat';</script>";
        }
    } else {
        header("Location: AuthController.php?action=login");
        exit;
    }
}
?>
