<?php
include 'connexion_db.php';

$nom = $_POST['nom_client'];
$tel = $_POST['telephone'];

// ✅ التأكد من أن الاستعلام تم تحضيره بشكل صحيح
$sql = "SELECT id, produit FROM commandes WHERE nom_client=? AND telephone=?";
$sql = "SELECT c.id, c.produit, p.prix
        FROM commandes c
        JOIN produits p ON c.produit = p.nom
        WHERE c.nom_client=? AND c.telephone=?";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("فشل في تحضير الاستعلام: " . $conn->error);
}

$stmt->bind_param("ss", $nom, $tel);
$stmt->execute();
$result = $stmt->get_result();

$achats = [];
while ($row = $result->fetch_assoc()) {
    $achats[] = $row;
}
?>


<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>🛍️ سلة مشترياتي</title>
    <link rel="stylesheet" href="style.css">
    <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"> -->

    <style>
        body {
            
            font-family: 'Segoe UI', sans-serif;
            background-color: #f0f0f0;
            padding: 15px;
        }

        h2 {
            text-align: center;
            color: #333;
        }

        .container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            padding: 30px;
            max-width: 1000px;
            margin: auto;
        }

        .card {
            background-color: white;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            text-align: center;
            position: relative;
        }

        .card img {
            max-width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 6px;
        }

        .card h4 {
            margin: 10px 0 5px;
            color: #555;
        }

        .card p {
            margin: 5px 0;
            color: #888;
        }

        .card form {
            margin-top: 10px;
        }

        .card button {
            background-color: #e74c3c;
            color: white;
            border: none;
            padding: 7px 12px;
            border-radius: 5px;
            cursor: pointer;
        }

        .card button:hover {
            background-color: #c0392b;
        }
    </style>
</head>
<body>
<header>
        <img src="images/photo.jpg" alt="AlBaraa Market" class="banner">
        <h1>Welcome to El Bara  supermarket</h1>
        <nav> 
             <span><a href="index.html"> Home</a></span> 
             <span><a href="produits.php" style="color: crimson;">View Products</a></span> 
             <span><a href="voir_achats.php">my groceries</a></span>  

        
        </nav>
    </header>
     <h2>🛒 groceries </h2> 
    <!-- <h2><i class="fas fa-shopping-basket"></i>groceries</h2> -->


    <div class="container">
        <?php if (count($achats) > 0): ?>
            <?php foreach ($achats as $achat): ?>
                <div class="card">
                    <img src="images/<?= htmlspecialchars($achat['produit']) ?>.jpg" alt="<?= htmlspecialchars($achat['produit']) ?>">
                    <h4><?= htmlspecialchars($achat['produit']) ?></h4>
                    <p>💰 السعر: <?= htmlspecialchars($achat['prix']) ?> د.ج</p>

                    <form method="POST" action="supprimer_achat.php" onsubmit="return confirm('هل أنت متأكد من حذف هذا المنتج؟');">
                        <input type="hidden" name="id_commande" value="<?= $achat['id'] ?>">
                        <input type="hidden" name="nom_client" value="<?= htmlspecialchars($nom) ?>">
                        <input type="hidden" name="telephone" value="<?= htmlspecialchars($tel) ?>">
                        <button type="submit">🗑️ حذف المنتج</button>
                    </form>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="text-align:center;">لم يتم العثور على مشتريات بهذا الاسم أو الرقم.</p>
        <?php endif; ?>
    </div>

</body>
</html>
