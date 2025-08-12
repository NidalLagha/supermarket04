<?php
session_start();
$conn = new mysqli("localhost", "root", "", "supermarket");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $pass = $_POST['password'];
    $query = $conn->query("SELECT * FROM users WHERE username='$user'");
    $data = $query->fetch_assoc();
    if ($data && password_verify($pass, $data['password'])) {
        $_SESSION['user'] = $user;
        header("Location: dashboard.php");
    } else {
        $error = "خطأ في اسم المستخدم أو كلمة المرور";
    }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>تسجيل الدخول</title>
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

body.login-page {
  background: linear-gradient(135deg, #0d47a1, #42a5f5);
  min-height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 20px;
  color: #fff;
}

/* ===== فورم تسجيل الدخول ===== */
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
form h2 {
  margin-bottom: 30px;
  font-size: 2rem;
  font-weight: 700;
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

/* ===== زر الدخول ===== */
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

/* ===== رسالة الخطأ ===== */
.error {
  margin-top: 15px;
  color: #f44336;
  font-weight: 600;
  font-size: 1rem;
  background: #fdecea;
  padding: 10px;
  border-radius: 10px;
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
<body class="login-page">
    <form method="POST">
        <h2>تسجيل الدخول</h2>
        <input type="text" name="username" placeholder="اسم المستخدم" required>
        <input type="password" name="password" placeholder="كلمة المرور" required>
        <button type="submit">دخول</button>
        <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
    </form>
</body>
</html>
