<?php
session_start();
$host = "localhost";
$dbname = "hosting_panel";
$user = "root";
$pass = ""; // ពាក្យសម្ងាត់ MySQL របស់អ្នក

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("មិនអាចភ្ជាប់ទិន្នន័យបាន៖ " . $e->getMessage());
}
?>
