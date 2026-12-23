VRN Engineering — HTML/CSS/PHP/MySQL
1. Install XAMPP with PHP 8+ and MySQL/MariaDB.
2. Extract vrn-php-mysql into C:\xampp\htdocs\.
3. Start Apache and MySQL in XAMPP Control Panel.
4. Open http://localhost/phpmyadmin and import database.sql.
5. Open http://localhost/vrn-php-mysql/ in your browser.
6. Open the folder in VS Code to edit. Do not use Live Server for PHP.
Database defaults: root, blank password, localhost. Change db.php or set VRN_DB_USER and VRN_DB_PASSWORD for your environment.
Admin: set VRN_ADMIN_PASSWORD to a strong secret in Apache environment (SetEnv VRN_ADMIN_PASSWORD "your-secret" in local Apache config, then restart Apache). Open http://localhost/vrn-php-mysql/admin.php. Admin supports enquiry read status and review approval; products/customers can be edited via phpMyAdmin.
Existing public product/customer data imported. Existing private enquiry and old Django credentials intentionally not copied. Keep original archive for historical data. Product/contact layouts and interactions simplified. PHP syntax checked; live MySQL/browser testing still required. For production use HTTPS, restricted database user, protected admin access, and keep database.sql outside the public web directory after import.
