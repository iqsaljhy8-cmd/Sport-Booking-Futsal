<?php include __DIR__ . '/../partials/header.php'; ?>

<?php if(isset($success)): ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    Swal.fire({
        icon: 'success',
        title: 'Registrasi Berhasil!',
        text: 'Akun berhasil dibuat. Silakan login.',
        confirmButtonText: 'Login',
        confirmButtonColor: '#f59e0b'
    }).then(() => {
        window.location.href = 'AuthController.php?action=login';
    });
});
</script>
<?php endif; ?>

<div class="auth-wrapper" style="padding:40px 16px;">
    <div style="width:100%;max-width:520px;border-radius:16px;overflow:hidden;box-shadow:0 24px 80px rgba(0,0,0,0.6);border:1px solid rgba(255,255,255,0.08);">
        
        <div style="background:linear-gradient(135deg,#E65100,#FF9100);padding:28px 32px;text-align:center;">
            <div style="width:64px;height:64px;background:rgba(255,255,255,0.15);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 14px;font-size:1.7rem;">
                <i class="fas fa-user-plus" style="color:white;"></i>
            </div>
            <h2 style="font-family:'Bebas Neue',sans-serif;letter-spacing:3px;font-size:2rem;color:#fff;margin:0;">BUAT AKUN</h2>
            <p style="color:rgba(255,255,255,0.75);margin:6px 0 0;font-size:0.9rem;">Gratis & cepat!</p>
        </div>

        <div style="padding:32px;background:var(--card-bg);">
            <?php if(isset($error)): ?>
            <div class="alert alert-danger"><i class="fas fa-exclamation-circle me-2"></i><?= $error ?></div>
            <?php endif; ?>

            <form method="POST" action="AuthController.php?action=register">
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label"><i class="fas fa-id-card me-1" style="color:var(--accent-light);"></i> Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" placeholder="Nama lengkap kamu" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label"><i class="fas fa-user me-1" style="color:var(--accent-light);"></i> Username</label>
                        <input type="text" name="username" class="form-control" placeholder="Username unik" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label"><i class="fas fa-phone me-1" style="color:var(--accent-light);"></i> No. Telepon</label>
                        <input type="number" name="no_telp" class="form-control" placeholder="08xxxxxxxxxx" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label"><i class="fas fa-envelope me-1" style="color:var(--accent-light);"></i> Email</label>
                        <input type="email" name="email" class="form-control" placeholder="email@kamu.com" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label"><i class="fas fa-lock me-1" style="color:var(--accent-light);"></i> Password</label>
                        <div style="position:relative;">
                            <input type="password" name="password" id="passReg" class="form-control" placeholder="Min. 8 karakter" required minlength="8">
                            <button type="button" onclick="togglePassReg()" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--text-muted);cursor:pointer;">
                                <i class="fas fa-eye" id="passRegIcon"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-12 mt-2">
                        <button type="submit" class="btn btn-warning w-100 py-2" style="font-size:1rem;">
                            <i class="fas fa-user-plus me-2"></i>Daftar Sekarang
                        </button>
                    </div>
                </div>
            </form>

            <div class="text-center mt-4" style="color:var(--text-muted);font-size:0.88rem;">
                Sudah punya akun? <a href="AuthController.php?action=login" style="color:var(--primary-light);font-weight:700;">Login di sini</a>
            </div>
        </div>
    </div>
</div>

<script>
function togglePassReg() {
    let inp = document.getElementById('passReg');
    let ico = document.getElementById('passRegIcon');
    if (inp.type === 'password') { inp.type = 'text'; ico.className = 'fas fa-eye-slash'; }
    else { inp.type = 'password'; ico.className = 'fas fa-eye'; }
}
</script>
<?php include __DIR__ . '/../partials/footer.php'; ?>
