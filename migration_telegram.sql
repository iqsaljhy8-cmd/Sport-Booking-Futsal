-- Jalankan sekali pada database sport_booking melalui phpMyAdmin.
CREATE TABLE IF NOT EXISTS telegram_links (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL UNIQUE,
    chat_id BIGINT NOT NULL UNIQUE,
    linked_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_telegram_user (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS telegram_link_codes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    code VARCHAR(20) NOT NULL UNIQUE,
    expires_at DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_telegram_code_user (user_id),
    INDEX idx_telegram_code_expiry (expires_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
