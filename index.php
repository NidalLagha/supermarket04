<?php

session_start();

// إذا لم يتم إنشاء معرف للجلسة بعد، أنشئه
if (!isset($_SESSION['session_id'])) {
    $_SESSION['session_id'] = session_id();
}

// خزّن المعرف في متغير للاستخدام
$session_id = $_SESSION['session_id'];

$conn = new mysqli("localhost", "root", "", "supermarket");
$categories = $conn->query("SELECT * FROM categories");

// إضافة منتج للسلة
if (isset($_POST['add_to_cart'])) {
    $product_id = intval($_POST['product_id']);
    $check = $conn->query("SELECT * FROM cart WHERE session_id='$session_id' AND product_id=$product_id");
    if ($check->num_rows > 0) {
        $conn->query("UPDATE cart SET quantity = quantity + 1 WHERE session_id='$session_id' AND product_id=$product_id");
    } else {
        $conn->query("INSERT INTO cart (session_id, product_id, quantity) VALUES ('$session_id', $product_id, 1)");
    }
    echo "<script>alert('تمت إضافة المنتج إلى السلة!');</script>";
}

$search = "";
$category_id = isset($_GET['category_id']) ? intval($_GET['category_id']) : 0;



// إذا فيه بحث
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = $conn->real_escape_string($_GET['search']);
    $sql = "SELECT p.*, c.name AS category_name 
            FROM products p 
            JOIN categories c ON p.category_id = c.id 
            WHERE p.name LIKE '%$search%' OR c.name LIKE '%$search%'";
    $productsSearch = $conn->query($sql);
} 
// إذا المستخدم اختار صنف
elseif ($category_id > 0) {
    $sql = "SELECT p.*, c.name AS category_name 
            FROM products p 
            JOIN categories c ON p.category_id = c.id 
            WHERE c.id = $category_id";
    $productsByCategory = $conn->query($sql);
} 
else {
    $productsSearch = false; // لا يوجد نتائج للعرض
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>السوبر ماركت</title>
    <a href="dashboard.php">لوحة التحكم</a>
    <a href="view_cart.php" style="color:white; margin-right:20px;">🛒 عرض السلة</a>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal&display=swap" rel="stylesheet">

</head>
<!--<style>
    /* ===== Reset & Fonts ===== */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: 'Tajawal', sans-serif; /* خط عربي جميل */
  direction: rtl; /* اتجاه من اليمين إلى اليسار */
}

body {
  background: linear-gradient(135deg, #0d47a1, #42a5f5); /* تدرج أزرق */
  min-height: 100vh;
  display: flex;
  flex-direction: column;
  align-items: center;
  padding: 30px 20px;
  color: #fff;
}

/* ===== Container أساسي ===== */
.container {
  background: #ffffff;
  padding: 30px;
  border-radius: 15px;
  box-shadow: 0 8px 25px rgba(13, 71, 161, 0.3);
  width: 100%;
  max-width: 1100px;
  animation: fadeIn 0.8s ease-in-out;
  color: #0d47a1; /* نص باللون الأزرق */
}

/* ===== العنوان الرئيسي ===== */
h1 {
  text-align: center;
  margin-bottom: 30px;
  font-weight: 700;
  font-size: 2.5rem;
}

/* ===== البحث ===== */
.search-box {
  margin-bottom: 30px;
  text-align: center;
}

.search-box form {
  display: inline-flex;
  width: 100%;
  max-width: 450px;
  gap: 10px;
}

.search-box input[type="text"] {
  flex: 1;
  padding: 12px 15px;
  border: 2px solid #42a5f5;
  border-radius: 50px;
  font-size: 16px;
  outline: none;
  transition: 0.3s;
  color: #0d47a1;
  background-color: #e3f2fd; /* خلفية فاتحة */
  text-align: right;
}

.search-box input[type="text"]::placeholder {
  color: #90caf9;
}

.search-box input[type="text"]:focus {
  border-color: #0d47a1;
  box-shadow: 0 0 10px rgba(13, 71, 161, 0.6);
  background-color: #fff;
}

.search-box button {
  padding: 12px 25px;
  background: linear-gradient(135deg, #0d47a1, #42a5f5);
  border: none;
  border-radius: 50px;
  color: #fff;
  font-weight: 600;
  cursor: pointer;
  transition: 0.3s;
}

.search-box button:hover {
  transform: scale(1.05);
  box-shadow: 0 6px 20px rgba(13, 71, 161, 0.6);
}

/* ===== قائمة الأصناف ===== */
.category-list {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 30px;
  margin-bottom: 40px;
  list-style: none;
  padding: 0;
}

.category-list li {
  list-style: none;
}

.category-list a {
  display: block;
  padding: 12px 25px;
  background: #0d47a1;
  color: #fff;
  font-weight: 600;
  border-radius: 30px;
  text-decoration: none;
  box-shadow: 0 4px 8px rgba(13, 71, 161, 0.4);
  transition: background 0.3s, transform 0.3s;
}

.category-list a:hover,
.category-list a:focus {
  background: #42a5f5;
  transform: scale(1.05);
  box-shadow: 0 8px 16px rgba(66, 165, 245, 0.6);
}

/* ===== شبكة عرض المنتجات ===== */
.product-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
  gap: 25px;
  margin-bottom: 60px;
}

/* ===== بطاقة المنتج ===== */
.product-card {
  background: #e3f2fd;
  border-radius: 15px;
  box-shadow: 0 6px 15px rgba(13, 71, 161, 0.1);
  overflow: hidden;
  padding-bottom: 15px;
  animation: fadeInUp 0.7s ease forwards;
  cursor: default;
  transition: transform 0.3s, box-shadow 0.3s;
  color: #0d47a1;
  text-align: right;
}

.product-card:hover {
  transform: translateY(-10px);
  box-shadow: 0 12px 30px rgba(13, 71, 161, 0.3);
}

.product-card img {
  width: 100%;
  height: 160px;
  object-fit: cover;
  border-bottom: 3px solid #0d47a1;
}

.product-card h3 {
  font-size: 1.2rem;
  margin: 15px 15px 8px;
}

.product-card p {
  margin: 5px 15px;
  font-weight: 600;
}

/* ===== نص لا توجد نتائج ===== */
.no-results {
  text-align: center;
  font-size: 1.2rem;
  color: #90caf9;
  margin-top: 40px;
}

/* ===== Animations ===== */
@keyframes fadeIn {
  from {
    opacity: 0;
    transform: translateY(-20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

@keyframes fadeInUp {
  from {
    opacity: 0;
    transform: translateY(15px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

/* ===== Responsive ===== */
@media (max-width: 600px) {
  .product-card img {
    height: 140px;
  }
  .search-box form {
    flex-direction: column;
  }
  .search-box button {
    width: 100%;
    padding: 12px 0;
  }
}

</style>-->
<body>
    <h1>مرحبا بك في السوبر ماركت</h1>

    <!-- مربع البحث -->
    <div class="search-box">
        <form method="GET" action="">
            <input type="text" name="search" placeholder="ابحث باسم المنتج أو الفئة..." 
                   value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit">بحث</button>
        </form>
    </div>

    <!-- عرض الأصناف كروابط -->
    <h2>الأصناف</h2>
    <ul>
        <?php while($cat = $categories->fetch_assoc()): ?>
            <li><a href="?category_id=<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></a></li>
        <?php endwhile; ?>
    </ul>

    <!-- نتائج البحث -->
    <?php if (isset($productsSearch) && $productsSearch !== false): ?>
        <h2>نتائج البحث</h2>
        <div class="product-grid">
        <?php if ($productsSearch->num_rows > 0): ?>
            <?php while($prod = $productsSearch->fetch_assoc()): ?>
                <div class="product-card">
                    <img src="uploads/<?= $prod['image'] ?>" alt="<?= $prod['name'] ?>">
                    <h3><?= $prod['name'] ?></h3>
                    <p>الفئة: <?= $prod['category_name'] ?></p>
                    <p>السعر: <?= $prod['price'] ?>L.L</p>
                    <p>الكمية: <?= $prod['quantity'] ?></p>
                    <form method="POST">
                        <input type="hidden" name="product_id" value="<?= $prod['id'] ?>">
                        <button type="submit" name="add_to_cart">🛒 أضف للسلة</button>
                    </form>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>لا توجد نتائج.</p>
        <?php endif; ?>
        </div>
    <?php endif; ?>

    <!-- عرض المنتجات الخاصة بالصنف -->
    <?php if (isset($productsByCategory)): ?>
        <h2>منتجات الصنف</h2>
        <div class="product-grid">
        <?php if ($productsByCategory->num_rows > 0): ?>
            <?php while($prod = $productsByCategory->fetch_assoc()): ?>
                <div class="product-card">
                    <img src="uploads/<?= $prod['image'] ?>" alt="<?= $prod['name'] ?>">
                    <h3><?= $prod['name'] ?></h3>
                    <p>السعر: <?= $prod['price'] ?>L.L</p>
                    <p>الكمية: <?= $prod['quantity'] ?></p>
                    <form method="POST">
                        <input type="hidden" name="product_id" value="<?= $prod['id'] ?>">
                        <button type="submit" name="add_to_cart">🛒 أضف للسلة</button>
                    </form>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>لا توجد منتجات في هذا الصنف.</p>
        <?php endif; ?>
        </div>
    <?php endif; ?>

</body>
</html>
