CREATE TABLE IF NOT EXISTS escrow_donations (
    donation_id INT AUTO_INCREMENT PRIMARY KEY,
    supporter_name VARCHAR(120) NOT NULL,
    amount_usd DECIMAL(10, 2) NOT NULL,
    designated_fund VARCHAR(140) NOT NULL,
    payment_method VARCHAR(50) NOT NULL DEFAULT 'PayPal Escrow',
    transaction_ref VARCHAR(60) NOT NULL DEFAULT 'TXN-VERIFIED',
    pledged_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;