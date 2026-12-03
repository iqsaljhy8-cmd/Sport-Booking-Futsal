<?php include __DIR__ . '/../partials/header.php'; ?>

<style>
    .card { transition: transform 0.2s ease-in-out; border-radius: 10px; overflow: hidden; }
    .card:hover { transform: translateY(-3px); box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important; }
    
    .lapangan-img { 
        height: 180px; 
        width: 100%;
        background-color: #e9ecef; 
        display: flex;
        align-items: center;
        justify-content: center;
        color: #6c757d;
        font-weight: bold;
    }
    .lapangan-img img { width: 100%; height: 100%; object-fit: cover; }

    .jadwal-container { max-height: 160px; overflow-y: auto; padding-right: 5px; }
    .jadwal-container::-webkit-scrollbar { width: 6px; }
    .jadwal-container::-webkit-scrollbar-thumb { background: #0d6efd; border-radius: 10px; }
</style>

<div class="d-flex">
    <div class="sidebar col-md-2 p-3">
        <h4 class="text-center mb-4">User Panel</h4>
        <a href="UserController.php?page=dashboard"><i class="fas fa-home"></i> Home</a>
        <a href="BookingController.php?page=sewa" style="background:#3949ab;"><i class="fas fa-futbol"></i> Sewa Lapangan</a>
        <a href="UserController.php?page=riwayat"><i class="fas fa-list"></i> Booking Saya</a>
        <a href="UserController.php?page=profile"><i class="fas fa-user"></i> Profile</a>
        <a href="AuthController.php?action=logout" class="text-danger mt-5"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <div class="main-content col-md-10 bg-light p-4">
        
        <?php if(isset($msg)) echo $msg; ?>

        <h4 class="mb-4">Halo, <span class="text-primary"><?= htmlspecialchars($nama_user) ?></span>! Pilih jadwal mainmu.</h4>
        
        <?php if($jumlah_pending > 0): ?>
            <div class="alert alert-warning border-start border-warning border-4 shadow-sm mb-4">
                <strong>⏳ Booking diproses!</strong> Lo punya <?= $jumlah_pending ?> pesanan yang sedang nunggu konfirmasi admin nih.
            </div>
        <?php endif; ?>

        <?php if($jumlah_notif > 0): ?>
            <div class="alert alert-success border-start border-success border-4 shadow-sm mb-4">
                <h5 class="fw-bold mb-1">🎉 Hore! Lapangan Lo Udah Siap!</h5>
                Ada <strong><?= $jumlah_notif ?></strong> booking yang udah disetujui Admin. Jangan lupa dateng 10 menit lebih awal buat Check In.
            </div>
        <?php endif; ?>

        <div class="card shadow-sm border-0 mb-4 bg-white p-3 border-start border-primary border-4">
            <form method="GET" action="BookingController.php" class="row align-items-end">
                <input type="hidden" name="page" value="sewa">
                <div class="col-md-4 mb-3 mb-md-0">
                    <label class="form-label fw-bold text-primary">Pilih Tanggal Bermain:</label>
                    <input type="date" name="tanggal" class="form-control fw-bold text-primary border-primary" 
                           value="<?= htmlspecialchars($tanggal_pilih) ?>" min="<?= date('Y-m-d') ?>" required>
                </div>
                <div class="col-md-2 mb-3 mb-md-0">
                    <button type="submit" class="btn btn-primary w-100 fw-bold"><i class="fas fa-search"></i> Cek Jadwal</button>
                </div>
                <div class="col-md-6">
                    <small class="text-muted d-block"><i class="fas fa-info-circle text-primary"></i> <b>Keterangan:</b> Tentukan tanggal, lalu klik "Cek Jadwal" untuk menampilkan jam yang masih kosong.</small>
                </div>
            </form>
        </div>

        <div class="row mt-4">
            <?php foreach($lapangans as $lap): ?>
            <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
                
                <form method="POST" action="BookingController.php?page=sewa&tanggal=<?= htmlspecialchars($tanggal_pilih) ?>">
                    <input type="hidden" name="lapangan_id" value="<?= $lap['id'] ?>">
                    <input type="hidden" name="tgl_booking" value="<?= htmlspecialchars($tanggal_pilih) ?>">

                    <div class="card h-100 shadow-sm border-0 bg-white">
                        <div class="lapangan-img">
                            <?php if(!empty($lap['foto'])): ?>
                                <img src="../../uploads/<?= htmlspecialchars($lap['foto']) ?>" onerror="this.src='https://via.placeholder.com/300x200?text=Foto+Lapangan'" alt="<?= htmlspecialchars($lap['nama_lapangan']) ?>">
                            <?php else: ?>
                                [Belum Ada Foto]
                            <?php endif; ?>
                        </div>
                        
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <h5 class="card-title text-primary fw-bold"><?= htmlspecialchars($lap['nama_lapangan']) ?></h5>
                                <span class="badge bg-secondary"><?= strpos(strtolower($lap['nama_lapangan']), 'futsal') !== false ? 'Futsal' : 'Badminton' ?></span>
                            </div>
                            <h6 class="fw-bold mt-2 text-danger">Rp <?= number_format($lap['harga_per_jam'], 0, ',', '.') ?> <span class="text-muted fs-6 fw-normal">/ Jam</span></h6>
                            <hr>
                            
                            <h6 class="fw-bold fs-6 text-primary mb-3">Pilih Jam (<?= date('d M Y', strtotime($tanggal_pilih)) ?>):</h6>
                            
                            <div class="jadwal-container d-flex flex-wrap gap-2">
                                <?php 
                                // $bookingModel is injected from BookingController
                                for($i = 7; $i <= 21; $i++) {
                                    $jam_mulai_view = sprintf("%02d:00", $i); 
                                    $jam_selesai_view = sprintf("%02d:00", $i+1); 
                                    $jam_mulai_db = $jam_mulai_view . ":00";
                                    
                                    $is_booked = $bookingModel->checkSlotBooked($lap['id'], $tanggal_pilih, $jam_mulai_db);

                                    $input_id = "lap_".$lap['id']."_jam_".$i;
                                ?>
                                    <input type="radio" class="btn-check" name="jam_mulai" id="<?= $input_id ?>" value="<?= $jam_mulai_view ?>" <?= $is_booked ? 'disabled' : 'required' ?>>
                                    <label class="btn <?= $is_booked ? 'btn-outline-secondary' : 'btn-outline-primary' ?> btn-sm" for="<?= $input_id ?>">
                                        <?= $jam_mulai_view ?> - <?= $jam_selesai_view ?> <?= $is_booked ? '(Penuh)' : '' ?>
                                    </label>
                                <?php } ?>
                            </div>

                        </div>
                        <div class="card-footer bg-white border-0 pb-3 pt-0 mt-2">
                            <button type="button" class="btn btn-primary w-100 fw-bold btn-booking-trigger" 
                                    onclick="showBookingRules(this.closest('form'))">
                                    <i class="fas fa-check-circle"></i> Booking Jadwal
                                </button>
                        </div>
                    </div>
                </form>

            </div>
            <?php endforeach; ?>
        </div>

    </div>
</div>

<!-- MODAL PERATURAN BOOKING -->
<div class="modal fade" id="modalPeraturan" tabindex="-1" aria-labelledby="modalPeraturanLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content border-0 shadow-lg" style="border-radius:16px;overflow:hidden;">

      <div class="modal-header text-white border-0 py-4" style="background:linear-gradient(135deg,#1a237e,#1565c0);">
        <div>
          <h4 class="modal-title fw-bold mb-1" id="modalPeraturanLabel">
            <i class="fas fa-clipboard-list me-2"></i> Syarat & Ketentuan Booking
          </h4>
          <small class="opacity-75">Baca dan setujui peraturan sebelum melanjutkan booking</small>
        </div>
      </div>

      <div class="modal-body px-4 py-4" style="background:#f8f9fa;">

        <div class="d-flex flex-column gap-3">

          <div class="d-flex gap-3 align-items-start p-3 bg-white rounded-3 shadow-sm">
            <div class="flex-shrink-0 rounded-circle d-flex align-items-center justify-content-center text-white fw-bold"
                 style="width:38px;height:38px;background:#1565c0;font-size:1rem;">1</div>
            <div>
              <h6 class="fw-bold mb-1 text-dark">Pembayaran di Tempat</h6>
              <p class="mb-0 small" style="color:#4a5568;">Pembayaran dilakukan secara tunai atau transfer di kasir lapangan sebelum waktu bermain dimulai. Booking yang belum dibayar dapat dibatalkan oleh admin.</p>
            </div>
          </div>

          <div class="d-flex gap-3 align-items-start p-3 bg-white rounded-3 shadow-sm">
            <div class="flex-shrink-0 rounded-circle d-flex align-items-center justify-content-center text-white fw-bold"
                 style="width:38px;height:38px;background:#1565c0;font-size:1rem;">2</div>
            <div>
              <h6 class="fw-bold mb-1 text-dark">Check-In Wajib Dilakukan</h6>
              <p class="mb-0 small" style="color:#4a5568;">User <strong>wajib melakukan Check-In</strong> melalui aplikasi setelah tiba di lapangan. Check-In sebagai bukti kehadiran dan mengaktifkan waktu bermain Anda.</p>
            </div>
          </div>

          <div class="d-flex gap-3 align-items-start p-3 rounded-3 shadow-sm" style="background:#fff3e0;border-left:4px solid #FF8F00;">
            <div class="flex-shrink-0 rounded-circle d-flex align-items-center justify-content-center text-white fw-bold"
                 style="width:38px;height:38px;background:#FF8F00;font-size:1rem;">3</div>
            <div>
              <h6 class="fw-bold mb-1" style="color:#E65100;">⏰ Pengingat 5 Menit Otomatis</h6>
              <p class="mb-0 small" style="color:#BF360C;">Sistem akan mengirimkan notifikasi pengingat <strong>5 menit sebelum</strong> waktu bermain Anda dimulai. Pastikan Anda sudah berada di area lapangan.</p>
            </div>
          </div>

          <div class="d-flex gap-3 align-items-start p-3 rounded-3 shadow-sm" style="background:#ffebee;border-left:4px solid #c62828;">
            <div class="flex-shrink-0 rounded-circle d-flex align-items-center justify-content-center text-white fw-bold"
                 style="width:38px;height:38px;background:#c62828;font-size:1rem;">4</div>
            <div>
              <h6 class="fw-bold mb-1 text-danger">❌ Pembatalan Otomatis 30 Menit</h6>
              <p class="mb-0 text-danger small">Jika Anda <strong>tidak melakukan Check-In dalam 30 menit</strong> setelah waktu bermain dimulai, booking Anda akan <strong>dibatalkan secara otomatis</strong> dan jadwal akan kembali tersedia untuk umum.</p>
            </div>
          </div>

          <div class="d-flex gap-3 align-items-start p-3 bg-white rounded-3 shadow-sm">
            <div class="flex-shrink-0 rounded-circle d-flex align-items-center justify-content-center text-white fw-bold"
                 style="width:38px;height:38px;background:#1565c0;font-size:1rem;">5</div>
            <div>
              <h6 class="fw-bold mb-1 text-dark">Dilarang Membatalkan Sendiri</h6>
              <p class="mb-0 small" style="color:#4a5568;">Pembatalan booking hanya dapat dilakukan oleh Admin. Hubungi pengelola lapangan minimal <strong>2 jam sebelum</strong> waktu bermain jika ingin membatalkan.</p>
            </div>
          </div>

          <div class="d-flex gap-3 align-items-start p-3 bg-white rounded-3 shadow-sm">
            <div class="flex-shrink-0 rounded-circle d-flex align-items-center justify-content-center text-white fw-bold"
                 style="width:38px;height:38px;background:#1565c0;font-size:1rem;">6</div>
            <div>
              <h6 class="fw-bold mb-1 text-dark">1 Slot = 1 Jam</h6>
              <p class="mb-0 small" style="color:#4a5568;">Setiap booking berlaku untuk <strong>1 jam</strong>. Jika ingin bermain lebih lama, lakukan booking tambahan pada slot jam berikutnya (jika tersedia).</p>
            </div>
          </div>

          <div class="d-flex gap-3 align-items-start p-3 bg-white rounded-3 shadow-sm">
            <div class="flex-shrink-0 rounded-circle d-flex align-items-center justify-content-center text-white fw-bold"
                 style="width:38px;height:38px;background:#1565c0;font-size:1rem;">7</div>
            <div>
              <h6 class="fw-bold mb-1 text-dark">Jaga Kebersihan & Fasilitas</h6>
              <p class="mb-0 small" style="color:#4a5568;">Pengguna bertanggung jawab menjaga kebersihan lapangan dan tidak merusak fasilitas. Kerusakan akibat kelalaian akan dikenakan biaya penggantian.</p>
            </div>
          </div>

          <div class="d-flex gap-3 align-items-start p-3 bg-white rounded-3 shadow-sm">
            <div class="flex-shrink-0 rounded-circle d-flex align-items-center justify-content-center text-white fw-bold"
                 style="width:38px;height:38px;background:#1565c0;font-size:1rem;">8</div>
            <div>
              <h6 class="fw-bold mb-1 text-dark">Pakaian & Perlengkapan Olahraga</h6>
              <p class="mb-0 small" style="color:#4a5568;">Wajib menggunakan pakaian dan sepatu olahraga yang sesuai. Penggunaan sepatu luar/hak tinggi di dalam lapangan <strong>tidak diperbolehkan</strong>.</p>
            </div>
          </div>

        </div>

        <div class="mt-4 p-3 rounded-3 border border-primary bg-white">
          <div class="form-check">
            <input class="form-check-input" type="checkbox" id="checkSetuju" onchange="toggleBtnSetuju(this)">
            <label class="form-check-label fw-bold text-dark" for="checkSetuju">
              Saya telah membaca dan <span class="text-primary">menyetujui seluruh syarat & ketentuan</span> booking di atas.
            </label>
          </div>
        </div>

      </div>

      <div class="modal-footer border-0 bg-white px-4 pb-4 gap-2">
        <button type="button" class="btn btn-outline-secondary fw-bold px-4" data-bs-dismiss="modal">
          <i class="fas fa-times me-1"></i> Batal
        </button>
        <button type="button" class="btn btn-primary fw-bold px-4" id="btnLanjutkanBooking" disabled
                onclick="submitBookingForm()">
          <i class="fas fa-check-circle me-1"></i> Setuju & Lanjutkan Booking
        </button>
      </div>

    </div>
  </div>
</div>

<script>
let _pendingBookingForm = null;

function showBookingRules(form) {
    let selectedSlot = form.querySelector('input[name="jam_mulai"]:checked');
    if (!selectedSlot) {
        Swal.fire({
            icon: 'warning',
            title: 'Pilih Jam Dulu!',
            text: 'Silakan pilih slot jam bermain sebelum melanjutkan.',
            confirmButtonColor: '#1565c0'
        });
        return;
    }
    _pendingBookingForm = form;
    document.getElementById('checkSetuju').checked = false;
    document.getElementById('btnLanjutkanBooking').disabled = true;
    new bootstrap.Modal(document.getElementById('modalPeraturan')).show();
}

function toggleBtnSetuju(checkbox) {
    document.getElementById('btnLanjutkanBooking').disabled = !checkbox.checked;
}

function submitBookingForm() {
    if (_pendingBookingForm) {
        bootstrap.Modal.getInstance(document.getElementById('modalPeraturan')).hide();
        _pendingBookingForm.submit();
    }
}
</script>

<?php include __DIR__ . '/../partials/footer.php'; ?>
