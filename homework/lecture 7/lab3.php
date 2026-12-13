<?php
$dsn = "mysql:host=localhost;dbname=webdev2;charset=utf8mb4";
$user = "root";
$pass = "";

try {
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Connected successfully.";
} catch (PDOException $e) {
    error_log($e->getMessage());
    echo "Database connection failed. Please try again later.";
}
?>