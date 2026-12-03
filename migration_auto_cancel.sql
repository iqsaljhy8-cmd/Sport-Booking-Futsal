-- ============================================================
-- MIGRATION: Auto-Cancel & 5-Minute Reminder Feature
-- Jalankan query ini di phpMyAdmin atau MySQL CLI
-- ============================================================

-- 1. Tambah kolom `checkin_reminder_sent` di tabel bookings
--    (flag agar notifikasi 5 menit tidak dikirim berkali-kali)
ALTER TABLE `bookings` 
  ADD COLUMN `checkin_reminder_sent` TINYINT(1) NOT NULL DEFAULT 0 
  COMMENT '0=belum dikirim reminder, 1=sudah';

-- 2. Tambah kolom `type` di tabel notifications
--    (membedakan jenis notifikasi: info | reminder | auto_cancel)
ALTER TABLE `notifications`
  ADD COLUMN `type` VARCHAR(20) NOT NULL DEFAULT 'info'
  COMMENT 'Jenis notifikasi: info, reminder, auto_cancel';

-- 3. Pastikan status 'Dibatalkan Otomatis' diterima di kolom status bookings
--    (jika kolom status pakai ENUM, update dulu; jika VARCHAR biarkan)
-- ALTER TABLE `bookings` MODIFY COLUMN `status` 
--   ENUM('Pending','Dikonfirmasi','Ditolak','Check In Berhasil','Selesai','Dibatalkan Otomatis') 
--   NOT NULL DEFAULT 'Pending';

-- 4. (Opsional) Index untuk performa polling auto-cancel
CREATE INDEX idx_bookings_status_reminder 
  ON bookings(status, checkin_reminder_sent);

-- ============================================================
-- Selesai. Refresh halaman aplikasi setelah menjalankan ini.
-- ============================================================
