
|}[uiolp[\]
,\=]p[l'k<?php
class BookingModel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function getAllWithDetail() {
        return $this->conn->query("SELECT b.*, u.nama, l.nama_lapangan FROM bookings b JOIN users u ON b.user_id=u.id JOIN lapangan l ON b.lapangan_id=l.id ORDER BY b.id DESC");
    }

    public function updateStatus($id, $status) {
        $id = (int)$id;
        $allowed = ['Dikonfirmasi', 'Ditolak'];
        if (!in_array($status, $allowed, true)) {
            return false;
        }

        $stmt = $this->conn->prepare("UPDATE bookings SET status = ? WHERE id = ? AND status = 'Pending'");
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param("si", $status, $id);
        $ok = $stmt->execute();
        $changed = $ok && $stmt->affected_rows > 0;
        $stmt->close();
        return $changed;
    }

    public function getUserIdById($id) {
        $id = intval($id);
        $q = $this->conn->query("SELECT user_id FROM bookings WHERE id=$id");
        return $q->fetch_assoc()['user_id'];
    }

    public function getRiwayatByUser($uid) {
        $uid = intval($uid);
        return $this->conn->query("SELECT b.*, l.nama_lapangan, l.harga_per_jam FROM bookings b JOIN lapangan l ON b.lapangan_id = l.id WHERE b.user_id = $uid ORDER BY b.id DESC");
    }

    public function countByUser($uid) {
        $uid = intval($uid);
        return $this->conn->query("SELECT COUNT(*) as total FROM bookings WHERE user_id=$uid")->fetch_assoc()['total'];
    }

    public function countPendingByUser($uid) {
        $uid = intval($uid);
        $stmt = $this->conn->prepare("SELECT COUNT(*) as total FROM bookings WHERE user_id = ? AND status = 'Pending'");
        $stmt->bind_param("i", $uid);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc()['total'];
    }

    public function getKonfirmasiByUser($uid) {
        $stmt = $this->conn->prepare("SELECT b.*, l.nama_lapangan FROM bookings b JOIN lapangan l ON b.lapangan_id = l.id WHERE b.user_id = ? AND b.status = 'Dikonfirmasi' ORDER BY b.id DESC");
        $stmt->bind_param("i", $uid);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function checkDoubleBooking($lap_id, $tgl, $jam_mulai) {
        $cek = $this->conn->prepare("SELECT id FROM bookings WHERE lapangan_id=? AND tanggal_booking=? AND jam_mulai=? AND status != 'Ditolak'");
        $cek->bind_param("iss", $lap_id, $tgl, $jam_mulai);
        $cek->execute();
        return $cek->get_result()->num_rows > 0;
    }

    public function insert($user_id, $lap_id, $tgl, $jam_mulai, $jam_selesai) {
        $stmt = $this->conn->prepare("INSERT INTO bookings (user_id, lapangan_id, tanggal_booking, jam_mulai, jam_selesai, status) VALUES (?, ?, ?, ?, ?, 'Pending')");
        $stmt->bind_param("iisss", $user_id, $lap_id, $tgl, $jam_mulai, $jam_selesai);
        return $stmt->execute();
    }

    public function checkSlotBooked($lap_id, $tanggal, $jam_mulai_db) {
        $cek_booked = $this->conn->prepare("SELECT id FROM bookings WHERE lapangan_id = ? AND tanggal_booking = ? AND jam_mulai = ? AND status != 'Ditolak'");
        $cek_booked->bind_param("iss", $lap_id, $tanggal, $jam_mulai_db);
        $cek_booked->execute();
        return $cek_booked->get_result()->num_rows > 0;
    }

    public function getHargaLapanganByBookingId($book_id) {
        $book_id = intval($book_id);
        $q = $this->conn->query("SELECT l.harga_per_jam FROM bookings b JOIN lapangan l ON b.lapangan_id=l.id WHERE b.id = $book_id");
        if ($q->num_rows > 0) {
            return $q->fetch_assoc()['harga_per_jam'];
        }
        return null;
    }

    public function checkin($book_id) {
        $book_id = intval($book_id);
        $this->conn->query("UPDATE bookings SET status = 'Check In Berhasil' WHERE id = $book_id");
    }
}
?>
