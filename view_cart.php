<?php
session_start();
$user_session = session_id();  
include 'db.php';

// عند إرسال تأكيد الطلب
if (isset($_POST['confirm_order'])) {
    $customer_name = trim($_POST['customer_name']);
    $customer_phone = trim($_POST['customer_phone']);

    // تحقق وجود منتجات في السلة
    $stmt = $pdo->prepare("SELECT * FROM cart WHERE session_id = ?");
    $stmt->execute([$user_session]);
    $cart_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (count($cart_items) > 0) {
        // أضف الطلب في جدول orders
        $stmt = $pdo->prepare("INSERT INTO orders (session_id, customer_name, customer_phone) VALUES (?, ?, ?)");
        $stmt->execute([$user_session, $customer_name, $customer_phone]);
        $order_id = $pdo->lastInsertId();

        // أضف كل عنصر في order_items
        foreach ($cart_items as $item) {
            $stmt = $pdo->prepare("SELECT price FROM products WHERE id = ?");
            $stmt->execute([$item['product_id']]);
            $product = $stmt->fetch(PDO::FETCH_ASSOC);
            $price = $product ? $product['price'] : 0;

            $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            $stmt->execute([$order_id, $item['product_id'], $item['quantity'], $price]);
        }

        // امسح السلة
        $stmt = $pdo->prepare("DELETE FROM cart WHERE session_id = ?");
        $stmt->execute([$user_session]);

        $order_success = "تم تأكيد الطلب بنجاح! شكراً لك.";
    } else {
        $order_error = "السلة فارغة، لا يمكن تأكيد الطلب.";
    }
}


$user_session = session_id();

// معالجة تعديل الكمية
if (isset($_POST['update_quantity'])) {
    $cart_id = intval($_POST['cart_id']);
    $new_qty = intval($_POST['quantity']);
    if ($new_qty > 0) {
        $sql = "UPDATE cart SET quantity = :quantity WHERE id = :id AND session_id = :session_id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['quantity' => $new_qty, 'id' => $cart_id, 'session_id' => $user_session]);
    }
    header("Location: view_cart.php");
    exit;
}

// معالجة حذف منتج من السلة
if (isset($_GET['delete'])) {
    $cart_id = intval($_GET['delete']);
    $sql = "DELETE FROM cart WHERE id = :id AND session_id = :session_id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $cart_id, 'session_id' => $user_session]);
    header("Location: view_cart.php");
    exit;
}

// جلب محتويات السلة مع بيانات المنتجات
$sql = "SELECT c.id AS cart_id, p.name, p.price, p.image, c.quantity 
        FROM cart c
        JOIN products p ON c.product_id = p.id
        WHERE c.session_id = :session_id";

$stmt = $pdo->prepare($sql);
$stmt->execute(['session_id' => $user_session]);
$cart_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8" />
    <title>سلة المشتريات</title>
  <!--  <style>
        table {width: 100%; border-collapse: collapse;}
        th, td {border: 1px solid #ddd; padding: 10px; text-align: center;}
        th {background-color: #2196F3; color: white;}
        img {width: 60px; height: 60px; object-fit: cover;}
        input[type=number] {width: 60px; padding: 5px; text-align: center;}
        button {padding: 5px 10px; background-color: #2196F3; border: none; color: white; border-radius: 5px; cursor: pointer;}
        button.delete {background-color: #f44336;}
        form {margin: 0;}
    </style>-->
</head>
<body>
    <h2>سلة المشتريات</h2>
    <a href="index.php">🔙 رجوع</a>
    <?php if (count($cart_items) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>الصورة</th>
                    <th>اسم المنتج</th>
                    <th>السعر</th>
                    <th>الكمية</th>
                    <th>الإجمالي</th>
                    <th>تحديث الكمية</th>
                    <th>حذف المنتج</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cart_items as $item): ?>
                <tr>
                    <td><img src="uploads/<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>"></td>
                    <td><?= htmlspecialchars($item['name']) ?></td>
                    <td><?= number_format($item['price'], 2) ?> L.L</td>
                    <td>
                        <form method="POST" action="">
                            <input type="hidden" name="cart_id" value="<?= $item['cart_id'] ?>">
                            <input type="number" name="quantity" value="<?= $item['quantity'] ?>" min="1" required>
                    </td>
                    <td><?= number_format($item['price'] * $item['quantity'], 2) ?> L.L</td>
                    <td>
                            <button type="submit" name="update_quantity">تحديث</button>
                        </form>
                    </td>
                    <td>
                        <a href="?delete=<?= $item['cart_id'] ?>" onclick="return confirm('هل تريد حذف هذا المنتج من السلة؟');">
                            <button class="delete">حذف</button>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <?php if (!empty($order_success)): ?>
    <p style="color:green; font-weight:bold;"><?= $order_success ?></p>
<?php elseif (!empty($order_error)): ?>
    <p style="color:red; font-weight:bold;"><?= $order_error ?></p>
<?php endif; ?>

<?php if (count($cart_items) > 0): ?>
    <h3>تأكيد الطلب</h3>
    <form method="POST" action="">
        <input type="text" name="customer_name" placeholder="اسمك" required style="padding:8px; margin:5px 0; width:250px;">
        <input type="tel" name="customer_phone" placeholder="رقم الهاتف" required style="padding:8px; margin:5px 0; width:250px;">
        <button type="submit" name="confirm_order" style="padding:10px 20px; background:#2196F3; color:#fff; border:none; border-radius:5px; cursor:pointer;">
            تأكيد الطلب
        </button>
    </form>
<?php endif; ?>

    <?php else: ?>
        <p>سلة المشتريات فارغة.</p>
    <?php endif; ?>
</body>
</html>
