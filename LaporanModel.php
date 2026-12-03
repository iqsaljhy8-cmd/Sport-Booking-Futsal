<?php
class LaporanModel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function insertPendapatan($booking_id, $harga) {
        $booking_id = intval($booking_id);
        $harga = intval($harga);
        $this->conn->query("INSERT INTO laporan_pendapatan (booking_id, total_pendapatan) VALUES ($booking_id, $harga)");
    }

    public function getLaporan($where = "1") {
        return $this->conn->query("SELECT l.*, b.tanggal_booking, u.nama, lap.nama_lapangan FROM laporan_pendapatan l JOIN bookings b ON l.booking_id = b.id JOIN users u ON b.user_id = u.id JOIN lapangan lap ON b.lapangan_id = lap.id WHERE $where ORDER BY l.id DESC");
    }
}
?>
