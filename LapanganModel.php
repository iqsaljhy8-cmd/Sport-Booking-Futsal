<?php
class LapanganModel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function getAll() {
        return $this->conn->query("SELECT * FROM lapangan ORDER BY id DESC");
    }

    public function getLimited($limit = 4) {
        return $this->conn->query("SELECT * FROM lapangan LIMIT $limit");
    }

    public function getById($id) {
        $id = intval($id);
        return $this->conn->query("SELECT * FROM lapangan WHERE id=$id")->fetch_assoc();
    }

    public function insert($nama, $foto, $harga, $status) {
        $stmt = $this->conn->prepare("INSERT INTO lapangan (nama_lapangan, foto, harga_per_jam, status) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssis", $nama, $foto, $harga, $status);
        return $stmt->execute();
    }

    public function updateWithFoto($id, $nama, $foto, $harga, $status) {
        $stmt = $this->conn->prepare("UPDATE lapangan SET nama_lapangan=?, foto=?, harga_per_jam=?, status=? WHERE id=?");
        $stmt->bind_param("ssisi", $nama, $foto, $harga, $status, $id);
        return $stmt->execute();
    }

    public function updateWithoutFoto($id, $nama, $harga, $status) {
        $stmt = $this->conn->prepare("UPDATE lapangan SET nama_lapangan=?, harga_per_jam=?, status=? WHERE id=?");
        $stmt->bind_param("sisi", $nama, $harga, $status, $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $id = intval($id);
        return $this->conn->query("DELETE FROM lapangan WHERE id=$id");
    }

    public function getFotoById($id) {
        $id = intval($id);
        $q = $this->conn->query("SELECT foto FROM lapangan WHERE id=$id");
        return $q->fetch_assoc()['foto'];
    }
}
?>
