-- 008_login_throttle.sql
-- R2b: throttle login berbasis DB (idempoten, MySQL/MariaDB).
CREATE TABLE IF NOT EXISTS login_throttle (
  id INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  identifier VARCHAR(190) NOT NULL,
  ip VARCHAR(45) NOT NULL,
  fail_count INT(11) NOT NULL DEFAULT 0,
  lock_level INT(11) NOT NULL DEFAULT 0,
  locked_until DATETIME NULL DEFAULT NULL,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_throttle (identifier, ip)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;