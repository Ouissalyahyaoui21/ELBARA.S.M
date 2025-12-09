<?php
session_start();
// التحقق إذا لم يسجل المستخدم الدخول
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php"); // إعادة التوجيه لصفحة الدخول
    exit();
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
<link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <title>إضافة منتج جديد</title>
    <style>
        form {
            width: 300px;
            margin: auto;
            padding: 20px;
            border: 1px solid #aaa;
            border-radius: 10px;
        }
        input[type="text"], input[type="number"] {
            width: 100%;
            padding: 8px;  /* لمسافة بين محتوى العنصر و حافته  */
            margin: 5px 0 15px; /*بين حافة العنصر و العناصر المجاورة 5 للاعلى 0 يمين 15 اسفل */
        }
        input[type="submit"] {
            background-color:#24887b;
            color: white;
            padding: 10px;
            border: none;
            cursor: pointer;
            width: 100%;
        }
       h2
       {
         text-align:center;
         margin-bottom:5px;
         margin-top:0px;
         padding: 15px;
       }
       header
       {
         padding:10px;

       }
       header h1
       {
        transform: translate(40px,1px);
        color:#041c22;
       }
       nav a
       {
        transform: translate(-420px,70px);
       }
    </style>
</head>
<body>
<?php include 'header.php'; ?>

<h2>إضافة منتج جديد</h2>

<form action="add_product.php" method="post">
    <label>اسم المنتج:</label>
    <input type="text" name="nom" required>

    <label>السعر:</label>
    <input type="number" name="prix" step="0.01" required>

    <label>رابط الصورة:</label>
    <input type="text" name="image" required>

    <input type="submit" name="ajouter" value="إضافة المنتج">
</form>

<?php

// عند الضغط على زر الإضافة
if (isset($_POST['ajouter'])) {
    $nom = $_POST['nom'];
    $prix = $_POST['prix'];
    $image = $_POST['image'];

    // الاتصال بقاعدة البيانات
    $conn = new mysqli("localhost", "root", "", "elbaraa");

    if ($conn->connect_error) {
        die("فشل الاتصال: " . $conn->connect_error);
    }

    // إدخال البيانات
    $sql = "INSERT INTO produits (nom, prix, image) VALUES ('$nom', $prix, '$image')";
    
    if ($conn->query($sql) === TRUE) {
        echo "<p style='text-align:center; color:green;'>تمت إضافة المنتج بنجاح!</p>";
    } else {
        echo "<p style='text-align:center; color:red;'>خطأ: " . $conn->error . "</p>";
    }

    $conn->close();
}
?>
</body>
</html>
