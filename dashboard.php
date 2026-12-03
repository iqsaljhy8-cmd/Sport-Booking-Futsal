<?php include __DIR__ . '/../partials/header.php'; ?>
<div class="d-flex">
    <div class="sidebar col-md-2 p-3 bg-dark">
        <h4 class="text-center text-white mb-4">Admin System</h4>
        <a href="AdminController.php?page=dashboard" style="background:#424242;">Dashboard</a>
        <a href="AdminController.php?page=lapangan">Kelola Lapangan</a>
        <a href="BookingController.php?page=bookings">Kelola Booking</a>
        <a href="AdminController.php?page=laporan">Laporan Pendapatan</a>
        <a href="AuthController.php?action=logout" class="text-danger mt-5">Logout</a>
    </div>
    <div class="main-content col-md-10">
        <h2>Dashboard Admin</h2>
        <div class="row mt-4">
            <div class="col-md-4">
                <div class="card bg-success text-white p-3">
                    <h5>Total Pemasukan</h5>
                    <h3>Rp <?= number_format($rev['total'] ?? 0, 0, ',', '.') ?></h3>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-warning text-white p-3">
                    <h5>Booking Pending</h5>
                    <h3><?= $pend['t'] ?></h3>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../partials/footer.php'; ?>
