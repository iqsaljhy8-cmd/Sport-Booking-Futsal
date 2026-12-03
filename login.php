<?php include __DIR__ . '/../partials/header.php'; ?>

<div class="auth-wrapper">
    <div class="auth-card" style="width:100%;max-width:440px;border-radius:16px;overflow:hidden;box-shadow:0 24px 80px rgba(0,0,0,0.6);border:1px solid rgba(255,255,255,0.08);">
        
        <!-- Header gradient -->
        <div style="background:linear-gradient(135deg,#0D47A1,#1E88E5);padding:32px;text-align:center;">
            <div style="width:68px;height:68px;background:rgba(255,255,255,0.15);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;font-size:1.8rem;">
                <i class="fas fa-futbol" style="color:white;"></i>
            </div>
            <h2 style="font-family:'Bebas Neue',sans-serif;letter-spacing:3px;font-size:2rem;color:#fff;margin:0;">MASUK AKUN</h2>
            <p style="color:rgba(255,255,255,0.7);margin:6px 0 0;font-size:0.9rem;">Sport Arena Booking</p>
        </div>

        <div style="padding:32px;background:var(--card-bg);">
            <?php if(isset($error)): ?>
            <div class="alert alert-danger" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i><?= $error ?>
            </div>
            <?php endif; ?>

            <form method="POST" action="AuthController.php?action=login">
                <div class="mb-3">
                    <label class="form-label"><i class="fas fa-user me-1" style="color:var(--primary-light);"></i> Username</label>
                    <input type="text" name="username" class="form-control" placeholder="Masukkan username kamu" required autofocus>
                </div>
                <div class="mb-4">
                    <label class="form-label"><i class="fas fa-lock me-1" style="color:var(--primary-light);"></i> Password</label>
                    <div style="position:relative;">
                        <input type="password" name="password" id="passInput" class="form-control" placeholder="••••••••" required>
                        <button type="button" onclick="togglePass()" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--text-muted);cursor:pointer;">
                            <i class="fas fa-eye" id="passIcon"></i>
                        </button>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2" style="font-size:1rem;">
                    <i class="fas fa-sign-in-alt me-2"></i>Login
                </button>
            </form>

            <div class="text-center mt-4" style="color:var(--text-muted);font-size:0.88rem;">
                Belum punya akun? <a href="AuthController.php?action=register" style="color:var(--primary-light);font-weight:700;">Daftar Sekarang</a>
            </div>
            <div class="text-center mt-2">
                <a href="AuthController.php?action=admin_login" style="color:rgba(255,255,255,0.3);font-size:0.8rem;">
                    <i class="fas fa-shield-alt me-1"></i>Login sebagai Admin
                </a>
            </div>
        </div>
    </div>
</div>

<script>
function togglePass() {
    let inp = document.getElementById('passInput');
    let ico = document.getElementById('passIcon');
    if (inp.type === 'password') {
        inp.type = 'text';
        ico.className = 'fas fa-eye-slash';
    } else {
        inp.type = 'password';
        ico.className = 'fas fa-eye';
    }
}
</script>

<?php include __DIR__ . '/../partials/footer.php'; ?>
