<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $conn = new mysqli("localhost", "root", "", "supermarket");
    
    // حذف صورة المنتج من المجلد
    $res = $conn->query("SELECT image FROM products WHERE id = $id");
    if ($res->num_rows > 0) {
        $row = $res->fetch_assoc();
        $img_path = 'uploads/' . $row['image'];
        if (file_exists($img_path)) {
            unlink($img_path);
        }
    }
    
    // حذف المنتج من قاعدة البيانات
    $conn->query("DELETE FROM products WHERE id = $id");
}

header("Location: dashboard.php");
exit;
