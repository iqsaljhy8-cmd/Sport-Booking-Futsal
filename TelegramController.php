<?php
require_once __DIR__ . '/../config/db.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: AuthController.php?action=login');
    exit;
}
$conn->query("CREATE TABLE IF NOT EXISTS telegram_link_codes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    code VARCHAR(20) NOT NULL UNIQUE,
    expires_at DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX (user_id), INDEX (expires_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
$conn->query("CREATE TABLE IF NOT EXISTS telegram_links (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL UNIQUE,
    chat_id BIGINT NOT NULL UNIQUE,
    linked_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
$userId = (int)$_SESSION['user_id'];
$code = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = strtoupper(bin2hex(random_bytes(4)));
    $stmt = $conn->prepare('DELETE FROM telegram_link_codes WHERE user_id = ?');
    $stmt->bind_param('i', $userId); $stmt->execute(); $stmt->close();
    $stmt = $conn->prepare('INSERT INTO telegram_link_codes (user_id, code, expires_at) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 10 MINUTE))');
    $stmt->bind_param('is', $userId, $code); $stmt->execute(); $stmt->close();
}
$stmt = $conn->prepare('SELECT chat_id FROM telegram_links WHERE user_id = ? LIMIT 1');
$stmt->bind_param('i', $userId); $stmt->execute(); $linked = $stmt->get_result()->fetch_assoc(); $stmt->close();
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Hubungkan Telegram - SportArena</title><style>body{font-family:Arial,sans-serif;background:#f4f6f8;margin:0;padding:30px;color:#222}.card{max-width:560px;margin:40px auto;background:#fff;padding:28px;border-radius:14px;box-shadow:0 4px 20px #0001}button{background:#1687d9;color:white;border:0;padding:12px 18px;border-radius:8px;cursor:pointer}.code{font-size:28px;font-weight:bold;letter-spacing:3px;background:#eef5ff;padding:14px;border-radius:8px;text-align:center}a{color:#1687d9}</style></head><body><div class="card"><h2>Hubungkan Telegram SportArena</h2>
<?php if ($linked): ?><p>Status: <b style="color:green">Sudah terhubung</b></p><p>Chat ID Telegram: <?= htmlspecialchars((string)$linked['chat_id']) ?></p><?php else: ?><p>Status: Belum terhubung.</p><?php endif; ?>
<form method="post"><button type="submit">Buat Kode Penghubung</button></form>
<?php if ($code): ?><p>Kirim kode berikut ke bot Telegram:</p><div class="code"><?= htmlspecialchars($code) ?></div><p>Buka bot kamu lalu kirim: <b>/link <?= htmlspecialchars($code) ?></b></p><p>Kode berlaku selama 10 menit.</p><?php endif; ?>
<p><a href="UserController.php">Kembali ke dashboard</a></p></div></body></html>
