-- STYLE X STUDIO: fix Men/Women/Kids assignments for the bundled 100-photo catalogue.
-- Import this file in phpMyAdmin after selecting the style_x_studio database.
USE style_x_studio;
ALTER TABLE products ADD COLUMN IF NOT EXISTS department VARCHAR(20) NOT NULL DEFAULT 'unisex';
ALTER TABLE products ADD COLUMN IF NOT EXISTS active TINYINT(1) NOT NULL DEFAULT 1;
UPDATE products SET department='men' WHERE image REGEXP 'uploads/products/product_0*(0[1-9]|[1-3][0-9]|4[0-5])\\.jpg$';
UPDATE products SET department='women' WHERE image REGEXP 'uploads/products/product_0*(4[6-9]|[5-8][0-9]|90)\\.jpg$';
UPDATE products SET department='kids' WHERE image REGEXP 'uploads/products/product_0*(9[1-9]|100)\\.jpg$';
UPDATE products SET department='men' WHERE name IN ('Essential Black Tee','Redline Oversized Tee','Urban Hoodie','Classic Street Jacket','Everyday Cargo Pants','Premium White Tee');
-- Replace the old women's-model photo used by the legacy Essential Black Tee entry.
UPDATE products SET image='uploads/products/product_001.jpg' WHERE name='Essential Black Tee' AND (image='' OR image='black tee.jpg' OR image='uploads/black tee.jpg');
UPDATE products SET department='women' WHERE image IN ('os.jpg','uploads/os.jpg');
