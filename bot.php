<?php
// Jalankan melalui CLI: php telegram/bot.php
if (PHP_SAPI !== 'cli') { http_response_code(403); exit("Jalankan bot melalui terminal, bukan browser.\n"); }
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/TelegramService.php';

if (TELEGRAM_BOT_TOKEN === 'ISI_TOKEN_BOTFATHER_DI_SINI') {
    exit("Isi token BotFather terlebih dahulu di config/telegram.php\n");
}
$conn->query("CREATE TABLE IF NOT EXISTS telegram_links (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL UNIQUE,
    chat_id BIGINT NOT NULL UNIQUE,
    linked_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
$conn->query("CREATE TABLE IF NOT EXISTS telegram_link_codes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    code VARCHAR(20) NOT NULL UNIQUE,
    expires_at DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX (user_id), INDEX (expires_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

// Pastikan webhook lama tidak aktif; getUpdates hanya bisa berjalan tanpa webhook.
$webhookStatus = telegramRequest('deleteWebhook', ['drop_pending_updates' => false]);
if (empty($webhookStatus['ok'])) {
    echo "Peringatan saat menonaktifkan webhook: " . ($webhookStatus['description'] ?? 'unknown error') . "\n";
}

$offsetFile = __DIR__ . '/.update_offset';
$offset = is_file($offsetFile) ? (int)file_get_contents($offsetFile) : 0;
echo "SportArena Telegram bot berjalan dengan Long Polling. Tekan Ctrl+C untuk berhenti.\n";

while (true) {
    $updates = telegramRequest('getUpdates', ['offset' => $offset, 'timeout' => 25, 'allowed_updates' => json_encode(['message'])]);
    if (empty($updates['ok'])) {
        echo "Gagal mengambil update: " . ($updates['description'] ?? 'unknown error') . "\n";
        sleep(3);
        continue;
    }
    foreach (($updates['result'] ?? []) as $update) {
        $offset = (int)$update['update_id'] + 1;
        file_put_contents($offsetFile, (string)$offset, LOCK_EX);
        if (empty($update['message']['chat']['id'])) continue;
        $chatId = (string)$update['message']['chat']['id'];
        $text = trim($update['message']['text'] ?? '');
        $menuText = trim($text);
        $menuCommands = [
            '📅 Cek Jadwal' => '/jadwal',
            '📋 Booking Saya' => '/booking',
            '🔗 Hubungkan Akun' => '/hubungkan',
            '🔓 Putuskan Akun' => '/putuskan',
            '❓ Bantuan' => '/bantuan'
        ];
        if (isset($menuCommands[$menuText])) $text = $menuCommands[$menuText];
        $parts = preg_split('/\s+/', $text, 2);
        $command = strtolower(explode('@', $parts[0] ?? '')[0]);
        $arg = trim($parts[1] ?? '');

        if ($command === '/start' || $command === '/bantuan') {
            telegramSendMessage($chatId,
                "<b>SportArena Bot ⚽</b>\n" .
                "Selamat datang! Pilih menu melalui tombol di bawah ini.\n\n" .
                "• <b>Cek Jadwal</b>: lihat ketersediaan lapangan hari ini.\n" .
                "• <b>Booking Saya</b>: lihat riwayat booking akunmu.\n" .
                "• <b>Hubungkan Akun</b>: tautkan akun website ke Telegram.\n" .
                "• <b>Putuskan Akun</b>: lepaskan akun website yang sedang terhubung.\n\n" .
                "Kamu juga bisa memakai /jadwal YYYY-MM-DD atau /link KODE.", true);
        } elseif ($command === '/hubungkan') {
            telegramSendMessage($chatId,
                "<b>Hubungkan akun SportArena</b>\n" .
                "1. Login ke website SportArena.\n" .
                "2. Buka halaman penghubung Telegram dan buat kode.\n" .
                "3. Kirim kode dengan format <code>/link KODE</code>.\n\n" .
                "Kode hanya berlaku 10 menit dan sekali pakai.", true);
        } elseif ($command === '/putuskan') {
            $stmt = $conn->prepare('DELETE FROM telegram_links WHERE chat_id = ?');
            if (!$stmt) {
                telegramSendMessage($chatId, 'Tidak dapat memproses pemutusan akun saat ini. Silakan coba lagi.');
                continue;
            }
            $stmt->bind_param('s', $chatId);
            $stmt->execute();
            $deleted = $stmt->affected_rows;
            $stmt->close();
            if ($deleted > 0) {
                telegramSendMessage($chatId,
                    'Akun website berhasil diputuskan dari Telegram. Untuk memakai akun lain, login ke akun website baru, buat kode penghubung, lalu kirim /link KODE.', true);
            } else {
                telegramSendMessage($chatId,
                    'Belum ada akun website yang terhubung. Pilih Hubungkan Akun untuk menghubungkan akun.', true);
            }
        } elseif ($command === '/link') {
            if ($arg === '') {
                telegramSendMessage($chatId, 'Format: <code>/link KODE</code>. Buat kode terlebih dahulu dari website SportArena.');
                continue;
            }
            $stmt = $conn->prepare('SELECT id, user_id FROM telegram_link_codes WHERE code = ? AND expires_at > NOW() LIMIT 1');
            $stmt->bind_param('s', $arg);
            $stmt->execute();
            $codeRow = $stmt->get_result()->fetch_assoc();
            $stmt->close();
            if (!$codeRow) {
                telegramSendMessage($chatId, 'Kode tidak valid atau sudah kedaluwarsa. Buat kode baru dari website.');
                continue;
            }
            $userId = (int)$codeRow['user_id'];
            $stmt = $conn->prepare('INSERT INTO telegram_links (user_id, chat_id) VALUES (?, ?) ON DUPLICATE KEY UPDATE chat_id = VALUES(chat_id)');
            $stmt->bind_param('is', $userId, $chatId);
            $ok = $stmt->execute();
            $stmt->close();
            if ($ok) {
                $del = $conn->prepare('DELETE FROM telegram_link_codes WHERE user_id = ?');
                $del->bind_param('i', $userId); $del->execute(); $del->close();
                telegramSendMessage($chatId, 'Akun website berhasil dihubungkan! Mulai sekarang kamu akan menerima notifikasi Telegram saat admin mengonfirmasi atau menolak booking. Pilih menu di bawah untuk melihat booking.', true);
            } else telegramSendMessage($chatId, 'Gagal menghubungkan akun. Coba buat kode baru.');
        } elseif ($command === '/jadwal') {
            $date = $arg !== '' ? $arg : date('Y-m-d');
            $dt = DateTime::createFromFormat('Y-m-d', $date);
            if (!$dt || $dt->format('Y-m-d') !== $date) {
                telegramSendMessage($chatId, 'Format tanggal salah. Gunakan <code>/jadwal 2026-11-15</code>.');
                continue;
            }
            $stmt = $conn->prepare("SELECT l.id, l.nama_lapangan, b.jam_mulai
                FROM lapangan l LEFT JOIN bookings b ON b.lapangan_id=l.id AND b.tanggal_booking=? AND b.status NOT IN ('Ditolak','Dibatalkan Otomatis')
                ORDER BY l.id, b.jam_mulai");
            $stmt->bind_param('s', $date); $stmt->execute(); $res = $stmt->get_result();
            $group = [];
            while ($r = $res->fetch_assoc()) {
                $name = $r['nama_lapangan'];
                if (!isset($group[$name])) $group[$name] = [];
                if ($r['jam_mulai']) $group[$name][substr($r['jam_mulai'], 0, 5)] = true;
            }
            $stmt->close();
            $out = "<b>Jadwal SportArena - " . htmlspecialchars($date) . "</b>\n";
            if (!$group) $out .= "Belum ada data lapangan.";
            foreach ($group as $name => $bookedSlots) {
                $out .= "\n\n<b>" . htmlspecialchars($name) . "</b>\n";
                for ($hour = 7; $hour <= 21; $hour++) {
                    $start = sprintf('%02d:00', $hour);
                    $end = sprintf('%02d:00', $hour + 1);
                    $state = isset($bookedSlots[$start]) ? 'PENUH' : 'TERSEDIA';
                    $out .= $start . '-' . $end . ' : ' . $state . "\n";
                }
            }
            $out .= "\nSlot mengikuti jam operasional website (07.00-22.00).";
            telegramSendMessage($chatId, $out, true);
        } elseif ($command === '/booking') {
            $stmt = $conn->prepare('SELECT user_id FROM telegram_links WHERE chat_id = ? LIMIT 1');
            $stmt->bind_param('s', $chatId); $stmt->execute(); $link = $stmt->get_result()->fetch_assoc(); $stmt->close();
            if (!$link) { telegramSendMessage($chatId, 'Akun belum terhubung. Pilih Hubungkan Akun untuk melihat caranya.', true); continue; }
            $uid = (int)$link['user_id'];
            $stmt = $conn->prepare('SELECT b.id, l.nama_lapangan, b.tanggal_booking, b.jam_mulai, b.jam_selesai, b.status FROM bookings b JOIN lapangan l ON l.id=b.lapangan_id WHERE b.user_id=? ORDER BY b.id DESC LIMIT 8');
            $stmt->bind_param('i', $uid); $stmt->execute(); $res = $stmt->get_result();
            $out = '<b>Riwayat booking kamu</b>';
            if ($res->num_rows === 0) $out .= "\nBelum ada booking.";
            while ($r = $res->fetch_assoc()) {
                $out .= "\n\nBK-" . (int)$r['id'] . ' | ' . htmlspecialchars($r['nama_lapangan']) .
                    "\n" . htmlspecialchars($r['tanggal_booking']) . ' ' . substr($r['jam_mulai'],0,5) . '-' . substr($r['jam_selesai'],0,5) .
                    "\nStatus: " . htmlspecialchars($r['status']);
            }
            $stmt->close(); telegramSendMessage($chatId, $out, true);
        } else {
            telegramSendMessage($chatId, 'Perintah tidak dikenali. Silakan pilih salah satu tombol menu di bawah.', true);
        }
    }
}
