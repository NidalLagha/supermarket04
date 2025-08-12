<?php
$host = 'localhost';
$dbname = 'supermarket';  // تأكد من اسم قاعدة البيانات الصحيح
$user = 'root';
$pass = '';
$charset = 'utf8mb4';  // تعيين الترميز الصحيح

$dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";

try {
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('فشل الاتصال بقاعدة البيانات: ' . $e->getMessage());
}
?>
