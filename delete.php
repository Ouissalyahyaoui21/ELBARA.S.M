<?php
// الاتصال بقاعدة البيانات
$conn = new mysqli("localhost", "root", "", "elbaraa");

// التأكد من نجاح الاتصال
if ($conn->connect_error) {
    die("Échec de connexion : " . $conn->connect_error);
}

// التحقق من وجود معرف المنتج
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM produits WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        header("Location: produits.php");
        exit();
    } else {
        echo "Erreur : " . $conn->error;
    }
}

$conn->close();
?>
