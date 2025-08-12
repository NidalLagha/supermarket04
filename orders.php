<?php
session_start();
include 'db.php';

// تنفيذ عمليات التوصيل والإلغاء
if (isset($_GET['deliver_id'])) {
    $deliver_id = intval($_GET['deliver_id']);

    // جلب بيانات الطلبية
    $order_stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
    $order_stmt->execute([$deliver_id]);
    $order = $order_stmt->fetch(PDO::FETCH_ASSOC);

    if ($order) {
        // جلب تفاصيل الطلب من order_items
        $item_stmt = $pdo->prepare("SELECT oi.quantity, oi.price, p.name AS product_name 
                                    FROM order_items oi 
                                    JOIN products p ON oi.product_id = p.id 
                                    WHERE oi.order_id = ?");
        $item_stmt->execute([$deliver_id]);
        $items = $item_stmt->fetchAll(PDO::FETCH_ASSOC);

        // تحويل التفاصيل إلى JSON
        $order_details_json = json_encode($items, JSON_UNESCAPED_UNICODE);

        // نقل الطلب إلى جدول السجل (orders_history) مع تاريخ التوصيل الآن
        $insert_stmt = $pdo->prepare("INSERT INTO orders_history (customer_name, session_id, order_details, order_date, delivered_at) VALUES (?, ?, ?, ?, NOW())");
        $insert_stmt->execute([
            $order['customer_name'],
            $order['session_id'],
            $order_details_json,
            $order['order_date']
        ]);

        // حذف الطلب من جدول الطلبات الحالي
        $delete_stmt = $pdo->prepare("DELETE FROM orders WHERE id = ?");
        $delete_stmt->execute([$deliver_id]);

        // حذف تفاصيل الطلب من order_items
        $delete_items_stmt = $pdo->prepare("DELETE FROM order_items WHERE order_id = ?");
        $delete_items_stmt->execute([$deliver_id]);
    }

    // إعادة تحميل الصفحة
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

if (isset($_GET['cancel_id'])) {
    $cancel_id = intval($_GET['cancel_id']);

    // حذف الطلب من جدول الطلبات الحالي
    $delete_stmt = $pdo->prepare("DELETE FROM orders WHERE id = ?");
    $delete_stmt->execute([$cancel_id]);

    // حذف تفاصيل الطلب من order_items
    $delete_items_stmt = $pdo->prepare("DELETE FROM order_items WHERE order_id = ?");
    $delete_items_stmt->execute([$cancel_id]);

    // إعادة تحميل الصفحة
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// جلب كل الطلبات مع العناصر المرتبطة
$sql = "SELECT * FROM orders ORDER BY order_date DESC";
$stmt = $pdo->query($sql);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8" />
    <title>طلبات الزبائن</title>
    <style>
        table {width: 100%; border-collapse: collapse;}
        th, td {border: 1px solid #ddd; padding: 10px; text-align: center;}
        th {background-color: #2196F3; color: white;}
        .order-items {background: #f0f8ff; margin-bottom: 15px;}
        .buttons {
            margin-top: 10px;
            text-align: center;
        }
        .btn-deliver {
            background-color: green;
            color: white;
            padding: 7px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-right: 10px;
        }
        .btn-cancel {
            background-color: red;
            color: white;
            padding: 7px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .btn-deliver:hover {
            background-color: #0b7a07;
        }
        .btn-cancel:hover {
            background-color: #a70000;
        }
    </style>
</head>
<body>
<title>طلبات الزبائن</title>
  <!--  <style>
        table {width: 100%; border-collapse: collapse;}
        th, td {border: 1px solid #ddd; padding: 10px; text-align: center;}
        th {background-color: #2196F3; color: white;}
        .order-items {background: #f0f8ff; margin-bottom: 15px;}
        .buttons {
            margin-top: 10px;
            text-align: center;
        }
        .btn-deliver {
            background-color: green;
            color: white;
            padding: 7px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-right: 10px;
            text-decoration: none;
            display: inline-block;
        }
        .btn-cancel {
            background-color: red;
            color: white;
            padding: 7px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .btn-deliver:hover {
            background-color: #0b7a07;
        }
        .btn-cancel:hover {
            background-color: #a70000;
        }
    </style> -->
</head>
<body>
    <h2>طلبات الزبائن</h2>

    <a href="dashboard.php" style="text-decoration:none; font-size: 18px;">🔙 رجوع</a>


    <?php if (count($orders) > 0): ?>
        <?php foreach ($orders as $order): ?>
            <h3>طلب رقم #<?= $order['id'] ?> — <?= htmlspecialchars($order['customer_name']) ?> — <?= htmlspecialchars($order['session_id']) ?> — <?= $order['order_date'] ?></h3>
            <table class="order-items">
                <thead>
                    <tr>
                        <th>اسم المنتج</th>
                        <th>الكمية</th>
                        <th>السعر لكل وحدة</th>
                        <th>الإجمالي</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $stmt = $pdo->prepare("SELECT oi.*, p.name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
                    $stmt->execute([$order['id']]);
                    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    $total = 0;
                    foreach ($items as $item):
                        $subtotal = $item['quantity'] * $item['price'];
                        $total += $subtotal;
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($item['name']) ?></td>
                        <td><?= $item['quantity'] ?></td>
                        <td><?= number_format($item['price'], 2) ?> L.L</td>
                        <td><?= number_format($subtotal, 2) ?> L.L</td>
                    </tr>
                    <?php endforeach; ?>
                    <tr>
                        <th colspan="3" style="text-align:right;">المجموع الكلي:</th>
                        <th><?= number_format($total, 2) ?> L.L</th>
                    </tr>
                </tbody>
            </table>
            <div class="buttons">
                <a href="?deliver_id=<?= $order['id'] ?>" class="btn-deliver" onclick="return confirm('هل تأكدت من توصيل الطلبية؟')">تم التوصيل</a>
                <a href="?cancel_id=<?= $order['id'] ?>" class="btn-cancel" onclick="return confirm('هل تريد إلغاء الطلبية؟')">إلغاء الطلبية</a>
            </div>
            <hr>
        <?php endforeach; ?>
    <?php else: ?>
        <p>لا توجد طلبات حالياً.</p>
    <?php endif; ?>

</body>
</html>
