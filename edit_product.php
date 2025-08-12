*<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$conn = new mysqli("localhost", "root", "", "supermarket");
$id = intval($_GET['id']);
$msg = "";

$product_res = $conn->query("SELECT * FROM products WHERE id = $id");
if ($product_res->num_rows == 0) {
    die("المنتج غير موجود");
}
$product = $product_res->fetch_assoc();

$categories = $conn->query("SELECT * FROM categories");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];

    $image_name = $product['image']; // الصورة القديمة
    
    // إذا تم رفع صورة جديدة
    if (!empty($_FILES['image']['name'])) {
        $tmp = $_FILES['image']['tmp_name'];
        $new_image_name = basename($_FILES['image']['name']);
        $target = "uploads/" . $new_image_name;

        if (!is_dir('uploads')) {
            mkdir('uploads', 0755, true);
        }

        if (move_uploaded_file($tmp, $target)) {
            // حذف الصورة القديمة
            $old_path = 'uploads/' . $image_name;
            if (file_exists($old_path)) {
                unlink($old_path);
            }
            $image_name = $new_image_name;
        } else {
            $msg = "<p style='color:red;'>فشل رفع الصورة الجديدة</p>";
        }
    }

    if (empty($msg)) {
        $stmt = $conn->prepare("UPDATE products SET name=?, category_id=?, price=?, quantity=?, image=? WHERE id=?");
        $stmt->bind_param("sidisi", $name, $category, $price, $quantity, $image_name, $id);
        $stmt->execute();
        header("Location: dashboard.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>تعديل المنتج</title>
    <link rel="stylesheet" href="style.css">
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
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 30px 20px;
  color: #fff;
}

/* ===== فورم تعديل المنتج ===== */
form {
  background: #fff;
  color: #0d47a1;
  padding: 40px 30px;
  border-radius: 15px;
  width: 100%;
  max-width: 450px;
  box-shadow: 0 8px 30px rgba(13, 71, 161, 0.3);
  animation: fadeIn 0.8s ease forwards;
  text-align: center;
}

/* ===== العنوان ===== */
h2 {
  margin-bottom: 30px;
  font-size: 2rem;
  font-weight: 700;
}

/* ===== الحقول ===== */
form input[type="text"],
form input[type="number"],
form select,
form input[type="file"] {
  width: 100%;
  padding: 14px 15px;
  margin-bottom: 20px;
  border: 2px solid #42a5f5;
  border-radius: 50px;
  font-size: 16px;
  outline: none;
  transition: 0.3s;
  color: #0d47a1;
  background-color: #e3f2fd;
  text-align: right;
}

form input[type="text"]::placeholder,
form input[type="number"]::placeholder,
form select {
  color: #0d47a1;
}

form input[type="text"]:focus,
form input[type="number"]:focus,
form select:focus,
form input[type="file"]:focus {
  border-color: #0d47a1;
  box-shadow: 0 0 10px rgba(13, 71, 161, 0.6);
  background-color: #fff;
}

/* ===== صورة المنتج ===== */
form img {
  margin-bottom: 15px;
  border-radius: 12px;
  border: 2px solid #42a5f5;
  object-fit: cover;
}

/* ===== زر الحفظ ===== */
form button {
  width: 100%;
  padding: 14px 0;
  background: linear-gradient(135deg, #0d47a1, #42a5f5);
  border: none;
  border-radius: 50px;
  color: #fff;
  font-size: 18px;
  font-weight: 700;
  cursor: pointer;
  transition: 0.3s;
}

form button:hover {
  transform: scale(1.05);
  box-shadow: 0 8px 25px rgba(13, 71, 161, 0.6);
}

/* ===== رسالة الخطأ أو التنبيه ===== */
p[style*="color:red"] {
  font-weight: 600;
  margin-top: 15px;
  color: #f44336 !important;
}

/* ===== Animations ===== */
@keyframes fadeIn {
  from {
    opacity: 0;
    transform: translateY(-15px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

</style>-->
<body>
    <h2>تعديل المنتج</h2>
    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="name" placeholder="اسم المنتج" value="<?= htmlspecialchars($product['name']) ?>" required>
        <select name="category" required>
            <option value="">اختر الصنف</option>
            <?php while($cat = $categories->fetch_assoc()): ?>
                <option value="<?= $cat['id'] ?>" <?= $cat['id'] == $product['category_id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($cat['name']) ?>
                </option>
            <?php endwhile; ?>
        </select>
        <input type="number" step="0.01" name="price" placeholder="السعر" value="<?= $product['price'] ?>" required>
        <input type="number" name="quantity" placeholder="الكمية" value="<?= $product['quantity'] ?>" required>
        <p>الصورة الحالية:</p>
        <img src="uploads/<?= htmlspecialchars($product['image']) ?>" style="width:100px; height:100px; object-fit:cover;">
        <p>تغيير الصورة (اختياري):</p>
        <input type="file" name="image">
        <button type="submit">حفظ التعديلات</button>
    </form>
    <?= $msg ?>
</body>
</html>
