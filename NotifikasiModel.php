<?php
class NotifikasiModel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function kirimKeUser($uid, $pesan, $type = null) {
        $uid = intval($uid);
        $pesan = $this->conn->real_escape_string($pesan);
        if ($type) {
            $type = $this->conn->real_escape_string($type);
            $this->conn->query("INSERT INTO notifications (user_id, pesan, type) VALUES ($uid, '$pesan', '$type')");
        } else {
            $this->conn->query("INSERT INTO notifications (user_id, pesan) VALUES ($uid, '$pesan')");
        }
    }

    public function kirimKeAdmin($pesan, $type = null) {
        $pesan = $this->conn->real_escape_string($pesan);
        if ($type) {
            $type = $this->conn->real_escape_string($type);
            $this->conn->query("INSERT INTO notifications (admin_id, pesan, type) VALUES (1, '$pesan', '$type')");
        } else {
            $this->conn->query("INSERT INTO notifications (admin_id, pesan) VALUES (1, '$pesan')");
        }
    }

    public function getUnreadAdmin() {
        return $this->conn->query("SELECT * FROM notifications WHERE admin_id=1 AND is_read=0 ORDER BY id DESC LIMIT 1");
    }

    public function getUnreadUser($uid) {
        $uid = intval($uid);
        return $this->conn->query("SELECT * FROM notifications WHERE user_id=$uid AND is_read=0 ORDER BY id ASC LIMIT 1");
    }

    public function markRead($id) {
        $id = intval($id);
        $this->conn->query("UPDATE notifications SET is_read=1 WHERE id=$id");
    }
}
?>
