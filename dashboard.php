<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$conn = new mysqli("localhost", "root", "", "supermarket");

// استقبال البحث
$search = "";
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = $conn->real_escape_string($_GET['search']);
    $query = "SELECT products.*, categories.name AS category_name 
              FROM products 
              LEFT JOIN categories ON products.category_id = categories.id
              WHERE products.name LIKE '%$search%' 
              OR categories.name LIKE '%$search%'";
} else {
    $query = "SELECT products.*, categories.name AS category_name 
              FROM products 
              LEFT JOIN categories ON products.category_id = categories.id";
}

$products = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>لوحة التحكم</title>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="style.css">
    <style>
        table {width: 100%; border-collapse: collapse; margin-top: 20px;}
        th, td {border: 1px solid #ddd; padding: 8px; text-align: center;}
        th {background-color: orange; color: white;}
        a.button {padding: 5px 10px; background-color: orange; color: white; border-radius: 5px; text-decoration: none;}
        a.button.delete {background-color: red;}
        .search-box {margin: 20px 0; text-align: center;}
        .search-box input {padding: 8px; width: 250px;}
        .search-box button {padding: 8px 15px; background-color: orange; border: none; color: white; cursor: pointer;}
    </style>
</head>
<!--<style>
    /* ===== Reset & Fonts ===== */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: 'Tajawal', sans-serif;
  direction: rtl;
}

body {
  background: linear-gradient(135deg, #0d47a1, #42a5f5);
  min-height: 100vh;
  padding: 20px 30px;
  color: #fff;
}

/* ===== العنوان الرئيسي ===== */
h1 {
  margin-bottom: 15px;
  font-size: 2rem;
  font-weight: 700;
  text-align: center;
  text-shadow: 1px 1px 4px rgba(0,0,0,0.3);
}

/* ===== الروابط العلوية ===== */
a {
  color: #fff;
  background: #0d47a1;
  padding: 8px 20px;
  border-radius: 25px;
  text-decoration: none;
  font-weight: 600;
  margin: 0 5px 15px 5px;
  display: inline-block;
  transition: background-color 0.3s ease;
}

a:hover {
  background: #1e88e5;
}

/* ===== مربع البحث ===== */
.search-box {
  text-align: center;
  margin-bottom: 25px;
}

.search-box input[type="text"] {
  width: 250px;
  padding: 10px 15px;
  border: none;
  border-radius: 30px 0 0 30px;
  font-size: 16px;
  outline: none;
  color: #0d47a1;
}

.search-box button {
  padding: 10px 20px;
  border: none;
  background: #1565c0;
  color: #fff;
  font-weight: 700;
  cursor: pointer;
  border-radius: 0 30px 30px 0;
  transition: background-color 0.3s ease;
}

.search-box button:hover {
  background: #1e88e5;
}

/* ===== جدول المنتجات ===== */
table {
  width: 100%;
  border-collapse: collapse;
  box-shadow: 0 8px 25px rgba(13, 71, 161, 0.3);
  background-color: #fff;
  color: #0d47a1;
  border-radius: 15px;
  overflow: hidden;
}

th, td {
  padding: 12px 15px;
  border-bottom: 1px solid #ddd;
  text-align: center;
}

th {
  background-color: #0d47a1;
  color: #fff;
  font-weight: 700;
  text-shadow: 1px 1px 3px rgba(0,0,0,0.2);
}

td img {
  width: 50px;
  height: 50px;
  object-fit: cover;
  border-radius: 8px;
  border: 1px solid #ddd;
}

/* ===== أزرار التعديل والحذف ===== */
a.button {
  padding: 6px 14px;
  border-radius: 25px;
  font-size: 14px;
  font-weight: 600;
  text-decoration: none;
  color: #fff;
  background-color: #0d47a1;
  transition: background-color 0.3s ease;
}

a.button:hover {
  background-color: #1e88e5;
}

a.button.delete {
  background-color: #c62828;
}

a.button.delete:hover {
  background-color: #e53935;
}

/* ===== رسالة "لا توجد نتائج" ===== */
table tr td[colspan="7"] {
  font-weight: 600;
  font-size: 1.1rem;
  padding: 20px 0;
  color: #0d47a1;
  background-color: #e3f2fd;
}

</style> -->
<body>
    <h1>مرحبا، <?php echo $_SESSION['user']; ?></h1>
    <a href="add_category.php">➕ إضافة صنف</a> | 
    <a href="add_product.php">➕ إضافة منتج</a> | 
    <a href="orders.php" class="button">📦 عرض الطلبيات</a>
    <a href="orders_history.php" class="button">📚 سجل الطلبات المكتملة</a>
    <a href="index.php">🏠 الصفحة الرئيسية</a> | 
    <a href="logout.php">🚪 تسجيل الخروج</a>
    <a href="index.php">🔙 رجوع</a>

    <h2>قائمة المنتجات</h2>

    <!-- مربع البحث -->
    <div class="search-box">
        <form method="GET" action="">
            <input type="text" name="search" placeholder="ابحث باسم المنتج أو الفئة..." value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit">بحث</button>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>المنتج</th>
                <th>الصنف</th>
                <th>السعر</th>
                <th>الكمية</th>
                <th>الصورة</th>
                <th>تعديل</th>
                <th>حذف</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($products->num_rows > 0): ?>
                <?php while($prod = $products->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($prod['name']) ?></td>
                        <td><?= htmlspecialchars($prod['category_name']) ?></td>
                        <td><?= $prod['price'] ?>L.L</td>
                        <td><?= $prod['quantity'] ?></td>
                        <td><img src="uploads/<?= htmlspecialchars($prod['image']) ?>" style="width:50px;height:50px;object-fit:cover;"></td>
                        <td><a class="button" href="edit_product.php?id=<?= $prod['id'] ?>">تعديل</a></td>
                        <td><a class="button delete" href="delete_product.php?id=<?= $prod['id'] ?>" onclick="return confirm('هل أنت متأكد من حذف المنتج؟')">حذف</a></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="7">لا توجد نتائج.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
