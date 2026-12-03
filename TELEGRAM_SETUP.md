# SportArena – Pembaruan Notifikasi Telegram

## Apa yang diperbarui
1. Saat admin menekan **Acc** atau **Tolak**, sistem mengambil detail booking yang masih berstatus `Pending`.
2. Status booking diperbarui di database.
3. Notifikasi website tetap disimpan melalui tabel `notifications`.
4. Jika akun pengguna sudah terhubung ke Telegram, bot mengirim notifikasi yang memuat ID booking, nama lapangan, tanggal, jam, dan status.
5. Notifikasi Telegram tidak menghalangi proses website jika pengguna belum menghubungkan Telegram atau Telegram sedang tidak bisa diakses.
6. Status hanya diproses sekali dari `Pending`, sehingga klik ulang tidak mengirim notifikasi duplikat.

## PENTING – keamanan token
ZIP yang kamu unggah berisi token bot Telegram asli. Demi keamanan, token tersebut sengaja diganti placeholder pada ZIP revisi.
**Sebelum menjalankan bot, buka `config/telegram.php` dan masukkan TOKEN BARU** yang dibuat melalui BotFather. Cabut/revoke token lama melalui BotFather. Jangan pernah membagikan token baru.

Contoh konfigurasi:
```php
define('TELEGRAM_BOT_TOKEN', 'TOKEN_BARU_DARI_BOTFATHER');
```
Jangan gunakan teks contoh tersebut sebagai token.

## Cara memasang
1. Hentikan proses bot yang sedang berjalan dengan `Ctrl + C`.
2. Ekstrak ZIP revisi.
3. Salin folder `sport_booking_mvc2` ke `C:\xampp\htdocs\` dan izinkan penggantian file.
   - Jika proyek sudah ada di `C:\xampp\htdocs\sport_booking_mvc2`, lebih aman salin file/folder dari ZIP ke folder proyek yang sama.
4. Pastikan `config/db.php` masih mengarah ke database `sport_booking`.
5. Isi token baru di `config/telegram.php`.
6. Jalankan Apache dan MySQL di XAMPP.
7. Jalankan `telegram/run_bot.bat`. Biarkan jendela CMD tetap terbuka.
8. Buka bot Telegram, tekan `/start`.

## Cara menguji notifikasi
1. Login ke website dengan akun pengguna.
2. Buka halaman penghubung Telegram: `http://localhost/sport_booking_mvc2/controller/TelegramController.php`.
3. Tekan **Buat Kode Penghubung**.
4. Kirim kode ke bot dengan format `/link KODE`.
5. Pastikan bot membalas bahwa akun berhasil dihubungkan.
6. Buat booking baru dari akun pengguna sehingga statusnya `Pending`.
7. Login sebagai admin, buka **Kelola Booking**, lalu tekan **Acc** atau **Tolak** pada booking tersebut.
8. Periksa chat Telegram yang sudah dihubungkan. Notifikasi berisi detail booking dan status seharusnya masuk.

## Catatan
- Fitur ini memakai Long Polling, bukan webhook. Tidak perlu Cloudflare Tunnel atau domain publik.
- Bot hanya menerima pesan saat `run_bot.bat` berjalan.
- Jalankan satu proses bot saja.
- Telegram tidak bisa mengirim pesan pribadi ke pengguna sebelum pengguna menekan Start/mengirim pesan kepada bot.
- Pengguna harus menghubungkan akun website dengan Telegram terlebih dahulu.
- File `config/telegram.php` berisi rahasia. Jangan unggah ke publik.
