<?php
session_start();

// إعدادات الاتصال بقاعدة البيانات
$host = 'localhost';
$dbname = 'almuyassaroon_db';
$username = 'root';     // عدل إذا كان مختلفًا (مثل: 'admin')
$password = '';         // عدل إذا وضعت كلمة مرور لـ MySQL

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("فشل الاتصال بقاعدة البيانات: " . $e->getMessage());
}