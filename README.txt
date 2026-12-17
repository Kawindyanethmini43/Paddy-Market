PADDY MARKET - SIMPLE FOLDER VERSION

Folder structure:
- All PHP files, style.css, app.js and database.sql are in the main Paddy_Market folder.
- Only images are inside the images folder.

Install with XAMPP:
1. Copy the Paddy_Market folder into C:\xampp\htdocs\
2. Start Apache and MySQL.
3. Import database.sql using http://localhost/phpmyadmin if needed.
4. Open http://localhost/Paddy_Market/

PADDY MARKET - SIMPLE FOLDER VERSION

FOLDER STRUCTURE
- index.php, prices.php, register.php, login.php, dashboard.php and other PHP pages are in the main Paddy_Market folder.
- css/style.css contains all styles.
- images/ contains the logo, farmer hero photo, paddy variety photos and 10 unique buyer logos.
- js/app.js contains JavaScript.
- includes/ contains shared header and footer.
- database.sql creates the database, tables and illustrative demo buyer data.

INSTALL WITH XAMPP
1. Extract the Paddy_Market folder into C:\xampp\htdocs\
2. Start Apache and MySQL in XAMPP.
3. Open http://localhost/phpmyadmin and import database.sql.
4. Open http://localhost/Paddy_Market/ in your browser.

If the database already exists, importing database.sql again updates demo buyer profile image paths.
Demo buyers and demo prices are illustrative, not real businesses or live market prices.
Demo password: Demo@123
Demo emails: demo.buyer01@example.test through demo.buyer10@example.test
Delete seed_demo_buyers.php after running it, or keep it unused and do not expose it on a public server.

PRICE PAGE UPDATE
The Paddy Prices page now starts with only five paddy varieties: Nadu, Samba,
Keeri Samba, Red Nadu, and Suwandel. Select a variety to open its own buyer
price comparison page. Buyer offers are sorted from highest to lowest price.
Buyer price entry is limited to the same five varieties.
