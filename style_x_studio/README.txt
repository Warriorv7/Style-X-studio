STYLE X STUDIO — UPDATED FASHION STORE

This folder contains the updated PHP/MySQL STYLE X STUDIO storefront. The main homepage is shop.php (index.php redirects there).

INSTALL WITH XAMPP
1. Extract the ZIP.
2. Copy STYLE_X_SIMPLE into C:\xampp\htdocs\
3. Start Apache and MySQL in XAMPP.
4. For a fresh installation only, import database.sql in phpMyAdmin. If you already have customer/order data, keep your existing database and do NOT import the starter SQL again.
5. Open http://localhost/STYLE_X_SIMPLE/ or http://localhost/STYLE_X_SIMPLE/shop.php

DATABASE UPDATE
config.php automatically adds missing department, sale_price, cart size, order payment_method and order-item size columns to an existing compatible database. It fixes the earlier Unknown column 'department' error.

ADMIN SETUP
1. Register a normal account.
2. In phpMyAdmin > style_x_studio > SQL, run (replace the email):
   UPDATE users SET role='admin' WHERE email='your-email@example.com';
3. Log out and log in again. Open admin.php.
4. Add/edit products, assign Men/Women/Kids/Unisex, set optional sale prices, and upload product photos (JPG/PNG/WEBP, max 5 MB) or paste an image URL.

STORE FEATURES
- New In, Women, Men, Kids, Sale and Collections pages.
- Search, category filtering and price/name sorting.
- Product details, size selection, add to bag and buy now.
- Browser-local wishlist.
- Shopping bag with quantity updates/removal and stock checks.
- Discounted prices carried through product, bag and checkout.
- Customer login, registration, order history and admin order management.
- Responsive desktop and mobile layout.

PAYMENTS AND LAUNCH
Cash on Delivery is the only enabled payment method. Online payment/UPI is intentionally disabled until a verified gateway is integrated. This is a local demo store; add CSRF protection, secure hosting/HTTPS, privacy/returns policies, delivery rules and real payment integration before public launch.

NOTE
All PHP files were checked with php -l. Live database checkout testing still needs to be done in your XAMPP environment with your own MySQL database.


UNIFIED DESIGN UPDATE
All customer-facing pages now load stylex-unified.css for one consistent responsive fashion-store design across homepage, category/product, cart, checkout, account, admin, About, Contact and Collections pages. Keep this CSS file in the same STYLE_X_SIMPLE folder as the PHP/HTML files.
