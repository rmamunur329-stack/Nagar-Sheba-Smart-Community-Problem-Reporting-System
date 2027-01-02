-- Only for a nagar_sheba database that was imported before referral codes.
-- It adds one table and does not change any existing data.
USE nagar_sheba;

-- Referral codes that let a new admin register.
CREATE TABLE IF NOT EXISTS admin_invites (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(12) NOT NULL UNIQUE,
    created_by INT NULL,
    expires_at DATETIME NOT NULL,
    used_by INT NULL,
    used_at DATETIME NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (used_by) REFERENCES users(id) ON DELETE SET NULL
);
