# 🔔 Fitur Auto-Cancel & Pengingat 5 Menit

## Cara Kerja
1. **Pengingat 5 Menit** — Ketika jam booking user tinggal 5 menit lagi, sistem otomatis mengirim notifikasi toast oranye ke user: *"⏰ 5 menit lagi waktu bermain Anda akan dimulai di [Lapangan]! Segera menuju ke lapangan."*

2. **Auto-Cancel 30 Menit** — Jika user tidak melakukan Check In hingga 30 menit setelah jam mulai:
   - Status booking berubah jadi **Dibatalkan Otomatis**
   - Jadwal **kembali tersedia** untuk dipesan user lain
   - User menerima notifikasi merah: *"⚠️ Anda sudah melewatkan 30 menit waktu bermain Anda..."*
   - Admin menerima notifikasi merah: *"🚨 [Nama User] sudah melewati 30 menit waktu bermainnya..."*

## Cara Pasang (Setup)
1. Jalankan file `migration_auto_cancel.sql` di phpMyAdmin / MySQL CLI
2. Upload semua file ke server (replace existing)
3. Selesai — fitur berjalan otomatis (real-time polling setiap 15 detik)

## File yang Diubah/Ditambah
- `ajax/auto_cancel.php` ← **BARU** — Engine pengecekan jadwal
- `ajax/notif_user.php` ← Updated (tambah field `type`)
- `ajax/notif_admin.php` ← Updated (tambah field `type`)
- `assets/js/script.js` ← Updated (polling + toast warna berbeda)
- `user/riwayat.php` ← Updated (badge & label "Melewati 30 Menit")
- `admin/bookings.php` ← Updated (badge berwarna per status)
- `database/migration_auto_cancel.sql` ← **BARU** — SQL migration

## Database (kolom baru)
- `bookings.checkin_reminder_sent` TINYINT — flag reminder 5 menit sudah terkirim
- `notifications.type` VARCHAR — tipe notif: `info` | `reminder` | `auto_cancel`
