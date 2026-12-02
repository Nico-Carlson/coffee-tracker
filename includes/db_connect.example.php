<?php

$dbStatus = "";

$host = getenv('DB_HOST') ?: '127.0.0.1';
$db   = getenv('DB_NAME') ?: 'coffee_tracker';
$user = getenv('DB_USER') ?: 'your_username';
$pass = getenv('DB_PASS') ?: 'your_password';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
    $dbStatus = "Good DB Connection";
} catch (PDOException $e) {
    $dbStatus = "Bad DB Connection: " . $e->getMessage();
}

session_set_cookie_params([
    'samesite' => 'Lax',
    'httponly' => true,
]);

session_start();
require_once __DIR__ . '/helpers.php';
