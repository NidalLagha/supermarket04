<?php
session_start();
include 'db.php'; // الاتصال بقاعدة البيانات

// إنشاء معرّف فريد للجلسة إذا لم يكن موجود
if (!isset($_SESSION['user_session'])) {
    $_SESSION['user_session'] = session_id();
}

if (isset($_POST['product_id'], $_POST['product_name'], $_POST['price'], $_POST['quantity'])) {
    $product_id = $_POST['product_id'];
    $product_name = $_POST['product_name'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    $user_session = $_SESSION['user_session'];

    $stmt = $pdo->prepare("INSERT INTO cart (product_id, product_name, price, quantity, user_session) 
                           VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$product_id, $product_name, $price, $quantity, $user_session]);

    echo "تمت إضافة المنتج إلى السلة";
}
?>
