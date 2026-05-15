<?php
// includes/db.php
ini_set('display_errors', 1);
error_reporting(E_ALL);

define('DB_HOST', 'localhost:3307');
define('DB_NAME', 'pharma_sales');
define('DB_USER', 'root');
define('DB_PASS', '');

// IMPORTANT: Change this to where you want to receive enquiries
define('MAIL_TO', 'vmhoster5@gmail.com');  // Your receiving email
define('MAIL_FROM', 'vmhoster5@gmail.com');
define('MAIL_FROM_NAME', 'Aplexia Pharma');
define('SITE_URL', 'http://localhost/Apply-Pharma-Franchise');

date_default_timezone_set('Asia/Kolkata');

function getDB() {
    try {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]);
        return $pdo;
    } catch (PDOException $e) {
        die(json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]));
    }
}
?>