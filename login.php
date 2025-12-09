<?php
session_start(); // بدء الجلسة

// التحقق إذا كان المستخدم قد سجل الدخول سابقًا
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header("Location: add_product.php"); // الانتقال مباشرة إلى الصفحة المحمية
    exit();
}

// بيانات الدخول (ثابتة الآن، ويمكنك نقلها إلى قاعدة بيانات لاحقًا)
$username = "othmen";
$password = "othmen&21&";

// إذا تم إرسال النموذج
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $input_user = $_POST['username'];
    $input_pass = $_POST['password'];

    // التحقق من التطابق
    if ($input_user === $username && $input_pass === $password) {
        $_SESSION['logged_in'] = true; // تسجيل الدخول
        header("Location: add_product.php"); // الذهاب إلى الصفحة المحمية
        exit();
    } else {
        $error = "❌ اسم المستخدم أو كلمة المرور غير صحيحة";
    }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>تسجيل الدخول</title>
    <style>
        body {
            font-family: Arial;
            background-color: #f1f1f1;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .login-box {
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px #999;
            width: 300px;
        }
        h2 {
            text-align: center;
        }
        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 8px;
            margin: 10px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        button {
            width: 100%;
            background-color: #24887b;
            border: none;
            padding: 10px;
            color: white;
            font-weight: bold;
            border-radius: 5px;
        }
        .error {
            color: red;
            text-align: center;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>تسجيل الدخول</h2>
        <form method="POST" action="">
            <input type="text" name="username" placeholder="اسم المستخدم" required>
            <input type="password" name="password" placeholder="كلمة المرور" required>
            <button type="submit">دخول</button>
        </form>
        <?php if (isset($error)) echo "<div class='error'>$error</div>"; ?>
    </div>
</body>
</html>
