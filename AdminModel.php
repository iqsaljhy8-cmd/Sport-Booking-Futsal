<?php
class AdminModel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function getByUsername($username) {
        $stmt = $this->conn->prepare("SELECT id, password FROM admins WHERE username=?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function getTotalPemasukan() {
        return $this->conn->query("SELECT SUM(total_pendapatan) as total FROM laporan_pendapatan")->fetch_assoc();
    }

    public function getBookingPending() {
        return $this->conn->query("SELECT COUNT(*) as t FROM bookings WHERE status='Pending'")->fetch_assoc();
    }
}
?>
