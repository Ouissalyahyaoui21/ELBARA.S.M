
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>📦 my groceries </title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f7f7f7;
            padding: 50px;
            text-align: center;
        }

        h2 {
            color: #333;
        }

        form {
            display: inline-block;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }

        input[type="text"] {
            padding: 10px;
            width: 250px;
            margin: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        input[type="submit"] {
            background-color: #24887b;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            margin-top: 15px;
        }

        input[type="submit"]:hover {
            background-color: #24887b;
        }
    </style>
</head>
<body>

    <h2>🛒 my groceries </h2>

    <form method="POST" action="voir_achats.php">
        <input type="text" name="nom_client" placeholder="اسمك الكامل" required><br>
        <input type="text" name="telephone" placeholder="رقم الهاتف" required><br>
        <input type="submit" value="عرض المنتجات">
    </form>

</body>
</html>
