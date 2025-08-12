<?php
$conn = new mysqli("localhost", "root", "", "supermarket");

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // التحقق إذا كان المستخدم موجودًا
    $check = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $check->bind_param("s", $username);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $message = "❌ اسم المستخدم موجود مسبقًا!";
    } else {
        // إذا لم يكن موجودًا، يتم إضافته
        $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        $stmt->bind_param("ss", $username, $password);

        if ($stmt->execute()) {
            $message = "✅ تم إنشاء المستخدم بنجاح. <a href='login.php'>الذهاب لتسجيل الدخول</a>";
        } else {
            $message = "❌ حدث خطأ أثناء إنشاء المستخدم.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>تسجيل مستخدم أدمن</title>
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
  padding: 20px;
  color: #fff;
}

/* ===== فورم التسجيل ===== */
form {
  background: #fff;
  color: #0d47a1;
  padding: 40px 30px;
  border-radius: 15px;
  width: 100%;
  max-width: 400px;
  box-shadow: 0 8px 30px rgba(13, 71, 161, 0.3);
  animation: fadeIn 0.8s ease forwards;
  text-align: center;
}

/* ===== العنوان ===== */
h2 {
  margin-bottom: 30px;
  font-size: 2rem;
  font-weight: 700;
  text-align: center;
}

/* ===== الحقول ===== */
form input[type="text"],
form input[type="password"] {
  width: 100%;
  padding: 14px 15px;
  margin-bottom: 20px;
  border: 2px solid #42a5f5;
  border-radius: 50px;
  font-size: 16px;
  outline: none;
  transition: 0.3s;
  color: #0d47a1;
  text-align: right;
  background-color: #e3f2fd;
}

form input[type="text"]::placeholder,
form input[type="password"]::placeholder {
  color: #90caf9;
}

form input[type="text"]:focus,
form input[type="password"]:focus {
  border-color: #0d47a1;
  box-shadow: 0 0 10px rgba(13, 71, 161, 0.6);
  background-color: #fff;
}

/* ===== زر التسجيل ===== */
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

/* ===== الرسالة ===== */
p {
  margin-top: 20px;
  font-size: 1rem;
  font-weight: 600;
  color: #fff;
  background: rgba(255, 255, 255, 0.25);
  padding: 12px 20px;
  border-radius: 12px;
  text-align: center;
  transition: background 0.3s;
}

p a {
  color: #0d47a1;
  font-weight: 700;
  text-decoration: none;
}

p a:hover {
  text-decoration: underline;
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

</style> -->
<body>
    <h2>تسجيل مستخدم جديد</h2>
    <form method="POST">
        <input type="text" name="username" placeholder="اسم المستخدم" required>
        <input type="password" name="password" placeholder="كلمة المرور" required>
        <button type="submit">تسجيل</button>
    </form>
    <?php if (!empty($message)) echo "<p>$message</p>"; ?>
</body>
</html>
