<?php
class UserModel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function getByUsername($username) {
        $stmt = $this->conn->prepare("SELECT id, password FROM users WHERE username=?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function checkUsernameOrEmail($username, $email) {
        $stmt = $this->conn->prepare("SELECT id FROM users WHERE username=? OR email=?");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }

    public function register($nama, $username, $no_telp, $email, $hashed) {
        $stmt = $this->conn->prepare("INSERT INTO users (nama, username, no_telp, email, password) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $nama, $username, $no_telp, $email, $hashed);
        return $stmt->execute();
    }

    public function getById($id) {
        $id = intval($id);
        return $this->conn->query("SELECT * FROM users WHERE id=$id")->fetch_assoc();
    }

    public function getNamaById($id) {
        $id = intval($id);
        return $this->conn->query("SELECT nama FROM users WHERE id=$id")->fetch_assoc()['nama'];
    }

    public function checkEmailExistsOtherUser($email, $uid) {
        $stmt = $this->conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $stmt->bind_param("si", $email, $uid);
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }

    public function updateProfileWithPassword($nama, $no_telp, $email, $hashed, $uid) {
        $stmt = $this->conn->prepare("UPDATE users SET nama = ?, no_telp = ?, email = ?, password = ? WHERE id = ?");
        $stmt->bind_param("ssssi", $nama, $no_telp, $email, $hashed, $uid);
        return $stmt->execute();
    }

    public function updateProfile($nama, $no_telp, $email, $uid) {
        $stmt = $this->conn->prepare("UPDATE users SET nama = ?, no_telp = ?, email = ? WHERE id = ?");
        $stmt->bind_param("sssi", $nama, $no_telp, $email, $uid);
        return $stmt->execute();
    }
}
?>
