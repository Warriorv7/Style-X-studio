STYLE X STUDIO — FIXED 100 PRODUCT PHOTO PACKAGE

This version keeps 100 separate product photos in uploads/products/.
Department/photo mapping:
- product_001.jpg to product_045.jpg: MEN ONLY
- product_046.jpg to product_090.jpg: WOMEN ONLY
- product_091.jpg to product_100.jpg: KIDS ONLY

Important fixes:
- The legacy Essential Black Tee no longer uses black tee.jpg, which showed a woman model. It now uses the men's product_001.jpg photo.
- config.php automatically corrects department assignments for bundled product image paths whenever the website is opened.
- FIX_MEN_WOMEN_KIDS.sql is included as an optional manual database repair for an existing database.

Install:
1. Extract this ZIP.
2. Replace your old STYLE_X_SIMPLE folder in C:\xampp\htdocs\ with the included folder (keep a backup first).
3. Start Apache and MySQL in XAMPP.
4. Open http://localhost/STYLE_X_SIMPLE/shop.php?department=men
5. Men page must show only men's assigned products; Women and Kids remain separate.

The 100 individual JPG product photos are included. No contact-sheet/sketch image is used.
