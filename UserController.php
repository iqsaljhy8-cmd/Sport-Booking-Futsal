<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../model/UserModel.php';
require_once __DIR__ . '/../model/BookingModel.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: AuthController.php?action=login");
    exit;
}

$userModel    = new UserModel($conn);
$bookingModel = new BookingModel($conn);

$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

// =====================
// DASHBOARD USER
// =====================
if ($page === 'dashboard') {
    $uid         = $_SESSION['user_id'];
    $total_booking = $bookingModel->countByUser($uid);
    include __DIR__ . '/../view/user/dashboard.php';
}

// =====================
// RIWAYAT BOOKING
// =====================
elseif ($page === 'riwayat') {
    $uid     = $_SESSION['user_id'];
    $riwayat = $bookingModel->getRiwayatByUser($uid);
    include __DIR__ . '/../view/user/riwayat.php';
}

// =====================
// PROFIL USER
// =====================
elseif ($page === 'profile') {
    $uid = $_SESSION['user_id'];
    $msg = "";

    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
        $nama          = htmlspecialchars($_POST['nama']);
        $no_telp       = htmlspecialchars($_POST['no_telp']);
        $email         = htmlspecialchars($_POST['email']);
        $password_baru = $_POST['password_baru'];

        if ($userModel->checkEmailExistsOtherUser($email, $uid)) {
            $msg = "<script>Swal.fire('Gagal!','Email ini sudah digunakan oleh akun lain!','error');</script>";
        } else {
            if (!empty($password_baru)) {
                if (strlen($password_baru) < 8) {
                    $msg = "<script>Swal.fire('Gagal!','Password baru minimal 8 karakter!','error');</script>";
                } else {
                    $hashed   = password_hash($password_baru, PASSWORD_DEFAULT);
                    $eksekusi = $userModel->updateProfileWithPassword($nama, $no_telp, $email, $hashed, $uid);
                }
            } else {
                $eksekusi = $userModel->updateProfile($nama, $no_telp, $email, $uid);
            }

            if (isset($eksekusi) && $eksekusi) {
                $msg = "<script>Swal.fire('Sukses!','Profile berhasil diupdate!','success');</script>";
            }
        }
    }

    $user = $userModel->getById($uid);
    include __DIR__ . '/../view/user/profile.php';
}
?>
