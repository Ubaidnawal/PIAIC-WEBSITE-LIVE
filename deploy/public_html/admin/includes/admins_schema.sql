-- ============================================================
--  Multi-Admin Database Schema
--  Run once in phpMyAdmin on the database used by db_connect.php
--  (default: gmail_website)
-- ============================================================

CREATE TABLE IF NOT EXISTS admins (
    id            INT UNSIGNED     NOT NULL AUTO_INCREMENT,
    username      VARCHAR(50)      NOT NULL,
    password_hash VARCHAR(255)     NOT NULL,
    role          ENUM('Super Admin','Admin','Manager','Staff') NOT NULL DEFAULT 'Staff',
    status        ENUM('Active','Inactive') NOT NULL DEFAULT 'Active',
    created_at    TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_admins_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
--  Seed your first Super Admin (VERY IMPORTANT).
--  Generate a hash first, e.g. with this small PHP snippet:
--
--  <?php echo password_hash('YourStrongPassword123!', PASSWORD_DEFAULT); ?>
--
--  Then replace PASSWORD_HASH below and run:
--  INSERT INTO admins (username, password_hash, role, status)
--  VALUES ('superadmin', 'PASSWORD_HASH', 'Super Admin', 'Active');
-- ------------------------------------------------------------

-- ------------------------------------------------------------
--  Login brute-force protection table (created automatically by
--  login.php on first use — shown here for reference)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS login_attempts (
    id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
    username     VARCHAR(50)  NOT NULL,
    ip           VARCHAR(45)  NOT NULL,
    attempted_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_login_attempts (username, ip, attempted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Role / permission levels (see admin/includes/permissions.php):
--   Super Admin = 4  (full access, manages admins)
--   Admin       = 3  (add/edit/delete products & orders)
--   Manager     = 2  (update order/complaint/contact status, reports)
--   Staff       = 1  (view data only)
