STYLE X STUDIO — UPDATED SIX MAIN PAGES

Six main views: Home (shop.php), Men (shop.php?department=men), Women (shop.php?department=women), Kids (shop.php?department=kids), Shopping Bag (cart.php), Checkout (checkout.php).

1. Extract this folder into C:/xampp/htdocs/STYLE_X_SIMPLE (replace existing files when prompted).
2. Start Apache and MySQL in XAMPP.
3. Open phpMyAdmin and select database style_x_studio. Import seed_100_products.sql. This adds 100 catalog products without duplicating the seeded product names.
4. Ensure uploads/products/ is copied with all 100 JPG files.
5. Open http://localhost/STYLE_X_SIMPLE/shop.php. Sign in before adding products to the shopping bag.

Men, Women and Kids are filtered by the products.department field. The cart page requires a signed-in account and uses cart_items for that account. Checkout currently supports Cash on Delivery as configured in the project.

CATALOGUE UPDATE: The website now uses 50 products (20 Men, 20 Women, 10 Kids). If your database already contains the old 100 products, import LIMIT_CATALOG_TO_50.sql in phpMyAdmin to show only the selected 50.
