<?php
$host = "localhost";
$dbname = "mini_blog4";
$username = "root";  // ปกติ XAMPP ใช้ root
$password = "";      // ปกติ XAMPP ไม่มีรหัสผ่าน

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("เชื่อมต่อฐานข้อมูลไม่ได้: " . $e->getMessage());
}

session_start();
?>
