<?php include __DIR__ . '/../partials/header.php'; ?>
<div class="d-flex">
    <div class="sidebar col-md-2 p-3">
        <h4 class="text-center mb-4">User Panel</h4>
        <a href="UserController.php?page=dashboard"><i class="fas fa-home"></i> Home</a>
        <a href="BookingController.php?page=sewa"><i class="fas fa-futbol"></i> Sewa Lapangan</a>
        <a href="UserController.php?page=riwayat" style="background:#3949ab;"><i class="fas fa-list"></i> Booking Saya</a>
        <a href="UserController.php?page=profile"><i class="fas fa-user"></i> Profile</a>
        <a href="AuthController.php?action=logout" class="text-danger mt-5"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <div class="main-content col-md-10 p-4 bg-light">
        <h2 class="mb-4"><i class="fas fa-history"></i> Riwayat Booking Saya</h2>
        
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <table class="table table-hover table-bordered bg-white align-middle text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>ID Booking</th>
                            <th>Lapangan</th>
                            <th>Tanggal Main</th>
                            <th>Jam</th>
                            <th>Harga</th>
                            <th>Status</th>
                            <th>Aksi (Check-In)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $riwayat->fetch_assoc()): ?>
                        <tr>
                            <td class="fw-bold">#BK-<?= $row['id'] ?></td>
                            <td class="text-primary fw-bold"><?= htmlspecialchars($row['nama_lapangan']) ?></td>
                            <td><?= date('d M Y', strtotime($row['tanggal_booking'])) ?></td>
                            <td>
                                <span class="badge bg-light text-dark border">
                                    <i class="far fa-clock"></i> <?= date('H:i', strtotime($row['jam_mulai'])) ?> - <?= date('H:i', strtotime($row['jam_selesai'])) ?>
                                </span>
                            </td>
                            <td>Rp <?= number_format($row['harga_per_jam'],0,',','.') ?></td>
                            
                            <td>
                                <?php 
                                    $bg = 'bg-warning text-dark';
                                    if($row['status'] == 'Dikonfirmasi') $bg = 'bg-primary';
                                    if($row['status'] == 'Ditolak') $bg = 'bg-danger';
                                    if($row['status'] == 'Dibatalkan Otomatis') $bg = 'bg-danger';
                                    if($row['status'] == 'Check In Berhasil' || $row['status'] == 'Selesai') $bg = 'bg-success';
                                ?>
                                <span class="badge <?= $bg ?> px-3 py-2"><?= $row['status'] ?></span>
                            </td>
                            
                            <td>
                                <?php 
                                if($row['status'] == 'Dikonfirmasi') {
                                    echo "<a href='BookingController.php?page=checkin&id=".$row['id']."' class='btn btn-success btn-sm fw-bold shadow-sm'><i class='fas fa-sign-in-alt'></i> Check In Sekarang</a>";
                                } 
                                elseif ($row['status'] == 'Check In Berhasil') {
                                    echo "<span class='text-success fw-bold'><i class='fas fa-check-circle'></i> Selesai</span>";
                                } 
                                elseif ($row['status'] == 'Dibatalkan Otomatis') {
                                    echo "<span class='text-danger fw-bold'><i class='fas fa-ban me-1'></i> Melewati 30 Menit</span>";
                                }
                                else {
                                    echo "<span class='text-muted'>-</span>";
                                }
                                ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        
                        <?php if($riwayat->num_rows == 0): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Belum ada riwayat booking. Yuk sewa lapangan sekarang!</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../partials/footer.php'; ?>
