<?php
session_start();

// التحقق من تسجيل الدخول
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

// ربط بقاعدة البيانات
include 'connexion_db.php';

// جلب البيانات من قاعدة البيانات
$sql = "SELECT nom_client, telephone, produit FROM commandes ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>طلبات الزبائن</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f7f7f7;
            margin: 0;
            padding: 20px;
        }

        h2 {
            text-align: center;
            color: #333;
        }

        table {
            width: 90%;
            margin: auto;
            border-collapse: collapse;
            background-color: white;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            border-radius: 8px;
            overflow: hidden;
        }

        th, td {
            padding: 15px;
            text-align: center;
            border-bottom: 1px solid #eee;
        }

        th {
            background-color: #24887b;
            color: white;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        .logout {
            text-align: center;
            margin-top: 20px;
        }

        .logout a {
            color: #d33;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <h2>📋 قائمة الطلبات</h2>

    <table>
        <tr>
            <th>اسم الزبون</th>
            <th>رقم الهاتف</th>
            <th>المنتج</th>
        </tr>

        <?php if ($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['nom_client']) ?></td>
                    <td><?= htmlspecialchars($row['telephone']) ?></td>
                    <td><?= htmlspecialchars($row['produit']) ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="3">لا توجد طلبات حالياً.</td></tr>
        <?php endif; ?>
    </table>

    <div class="logout">
        <a href="logout.php">🔓 تسجيل الخروج</a>
    </div>

</body>
</html>
