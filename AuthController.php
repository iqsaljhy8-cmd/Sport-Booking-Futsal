<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../model/UserModel.php';
require_once __DIR__ . '/../model/AdminModel.php';

$action = isset($_GET['action']) ? $_GET['action'] : 'login';

$userModel  = new UserModel($conn);
$adminModel = new AdminModel($conn);

// =====================
// USER LOGIN
// =====================
if ($action === 'login') {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $username = htmlspecialchars($_POST['username']);
        $password = $_POST['password'];

        $row = $userModel->getByUsername($username);

        if ($row) {
            if (password_verify($password, $row['password'])) {

                unset($_SESSION['admin_id']);
                $_SESSION['user_id'] = $row['id'];

                header("Location: ../controller/UserController.php");
                exit;

            } else {
                $error = "Password salah!";
            }
        } else {
            $error = "Username tidak ditemukan!";
        }
    }

    include __DIR__ . '/../view/auth/login.php';
}

// =====================
// USER REGISTER
// =====================
elseif ($action === 'register') {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $nama     = htmlspecialchars($_POST['nama']);
        $username = htmlspecialchars($_POST['username']);
        $no_telp  = htmlspecialchars($_POST['no_telp']);
        $email    = htmlspecialchars($_POST['email']);
        $password = $_POST['password'];

        if (strlen($password) < 8) {
            $error = "Password minimal 8 karakter!";
        } else {
            if ($userModel->checkUsernameOrEmail($username, $email)) {
                $error = "Username atau Email sudah terdaftar!";
            } else {
                $hashed = password_hash($password, PASSWORD_DEFAULT);
                if ($userModel->register($nama, $username, $no_telp, $email, $hashed)) {
                    $success = true;
                } else {
                    $error = "Gagal menyimpan data!";
                }
            }
        }
    }
    include __DIR__ . '/../view/auth/register.php';
}

// =====================
// LOGOUT
// =====================
elseif ($action === 'logout') {
    $_SESSION = [];
    session_unset();
    session_destroy();

    header("Location: ../index.php");
    exit;
}

// =====================
// ADMIN LOGIN
// =====================
elseif ($action === 'admin_login') {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $username = $_POST['username'];
        $password = $_POST['password'];

        $row = $adminModel->getByUsername($username);

        if ($row) {
            if (password_verify($password, $row['password'])) {

                unset($_SESSION['user_id']);
                $_SESSION['admin_id'] = $row['id'];

                header("Location: ../controller/AdminController.php");
                exit;

            } else {
                $error = "Password Admin Salah!";
            }
        } else {
            $error = "Username Admin Tidak Ditemukan!";
        }
    }

    include __DIR__ . '/../view/auth/admin_login.php';
}
?>
