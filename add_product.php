<?php
session_start();
$conn = new mysqli("localhost", "root", "", "supermarket");

$categories = $conn->query("SELECT * FROM categories");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];

    if (!is_dir('uploads')) {
        echo "<p style='color:red;'>مجلد <strong>uploads</strong> غير موجود! الرجاء إنشاء مجلد باسم <strong>uploads</strong> في مجلد المشروع، ومنحه صلاحيات الكتابة.</p>";
    } else {
        $image_name = $_FILES['image']['name'];
        $tmp = $_FILES['image']['tmp_name'];
        $target = "uploads/" . basename($image_name);

        if (move_uploaded_file($tmp, $target)) {
            $conn->query("INSERT INTO products (name, category_id, price, image, quantity)
                          VALUES ('$name', '$category', '$price', '$image_name', '$quantity')");
            header("Location: dashboard.php");
            exit;
        } else {
            echo "<p style='color:red;'>فشل رفع الصورة، حاول مرة أخرى.</p>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>إضافة منتج</title>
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

/* ===== فورم إضافة المنتج ===== */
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

/* ===== زر الإضافة ===== */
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

/* ===== الروابط ===== */
a {
  display: inline-block;
  margin-top: 20px;
  color: #fff;
  background: #0d47a1;
  padding: 10px 25px;
  border-radius: 30px;
  text-decoration: none;
  font-weight: 700;
  transition: 0.3s;
}

a:hover {
  background: #42a5f5;
}

/* ===== الرسائل ===== */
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
    <h2>إضافة منتج جديد</h2>
    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="name" placeholder="اسم المنتج" required>
        <select name="category" required>
            <option value="">اختر الصنف</option>
            <?php while($row = $categories->fetch_assoc()): ?>
                <option value="<?= $row['id'] ?>"><?= $row['name'] ?></option>
            <?php endwhile; ?>
        </select>
        <input type="number" step="0.01" name="price" placeholder="السعر" required>
        <input type="number" name="quantity" placeholder="الكمية" required>
        <input type="file" name="image" required>
        <button type="submit">إضافة</button>
    </form>
    <a href="dashboard.php">back</a>
</body>
</html>
