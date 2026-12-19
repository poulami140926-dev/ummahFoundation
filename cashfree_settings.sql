CREATE TABLE IF NOT EXISTS cashfree_settings (
    id TINYINT UNSIGNED NOT NULL PRIMARY KEY,
    app_id VARCHAR(255) NOT NULL,
    secret_key VARCHAR(512) NOT NULL,
    environment ENUM('sandbox', 'production') NOT NULL DEFAULT 'sandbox',
    site_url VARCHAR(2048) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO cashfree_settings (
    id,
    app_id,
    secret_key,
    environment,
    site_url
) VALUES (
    1,
    '',
    '',
    'sandbox',
    ''
);
