<?php
require_once __DIR__ . '/../config/telegram.php';

function telegramRequest($method, $params = []) {
    if (TELEGRAM_BOT_TOKEN === 'ISI_TOKEN_BOTFATHER_DI_SINI' || TELEGRAM_BOT_TOKEN === '') {
        return ['ok' => false, 'description' => 'Token Telegram belum diisi di config/telegram.php'];
    }
    $url = 'https://api.telegram.org/bot' . TELEGRAM_BOT_TOKEN . '/' . $method;
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $params,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_TIMEOUT => 40,
    ]);
    $response = curl_exec($ch);
    $error = curl_error($ch);
    curl_close($ch);
    if ($response === false) return ['ok' => false, 'description' => $error];
    $decoded = json_decode($response, true);
    return is_array($decoded) ? $decoded : ['ok' => false, 'description' => 'Respons Telegram tidak valid'];
}

function telegramMainKeyboard() {
    return json_encode([
        'keyboard' => [
            [['text' => '📅 Cek Jadwal'], ['text' => '📋 Booking Saya']],
            [['text' => '🔗 Hubungkan Akun'], ['text' => '🔓 Putuskan Akun']],
            [['text' => '❓ Bantuan']]
        ],
        'resize_keyboard' => true,
        'is_persistent' => true,
        'input_field_placeholder' => 'Pilih menu SportArena'
    ], JSON_UNESCAPED_UNICODE);
}

function telegramSendMessage($chatId, $message, $withKeyboard = false) {
    if (!$chatId) return false;
    $params = [
        'chat_id' => $chatId,
        'text' => $message,
        'parse_mode' => 'HTML',
        'disable_web_page_preview' => true
    ];
    if ($withKeyboard) $params['reply_markup'] = telegramMainKeyboard();
    $result = telegramRequest('sendMessage', $params);
    return !empty($result['ok']);
}

function telegramNotifyUser($conn, $userId, $message) {
    $stmt = $conn->prepare('SELECT chat_id FROM telegram_links WHERE user_id = ? LIMIT 1');
    if (!$stmt) return false;
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return $row ? telegramSendMessage($row['chat_id'], $message) : false;
}
