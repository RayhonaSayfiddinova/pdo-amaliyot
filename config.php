<?php
// Ma'lumotlar bazasiga ulanish sozlamalari
define('DB_HOST', 'localhost');
define('DB_NAME', 'pdo_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8');

// PDO orqali ulanish
function ulanish() {
    try {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $pdo = new PDO($dsn, DB_USER, DB_PASS);
        // Xatolarni ko'rsatish rejimi
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        // Natijalarni assotsiativ massiv sifatida qaytarish
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        return $pdo;
    } catch (PDOException $e) {
        die("Ulanish xatosi: " . $e->getMessage());
    }
}
?>
