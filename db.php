<?php
// includes/db.php
// Update these values for your local server (XAMPP/LAMP/MAMP)
$DB_HOST = '127.0.0.1';
$DB_NAME = 'aquaspray';
$DB_USER = 'root';
$DB_PASS = ''; // XAMPP default is empty

try {
$pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS, [
PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
} catch (PDOException $e) {
// In production, don't echo the error. Log it instead.
exit('Database connection failed: ' . $e->getMessage());
}