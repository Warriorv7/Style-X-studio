STYLE X STUDIO — INSTALLATION

1. Extract this ZIP.
2. Copy the STYLE_X_SIMPLE folder into C:\xampp\htdocs\
3. Open XAMPP Control Panel and start Apache and MySQL.
4. For a NEW database only: open http://localhost/phpmyadmin, create/import using database.sql.
   If you already have your STYLE X STUDIO database and customer/order data, do NOT import database.sql again.
5. Open http://localhost/STYLE_X_SIMPLE/shop.php

DATABASE FIX:
The updated config.php automatically checks and adds the missing products.department, products.sale_price, cart_items.size, orders.payment_method and order_items.size columns. This fixes the old “Unknown column department” error without manually running upgrade_style_x.sql.

ADMIN:
Sign in with an account whose role is admin. In Admin Panel you can add/edit products, set Men/Women/Kids/Unisex, set an optional sale price, and upload a JPG/PNG/WEBP product image (up to 5 MB) or specify an image URL.

PAYMENTS:
Cash on Delivery is available as a demo order method. UPI is only a placeholder selection and does NOT collect/verify money. Connect a real payment gateway before taking online payments.

IMPORTANT:
- Use Admin to assign each product to Men, Women, Kids or Unisex. Men and Women pages now show only their assigned department; Unisex products remain in New In / Collections and are not mixed into Men or Women.
- Upload product images directly in Admin (JPG, PNG or WEBP, max 5 MB), or enter an image URL.
- Test registration, login, cart, checkout, order history and admin order status locally before publishing.


PRODUCT CATALOG — 100 DIFFERENT ITEMS
1. Copy the complete STYLE_X_SIMPLE folder into your XAMPP htdocs folder.
2. Start Apache and MySQL, then open phpMyAdmin.
3. Select the style_x_studio database.
4. Open Import, choose seed_100_products.sql from this folder, and click Import.
5. The seed script keeps existing products and fills the active catalogue up to 100. It skips duplicate product names and image paths.
6. The 100 separate product photos are already included in uploads/products/ (product_001.jpg to product_100.jpg).
7. Refresh shop.php. Men, Women and Kids filters use the department field; product pages and the cart use the same database product IDs.

NOTE: This import does not delete existing products, users, orders or cart records. If the database already contains 100 or more active products, it leaves them unchanged.

CATALOGUE UPDATE: The website now uses 50 products (20 Men, 20 Women, 10 Kids). If your database already contains the old 100 products, import LIMIT_CATALOG_TO_50.sql in phpMyAdmin to show only the selected 50.
