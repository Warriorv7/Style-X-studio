-- Optional manual upgrade for older STYLE X STUDIO databases.
-- The latest config.php now adds these columns automatically on first page load.
USE style_x_studio;
ALTER TABLE products ADD COLUMN department VARCHAR(20) NOT NULL DEFAULT 'unisex';
ALTER TABLE products ADD COLUMN sale_price DECIMAL(10,2) NULL DEFAULT NULL;
UPDATE products SET department='men' WHERE LOWER(CONCAT(name,' ',category)) REGEXP 'mens|men|cargo|hoodie|streetwear|jacket|oversize|baggy';
UPDATE products SET department='women' WHERE LOWER(CONCAT(name,' ',category)) REGEXP 'women|womens|girl|ladies';
