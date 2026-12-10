<?php
// STYLE X STUDIO — XAMPP database connection and safe schema upgrades.
if (session_status() === PHP_SESSION_NONE) { session_start(); }
$host = 'localhost';
$dbname = 'style_x_studio';
$dbuser = 'root';
$dbpass = ''; // XAMPP default: blank password
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $dbuser, $dbpass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    exit('Unable to connect to STYLE X STUDIO database. Start MySQL in XAMPP and confirm the style_x_studio database exists.');
}

// Upgrade older databases automatically. Every check is safe to run repeatedly.
function sx_ensure_column(PDO $pdo, string $table, string $column, string $definition): void {
    $check = $pdo->prepare("SHOW COLUMNS FROM `$table` LIKE ?");
    $check->execute([$column]);
    if (!$check->fetch()) { $pdo->exec("ALTER TABLE `$table` ADD COLUMN `$column` $definition"); }
}
try {
    sx_ensure_column($pdo, 'products', 'department', "VARCHAR(20) NOT NULL DEFAULT 'unisex'");
    // Older product tables may not have the active flag used by the shop/cart pages.
    sx_ensure_column($pdo, 'products', 'active', 'TINYINT(1) NOT NULL DEFAULT 1');
    // Repair catalogue department assignments for the bundled 100-photo collection.
    // Images 001-045 are men's products, 046-090 women's products, and 091-100 kids' products.
    $pdo->exec("UPDATE products SET department='men' WHERE image REGEXP 'uploads/products/product_0*(0[1-9]|[1-3][0-9]|4[0-5])\\.jpg$'");
    $pdo->exec("UPDATE products SET department='women' WHERE image REGEXP 'uploads/products/product_0*(4[6-9]|[5-8][0-9]|90)\\.jpg$'");
    $pdo->exec("UPDATE products SET department='kids' WHERE image REGEXP 'uploads/products/product_0*(9[1-9]|100)\\.jpg$'");
    // The old os.jpg file shows a women's outfit; keep it out of the Men department.
    $pdo->exec("UPDATE products SET department='women' WHERE image IN ('os.jpg','uploads/os.jpg')");
    // Keep the original six starter streetwear products in Men on older installs.
    $pdo->exec("UPDATE products SET department='men' WHERE name IN ('Essential Black Tee','Redline Oversized Tee','Urban Hoodie','Classic Street Jacket','Everyday Cargo Pants','Premium White Tee')");
    sx_ensure_column($pdo, 'products', 'sale_price', 'DECIMAL(10,2) NULL DEFAULT NULL');
    sx_ensure_column($pdo, 'products', 'cost_price', 'DECIMAL(10,2) NULL DEFAULT NULL');
    $pdo->exec("CREATE TABLE IF NOT EXISTS cart_items (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        user_id INT UNSIGNED NOT NULL,
        product_id INT UNSIGNED NOT NULL,
        size VARCHAR(10) NOT NULL DEFAULT 'M',
        quantity INT UNSIGNED NOT NULL DEFAULT 1,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY user_product (user_id, product_id),
        CONSTRAINT fk_cart_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        CONSTRAINT fk_cart_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
    ) ENGINE=InnoDB");
    sx_ensure_column($pdo, 'cart_items', 'size', "VARCHAR(10) NOT NULL DEFAULT 'M'");
    sx_ensure_column($pdo, 'orders', 'payment_method', "ENUM('COD','UPI') NOT NULL DEFAULT 'COD'");
    sx_ensure_column($pdo, 'order_items', 'size', "VARCHAR(10) NOT NULL DEFAULT 'M'");
    sx_ensure_column($pdo, 'order_items', 'cost_price', 'DECIMAL(10,2) NULL DEFAULT NULL');
    $pdo->exec("CREATE TABLE IF NOT EXISTS store_settings (
        setting_key VARCHAR(64) PRIMARY KEY,
        setting_value VARCHAR(255) NOT NULL,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB");
    $pdo->exec("INSERT IGNORE INTO store_settings (setting_key, setting_value) VALUES ('default_profit_margin', '30')");
    $pdo->exec("CREATE TABLE IF NOT EXISTS contact_messages (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        user_id INT UNSIGNED NULL,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(190) NOT NULL,
        subject VARCHAR(200) NOT NULL,
        message TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_contact_email (email),
        CONSTRAINT fk_contact_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
    ) ENGINE=InnoDB");
} catch (PDOException $e) {
    // Keep the original database intact; the page that needs a missing feature will report it.
}
function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function require_login() { if (empty($_SESSION['user_id'])) { header('Location: login.php'); exit; } }
?>
