<?php
session_start();
include 'db.php';

// حذف الطلبية من سجل الطلبات إذا تم إرسال طلب الحذف
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $delete_stmt = $pdo->prepare("DELETE FROM orders_history WHERE id = ?");
    $delete_stmt->execute([$delete_id]);

    // إعادة تحميل الصفحة بعد الحذف
    header("Location: " . strtok($_SERVER["REQUEST_URI"], '?'));
    exit;
}

// جلب الطلبات المكتملة
$sql = "SELECT * FROM orders_history ORDER BY delivered_at DESC";
$stmt = $pdo->query($sql);
$history = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>


<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>سجل الطلبات المكتملة</title>
    <link rel="stylesheet" href="style.css">
  <!--  <style>
        table {width: 100%; border-collapse: collapse; margin-bottom: 20px;}
        th, td {border: 1px solid #ddd; padding: 8px; text-align: center;}
        th {background-color: #0d47a1; color: white;}
        .order-details-table {width: 90%; margin: 10px auto; border-collapse: collapse;}
        .order-details-table th, .order-details-table td {
            border: 1px solid #aaa;
            padding: 5px;
            text-align: center;
            font-size: 0.9rem;
        }
        .order-details-table th {
            background-color: #42a5f5;
            color: white;
        }
        pre {
            white-space: normal; /* لكسر السطور */
            font-family: Arial, sans-serif;
        }
    </style> -->
</head>
<body>
<h1>سجل الطلبات المكتملة</h1>
    <a href="dashboard.php" style="text-decoration:none; font-size: 18px;">🔙 رجوع</a>

    <?php if (count($history) > 0): ?>
        <?php foreach ($history as $order): ?>
            <h3>طلب رقم #<?= $order['id'] ?> — <?= htmlspecialchars($order['customer_name']) ?> — <?= htmlspecialchars($order['session_id']) ?> — تاريخ التوصيل: <?= $order['delivered_at'] ?></h3>

            <?php
            // فك JSON لعرض تفاصيل الطلبية
            $details = json_decode($order['order_details'], true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($details)):
            ?>
                <table class="details-table">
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
                        $total = 0;
                        foreach ($details as $item):
                            $subtotal = $item['quantity'] * $item['price'];
                            $total += $subtotal;
                        ?>
                        <tr>
                            <td><?= htmlspecialchars($item['product_name']) ?></td>
                            <td><?= intval($item['quantity']) ?></td>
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
            <?php else: ?>
                <pre><?= htmlspecialchars($order['order_details']) ?></pre>
            <?php endif; ?>

            <a href="?delete_id=<?= $order['id'] ?>" class="btn-delete" onclick="return confirm('هل أنت متأكد من حذف هذه الطلبية؟')">حذف الطلبية</a>


            <hr>
        <?php endforeach; ?>
    <?php else: ?>
        <p>لا توجد طلبات مكتملة حتى الآن.</p>
    <?php endif; ?>

</body>
</html>
