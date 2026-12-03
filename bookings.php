<?php include __DIR__ . '/../partials/header.php'; ?>
<div class="d-flex">
    <div class="sidebar col-md-2 p-3 bg-dark">
        <a href="AdminController.php?page=dashboard">Dashboard</a>
        <a href="AdminController.php?page=lapangan">Kelola Lapangan</a>
        <a href="BookingController.php?page=bookings" style="background:#424242;">Kelola Booking</a>
        <a href="AdminController.php?page=laporan">Laporan Pendapatan</a>
        <a href="AuthController.php?action=logout" class="text-danger mt-5">Logout</a>
    </div>
    <div class="main-content col-md-10">
        <h2>Kelola Data Booking</h2>
        <table class="table table-bordered bg-white mt-3">
            <thead class="table-dark">
                <tr>
                    <th>ID</th><th>User</th><th>Lapangan</th><th>Waktu</th><th>Status</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $bookings->fetch_assoc()): ?>
                <tr>
                    <td>#BK-<?= $row['id'] ?></td>
                    <td><?= $row['nama'] ?></td>
                    <td><?= $row['nama_lapangan'] ?></td>
                    <td><?= date('d M Y', strtotime($row['tanggal_booking'])) ?> (<?= date('H:i', strtotime($row['jam_mulai'])) ?>)</td>
                    <td><?php 
                        $st = $row['status'];
                        $badge = 'badge bg-secondary';
                        if($st=='Pending') $badge='badge bg-warning text-dark';
                        if($st=='Dikonfirmasi') $badge='badge bg-primary';
                        if($st=='Ditolak') $badge='badge bg-danger';
                        if($st=='Dibatalkan Otomatis') $badge='badge bg-danger';
                        if(in_array($st,['Check In Berhasil','Selesai'])) $badge='badge bg-success';
                        ?>
                        <span class="<?= $badge ?>"><?= $st ?></span></td>
                    <td>
                        <?php if($row['status'] == 'Pending'): ?>
                            <a href="BookingController.php?page=bookings&action=acc&id=<?= $row['id'] ?>" class="btn btn-sm btn-success"><i class="fas fa-check"></i> Acc</a>
                            <a href="BookingController.php?page=bookings&action=reject&id=<?= $row['id'] ?>" class="btn btn-sm btn-danger"><i class="fas fa-times"></i> Tolak</a>
                        <?php else: ?>
                            Selesai
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include __DIR__ . '/../partials/footer.php'; ?>
