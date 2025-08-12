<?php
session_start();
include 'db.php';

$session_id = $_SESSION['session_id'];

$stmt = $pdo->prepare("
    SELECT cart.id, products.name, products.price, cart.quantity 
    FROM cart
    JOIN products ON cart.product_id = products.id
    WHERE cart.session_id = ?
");
$stmt->execute([$session_id]);
$items = $stmt->fetchAll();
?>

<h2>سلة المشتريات 🛒</h2>
<table>
<tr>
    <th>المنتج</th>
    <th>السعر</th>
    <th>الكمية</th>
    <th>الإجمالي</th>
</tr>
<?php 
$total = 0;
foreach ($items as $item) {
    $subtotal = $item['price'] * $item['quantity'];
    $total += $subtotal;
    echo "<tr>
        <td>{$item['name']}</td>
        <td>{$item['price']}</td>
        <td>{$item['quantity']}</td>
        <td>$subtotal</td>
    </tr>";
}
?>
<tr>
    <td colspan="3">الإجمالي الكلي</td>
    <td><?php echo $total; ?></td>
</tr>
</table>
