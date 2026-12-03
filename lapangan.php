<?php include __DIR__ . '/../partials/header.php'; ?>
<div class="d-flex">
    <div class="sidebar col-md-2 p-3 bg-dark">
        <h4 class="text-center text-white mb-4">Admin System</h4>
        <a href="AdminController.php?page=dashboard">Dashboard</a>
        <a href="AdminController.php?page=lapangan" style="background:#424242;">Kelola Lapangan</a>
        <a href="BookingController.php?page=bookings">Kelola Booking</a>
        <a href="AdminController.php?page=laporan">Laporan Pendapatan</a>
        <a href="AuthController.php?action=logout" class="text-danger mt-5">Logout</a>
    </div>

    <div class="main-content col-md-10 p-4 bg-light">
        
        <?php if($msg != "") echo $msg; ?>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-futbol"></i> Kelola Data Lapangan</h2>
            <button type="button" class="btn btn-primary fw-bold" data-bs-toggle="modal" data-bs-target="#modalTambah">
                <i class="fas fa-plus"></i> Tambah Lapangan
            </button>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body">
                <table class="table table-bordered table-hover align-middle bg-white">
                    <thead class="table-dark text-center">
                        <tr>
                            <th>No</th>
                            <th>Foto</th>
                            <th>Nama Lapangan</th>
                            <th>Harga / Jam</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1; 
                        while($row = $lapangan_data->fetch_assoc()): 
                        ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td class="text-center">
                                <img src="../../uploads/<?= htmlspecialchars($row['foto']) ?>" onerror="this.src='https://via.placeholder.com/100x70?text=No+Image'" class="rounded shadow-sm" style="width: 100px; height: 70px; object-fit: cover;">
                            </td>
                            <td class="fw-bold text-primary"><?= htmlspecialchars($row['nama_lapangan']) ?></td>
                            <td>Rp <?= number_format($row['harga_per_jam'], 0, ',', '.') ?></td>
                            <td class="text-center">
                                <span class="badge <?= $row['status'] == 'Tersedia' ? 'bg-success' : 'bg-danger' ?>"><?= $row['status'] ?></span>
                            </td>
                            <td class="text-center">
                                <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $row['id'] ?>"><i class="fas fa-edit"></i> Edit</button>
                                <a href="AdminController.php?page=lapangan&hapus=<?= $row['id'] ?>" onclick="return confirm('Yakin ingin menghapus lapangan ini? Data akan hilang selamanya!')" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i> Hapus</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        
                        <?php if($lapangan_data->num_rows == 0): ?>
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data lapangan. Silahkan tambahkan lapangan baru.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="AdminController.php?page=lapangan" enctype="multipart/form-data" class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold"><i class="fas fa-plus-circle"></i> Tambah Lapangan Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-bold">Nama Lapangan</label>
                    <input type="text" name="nama_lapangan" class="form-control" placeholder="Contoh: Lapangan Futsal Sintetis" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Harga per Jam (Rp)</label>
                    <input type="number" name="harga_per_jam" class="form-control" placeholder="Contoh: 150000" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Status Lapangan</label>
                    <select name="status" class="form-control" required>
                        <option value="Tersedia">Tersedia</option>
                        <option value="Penuh">Penuh (Tutup Sementara)</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Upload Foto Lapangan</label>
                    <input type="file" name="foto" class="form-control" accept="image/png, image/jpeg, image/jpg" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" name="tambah_lapangan" class="btn btn-primary w-100 fw-bold">Simpan Lapangan</button>
            </div>
        </form>
    </div>
</div>

<?php 
if($lapangan_data->num_rows > 0) {
    $lapangan_data->data_seek(0); 
    while($row = $lapangan_data->fetch_assoc()): 
?>
<div class="modal fade" id="modalEdit<?= $row['id'] ?>" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="AdminController.php?page=lapangan" enctype="multipart/form-data" class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title fw-bold"><i class="fas fa-edit"></i> Edit Lapangan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id_lapangan" value="<?= $row['id'] ?>">
                
                <div class="mb-3">
                    <label class="form-label fw-bold">Nama Lapangan</label>
                    <input type="text" name="nama_lapangan" class="form-control" value="<?= htmlspecialchars($row['nama_lapangan']) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Harga per Jam (Rp)</label>
                    <input type="number" name="harga_per_jam" class="form-control" value="<?= $row['harga_per_jam'] ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Status Lapangan</label>
                    <select name="status" class="form-control" required>
                        <option value="Tersedia" <?= $row['status']=='Tersedia'?'selected':'' ?>>Tersedia</option>
                        <option value="Penuh" <?= $row['status']=='Penuh'?'selected':'' ?>>Penuh (Tutup Sementara)</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Ganti Foto <small class="text-danger">(Abaikan jika tidak ganti)</small></label>
                    <input type="file" name="foto_baru" class="form-control" accept="image/png, image/jpeg, image/jpg">
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" name="edit_lapangan" class="btn btn-primary w-100 fw-bold">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
<?php 
    endwhile; 
} 
?>

<?php include __DIR__ . '/../partials/footer.php'; ?>
