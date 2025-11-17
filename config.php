<?php
// Removed session_start() from config.php to prevent duplicate session starts
// Sessions should be started in the main application files, not in included config files

$host = 'localhost';
$dbname = 'fashionfusion';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>