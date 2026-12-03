<?php include __DIR__ . '/../partials/header.php'; ?>
<div class="d-flex">
    <div class="sidebar col-md-2 p-3 bg-dark d-print-none">
        <a href="AdminController.php?page=dashboard">Dashboard</a>
        <a href="AdminController.php?page=lapangan">Kelola Lapangan</a>
        <a href="BookingController.php?page=bookings">Kelola Booking</a>
        <a href="AdminController.php?page=laporan" style="background:#424242;">Laporan Pendapatan</a>
        <a href="AuthController.php?action=logout" class="text-danger mt-5">Logout</a>
    </div>
    <div class="main-content col-md-10">
        <h2>Laporan Pendapatan Keuangan</h2>
        
        <form method="GET" action="AdminController.php" class="row mb-3 d-print-none">
            <input type="hidden" name="page" value="laporan">
            <div class="col-md-3">
                <select name="bulan" class="form-control">
                    <option value="">Pilih Bulan (Semua)</option>
                    <option value="01">Januari</option><option value="02">Februari</option>
                    <option value="03">Maret</option><option value="04">April</option>
                    <option value="05">Mei</option><option value="06">Juni</option>
                </select>
            </div>
            <div class="col-md-2"><button type="submit" class="btn btn-primary w-100">Filter</button></div>
            <div class="col-md-2"><button type="button" onclick="window.print()" class="btn btn-secondary w-100"><i class="fas fa-print"></i> Cetak</button></div>
        </form>

        <table class="table table-striped table-bordered bg-white">
            <thead class="table-dark">
                <tr>
                    <th>No</th><th>User</th><th>Lapangan</th><th>Tanggal Main</th><th>Total Pendapatan (Rp)</th>
                </tr>
            </thead>
            <tbody>
                <?php $no=1; $total_all=0; while($row = $laporan->fetch_assoc()): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $row['nama'] ?></td>
                    <td><?= $row['nama_lapangan'] ?></td>
                    <td><?= date('d M Y', strtotime($row['tanggal_booking'])) ?></td>
                    <td>Rp <?= number_format($row['total_pendapatan'],0,',','.') ?></td>
                </tr>
                <?php $total_all += $row['total_pendapatan']; endwhile; ?>
            </tbody>
            <tfoot>
                <tr><th colspan="4" class="text-end">GRAND TOTAL:</th><th>Rp <?= number_format($total_all,0,',','.') ?></th></tr>
            </tfoot>
        </table>
    </div>
</div>
<?php include __DIR__ . '/../partials/footer.php'; ?>
