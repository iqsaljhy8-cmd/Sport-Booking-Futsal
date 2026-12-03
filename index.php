<?php 
require 'config/db.php'; 
include 'view/partials/header.php';
?>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="#">
            <i class="fas fa-futbol me-2" style="color:var(--accent);font-size:1.2rem;"></i>SportArena
        </a>
        <div class="ms-auto d-flex gap-2">
            <a href="controller/AuthController.php?action=login"    class="btn btn-outline-primary">Login</a>
            <a href="controller/AuthController.php?action=register" class="btn btn-primary">Daftar Gratis</a>
        </div>
    </div>
</nav>

<!-- HERO -->
<section class="hero-section" style="position:relative;min-height:90vh;display:flex;align-items:center;justify-content:center;overflow:hidden;">
    <canvas id="heroCanvas" style="position:absolute;inset:0;width:100%;height:100%;z-index:1;pointer-events:none;"></canvas>
    <img src="https://images.unsplash.com/photo-1579952363873-27f3bade9f55?ixlib=rb-4.0.3&auto=format&fit=crop&w=1400&q=80" alt="Stadium" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;z-index:0;filter:brightness(0.32) saturate(1.3);">
    <div style="position:absolute;inset:0;background:linear-gradient(180deg,rgba(10,15,30,0.2) 0%,rgba(10,15,30,0.85) 100%);z-index:1;"></div>

    <div class="hero-content text-center" style="position:relative;z-index:2;padding:0 16px;">
        <div class="hero-badge">⚡ Platform Booking Futsal</div>
        <h1 class="hero-title">
            BOOKING LAPANGAN<br>
            <span class="highlight">KINI LEBIH MUDAH</span>
        </h1>
        <p class="hero-subtitle">
            Pesan lapangan futsal favorit kamu dalam hitungan detik. 
            Realtime, cepat, dan anti ribet.
        </p>
        <div class="hero-cta">
            <a href="controller/AuthController.php?action=login"    class="btn-hero-primary"><i class="fas fa-bolt me-2"></i>Booking Sekarang</a>
            <a href="controller/AuthController.php?action=register" class="btn-hero-outline"><i class="fas fa-user-plus me-2"></i>Buat Akun</a>
        </div>

        <div class="hero-stats">
            <div class="hero-stat">
                <div class="hero-stat-num">4</div>
                <div class="hero-stat-label">Lapangan</div>
            </div>
            <div class="hero-stat">
                <div class="hero-stat-num">24/7</div>
                <div class="hero-stat-label">Booking Online</div>
            </div>
            <div class="hero-stat">
                <div class="hero-stat-num">100%</div>
                <div class="hero-stat-label">No Ribet</div>
            </div>
        </div>
    </div>

    <div class="scroll-indicator" style="position:absolute;bottom:30px;left:50%;transform:translateX(-50%);z-index:2;">
        <span></span>
    </div>
</section>

<!-- FEATURES -->
<section class="features-section">
    <div class="container">
        <div class="text-center mb-60" style="margin-bottom:48px;">
            <p style="color:var(--accent-light);font-weight:700;letter-spacing:2px;text-transform:uppercase;font-size:0.8rem;">KENAPA SPORT ARENA?</p>
            <h2 style="font-family:'Bebas Neue',sans-serif;letter-spacing:3px;font-size:2.8rem;color:#fff;">FITUR UNGGULAN</h2>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-bolt"></i></div>
                    <h5 style="font-weight:800;color:#fff;margin-bottom:10px;">Booking Instan</h5>
                    <p style="color:var(--text-muted);font-size:0.9rem;line-height:1.7;">Pilih lapangan, pilih jam, klik — booking selesai dalam 3 detik. Tanpa telepon, tanpa antri.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon" style="background:linear-gradient(135deg,#E65100,var(--accent));"><i class="fas fa-calendar-check"></i></div>
                    <h5 style="font-weight:800;color:#fff;margin-bottom:10px;">Jadwal Realtime</h5>
                    <p style="color:var(--text-muted);font-size:0.9rem;line-height:1.7;">Lihat slot yang tersedia secara langsung. Tidak ada double booking, tidak ada kecewa.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon" style="background:linear-gradient(135deg,#006064,#00BCD4);"><i class="fas fa-bell"></i></div>
                    <h5 style="font-weight:800;color:#fff;margin-bottom:10px;">Notifikasi Otomatis</h5>
                    <p style="color:var(--text-muted);font-size:0.9rem;line-height:1.7;">Dapat notifikasi langsung begitu admin konfirmasi booking kamu. Nggak perlu nunggu lama.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- LAPANGAN PREVIEW -->
<section style="padding:80px 0;background:var(--dark);">
    <div class="container">
        <div class="text-center mb-4" style="margin-bottom:40px;">
            <p style="color:var(--accent-light);font-weight:700;letter-spacing:2px;text-transform:uppercase;font-size:0.8rem;">SIAP DIPAKAI</p>
            <h2 style="font-family:'Bebas Neue',sans-serif;letter-spacing:3px;font-size:2.8rem;color:#fff;">LAPANGAN KAMI</h2>
        </div>
        <div class="row g-4">
            <?php
            $res = $conn->query("SELECT * FROM lapangan LIMIT 4");
            $i = 0;
            while($lap = $res->fetch_assoc()):
                $i++;
                $sport = strpos(strtolower($lap['nama_lapangan']), 'futsal') !== false ? 'Futsal' : 'Badminton';
                $sportIcon = $sport === 'Futsal' ? 'fa-futbol' : 'fa-circle';
                $colors = ['#1565C0','#E65100','#006064','#1B5E20'];
                $color = $colors[($i-1) % count($colors)];
            ?>
            <div class="col-md-3 col-sm-6">
                <div class="card" style="overflow:hidden;position:relative;">
                    <div style="height:160px;overflow:hidden;position:relative;">
                        <?php if(!empty($lap['foto'])): ?>
                        <img src="uploads/<?= htmlspecialchars($lap['foto']) ?>" alt="<?= htmlspecialchars($lap['nama_lapangan']) ?>"
                             style="width:100%;height:100%;object-fit:cover;transition:transform 0.5s ease;">
                        <?php else: ?>
                        <div style="width:100%;height:100%;background:linear-gradient(135deg,<?= $color ?>,rgba(0,0,0,0.5));display:flex;align-items:center;justify-content:center;">
                            <i class="fas <?= $sportIcon ?>" style="font-size:3rem;color:rgba(255,255,255,0.3);"></i>
                        </div>
                        <?php endif; ?>
                        <div style="position:absolute;inset:0;background:linear-gradient(transparent 50%,rgba(0,0,0,0.7));"></div>
                        <span style="position:absolute;top:12px;right:12px;background:<?= $color ?>;color:#fff;padding:4px 12px;border-radius:50px;font-size:0.72rem;font-weight:700;"><?= $sport ?></span>
                    </div>
                    <div class="card-body" style="padding:16px;">
                        <h6 style="font-weight:800;color:#fff;margin-bottom:6px;"><?= htmlspecialchars($lap['nama_lapangan']) ?></h6>
                        <div style="color:var(--accent-light);font-weight:800;font-size:1rem;">
                            Rp <?= number_format($lap['harga_per_jam'],0,',','.') ?><span style="color:var(--text-muted);font-size:0.8rem;font-weight:400;"> / Jam</span>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        <div class="text-center mt-5">
            <a href="controller/AuthController.php?action=login" class="btn-hero-primary" style="display:inline-block;padding:14px 40px;border-radius:50px;background:linear-gradient(135deg,var(--primary),var(--primary-light));color:#fff;text-decoration:none;font-weight:800;">
                <i class="fas fa-calendar-plus me-2"></i>Booking Lapangan Sekarang
            </a>
        </div>
    </div>
</section>

<?php include 'view/partials/footer.php'; ?>
