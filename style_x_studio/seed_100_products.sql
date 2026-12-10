-- STYLE X STUDIO: 50-product catalogue (20 men, 20 women, 10 kids).
-- Import this file in phpMyAdmin after selecting the style_x_studio database.
USE style_x_studio;
ALTER TABLE products ADD COLUMN IF NOT EXISTS department VARCHAR(20) NOT NULL DEFAULT 'unisex';
ALTER TABLE products ADD COLUMN IF NOT EXISTS active TINYINT(1) NOT NULL DEFAULT 1;
ALTER TABLE products ADD COLUMN IF NOT EXISTS sale_price DECIMAL(10,2) NULL DEFAULT NULL;
SET @sx_remaining := 999;

INSERT INTO products (name,category,description,price,image,stock,department,active)
SELECT 'Essential Cotton Crew Tee','T-Shirts','Essential Cotton Crew Tee. A STYLE X STUDIO men collection essential, selected for everyday comfort and easy styling.',536,'uploads/products/product_001.jpg',20,'men',1
WHERE @sx_remaining > 0
AND NOT EXISTS (SELECT 1 FROM products WHERE name='Essential Cotton Crew Tee' OR image='uploads/products/product_001.jpg');
SET @sx_remaining := @sx_remaining - ROW_COUNT();

INSERT INTO products (name,category,description,price,image,stock,department,active)
SELECT 'Premium White Oversized Tee','T-Shirts','Premium White Oversized Tee. A STYLE X STUDIO men collection essential, selected for everyday comfort and easy styling.',673,'uploads/products/product_002.jpg',20,'men',1
WHERE @sx_remaining > 0
AND NOT EXISTS (SELECT 1 FROM products WHERE name='Premium White Oversized Tee' OR image='uploads/products/product_002.jpg');
SET @sx_remaining := @sx_remaining - ROW_COUNT();

INSERT INTO products (name,category,description,price,image,stock,department,active)
SELECT 'Forest Green Polo','Polos','Forest Green Polo. A STYLE X STUDIO men collection essential, selected for everyday comfort and easy styling.',810,'uploads/products/product_003.jpg',20,'men',1
WHERE @sx_remaining > 0
AND NOT EXISTS (SELECT 1 FROM products WHERE name='Forest Green Polo' OR image='uploads/products/product_003.jpg');
SET @sx_remaining := @sx_remaining - ROW_COUNT();

INSERT INTO products (name,category,description,price,image,stock,department,active)
SELECT 'Sand Relaxed Oxford Shirt','Shirts','Sand Relaxed Oxford Shirt. A STYLE X STUDIO men collection essential, selected for everyday comfort and easy styling.',947,'uploads/products/product_004.jpg',20,'men',1
WHERE @sx_remaining > 0
AND NOT EXISTS (SELECT 1 FROM products WHERE name='Sand Relaxed Oxford Shirt' OR image='uploads/products/product_004.jpg');
SET @sx_remaining := @sx_remaining - ROW_COUNT();

INSERT INTO products (name,category,description,price,image,stock,department,active)
SELECT 'Black Button-Down Shirt','Shirts','Black Button-Down Shirt. A STYLE X STUDIO men collection essential, selected for everyday comfort and easy styling.',1084,'uploads/products/product_005.jpg',20,'men',1
WHERE @sx_remaining > 0
AND NOT EXISTS (SELECT 1 FROM products WHERE name='Black Button-Down Shirt' OR image='uploads/products/product_005.jpg');
SET @sx_remaining := @sx_remaining - ROW_COUNT();

INSERT INTO products (name,category,description,price,image,stock,department,active)
SELECT 'Burgundy Everyday Tee','T-Shirts','Burgundy Everyday Tee. A STYLE X STUDIO men collection essential, selected for everyday comfort and easy styling.',1221,'uploads/products/product_006.jpg',20,'men',1
WHERE @sx_remaining > 0
AND NOT EXISTS (SELECT 1 FROM products WHERE name='Burgundy Everyday Tee' OR image='uploads/products/product_006.jpg');
SET @sx_remaining := @sx_remaining - ROW_COUNT();

INSERT INTO products (name,category,description,price,image,stock,department,active)
SELECT 'Contrast Sleeve Sports Tee','T-Shirts','Contrast Sleeve Sports Tee. A STYLE X STUDIO men collection essential, selected for everyday comfort and easy styling.',1358,'uploads/products/product_007.jpg',20,'men',1
WHERE @sx_remaining > 0
AND NOT EXISTS (SELECT 1 FROM products WHERE name='Contrast Sleeve Sports Tee' OR image='uploads/products/product_007.jpg');
SET @sx_remaining := @sx_remaining - ROW_COUNT();

INSERT INTO products (name,category,description,price,image,stock,department,active)
SELECT 'Navy Pullover Hoodie','Hoodies','Navy Pullover Hoodie. A STYLE X STUDIO men collection essential, selected for everyday comfort and easy styling.',1495,'uploads/products/product_008.jpg',20,'men',1
WHERE @sx_remaining > 0
AND NOT EXISTS (SELECT 1 FROM products WHERE name='Navy Pullover Hoodie' OR image='uploads/products/product_008.jpg');
SET @sx_remaining := @sx_remaining - ROW_COUNT();

INSERT INTO products (name,category,description,price,image,stock,department,active)
SELECT 'Grey Relaxed Hoodie','Hoodies','Grey Relaxed Hoodie. A STYLE X STUDIO men collection essential, selected for everyday comfort and easy styling.',1632,'uploads/products/product_009.jpg',20,'men',1
WHERE @sx_remaining > 0
AND NOT EXISTS (SELECT 1 FROM products WHERE name='Grey Relaxed Hoodie' OR image='uploads/products/product_009.jpg');
SET @sx_remaining := @sx_remaining - ROW_COUNT();

INSERT INTO products (name,category,description,price,image,stock,department,active)
SELECT 'Deep Green Crew Sweatshirt','Sweatshirts','Deep Green Crew Sweatshirt. A STYLE X STUDIO men collection essential, selected for everyday comfort and easy styling.',1769,'uploads/products/product_010.jpg',20,'men',1
WHERE @sx_remaining > 0
AND NOT EXISTS (SELECT 1 FROM products WHERE name='Deep Green Crew Sweatshirt' OR image='uploads/products/product_010.jpg');
SET @sx_remaining := @sx_remaining - ROW_COUNT();

INSERT INTO products (name,category,description,price,image,stock,department,active)
SELECT 'Striped Knit Sweater','Sweaters','Striped Knit Sweater. A STYLE X STUDIO men collection essential, selected for everyday comfort and easy styling.',1906,'uploads/products/product_011.jpg',20,'men',1
WHERE @sx_remaining > 0
AND NOT EXISTS (SELECT 1 FROM products WHERE name='Striped Knit Sweater' OR image='uploads/products/product_011.jpg');
SET @sx_remaining := @sx_remaining - ROW_COUNT();

INSERT INTO products (name,category,description,price,image,stock,department,active)
SELECT 'Mocha Casual Tee','T-Shirts','Mocha Casual Tee. A STYLE X STUDIO men collection essential, selected for everyday comfort and easy styling.',2043,'uploads/products/product_012.jpg',20,'men',1
WHERE @sx_remaining > 0
AND NOT EXISTS (SELECT 1 FROM products WHERE name='Mocha Casual Tee' OR image='uploads/products/product_012.jpg');
SET @sx_remaining := @sx_remaining - ROW_COUNT();

INSERT INTO products (name,category,description,price,image,stock,department,active)
SELECT 'Sky Blue Formal Shirt','Shirts','Sky Blue Formal Shirt. A STYLE X STUDIO men collection essential, selected for everyday comfort and easy styling.',480,'uploads/products/product_013.jpg',20,'men',1
WHERE @sx_remaining > 0
AND NOT EXISTS (SELECT 1 FROM products WHERE name='Sky Blue Formal Shirt' OR image='uploads/products/product_013.jpg');
SET @sx_remaining := @sx_remaining - ROW_COUNT();

INSERT INTO products (name,category,description,price,image,stock,department,active)
SELECT 'Black Piped Polo','Polos','Black Piped Polo. A STYLE X STUDIO men collection essential, selected for everyday comfort and easy styling.',617,'uploads/products/product_014.jpg',20,'men',1
WHERE @sx_remaining > 0
AND NOT EXISTS (SELECT 1 FROM products WHERE name='Black Piped Polo' OR image='uploads/products/product_014.jpg');
SET @sx_remaining := @sx_remaining - ROW_COUNT();

INSERT INTO products (name,category,description,price,image,stock,department,active)
SELECT 'Green Check Flannel Shirt','Shirts','Green Check Flannel Shirt. A STYLE X STUDIO men collection essential, selected for everyday comfort and easy styling.',754,'uploads/products/product_015.jpg',20,'men',1
WHERE @sx_remaining > 0
AND NOT EXISTS (SELECT 1 FROM products WHERE name='Green Check Flannel Shirt' OR image='uploads/products/product_015.jpg');
SET @sx_remaining := @sx_remaining - ROW_COUNT();

INSERT INTO products (name,category,description,price,image,stock,department,active)
SELECT 'White Graphic Tee','T-Shirts','White Graphic Tee. A STYLE X STUDIO men collection essential, selected for everyday comfort and easy styling.',891,'uploads/products/product_016.jpg',20,'men',1
WHERE @sx_remaining > 0
AND NOT EXISTS (SELECT 1 FROM products WHERE name='White Graphic Tee' OR image='uploads/products/product_016.jpg');
SET @sx_remaining := @sx_remaining - ROW_COUNT();

INSERT INTO products (name,category,description,price,image,stock,department,active)
SELECT 'Olive Utility Cargo Pants','Pants','Olive Utility Cargo Pants. A STYLE X STUDIO men collection essential, selected for everyday comfort and easy styling.',1028,'uploads/products/product_017.jpg',20,'men',1
WHERE @sx_remaining > 0
AND NOT EXISTS (SELECT 1 FROM products WHERE name='Olive Utility Cargo Pants' OR image='uploads/products/product_017.jpg');
SET @sx_remaining := @sx_remaining - ROW_COUNT();

INSERT INTO products (name,category,description,price,image,stock,department,active)
SELECT 'Black Wide-Leg Trousers','Pants','Black Wide-Leg Trousers. A STYLE X STUDIO men collection essential, selected for everyday comfort and easy styling.',1165,'uploads/products/product_018.jpg',20,'men',1
WHERE @sx_remaining > 0
AND NOT EXISTS (SELECT 1 FROM products WHERE name='Black Wide-Leg Trousers' OR image='uploads/products/product_018.jpg');
SET @sx_remaining := @sx_remaining - ROW_COUNT();

INSERT INTO products (name,category,description,price,image,stock,department,active)
SELECT 'Light Wash Straight Jeans','Jeans','Light Wash Straight Jeans. A STYLE X STUDIO men collection essential, selected for everyday comfort and easy styling.',1302,'uploads/products/product_019.jpg',20,'men',1
WHERE @sx_remaining > 0
AND NOT EXISTS (SELECT 1 FROM products WHERE name='Light Wash Straight Jeans' OR image='uploads/products/product_019.jpg');
SET @sx_remaining := @sx_remaining - ROW_COUNT();

INSERT INTO products (name,category,description,price,image,stock,department,active)
SELECT 'Beige Relaxed Chinos','Pants','Beige Relaxed Chinos. A STYLE X STUDIO men collection essential, selected for everyday comfort and easy styling.',1439,'uploads/products/product_020.jpg',20,'men',1
WHERE @sx_remaining > 0
AND NOT EXISTS (SELECT 1 FROM products WHERE name='Beige Relaxed Chinos' OR image='uploads/products/product_020.jpg');
SET @sx_remaining := @sx_remaining - ROW_COUNT();

INSERT INTO products (name,category,description,price,image,stock,department,active)
SELECT 'White Bow Detail Tee','T-Shirts','White Bow Detail Tee. A STYLE X STUDIO women collection essential, selected for everyday comfort and easy styling.',1601,'uploads/products/product_046.jpg',20,'women',1
WHERE @sx_remaining > 0
AND NOT EXISTS (SELECT 1 FROM products WHERE name='White Bow Detail Tee' OR image='uploads/products/product_046.jpg');
SET @sx_remaining := @sx_remaining - ROW_COUNT();

INSERT INTO products (name,category,description,price,image,stock,department,active)
SELECT 'Brown Ribbed Crop Top','Tops','Brown Ribbed Crop Top. A STYLE X STUDIO women collection essential, selected for everyday comfort and easy styling.',1738,'uploads/products/product_047.jpg',20,'women',1
WHERE @sx_remaining > 0
AND NOT EXISTS (SELECT 1 FROM products WHERE name='Brown Ribbed Crop Top' OR image='uploads/products/product_047.jpg');
SET @sx_remaining := @sx_remaining - ROW_COUNT();

INSERT INTO products (name,category,description,price,image,stock,department,active)
SELECT 'Black Square-Neck Top','Tops','Black Square-Neck Top. A STYLE X STUDIO women collection essential, selected for everyday comfort and easy styling.',1875,'uploads/products/product_048.jpg',20,'women',1
WHERE @sx_remaining > 0
AND NOT EXISTS (SELECT 1 FROM products WHERE name IN ('Black Square-Neck Top','Blue Square-Neck Top') OR image='uploads/products/product_048.jpg');
SET @sx_remaining := @sx_remaining - ROW_COUNT();

INSERT INTO products (name,category,description,price,image,stock,department,active)
SELECT 'Blue Floral Midi Dress','Dresses','Blue Floral Midi Dress. A STYLE X STUDIO women collection essential, selected for everyday comfort and easy styling.',2012,'uploads/products/product_049.jpg',20,'women',1
WHERE @sx_remaining > 0
AND NOT EXISTS (SELECT 1 FROM products WHERE name='Blue Floral Midi Dress' OR image='uploads/products/product_049.jpg');
SET @sx_remaining := @sx_remaining - ROW_COUNT();

INSERT INTO products (name,category,description,price,image,stock,department,active)
SELECT 'Black Sleeveless Dress','Dresses','Black Sleeveless Dress. A STYLE X STUDIO women collection essential, selected for everyday comfort and easy styling.',449,'uploads/products/product_050.jpg',20,'women',1
WHERE @sx_remaining > 0
AND NOT EXISTS (SELECT 1 FROM products WHERE name='Black Sleeveless Dress' OR image='uploads/products/product_050.jpg');
SET @sx_remaining := @sx_remaining - ROW_COUNT();

INSERT INTO products (name,category,description,price,image,stock,department,active)
SELECT 'Olive Tailored Trousers','Pants','Olive Tailored Trousers. A STYLE X STUDIO women collection essential, selected for everyday comfort and easy styling.',586,'uploads/products/product_051.jpg',20,'women',1
WHERE @sx_remaining > 0
AND NOT EXISTS (SELECT 1 FROM products WHERE name='Olive Tailored Trousers' OR image='uploads/products/product_051.jpg');
SET @sx_remaining := @sx_remaining - ROW_COUNT();

INSERT INTO products (name,category,description,price,image,stock,department,active)
SELECT 'Black Wide-Leg Pants','Pants','Black Wide-Leg Pants. A STYLE X STUDIO women collection essential, selected for everyday comfort and easy styling.',723,'uploads/products/product_052.jpg',20,'women',1
WHERE @sx_remaining > 0
AND NOT EXISTS (SELECT 1 FROM products WHERE name='Black Wide-Leg Pants' OR image='uploads/products/product_052.jpg');
SET @sx_remaining := @sx_remaining - ROW_COUNT();

INSERT INTO products (name,category,description,price,image,stock,department,active)
SELECT 'Light Blue Denim Jeans','Jeans','Light Blue Denim Jeans. A STYLE X STUDIO women collection essential, selected for everyday comfort and easy styling.',860,'uploads/products/product_053.jpg',20,'women',1
WHERE @sx_remaining > 0
AND NOT EXISTS (SELECT 1 FROM products WHERE name='Light Blue Denim Jeans' OR image='uploads/products/product_053.jpg');
SET @sx_remaining := @sx_remaining - ROW_COUNT();

INSERT INTO products (name,category,description,price,image,stock,department,active)
SELECT 'Cream Wide-Leg Pants','Pants','Cream Wide-Leg Pants. A STYLE X STUDIO women collection essential, selected for everyday comfort and easy styling.',997,'uploads/products/product_054.jpg',20,'women',1
WHERE @sx_remaining > 0
AND NOT EXISTS (SELECT 1 FROM products WHERE name='Cream Wide-Leg Pants' OR image='uploads/products/product_054.jpg');
SET @sx_remaining := @sx_remaining - ROW_COUNT();

INSERT INTO products (name,category,description,price,image,stock,department,active)
SELECT 'Black Mini Skirt','Skirts','Black Mini Skirt. A STYLE X STUDIO women collection essential, selected for everyday comfort and easy styling.',1134,'uploads/products/product_055.jpg',20,'women',1
WHERE @sx_remaining > 0
AND NOT EXISTS (SELECT 1 FROM products WHERE name='Black Mini Skirt' OR image='uploads/products/product_055.jpg');
SET @sx_remaining := @sx_remaining - ROW_COUNT();

INSERT INTO products (name,category,description,price,image,stock,department,active)
SELECT 'Ivory Pleated Skirt','Skirts','Ivory Pleated Skirt. A STYLE X STUDIO women collection essential, selected for everyday comfort and easy styling.',1271,'uploads/products/product_056.jpg',20,'women',1
WHERE @sx_remaining > 0
AND NOT EXISTS (SELECT 1 FROM products WHERE name='Ivory Pleated Skirt' OR image='uploads/products/product_056.jpg');
SET @sx_remaining := @sx_remaining - ROW_COUNT();

INSERT INTO products (name,category,description,price,image,stock,department,active)
SELECT 'Navy Knit Hoodie','Hoodies','Navy Knit Hoodie. A STYLE X STUDIO women collection essential, selected for everyday comfort and easy styling.',1408,'uploads/products/product_057.jpg',20,'women',1
WHERE @sx_remaining > 0
AND NOT EXISTS (SELECT 1 FROM products WHERE name='Navy Knit Hoodie' OR image='uploads/products/product_057.jpg');
SET @sx_remaining := @sx_remaining - ROW_COUNT();

INSERT INTO products (name,category,description,price,image,stock,department,active)
SELECT 'Grey Casual Hoodie','Hoodies','Grey Casual Hoodie. A STYLE X STUDIO women collection essential, selected for everyday comfort and easy styling.',1545,'uploads/products/product_058.jpg',20,'women',1
WHERE @sx_remaining > 0
AND NOT EXISTS (SELECT 1 FROM products WHERE name='Grey Casual Hoodie' OR image='uploads/products/product_058.jpg');
SET @sx_remaining := @sx_remaining - ROW_COUNT();

INSERT INTO products (name,category,description,price,image,stock,department,active)
SELECT 'Black Tailored Shirt','Shirts','Black Tailored Shirt. A STYLE X STUDIO women collection essential, selected for everyday comfort and easy styling.',1682,'uploads/products/product_059.jpg',20,'women',1
WHERE @sx_remaining > 0
AND NOT EXISTS (SELECT 1 FROM products WHERE name='Black Tailored Shirt' OR image='uploads/products/product_059.jpg');
SET @sx_remaining := @sx_remaining - ROW_COUNT();

INSERT INTO products (name,category,description,price,image,stock,department,active)
SELECT 'Cream Button Shirt','Shirts','Cream Button Shirt. A STYLE X STUDIO women collection essential, selected for everyday comfort and easy styling.',1819,'uploads/products/product_060.jpg',20,'women',1
WHERE @sx_remaining > 0
AND NOT EXISTS (SELECT 1 FROM products WHERE name='Cream Button Shirt' OR image='uploads/products/product_060.jpg');
SET @sx_remaining := @sx_remaining - ROW_COUNT();

INSERT INTO products (name,category,description,price,image,stock,department,active)
SELECT 'Denim Jacket for Her','Jackets','Denim Jacket for Her. A STYLE X STUDIO women collection essential, selected for everyday comfort and easy styling.',1956,'uploads/products/product_061.jpg',20,'women',1
WHERE @sx_remaining > 0
AND NOT EXISTS (SELECT 1 FROM products WHERE name='Denim Jacket for Her' OR image='uploads/products/product_061.jpg');
SET @sx_remaining := @sx_remaining - ROW_COUNT();

INSERT INTO products (name,category,description,price,image,stock,department,active)
SELECT 'Black Faux Leather Jacket','Jackets','Black Faux Leather Jacket. A STYLE X STUDIO women collection essential, selected for everyday comfort and easy styling.',2093,'uploads/products/product_062.jpg',20,'women',1
WHERE @sx_remaining > 0
AND NOT EXISTS (SELECT 1 FROM products WHERE name='Black Faux Leather Jacket' OR image='uploads/products/product_062.jpg');
SET @sx_remaining := @sx_remaining - ROW_COUNT();

INSERT INTO products (name,category,description,price,image,stock,department,active)
SELECT 'Chocolate Cropped Jacket','Jackets','Chocolate Cropped Jacket. A STYLE X STUDIO women collection essential, selected for everyday comfort and easy styling.',530,'uploads/products/product_063.jpg',20,'women',1
WHERE @sx_remaining > 0
AND NOT EXISTS (SELECT 1 FROM products WHERE name='Chocolate Cropped Jacket' OR image='uploads/products/product_063.jpg');
SET @sx_remaining := @sx_remaining - ROW_COUNT();

INSERT INTO products (name,category,description,price,image,stock,department,active)
SELECT 'Cream Varsity Jacket','Jackets','Cream Varsity Jacket. A STYLE X STUDIO women collection essential, selected for everyday comfort and easy styling.',667,'uploads/products/product_064.jpg',20,'women',1
WHERE @sx_remaining > 0
AND NOT EXISTS (SELECT 1 FROM products WHERE name='Cream Varsity Jacket' OR image='uploads/products/product_064.jpg');
SET @sx_remaining := @sx_remaining - ROW_COUNT();

INSERT INTO products (name,category,description,price,image,stock,department,active)
SELECT 'Emerald Varsity Jacket','Jackets','Emerald Varsity Jacket. A STYLE X STUDIO women collection essential, selected for everyday comfort and easy styling.',804,'uploads/products/product_065.jpg',20,'women',1
WHERE @sx_remaining > 0
AND NOT EXISTS (SELECT 1 FROM products WHERE name='Emerald Varsity Jacket' OR image='uploads/products/product_065.jpg');
SET @sx_remaining := @sx_remaining - ROW_COUNT();

INSERT INTO products (name,category,description,price,image,stock,department,active)
SELECT 'Blue Kids Graphic Tee','Kids T-Shirts','Blue Kids Graphic Tee. A STYLE X STUDIO kids collection essential, selected for everyday comfort and easy styling.',966,'uploads/products/product_091.jpg',20,'kids',1
WHERE @sx_remaining > 0
AND NOT EXISTS (SELECT 1 FROM products WHERE name='Blue Kids Graphic Tee' OR image='uploads/products/product_091.jpg');
SET @sx_remaining := @sx_remaining - ROW_COUNT();

INSERT INTO products (name,category,description,price,image,stock,department,active)
SELECT 'Cream Bear Print Tee','Kids T-Shirts','Cream Bear Print Tee. A STYLE X STUDIO kids collection essential, selected for everyday comfort and easy styling.',1103,'uploads/products/product_092.jpg',20,'kids',1
WHERE @sx_remaining > 0
AND NOT EXISTS (SELECT 1 FROM products WHERE name='Cream Bear Print Tee' OR image='uploads/products/product_092.jpg');
SET @sx_remaining := @sx_remaining - ROW_COUNT();

INSERT INTO products (name,category,description,price,image,stock,department,active)
SELECT 'Green Number Sports Tee','Kids T-Shirts','Green Number Sports Tee. A STYLE X STUDIO kids collection essential, selected for everyday comfort and easy styling.',1240,'uploads/products/product_093.jpg',20,'kids',1
WHERE @sx_remaining > 0
AND NOT EXISTS (SELECT 1 FROM products WHERE name='Green Number Sports Tee' OR image='uploads/products/product_093.jpg');
SET @sx_remaining := @sx_remaining - ROW_COUNT();

INSERT INTO products (name,category,description,price,image,stock,department,active)
SELECT 'Blue Kids Polo Shirt','Kids Shirts','Blue Kids Polo Shirt. A STYLE X STUDIO kids collection essential, selected for everyday comfort and easy styling.',1377,'uploads/products/product_094.jpg',20,'kids',1
WHERE @sx_remaining > 0
AND NOT EXISTS (SELECT 1 FROM products WHERE name='Blue Kids Polo Shirt' OR image='uploads/products/product_094.jpg');
SET @sx_remaining := @sx_remaining - ROW_COUNT();

INSERT INTO products (name,category,description,price,image,stock,department,active)
SELECT 'Navy Kids Hoodie','Kids Hoodies','Navy Kids Hoodie. A STYLE X STUDIO kids collection essential, selected for everyday comfort and easy styling.',1514,'uploads/products/product_095.jpg',20,'kids',1
WHERE @sx_remaining > 0
AND NOT EXISTS (SELECT 1 FROM products WHERE name='Navy Kids Hoodie' OR image='uploads/products/product_095.jpg');
SET @sx_remaining := @sx_remaining - ROW_COUNT();

INSERT INTO products (name,category,description,price,image,stock,department,active)
SELECT 'Pink Bow Sweatshirt','Kids Sweatshirts','Pink Bow Sweatshirt. A STYLE X STUDIO kids collection essential, selected for everyday comfort and easy styling.',1651,'uploads/products/product_096.jpg',20,'kids',1
WHERE @sx_remaining > 0
AND NOT EXISTS (SELECT 1 FROM products WHERE name='Pink Bow Sweatshirt' OR image='uploads/products/product_096.jpg');
SET @sx_remaining := @sx_remaining - ROW_COUNT();

INSERT INTO products (name,category,description,price,image,stock,department,active)
SELECT 'Cream Bear Sweatshirt','Kids Sweatshirts','Cream Bear Sweatshirt. A STYLE X STUDIO kids collection essential, selected for everyday comfort and easy styling.',1788,'uploads/products/product_097.jpg',20,'kids',1
WHERE @sx_remaining > 0
AND NOT EXISTS (SELECT 1 FROM products WHERE name='Cream Bear Sweatshirt' OR image='uploads/products/product_097.jpg');
SET @sx_remaining := @sx_remaining - ROW_COUNT();

INSERT INTO products (name,category,description,price,image,stock,department,active)
SELECT 'Blue Kids Zip Hoodie','Kids Hoodies','Blue Kids Zip Hoodie. A STYLE X STUDIO kids collection essential, selected for everyday comfort and easy styling.',1925,'uploads/products/product_098.jpg',20,'kids',1
WHERE @sx_remaining > 0
AND NOT EXISTS (SELECT 1 FROM products WHERE name='Blue Kids Zip Hoodie' OR image='uploads/products/product_098.jpg');
SET @sx_remaining := @sx_remaining - ROW_COUNT();

INSERT INTO products (name,category,description,price,image,stock,department,active)
SELECT 'Green Stripe Kids Tee','Kids T-Shirts','Green Stripe Kids Tee. A STYLE X STUDIO kids collection essential, selected for everyday comfort and easy styling.',2062,'uploads/products/product_099.jpg',20,'kids',1
WHERE @sx_remaining > 0
AND NOT EXISTS (SELECT 1 FROM products WHERE name='Green Stripe Kids Tee' OR image='uploads/products/product_099.jpg');
SET @sx_remaining := @sx_remaining - ROW_COUNT();

INSERT INTO products (name,category,description,price,image,stock,department,active)
SELECT 'Pink Kids Party Top','Kids Tops','Pink Kids Party Top. A STYLE X STUDIO kids collection essential, selected for everyday comfort and easy styling.',499,'uploads/products/product_100.jpg',20,'kids',1
WHERE @sx_remaining > 0
AND NOT EXISTS (SELECT 1 FROM products WHERE name='Pink Kids Party Top' OR image='uploads/products/product_100.jpg');
SET @sx_remaining := @sx_remaining - ROW_COUNT();

-- Keep exactly the selected 50 catalogue products active.
UPDATE products SET active=0;
UPDATE products SET active=1, department='men' WHERE image IN ('uploads/products/product_001.jpg','uploads/products/product_002.jpg','uploads/products/product_003.jpg','uploads/products/product_004.jpg','uploads/products/product_005.jpg','uploads/products/product_006.jpg','uploads/products/product_007.jpg','uploads/products/product_008.jpg','uploads/products/product_009.jpg','uploads/products/product_010.jpg','uploads/products/product_011.jpg','uploads/products/product_012.jpg','uploads/products/product_013.jpg','uploads/products/product_014.jpg','uploads/products/product_015.jpg','uploads/products/product_016.jpg','uploads/products/product_017.jpg','uploads/products/product_018.jpg','uploads/products/product_019.jpg','uploads/products/product_020.jpg');
UPDATE products SET active=1, department='women' WHERE image IN ('uploads/products/product_046.jpg','uploads/products/product_047.jpg','uploads/products/product_048.jpg','uploads/products/product_049.jpg','uploads/products/product_050.jpg','uploads/products/product_051.jpg','uploads/products/product_052.jpg','uploads/products/product_053.jpg','uploads/products/product_054.jpg','uploads/products/product_055.jpg','uploads/products/product_056.jpg','uploads/products/product_057.jpg','uploads/products/product_058.jpg','uploads/products/product_059.jpg','uploads/products/product_060.jpg','uploads/products/product_061.jpg','uploads/products/product_062.jpg','uploads/products/product_063.jpg','uploads/products/product_064.jpg','uploads/products/product_065.jpg');
UPDATE products SET active=1, department='kids' WHERE image IN ('uploads/products/product_091.jpg','uploads/products/product_092.jpg','uploads/products/product_093.jpg','uploads/products/product_094.jpg','uploads/products/product_095.jpg','uploads/products/product_096.jpg','uploads/products/product_097.jpg','uploads/products/product_098.jpg','uploads/products/product_099.jpg','uploads/products/product_100.jpg');
SELECT COUNT(*) AS active_products FROM products WHERE active=1;
SELECT department, COUNT(*) AS products FROM products WHERE active=1 GROUP BY department ORDER BY department;
