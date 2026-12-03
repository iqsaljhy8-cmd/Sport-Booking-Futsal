<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../model/AdminModel.php';
require_once __DIR__ . '/../model/LapanganModel.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: AuthController.php?action=admin_login");
    exit;
}

$adminModel   = new AdminModel($conn);
$lapanganModel = new LapanganModel($conn);

$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

// =====================
// DASHBOARD ADMIN
// =====================
if ($page === 'dashboard') {
    $rev  = $adminModel->getTotalPemasukan();
    $pend = $adminModel->getBookingPending();
    include __DIR__ . '/../view/admin/dashboard.php';
}

// =====================
// KELOLA LAPANGAN
// =====================
elseif ($page === 'lapangan') {
    $msg = "";

    // Tambah Lapangan
    if (isset($_POST['tambah_lapangan'])) {
        $nama   = htmlspecialchars($_POST['nama_lapangan']);
        $harga  = htmlspecialchars($_POST['harga_per_jam']);
        $status = $_POST['status'];

        $foto         = $_FILES['foto']['name'];
        $tmp          = $_FILES['foto']['tmp_name'];
        $ext          = pathinfo($foto, PATHINFO_EXTENSION);
        $nama_foto_baru = time() . '_' . uniqid() . '.' . $ext;
        $path_upload  = __DIR__ . "/../uploads/" . $nama_foto_baru;

        if (move_uploaded_file($tmp, $path_upload)) {
            if ($lapanganModel->insert($nama, $nama_foto_baru, $harga, $status)) {
                $msg = "<script>Swal.fire('Berhasil!','Data lapangan berhasil ditambahkan.','success').then(()=>window.location='AdminController.php?page=lapangan');</script>";
            }
        } else {
            $msg = "<script>Swal.fire('Gagal!','Gagal mengupload foto. Pastikan folder uploads/ ada.','error');</script>";
        }
    }
    // =====================
    // EDIT LAPANGAN
    // =====================
    if (isset($_POST['edit_lapangan'])) {
        $id     = $_POST['id_lapangan'];
        $nama   = htmlspecialchars($_POST['nama_lapangan']);
        $harga  = htmlspecialchars($_POST['harga_per_jam']);
        $status = $_POST['status'];

        if ($_FILES['foto_baru']['name'] != "") {
            // Hapus foto lama
            $foto_lama = $lapanganModel->getFotoById($id);
            if (file_exists(__DIR__ . "/../uploads/" . $foto_lama) && $foto_lama != "") {
                unlink(__DIR__ . "/../uploads/" . $foto_lama);
            }

            $foto         = $_FILES['foto_baru']['name'];
            $tmp          = $_FILES['foto_baru']['tmp_name'];
            $ext          = pathinfo($foto, PATHINFO_EXTENSION);
            $nama_foto_baru = time() . '_' . uniqid() . '.' . $ext;
            move_uploaded_file($tmp, __DIR__ . "/../uploads/" . $nama_foto_baru);

            $lapanganModel->updateWithFoto($id, $nama, $nama_foto_baru, $harga, $status);
        } else {
            $lapanganModel->updateWithoutFoto($id, $nama, $harga, $status);
        }
        $msg = "<script>Swal.fire('Berhasil!','Data lapangan berhasil diupdate.','success').then(()=>window.location='AdminController.php?page=lapangan');</script>";
    }
    // =====================
    // HAPUS LAPANGAN
    // =====================
    if (isset($_GET['hapus'])) {
        $id = intval($_GET['hapus']);
        $foto_lama = $lapanganModel->getFotoById($id);
        if (file_exists(__DIR__ . "/../uploads/" . $foto_lama) && $foto_lama != "") {
            unlink(__DIR__ . "/../uploads/" . $foto_lama);
        }

        if ($lapanganModel->delete($id)) {
            $msg = "<script>Swal.fire('Terhapus!','Data lapangan berhasil dihapus.','success').then(()=>window.location='AdminController.php?page=lapangan');</script>";
        } else {
            $msg = "<script>Swal.fire('Gagal!','Lapangan ini tidak bisa dihapus karena memiliki riwayat booking!','error').then(()=>window.location='AdminController.php?page=lapangan');</script>";
        }
    }

    $lapangan_data = $lapanganModel->getAll();
    include __DIR__ . '/../view/admin/lapangan.php';
}

// =====================
// LAPORAN
// =====================
elseif ($page === 'laporan') {
    require_once __DIR__ . '/../model/LaporanModel.php';
    $laporanModel = new LaporanModel($conn);

    $where = "1";
    if (isset($_GET['bulan']) && !empty($_GET['bulan'])) {
        $bln = $_GET['bulan'];
        $where .= " AND MONTH(l.tanggal_masuk) = '$bln'";
    }

    $laporan = $laporanModel->getLaporan($where);
    include __DIR__ . '/../view/admin/laporan.php';
}
?>
