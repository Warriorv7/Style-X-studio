CREATE DATABASE IF NOT EXISTS style_x_studio CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE style_x_studio;

CREATE TABLE IF NOT EXISTS users (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 role ENUM('customer','admin') NOT NULL DEFAULT 'customer',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS products (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(160) NOT NULL,
 category VARCHAR(80) NOT NULL DEFAULT 'Streetwear',
 description TEXT NULL,
 price DECIMAL(10,2) NOT NULL,
 image VARCHAR(255) NOT NULL DEFAULT '',
 stock INT UNSIGNED NOT NULL DEFAULT 10,
 active TINYINT(1) NOT NULL DEFAULT 1,
 department VARCHAR(20) NOT NULL DEFAULT 'unisex',
 sale_price DECIMAL(10,2) NULL DEFAULT NULL,
 cost_price DECIMAL(10,2) NULL DEFAULT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS orders (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 user_id INT UNSIGNED NOT NULL,
 customer_name VARCHAR(100) NOT NULL,
 phone VARCHAR(30) NOT NULL,
 address TEXT NOT NULL,
 total DECIMAL(10,2) NOT NULL,
 payment_method ENUM('COD','UPI') NOT NULL DEFAULT 'COD',
 status ENUM('Pending','Confirmed','Shipped','Delivered','Cancelled') NOT NULL DEFAULT 'Pending',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_orders_user FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS order_items (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 order_id INT UNSIGNED NOT NULL,
 product_id INT UNSIGNED NULL,
 product_name VARCHAR(160) NOT NULL,
 price DECIMAL(10,2) NOT NULL,
 cost_price DECIMAL(10,2) NULL DEFAULT NULL,
 quantity INT UNSIGNED NOT NULL,
 size VARCHAR(10) NOT NULL DEFAULT 'M',
 CONSTRAINT fk_items_order FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
 CONSTRAINT fk_items_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
) ENGINE=InnoDB;

INSERT INTO products (name,category,description,price,image,stock,department) VALUES
('Essential Black Tee','T-Shirts','Everyday fit with a clean minimal look.',499,'',20,'men'),
('Redline Oversized Tee','T-Shirts','Relaxed streetwear silhouette.',699,'',15,'men'),
('Urban Hoodie','Hoodies','A comfortable layer for cooler days.',1299,'',10,'men'),
('Classic Street Jacket','Jackets','A statement layer for your daily rotation.',1899,'',8,'men'),
('Everyday Cargo Pants','Pants','Utility-inspired everyday style.',999,'',12,'men'),
('Premium White Tee','T-Shirts','Minimal staple for any wardrobe.',549,'',20,'men');

CREATE TABLE IF NOT EXISTS cart_items (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, user_id INT UNSIGNED NOT NULL, product_id INT UNSIGNED NOT NULL, size VARCHAR(10) NOT NULL DEFAULT 'M', quantity INT UNSIGNED NOT NULL DEFAULT 1, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, UNIQUE KEY user_product (user_id, product_id), FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE, FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE) ENGINE=InnoDB;


CREATE TABLE IF NOT EXISTS contact_messages (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 user_id INT UNSIGNED NULL,
 name VARCHAR(100) NOT NULL,
 email VARCHAR(190) NOT NULL,
 subject VARCHAR(200) NOT NULL,
 message TEXT NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 INDEX idx_contact_email (email),
 CONSTRAINT fk_contact_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS store_settings (
 setting_key VARCHAR(64) PRIMARY KEY,
 setting_value VARCHAR(255) NOT NULL,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT IGNORE INTO store_settings (setting_key, setting_value) VALUES ('default_profit_margin', '30');
