<?php include __DIR__ . '/../partials/header.php'; ?>
<div class="d-flex">
    <div class="sidebar col-md-2 p-3">
        <h4 class="text-center mb-4">User Panel</h4>
        <a href="UserController.php?page=dashboard"><i class="fas fa-home"></i> Home</a>
        <a href="BookingController.php?page=sewa"><i class="fas fa-futbol"></i> Sewa Lapangan</a>
        <a href="UserController.php?page=riwayat"><i class="fas fa-list"></i> Booking Saya</a>
        <a href="UserController.php?page=profile" style="background:#3949ab;"><i class="fas fa-user"></i> Profile</a>
        <a href="AuthController.php?action=logout" class="text-danger mt-5"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <div class="main-content col-md-10 p-4 bg-light">
        
        <?php if($msg != "") echo $msg; ?>

        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white p-3">
                        <h5 class="mb-0"><i class="fas fa-user-cog"></i> Pengaturan Akun</h5>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST" action="UserController.php?page=profile">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Username</label>
                                <input type="text" class="form-control bg-light" value="<?= htmlspecialchars($user['username']) ?>" readonly disabled>
                                <small class="text-muted">Username tidak dapat diubah.</small>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Nama Lengkap</label>
                                <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($user['nama']) ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Nomor Telepon</label>
                                <input type="number" name="no_telp" class="form-control" value="<?= htmlspecialchars($user['no_telp']) ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Email</label>
                                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
                            </div>

                            <hr class="my-4">
                            <h6 class="fw-bold text-danger mb-3"><i class="fas fa-lock"></i> Ganti Password (Opsional)</h6>
                            
                            <div class="mb-4">
                                <label class="form-label">Password Baru</label>
                                <input type="password" name="password_baru" class="form-control" placeholder="Biarkan kosong jika tidak ingin ganti password">
                                <small class="text-muted">Minimal 8 karakter.</small>
                            </div>

                            <button type="submit" name="update_profile" class="btn btn-primary w-100 fw-bold py-2"><i class="fas fa-save"></i> Simpan Perubahan</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        
    </div>
</div>
<?php include __DIR__ . '/../partials/footer.php'; ?>
