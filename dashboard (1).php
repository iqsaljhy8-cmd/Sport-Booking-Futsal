<?php include __DIR__ . '/../partials/header.php'; ?>
<div class="d-flex">
    <div class="sidebar col-md-2 p-3">
        <h4 class="text-center mb-4">User Panel</h4>
        <a href="UserController.php?page=dashboard"><i class="fas fa-home"></i> Home</a>
        <a href="BookingController.php?page=sewa"><i class="fas fa-futbol"></i> Sewa Lapangan</a>
        <a href="UserController.php?page=riwayat"><i class="fas fa-list"></i> Booking Saya</a>
        <a href="UserController.php?page=profile"><i class="fas fa-user"></i> Profile</a>
        <a href="AuthController.php?action=logout" class="text-danger mt-5"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
    <div class="main-content col-md-10">
        <h2>Selamat Datang di SportArena</h2>
        <p>Silahkan pilih menu di samping untuk mulai membooking lapangan favoritmu!</p>
        <div class="row mt-4">
            <div class="col-md-4">
                <div class="card bg-primary text-white p-4">
                    <h4>Total Booking Mu</h4>
                    <h2><?= $total_booking ?></h2>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../partials/footer.php'; ?>
